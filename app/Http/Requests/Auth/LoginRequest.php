<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            // 'email' => ['required', 'string', 'email'],
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $newUsername = '';
        if (strpos($this->username, '.') !== false) {
            $parts = explode('.', $this->username);
            foreach ($parts as $part) {
                if (!empty($part)) {
                    $newUsername .= ucfirst($part) . '.';
                }
            }
        } else if($this->username == 'admin'){
            $newUsername = 'admin';
        } else if($this->username == 'user'){
            $newUsername = 'user';
        } else {
            $newUsername = ucfirst($this->username);
        }
        $newUsername = rtrim($newUsername, '.');
        // return rtrim($newUsername, '.');
        $credentials = [
            'samaccountname' => $newUsername,
            'password' => $this->password,
        ];

        // dd($credentials);

        if (!Auth::guard('ldap')->attempt($credentials, $this->filled('remember'))) {
            // throw ValidationException::withMessages([
            //     'username' => trans('auth.failed'),
            // ]);
            Auth::shouldUse('web');
            // $currentGuard = Auth::guard();
            // dd($currentGuard);
        }
        // $user = Auth::guard('ldap')->user();
        // $this->syncRoles($user);

        if (!Auth::guard('web')->attempt($credentials, $this->filled('remember'))) {
            throw ValidationException::withMessages([
                'username' => trans('auth.failed'),
            ]);
            // Auth::shouldUse('ldap');

            // $currentGuard = Auth::guard();
            // dd($currentGuard);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->input('email')).'|'.$this->ip());
    }

    protected function syncRoles($user)
    {
        // Assuming LDAP roles are retrieved from LDAP server
        $ldapRoles = $user->roles()->pluck('id')->toArray();

        // Sync LDAP roles with local roles
        if (empty($ldapRoles)) {
            $user->roles()->sync(2);
        }
        foreach ($ldapRoles as $roleName) {
            $role = Role::where('id', $roleName)->first();
            if ($role) {
                $user->roles()->sync($roleName);
            }
        }
    }
}

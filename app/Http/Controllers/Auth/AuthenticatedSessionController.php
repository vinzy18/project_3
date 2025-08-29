<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use App\Models\HRIS\MasterEmployee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create()
    {
        $user = auth()->user();
        // dd($user);
        if (!empty($user)) {
            return redirect()->intended(RouteServiceProvider::HOME);
        }
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {

        // $credentials_ldap = $request->only('samaccountname', 'password');
        // // dd(Auth::guard());
        // // Attempt LDAP authentication
        // if (Auth::guard('ldap')->attempt($credentials_ldap)) {
        //     // LDAP authentication successful
        //     $user = Auth::guard('ldap')->user();
        //     $this->syncRoles($user);
        //     $request->session()->regenerate();

        //     // Redirect on successful LDAP authentication
        //     return redirect()->intended(RouteServiceProvider::HOME);
        // } else {
        //     Auth::shouldUse('web');
        //     // dd(Auth::guard());
        //     // LDAP authentication failed
        //     if (!Auth::guard('web')->attempt($credentials_ldap, $request->filled('remember'))) {
        //         throw ValidationException::withMessages([
        //             'username' => trans('auth.failed'),
        //         ]);
        //         // Auth::shouldUse('ldap');

        //         // $currentGuard = Auth::guard();
        //         // dd($currentGuard);
        //     }
        // }

        $request->authenticate();
        $user = Auth::guard('ldap')->user();

        // dd($userWeb);
        // var_dump(($user));


        if($user){
            $employee = MasterEmployee::where('nik_karyawan', $user->nik)->first();
            $user = User::where('nik', $user->nik)->first();

            $email = null;

            if (empty($user->email)) {
                if (empty($employee->corporate_mail) || $employee->corporate_mail == '0' || $employee->corporate_mail == '0@gmail.com' || $employee->corporate_mail == '0aas@mail.com') {
                    $email = $employee->personal_mail;
                } else {
                    $email = $employee->corporate_mail;
                }
            } else {
                $email = $user->email;
            }
            
            User::where('nik', $user->nik)
                    ->update([
                        'employee_id' => $employee->hris_id,
                        'samaccountname' => strtolower($user->samaccountname),
                        'email' => $email,
                        'phone' => $employee->mobile_number,
                        'position' => $employee->position,
                        'department_id' => $employee->department_hris_id,
            ]);
        } else {
            $user = Auth::guard('web')->user();
        }

        $request->session()->regenerate();
        $request->session()->put('userid', $user->id);
        $request->session()->put('username', $user->samaccountname);
        $request->session()->put('nik', $user->nik);
        $request->session()->put('employee_id', $user->employee_id);

        // dd($user);
        // var_dump($user);

        // $request->session()->put($user);


        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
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
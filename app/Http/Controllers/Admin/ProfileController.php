<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

use App\Models\User;
use App\Models\HRIS\MasterEmployee;

class ProfileController extends Controller
{
    public function index()
    {
        $data = [
            "title" => "Profile",
            "user" => User::find(auth()->user()->id),
            "employee" => User::where('nik_karyawan', auth()->user()->nik)->first(),
        ];
        return view('profile.show', compact('data'));
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request)
    {
        if ($request->ajax()) {
            try {
                // Service Report Update
                $user = User::find(auth()->user()->id);
                $user->user_ttd = $request->input('sign_url');
                $user->save();
                
                $data = [
                    'error' => false,
                    'message' => 'Signature successfully updated.',
                ];

                return $data;
            } catch (\Throwable $th) {
                $data = [
                    'error' => true,
                    'message' => 'Error update signature: ' . $th->getMessage()
                ];
                return $data;
            }
        }
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current-password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
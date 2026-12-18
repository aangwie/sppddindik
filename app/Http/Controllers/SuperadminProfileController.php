<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Support\PasswordPolicy;
use App\Support\SessionSecurity;

class SuperadminProfileController extends Controller
{
    // Tampilkan Form Ganti Password
    public function edit()
    {
        return view('admin.profile.edit');
    }

    // Proses Update Password
    public function update(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', PasswordPolicy::rule()],
        ]);

        $user = Auth::user();

        $user->forceFill([
            'password' => Hash::make($request->password),
        ])->save();

        SessionSecurity::invalidateOtherSessions($user, $request->session()->getId());

        return back()->with('success', 'Password berhasil diperbarui!');
    }
}

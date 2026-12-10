<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChangePasswordController extends Controller
{
    // Display Change Password Form
    public function edit()
    {
        return view('account.change-password');
    }

    // Update Password
    public function update(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
            ],
        ]);

        // Get the currently logged-in user's account
        $user = User::findOrFail(Auth::id());

        // Save the new password
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('account.password.edit')
            ->with('success', 'Your password has been changed successfully!');
    }
}

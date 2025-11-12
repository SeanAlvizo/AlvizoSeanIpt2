<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserSettingsController extends Controller
{
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255','unique:users,email,'.$user->id],
        ]);
        $user->update($data);
        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'ok',
                'user' => ['name' => $user->name, 'email' => $user->email],
                'message' => 'Profile updated.',
            ]);
        }
        return back()->with('status', 'Profile updated.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'current_password' => ['required','string'],
            'password' => ['required','string','min:8','confirmed'],
        ]);
        if (!Hash::check($data['current_password'], $user->password)) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'The given data was invalid.',
                    'errors' => ['current_password' => ['Current password is incorrect.']],
                ], 422);
            }
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }
        $user->password = Hash::make($data['password']);
        $user->save();
        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'ok',
                'message' => 'Password updated.',
            ]);
        }
        return back()->with('status', 'Password updated.');
    }
}




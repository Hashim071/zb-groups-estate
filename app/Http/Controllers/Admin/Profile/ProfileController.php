<?php

namespace App\Http\Controllers\Admin\Profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;

class ProfileController extends Controller
{
    // Settings page dikhana (Jahan admin apni details dekh aur badal sake)
    public function edit()
    {
        $admin = Auth::guard('admin')->user(); // ya Auth::user()
        return view('admin.setting.edit_setting', compact('admin'));
    }

    // Profile Info Update (Name, Username, Email, Avatar)
    public function update(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:admins,username,' . $admin->id,
            'email' => 'required|email|unique:admins,email,' . $admin->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $admin->name = $request->name;
        $admin->username = $request->username;
        $admin->email = $request->email;

        // Avatar Image Upload Handling
        if ($request->hasFile('avatar')) {
            $image = $request->file('avatar');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/admins'), $imageName);

            // Purani image delete karna agar mojood ho
            if ($admin->avatar && File::exists(public_path('uploads/admins/' . $admin->avatar))) {
                File::delete(public_path('uploads/admins/' . $admin->avatar));
            }

            $admin->avatar = $imageName;
        }

        $admin->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Profile updated successfully!'
        ]);
    }

    // Password Update
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $admin = Auth::guard('admin')->user();

        if (!Hash::check($request->current_password, $admin->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Current password does not match!'
            ], 422);
        }

        $admin->password = Hash::make($request->password);
        $admin->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Password changed successfully!'
        ]);
    }
}

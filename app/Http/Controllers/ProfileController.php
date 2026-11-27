<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user)],
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'address' => 'required|string',
            'password' => 'nullable|string|min:8', // blank keeps the current password
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data); // role is not in $data, so it cannot be changed here

        return redirect()->route('profile')->with('success', 'Profile updated.');
    }
}

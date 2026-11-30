<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Display all users
    public function index()
    {
        $users = User::orderBy('id', 'desc')->get();

        return view('users.index', compact('users'));
    }

    // Show create user form
    public function create()
    {
        return view('users.create');
    }

    // Save new user
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => [
                'required',
                'min:3',
                'max:50',
                'unique:users,username',
            ],
            'full_name' => 'required|min:2|max:100',
            'password' => 'required|min:8|max:255',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'username.required' => 'Username is required.',
            'username.min' => 'Username must be at least 3 characters.',
            'username.max' => 'Username cannot exceed 50 characters.',
            'username.unique' => 'This username is already taken.',
            'full_name.required' => 'Full name is required.',
            'full_name.min' => 'Full name must be at least 2 characters.',
            'full_name.max' => 'Full name cannot exceed 100 characters.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'avatar.image' => 'Avatar must be an image.',
            'avatar.mimes' => 'Avatar must be JPG, JPEG, or PNG.',
            'avatar.max' => 'Avatar cannot exceed 2MB.',
        ]);

        $avatarName = null;

        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar');

            $avatarName = time() . '_' . uniqid() . '.' .
                $avatar->getClientOriginalExtension();

            File::ensureDirectoryExists(public_path('uploads/avatars'));

            $avatar->move(
                public_path('uploads/avatars'),
                $avatarName
            );
        }

        User::create([
            'name' => $validated['full_name'],
            'email' => $validated['username'],
            'username' => $validated['username'],
            'full_name' => $validated['full_name'],
            'password' => Hash::make($validated['password']),
            'avatar' => $avatarName,
            'created_at' => now(),
        ]);

        return redirect('/users')
            ->with('success', 'User account created successfully.');
    }

    // Show edit form
    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('users.edit', compact('user'));
    }

    // Update user
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'username' => [
                'required',
                'min:3',
                'max:50',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'full_name' => 'required|min:2|max:100',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'name' => $validated['full_name'],
            'email' => $validated['username'],
            'username' => $validated['username'],
            'full_name' => $validated['full_name'],
        ];

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                $oldAvatar = public_path(
                    'uploads/avatars/' . $user->avatar
                );

                if (File::exists($oldAvatar)) {
                    File::delete($oldAvatar);
                }
            }

            $avatar = $request->file('avatar');

            $avatarName = time() . '_' . uniqid() . '.' .
                $avatar->getClientOriginalExtension();

            File::ensureDirectoryExists(public_path('uploads/avatars'));

            $avatar->move(
                public_path('uploads/avatars'),
                $avatarName
            );

            $data['avatar'] = $avatarName;
        }

        $user->update($data);

        return redirect('/users')
            ->with('success', 'User account updated successfully.');
    }

    // Delete user
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Prevent deletion if user has recorded sales
        if ($user->sales()->exists()) {
            return redirect('/users')
                ->with(
                    'error',
                    'This user cannot be deleted because sales records are associated with this account.'
                );
        }

        if ($user->avatar) {
            $avatarPath = public_path(
                'uploads/avatars/' . $user->avatar
            );

            if (File::exists($avatarPath)) {
                File::delete($avatarPath);
            }
        }

        $user->delete();

        return redirect('/users')
            ->with('success', 'User account deleted successfully.');
    }
}

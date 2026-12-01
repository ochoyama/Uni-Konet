<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'department' => ['nullable', 'string', 'max:120'],
            'level' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'avatar' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'remove_avatar' => ['nullable', 'boolean'],
        ]);

        $avatarPath = $user->avatar_path;

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');

            if (!$file->isValid()) {
                return back()
                    ->withErrors(['avatar' => 'Unable to process the profile picture. Please try another image.'])
                    ->withInput();
            }

            $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $folder = 'avatars/' . now()->format('Y/m');
            $filename = Str::uuid() . '.' . $extension;
            $newPath = (string) Storage::disk('uploads')->putFileAs($folder, $file, $filename);

            if (!$newPath || !Storage::disk('uploads')->exists($newPath)) {
                return back()
                    ->withErrors(['avatar' => 'Unable to save profile picture to C:/unikonet_uploads.'])
                    ->withInput();
            }

            if ($avatarPath && Storage::disk('uploads')->exists($avatarPath)) {
                Storage::disk('uploads')->delete($avatarPath);
            }

            $avatarPath = $newPath;
        } elseif ($request->boolean('remove_avatar')) {
            if ($avatarPath && Storage::disk('uploads')->exists($avatarPath)) {
                Storage::disk('uploads')->delete($avatarPath);
            }

            $avatarPath = null;
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'department' => $validated['department'] ?? null,
            'level' => $validated['level'] ?? null,
            'whatsapp' => $validated['whatsapp'] ?? null,
            'avatar_path' => $avatarPath,
        ]);

        return back()->with('status', 'Profile updated!');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'role' => ['required', 'in:customer,kasir,manajer'],
            'avatar' => ['required', 'image', 'max:2048'],
        ], [
            'avatar.required' => 'Silakan pilih foto profil terlebih dahulu sebelum menyimpan.',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar && ! str_starts_with($user->avatar, 'data:')) {
                try {
                    Storage::disk('public')->delete($user->avatar);
                } catch (\Throwable) {
                }
            }

            $file = $request->file('avatar');

            if (app()->environment('production')) {
                $mime = $file->getMimeType() ?: 'image/jpeg';
                $data['avatar'] = 'data:'.$mime.';base64,'.base64_encode($file->get());
            } else {
                try {
                    $data['avatar'] = $file->store('avatars', 'public');
                } catch (\Throwable) {
                    $mime = $file->getMimeType() ?: 'image/jpeg';
                    $data['avatar'] = 'data:'.$mime.';base64,'.base64_encode($file->get());
                }
            }
        }

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function destroyAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->avatar) {
            if (! str_starts_with($user->avatar, 'data:')) {
                try {
                    Storage::disk('public')->delete($user->avatar);
                } catch (\Throwable) {
                }
            }
            $user->update(['avatar' => null]);
        }

        return back()->with('success', 'Foto profil berhasil dihapus.');
    }
}

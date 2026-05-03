<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();

        // Hapus foto lama kalau ada
        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

        $photoPath = $request->file('photo')->store('photos', 'public');

        $user->update(['photo' => $photoPath]);

        return back()->with('success', 'Foto profil berhasil diupdate!');
    }
}
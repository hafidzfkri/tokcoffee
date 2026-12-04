<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserProfile;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // Tampilkan halaman profile (edit)
    public function edit()
    {
        $profile = Auth::user()->profile;

        return view('profile.edit', compact('profile'));
    }

    // Simpan / update profile
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255', // Tambahkan validasi untuk name
            'gender' => 'required|in:Laki-laki,Perempuan',
            'birth_date' => 'required|date',
            'phone' => 'required|min:10',
        ]);

        UserProfile::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'name' => $request->name, // Tambahkan name
                'gender' => $request->gender,
                'birth_date' => $request->birth_date,
                'phone' => $request->phone,
            ]
        );

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profile berhasil diperbarui');
    }
}

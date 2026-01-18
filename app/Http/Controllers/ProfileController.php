<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = User::find(Auth::id());

        // 1. Validasi Data Diri
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'unit'  => 'nullable|string|max:255',
            'avatar'=> 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
        ]);

        // 2. Logic Upload Foto
        if ($request->hasFile('avatar')) {
            // Hapus foto lama jika ada (bukan default)
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            // Simpan foto baru
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        // 3. Update Text
        $user->name = $request->name;
        $user->email = $request->email;
        $user->unit = $request->unit;
        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            // Validasi: Minimal 8, Harus ada angka (regex), dan Konfirmasi
            'password' => [
                'required',
                'min:8',               // Minimal 8 Karakter (Standar Aman)
                'confirmed',           // Harus sama dengan field konfirmasi
                'regex:/[0-9]/'        // Wajib ada angka
            ],
        ], [
            'password.regex' => 'Password baru harus mengandung minimal satu angka.'
        ]);

        $user = User::find(Auth::id());

        // Cek password lama
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Password saat ini salah!');
        }

        // Simpan Password Baru
        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password berhasil diubah!');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminProfileController extends Controller
{
    /**
     * Tampilkan Halaman Edit Profil Akun Admin.
     */
    public function edit()
    {
        $user = Auth::user();

        return view('tpq.profile.edit', compact('user'));
    }

    /**
     * Update Informasi Profil, Foto Profil & Kata Sandi Akun.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];

        // Jika mengisi ganti password
        if ($request->filled('password') || $request->filled('current_password')) {
            $rules['current_password'] = ['required', 'current_password'];
            $rules['password'] = ['required', 'string', 'min:6', 'confirmed'];
        }

        $messages = [
            'name.required' => 'Nama lengkap pengguna wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Alamat email ini sudah digunakan oleh akun lain.',
            'avatar.image' => 'File foto profil harus berupa gambar.',
            'avatar.mimes' => 'Format foto profil harus JPG, JPEG, PNG, atau WEBP.',
            'avatar.max' => 'Ukuran foto profil maksimal 2MB.',
            'current_password.required' => 'Kata sandi saat ini wajib diisi untuk mengonfirmasi perubahan sandi.',
            'current_password.current_password' => 'Kata sandi saat ini yang Anda masukkan salah.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ];

        $validated = $request->validate($rules, $messages);

        // 1. Upload & Ganti Foto Profil
        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatarPath;
        }

        // 2. Perbarui Nama & Email
        $user->name = trim($validated['name']);
        $user->email = strtolower(trim($validated['email']));

        // 3. Perbarui Password jika diisi
        $passwordChanged = false;
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
            $passwordChanged = true;
        }

        $user->save();

        $successMessage = 'Alhamdulillah, profil akun admin berhasil diperbarui!';
        if ($passwordChanged) {
            $successMessage .= ' Kata sandi akun Anda juga telah sukses diubah.';
        }

        return redirect()->route('tpq.profile')->with('success', $successMessage);
    }

    /**
     * Hapus Foto Profil (Reset ke Avatar Inisial Bawaan).
     */
    public function destroyAvatar()
    {
        $user = Auth::user();

        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->avatar = null;
        $user->save();

        return redirect()->route('tpq.profile')->with('success', 'Foto profil berhasil dihapus dan dikembalikan ke avatar default.');
    }
}

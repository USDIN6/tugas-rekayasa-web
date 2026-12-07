<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Autentikasi manual menggunakan Session Laravel + Hash.
 * Tidak memakai Breeze/Jetstream/Fortify atau package lain.
 */
class AuthController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function showLogin()
    {
        // Sudah login? Langsung ke dashboard.
        if (session('admin_id')) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses login: cek kredensial lalu simpan status di session.
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
        ]);

        $user = User::where('email', $validated['email'])->first();

        // Verifikasi password menggunakan Hash — password tidak pernah disimpan polos.
        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password salah.']);
        }

        // Regenerasi ID session untuk mencegah session fixation.
        $request->session()->regenerate();
        $request->session()->put('admin_id', $user->id);
        $request->session()->put('admin_user', $user);

        return redirect()
            ->intended(route('admin.dashboard'))
            ->with('sukses', 'Selamat datang kembali, ' . $user->name . '!');
    }

    /**
     * Logout: hapus session lalu kembali ke halaman publik.
     */
    public function logout(Request $request)
    {
        $request->session()->forget(['admin_id', 'admin_user']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')->with('sukses', 'Kamu sudah logout.');
    }
}

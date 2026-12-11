<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // Menampilkan form login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Validasi + autentikasi ada di LoginRequest
    public function login(LoginRequest $request)
    {
        $request->authenticate();

        return redirect()->intended(route('dashboard'));
    }

    // Menampilkan form ubah password
    public function showChangePassword()
    {
        return view('portofolio.ubah-password');
    }

    // Memproses ubah password
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', 'different:current_password', Password::min(8)],
        ], [
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.confirmed'                => 'Konfirmasi password baru tidak cocok.',
            'password.different'                => 'Password baru harus berbeda dari password lama.',
            'password.min'                      => 'Password baru minimal 8 karakter.',
        ]);

        // cast 'hashed' di model User otomatis meng-hash password
        $request->user()->update(['password' => $request->password]);

        return back()->with('success', 'Password berhasil diubah.');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

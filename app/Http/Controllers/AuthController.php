<?php

namespace App\Http\Controllers;

use App\Models\CalonSiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return $this->redirectByRole();
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'nisn' => ['required', 'string', 'max:20', 'unique:calon_siswas,nisn'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'calon_siswa',
        ]);

        CalonSiswa::create([
            'user_id' => $user->id,
            'nisn' => $data['nisn'],
            'nama_lengkap' => $data['name'],
            'jenis_kelamin' => 'L', // dilengkapi nanti di form biodata
        ]);

        Auth::login($user);

        return redirect()->route('siswa.dashboard')
            ->with('status', 'Akun berhasil dibuat. Silakan lengkapi biodata & formulir pendaftaran.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectByRole()
    {
        return match (Auth::user()->role) {
            'admin', 'panitia' => redirect()->route('admin.dashboard'),
            default => redirect()->route('siswa.dashboard'),
        };
    }
}

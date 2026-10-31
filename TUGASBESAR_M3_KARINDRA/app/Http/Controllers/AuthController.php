<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function formMasuk()
    {
        return view('auth.login');
    }

    public function masuk(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'sandi' => 'required|string',
        ]);

        $login = trim($request->input('login'));
        $kolom = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'no_hp';
        if ($kolom === 'no_hp') {
            $login = preg_replace('/[^0-9]/', '', $login);
        }

        if (Auth::attempt([$kolom => $login, 'password' => $request->input('sandi')], $request->boolean('ingat'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('pelanggan.index'));
        }

        return back()
            ->withErrors(['login' => 'Email/No. HP atau kata sandi salah.'])
            ->onlyInput('login');
    }

    public function formDaftar()
    {
        return view('auth.daftar');
    }

    public function daftar(Request $request)
    {
        $request->merge(['no_hp' => preg_replace('/[^0-9]/', '', (string) $request->input('no_hp'))]);

        $data = $request->validate([
            'nama'   => 'required|min:3',
            'email'  => 'required|email|unique:pengguna,email',
            'no_hp'  => ['required', 'regex:/^08[0-9]{8,12}$/', 'unique:pengguna,no_hp'],
            'sandi'  => 'required|min:6',
            'ulangi' => 'required|same:sandi',
        ], [
            'nama.required'  => 'Nama minimal 3 karakter.',
            'nama.min'       => 'Nama minimal 3 karakter.',
            'email.required' => 'Format email tidak valid.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email atau No. HP sudah terdaftar.',
            'no_hp.required' => 'No. HP harus diawali 08 dan berisi 10-14 digit.',
            'no_hp.regex'    => 'No. HP harus diawali 08 dan berisi 10-14 digit.',
            'no_hp.unique'   => 'Email atau No. HP sudah terdaftar.',
            'sandi.required' => 'Kata sandi minimal 6 karakter.',
            'sandi.min'      => 'Kata sandi minimal 6 karakter.',
            'ulangi.required' => 'Ulangi kata sandi tidak sama.',
            'ulangi.same'    => 'Ulangi kata sandi tidak sama.',
        ]);

        User::create([
            'nama'     => $data['nama'],
            'email'    => $data['email'],
            'no_hp'    => $data['no_hp'],
            'password' => Hash::make($data['sandi']),
        ]);

        return redirect()->route('login')->with('sukses', 'Akun berhasil dibuat. Silakan masuk.');
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}

@extends('layouts.auth')
@section('judul', 'Masuk')

@section('isi')
    <h1>Masuk ke Laundry Abah</h1>
    <div class="garis"></div>

    @if (session('sukses'))
        <div class="pesan pesan-ok">{{ session('sukses') }}</div>
    @endif
    @if ($errors->any())
        <div class="pesan pesan-error">{{ $errors->first() }}</div>
    @endif

    <form method="post" action="{{ route('masuk') }}">
        @csrf
        <label for="login">Email atau No. HP</label>
        <input type="text" id="login" name="login" value="{{ old('login') }}" required>

        <label for="sandi">Kata sandi</label>
        <input type="password" id="sandi" name="sandi" required>

        <div class="baris-opsi">
            <label class="cek"><input type="checkbox" name="ingat"> Ingat saya</label>
            <details class="lupa">
                <summary>Lupa kata sandi?</summary>
                <p>Hubungi admin Laundry Abah untuk mengatur ulang kata sandi.</p>
            </details>
        </div>

        <button type="submit" class="tombol tombol-penuh">Lanjut</button>
    </form>

    <p class="bawah">Belum punya akun? <a href="{{ route('daftar') }}"><b>Daftar sekarang</b></a></p>
@endsection

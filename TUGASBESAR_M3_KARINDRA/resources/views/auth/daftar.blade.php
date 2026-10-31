@extends('layouts.auth')
@section('judul', 'Daftar')

@section('isi')
    <h1>Daftar Laundry Abah</h1>
    <div class="garis"></div>

    @if ($errors->any())
        <div class="pesan pesan-error">{{ $errors->first() }}</div>
    @endif

    <form method="post" action="{{ url('/daftar') }}">
        @csrf
        <label for="nama">Nama lengkap</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>

        <label for="no_hp">No. HP</label>
        <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" required>

        <label for="sandi">Kata sandi</label>
        <input type="password" id="sandi" name="sandi" required>

        <label for="ulangi">Ulangi kata sandi</label>
        <input type="password" id="ulangi" name="ulangi" required>

        <button type="submit" class="tombol tombol-penuh jarak">Daftar</button>
    </form>

    <p class="bawah">Sudah punya akun? <a href="{{ route('login') }}"><b>Masuk</b></a></p>
@endsection

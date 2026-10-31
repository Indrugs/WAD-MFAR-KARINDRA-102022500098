@extends('layouts.app')
@php($ubah = $pelanggan->exists)
@section('judul', $ubah ? 'Ubah Pelanggan' : 'Tambah Pelanggan')

@section('isi')
<div class="panel panel-form">
    <h1>{{ $ubah ? 'Ubah Pelanggan' : 'Tambah Pelanggan' }}</h1>
    <div class="garis garis-kiri"></div>

    @if ($errors->any())
        <div class="pesan pesan-error">{{ $errors->first() }}</div>
    @endif

    <form method="post" action="{{ $ubah ? route('pelanggan.update', $pelanggan) : route('pelanggan.store') }}">
        @csrf
        @if ($ubah)
            @method('PUT')
        @endif

        <label for="nama">Nama lengkap</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $pelanggan->nama) }}" required>

        <label for="no_telepon">No. telepon</label>
        <input type="text" id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $pelanggan->no_telepon) }}" placeholder="08xxxxxxxxxx" required>

        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="3" required>{{ old('alamat', $pelanggan->alamat) }}</textarea>

        <label for="catatan">Catatan penanganan khusus (opsional)</label>
        <textarea id="catatan" name="catatan" rows="3" maxlength="500" placeholder="Contoh: pakaian sutra jangan diperas">{{ old('catatan', $pelanggan->catatan) }}</textarea>

        <div class="aksi-form">
            <button type="submit" class="tombol">Simpan</button>
            <a class="tombol tombol-putih" href="{{ route('pelanggan.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection

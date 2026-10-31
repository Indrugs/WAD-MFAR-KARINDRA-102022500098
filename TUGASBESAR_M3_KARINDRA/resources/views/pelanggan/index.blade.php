@extends('layouts.app')
@section('judul', 'Data Pelanggan')

@section('isi')
<div class="panel">
    <div class="panel-kepala">
        <div>
            <h1>Data Pelanggan</h1>
            <div class="garis garis-kiri"></div>
            <p class="sub-kiri">Kelola biodata, nomor telepon, dan catatan penanganan khusus pakaian.</p>
        </div>
        <a class="tombol" href="{{ route('pelanggan.create') }}">Tambah pelanggan</a>
    </div>

    @if (session('sukses'))
        <div class="pesan pesan-ok">{{ session('sukses') }}</div>
    @endif

    @if ($konfirmasi)
        <div class="pesan pesan-error konfirmasi">
            <form method="post" action="{{ route('pelanggan.destroy', $konfirmasi) }}">
                @csrf
                @method('DELETE')
                Hapus pelanggan <b>{{ $konfirmasi->nama }}</b>? Data tidak bisa dikembalikan.
                <button type="submit" class="tombol tombol-merah tombol-kecil">Ya, hapus</button>
                <a class="tombol tombol-putih tombol-kecil" href="{{ route('pelanggan.index') }}">Batal</a>
            </form>
        </div>
    @endif

    <form method="get" action="{{ route('pelanggan.index') }}" class="cari">
        <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama atau no. telepon">
        <button type="submit" class="tombol tombol-biru">Cari</button>
        @if ($cari != '')
            <a class="tombol tombol-putih" href="{{ route('pelanggan.index') }}">Reset</a>
        @endif
    </form>

    <div class="tabel-bungkus">
        <table>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>No. telepon</th>
                <th>Alamat</th>
                <th>Catatan penanganan</th>
                <th>Aksi</th>
            </tr>
            @forelse ($daftar as $p)
                <tr>
                    <td>PLG{{ str_pad($p->id_pelanggan, 4, '0', STR_PAD_LEFT) }}</td>
                    <td><b>{{ $p->nama }}</b></td>
                    <td>{{ $p->no_telepon }}</td>
                    <td>{{ $p->alamat }}</td>
                    <td>{{ $p->catatan != '' ? $p->catatan : '-' }}</td>
                    <td class="aksi">
                        <a class="tombol tombol-putih tombol-kecil" href="{{ route('pelanggan.edit', $p) }}">Ubah</a>
                        <a class="tombol tombol-hapus tombol-kecil" href="{{ route('pelanggan.index', ['hapus' => $p->id_pelanggan]) }}">Hapus</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="kosong">Belum ada data pelanggan.</td></tr>
            @endforelse
        </table>
    </div>
</div>
@endsection

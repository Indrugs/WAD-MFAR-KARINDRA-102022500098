<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - Laundry Abah</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="app">

<div class="topbar">
    <div class="brand"><span class="titik"></span> Laundry Abah</div>
    <div>
        <span class="nama-user">{{ auth()->user()->nama }}</span>
        <form method="post" action="{{ route('keluar') }}">
            @csrf
            <button type="submit" class="tombol tombol-putih tombol-kecil">Keluar</button>
        </form>
    </div>
</div>

<div class="isi">
    @yield('isi')
</div>

</body>
</html>

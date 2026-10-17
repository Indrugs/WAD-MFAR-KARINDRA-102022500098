<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar - Laundry Abah</title>
  <link rel="stylesheet" href="login.css">
</head>
<body>
  <main>
    <section class="kartu">
      <div class="ikon"></div>
      <h1>Daftar ke Laundry Abah</h1>
      <hr class="garis">
      <p class="sub">Buat akun untuk memesan layanan dan melihat status cucian Anda.</p>

      <form id="formDaftar" action="daftar.php" method="post">
        <label for="nama">Nama lengkap</label>
        <div class="input-wrap">
          <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
        </div>

        <label for="email">Email</label>
        <div class="input-wrap">
          <input type="text" id="email" name="email" placeholder="Masukkan Email" required>
        </div>

        <label for="telepon">No. HP</label>
        <div class="input-wrap">
          <input type="text" id="telepon" name="telepon" placeholder="Masukkan No. HP" required>
        </div>

        <label for="sandi">Kata sandi</label>
        <div class="input-wrap">
          <input type="password" id="sandi" name="sandi" placeholder="Minimal 6 karakter" required minlength="6">
        </div>

        <label for="konfirmasi">Konfirmasi kata sandi</label>
        <div class="input-wrap">
          <input type="password" id="konfirmasi" name="konfirmasi" placeholder="Ulangi kata sandi" required>
        </div>

        <p class="pesan error" id="pesan" role="alert"></p>
        <button type="submit" class="tombol">Daftar</button>
      </form>

      <p class="daftar">Sudah punya akun? <a href="login.html">Masuk</a></p>
    </section>
  </main>
</body>
</html>

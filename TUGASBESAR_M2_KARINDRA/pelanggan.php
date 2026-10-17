<?php
include 'auth.php';
include 'koneksi.php';

$cari = trim($_GET['cari'] ?? '');
if ($cari !== '') {
    $like = "%$cari%";
    $stmt = $koneksi->prepare("SELECT * FROM pelanggan WHERE nama LIKE ? OR telepon LIKE ? OR email LIKE ? ORDER BY nama");
    $stmt->bind_param("sss", $like, $like, $like);
} else {
    $stmt = $koneksi->prepare("SELECT * FROM pelanggan ORDER BY nama");
}
$stmt->execute();
$data = $stmt->get_result();
$jumlah = $data->num_rows;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Pelanggan - Laundry Abah</title>
  <link rel="stylesheet" href="login.css">
  <link rel="stylesheet" href="pelanggan.css">
</head>
<body class="halaman">
  <header class="bar">
    <a class="logo" href="pelanggan.php">Laundry Abah</a>
    <div class="bar-kanan">
      <span><?= e($_SESSION['nama']) ?> (<?= e($_SESSION['peran']) ?>)</span>
      <a href="logout.php">Keluar</a>
    </div>
  </header>

  <main class="isi">
    <div class="judul">
      <div>
        <h1>Data Pelanggan</h1>
        <p><?= $jumlah ?> pelanggan<?= $cari !== '' ? ' ditemukan untuk "' . e($cari) . '"' : ' terdaftar' ?></p>
      </div>
      <a class="tombol-kecil" href="pelanggan_form.php">Tambah pelanggan</a>
    </div>

    <form class="cari" method="get">
      <input type="text" name="cari" value="<?= e($cari) ?>" placeholder="Cari nama, no. HP, atau email">
      <button type="submit">Cari</button>
      <?php if ($cari !== ''): ?><a href="pelanggan.php">Reset</a><?php endif; ?>
    </form>

    <?php if (isset($_GET['ok'])): ?>
      <p class="notif ok"><?= e($_GET['ok']) ?></p>
    <?php elseif (isset($_GET['err'])): ?>
      <p class="notif err"><?= e($_GET['err']) ?></p>
    <?php endif; ?>

    <div class="tabel-wrap">
      <table>
        <thead>
          <tr>
            <th>Nama</th><th>No. HP</th><th>Email</th><th>Alamat</th><th>Catatan khusus pakaian</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($jumlah === 0): ?>
          <tr><td colspan="6" class="kosong">Belum ada data pelanggan. Klik "Tambah pelanggan" untuk memulai.</td></tr>
        <?php else: while ($r = $data->fetch_assoc()): ?>
          <tr>
            <td><strong><?= e($r['nama']) ?></strong></td>
           <td><?= e($r['telepon'] ?: '-') ?></td>
            <td><?= e($r['email'] ?: '-') ?></td>
            <td><?= e($r['alamat'] ?: '-') ?></td>
            <td><?= e($r['catatan_khusus'] ?: '-') ?></td>
            <td class="aksi">
              <a href="pelanggan_form.php?id=<?= (int)$r['id'] ?>">Ubah</a>
              <a class="hapus" href="pelanggan_hapus.php?id=<?= (int)$r['id'] ?>">Hapus</a>
            </td>
          </tr>
        <?php endwhile; endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>

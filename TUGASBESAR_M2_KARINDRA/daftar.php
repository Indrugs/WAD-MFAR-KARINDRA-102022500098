<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: register.html'); exit(); }

function gagal($pesan) {
    die($pesan . '<br><br><a href="register.php">Kembali ke halaman daftar</a>');
}

$nama       = trim($_POST['nama'] ?? '');
$email      = trim($_POST['email'] ?? '');
$telepon    = trim($_POST['telepon'] ?? '');
$sandi      = $_POST['sandi'] ?? '';
$konfirmasi = $_POST['konfirmasi'] ?? '';

if ($nama === '' || $email === '' || $telepon === '' || $sandi === '') gagal('Harap isi semua kolom.');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) gagal('Format email tidak valid.');
if (!preg_match('/^[0-9+]{8,15}$/', $telepon)) gagal('No. HP harus 8-15 digit angka.');
if (strlen($sandi) < 6) gagal('Kata sandi minimal 6 karakter.');
if ($sandi !== $konfirmasi) gagal('Konfirmasi kata sandi tidak sama.');

$cek = $koneksi->prepare("SELECT id FROM pengguna WHERE email = ? OR telepon = ?");
$cek->bind_param("ss", $email, $telepon);
$cek->execute();
if ($cek->get_result()->num_rows > 0) gagal('Email atau No. HP sudah terdaftar.');
$cek->close();

$hash = password_hash($sandi, PASSWORD_DEFAULT);
$stmt = $koneksi->prepare("INSERT INTO pengguna (nama, email, telepon, password, peran) VALUES (?, ?, ?, ?, 'pelanggan')");
$stmt->bind_param("ssss", $nama, $email, $telepon, $hash);

if ($stmt->execute()) {
    echo 'Pendaftaran berhasil.<br><br><a href="login.html">Masuk sekarang</a>';
    exit();
}
gagal('Gagal mendaftar: ' . $stmt->error);

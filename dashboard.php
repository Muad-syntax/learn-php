<?php
session_start();
// 1. pengecekan status login(Gatekeeper)
if(!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    // jika belum login, tendang kembali ke halaman login
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h1>Selamat Datang, <?= htmlspecialchars($_SESSION['nama_lengkap']); ?>!</h1>
    <p>Status Hak Akses (Role): <strong><?= htmlspecialchars($_SESSION['role']); ?></strong></p>
    <strong>
        <p>
            <hr>
            <h3>Menu Navigasi Aplikasi:</h3>
            <ul>
                <li><a href="tampil_data.php">Kelola Data Siswa (CRUD)</a></li>
                <li><a href="tambah_data.php">Tambah Data Siswa</a></li>
                <li><a href="logout.php" onclick="return confirm('Yakin inign keluar?')">Logout</a></li>
            </ul>
            <hr>
        </p>
        <em>Halaman ini aman dan hanya di akses setelah berhasil melewati proses logiin</em>
    </strong>
</body>
</html>
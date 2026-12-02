<?php
// 1. memulai session agat php mengenali sesi mana yang sedang aktif
session_start();

// 2. mengosongkan data array session
$_SESSION = [];

// 3. menghancurkan variabel session
session_unset();

// 4. menghancurkan session di server
session_destroy();

// 5. arahkan pengguna kembali ke halaman login dengan pesan
header("Location: login.php?pesan=logoun_berhasil");
exit();
?>
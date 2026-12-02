<?php
require_once "koneksi/koneksi.php";

$pesan = '';

if(isset($_POST['tombol_register'])){
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $password = $_POST['password'];

    // 0. validasi input ENUM
    $role_valid = ['admin', 'siswa'];
    $role_input = $_POST['role'];
    if(!in_array($role_input, $role_valid, true)){
        die("Error: Role tidak valid");
    }
    $role = mysqli_real_escape_string($koneksi, $_POST['role']);

    // 1. Validasi input tidak boleh kosong
    if(empty($username) || empty($password) || empty($nama_lengkap) || empty($role)){
        $pesan = "Semua kolom wajib diisi!";
    } else {
        // 2. Cek apakah username sudah pernah digunakan
        $cek_user = mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$username'");
        if(mysqli_num_rows($cek_user) > 0){
            $pesan = "Username sudah terdaftar, gunakan username lain!";
        } else {
            // 3. Enkripsi (Hash) password sebelum disimpan
            $password_aman = password_hash($password, PASSWORD_DEFAULT);

            // 4. Simpan ke database
            $query =  "INSERT INTO user (username, password, nama_lengkap, role) VALUES ('$username', '$password_aman', '$nama_lengkap', '$role')";

            if(mysqli_query($koneksi, $query)){
                $pesan = "Registrasi berhasil! Silahkan <a href='login.php'>Login</a>";
            } else {
                $pesan = "Gagal mendaftar: " . mysqli_error($koneksi);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <h2>Form Registrasi Pengguna</h2>
    <?php if ($pesan != ''): ?>
        <p style="color: blue;"><?= $pesan; ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="nama_lengkap">
            <label for="">Nama Lengkap:</label>
            <input type="text" name="nama_lengkap" required>
        </div>
        <br>
        <div class="username">
            <label for="">Username:</label>
            <input type="text" name="username" required>
        </div>
        <br>
        <div class="password">
            <label for="">Password:</label>
            <input type="password" name="password" required>
        </div>
        <br>
        <div class="role">
            <label for="">Role:</label>
            <select name="role" id="">
                <option value="admin">Admin</option>
                <option value="siswa">Siswa</option>
            </select>
        </div>
        <br>
        <button type="submit" name="tombol_register" class="btn">
            Daftar Akun
        </button>
    </form>
    <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
</body>
</html>
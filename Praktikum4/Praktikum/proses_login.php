<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama     = $_POST['nama'];
    $password = $_POST['password'];

    // Mencari user yang nama dan passwordnya cocok
    $query  = "SELECT * FROM users WHERE nama='$nama' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        // Jika data ditemukan
        echo "<script>
                alert('Login Berhasil! Selamat Datang $nama');
                window.location.href = 'index.php';
              </script>";
    } else {
        // Jika data tidak ditemukan
        echo "<script>
                alert('Nama atau Password salah!');
                window.history.back();
              </script>";
    }
}
?>.

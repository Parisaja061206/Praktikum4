<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mengambil data dari atribut 'name' di HTML
    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // Query untuk memasukkan data ke tabel users
    $query = "INSERT INTO users (nama, email, password) VALUES ('$nama', '$email', '$password')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Registrasi Berhasil! Silakan Login.');
                window.location.href = '2. Login Page.html';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
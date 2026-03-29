<?php
include 'koneksi.php';
$nama = $_POST['nama_proyek'];
$desc = $_POST['deskripsi'];
$kat  = $_POST['kategori'];

$query = "INSERT INTO proyek (nama_proyek, deskripsi, kategori) VALUES ('$nama', '$desc', '$kat')";
if(mysqli_query($conn, $query)){
    header("location:index.php");
} else {
    echo "Gagal tambah data";
}
?>
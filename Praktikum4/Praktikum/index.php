<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Kolaborasa - CRUD</title>
    <link rel="stylesheet" href="(1). Style.css"> </head>
<body>
    <h2>Daftar Proyek Kolaborasa</h2>
    
    <a href="tambah_proyek.html" style="background: #28a745; color: white; padding: 10px; text-decoration: none;">+ Tambah Proyek Baru</a>
    <br><br>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <tr>
            <th>No</th>
            <th>Nama Proyek</th>
            <th>Deskripsi</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $data = mysqli_query($conn, "SELECT * FROM proyek");
        while($row = mysqli_fetch_array($data)){
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['nama_proyek']; ?></td>
            <td><?php echo $row['deskripsi']; ?></td>
            <td><?php echo $row['kategori']; ?></td>
            <td>
                <a href="edit_proyek.php?id=<?php echo $row['id']; ?>">Edit</a> | 
                <a href="hapus_proyek.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>  
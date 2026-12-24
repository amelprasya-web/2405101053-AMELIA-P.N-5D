<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="judul perpustakaan">
    <h1>Sistem Informasi Perpustakaan</h1>
    <h2>Data Anggota Perpustakaan</h2>
    <p>Perpustakaan Kota Madiun</p>
</div>

<main class="container">
    <h3>Daftar Anggota</h3>

    <div class="table-wrapper">
        <table class="table">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>NIK</th>
                <th>Alamat</th>
                <th>No. HP</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
            </tr>

            <?php
            include "koneksi.php";

            $query_mysql = mysqli_query($conn, "SELECT * FROM perpustakaan");

            while ($data = mysqli_fetch_assoc($query_mysql)) {
            ?>
            <tr>
                <td><?= htmlspecialchars($data['id']); ?></td>
                <td><?= htmlspecialchars($data['nama']); ?></td>
                <td><?= htmlspecialchars($data['nik']); ?></td>
                <td><?= htmlspecialchars($data['alamat']); ?></td>
                <td><?= htmlspecialchars($data['no_hp']); ?></td>
                <td><?= htmlspecialchars($data['tanggal_lahir']); ?></td>
                <td><?= htmlspecialchars($data['jenis_kelamin']); ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</main>

</body>
</html>
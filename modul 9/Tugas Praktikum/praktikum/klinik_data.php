<?php
include "koneksi.php";
atas("Data Pasien Klinik");
echo "<p><a href='kklinik.php'>+ Tambah Pasien</a></p>";
tabel($conn, "klinik", ["ID","Nama Pasien","Tanggal Lahir","Jenis Kelamin","No. HP","Alamat","Keluhan"]);
echo "</body></html>";

<?php
include "koneksi.php";
atas("Data Servis Motor");
echo "<p><a href='Services_motor.php'>+ Tambah Servis</a></p>";
tabel($conn, "service_motor", ["ID","Nama Pemilik","No. HP","Merek","Tipe","No. Polisi","Keluhan","Tanggal Servis","Biaya"]);
echo "</body></html>";

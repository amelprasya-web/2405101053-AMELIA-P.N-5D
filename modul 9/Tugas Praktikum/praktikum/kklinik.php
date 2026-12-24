<?php
include "koneksi.php";
$kolom = ["nama_pasien"=>["Nama Pasien","text"], "tanggal_lahir"=>["Tanggal Lahir","date"], "jenis_kelamin"=>["Jenis Kelamin","text"], "no_hp"=>["No. HP","text"], "alamat"=>["Alamat","text"], "keluhan"=>["Keluhan","text"]];
formulir($conn, "klinik", $kolom, "klinik_data.php");
atas("Formulir Pasien");
isian($kolom);
echo "</body></html>";

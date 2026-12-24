<?php
include "koneksi.php";
$kolom = ["nama_pemilik"=>["Nama Pemilik","text"], "no_hp"=>["No. HP","text"], "merek_motor"=>["Merek Motor","text"], "tipe_motor"=>["Tipe Motor","text"], "nomor_polisi"=>["Nomor Polisi","text"], "keluhan"=>["Keluhan","text"], "tanggal_servis"=>["Tanggal Servis","date"], "biaya"=>["Biaya","number"]];
formulir($conn, "service_motor", $kolom, "Services_motor_data.php");
atas("Formulir Servis Motor");
isian($kolom);
echo "</body></html>";

<?php
$conn = mysqli_connect("localhost", "root", "", "db_gabungan");
if (!$conn) die("Koneksi gagal: " . mysqli_connect_error());

function atas($judul) {
    echo "<!DOCTYPE html><html lang='id'><head><meta charset='UTF-8'><title>$judul</title><link rel='stylesheet' href='style.css'></head><body>";
    echo "<div class='judul'><h1>$judul</h1></div><nav><a href='index.php'>Beranda</a><a href='data_perpustakaan.php'>Perpustakaan</a><a href='klinik_data.php'>Klinik</a><a href='Services_motor_data.php'>Servis Motor</a></nav>";
}

function tabel($conn, $nama, $judulKolom) {
    echo "<table class='table'><tr>";
    foreach ($judulKolom as $j) echo "<th>$j</th>";
    echo "</tr>";
    $hasil = mysqli_query($conn, "SELECT * FROM $nama ORDER BY id");
    while ($baris = mysqli_fetch_row($hasil)) {
        echo "<tr>";
        foreach ($baris as $nilai) echo "<td>" . htmlspecialchars($nilai ?? "") . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// kolom: nama_kolom => [label, tipe input]
function formulir($conn, $nama, $kolom, $kembali) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $daftar = implode(",", array_keys($kolom));
        $tanda = implode(",", array_fill(0, count($kolom), "?"));
        $nilai = [];
        foreach ($kolom as $k => $v) $nilai[] = $_POST[$k];
        $q = mysqli_prepare($conn, "INSERT INTO $nama ($daftar) VALUES ($tanda)");
        mysqli_stmt_bind_param($q, str_repeat("s", count($nilai)), ...$nilai);
        mysqli_stmt_execute($q);
        header("Location: $kembali");
        exit;
    }
}

function isian($kolom) {
    echo "<form method='post'>";
    foreach ($kolom as $k => [$label, $tipe]) {
        echo "<label>$label</label>";
        if ($k == "jenis_kelamin") echo "<select name='$k'><option>Laki-laki</option><option>Perempuan</option></select>";
        else echo "<input type='$tipe' name='$k' required>";
    }
    echo "<button type='submit'>Simpan</button></form>";
}

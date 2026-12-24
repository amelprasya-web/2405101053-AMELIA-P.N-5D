<?php
require 'koneksi.php';
header('Content-Type: application/json');
$d = json_decode(file_get_contents('php://input'), true);
$nama = trim($d['customer'] ?? '');
$alamat = trim($d['address'] ?? '');
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $nama === '' || $alamat === '' || empty($d['items'])) {
    http_response_code(400);
    exit('{}');
}
// Harga diambil dari database, bukan dari browser
$cari = $db->prepare('SELECT nama, harga FROM produk WHERE id = ?');
$total = 0;
$rincian = [];
foreach ($d['items'] as $item) {
    $cari->execute([(int)($item['id'] ?? 0)]);
    $p = $cari->fetch();
    $qty = (int)($item['qty'] ?? 0);
    if (!$p || $qty < 1 || $qty > 100) {
        http_response_code(400);
        exit('{}');
    }
    $total += $p['harga'] * $qty;
    $rincian[] = $p['nama'] . ' (x' . $qty . ')';
}
$db->prepare('INSERT INTO pesanan (pelanggan, kota, alamat, rincian, total, pembayaran) VALUES (?,?,?,?,?,?)')
   ->execute([$nama, $d['city'] ?? '', $alamat, implode(', ', $rincian), $total, $d['payment'] ?? '']);
echo json_encode(['id' => 'RT-' . (1000 + $db->lastInsertId())]);

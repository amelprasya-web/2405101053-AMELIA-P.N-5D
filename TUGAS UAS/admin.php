<?php
session_start();
require 'koneksi.php';
function e($t) { return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8'); }
$_SESSION['token'] ??= bin2hex(random_bytes(16));
$pesan = '';
$kirim = ['Disiapkan di Toko', 'Dalam Pengantaran GPS', 'Selesai Diterima'];
$bayar = ['Belum Dibayar', 'Lunas'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) exit('Sesi tidak valid, muat ulang halaman.');
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'login') {
        $q = $db->prepare('SELECT password FROM admin WHERE username = ?');
        $q->execute([$_POST['username'] ?? '']);
        $hash = $q->fetchColumn();
        if ($hash && password_verify($_POST['password'] ?? '', $hash)) {
            session_regenerate_id(true);
            $_SESSION['admin'] = $_POST['username'];
            header('Location: admin.php');
            exit;
        }
        $pesan = 'Username atau password salah.';
    } elseif (isset($_SESSION['admin'])) {
        if ($aksi === 'logout') {
            session_destroy();
        } elseif ($aksi === 'tambah') {
            $db->prepare('INSERT INTO produk (nama, kategori, harga, gambar, deskripsi) VALUES (?,?,?,?,?)')
               ->execute([$_POST['nama'], $_POST['kategori'], (int)$_POST['harga'], $_POST['gambar'], $_POST['deskripsi']]);
        } elseif ($aksi === 'hapus') {
            $db->prepare('DELETE FROM produk WHERE id = ?')->execute([(int)$_POST['id']]);
        } elseif ($aksi === 'status' && in_array($_POST['status_kirim'], $kirim) && in_array($_POST['status_bayar'], $bayar)) {
            $db->prepare('UPDATE pesanan SET status_kirim = ?, status_bayar = ? WHERE id = ?')
               ->execute([$_POST['status_kirim'], $_POST['status_bayar'], (int)$_POST['id']]);
        } elseif ($aksi === 'password' && strlen($_POST['baru']) >= 8) {
            $db->prepare('UPDATE admin SET password = ? WHERE username = ?')
               ->execute([password_hash($_POST['baru'], PASSWORD_DEFAULT), $_SESSION['admin']]);
        }
        header('Location: admin.php');
        exit;
    }
}
$token = '<input type="hidden" name="token" value="' . $_SESSION['token'] . '">';
function pilihan($daftar, $aktif) {
    foreach ($daftar as $v) echo '<option' . ($v === $aktif ? ' selected' : '') . '>' . e($v) . '</option>';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin RotiKita</title>
<style>
body{font-family:sans-serif;background:#fff8ee;color:#222;max-width:1000px;margin:auto;padding:20px}
section{background:#fff;padding:18px;border-radius:12px;margin-bottom:18px;overflow-x:auto}
input,select,button{padding:8px;margin:3px;border:1px solid #ccc;border-radius:8px}
button{background:#a85a1f;color:#fff;border:0;cursor:pointer}
table{width:100%;border-collapse:collapse}td,th{border-bottom:1px solid #eee;padding:8px;text-align:left}
</style>
</head>
<body>
<?php if (!isset($_SESSION['admin'])): ?>
<section>
  <h2>Login Admin</h2>
  <p><?= e($pesan) ?></p>
  <form method="post"><?= $token ?><input type="hidden" name="aksi" value="login">
    <input name="username" placeholder="Username" required>
    <input name="password" type="password" placeholder="Password" required>
    <button>Masuk</button>
  </form>
  <a href="index.php">Kembali ke website</a>
</section>
<?php else: ?>
<h1>Panel Admin RotiKita</h1>
<form method="post"><?= $token ?><a href="index.php">Lihat website</a> <button name="aksi" value="logout">Keluar</button></form>

<section>
  <h2>Pesanan</h2>
  <table>
    <tr><th>ID</th><th>Pelanggan</th><th>Pesanan</th><th>Total</th><th>Status</th></tr>
    <?php foreach ($db->query('SELECT * FROM pesanan ORDER BY id DESC') as $o): ?>
    <tr>
      <td>RT-<?= 1000 + $o['id'] ?></td>
      <td><?= e($o['pelanggan']) ?><br><small><?= e($o['alamat']) ?> (<?= e($o['kota']) ?>)</small></td>
      <td><?= e($o['rincian']) ?></td>
      <td>Rp <?= number_format($o['total'], 0, ',', '.') ?><br><small><?= e($o['pembayaran']) ?></small></td>
      <td><form method="post"><?= $token ?><input type="hidden" name="id" value="<?= $o['id'] ?>">
        <select name="status_bayar"><?php pilihan($bayar, $o['status_bayar']); ?></select>
        <select name="status_kirim"><?php pilihan($kirim, $o['status_kirim']); ?></select>
        <button name="aksi" value="status">Simpan</button></form></td>
    </tr>
    <?php endforeach; ?>
  </table>
</section>

<section>
  <h2>Produk</h2>
  <form method="post"><?= $token ?>
    <input name="nama" placeholder="Nama roti" required>
    <select name="kategori"><?php pilihan(['Roti Manis', 'Pastry & Croissant', 'Roti Sobek & Tawar'], ''); ?></select>
    <input name="harga" type="number" min="1000" placeholder="Harga" required>
    <input name="gambar" type="url" placeholder="Link gambar" required>
    <input name="deskripsi" placeholder="Deskripsi" required>
    <button name="aksi" value="tambah">Tambah</button>
  </form>
  <table>
    <?php foreach ($db->query('SELECT * FROM produk ORDER BY id DESC') as $p): ?>
    <tr><td><?= e($p['nama']) ?></td><td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
      <td><form method="post"><?= $token ?><input type="hidden" name="id" value="<?= $p['id'] ?>"><button name="aksi" value="hapus">Hapus</button></form></td></tr>
    <?php endforeach; ?>
  </table>
</section>

<section>
  <h2>Ganti Password</h2>
  <form method="post"><?= $token ?>
    <input name="baru" type="password" minlength="8" placeholder="Password baru" required>
    <button name="aksi" value="password">Ganti</button>
  </form>
</section>
<?php endif; ?>
</body>
</html>

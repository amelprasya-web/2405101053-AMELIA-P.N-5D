CREATE DATABASE IF NOT EXISTS rotikita CHARACTER SET utf8mb4;
USE rotikita;
CREATE TABLE admin (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) UNIQUE NOT NULL, password VARCHAR(255) NOT NULL);
CREATE TABLE produk (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL, kategori VARCHAR(50) NOT NULL, harga INT NOT NULL, gambar VARCHAR(500) NOT NULL, deskripsi TEXT NOT NULL);
CREATE TABLE pesanan (id INT AUTO_INCREMENT PRIMARY KEY, pelanggan VARCHAR(100) NOT NULL, kota VARCHAR(30) NOT NULL, alamat VARCHAR(255) NOT NULL, rincian TEXT NOT NULL, total INT NOT NULL, pembayaran VARCHAR(50) NOT NULL, status_bayar VARCHAR(20) NOT NULL DEFAULT 'Belum Dibayar', status_kirim VARCHAR(40) NOT NULL DEFAULT 'Disiapkan di Toko', dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
INSERT INTO admin (username, password) VALUES ('admin', '$2y$10$3HF/fwjRB59QMin1iuxbbelukeJXZwMiK8YRdLkcqaqOA1vmCfZ.G');
INSERT INTO produk (nama, kategori, harga, gambar, deskripsi) VALUES
('Roti Sobek Cokelat Keju','Roti Sobek & Tawar',24000,'https://images.unsplash.com/photo-1586444248902-2f64eddc13df?auto=format&fit=crop&w=600&q=80','Roti sobek lembut dengan isian cokelat lumer dan taburan keju gurih.'),
('Butter Croissant','Pastry & Croissant',18000,'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=600&q=80','Lapisan pastry renyah di luar dan bersarang lembut dengan aroma mentega.'),
('Roti Abon Sapi Pedas','Roti Manis',14000,'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=600&q=80','Roti manis empuk berlapis saus gurih dan abon sapi pilihan.'),
('Cinnamon Roll Glaze','Roti Manis',19000,'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=600&q=80','Gulungan roti kayu manis hangat dengan glaze manis lembut.'),
('Roti Tawar Gandum Utuh','Roti Sobek & Tawar',20000,'https://images.unsplash.com/photo-1549931319-a545dcf3bc73?auto=format&fit=crop&w=600&q=80','Roti tawar padat serat cocok untuk sarapan sehat dan toast.'),
('Almond Danish Pastry','Pastry & Croissant',21000,'https://images.unsplash.com/photo-1608198093002-ad4e005484ec?auto=format&fit=crop&w=600&q=80','Pastry renyah dengan krim almond dan irisan kacang almond panggang.');

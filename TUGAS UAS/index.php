<?php
require 'koneksi.php';
$rotiCatalog = $db->query('SELECT id, nama AS name, kategori AS category, harga AS price, gambar AS img, deskripsi AS `desc` FROM produk ORDER BY id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>RotiKita Indonesia - Toko Roti </title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <style>
    :root {
      --bg-cream: hwb(323 96% 1%);
      --bg-dark: #ffffff;
      --bg-surface: hwb(0 100% 0%);
      --bg-card-dark: #1e1b18;
      --accent: #08f4ec;
      --accent-hover: hsl(187, 98%, 51%);
      --accent-soft: #fdf2e9;
      --text-main: #1f1a17;
      --text-muted: hsl(180, 5%, 12%);
      --border: hsl(244, 85%, 47%);
      --success: lab(7.35% 0.47 0.16);
      --warning: hsl(315, 94%, 53%);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: var(--bg-cream);
      color: var(--text-main);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    h1, h2, h3, .brand-font {
      font-family: 'Playfair Display', serif;
    }

    /* NAVBAR */
    .navbar {
      position: sticky;
      top: 0;
      z-index: 1000;
      background: rgba(20, 18, 16, 0.96);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      color: #ffffff;
    }

    .nav-inner {
      max-width: 1280px;
      margin: 0 auto;
      padding: 14px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      flex-wrap: wrap;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      color: #ffffff;
      text-decoration: none;
    }

    .brand-badge {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      background: var(--accent);
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
    }

    .brand-title {
      font-size: 20px;
      font-weight: 800;
      letter-spacing: 0.3px;
    }

    .brand-sub {
      font-size: 10px;
      color: #d6c7b2;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      display: block;
      font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 6px;
      flex-wrap: wrap;
    }

    .nav-btn {
      background: transparent;
      border: 1px solid transparent;
      color: #e5ddd2;
      padding: 8px 14px;
      border-radius: 999px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 12.5px;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      transition: all 0.2s ease;
    }

    .nav-btn:hover {
      color: #ffffff;
      background: rgba(255, 255, 255, 0.08);
    }

    .nav-btn.active {
      background: var(--accent);
      color: #ffffff;
      box-shadow: 0 4px 14px rgba(184, 93, 25, 0.35);
    }

    .cart-trigger {
      background: #ffffff;
      color: var(--bg-dark);
      border: none;
      padding: 9px 16px;
      border-radius: 999px;
      font-size: 12.5px;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: transform 0.2s ease;
    }

    .cart-trigger:hover {
      transform: translateY(-1px);
    }

    .cart-count {
      background: var(--accent);
      color: #ffffff;
      border-radius: 999px;
      padding: 1px 7px;
      font-size: 11px;
      font-weight: 800;
    }

    /* PAGE SECTIONS */
    .container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 36px 24px 64px;
      width: 100%;
    }

    .page-view {
      display: none;
      animation: fadeSlide 0.28s ease;
    }

    .page-view.active {
      display: block;
    }

    @keyframes fadeSlide {
      from { opacity: 0; transform: translateY(8px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* HERO HOME */
    .hero-box {
      background: linear-gradient(120deg, rgba(20, 18, 16, 0.92), rgba(20, 18, 16, 0.72)),
                  url('https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1400&q=80') center/cover;
      border-radius: 24px;
      padding: 56px 40px;
      color: #ffffff;
      display: grid;
      grid-template-columns: 1.3fr 0.7fr;
      gap: 32px;
      align-items: center;
      margin-bottom: 36px;
      box-shadow: 0 20px 45px rgba(20, 18, 16, 0.16);
    }

    .hero-tag {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(184, 93, 25, 0.25);
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: #fbd38d;
      padding: 6px 14px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 700;
      margin-bottom: 16px;
    }

    .hero-title {
      font-size: clamp(32px, 4.4vw, 52px);
      line-height: 1.15;
      margin-bottom: 16px;
    }

    .hero-desc {
      color: #e6dfd5;
      font-size: 15px;
      line-height: 1.65;
      margin-bottom: 24px;
      max-width: 560px;
    }

    .btn-primary {
      background: var(--accent);
      color: #ffffff;
      border: none;
      padding: 12px 22px;
      border-radius: 999px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: background 0.2s ease, transform 0.2s ease;
    }

    .btn-primary:hover {
      background: var(--accent-hover);
      transform: translateY(-1px);
    }

    .btn-secondary {
      background: #ffffff;
      color: var(--text-main);
      border: 1px solid var(--border);
      padding: 11px 20px;
      border-radius: 999px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: all 0.2s ease;
    }

    .btn-secondary:hover {
      border-color: var(--accent);
      color: var(--accent);
    }

    .hero-card {
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 20px;
      padding: 24px;
    }

    .hero-stat-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin-top: 14px;
    }

    .hero-stat {
      background: rgba(0, 0, 0, 0.28);
      padding: 14px;
      border-radius: 14px;
    }

    .hero-stat strong {
      font-size: 20px;
      display: block;
      color: #fbd38d;
    }

    .hero-stat span {
      font-size: 11.5px;
      color: #d6c7b2;
    }

    /* SECTION HEADERS & GRIDS */
    .section-top {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      gap: 16px;
      margin-bottom: 24px;
      flex-wrap: wrap;
    }

    .section-top h2 {
      font-size: 28px;
      color: var(--text-main);
    }

    .section-top p {
      color: var(--text-muted);
      font-size: 13.5px;
    }

    .filter-bar {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
      margin-bottom: 24px;
    }

    .filter-chip {
      background: #ffffff;
      border: 1px solid var(--border);
      color: var(--text-main);
      padding: 8px 16px;
      border-radius: 999px;
      font-size: 12.5px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .filter-chip.active,
    .filter-chip:hover {
      background: var(--accent);
      color: #ffffff;
      border-color: var(--accent);
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
      gap: 22px;
    }

    .product-card {
      background: var(--bg-surface);
      border: 1px solid var(--border);
      border-radius: 18px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      box-shadow: 0 6px 20px rgba(31, 26, 23, 0.04);
      transition: transform 0.22s ease, box-shadow 0.22s ease;
    }

    .product-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 14px 28px rgba(31, 26, 23, 0.09);
    }

    .product-img {
      width: 100%;
      height: 185px;
      object-fit: cover;
      background: #f3ece2;
    }

    .product-body {
      padding: 18px;
      display: flex;
      flex-direction: column;
      gap: 8px;
      flex-grow: 1;
    }

    .product-cat {
      font-size: 11px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: var(--accent);
    }

    .product-name {
      font-size: 18px;
      color: var(--text-main);
    }

    .product-desc {
      font-size: 12.5px;
      color: var(--text-muted);
      line-height: 1.5;
      flex-grow: 1;
    }

    .product-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-top: 12px;
      border-top: 1px solid var(--border);
      margin-top: 6px;
    }

    .product-price {
      font-size: 15px;
      font-weight: 800;
      color: var(--text-main);
    }

    /* GPS TRACKING LAYOUT */
    .gps-layout {
      display: grid;
      grid-template-columns: 380px 1fr;
      gap: 24px;
      background: #ffffff;
      border: 1px solid var(--border);
      border-radius: 22px;
      padding: 24px;
      box-shadow: 0 12px 30px rgba(31, 26, 23, 0.05);
    }

    .gps-panel {
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .field-group label {
      display: block;
      font-size: 12px;
      font-weight: 700;
      color: var(--text-main);
      margin-bottom: 6px;
    }

    .field-group input,
    .field-group select,
    .field-group textarea {
      width: 100%;
      padding: 10px 13px;
      border: 1px solid var(--border);
      border-radius: 12px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 13px;
      color: var(--text-main);
      background: #fffdfa;
    }

    .field-group input:focus,
    .field-group select:focus,
    .field-group textarea:focus {
      outline: none;
      border-color: var(--accent);
    }

    .btn-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
    }

    .gps-telemetry {
      background: var(--accent-soft);
      border: 1px solid #f2d5b8;
      border-radius: 16px;
      padding: 14px;
      font-size: 12.5px;
      line-height: 1.6;
    }

    .coord-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px;
      margin-top: 10px;
    }

    .coord-box {
      background: #ffffff;
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 8px 10px;
    }

    .coord-box span {
      font-size: 10.5px;
      color: var(--text-muted);
      display: block;
    }

    .coord-box strong {
      font-family: monospace;
      font-size: 12.5px;
      color: var(--text-main);
    }

    .gps-img-stage {
      position: relative;
      width: 100%;
      height: 520px;
      border-radius: 18px;
      overflow: hidden;
      border: 1px solid var(--border);
      background: #eef2f6;
    }

    .gps-bg-canvas {
      width: 100%;
      height: 100%;
      display: block;
      user-select: none;
    }

    .gps-top-bar {
      position: absolute;
      top: 12px;
      left: 12px;
      right: 12px;
      z-index: 5;
      display: flex;
      flex-direction: column;
      gap: 8px;
      pointer-events: none;
    }

    .gps-search-pill {
      pointer-events: auto;
      background: #ffffff;
      border-radius: 999px;
      padding: 8px 14px;
      display: flex;
      align-items: center;
      gap: 10px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.16);
      max-width: 420px;
    }

    .gps-search-pill i {
      color: #5f6368;
      font-size: 13px;
    }

    .gps-search-pill input {
      border: none;
      outline: none;
      background: transparent;
      flex: 1;
      font-size: 12.5px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      color: #1f1a17;
    }

    .gps-mic-btn {
      background: #f1f3f4;
      border: none;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      color: #1a73e8;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    .gps-quick-chips {
      pointer-events: auto;
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
    }

    .gps-chip {
      background: #ffffff;
      color: #202124;
      border: 1px solid #dadce0;
      border-radius: 999px;
      padding: 6px 12px;
      font-size: 11.5px;
      font-weight: 700;
      cursor: pointer;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.12);
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }

    .gps-chip.active {
      background: #1a73e8;
      color: #ffffff;
      border-color: #1a73e8;
    }

    .gps-route-svg {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      z-index: 2;
      pointer-events: none;
    }

    .map-pin {
      position: absolute;
      transform: translate(-50%, -50%);
      z-index: 4;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 3px;
      pointer-events: none;
      transition: left 0.25s linear, top 0.25s linear;
    }

    .map-pin i {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #ffffff;
      border: 2.5px solid #ffffff;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.32);
      font-size: 13px;
    }

    .map-pin span {
      background: rgba(20, 18, 16, 0.88);
      color: #ffffff;
      font-size: 10px;
      font-weight: 700;
      padding: 2px 7px;
      border-radius: 999px;
      white-space: nowrap;
    }

    .pin-outlet i { background: #202124; }
    .pin-dest i { background: #15803d; }
    .pin-courier i { background: #b85d19; }

    .gps-go-btn {
      position: absolute;
      right: 16px;
      bottom: 54px;
      z-index: 5;
      background: #1a73e8;
      color: #ffffff;
      border: none;
      border-radius: 999px;
      padding: 10px 16px;
      font-size: 12px;
      font-weight: 800;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      box-shadow: 0 8px 20px rgba(26, 115, 232, 0.4);
    }

    .gps-bottom-bar {
      position: absolute;
      left: 12px;
      right: 12px;
      bottom: 12px;
      z-index: 5;
      background: rgba(20, 18, 16, 0.9);
      color: #ffffff;
      border-radius: 12px;
      padding: 8px 14px;
      font-size: 11.5px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    .gps-bottom-bar code {
      font-family: monospace;
      color: #fbd38d;
    }

    /* ABOUT & ADMIN */
    .info-card {
      background: #ffffff;
      border: 1px solid var(--border);
      border-radius: 22px;
      padding: 28px;
      box-shadow: 0 8px 24px rgba(31, 26, 23, 0.04);
      margin-bottom: 24px;
    }

    .about-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      margin-top: 20px;
    }

    .about-item {
      background: var(--bg-cream);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 20px;
    }

    .about-item i {
      font-size: 20px;
      color: var(--accent);
      margin-bottom: 10px;
      display: block;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 18px;
      margin-bottom: 24px;
    }

    .stat-card {
      background: #ffffff;
      border: 1px solid var(--border);
      border-radius: 18px;
      padding: 20px;
    }

    .stat-card span {
      font-size: 12px;
      color: var(--text-muted);
      font-weight: 600;
    }

    .stat-card strong {
      display: block;
      font-size: 24px;
      margin-top: 6px;
      color: var(--text-main);
    }

    .table-wrap {
      overflow-x: auto;
      background: #ffffff;
      border: 1px solid var(--border);
      border-radius: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 13px;
    }

    th, td {
      padding: 14px 16px;
      text-align: left;
      border-bottom: 1px solid var(--border);
    }

    th {
      background: #faf6f0;
      font-size: 11.5px;
      text-transform: uppercase;
      letter-spacing: 0.7px;
      color: var(--text-muted);
    }

    .badge {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 700;
    }

    .badge-paid {
      background: #dcfce7;
      color: var(--success);
    }

    .badge-process {
      background: #fef3c7;
      color: var(--warning);
    }

    /* CART DRAWER */
    .drawer-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.55);
      display: none;
      justify-content: flex-end;
      z-index: 2000;
    }

    .drawer-backdrop.open {
      display: flex;
    }

    .drawer-panel {
      width: 100%;
      max-width: 430px;
      background: #ffffff;
      height: 100%;
      padding: 24px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      overflow-y: auto;
    }

    .cart-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 0;
      border-bottom: 1px solid var(--border);
      gap: 10px;
    }

    .qty-box {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .qty-btn {
      width: 26px;
      height: 26px;
      border-radius: 8px;
      border: 1px solid var(--border);
      background: var(--bg-cream);
      font-weight: 800;
      cursor: pointer;
    }

    footer {
      background: var(--bg-dark);
      color: #cfc5b8;
      padding: 24px;
      text-align: center;
      font-size: 12.5px;
      margin-top: auto;
    }

    @media (max-width: 960px) {
      .hero-box, .gps-layout, .about-grid, .stats-grid {
        grid-template-columns: 1fr;
      }
      #indonesia-map {
        height: 380px;
      }
    }

    /* LOGIN ADMIN - tambahan integrasi */
    .admin-login-overlay {
      position: fixed; inset: 0; z-index: 5000;
      display: none; align-items: center; justify-content: center;
      padding: 20px; background: rgba(20,18,16,.78);
      backdrop-filter: blur(5px);
    }
    .admin-login-overlay.open { display: flex; }
    .admin-login-card {
      width: 100%; max-width: 430px; background: #fff;
      border: 1px solid var(--border); border-radius: 24px;
      padding: 32px; box-shadow: 0 20px 60px rgba(0,0,0,.25);
    }
    .admin-login-logo {
      width: 58px; height: 58px; margin: 0 auto 14px;
      display: grid; place-items: center; border-radius: 17px;
      background: var(--accent); color: white; font-size: 25px;
    }
    .admin-login-card h2 { text-align:center; margin-bottom:7px; font-size:27px; }
    .admin-login-card .login-caption { text-align:center; color:#777; font-size:13px; margin-bottom:24px; }
    .admin-login-card .field-group { margin-bottom:15px; }
    .admin-login-card .btn-primary { width:100%; justify-content:center; margin-top:5px; }
    .login-error { display:none; margin-top:13px; padding:10px 12px; border-radius:10px; background:#fee2e2; color:#b91c1c; font-size:12px; }
    .login-error.show { display:block; }
    .admin-panel-actions { display:flex; justify-content:flex-end; margin:-8px 0 18px; }
    .admin-logout-btn { border:1px solid var(--border); background:#fff; border-radius:999px; padding:9px 15px; cursor:pointer; font-weight:700; }
    .login-demo { text-align:center; color:#777; font-size:11px; line-height:1.6; margin-top:16px; }

  </style>
</head>
<body>

  <!-- NAVBAR UTAMA -->
  <header class="navbar">
    <div class="nav-inner">
      <a class="brand" onclick="switchPage('home')">
        <div class="brand-badge"><i class="fa-solid fa-bread-slice"></i></div>
        <div>
          <span class="brand-title brand-font">RotiKita</span>
          <span class="brand-sub">Bakery &amp; GPS Indonesia</span>
        </div>
      </a>

      <nav class="nav-links" aria-label="Navigasi Utama">
        <button class="nav-btn active" id="tab-home" onclick="switchPage('home')">
          <i class="fa-solid fa-house"></i><span>HOME</span>
        </button>
        <button class="nav-btn" id="tab-produk" onclick="switchPage('produk')">
          <i class="fa-solid fa-croissant"></i><span>PRODUK ROTI</span>
        </button>
        <button class="nav-btn" id="tab-lacak" onclick="switchPage('lacak')">
          <i class="fa-solid fa-location-dot"></i><span>LACAK PESANAN</span>
        </button>
        <button class="nav-btn" id="tab-tentang" onclick="switchPage('tentang')">
          <i class="fa-solid fa-circle-info"></i><span>TENTANG APLIKASI PEMESANAN</span>
        </button>
        <button class="nav-btn" id="tab-admin" onclick="switchPage('admin')">
          <i class="fa-solid fa-user-shield"></i><span>PANEL ADMIN</span>
        </button>
      </nav>

      <button class="cart-trigger" onclick="toggleCart(true)">
        <i class="fa-solid fa-bag-shopping"></i>
        <span>Keranjang</span>
        <span class="cart-count" id="cart-badge">0</span>
      </button>
    </div>
  </header>

  <!-- FORM LOGIN ADMIN: hanya diperlukan untuk membuka Panel Admin -->
  <div class="admin-login-overlay" id="admin-login-overlay" role="dialog" aria-modal="true" aria-labelledby="admin-login-title">
    <div class="admin-login-card">
      <div class="admin-login-logo"><i class="fa-solid fa-bread-slice"></i></div>
      <h2 id="admin-login-title">Login Panel Admin</h2>
      <p class="login-caption">Masuk untuk mengelola toko RotiKita</p>
      <form id="admin-login-form">
        <div class="field-group">
          <label for="admin-login-username">Username Admin</label>
          <input type="text" id="admin-login-username" autocomplete="username" placeholder="Masukkan username" required />
        </div>
        <div class="field-group">
          <label for="admin-login-password">Password</label>
          <input type="password" id="admin-login-password" autocomplete="current-password" placeholder="Masukkan password" required />
        </div>
        <button type="submit" class="btn-primary"><i class="fa-solid fa-right-to-bracket"></i> Masuk ke Panel Admin</button>
        <div class="login-error" id="admin-login-error" role="alert">Username atau password salah. Silakan coba lagi.</div>
      </form>
      <div class="login-demo">Akun demo<br>&nbsp; </div>
      <button type="button" class="btn-secondary" onclick="closeAdminLogin()" style="width:100%;justify-content:center;margin-top:15px;">Kembali ke Website</button>
    </div>
  </div>

  <main class="container">

    <!-- 1. HOME -->
    <section class="page-view active" id="page-home">
      <div class="hero-box">
        <div>
          <div class="hero-tag"><i class="fa-solid fa-location-crosshairs"></i> Terhubung GPS Indonesia &amp; Pelacakan Kurir</div>
          <h1 class="hero-title">Roti Hangat Setiap Hari
          </h1>
          <p class="hero-desc">
            Pesan roti artisan, roti manis, dan pastry segar dari outlet terdekat di Indonesia. Pantau pergerakan kurir secara langsung di peta GPS setelah pesanan dibuat.
          </p>
          <div style="display:flex; gap:12px; flex-wrap:wrap;">
            <button class="btn-primary" onclick="switchPage('produk')">
              <i class="fa-solid fa-bread-slice"></i> Lihat Produk Roti
            </button>
            <button class="btn-secondary" onclick="switchPage('lacak')">
              <i class="fa-solid fa-map-location-dot"></i> Lacak Pesanan GPS
            </button>
          </div>
        </div>

        <div class="hero-card">
          <h3 style="font-size:18px; margin-bottom:6px;">Cakupan Outlet &amp; GPS</h3>
          <p style="font-size:12.5px; color:#d6c7b2;">Koordinat rute pengiriman aktif lintas kota di Indonesia.</p>
          <div class="hero-stat-grid">
            <div class="hero-stat">
              <strong>10+</strong>
              <span>Varian Roti Segar</span>
            </div>
            <div class="hero-stat">
              <strong>4 Kota</strong>
              <span>Jakarta, Surabaya, Yogya, Jepara</span>
            </div>
            <div class="hero-stat">
              <strong>Real-Time</strong>
              <span>Koordinat Lat/Lng</span>
            </div>
            <div class="hero-stat">
              <strong>Instan</strong>
              <span>Terhubung Panel Admin</span>
            </div>
          </div>
        </div>
      </div>

      <div class="section-top">
        <div>
          <h2>Roti Unggulan Hari Ini</h2>
          <p>Klik tombol pesan untuk menambahkan roti ke keranjang pemesanan.</p>
        </div>
        <button class="btn-secondary" onclick="switchPage('produk')">Semua Produk Roti &rarr;</button>
      </div>
      <div class="product-grid" id="home-featured-grid"></div>
    </section>

    <!-- 2. PRODUK ROTI -->
    <section class="page-view" id="page-produk">
      <div class="section-top">
        <div>
          <h2>Katalog Produk Roti</h2>
          <p>Pilih kategori roti favorit Anda lalu lanjutkan pemesanan.</p>
        </div>
      </div>

      <div class="filter-bar">
        <button class="filter-chip active" onclick="filterRoti('Semua', this)">Semua Roti</button>
        <button class="filter-chip" onclick="filterRoti('Roti Manis', this)">Roti Manis</button>
        <button class="filter-chip" onclick="filterRoti('Roti Sobek & Tawar', this)">Roti Sobek &amp; Tawar</button>
        <button class="filter-chip" onclick="filterRoti('Pastry & Croissant', this)">Pastry &amp; Croissant</button>
      </div>

      <div class="product-grid" id="catalog-roti-grid"></div>
    </section>

    <!-- 3. LACAK PESANAN GABUNGKAN GPS INDONESIA PADA LOKASI -->
    <section class="page-view" id="page-lacak">
      <div class="section-top">
        <div>
          <h2>Lacak Pesanan &amp; GPS Indonesia</h2>
          <p>Gabungkan titik lokasi pelanggan, GPS perangkat, dan rute kurir pada peta Indonesia.</p>
        </div>
      </div>

      <div class="gps-layout">
        <div class="gps-panel">
          <div class="field-group">
            <label for="track-id-input">ID Pesanan</label>
            <div style="display:flex; gap:8px;">
              <input type="text" id="track-id-input" value="RT-1001" placeholder="Contoh: RT-1001" />
              <button type="button" class="btn-primary" style="padding:10px 16px;" onclick="loadOrderToGPS()">Cari</button>
            </div>
          </div>

          <div class="field-group">
            <label for="gps-city-select">Wilayah &amp; Outlet Pengirim (Indonesia)</label>
            <select id="gps-city-select" onchange="selectCityRoute(this.value)">
              <option value="jakarta">DKI Jakarta — Jl. M.H. Thamrin, Jakarta Pusat</option>
              <option value="surabaya">Jawa Timur — Jl. Tunjungan, Kota Surabaya</option>
              <option value="yogyakarta">DI Yogyakarta — Jl. Malioboro, Yogyakarta</option>
              <option value="jepara">Jawa Tengah — Jl. Pemuda, Kab. Jepara</option>
            </select>
          </div>

          <div class="field-group">
            <label for="gps-dest-input">Lokasi Tujuan Pelanggan</label>
            <input type="text" id="gps-dest-input" value="Bundaran HI - Menteng, Jakarta Pusat" onchange="updateDestLabel()" />
          </div>

          <div class="btn-row">
            <button type="button" class="btn-primary" onclick="startGPSTracking()">
              <i class="fa-solid fa-play"></i> Lacak GPS Kurir
            </button>
            <button type="button" class="btn-secondary" onclick="useMyDeviceGPS()">
              <i class="fa-solid fa-location-crosshairs"></i> Lokasi GPS Saya
            </button>
          </div>

          <div class="btn-row">
            <button type="button" class="btn-secondary" onclick="showFullIndonesiaMap()">
              <i class="fa-solid fa-earth-asia"></i> Peta Indonesia
            </button>
            <button type="button" class="btn-secondary" onclick="resetGPSTracking()">
              <i class="fa-solid fa-rotate-right"></i> Reset Posisi
            </button>
          </div>

          <div class="gps-telemetry">
            <div style="font-weight:800; color:var(--accent);" id="gps-status-badge">Status: Siap Melacak GPS</div>
            <div id="gps-current-loc" style="margin-top:4px;"><strong>Titik Lokasi:</strong> Outlet RotiKita Indonesia</div>
            <div id="gps-eta-info" style="color:var(--text-muted);"><strong>Estimasi Tiba:</strong> 12 Menit</div>
            <div id="gps-order-summary" style="margin-top:6px; font-size:12px; color:#3d352e;"></div>

            <div class="coord-grid">
              <div class="coord-box">
                <span>Latitude</span>
                <strong id="gps-lat">-6.193125</strong>
              </div>
              <div class="coord-box">
                <span>Longitude</span>
                <strong id="gps-lng">106.821810</strong>
              </div>
              <div class="coord-box">
                <span>Kecepatan</span>
                <strong id="gps-speed">0 km/jam</strong>
              </div>
              <div class="coord-box">
                <span>Progres Rute</span>
                <strong id="gps-progress">0%</strong>
              </div>
            </div>
          </div>
        </div>

        <div>
          <div class="gps-img-stage" id="gps-img-stage" role="region" aria-label="Peta GPS Pelacakan Pesanan">
            <canvas id="gps-map-canvas" width="900" height="540" class="gps-bg-canvas"></canvas>

            <div class="gps-top-bar">
              <div class="gps-search-pill">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="map-overlay-search" placeholder="Cari jalan atau titik lokasi di peta..." oninput="highlightMapSearch(this.value)" />
                <button type="button" onclick="useMyDeviceGPS()" title="Gunakan GPS Saya" class="gps-mic-btn">
                  <i class="fa-solid fa-location-crosshairs"></i>
                </button>
              </div>
              <div class="gps-quick-chips">
                <button type="button" class="gps-chip active" onclick="setMapOverlayMode('Delivery', this)"><i class="fa-solid fa-motorcycle"></i> Delivery</button>
                <button type="button" class="gps-chip" onclick="setMapOverlayMode('Outlet', this)"><i class="fa-solid fa-store"></i> Outlet Roti</button>
                <button type="button" class="gps-chip" onclick="setMapOverlayMode('GPS Aktif', this)"><i class="fa-solid fa-satellite-dish"></i> GPS Aktif</button>
              </div>
            </div>

            <svg id="gps-route-svg" class="gps-route-svg" viewBox="0 0 1000 600" preserveAspectRatio="none">
              <polyline id="svg-full-route" points="220,430 390,340 560,260 740,180" fill="none" stroke="#1a73e8" stroke-width="6" stroke-dasharray="12,10" stroke-linecap="round" />
              <polyline id="svg-traveled-route" points="220,430" fill="none" stroke="#b85d19" stroke-width="7" stroke-linecap="round" />
            </svg>

            <div id="pin-outlet" class="map-pin pin-outlet" style="left: 22%; top: 71%;" title="Titik Outlet Roti">
              <i class="fa-solid fa-bread-slice"></i>
              <span>Outlet</span>
            </div>

            <div id="pin-dest" class="map-pin pin-dest" style="left: 74%; top: 30%;" title="Lokasi Tujuan Pelanggan">
              <i class="fa-solid fa-house"></i>
              <span id="pin-dest-label">Tujuan</span>
            </div>

            <div id="pin-courier" class="map-pin pin-courier" style="left: 22%; top: 71%;" title="Posisi Kurir GPS">
              <i class="fa-solid fa-motorcycle"></i>
              <span>Kurir</span>
            </div>

            <button type="button" class="gps-go-btn" onclick="startGPSTracking()" title="Mulai Lacak GPS Kurir">
              <i class="fa-solid fa-diamond-turn-right"></i>
              <span>GO</span>
            </button>

            <div class="gps-bottom-bar">
              <span id="overlay-status-text"><i class="fa-solid fa-circle-dot"></i> Mode: Delivery &bull; Siap Lacak GPS</span>
              <code id="overlay-coord-badge">-6.193125, 106.821810</code>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. TENTANG APLIKASI PEMESANAN -->
    <section class="page-view" id="page-tentang">
      <div class="info-card">
        <h2>Tentang Aplikasi Pemesanan RotiKita</h2>
        <p style="color:var(--text-muted); margin-top:10px; line-height:1.7; font-size:14px;">
          Aplikasi ini dirancang untuk memudahkan pelanggan memilih produk roti, melakukan pemesanan cepat melalui keranjang, memantau pengiriman dengan integrasi koordinat GPS Indonesia pada peta interaktif, serta mengelola status pesanan melalui Panel Admin.
        </p>

        <div class="about-grid">
          <div class="about-item">
            <i class="fa-solid fa-bread-slice"></i>
            <h3 style="font-size:17px; margin-bottom:6px;">Katalog Roti Terstruktur</h3>
            <p style="font-size:12.5px; color:var(--text-muted); line-height:1.55;">
              Menyediakan filter kategori roti, detail harga, dan pengelolaan jumlah item langsung di keranjang.
            </p>
          </div>
          <div class="about-item">
            <i class="fa-solid fa-map-location-dot"></i>
            <h3 style="font-size:17px; margin-bottom:6px;">GPS Lokasi Indonesia</h3>
            <p style="font-size:12.5px; color:var(--text-muted); line-height:1.55;">
              Mendukung pengambilan lokasi GPS perangkat (Geolocation), rute kota di Indonesia, dan simulasi gerak kurir.
            </p>
          </div>
          <div class="about-item">
            <i class="fa-solid fa-sliders"></i>
            <h3 style="font-size:17px; margin-bottom:6px;">Kontrol Panel Admin</h3>
            <p style="font-size:12.5px; color:var(--text-muted); line-height:1.55;">
              Admin dapat melihat rekap pesanan, mengubah status pembayaran, memperbarui tahap pengantaran, dan menambah produk roti baru.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- 5. PANEL ADMIN -->
    <section class="page-view" id="page-admin">
      <div class="admin-panel-actions"><button type="button" class="admin-logout-btn" onclick="adminLogout()"><i class="fa-solid fa-right-from-bracket"></i> Keluar dari Admin</button></div>
      <div class="section-top">
        <div>
          <h2>Panel Admin Toko Roti</h2>
          <p>Kelola status pesanan, status pengantaran GPS, dan tambahkan produk roti baru.</p>
        </div>
      </div>

      <div class="stats-grid">
        <div class="stat-card">
          <span>Total Pesanan Masuk</span>
          <strong id="admin-total-orders">0</strong>
        </div>
        <div class="stat-card">
          <span>Total Nilai Pesanan</span>
          <strong id="admin-total-revenue">Rp 0</strong>
        </div>
        <div class="stat-card">
          <span>Pesanan Dalam Pengantaran</span>
          <strong id="admin-active-deliveries">0</strong>
        </div>
      </div>

      <div class="info-card">
        <h3 style="font-size:20px; margin-bottom:14px;">Tambah Produk Roti Baru</h3>
        <form onsubmit="addNewRotiProduct(event)" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap:12px; align-items:end;">
          <div class="field-group">
            <label for="new-roti-name">Nama Roti</label>
            <input type="text" id="new-roti-name" required placeholder="Contoh: Roti Susu Cokelat" />
          </div>
          <div class="field-group">
            <label for="new-roti-cat">Kategori</label>
            <select id="new-roti-cat">
              <option value="Roti Manis">Roti Manis</option>
              <option value="Roti Sobek & Tawar">Roti Sobek &amp; Tawar</option>
              <option value="Pastry & Croissant">Pastry &amp; Croissant</option>
            </select>
          </div>
          <div class="field-group">
            <label for="new-roti-price">Harga (Rp)</label>
            <input type="number" id="new-roti-price" required min="1000" step="500" value="15000" />
          </div>
          <div class="field-group">
            <label for="new-roti-desc">Deskripsi Singkat</label>
            <input type="text" id="new-roti-desc" required placeholder="Lembut dan dipanggang segar" />
          </div>
          <button type="submit" class="btn-primary">
            <i class="fa-solid fa-plus"></i> Simpan Roti
          </button>
        </form>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>ID Order</th>
              <th>Pelanggan &amp; Tujuan</th>
              <th>Item Roti</th>
              <th>Total</th>
              <th>Pembayaran</th>
              <th>Status Pengantaran</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="admin-orders-tbody"></tbody>
        </table>
      </div>
    </section>

  </main>

  <!-- DRAWER KERANJANG & PEMESANAN -->
  <div class="drawer-backdrop" id="cart-drawer">
    <div class="drawer-panel">
      <div>
        <div style="display:flex; justify-content:space-between; align-items:center; padding-bottom:14px; border-bottom:1px solid var(--border); margin-bottom:14px;">
          <h3 style="font-size:20px;"><i class="fa-solid fa-bag-shopping" style="color:var(--accent);"></i> Keranjang Pemesanan</h3>
          <button type="button" onclick="toggleCart(false)" style="background:none; border:none; font-size:22px; cursor:pointer;">&times;</button>
        </div>

        <div id="cart-items-list"></div>

        <div style="display:flex; justify-content:space-between; font-weight:800; font-size:16px; margin:16px 0;">
          <span>Total Pesanan</span>
          <span id="cart-total-text" style="color:var(--accent);">Rp 0</span>
        </div>

        <form id="checkout-form" onsubmit="submitRotiOrder(event)" style="display:flex; flex-direction:column; gap:12px;">
          <div class="field-group">
            <label for="order-customer-name">Nama Penerima</label>
            <input type="text" id="order-customer-name" required placeholder="Nama lengkap Anda" />
          </div>
          <div class="field-group">
            <label for="order-city">Kota Pengantaran (GPS Indonesia)</label>
            <select id="order-city">
              <option value="jakarta">DKI Jakarta</option>
              <option value="surabaya">Jawa Timur (Surabaya)</option>
              <option value="yogyakarta">DI Yogyakarta</option>
              <option value="jepara">Jawa Tengah (Jepara)</option>
            </select>
          </div>
          <div class="field-group">
            <label for="order-address">Alamat Tujuan Lokasi</label>
            <input type="text" id="order-address" required placeholder="Contoh: Jl. Sudirman No. 25" />
          </div>
          <div class="field-group">
            <label for="order-payment">Metode Pembayaran</label>
            <select id="order-payment">
              <option value="DANA / E-Wallet">DANA / E-Wallet</option>
              <option value="GoPay / E-Wallet">GoPay / E-Wallet</option>
              <option value="OVO / E-Wallet">OVO / E-Wallet</option>
              <option value="QRIS">QRIS</option>
              <option value="COD (Bayar di Tempat)">COD (Bayar di Tempat)</option>
            </select>
          </div>
          <button type="submit" class="btn-primary" style="width:100%; justify-content:center; margin-top:6px;">
            <i class="fa-solid fa-location-dot"></i> Buat Pesanan &amp; Lacak GPS
          </button>
        </form>
      </div>
    </div>
  </div>

  <footer>
    RotiKita Indonesia &bull; Aplikasi Toko Roti dengan Pelacakan GPS Indonesia &amp; Panel Admin
  </footer>

  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    let rotiCatalog = <?= json_encode($rotiCatalog, JSON_HEX_TAG) ?>;

    const indonesiaRoutes = {
      jakarta: {
        label: "DKI Jakarta",
        etaMin: 12,
        points: [
          { lat: -6.193125, lng: 106.821810, loc: "Jl. M.H. Thamrin, Jakarta Pusat" },
          { lat: -6.195610, lng: 106.822950, loc: "Bundaran HI, Jakarta Pusat" },
          { lat: -6.198420, lng: 106.825480, loc: "Jl. Imam Bonjol, Menteng" },
          { lat: -6.201890, lng: 106.832640, loc: "Jl. Teuku Umar, Menteng" }
        ]
      },
      surabaya: {
        label: "Jawa Timur (Surabaya)",
        etaMin: 14,
        points: [
          { lat: -7.257472, lng: 112.737755, loc: "Jl. Tunjungan, Genteng, Surabaya" },
          { lat: -7.260820, lng: 112.739910, loc: "Jl. Gubernur Suryo, Surabaya" },
          { lat: -7.264150, lng: 112.743480, loc: "Jl. Panglima Sudirman, Surabaya" },
          { lat: -7.266800, lng: 112.748900, loc: "Jl. Pemuda, Embong Kaliasin" }
        ]
      },
      yogyakarta: {
        label: "DI Yogyakarta",
        etaMin: 11,
        points: [
          { lat: -7.792576, lng: 110.365843, loc: "Jl. Malioboro, Yogyakarta" },
          { lat: -7.789410, lng: 110.366310, loc: "Jl. Margo Utomo, Yogyakarta" },
          { lat: -7.783210, lng: 110.367120, loc: "Tugu Pal Putih, Yogyakarta" },
          { lat: -7.783050, lng: 110.375500, loc: "Jl. Jenderal Sudirman, Yogyakarta" }
        ]
      },
      jepara: {
        label: "Jawa Tengah (Jepara)",
        etaMin: 10,
        points: [
          { lat: -6.588752, lng: 110.668412, loc: "Jl. Pemuda, Kauman, Jepara" },
          { lat: -6.590610, lng: 110.666920, loc: "Alun-Alun Jepara" },
          { lat: -6.592840, lng: 110.664710, loc: "Jl. R.A. Kartini, Jepara" },
          { lat: -6.595900, lng: 110.660800, loc: "Kec. Jepara, Jawa Tengah" }
        ]
      }
    };

    let cart = [];
    let orders = [
      {
        id: "RT-1001",
        customer: "Rina Wulandari",
        city: "jakarta",
        address: "Jl. Teuku Umar No. 14, Menteng",
        items: [{ name: "Roti Sobek Cokelat Keju", qty: 2, price: 24000 }],
        total: 48000,
        payment: "DANA / E-Wallet",
        paidStatus: "Lunas",
        deliveryStatus: "Dalam Pengantaran GPS"
      }
    ];

    let currentFilter = "Semua";
    let map, routeLine, progressLine, courierMarker, destMarker, gpsTimer = null;
    let segIdx = 0, segStep = 0;

    function formatRp(num) {
      return "Rp " + Number(num).toLocaleString("id-ID");
    }

    function switchPage(pageKey) {
      if (pageKey === "admin") { location.href = "admin.php"; return; }

      document.querySelectorAll(".page-view").forEach(p => p.classList.remove("active"));
      document.querySelectorAll(".nav-btn").forEach(b => b.classList.remove("active"));

      document.getElementById("page-" + pageKey).classList.add("active");
      const activeTab = document.getElementById("tab-" + pageKey);
      if (activeTab) activeTab.classList.add("active");

      if (pageKey === "lacak") {
        initMap();
      } else if (pageKey === "admin") {
        renderAdmin();
      }
    }

    function renderRotiCards(list, targetId) {
      const el = document.getElementById(targetId);
      el.innerHTML = list.map(item => `
        <article class="product-card">
          <img src="${item.img}" alt="${item.name}" class="product-img" loading="lazy" />
          <div class="product-body">
            <span class="product-cat">${item.category}</span>
            <h3 class="product-name">${item.name}</h3>
            <p class="product-desc">${item.desc}</p>
            <div class="product-footer">
              <span class="product-price">${formatRp(item.price)}</span>
              <button type="button" class="btn-primary" style="padding:8px 14px; font-size:12px;" onclick="addRotiToCart(${item.id})">
                <i class="fa-solid fa-cart-plus"></i> Pesan
              </button>
            </div>
          </div>
        </article>
      `).join("");
    }

    function filterRoti(cat, btn) {
      currentFilter = cat;
      document.querySelectorAll(".filter-chip").forEach(c => c.classList.remove("active"));
      if (btn) btn.classList.add("active");
      const filtered = cat === "Semua" ? rotiCatalog : rotiCatalog.filter(r => r.category === cat);
      renderRotiCards(filtered, "catalog-roti-grid");
    }

    function toggleCart(open) {
      document.getElementById("cart-drawer").classList.toggle("open", open);
      renderCart();
    }

    function addRotiToCart(id) {
      const prod = rotiCatalog.find(r => r.id === id);
      if (!prod) return;
      const found = cart.find(c => c.id === id);
      if (found) found.qty += 1;
      else cart.push({ ...prod, qty: 1 });
      updateCartBadge();
      toggleCart(true);
    }

    function changeCartQty(id, delta) {
      const idx = cart.findIndex(c => c.id === id);
      if (idx === -1) return;
      cart[idx].qty += delta;
      if (cart[idx].qty <= 0) cart.splice(idx, 1);
      updateCartBadge();
      renderCart();
    }

    function updateCartBadge() {
      const totalQty = cart.reduce((s, i) => s + i.qty, 0);
      document.getElementById("cart-badge").textContent = totalQty;
    }

    function renderCart() {
      const listEl = document.getElementById("cart-items-list");
      const totalEl = document.getElementById("cart-total-text");

      if (cart.length === 0) {
        listEl.innerHTML = `<p style="color:var(--text-muted); font-size:13px; text-align:center; padding:24px 0;">Keranjang masih kosong. Silakan pilih produk roti.</p>`;
        totalEl.textContent = "Rp 0";
        return;
      }

      let total = 0;
      listEl.innerHTML = cart.map(item => {
        total += item.price * item.qty;
        return `
          <div class="cart-item">
            <div>
              <div style="font-weight:700; font-size:13px;">${item.name}</div>
              <small style="color:var(--accent); font-weight:700;">${formatRp(item.price)} &times; ${item.qty}</small>
            </div>
            <div class="qty-box">
              <button type="button" class="qty-btn" onclick="changeCartQty(${item.id}, -1)">-</button>
              <span style="font-weight:700; font-size:13px;">${item.qty}</span>
              <button type="button" class="qty-btn" onclick="changeCartQty(${item.id}, 1)">+</button>
            </div>
          </div>
        `;
      }).join("");

      totalEl.textContent = formatRp(total);
    }

    async function submitRotiOrder(e) {
      e.preventDefault();
      if (cart.length === 0) {
        alert("Pilih minimal satu produk roti terlebih dahulu.");
        return;
      }

      const customer = document.getElementById("order-customer-name").value.trim();
      const city = document.getElementById("order-city").value;
      const address = document.getElementById("order-address").value.trim();
      const payment = document.getElementById("order-payment").value;
      const total = cart.reduce((s, i) => s + i.price * i.qty, 0);
      let id;
      try {
        const res = await fetch("simpan_pesanan.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ customer, city, address, payment, items: cart.map(i => ({ id: i.id, qty: i.qty })) })
        });
        if (!res.ok) throw new Error();
        id = (await res.json()).id;
      } catch (err) {
        alert("Pesanan gagal disimpan. Silakan coba lagi.");
        return;
      }

      orders.unshift({
        id,
        customer,
        city,
        address,
        items: [...cart],
        total,
        payment,
        paidStatus: "Belum Dibayar",
        deliveryStatus: "Dalam Pengantaran GPS"
      });

      cart = [];
      updateCartBadge();
      renderCart();
      document.getElementById("checkout-form").reset();
      toggleCart(false);

      document.getElementById("track-id-input").value = id;
      document.getElementById("gps-city-select").value = city;
      document.getElementById("gps-dest-input").value = address;

      switchPage("lacak");
      setTimeout(() => {
        loadOrderToGPS();
        startGPSTracking();
      }, 250);
    }

    const cityPathCoords = {
      jakarta: [
        { x: 22, y: 71 },
        { x: 38, y: 58 },
        { x: 56, y: 44 },
        { x: 74, y: 30 }
      ],
      surabaya: [
        { x: 20, y: 74 },
        { x: 41, y: 60 },
        { x: 60, y: 42 },
        { x: 76, y: 28 }
      ],
      yogyakarta: [
        { x: 24, y: 68 },
        { x: 43, y: 55 },
        { x: 59, y: 40 },
        { x: 72, y: 32 }
      ],
      jepara: [
        { x: 25, y: 72 },
        { x: 44, y: 57 },
        { x: 61, y: 43 },
        { x: 75, y: 29 }
      ]
    };

    function drawReferenceGPSMap(cityKey) {
      const canvas = document.getElementById("gps-map-canvas");
      if (!canvas || !canvas.getContext) return;
      const ctx = canvas.getContext("2d");
      const w = canvas.width;
      const h = canvas.height;

      // Light street map background (similar to reference GPS map)
      ctx.fillStyle = "#f3f4f6";
      ctx.fillRect(0, 0, w, h);

      // Green park / area blocks
      ctx.fillStyle = "#d9f0d8";
      ctx.beginPath();
      ctx.roundRect(80, 310, 175, 110, 14);
      ctx.roundRect(560, 130, 210, 95, 14);
      ctx.fill();

      // Secondary local streets
      ctx.strokeStyle = "#ffffff";
      ctx.lineWidth = 7;
      for (let x = 110; x < w; x += 130) {
        ctx.beginPath();
        ctx.moveTo(x, 0);
        ctx.lineTo(x + 35, h);
        ctx.stroke();
      }
      for (let y = 110; y < h; y += 110) {
        ctx.beginPath();
        ctx.moveTo(0, y);
        ctx.lineTo(w, y - 20);
        ctx.stroke();
      }

      // Main arterial road & highway arc
      ctx.strokeStyle = "#fde047";
      ctx.lineWidth = 11;
      ctx.beginPath();
      ctx.moveTo(0, 210);
      ctx.quadraticCurveTo(460, 70, w, 250);
      ctx.stroke();

      ctx.strokeStyle = "#ffffff";
      ctx.lineWidth = 9;
      ctx.beginPath();
      ctx.moveTo(140, h);
      ctx.lineTo(790, 90);
      ctx.stroke();

      // Street & POI labels
      ctx.fillStyle = "#4b5563";
      ctx.font = "600 14px 'Plus Jakarta Sans', sans-serif";
      const cityLabels = {
        jakarta: ["Jl. Kamal Raya", "Jl. Benda Raya", "Kantor Kelurahan", "Area Pengantaran"],
        surabaya: ["Jl. Tunjungan", "Jl. Gubernur Suryo", "Pusat Kota", "Area Pengantaran"],
        yogyakarta: ["Jl. Malioboro", "Jl. Margo Utomo", "Tugu Pal Putih", "Area Pengantaran"],
        jepara: ["Jl. Pemuda", "Jl. R.A. Kartini", "Alun-Alun Kota", "Area Pengantaran"]
      };
      const lbls = cityLabels[cityKey] || cityLabels.jakarta;
      ctx.fillText(lbls[0], 430, 385);
      ctx.fillText(lbls[1], 335, 225);
      ctx.fillText(lbls[2], 385, 145);
      ctx.fillText(lbls[3], 605, 345);
    }

    function initMap() {
      const key = document.getElementById("gps-city-select").value || "jakarta";
      drawReferenceGPSMap(key);
      selectCityRoute(key);
    }

    function setMapOverlayMode(modeName, btnEl) {
      document.querySelectorAll(".gps-chip").forEach(c => c.classList.remove("active"));
      if (btnEl) btnEl.classList.add("active");
      document.getElementById("overlay-status-text").innerHTML = `<i class="fa-solid fa-circle-dot"></i> Mode: ${modeName} &bull; GPS Terhubung`;
    }

    function highlightMapSearch(q) {
      const clean = q.trim();
      const el = document.getElementById("overlay-status-text");
      if (!clean) {
        el.innerHTML = `<i class="fa-solid fa-circle-dot"></i> Mode: Delivery &bull; Siap Lacak GPS`;
        return;
      }
      el.innerHTML = `<i class="fa-solid fa-location-dot"></i> Lokasi dicari: <strong>${clean}</strong>`;
    }

    function stopGPSTimer() {
      if (gpsTimer) {
        clearInterval(gpsTimer);
        gpsTimer = null;
      }
      segIdx = 0;
      segStep = 0;
    }

    function syncSvgRoute(pathPts, currentPctIdx) {
      const fullPoly = document.getElementById("svg-full-route");
      const travPoly = document.getElementById("svg-traveled-route");
      if (!fullPoly || !travPoly) return;
      const toSvg = pt => `${pt.x * 10},${pt.y * 6}`;
      fullPoly.setAttribute("points", pathPts.map(toSvg).join(" "));
      const activeSlice = pathPts.slice(0, Math.max(1, currentPctIdx));
      travPoly.setAttribute("points", activeSlice.map(toSvg).join(" "));
    }

    function selectCityRoute(cityKey) {
      stopGPSTimer();
      drawReferenceGPSMap(cityKey);
      const route = indonesiaRoutes[cityKey] || indonesiaRoutes.jakarta;
      const pathPts = cityPathCoords[cityKey] || cityPathCoords.jakarta;
      const startPt = route.points[0];
      const endPt = pathPts[pathPts.length - 1];
      const startXY = pathPts[0];

      const courierEl = document.getElementById("pin-courier");
      const destEl = document.getElementById("pin-dest");
      if (courierEl) {
        courierEl.style.left = startXY.x + "%";
        courierEl.style.top = startXY.y + "%";
      }
      if (destEl) {
        destEl.style.left = endPt.x + "%";
        destEl.style.top = endPt.y + "%";
      }
      syncSvgRoute(pathPts, 1);

      document.getElementById("gps-status-badge").textContent = `Status: Siap di ${route.label}`;
      document.getElementById("gps-current-loc").innerHTML = `<strong>Titik Lokasi:</strong> ${startPt.loc}`;
      document.getElementById("gps-eta-info").innerHTML = `<strong>Estimasi Tiba:</strong> ${route.etaMin} Menit`;
      document.getElementById("gps-lat").textContent = startPt.lat.toFixed(6);
      document.getElementById("gps-lng").textContent = startPt.lng.toFixed(6);
      document.getElementById("gps-speed").textContent = "0 km/jam";
      document.getElementById("gps-progress").textContent = "0%";
      document.getElementById("overlay-coord-badge").textContent = `${startPt.lat.toFixed(6)}, ${startPt.lng.toFixed(6)}`;
    }

    function updateDestLabel() {
      const lbl = document.getElementById("pin-dest-label");
      const val = document.getElementById("gps-dest-input").value.trim();
      if (lbl) lbl.textContent = val ? val.slice(0, 18) : "Tujuan";
    }

    function loadOrderToGPS() {
      const code = document.getElementById("track-id-input").value.trim().toUpperCase();
      const found = orders.find(o => o.id.toUpperCase() === code);
      const summaryEl = document.getElementById("gps-order-summary");

      if (!found) {
        summaryEl.innerHTML = `ID <strong>${code || "-"}</strong> belum terdaftar; menampilkan rute wilayah terpilih.`;
        selectCityRoute(document.getElementById("gps-city-select").value);
        return;
      }

      document.getElementById("gps-city-select").value = found.city;
      document.getElementById("gps-dest-input").value = found.address;
      updateDestLabel();
      const itemsText = found.items.map(i => `${i.name} (x${i.qty})`).join(", ");
      summaryEl.innerHTML = `<strong>Order ${found.id}:</strong> ${found.customer} &bull; ${itemsText} (${found.deliveryStatus})`;
      selectCityRoute(found.city);
    }

    function startGPSTracking() {
      const key = document.getElementById("gps-city-select").value;
      const route = indonesiaRoutes[key] || indonesiaRoutes.jakarta;
      const pathPts = cityPathCoords[key] || cityPathCoords.jakarta;
      selectCityRoute(key);

      const pts = route.points;
      const totalSegs = pts.length - 1;
      const stepsPerSeg = 10;
      const courierEl = document.getElementById("pin-courier");

      document.getElementById("gps-status-badge").textContent = "Status: Pelacakan GPS Aktif";

      gpsTimer = setInterval(() => {
        if (segIdx >= totalSegs) {
          stopGPSTimer();
          const last = pts[pts.length - 1];
          const lastXY = pathPts[pathPts.length - 1];
          if (courierEl) {
            courierEl.style.left = lastXY.x + "%";
            courierEl.style.top = lastXY.y + "%";
          }
          syncSvgRoute(pathPts, pathPts.length);
          document.getElementById("gps-status-badge").textContent = "Status: Pesanan Tiba di Lokasi";
          document.getElementById("gps-current-loc").innerHTML = `<strong>Titik Lokasi:</strong> ${document.getElementById("gps-dest-input").value}`;
          document.getElementById("gps-eta-info").innerHTML = `<strong>Estimasi Tiba:</strong> Tiba di Tujuan`;
          document.getElementById("gps-speed").textContent = "0 km/jam";
          document.getElementById("gps-progress").textContent = "100%";
          document.getElementById("overlay-coord-badge").textContent = `${last.lat.toFixed(6)}, ${last.lng.toFixed(6)}`;
          return;
        }

        const a = pts[segIdx];
        const b = pts[segIdx + 1];
        const xyA = pathPts[segIdx];
        const xyB = pathPts[segIdx + 1];

        segStep += 1 / stepsPerSeg;
        const t = Math.min(segStep, 1);

        const lat = a.lat + (b.lat - a.lat) * t;
        const lng = a.lng + (b.lng - a.lng) * t;
        const x = xyA.x + (xyB.x - xyA.x) * t;
        const y = xyA.y + (xyB.y - xyA.y) * t;

        if (courierEl) {
          courierEl.style.left = x.toFixed(2) + "%";
          courierEl.style.top = y.toFixed(2) + "%";
        }
        syncSvgRoute(pathPts, segIdx + 2);

        const ratio = (segIdx + t) / totalSegs;
        const pct = Math.min(100, Math.round(ratio * 100));
        const remMin = Math.max(1, Math.ceil(route.etaMin * (1 - ratio)));

        document.getElementById("gps-current-loc").innerHTML = `<strong>Titik Lokasi:</strong> ${b.loc}`;
        document.getElementById("gps-eta-info").innerHTML = `<strong>Estimasi Tiba:</strong> ${remMin} Menit`;
        document.getElementById("gps-lat").textContent = lat.toFixed(6);
        document.getElementById("gps-lng").textContent = lng.toFixed(6);
        document.getElementById("gps-speed").textContent = "30 km/jam";
        document.getElementById("gps-progress").textContent = pct + "%";
        document.getElementById("overlay-coord-badge").textContent = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;

        if (segStep >= 1) {
          segIdx++;
          segStep = 0;
        }
      }, 450);
    }

    function useMyDeviceGPS() {
      if (!("geolocation" in navigator)) {
        alert("Browser tidak mendukung layanan GPS.");
        return;
      }
      stopGPSTimer();
      navigator.geolocation.getCurrentPosition(
        pos => {
          const { latitude, longitude, accuracy } = pos.coords;
          const courierEl = document.getElementById("pin-courier");
          if (courierEl) {
            courierEl.style.left = "50%";
            courierEl.style.top = "50%";
          }
          document.getElementById("gps-status-badge").textContent = "Status: GPS Perangkat Terhubung";
          document.getElementById("gps-current-loc").innerHTML = `<strong>Titik Lokasi:</strong> GPS Saya (Akurasi &plusmn;${Math.round(accuracy)} m)`;
          document.getElementById("gps-lat").textContent = latitude.toFixed(6);
          document.getElementById("gps-lng").textContent = longitude.toFixed(6);
          document.getElementById("overlay-coord-badge").textContent = `${latitude.toFixed(6)}, ${longitude.toFixed(6)}`;
        },
        () => alert("Izin lokasi GPS tidak aktif atau ditolak."),
        { enableHighAccuracy: true }
      );
    }

    function showFullIndonesiaMap() {
      stopGPSTimer();
      document.getElementById("gps-status-badge").textContent = "Status: Peta GPS Indonesia Aktif";
      setMapOverlayMode("GPS Indonesia", document.querySelectorAll(".gps-chip")[2]);
    }

    function resetGPSTracking() {
      selectCityRoute(document.getElementById("gps-city-select").value);
    }

    function addNewRotiProduct(e) {
      e.preventDefault();
      const name = document.getElementById("new-roti-name").value.trim();
      const category = document.getElementById("new-roti-cat").value;
      const price = parseInt(document.getElementById("new-roti-price").value, 10);
      const desc = document.getElementById("new-roti-desc").value.trim();

      rotiCatalog.unshift({
        id: Date.now(),
        name,
        category,
        price,
        img: "https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=600&q=80",
        desc
      });

      renderRotiCards(rotiCatalog.slice(0, 4), "home-featured-grid");
      filterRoti(currentFilter, document.querySelector(".filter-chip.active"));
      e.target.reset();
      alert(`Produk "${name}" berhasil ditambahkan ke katalog.`);
    }

    function renderAdmin() {
      const totalOrders = orders.length;
      const totalRev = orders.reduce((s, o) => s + o.total, 0);
      const activeDeliv = orders.filter(o => o.deliveryStatus === "Dalam Pengantaran GPS").length;

      document.getElementById("admin-total-orders").textContent = totalOrders;
      document.getElementById("admin-total-revenue").textContent = formatRp(totalRev);
      document.getElementById("admin-active-deliveries").textContent = activeDeliv;

      const tbody = document.getElementById("admin-orders-tbody");
      tbody.innerHTML = orders.map(o => {
        const itemsStr = o.items.map(i => `${i.name} (x${i.qty})`).join(", ");
        const badgeCls = o.paidStatus === "Lunas" ? "badge-paid" : "badge-process";
        return `
          <tr>
            <td><strong>${o.id}</strong></td>
            <td>
              <div style="font-weight:700;">${o.customer}</div>
              <small style="color:var(--text-muted);">${o.address} (${o.city.toUpperCase()})</small>
            </td>
            <td>${itemsStr}</td>
            <td><strong>${formatRp(o.total)}</strong></td>
            <td><span class="badge ${badgeCls}">${o.paidStatus} &bull; ${o.payment}</span></td>
            <td>
              <select onchange="updateOrderStatus('${o.id}', this.value)" style="padding:6px 10px; border-radius:8px; border:1px solid var(--border); font-size:12px;">
                <option value="Disiapkan di Toko" ${o.deliveryStatus === "Disiapkan di Toko" ? "selected" : ""}>Disiapkan di Toko</option>
                <option value="Dalam Pengantaran GPS" ${o.deliveryStatus === "Dalam Pengantaran GPS" ? "selected" : ""}>Dalam Pengantaran GPS</option>
                <option value="Selesai Diterima" ${o.deliveryStatus === "Selesai Diterima" ? "selected" : ""}>Selesai Diterima</option>
              </select>
            </td>
            <td>
              <button type="button" class="btn-secondary" style="padding:6px 12px; font-size:11.5px;" onclick="openOrderInGPS('${o.id}')">
                <i class="fa-solid fa-location-dot"></i> Pantau GPS
              </button>
            </td>
          </tr>
        `;
      }).join("");
    }

    function updateOrderStatus(orderId, newStatus) {
      const target = orders.find(o => o.id === orderId);
      if (target) {
        target.deliveryStatus = newStatus;
        renderAdmin();
      }
    }

    function openOrderInGPS(orderId) {
      document.getElementById("track-id-input").value = orderId;
      switchPage("lacak");
      setTimeout(() => loadOrderToGPS(), 200);
    }

    document.addEventListener("DOMContentLoaded", () => {
      renderRotiCards(rotiCatalog.slice(0, 4), "home-featured-grid");
      renderRotiCards(rotiCatalog, "catalog-roti-grid");
      updateCartBadge();
      renderAdmin();
    });
  </script>

<!-- MASUK AWAL DENGAN GMAIL (tanpa verifikasi Google) -->
<div id="gmail-gate" role="dialog" aria-modal="true" aria-labelledby="gmail-title" style="position:fixed;inset:0;z-index:99999;background:#fff8ee;display:flex;align-items:center;justify-content:center;padding:20px;overflow:auto">
  <form id="gmail-form" style="background:#fff;color:#333;width:100%;max-width:380px;padding:28px;border-radius:18px;box-shadow:0 10px 35px rgba(0,0,0,.12);display:flex;flex-direction:column;gap:12px">
    <h2 id="gmail-title" style="text-align:center;margin:0">Selamat Datang di RotiKita</h2>
    <p style="text-align:center;margin:0;font-size:14px">Masuk dengan alamat Gmail Kakak. Password Gmail tidak diperlukan.</p>
    <input id="gmail-nama" placeholder="Nama lengkap" aria-label="Nama lengkap" autocomplete="name" required pattern=".*\S.*" style="padding:12px;border:1px solid #ccc;border-radius:10px;font-size:16px">
    <input id="gmail-email" type="email" placeholder="nama@gmail.com" aria-label="Alamat Gmail" autocomplete="email" required pattern="[^@\s]+@gmail\.com" title="Gunakan alamat @gmail.com" style="padding:12px;border:1px solid #ccc;border-radius:10px;font-size:16px">
    <button type="submit" style="padding:13px;border:0;border-radius:10px;background:#a85a1f;color:#fff;font-size:16px;cursor:pointer">Masuk</button>
  </form>
</div>
<script>
(function(){
  var gate=document.getElementById('gmail-gate');
  var lain=Array.prototype.filter.call(document.body.children,function(el){return el!==gate && el.tagName!=='SCRIPT';});
  function kunci(v){lain.forEach(function(el){el.inert=v;});document.body.style.overflow=v?'hidden':'';}
  function buka(){gate.style.display='none';kunci(false);}
  try{ if(localStorage.getItem('rotikita_user')) buka(); else kunci(true); }catch(e){kunci(true);}
  document.getElementById('gmail-form').addEventListener('submit',function(e){
    e.preventDefault();
    try{localStorage.setItem('rotikita_user',JSON.stringify({nama:document.getElementById('gmail-nama').value.trim(),email:document.getElementById('gmail-email').value.trim()}));}catch(x){}
    buka();
  });
})();
</script>
</body>
</html>
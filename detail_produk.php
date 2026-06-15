<?php
session_start();
// HUBUNGKAN KE DATABASE
require_once 'Config/Database.php';

// TANGKAP ID DARI URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// CEK USER ROLE (Admin atau Member/Guest)
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';
$isAdmin = ($role == 'admin');

// 1. AMBIL DATA PRODUK
$query = mysqli_query($connection, "SELECT * FROM tb_parfum WHERE id_parfum = '$id'");
$product = mysqli_fetch_assoc($query);

// JIKA PRODUK TIDAK DITEMUKAN
if (!$product) {
    echo "<script>alert('Produk tidak ditemukan!'); window.location='index2.php';</script>";
    exit;
}

// 2. PATH GAMBAR
$gambar_produk = "assets/img/parfum/" . $product['gambar'];

// 3. LOGIKA KHUSUS ADMIN (HITUNG STATISTIK)
$terjual = 0;
$pendapatan = 0;
$profit = 0;

if ($isAdmin) {
    // Hitung Total Terjual
    $q_terjual = mysqli_query($connection, "SELECT SUM(jumlah) as total FROM tb_transaksi WHERE id_produk = '$id' AND status_order = 'Selesai'");
    $d_terjual = mysqli_fetch_assoc($q_terjual);
    $terjual = $d_terjual['total'] ?? 0;

    // Hitung Estimasi Pendapatan & Profit
    $pendapatan = $terjual * $product['harga_jual'];
    $profit = $product['harga_jual'] - ($product['harga_modal'] ?? 0);
}

// 4. LOGIKA KHUSUS MEMBER (CART & BUY)
$concentration = !empty($product['concentration']) ? $product['concentration'] : 'Eau de Parfum';
$longevity     = !empty($product['longevity']) ? $product['longevity'] : '6-8 Jam';
$sillage       = !empty($product['sillage']) ? $product['sillage'] : 'Moderate';
$gender        = !empty($product['gender']) ? $product['gender'] : 'Unisex';
$best_season   = !empty($product['best_season']) ? $product['best_season'] : 'All Season';

if (isset($_POST['add_to_cart']) && !$isAdmin) {
    if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login') {
        $showLoginModal = true;
    } else {
        if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
        $qty = intval($_POST['quantity']);
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $id) {
                $item['quantity'] += $qty;
                $found = true; break;
            }
        }
        if (!$found) {
            $_SESSION['cart'][] = [
                'id' => $product['id_parfum'], 'name' => $product['nama_parfum'],
                'type' => $product['kategori'], 'price' => $product['harga_jual'],
                'image' => $gambar_produk, 'quantity' => $qty
            ];
        }
        echo "<script>alert('Produk masuk keranjang!'); window.location='cart.php';</script>"; exit;
    }
}

if (isset($_POST['buy_now']) && !$isAdmin) {
    if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login') {
        $showLoginModal = true;
    } else {
        $qty = intval($_POST['quantity']);
        header("Location: checkout.php?id=" . $id . "&qty=" . $qty); exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['nama_parfum']) ?> - Detail</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* === GLOBAL STYLES === */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { 
            --bg: #050021; 
            --accent: #f39c12; 
            --text: #EEEEEE; 
            --glass: rgba(255, 255, 255, 0.05); 
            --card-bg: #141E61; 
        }
        body { 
            font-family: 'Roboto', sans-serif; 
            background: var(--bg); 
            color: var(--text); 
            overflow-x: hidden; 
        }
        
        /* NAVBAR - DESKTOP */
        .navbar { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            padding: 1.5rem 5%; 
            background: rgba(20, 30, 97, 0.98); 
            backdrop-filter: blur(10px); 
            position: sticky; 
            top: 0; 
            z-index: 1000; 
            border-bottom: 1px solid rgba(255,255,255,0.1); 
        }
        .logo-pic { height: 50px; }
        .back-btn { 
            padding: 0.6rem 1.2rem; 
            border: 1px solid var(--accent); 
            color: var(--accent); 
            text-decoration: none; 
            border-radius: 50px; 
            font-weight: 600; 
            display: flex; 
            align-items: center; 
            gap: 5px; 
            transition: 0.3s; 
            font-size: 0.9rem; 
        }
        .back-btn:hover { background: var(--accent); color: var(--bg); }

        /* MOBILE HEADER */
        .mobile-header {
            display: none;
            background: rgba(20, 30, 97, 0.98);
            backdrop-filter: blur(10px);
            padding: 1rem;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .mobile-header-content {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .mobile-back-btn {
            background: none;
            border: none;
            color: var(--text);
            cursor: pointer;
            padding: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .mobile-header-actions {
            display: flex;
            gap: 0.5rem;
            margin-left: auto;
        }
        .mobile-icon-btn {
            background: none;
            border: none;
            color: var(--text);
            cursor: pointer;
            padding: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* MAIN CONTAINER */
        .container { 
            max-width: 1300px; 
            margin: 3rem auto; 
            padding: 0 5%; 
        }
        .grid-layout { 
            display: grid; 
            gap: 3rem; 
            align-items: start; 
        }
        
        /* IMAGE SECTION */
        .img-card { 
            background: var(--glass); 
            border: 1px solid rgba(255,255,255,0.1); 
            border-radius: 20px; 
            padding: 2rem; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            box-shadow: 0 10px 40px rgba(0,0,0,0.5); 
            position: relative;
        }
        .main-img { 
            width: 100%; 
            max-height: 500px; 
            object-fit: contain; 
            filter: drop-shadow(0 20px 30px rgba(0,0,0,0.5)); 
            transition: transform 0.5s; 
        }
        .main-img:hover { transform: scale(1.05); }

        /* BADGE */
        .badge-new {
            background: #2ecc71;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: inline-block;
        }

        /* TEXT STYLES */
        .title { 
            font-family: 'Poppins'; 
            font-size: 3rem; 
            font-weight: 700; 
            line-height: 1.1; 
            margin-bottom: 5px; 
            color: #fff; 
        }
        .subtitle {
            font-size: 1.1rem;
            color: #888;
            margin-bottom: 1rem;
        }
        .price { 
            font-size: 2.2rem; 
            color: var(--accent); 
            font-family: 'Poppins'; 
            font-weight: 600; 
            margin-bottom: 0.5rem; 
        }
        .price-old {
            font-size: 1.2rem;
            color: #666;
            text-decoration: line-through;
            margin-left: 10px;
        }
        .category { 
            color: var(--accent); 
            font-weight: 600; 
            letter-spacing: 2px; 
            text-transform: uppercase; 
            font-size: 0.9rem; 
            display: flex; 
            align-items: center; 
            gap: 10px; 
        }
        .category::before { 
            content: ''; 
            width: 30px; 
            height: 2px; 
            background: var(--accent); 
        }

        /* RATING */
        .rating-container {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 1rem;
        }
        .stars {
            color: var(--accent);
            display: flex;
            gap: 2px;
        }
        .rating-text {
            color: #888;
            font-size: 0.9rem;
        }

        /* CASHBACK INFO */
        .cashback-info {
            background: rgba(46, 204, 113, 0.1);
            border: 1px solid rgba(46, 204, 113, 0.3);
            border-radius: 10px;
            padding: 12px 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }
        .cashback-text {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
        }
        .cashback-icon {
            color: #2ecc71;
        }

        /* --- ADMIN SPECIFIC STYLES --- */
        .admin-grid { 
            display: grid; 
            grid-template-columns: 350px 1fr 300px; 
            gap: 20px; 
        }
        .admin-card { 
            background: var(--card-bg); 
            border-radius: 15px; 
            padding: 20px; 
            border: 1px solid rgba(255,255,255,0.1); 
        }
        .stat-item { 
            margin-bottom: 15px; 
            padding-bottom: 15px; 
            border-bottom: 1px solid rgba(255,255,255,0.1); 
        }
        .stat-label { 
            font-size: 0.8rem; 
            color: #aaa; 
            text-transform: uppercase; 
            letter-spacing: 1px; 
        }
        .stat-val { 
            font-size: 1.5rem; 
            font-weight: bold; 
            margin-top: 5px; 
        }
        .btn-admin { 
            padding: 10px; 
            border-radius: 8px; 
            text-align: center; 
            text-decoration: none; 
            font-weight: bold; 
            display: block; 
            width: 100%; 
            margin-top: 10px; 
        }
        .btn-edit { background: #3498db; color: white; }
        .btn-del { background: #e74c3c; color: white; }

        /* --- MEMBER SPECIFIC STYLES --- */
        .member-grid { 
            grid-template-columns: 1fr 1.2fr; 
        }
        .desc-box { 
            background: rgba(255,255,255,0.03); 
            padding: 1.5rem; 
            border-radius: 10px; 
            border-left: 3px solid var(--accent); 
            line-height: 1.8; 
            color: rgba(238,238,238,0.9); 
        }
        
        /* SPECS & TABS */
        .tab-btn { 
            background: none; 
            border: none; 
            color: #888; 
            font-size: 1rem; 
            padding: 10px 20px; 
            cursor: pointer; 
            font-weight: 600; 
            border-bottom: 2px solid transparent; 
            transition:0.3s; 
        }
        .tab-btn.active { 
            color: var(--accent); 
            border-color: var(--accent); 
        }
        .tab-content { 
            display: none; 
            margin-top: 15px; 
            animation: fadeIn 0.5s; 
        }
        .tab-content.active { display: block; }
        
        .specs-grid { 
            display: grid; 
            grid-template-columns: repeat(2, 1fr); 
            gap: 10px; 
        }
        .spec-card { 
            background: rgba(255,255,255,0.05); 
            padding: 10px; 
            border-radius: 8px; 
            display: flex; 
            align-items: center; 
            gap: 10px; 
        }
        .spec-icon { 
            color: var(--accent); 
            font-size: 20px; 
        }

        /* ACTION BUTTONS */
        .qty-box { 
            display: flex; 
            align-items: center; 
            gap: 15px; 
            background: rgba(255,255,255,0.1); 
            padding: 5px 15px; 
            border-radius: 50px; 
            width: fit-content; 
            margin-bottom: 20px; 
        }
        .qty-btn { 
            background: none; 
            border: none; 
            color: white; 
            font-size: 1.2rem; 
            cursor: pointer; 
        }
        .btn-cart { 
            padding: 12px 25px; 
            border: 2px solid var(--accent); 
            background: transparent; 
            color: var(--accent); 
            border-radius: 50px; 
            cursor: pointer; 
            font-weight: bold; 
            transition:0.3s; 
        }
        .btn-cart:hover { 
            background: var(--accent); 
            color: #000; 
        }
        .btn-buy { 
            padding: 12px 25px; 
            background: linear-gradient(135deg, var(--accent), #e67e22); 
            border: none; 
            color: #000; 
            border-radius: 50px; 
            cursor: pointer; 
            font-weight: bold; 
        }

        /* FIXED BOTTOM BAR - MOBILE */
        .fixed-bottom-bar {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(20, 30, 97, 0.98);
            backdrop-filter: blur(10px);
            padding: 1rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            z-index: 999;
        }
        .bottom-bar-content {
            display: flex;
            align-items: center;
            gap: 10px;
            max-width: 600px;
            margin: 0 auto;
        }
        .qty-mobile {
            display: flex;
            align-items: center;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            padding: 5px;
        }
        .qty-mobile button {
            background: none;
            border: none;
            color: white;
            width: 32px;
            height: 32px;
            cursor: pointer;
            font-size: 1.2rem;
        }
        .qty-mobile input {
            width: 40px;
            background: none;
            border: none;
            color: white;
            text-align: center;
            font-weight: bold;
            font-size: 1rem;
        }
        .btn-mobile {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }
        .btn-mobile.cart {
            background: transparent;
            border: 2px solid var(--accent);
            color: var(--accent);
        }
        .btn-mobile.buy {
            background: var(--accent);
            color: #000;
            flex: 2;
        }

        /* MODAL */
        .modal { 
            display: none; 
            position: fixed; 
            z-index: 2000; 
            top:0; 
            left:0; 
            width:100%; 
            height:100%; 
            background: rgba(0,0,0,0.8); 
            backdrop-filter: blur(5px); 
        }
        .modal-box { 
            background: #141E61; 
            width: 90%; 
            max-width: 400px; 
            margin: 15% auto; 
            padding: 2rem; 
            border-radius: 15px; 
            text-align: center; 
            border: 1px solid rgba(255,255,255,0.2); 
        }

        @keyframes fadeIn { 
            from{opacity:0; transform:translateY(10px);} 
            to{opacity:1; transform:translateY(0);} 
        }

        /* === RESPONSIVE DESIGN === */
        @media (max-width: 900px) { 
            .admin-grid { 
                grid-template-columns: 1fr; 
            }
        }

        @media (max-width: 768px) {
            /* Hide desktop navbar, show mobile header */
            .navbar {
                display: none;
            }
            .mobile-header {
                display: block;
            }

            /* Container adjustments */
            .container {
                margin: 0;
                padding: 0;
            }

            /* Member grid becomes single column */
            .member-grid {
                grid-template-columns: 1fr !important;
                gap: 0 !important;
            }

            /* Image card - full width, no border radius on top */
            .img-card {
                border-radius: 0 0 20px 20px;
                padding: 2rem 1rem;
                margin-bottom: 0;
            }

            /* Main image smaller */
            .main-img {
                max-height: 350px;
            }

            /* Info card */
            .info-card {
                padding: 1.5rem !important;
                padding-bottom: 100px !important; /* Space for fixed bottom bar */
            }

            /* Title smaller */
            .title {
                font-size: 1.8rem;
            }

            /* Price */
            .price {
                font-size: 1.8rem;
            }

            /* Hide desktop quantity and buttons */
            .info-card form {
                display: none !important;
            }

            /* Show fixed bottom bar */
            .fixed-bottom-bar {
                display: block;
            }

            /* Tabs responsive */
            .tab-btn {
                font-size: 0.9rem;
                padding: 10px 15px;
            }

            /* Specs grid single column on very small screens */
            .specs-grid {
                grid-template-columns: 1fr;
                max-height: 300px;
            }
            
            .spec-card {
                padding: 12px;
            }

            /* Cashback info responsive */
            .cashback-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }

            /* Modal responsive */
            .modal-box {
                margin: 50% auto;
            }
        }

        @media (max-width: 480px) {
            .mobile-header {
                padding: 0.75rem;
            }

            .title {
                font-size: 1.5rem;
            }

            .price {
                font-size: 1.5rem;
            }

            .img-card {
                padding: 1rem;
            }

            .main-img {
                max-height: 280px;
            }

            .info-card {
                padding: 1rem !important;
            }

            .tab-btn {
                font-size: 0.85rem;
                padding: 8px 10px;
            }

            .spec-card {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>

<!-- Desktop Navbar -->
<nav class="navbar">
    <img class="logo-pic" src="images/logoscen.png" alt="SCENTIS">
    <?php if ($isAdmin): ?>
        <a href="view/admin/master-parfum.php" class="back-btn"><span class="material-icons">dashboard</span> Kembali ke Master Data</a>
    <?php else: ?>
        <a href="index2.php#products" class="back-btn"><span class="material-icons">arrow_back</span> Kembali Belanja</a>
    <?php endif; ?>
</nav>

<!-- Mobile Header -->
<?php if (!$isAdmin): ?>
<div class="mobile-header">
    <div class="mobile-header-content">
        <button class="mobile-back-btn" onclick="window.location.href='index2.php#products'">
            <span class="material-icons">arrow_back</span>
        </button>
        <div class="mobile-header-actions">
            <button class="mobile-icon-btn" onclick="window.location.href='cart.php'">
                <span class="material-icons">shopping_cart</span>
            </button>
            <button class="mobile-icon-btn">
                <span class="material-icons">share</span>
            </button>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="container">

    <?php if ($isAdmin): ?>
    <!-- ADMIN VIEW (Tidak berubah) -->
    <div class="grid-layout admin-grid">
        <div class="admin-card">
            <div class="img-card" style="padding:1rem; min-height:300px;">
                <img src="<?= $gambar_produk ?>" class="main-img" onerror="this.src='images/default-perfume.jpg'">
            </div>
            <div style="margin-top:20px;">
                <a href="view/admin/query/update-parfum.php?id_parfum=<?= $id ?>" class="btn-admin btn-edit">📝 Edit Data</a>
                <a href="view/admin/query/delete-parfum.php?id_parfum=<?= $id ?>" class="btn-admin btn-del" onclick="return confirm('Yakin hapus produk ini?')">🗑️ Hapus Produk</a>
            </div>
        </div>

        <div class="admin-card">
            <div class="category"><?= $product['kategori'] ?> (<?= $product['kode_produk'] ?>)</div>
            <div class="title" style="font-size:2.5rem;"><?= $product['nama_parfum'] ?></div>
            
            <table style="width:100%; margin-top:20px; border-collapse:collapse; color:#ccc;">
                <tr><td style="padding:8px 0; border-bottom:1px solid #333;">Brand</td><td style="color:#fff;"><?= $product['brand'] ?></td></tr>
                <tr><td style="padding:8px 0; border-bottom:1px solid #333;">Aroma</td><td style="color:#fff;"><?= $product['aroma'] ?></td></tr>
                <tr><td style="padding:8px 0; border-bottom:1px solid #333;">Konsentrasi</td><td style="color:#fff;"><?= $product['concentration'] ?></td></tr>
                <tr><td style="padding:8px 0; border-bottom:1px solid #333;">Ketahanan</td><td style="color:#fff;"><?= $product['longevity'] ?></td></tr>
                <tr><td style="padding:8px 0; border-bottom:1px solid #333;">Sillage</td><td style="color:#fff;"><?= $product['sillage'] ?></td></tr>
                <tr><td style="padding:8px 0; border-bottom:1px solid #333;">Gender</td><td style="color:#fff;"><?= $product['gender'] ?></td></tr>
                <tr><td style="padding:8px 0; border-bottom:1px solid #333;">Musim</td><td style="color:#fff;"><?= $product['best_season'] ?></td></tr>
            </table>
            
            <div style="margin-top:20px; background:rgba(0,0,0,0.2); padding:10px; border-radius:8px;">
                <small style="color:#aaa;">Deskripsi:</small><br>
                <?= nl2br(substr($product['deskripsi'], 0, 200)) ?>...
            </div>
        </div>

        <div class="admin-card">
            <h3 style="color:#fff; border-bottom:2px solid var(--accent); padding-bottom:10px; margin-bottom:20px;">📊 Statistik</h3>
            
            <div class="stat-item">
                <div class="stat-label">Stok Gudang</div>
                <div class="stat-val" style="color: <?= $product['stok']<10 ? '#e74c3c':'#3498db' ?>"><?= $product['stok'] ?> pcs</div>
                <?php if($product['stok']<10) echo "<small style='color:#e74c3c'>*Stok Kritis!</small>"; ?>
            </div>

            <div class="stat-item">
                <div class="stat-label">Harga Modal</div>
                <div class="stat-val">Rp <?= number_format($product['harga_modal'] ?? 0,0,',','.') ?></div>
            </div>

            <div class="stat-item">
                <div class="stat-label">Harga Jual</div>
                <div class="stat-val" style="color:var(--accent)">Rp <?= number_format($product['harga_jual'],0,',','.') ?></div>
            </div>

            <div class="stat-item">
                <div class="stat-label">Profit / Pcs</div>
                <div class="stat-val" style="color:#2ecc71">+ Rp <?= number_format($profit,0,',','.') ?></div>
            </div>

            <div style="background:rgba(255,255,255,0.05); padding:10px; border-radius:10px; text-align:center;">
                <div class="stat-label">Total Terjual</div>
                <div style="font-size:1.2rem; font-weight:bold; color:#fff;"><?= $terjual ?> pcs</div>
                <small style="opacity:0.5">Omzet: Rp <?= number_format($pendapatan,0,',','.') ?></small>
            </div>
        </div>
    </div>

    <?php else: ?>
    <!-- MEMBER VIEW (Responsive) -->
    <div class="grid-layout member-grid">
        <div class="img-card">
            <img src="<?= $gambar_produk ?>" class="main-img" onerror="this.src='images/default-perfume.jpg'" id="mainImage">
        </div>

        <div class="info-card" style="display:flex; flex-direction:column; gap:20px;">
            <div>
                <div style="margin-bottom: 10px;">
                    <span class="badge-new">BARU</span>
                </div>
                <div class="category"><?= $product['kategori'] ?> Collection</div>
                <div class="title"><?= $product['nama_parfum'] ?></div>
                <div class="subtitle"><?= $product['kode_produk'] ?> • <?= $product['volume'] ?> ml</div>
                
                <!-- Rating -->
                <div class="rating-container">
                    <div class="stars">
                        <span class="material-icons">star</span>
                        <span class="material-icons">star</span>
                        <span class="material-icons">star</span>
                        <span class="material-icons">star</span>
                        <span class="material-icons">star</span>
                    </div>
                    <span class="rating-text">(552) Baca semua ulasan (147)</span>
                </div>

                <div class="price">
                    Rp<?= number_format($product['harga_jual'],0,',','.') ?>
                    <span class="price-old">Rp5.000.000</span>
                </div>

                <!-- Cashback Info -->
                <div class="cashback-info">
                    <div class="cashback-text">
                        <span class="material-icons cashback-icon">account_balance_wallet</span>
                        <span>Beli dan dapatkan cashback Rp35.900</span>
                    </div>
                    <span class="material-icons">chevron_right</span>
                </div>
            </div>

            <div>
                <div class="tab-container">
                    <button class="tab-btn active" onclick="openTab(event, 'desc')">Deskripsi</button>
                    <button class="tab-btn" onclick="openTab(event, 'spec')">Spesifikasi</button>
                    <button class="tab-btn" onclick="openTab(event, 'ship')">Pengiriman</button>
                </div>

                <div id="desc" class="tab-content active">
                    <div class="desc-box"><?= nl2br($product['deskripsi']) ?></div>
                </div>

                <div id="spec" class="tab-content">
                    <div class="specs-grid">
                        <div class="spec-card">
                            <span class="material-icons spec-icon">science</span>
                            <div class="spec-info">
                                <div class="spec-label">Konsentrasi</div>
                                <div class="spec-value"><?= $concentration ?></div>
                            </div>
                        </div>
                        <div class="spec-card">
                            <span class="material-icons spec-icon">hourglass_top</span>
                            <div class="spec-info">
                                <div class="spec-label">Ketahanan</div>
                                <div class="spec-value"><?= $longevity ?></div>
                            </div>
                        </div>
                        <div class="spec-card">
                            <span class="material-icons spec-icon">air</span>
                            <div class="spec-info">
                                <div class="spec-label">Sillage</div>
                                <div class="spec-value"><?= $sillage ?></div>
                            </div>
                        </div>
                        <div class="spec-card">
                            <span class="material-icons spec-icon">wc</span>
                            <div class="spec-info">
                                <div class="spec-label">Gender</div>
                                <div class="spec-value"><?= $gender ?></div>
                            </div>
                        </div>
                        <div class="spec-card">
                            <span class="material-icons spec-icon">wb_sunny</span>
                            <div class="spec-info">
                                <div class="spec-label">Musim Terbaik</div>
                                <div class="spec-value"><?= $best_season ?></div>
                            </div>
                        </div>
                        <div class="spec-card">
                            <span class="material-icons spec-icon">water_drop</span>
                            <div class="spec-info">
                                <div class="spec-label">Volume</div>
                                <div class="spec-value"><?= $product['volume'] ?> ml</div>
                            </div>
                        </div>
                        <div class="spec-card">
                            <span class="material-icons spec-icon">local_florist</span>
                            <div class="spec-info">
                                <div class="spec-label">Aroma</div>
                                <div class="spec-value"><?= $product['aroma'] ?></div>
                            </div>
                        </div>
                        <div class="spec-card">
                            <span class="material-icons spec-icon">verified</span>
                            <div class="spec-info">
                                <div class="spec-label">Brand</div>
                                <div class="spec-value"><?= $product['brand'] ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="ship" class="tab-content">
                    <div style="background:rgba(255,255,255,0.05); padding:15px; border-radius:10px;">
                        <p>✅ Dikirim dari Jakarta Utara</p>
                        <p>✅ Estimasi 2-4 Hari Kerja</p>
                        <p>✅ Garansi Pecah (Wajib Video Unboxing)</p>
                    </div>
                </div>
            </div>

            <!-- Desktop Form -->
            <form method="POST" action="" style="background:rgba(0,0,0,0.2); padding:20px; border-radius:15px; border:1px solid rgba(255,255,255,0.1);">
                <?php if($product['stok'] > 0): ?>
                    <div style="display:flex; align-items:center; gap:20px; margin-bottom:20px;">
                        <span style="font-weight:600;">Atur Jumlah:</span>
                        
                        <div class="qty-box" style="margin:0;">
                            <button type="button" class="qty-btn" onclick="upd(-1)">-</button>
                            <input type="number" id="qty" name="quantity" value="1" min="1" max="<?= $product['stok'] ?>" style="width:40px; background:none; border:none; color:#fff; text-align:center; font-weight:bold;" readonly>
                            <button type="button" class="qty-btn" onclick="upd(1)">+</button>
                        </div>

                        <?php if($product['stok'] < 5): ?>
                            <small style="color:#e74c3c; font-style:italic;">*Sisa sedikit, amankan sekarang!</small>
                        <?php endif; ?>
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1.5fr; gap:15px;">
                        <button type="submit" name="add_to_cart" class="btn-cart">
                            <span class="material-icons" style="vertical-align:middle;">shopping_cart</span> Keranjang
                        </button>
                        <button type="submit" name="buy_now" class="btn-buy">
                            <span class="material-icons" style="vertical-align:middle;">bolt</span> Beli Sekarang
                        </button>
                    </div>
                <?php else: ?>
                    <button type="button" disabled style="width:100%; padding:15px; background:#333; color:#777; border:none; border-radius:50px; cursor:not-allowed;">❌ Stok Habis</button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Mobile Fixed Bottom Bar -->
    <div class="fixed-bottom-bar">
        <form method="POST" action="">
            <div class="bottom-bar-content">
                <?php if($product['stok'] > 0): ?>
                    <div class="qty-mobile">
                        <button type="button" onclick="updMobile(-1)">-</button>
                        <input type="number" id="qtyMobile" name="quantity" value="1" min="1" max="<?= $product['stok'] ?>" readonly>
                        <button type="button" onclick="updMobile(1)">+</button>
                    </div>
                    <button type="submit" name="add_to_cart" class="btn-mobile cart">
                        <span class="material-icons">shopping_cart</span>
                    </button>
                    <button type="submit" name="buy_now" class="btn-mobile buy">
                        BELI
                    </button>
                <?php else: ?>
                    <button type="button" disabled class="btn-mobile" style="width:100%; background:#333; color:#777;">❌ Stok Habis</button>
                <?php endif; ?>
            </div>
        </form>
    </div>
    <?php endif; ?>
</div>

<div id="loginModal" class="modal" <?php if(isset($showLoginModal)) echo 'style="display:block;"'; ?>>
    <div class="modal-box">
        <span class="material-icons" style="font-size:50px; color:var(--accent);">lock</span>
        <h2 style="color:#fff; margin:10px 0;">Login Dulu Yuk!</h2>
        <p style="color:#ccc; margin-bottom:20px;">Kamu harus login untuk melanjutkan belanja.</p>
        <button onclick="window.location.href='login.php'" class="btn-buy" style="width:100%; margin-bottom:10px;">Login Sekarang</button>
        <button onclick="document.getElementById('loginModal').style.display='none'" style="background:none; border:1px solid #fff; color:#fff; padding:10px 20px; border-radius:50px; cursor:pointer;">Batal</button>
    </div>
</div>

<script>
    // FUNGSI GANTI TAB
    function openTab(evt, tabName) {
        var i, content, links;
        content = document.getElementsByClassName("tab-content");
        for (i = 0; i < content.length; i++) { 
            content[i].style.display = "none"; 
            content[i].classList.remove("active"); 
        }
        links = document.getElementsByClassName("tab-btn");
        for (i = 0; i < links.length; i++) { 
            links[i].classList.remove("active"); 
        }
        document.getElementById(tabName).style.display = "block";
        document.getElementById(tabName).classList.add("active");
        evt.currentTarget.classList.add("active");
    }

    // FUNGSI UPDATE QTY DESKTOP
    function upd(v) {
        let el = document.getElementById('qty');
        let elMobile = document.getElementById('qtyMobile');
        let val = parseInt(el.value) + v;
        let max = parseInt(el.getAttribute('max'));
        if(val >= 1 && val <= max) {
            el.value = val;
            if(elMobile) elMobile.value = val;
        }
    }

    // FUNGSI UPDATE QTY MOBILE
    function updMobile(v) {
        let el = document.getElementById('qtyMobile');
        let elDesktop = document.getElementById('qty');
        let val = parseInt(el.value) + v;
        let max = parseInt(el.getAttribute('max'));
        if(val >= 1 && val <= max) {
            el.value = val;
            if(elDesktop) elDesktop.value = val;
        }
    }
</script>

</body>
</html>
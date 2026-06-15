<?php
session_start();
require_once 'Config/Database.php';

// 1. Cek Login
if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login') {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='login.php';</script>";
    exit;
}

$id_user = $_SESSION['id_user'];

// 2. Ambil Data User (Untuk Alamat Otomatis)
$query_user = mysqli_query($connection, "SELECT * FROM tb_user WHERE id_user = '$id_user'");
$user = mysqli_fetch_assoc($query_user);

// 3. LOGIKA CERDAS: Cek apakah dari "Beli Sekarang" atau "Keranjang"
$checkout_items = [];
$total_belanja = 0;

// KASUS A: Beli Langsung (Ada ID di URL)
if (isset($_GET['id']) && isset($_GET['qty'])) {
    $id_produk = intval($_GET['id']);
    $qty = intval($_GET['qty']);
    
    $q = mysqli_query($connection, "SELECT * FROM tb_parfum WHERE id_parfum = '$id_produk'");
    $d = mysqli_fetch_assoc($q);
    
    if ($d) {
        $checkout_items[] = [
            'id' => $d['id_parfum'],
            'nama' => $d['nama_parfum'],
            'harga' => $d['harga_jual'],
            'qty' => $qty,
            'gambar' => $d['gambar'], 
            'subtotal' => $d['harga_jual'] * $qty
        ];
        $total_belanja += ($d['harga_jual'] * $qty);
    }
} 
// KASUS B: Dari Keranjang (Tidak ada ID di URL, ambil dari SESSION)
else if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $img_name = basename($item['image']); 
        
        $subtotal = $item['price'] * $item['quantity'];
        $checkout_items[] = [
            'id' => $item['id'],
            'nama' => $item['name'],
            'harga' => $item['price'],
            'qty' => $item['quantity'],
            'gambar' => $img_name,
            'subtotal' => $subtotal
        ];
        $total_belanja += $subtotal;
    }
} else {
    echo "<script>alert('Keranjang kosong!'); window.location='index2.php';</script>";
    exit;
}

// Hitung Ongkir & Total
$ongkir_default = 20000;
$total_bayar = $total_belanja + $ongkir_default;

// Logika COD
$batas_cod = 300000;
$bisa_cod = ($total_bayar <= $batas_cod);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Scentis</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { 
            --bg: #050021; 
            --card: #141E61; 
            --accent: #f39c12; 
            --text: #eee; 
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body { 
            font-family: 'Poppins', sans-serif; 
            background: var(--bg); 
            color: var(--text); 
            margin: 0; 
            padding: 40px 20px; 
        }
        
        .container { 
            max-width: 1100px; 
            margin: 0 auto; 
        }

        /* HEADER */
        .page-header { 
            position: relative; 
            text-align: center; 
            margin-bottom: 40px; 
            border-bottom: 1px solid rgba(255,255,255,0.1); 
            padding-bottom: 20px; 
        }
        
        .header-content {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .page-title { 
            margin: 0; 
            font-size: 2rem; 
            font-weight: 700; 
            color: white; 
        }
        
        .btn-back-custom { 
            display: inline-flex; 
            align-items: center; 
            justify-content: center;
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.1); 
            color: white; 
            text-decoration: none; 
            border-radius: 50%; 
            font-size: 0.9rem; 
            font-weight: 500; 
            transition: all 0.3s ease; 
            border: 1px solid rgba(255,255,255,0.1); 
            flex-shrink: 0;
        }
        
        .btn-back-custom:hover { 
            background: var(--accent); 
            color: var(--bg); 
            border-color: var(--accent); 
            transform: translateX(-5px); 
        }
        
        .btn-back-custom .material-icons {
            font-size: 24px;
        }

        /* GRID */
        .checkout-grid { 
            display: grid; 
            grid-template-columns: 1.6fr 1fr; 
            gap: 40px; 
        }
        
        .card { 
            background: var(--card); 
            padding: 35px; 
            border-radius: 20px; 
            box-shadow: 0 15px 40px rgba(0,0,0,0.3); 
            border: 1px solid rgba(255,255,255,0.05); 
        }
        
        h2 { 
            margin-top: 0; 
            border-bottom: 1px dashed rgba(255,255,255,0.2); 
            padding-bottom: 15px; 
            font-size: 1.2rem; 
            margin-bottom: 20px; 
            color: var(--accent); 
        }

        /* FORM */
        .form-group { 
            margin-bottom: 25px; 
        }
        
        .form-label { 
            display: block; 
            margin-bottom: 10px; 
            font-size: 0.9rem; 
            opacity: 0.8; 
            font-weight: 500; 
        }
        
        .form-control { 
            width: 100%; 
            padding: 15px; 
            border-radius: 12px; 
            border: 1px solid rgba(255,255,255,0.1); 
            background: rgba(0,0,0,0.3); 
            color: white; 
            box-sizing: border-box; 
            font-family: inherit; 
            font-size: 1rem; 
        }
        
        .form-control:focus { 
            outline: none; 
            border-color: var(--accent); 
            background: rgba(0,0,0,0.5); 
        }

        /* RADIO BUTTON STYLE */
        .option-box { 
            display: flex; 
            gap: 15px; 
        }
        
        .radio-option { 
            flex: 1; 
            position: relative; 
        }
        
        .radio-option input { 
            position: absolute; 
            opacity: 0; 
        }
        
        .radio-tile { 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            justify-content: center; 
            background: rgba(0,0,0,0.2); 
            border: 2px solid rgba(255,255,255,0.1); 
            border-radius: 12px; 
            padding: 20px; 
            cursor: pointer; 
            transition: 0.3s; 
            height: 100%; 
            box-sizing: border-box; 
            text-align: center; 
        }
        
        .radio-option input:checked + .radio-tile { 
            border-color: var(--accent); 
            background: rgba(243, 156, 18, 0.15); 
            color: var(--accent); 
            box-shadow: 0 0 15px rgba(243, 156, 18, 0.2); 
        }
        
        .radio-tile span { 
            font-size: 0.85rem; 
            margin-top: 8px; 
            font-weight: 600; 
        }
        
        .radio-tile .material-icons { 
            font-size: 28px; 
        }

        /* CSS KHUSUS UNTUK DISABLE COD */
        .radio-option.disabled { 
            opacity: 0.5; 
            cursor: not-allowed; 
        }
        
        .radio-option.disabled .radio-tile { 
            background: rgba(255, 0, 0, 0.05); 
            border-color: rgba(255, 255, 255, 0.05); 
        }
        
        .radio-option.disabled:hover .radio-tile { 
            transform: none; 
            box-shadow: none; 
            border-color: rgba(255, 255, 255, 0.05); 
        }

        /* RIGHT COLUMN */
        .product-item { 
            display: flex; 
            gap: 20px; 
            margin-bottom: 25px; 
            padding-bottom: 25px; 
            border-bottom: 1px dashed rgba(255,255,255,0.1); 
        }
        
        .product-item img { 
            width: 90px; 
            height: 90px; 
            border-radius: 12px; 
            object-fit: cover; 
            border: 2px solid var(--accent); 
        }
        
        .summary-row { 
            display: flex; 
            justify-content: space-between; 
            margin-bottom: 12px; 
            font-size: 0.95rem; 
            opacity: 0.8; 
        }
        
        .summary-total { 
            display: flex; 
            justify-content: space-between; 
            margin-top: 25px; 
            padding-top: 20px; 
            border-top: 2px solid rgba(255,255,255,0.2); 
            font-weight: 700; 
            font-size: 1.4rem; 
            color: var(--accent); 
        }
        
        .btn-checkout { 
            background: linear-gradient(45deg, var(--accent), #e67e22); 
            color: var(--bg); 
            border: none; 
            padding: 18px; 
            width: 100%; 
            border-radius: 12px; 
            font-weight: 700; 
            cursor: pointer; 
            margin-top: 30px; 
            transition: 0.3s; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            gap: 10px; 
            font-size: 1.1rem; 
            box-shadow: 0 5px 15px rgba(243, 156, 18, 0.3); 
        }
        
        .btn-checkout:hover { 
            transform: translateY(-3px); 
            box-shadow: 0 8px 20px rgba(243, 156, 18, 0.5); 
        }
        
        /* ========== RESPONSIVE DESIGN ========== */

        /* Tablet & Small Desktop (max-width: 1024px) */
        @media (max-width: 1024px) {
            .checkout-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }
            
            .page-title {
                font-size: 1.8rem;
            }
            
            .card {
                padding: 30px;
            }
        }

        /* Tablet Portrait (max-width: 768px) */
        @media (max-width: 768px) {
            body {
                padding: 20px 15px;
            }
            
            .container {
                max-width: 100%;
            }
            
            /* Header */
            .page-header {
                margin-bottom: 25px;
                padding-bottom: 15px;
            }
            
            .header-content {
                gap: 12px;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
            
            .btn-back-custom {
                width: 40px;
                height: 40px;
            }
            
            .btn-back-custom .material-icons {
                font-size: 22px;
            }
            
            /* Card */
            .card {
                padding: 25px 20px;
                border-radius: 15px;
            }
            
            h2 {
                font-size: 1.1rem;
                margin-bottom: 18px;
            }
            
            /* Form */
            .form-group {
                margin-bottom: 20px;
            }
            
            .form-control {
                padding: 12px;
                font-size: 0.95rem;
            }
            
            /* Radio Options */
            .option-box {
                gap: 12px;
            }
            
            .radio-tile {
                padding: 15px 10px;
            }
            
            .radio-tile .material-icons {
                font-size: 24px;
            }
            
            .radio-tile span {
                font-size: 0.8rem;
            }
            
            /* Product Item */
            .product-item {
                gap: 15px;
                margin-bottom: 20px;
                padding-bottom: 20px;
            }
            
            .product-item img {
                width: 70px;
                height: 70px;
            }
            
            /* Summary */
            .summary-row {
                font-size: 0.9rem;
                margin-bottom: 10px;
            }
            
            .summary-total {
                font-size: 1.2rem;
                margin-top: 20px;
                padding-top: 15px;
            }
            
            /* Button */
            .btn-checkout {
                padding: 15px;
                font-size: 1rem;
                margin-top: 20px;
            }
            
            /* Sticky positioning untuk mobile */
            .right-col .card {
                position: static !important;
            }
        }

        /* Mobile Landscape (max-width: 640px) */
        @media (max-width: 640px) {
            .checkout-grid {
                gap: 20px;
            }
            
            .card {
                padding: 20px 15px;
            }
            
            h2 {
                font-size: 1rem;
            }
            
            .option-box {
                flex-direction: column;
                gap: 10px;
            }
            
            .radio-tile {
                flex-direction: row;
                justify-content: flex-start;
                gap: 12px;
                padding: 12px 15px;
            }
            
            .radio-tile .material-icons {
                font-size: 22px;
            }
            
            .radio-tile span {
                font-size: 0.85rem;
                margin-top: 0;
                text-align: left;
            }
        }

        /* Small Mobile (max-width: 480px) */
        @media (max-width: 480px) {
            body {
                padding: 15px 10px;
            }
            
            .header-content {
                gap: 10px;
            }
            
            .page-title {
                font-size: 1.3rem;
            }
            
            .btn-back-custom {
                width: 38px;
                height: 38px;
            }
            
            .btn-back-custom .material-icons {
                font-size: 20px;
            }
            
            .card {
                padding: 18px 12px;
                border-radius: 12px;
            }
            
            h2 {
                font-size: 0.95rem;
                padding-bottom: 12px;
                margin-bottom: 15px;
            }
            
            h2 .material-icons {
                font-size: 18px !important;
                margin-right: 8px !important;
            }
            
            .form-group {
                margin-bottom: 18px;
            }
            
            .form-label {
                font-size: 0.85rem;
                margin-bottom: 8px;
            }
            
            .form-control {
                padding: 10px;
                font-size: 0.9rem;
                border-radius: 10px;
            }
            
            .product-item {
                gap: 12px;
                margin-bottom: 18px;
                padding-bottom: 18px;
            }
            
            .product-item img {
                width: 60px;
                height: 60px;
                border-radius: 10px;
            }
            
            .summary-row {
                font-size: 0.85rem;
                margin-bottom: 8px;
            }
            
            .summary-total {
                font-size: 1.1rem;
                margin-top: 18px;
                padding-top: 12px;
            }
            
            .btn-checkout {
                padding: 14px;
                font-size: 0.95rem;
                margin-top: 18px;
                gap: 8px;
            }
            
            .btn-checkout .material-icons {
                font-size: 18px;
            }
            
            .radio-tile {
                padding: 10px 12px;
                gap: 10px;
            }
            
            .radio-tile .material-icons {
                font-size: 20px;
            }
            
            .radio-tile span {
                font-size: 0.8rem;
            }
        }

        /* Extra Small Mobile (max-width: 360px) */
        @media (max-width: 360px) {
            .header-content {
                gap: 8px;
            }
            
            .page-title {
                font-size: 1.2rem;
            }
            
            .btn-back-custom {
                width: 36px;
                height: 36px;
            }
            
            .btn-back-custom .material-icons {
                font-size: 18px;
            }
            
            .card {
                padding: 15px 10px;
            }
            
            h2 {
                font-size: 0.9rem;
            }
            
            .form-control {
                padding: 8px;
                font-size: 0.85rem;
            }
            
            .product-item img {
                width: 55px;
                height: 55px;
            }
            
            .summary-row {
                font-size: 0.8rem;
            }
            
            .summary-total {
                font-size: 1rem;
            }
            
            .btn-checkout {
                padding: 12px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="page-header">
        <div class="header-content">
            <a href="cart.php" class="btn-back-custom">
                <span class="material-icons">arrow_back</span>
            </a>
            <h1 class="page-title">Checkout Pengiriman</h1>
        </div>
    </div>

    <form action="proses_transaksi.php" method="POST">
        <input type="hidden" name="total_bayar" value="<?= $total_bayar ?>">

        <div class="checkout-grid">
            
            <div class="left-col">
                <div class="card">
                    <h2><span class="material-icons" style="vertical-align: middle; margin-right: 10px;">location_on</span> Alamat Pengiriman</h2>
                    <div class="form-group">
                        <label class="form-label">Penerima</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" readonly style="opacity: 0.7;">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="no_telp" class="form-control" value="<?= htmlspecialchars($user['no_telp']) ?>" required placeholder="Masukan No. Telp Aktif">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control" rows="3" required placeholder="Nama Jalan, Nomor Rumah, RT/RW, Kecamatan, Kota..."><?= htmlspecialchars($user['alamat']) ?></textarea>
                    </div>
                </div>

                <div class="card" style="margin-top: 30px;">
                    <h2><span class="material-icons" style="vertical-align: middle; margin-right: 10px;">local_shipping</span> Metode Pengiriman</h2>
                    <div class="option-box">
                        <label class="radio-option">
                            <input type="radio" name="kurir" value="Scentis Express" checked>
                            <div class="radio-tile">
                                <span class="material-icons">local_shipping</span>
                                <span>Scentis Express</span>
                                <span style="font-size: 0.7rem; opacity: 0.7;">Rp 20.000</span>
                            </div>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="kurir" value="JNE">
                            <div class="radio-tile">
                                <span class="material-icons">inventory_2</span>
                                <span>JNE Reguler</span>
                                <span style="font-size: 0.7rem; opacity: 0.7;">Rp 22.000</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="card" style="margin-top: 30px;">
                    <h2><span class="material-icons" style="vertical-align: middle; margin-right: 10px;">payments</span> Metode Pembayaran</h2>
                    <div class="option-box">
                        <label class="radio-option">
                            <input type="radio" name="metode_bayar" value="Transfer Bank" checked>
                            <div class="radio-tile">
                                <span class="material-icons">account_balance</span>
                                <span>Transfer Bank</span>
                            </div>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="metode_bayar" value="E-Wallet">
                            <div class="radio-tile">
                                <span class="material-icons">account_balance_wallet</span>
                                <span>E-Wallet</span>
                            </div>
                        </label>
                        
                        <label class="radio-option <?= $bisa_cod ? '' : 'disabled' ?>" title="<?= $bisa_cod ? '' : 'Total pesanan diatas Rp 300rb tidak bisa COD' ?>">
                            <input type="radio" name="metode_bayar" value="COD" <?= $bisa_cod ? '' : 'disabled' ?>>
                            <div class="radio-tile">
                                <span class="material-icons">payments</span>
                                <span>COD</span>
                                <?php if(!$bisa_cod): ?>
                                    <span style="font-size: 0.65rem; color: #e74c3c; margin-top: 5px; font-weight:700;">Max IDR 300rb</span>
                                <?php endif; ?>
                            </div>
                        </label>

                    </div>
                    <?php if(!$bisa_cod): ?>
                        <p style="font-size: 0.8rem; color: #e74c3c; margin-top: 15px; text-align: center;">
                            *COD tidak tersedia untuk transaksi di atas Rp 300.000
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="right-col">
                <div class="card" style="position: sticky; top: 20px;">
                    <h2>Ringkasan Pesanan</h2>
                    
                    <?php foreach ($checkout_items as $item): ?>
                        <div class="product-item">
                            <img src="assets/img/parfum/<?= $item['gambar'] ?>" alt="Produk" onerror="this.src='images/default-perfume.jpg'">
                            <div style="flex: 1;">
                                <div style="font-weight: 700; margin-bottom: 5px; font-size: 1.1rem;"><?= $item['nama'] ?></div>
                                <div style="font-size: 0.9rem; color: var(--accent);">
                                    <?= $item['qty'] ?> pcs x IDR <?= number_format($item['harga']) ?>
                                </div>
                            </div>
                            
                            <input type="hidden" name="id_produk[]" value="<?= $item['id'] ?>">
                            <input type="hidden" name="qty[]" value="<?= $item['qty'] ?>">
                            <input type="hidden" name="subtotal[]" value="<?= $item['subtotal'] ?>">
                        </div>
                    <?php endforeach; ?>

                    <div class="summary-row">
                        <span>Subtotal Produk</span>
                        <span>IDR <?= number_format($total_belanja) ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Biaya Pengiriman</span>
                        <span>IDR <?= number_format($ongkir_default) ?></span>
                    </div>

                    <div class="summary-total">
                        <span>Total Tagihan</span>
                        <span>IDR <?= number_format($total_bayar) ?></span>
                    </div>

                    <button type="submit" class="btn-checkout" onclick="return confirm('Apakah pesanan sudah benar?')">
                        <span class="material-icons">lock</span> BUAT PESANAN
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>

</body>
</html>
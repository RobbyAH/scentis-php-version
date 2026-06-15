<?php
session_start();
require_once 'Config/Database.php'; 

// Cek status Admin
$isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] == 'admin');

// --- PROSES KERANJANG ---
if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
if (isset($_POST['add_to_cart']) && isset($_SESSION['status']) && $_SESSION['status'] == 'login') {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_type = $_POST['product_type'];
    
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $product_id) {
            $item['quantity']++;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $product_id,
            'name' => $product_name,
            'price' => $product_price,
            'image' => $product_image,
            'type' => $product_type,
            'quantity' => 1
        ];
    }
    header("Location: products.php?kategori=" . (isset($_GET['kategori']) ? $_GET['kategori'] : '')); 
    exit;
}

// --- LOGIKA FILTER PRODUK ---
$whereClause = "";
$titlePage = "ALL PRODUCTS";

if (isset($_GET['kategori'])) {
    $cat = $_GET['kategori'];
    if ($cat == 'Wanita') {
        $whereClause = "WHERE gender = 'Female' OR gender = 'Unisex' OR kategori LIKE '%Wanita%'";
        $titlePage = "WOMEN'S COLLECTION";
    } elseif ($cat == 'Pria') {
        $whereClause = "WHERE gender = 'Male' OR gender = 'Unisex' OR kategori LIKE '%Pria%'";
        $titlePage = "MEN'S COLLECTION";
    } elseif ($cat == 'Unisex') {
        $whereClause = "WHERE gender = 'Unisex'";
        $titlePage = "UNISEX COLLECTION";
    }
}

// Ambil data dari database
$query = "SELECT * FROM tb_parfum $whereClause ORDER BY created_at DESC";
$result = mysqli_query($connection, $query);

// Hitung Cart & Fav
$cart_count = 0;
foreach ($_SESSION['cart'] as $item) { $cart_count += $item['quantity']; }

$fav_count = 0;
if (isset($_SESSION['id_user'])) {
    $id_user_login = $_SESSION['id_user'];
    $query_fav = mysqli_query($connection, "SELECT COUNT(*) as total FROM tb_favorit WHERE id_user = '$id_user_login'");
    $data_fav = mysqli_fetch_assoc($query_fav);
    $fav_count = $data_fav['total'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titlePage ?> - SCENTIS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* === RESET & VARIABEL (SAMA DENGAN INDEX) === */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --footer-color: #141E61;
            --primary-color: #EEEEEE;
            --secondary-color: #050021ff; 
            --accent-color: #f39c12;
            --text-dark: #EEEEEE;
            --bg-light: #050021ff;
            --white: #141E61;
        }
        body { font-family: 'Roboto', sans-serif; line-height: 1.6; color: var(--text-dark); background: var(--bg-light); overflow-x: hidden; }
        
        /* === NAVBAR DESKTOP (SAMA PERSIS DENGAN INDEX) === */
        #navbar { display: flex; justify-content: space-between; align-items: center; padding: 1.5rem 5%; position: fixed; top: 0; left: 0; right: 0; background: rgba(20, 30, 97, 0.98); box-shadow: 0 2px 15px rgba(0, 0, 0, 0.3); backdrop-filter: blur(10px); z-index: 1000; transition: all 0.4s ease; }
        .logo-pic { height: 50px; width: auto; transition: transform 0.3s ease; }
        .nav-left { flex: 0 0 auto; }
        .nav-right { display: flex; align-items: center; gap: 1.5rem; flex: 1; justify-content: flex-end; }
        
        /* Search Bar Desktop */
        .navbar-search { position: relative; display: flex; align-items: center; }
        .navbar-search input { width: 350px; padding: 0.6rem 3.5rem 0.6rem 1.2rem; border-radius: 999px; border: 1px solid rgba(255, 255, 255, 0.3); background: rgba(255, 255, 255, 0.1); color: white; outline: none; transition: all 0.3s ease; }
        .navbar-search input:focus { width: 400px; background: rgba(255, 255, 255, 0.2); border-color: #f39c12; }
        .navbar-search .search-icon { position: absolute; right: 8px; width: 32px; height: 32px; background: #f39c12; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; }

        /* Menu Desktop */
        .menu { display: flex; gap: 1.5rem; align-items: center; list-style: none; }
        .menu-items a { text-decoration: none; color: var(--primary-color); font-weight: 500; font-size: 1rem; transition: 0.3s; position: relative; padding: 0.5rem 0; }
        .menu-items a:hover { color: var(--accent-color); }
        
        /* Dropdown Desktop */
        .dropdown-nav { position: relative; }
        .dropdown-content { position: absolute; top: 100%; left: 50%; transform: translateX(-50%) translateY(10px); background: var(--white); min-width: 180px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); border-radius: 10px; padding: 10px 0; list-style: none; opacity: 0; visibility: hidden; transition: all 0.3s ease; z-index: 1000; }
        .dropdown-content.show { opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0); display: block !important; }
        .dropdown-content li a { display: block; padding: 10px 20px; color: var(--primary-color); text-align: center; }
        .dropdown-content li a:hover { background-color: var(--accent-color); }

        /* Icons & Profile Desktop */
        .cart-icon-container { position: relative; cursor: pointer; }
        .cart-icon { font-size: 1.5rem; color: var(--primary-color); }
        .cart-badge { position: absolute; top: -8px; right: -10px; background: var(--accent-color); color: white; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 600; }
        
        .profile-container { position: relative; display: inline-block; }
        .profile-container::after { content: ""; position: absolute; top: 100%; left: 0; width: 100%; height: 30px; display: block; z-index: 1;}
        .profile-pic { width: 45px; height: 45px; border-radius: 50%; border: 3px solid var(--accent-color); cursor: pointer; transition: all 0.3s ease; object-fit: cover; }
        .profile-pic:hover { transform: scale(1.1); box-shadow: 0 0 20px rgba(243, 156, 18, 0.5); }
        
        .dropdown-menu { position: absolute; top: 130%; right: 0; background: var(--white); border-radius: 10px; box-shadow: 0 5px 25px rgba(0, 0, 0, 0.3); min-width: 180px; opacity: 0; visibility: hidden; transition: all 0.3s ease; padding: 10px 0; border: 1px solid rgba(255,255,255,0.1); z-index: 1000; }
        .dropdown-menu.show { opacity: 1; visibility: visible; transform: translateY(0); display: block; }
        .dropdown-menu::before { content: ""; position: absolute; top: -12px; right: 15px; border-left: 12px solid transparent; border-right: 12px solid transparent; border-bottom: 12px solid var(--white); filter: drop-shadow(0 -2px 2px rgba(0,0,0,0.2)); display: block; z-index: 1001;}
        .dropdown-item { display: flex; justify-content: center; padding: 10px 20px; color: #EEE; text-decoration: none; transition: 0.3s; }
        .dropdown-item:hover { background: rgba(243, 156, 18, 0.2); color: #f39c12; }

        /* Hamburger Styles */
        .hamburger { display: none; flex-direction: column; gap: 6px; background: none; border: none; cursor: pointer; z-index: 10001; padding: 5px; }
        .hamburger span { width: 28px; height: 3px; background: var(--primary-color); border-radius: 4px; transition: all 0.3s ease; }
        .hamburger.active span:nth-child(1) { transform: rotate(45deg) translate(8px, 8px); }
        .hamburger.active span:nth-child(2) { opacity: 0; }
        .hamburger.active span:nth-child(3) { transform: rotate(-45deg) translate(8px, -8px); }
        
        .cart-text, .fav-text { display: none !important; }

        /* === LAYOUT HALAMAN PRODUCT === */
        .page-container { padding: 8rem 5% 4rem; min-height: 100vh; }
        .page-title { text-align: center; font-family: 'Poppins', sans-serif; font-size: 2.5rem; margin-bottom: 3rem; color: #fff; text-transform: uppercase; letter-spacing: 2px; position: relative; }
        .page-title::after { content: ''; display: block; width: 80px; height: 4px; background: var(--accent-color); margin: 10px auto 0; border-radius: 2px; }

        /* Grid System Responsif */
        .product-grid {
            display: grid;
            /* Default Desktop: Kartu lebar minimal 260px */
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); 
            gap: 30px;
            justify-content: center;
        }

        /* Card Style */
        .product-card { background: var(--white); border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3); transition: transform 0.3s ease; position: relative; padding-bottom: 15px; display: flex; flex-direction: column; }
        .product-card:hover { transform: translateY(-10px); z-index: 5; }
        .product-img { width: 100%; height: 280px; position: relative; overflow: hidden; border-radius: 15px 15px 0 0; cursor: pointer; }
        .product-img img { width: 100%; height: 100%; object-fit: cover; }
        .product-info-section { padding: 1rem 1.2rem; cursor: pointer; flex-grow: 1; }
        .product-name { font-family: 'Poppins', sans-serif; font-size: 1.1rem; margin: 0 0 0.2rem; color: var(--primary-color); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .product-meta { font-size: 0.85rem; color: var(--text-light); opacity: 0.8; margin-bottom: 0.5rem; text-transform: uppercase; display: flex; justify-content: space-between; align-items: center; }
        .product-price { color: var(--accent-color); font-size: 1.2rem; font-weight: 600; margin-bottom: 1rem; }
        
        .action-buttons { padding: 0 15px 15px; display: flex; gap: 10px; }
        .btn-cart, .btn-quick { flex: 1; padding: 0.8rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: 0.3s; display: flex; align-items: center; justify-content: center; gap: 5px; font-size: 0.9rem; text-decoration: none; }
        .btn-cart { background: var(--primary-color); color: var(--secondary-color); width: 100%; }
        .btn-cart:hover { background: var(--accent-color); color: var(--white); }
        .btn-quick { background: transparent; border: 1px solid var(--accent-color); color: var(--accent-color); }
        .btn-quick:hover { background: var(--accent-color); color: var(--white); }
        
        .btn-wishlist { position: absolute; top: 15px; right: 15px; z-index: 20; background: rgba(255,255,255,0.2); backdrop-filter: blur(5px); border: none; border-radius: 50%; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: 0.3s; }
        .btn-wishlist .material-icons { font-size: 20px; color: white; }
        .btn-wishlist.active .material-icons { color: #e74c3c; }

        /* Modal */
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.7); z-index: 9999; justify-content: center; align-items: center; }
        .modal.active { display: flex; } 
        .modal-content { background: var(--white); padding: 2.5rem; border-radius: 15px; text-align: center; max-width: 400px; animation: slideDown 0.3s ease; }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-50px); } to { opacity: 1; transform: translateY(0); } }
        .modal-btn { padding: 0.8rem 2rem; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; margin: 0 5px; }
        .modal-btn-primary { background: var(--accent-color); color: white; }
        .modal-btn-secondary { background: rgba(238, 238, 238, 0.2); color: var(--primary-color); }
        
        .no-product { text-align: center; color: #fff; width: 100%; font-size: 1.2rem; margin-top: 50px; }

        /* === MOBILE RESPONSIVE === */
        @media (max-width: 768px) {
            .hamburger { display: flex; }
            .desktop-profile { display: none !important; }
            
            /* Logo & Navbar Header */
            .logo-pic { height: 35px !important; width: auto; }
            #navbar { padding: 1rem 3% !important; }
            .nav-left { flex: 0 0 auto; }
            .nav-right { flex: 1; display: flex; align-items: center; justify-content: flex-end; gap: 8px; }

            /* Search Bar Mobile (Long Version) */
            .navbar-search { display: flex !important; flex: 1; max-width: 220px; margin-right: 5px; }
            .navbar-search input { width: 100% !important; padding: 0.5rem 2.5rem 0.5rem 1rem; font-size: 0.8rem; transition: none !important; }
            .navbar-search input:focus { width: 100% !important; }

            /* Menu Hamburger Fullscreen */
            .menu { position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100%; height: 100dvh; background: rgba(20, 30, 97, 0.98); backdrop-filter: blur(10px); flex-direction: column; justify-content: flex-start; align-items: center; padding-top: 80px; gap: 0; transform: translateX(100%); transition: transform 0.4s ease; z-index: 10001; overflow-y: auto; padding-bottom: 80px; }
            .menu.active { transform: translateX(0); }
            
            /* Item Menu */
            .menu-items { width: 100%; text-align: center; border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important; display: flex; flex-direction: column; align-items: center; flex-shrink: 0; }
            .menu-items a { font-size: 1.1rem; display: block; padding: 18px 0; color: #fff; text-transform: uppercase; letter-spacing: 1px; width: 100%; }
            
            /* Dropdown Mobile */
            .dropdown-nav { height: auto !important; min-height: auto !important; flex-direction: column; width: 100%; border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important; display: flex !important; }
            .dropdown-content { position: relative !important; width: 100% !important; left: 0 !important; top: 0 !important; transform: none !important; display: none; background: rgba(0, 0, 0, 0.2); box-shadow: none; margin: 0; padding: 0; border: none; }
            .dropdown-content.show { display: block !important; }
            .dropdown-content li { width: 100%; text-align: center; border-bottom: 1px solid rgba(255, 255, 255, 0.05); display: block; }
            .dropdown-content li a { font-size: 1rem; padding: 15px 0 !important; border-bottom: none !important; }
            
            /* Text Cart & Favourite */
            .cart-text, .fav-text { display: inline-block !important; padding: 2px 0; font-size: 1.2rem; color: #fff; margin-left: 10px; font-weight: 500; text-transform: uppercase; }
            .menu-items .material-icons, .menu-items .cart-icon { display: none !important; } 
            .cart-badge { position: relative; top: -2px; margin-left: 10px; display: inline-flex; }
            
            /* Profil Mobile (Fix Jarak & Posisi) */
            .profile-container { 
                border-bottom: none !important; 
                margin-top: 20px !important; 
                margin-bottom: 60px; 
                display: flex !important; 
                flex-direction: column !important; 
                align-items: center !important; 
                width: 100%; 
                height: auto !important; 
            }
            .dropdown-menu {
                position: relative !important; display: none; top: 0 !important; width: 100% !important; background: rgba(0, 0, 0, 0.2) !important; margin-top: 15px !important; opacity: 1 !important; visibility: visible !important; box-shadow: none !important; border: none !important; transform: none !important;
            }
            .dropdown-menu.show { display: block !important; }
            .dropdown-item { color: #fff !important; padding: 15px 0 !important; text-align: center !important; justify-content: center !important; border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important; }
            .dropdown-menu::before { display: none !important; }

            /* === PRODUCT GRID RESPONSIVE (2 KOLOM) === */
            .page-container { padding-top: 6rem; padding-left: 10px; padding-right: 10px; }
            .page-title { font-size: 1.8rem; margin-bottom: 2rem; }
            
            .product-grid {
                /* Ganti jadi 2 kolom, lebar minimal kartu dikecilkan jadi 150px */
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); 
                gap: 15px; /* Jarak antar kartu lebih rapat */
            }
            
            .product-img { height: 180px; } /* Gambar lebih pendek */
            .product-info-section { padding: 0.8rem; }
            .product-name { font-size: 0.95rem; }
            .product-price { font-size: 1rem; }
            .product-meta { font-size: 0.7rem; }
            
            /* Tombol Cart & Detail jadi atas bawah biar muat */
            .action-buttons { flex-direction: column; gap: 5px; padding: 10px; }
            .btn-cart, .btn-quick { font-size: 0.8rem; padding: 0.5rem; }
        }
    </style>
</head>
<body>

    <header id="header">
        <nav id="navbar">
            <div class="nav-left">
                <img class="logo-pic" src="images/logoscen.png" alt="SCENTIS Logo">
            </div>

            <div class="nav-right">
                <div class="navbar-search">
                    <input type="text" id="navbarSearch" placeholder="Cari produk..." onkeyup="filterProducts()">
                    <span class="search-icon"><span class="material-icons">search</span></span>
                </div>

                <ul class="menu" id="menu">
                    <li class="menu-items"><a href="index2.php">Home</a></li>
                    
                    <li class="menu-items dropdown-nav">
                        <a href="javascript:void(0)" id="productBtn">Products <span class="arrow">▾</span></a>
                        <ul class="dropdown-content" id="productDropdown">
                            <li><a href="products.php?kategori=Wanita">Women's</a></li>
                            <li><a href="products.php?kategori=Pria">Men's</a></li>
                            <li><a href="products.php?kategori=Unisex">Unisex</a></li>
                        </ul>
                    </li>
                    
                    <li class="menu-items"><a href="index2.php#about">About</a></li>
                    <li class="menu-items"><a href="index2.php#contact">Contact</a></li>
                    
                    <?php if(isset($_SESSION['status']) && $_SESSION['status'] == 'login'): ?>
                        <li class="menu-items">
                            <a href="cart.php" class="cart-icon-container">
                                <span class="material-icons cart-icon">shopping_cart</span>
                                <span class="cart-text">Cart</span>
                                <?php if($cart_count > 0): ?><span class="cart-badge"><?= $cart_count ?></span><?php endif; ?>
                            </a>
                        </li>

                        <li class="menu-items">
                            <a href="favorit.php" class="cart-icon-container">
                                <span class="material-icons cart-icon">favorite</span>
                                <span class="fav-text">Favourite</span>
                                <?php if($fav_count > 0): ?><span class="cart-badge" id="fav-badge"><?= $fav_count ?></span><?php endif; ?>
                            </a>
                        </li>

                        <li class="menu-items profile-container">
                            <img class="profile-pic" id="profileBtn" src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['username']); ?>&background=f39c12&color=fff">
                            <div class="dropdown-menu" id="profileDropdown">
                                <a href="profile.php" class="dropdown-item">Profile</a>
                                <?php if ($_SESSION['role'] == 'admin'): ?>
                                    <a href="view/admin/index.php" class="dropdown-item">Dashboard Admin</a>
                                <?php endif; ?>
                                <a href="view/logout.php" class="dropdown-item">Logout</a>
                            </div>
                        </li>
                    <?php else: ?>
                        <li class="menu-items"><a href="login.php">Login</a></li>
                    <?php endif; ?>
                </ul>
                
                <button class="hamburger" id="hamburger"><span></span><span></span><span></span></button>
            </div>
        </nav>
    </header>

    <div class="page-container">
        <h1 class="page-title"><?= $titlePage ?></h1>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="product-grid">
                <?php while ($product = mysqli_fetch_assoc($result)): ?>
                    <div class="product-card" data-name="<?= strtolower($product['nama_parfum']); ?>" data-type="<?= strtolower($product['kategori']); ?>">
                        
                        <?php if (!$isAdmin): ?>
                            <button class="btn-wishlist" onclick="toggleFavorit(<?= $product['id_parfum']; ?>, this)">
                                <span class="material-icons">favorite</span>
                            </button>
                        <?php endif; ?>

                        <div class="product-img" onclick="window.location.href='detail_produk.php?id=<?= $product['id_parfum']; ?>'">
                            <img src="assets/img/parfum/<?= $product['gambar']; ?>" onerror="this.src='images/default-perfume.jpg'">
                            <?php if ($product['stok'] <= 0): ?>
                                <span style="position:absolute; top:10px; left:10px; background:gray; color:white; padding:4px 8px; border-radius:5px; font-size:0.7rem; font-weight:bold;">❌ Habis</span>
                            <?php endif; ?>
                        </div>

                        <div class="product-info-section" onclick="window.location.href='detail_produk.php?id=<?= $product['id_parfum']; ?>'">
                            <h3 class="product-name"><?= htmlspecialchars($product['nama_parfum']); ?></h3>
                            <div class="product-meta">
                                <span><?= htmlspecialchars($product['kategori']); ?></span>
                                <span><?= isset($product['volume']) ? $product['volume'] : '0'; ?> ML</span>
                            </div>
                            <h4 class="product-price">IDR <?= number_format($product['harga_jual'], 0, ',', '.'); ?></h4>
                            <?php if ($isAdmin): ?>
                                <p style="color:#e74c3c; font-size:0.9rem;">Stok: <?= $product['stok']; ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="action-buttons">
                            <?php if (!$isAdmin): ?>
                                <form method="POST" action="" onsubmit="return checkLogin(event)" style="flex:1;">
                                    <input type="hidden" name="product_id" value="<?= $product['id_parfum']; ?>">
                                    <input type="hidden" name="product_name" value="<?= htmlspecialchars($product['nama_parfum']); ?>">
                                    <input type="hidden" name="product_price" value="<?= $product['harga_jual']; ?>">
                                    <input type="hidden" name="product_image" value="assets/img/parfum/<?= $product['gambar']; ?>">
                                    <input type="hidden" name="product_type" value="<?= htmlspecialchars($product['kategori']); ?>">
                                    <input type="hidden" name="add_to_cart" value="1">
                                    <button type="submit" class="btn-cart" <?= ($product['stok'] <= 0) ? 'disabled' : ''; ?>>
                                        <span class="material-icons" style="font-size:16px;">shopping_cart</span>
                                        <?= ($product['stok'] <= 0) ? 'HABIS' : 'Cart'; ?>
                                    </button>
                                </form>
                                <a href="detail_produk.php?id=<?= $product['id_parfum']; ?>" class="btn-quick">
                                    <span class="material-icons" style="font-size:16px;">visibility</span> Detail
                                </a>
                            <?php else: ?>
                                <a href="detail_produk.php?id=<?= $product['id_parfum']; ?>" class="btn-quick" style="width:100%;">
                                    <span class="material-icons" style="font-size:16px;">visibility</span> Detail
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="no-product">Produk tidak ditemukan untuk kategori ini.</p>
        <?php endif; ?>
    </div>

    <div class="modal" id="loginModal">
        <div class="modal-content">
            <h2>Login Diperlukan</h2>
            <p>Silakan login terlebih dahulu untuk belanja.</p>
            <div style="margin-top:20px;">
                <button class="modal-btn modal-btn-primary" onclick="window.location.href='login.php'">Login</button>
                <button class="modal-btn modal-btn-secondary" onclick="document.getElementById('loginModal').style.display='none'">Batal</button>
            </div>
        </div>
    </div>

    <script>
        // === JAVASCRIPT UNTUK NAVBAR RESPONSIVE (DARI INDEX) ===
        document.addEventListener("DOMContentLoaded", function() {
            const hamburger = document.getElementById("hamburger");
            const menu = document.getElementById("menu");
            
            // Toggle Hamburger
            if(hamburger && menu) {
                hamburger.addEventListener("click", () => {
                    hamburger.classList.toggle("active");
                    menu.classList.toggle("active");
                });
            }

            // Dropdown Logic (Reusable)
            function setupDropdown(btnId, menuId, containerSelector, otherMenuId) {
                const btn = document.getElementById(btnId);
                const menu = document.getElementById(menuId);
                const container = document.querySelector(containerSelector);
                const otherMenu = document.getElementById(otherMenuId);

                if (!btn || !menu) return;

                btn.addEventListener("click", function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    if(otherMenu) otherMenu.classList.remove("show"); // Tutup menu lain
                    menu.classList.toggle("show");
                });

                if(container) {
                    container.addEventListener("mouseleave", function() {
                        if (window.innerWidth > 768) menu.classList.remove("show");
                    });
                }
            }

            // Init Dropdown Products & Profile
            setupDropdown("productBtn", "productDropdown", ".dropdown-nav", "profileDropdown");
            setupDropdown("profileBtn", "profileDropdown", ".profile-container", "productDropdown");

            // Close all if click outside
            document.addEventListener("click", function() {
                if(document.getElementById("productDropdown")) document.getElementById("productDropdown").classList.remove("show");
                if(document.getElementById("profileDropdown")) document.getElementById("profileDropdown").classList.remove("show");
            });
        });

        // Filter Produk (Search Bar)
        function filterProducts() {
            const keyword = document.getElementById("navbarSearch").value.toLowerCase();
            const products = document.querySelectorAll(".product-card");
            products.forEach(product => {
                const name = product.dataset.name;
                const type = product.dataset.type;
                product.style.display = (name.includes(keyword) || type.includes(keyword)) ? "flex" : "none";
            });
        }

        // Cek Login
        function checkLogin(event) {
            <?php if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login'): ?>
                event.preventDefault();
                document.getElementById('loginModal').style.display = 'flex';
                return false;
            <?php endif; ?>
            return true;
        }
        
        // Wishlist & Badge
        function toggleFavorit(idParfum, element) {
            <?php if(!isset($_SESSION['status'])): ?>
                alert("Silakan login terlebih dahulu!");
                window.location.href = 'login.php';
                return;
            <?php endif; ?>
            fetch('view/admin/query/proses_favorit.php?id=' + idParfum)
                .then(r => r.json())
                .then(d => {
                    if(d.status === 'added') element.classList.add('active');
                    else element.classList.remove('active');
                    updateFavBadge();
                });
        }
        function updateFavBadge() {
            fetch('view/admin/query/get_fav_count.php').then(r => r.text()).then(c => {
                const el = document.getElementById('fav-badge');
                if(el) el.innerText = c;
            });
        }
    </script>
</body>
</html>
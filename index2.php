<?php

// --- TEMPEL KODE INI DI PALING ATAS UNTUK CEK ERROR ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// ------------------------------------------------------

session_start();
// Pastikan path ke Database.php benar sesuai struktur folder Anda
require_once 'Config/Database.php'; 

// Cek status Admin
$isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] == 'admin');

// --- PROSES KERANJANG (Hanya untuk Member) ---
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
    header("Location: index2.php"); 
    exit;
}

// --- AMBIL DATA DARI DATABASE ---
$query = "SELECT * FROM tb_parfum ORDER BY created_at DESC";
$result = mysqli_query($connection, $query);

$all_products = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $all_products[] = [
            'id'    => $row['id_parfum'],
            'name'  => $row['nama_parfum'],
            'type'  => $row['kategori'],
            'gender'=> $row['gender'] ?? '', 
            'volume'=> $row['volume'] ?? '0', // Menambahkan Data Volume (ML)
            'price' => $row['harga_jual'],
            'image' => "assets/img/parfum/" . $row['gambar'], 
            'stok'  => $row['stok']
        ];
    }
}

// --- LOGIKA FILTER (Wanita/Pria/Unisex) ---
// 1. Filter Women's (Termasuk Unisex)
$women_products = array_filter($all_products, function($item) {
    $kategori = strtolower($item['type']);
    $gender   = strtolower($item['gender']); 
    $is_female = (strpos($kategori, 'wanita') !== false || strpos($gender, 'female') !== false || strpos($kategori, 'women') !== false);
    $is_unisex = (strpos($gender, 'unisex') !== false || strpos($kategori, 'unisex') !== false);
    return ($is_female || $is_unisex);
});
$women_products = array_slice($women_products, 0, 10);

// 2. Filter Men's (Termasuk Unisex)
$men_products = array_filter($all_products, function($item) {
    $kategori = strtolower($item['type']);
    $gender   = strtolower($item['gender']); 
    $is_male = (strpos($kategori, 'pria') !== false || strpos($gender, 'male') !== false && strpos($gender, 'female') === false || strpos($kategori, 'men') !== false && strpos($kategori, 'women') === false);
    $is_unisex = (strpos($gender, 'unisex') !== false || strpos($kategori, 'unisex') !== false);
    return ($is_male || $is_unisex);
});
$men_products = array_slice($men_products, 0, 10);

// Hitung total item keranjang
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
    <title>SCENTIS Perfume - When Scent Becomes Identity</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
       /* === RESET & VARIABEL === */
* { margin: 0; padding: 0; box-sizing: border-box; }
:root {
    --footer-color: #141E61;
    --primary-color: #EEEEEE;
    --secondary-color: #050021ff; 
    --accent-color: #f39c12;
    --text-dark: #EEEEEE;
    --text-light: #EEEEEE;
    --bg-light: #050021ff;
    --white: #141E61;
    --card-dark: #141E61; 
}
body { font-family: 'Roboto', sans-serif; line-height: 1.6; color: var(--text-dark); overflow-x: hidden; background: var(--bg-light); }
html { scroll-behavior: smooth; }

/* === HEADER & NAVIGATION (DESKTOP DEFAULT) === */
#header { position: relative; min-height: 100vh; background: none !important; overflow: hidden; }
#navbar { display: flex; justify-content: space-between; align-items: center; padding: 1rem 3% !important; position: fixed; top: 0; left: 0; right: 0; background: transparent; z-index: 1000; transition: all 0.4s ease; }
#navbar.scrolled { background: rgba(20, 30, 97, 0.98); box-shadow: 0 2px 15px rgba(0, 0, 0, 0.3); backdrop-filter: blur(10px); }
.logo-pic { height: 35px; width: auto; transition: transform 0.3s ease; }
#navbar.scrolled .logo-pic { transform: scale(0.9); }

.nav-left { flex: 0 0 auto; }
.nav-right { display: flex; align-items: center; gap: 8px; flex: 1; justify-content: flex-end; }

/* Search Bar */
.navbar-search { position: relative; display: flex; align-items: center; }
.navbar-search input { width: 350px; padding: 0.6rem 3.5rem 0.6rem 1.2rem; border-radius: 999px; border: 1px solid rgba(255, 255, 255, 0.3); background: rgba(255, 255, 255, 0.1); color: white; outline: none; transition: all 0.3s ease; }
.navbar-search input:focus { width: 400px !important; background: rgba(255, 255, 255, 0.2); border-color: #f39c12; }
.navbar-search input::placeholder { color: #999; }
.navbar-search .search-icon { position: absolute; right: 8px; width: 32px; height: 32px; background: #f39c12; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; }
.navbar-search .search-icon .material-icons { font-size: 20px; }

/* Menu & Hamburger */
.hamburger { display: none; flex-direction: column; gap: 6px; background: none; border: none; cursor: pointer; z-index: 10001; padding: 5px; flex-shrink: 0;}
.hamburger span { width: 28px; height: 3px; background: var(--primary-color); border-radius: 4px; transition: all 0.3s ease; }
.hamburger.active span:nth-child(1) { transform: rotate(45deg) translate(8px, 8px); }
.hamburger.active span:nth-child(2) { opacity: 0; }
.hamburger.active span:nth-child(3) { transform: rotate(-45deg) translate(8px, -8px); }

.menu { display: flex; gap: 1.5rem; align-items: center; list-style: none; flex-shrink: 0; }
.menu-items a { text-decoration: none; color: var(--primary-color); font-weight: 500; font-size: 1rem; transition: all 0.3s ease; font-family: 'Poppins', sans-serif; position: relative; padding: 0.5rem 0; }
.menu-items a::after { content: ''; position: absolute; bottom: 0; left: 0; width: 0; height: 2px; background: var(--accent-color); transition: width 0.3s ease; }
.menu-items a:hover::after { width: 100%; }
.menu-items a:hover { color: var(--accent-color); }

/* Icons */
.cart-icon-container { position: relative; cursor: pointer; }
.cart-icon { font-size: 1.5rem; color: var(--primary-color); transition: all 0.3s ease; }
.cart-icon:hover { color: var(--accent-color); transform: scale(1.1); }
.cart-badge { position: absolute; top: -8px; right: -10px; background: var(--accent-color); color: white; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 600; animation: pulse 2s infinite; }

/* --- DROPDOWN DESKTOP (HANYA MUNCUL SAAT DIKLIK/JS) --- */
.profile-container { position: relative; display: inline-block; }
.profile-container::after { content: ""; position: absolute; top: 100%; left: 0; width: 100%; height: 30px; display: block; z-index: 1;}
.profile-pic { width: 45px; height: 45px; border-radius: 50%; border: 3px solid var(--accent-color); cursor: pointer; transition: all 0.3s ease; object-fit: cover; }
.profile-pic:hover { transform: scale(1.1); box-shadow: 0 0 20px rgba(243, 156, 18, 0.5); }

/* Menu Profil Desktop */
.dropdown-menu {
    position: absolute; 
    top: 130%; 
    right: 0; 
    left: auto; 
    background: var(--white);
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
    min-width: 180px;
    display: none;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    z-index: 2000;
    padding: 10px 0;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

/* FIX: Hapus selector :hover di sini agar wajib klik */
.dropdown-menu.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
    display: block !important;
}

/* Segitiga Penunjuk (Hanya Desktop) */
.dropdown-menu::before { content: ""; position: absolute; top: -12px; right: 15px; border-left: 12px solid transparent; border-right: 12px solid transparent; border-bottom: 12px solid var(--white); filter: drop-shadow(0 -2px 2px rgba(0,0,0,0.2)); display: block; z-index: 1001;}

.dropdown-item { display: flex; align-items: center; justify-content: center; padding: 10px 20px; color: #EEE; text-decoration: none; transition: 0.3s; font-size: 0.9rem; }
.dropdown-item:hover { background: rgba(243, 156, 18, 0.2); color: #f39c12; }

/* Dropdown Products Desktop */
.dropdown-nav { position: relative; display: flex; align-items: center; height: 100%; }
.dropdown-nav > a { display: block; }
.dropdown-content { 
    position: absolute; top: 100%; left: 50%; transform: translateX(-50%) translateY(10px); 
    background: var(--white); min-width: 180px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); 
    border-radius: 10px; padding: 10px 0; list-style: none; opacity: 0; visibility: hidden; 
    transition: all 0.3s ease; z-index: 1000; 
}

/* FIX: Hapus selector :hover di sini agar wajib klik */
.dropdown-content.show { 
    opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0); display: block; 
}

.dropdown-content li a { display: block; padding: 10px 20px; color: var(--primary-color); text-align: center; }
.dropdown-content li a:hover { background-color: var(--accent-color); }

.cart-text, .fav-text { display: none !important; }

/* === MOBILE RESPONSIVE (MAX-WIDTH 768PX) === */
@media (max-width: 768px) {
    .hamburger { display: flex; }
    .desktop-profile { display: none !important; }
    
    /* Navbar Search Mobile */
    .navbar-search { display: flex !important; margin-right: 5px; flex: 1; justify-content: flex-end; max-width: 220px; min-width: 0; }
    .navbar-search input { width: 100% !important; max-width: 300px !important; padding: 0.5rem 2rem 0.5rem 1rem; font-size: 0.8rem; transition: none !important; }
    .navbar-search input:focus { width: 100% !important; max-width: 300px !important; }

    /* Menu Mobile Fullscreen */
    .menu { position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100%; height: 100dvh; background: rgba(20, 30, 97, 0.98); backdrop-filter: blur(10px); flex-direction: column; justify-content: flex-start; align-items: center; padding-top: 80px; gap: 0; transform: translateX(100%); transition: transform 0.4s ease; z-index: 10001; overflow-y: auto; padding-bottom: 80px; }
    .menu.active { transform: translateX(0); }
    
    /* Item Menu Mobile */
    .menu-items { width: 100%; text-align: center; border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important; display: flex; flex-direction: column; align-items: center; flex-shrink: 0; }
    .menu-items a { font-size: 1.1rem; display: block; padding: 18px 0; color: #fff; text-transform: uppercase; letter-spacing: 1px; width: 100%; }
    
    /* Dropdown Products Mobile */
    .dropdown-nav { height: auto !important; min-height: auto !important; flex-direction: column; width: 100%; border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important; display: flex !important; }
    .dropdown-content { position: relative !important; width: 100% !important; left: 0 !important; top: 0 !important; transform: none !important; display: none; background: rgba(0, 0, 0, 0.2); box-shadow: none; margin: 0; padding: 0; border: none; }
    .dropdown-content.show { display: block !important; animation: fadeIn 0.3s ease; }
    .dropdown-content li { width: 100%; text-align: center; border-bottom: 1px solid rgba(255, 255, 255, 0.05); display: block;}
    .dropdown-content li a { font-size: 1rem; padding: 15px 0 !important; border-bottom: none !important; }
    
    /* Icon to Text */
    .cart-text, .fav-text { display: inline-block !important; padding: 2px 0; font-size: 1.2rem; color: #fff; margin-left: 10px; font-weight: 500; text-transform: uppercase; }
    .menu-items .material-icons, .menu-items .cart-icon, .menu-items span.material-icons { display: none !important; } 
    .cart-badge { position: relative; top: -2px; margin-left: 10px; display: inline-flex; }
    
    /* === PROFIL MOBILE (FIX UTAMA) === */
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

    /* Dropdown Profile Mobile */
    .dropdown-menu {
        position: relative !important; 
        display: none; 
        top: 0 !important; 
        width: 100% !important; 
        background: rgba(0, 0, 0, 0.2) !important; 
        margin-top: 15px !important; 
        opacity: 1 !important; 
        visibility: visible !important; 
        box-shadow: none !important; 
        border: none !important; 
        transform: none !important;
    }
    .dropdown-menu.show { display: block !important; }
    .dropdown-menu::before { display: none !important; }
    
    .dropdown-item { 
        color: #fff !important; 
        padding: 15px 0 !important; 
        border-bottom: 1px solid rgba(255, 255, 255, 0.05); 
        width: 100%; 
        text-align: center !important;
    }
    
    @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
}

/* === SISA CSS HALAMAN (HERO, ABOUT, DLL) === */
.modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.7); z-index: 9999; justify-content: center; align-items: center; }
.modal.active { display: flex; } 
.modal-content { background: var(--white); padding: 2.5rem; border-radius: 15px; text-align: center; max-width: 400px; animation: slideDown 0.3s ease; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
@keyframes slideDown { from { opacity: 0; transform: translateY(-50px); } to { opacity: 1; transform: translateY(0); } }
.modal-btn { padding: 0.8rem 2rem; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s ease; margin: 0 5px; }
.modal-btn-primary { background: var(--accent-color); color: white; }
.modal-btn-secondary { background: rgba(238, 238, 238, 0.2); color: var(--primary-color); }

/* Hero Section */
#home { position: relative; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 2rem 5%; overflow: hidden; }
.home-video { position: absolute; top: 50%; left: 50%; width: 100%; height: 100%; object-fit: cover; transform: translate(-50%, -50%); z-index: 0; }
.home-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.45); z-index: 1; }
.home-content { position: relative; z-index: 2; text-align: center; color: var(--primary-color); max-width: 800px; }
.home-content h1 { font-size: 3.5rem; font-weight: 700; margin-bottom: 1.5rem; }
.home-content button { background: linear-gradient(135deg, var(--secondary-color), var(--accent-color)); color: var(--primary-color); border: none; padding: 1rem 2.5rem; font-size: 1rem; font-weight: 600; border-radius: 50px; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem; transition: transform 0.3s ease; }

/* Products Styling */
#products { padding: 4rem 5%; background: var(--bg-light); position: relative; overflow: hidden; }
.section-title { font-family: 'Poppins', sans-serif; font-size: 1.8rem; text-align: center; margin: 3rem 0 1.5rem; color: var(--primary-color); letter-spacing: 2px; text-transform: uppercase; font-weight: 700; position: relative; }
.section-title::after { content: ''; display: block; width: 60px; height: 3px; background: var(--accent-color); margin: 10px auto 0; border-radius: 2px; }
.slider-container { position: relative; max-width: 1600px; margin: 0 auto 4rem; padding: 0 40px; }
.products-slider { display: flex; gap: 25px; overflow-x: auto; scroll-behavior: smooth; padding: 20px 5px; scrollbar-width: none; -ms-overflow-style: none; }
.products-slider::-webkit-scrollbar { display: none; }
.slider-btn { position: absolute; top: 50%; transform: translateY(-50%); width: 40px; height: 40px; background: rgba(243, 156, 18, 0.8); color: white; border: none; border-radius: 50%; cursor: pointer; z-index: 10; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.3); transition: all 0.3s ease; opacity: 0; }
.slider-container:hover .slider-btn { opacity: 1; }
.slider-btn:hover { background: var(--accent-color); transform: translateY(-50%) scale(1.1); }
.btn-prev { left: -10px; }
.btn-next { right: -10px; }

.product-card { min-width: 260px; max-width: 260px; flex-shrink: 0; background: var(--white); border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3); transition: transform 0.3s ease; position: relative; padding-bottom: 15px; display: flex; flex-direction: column; }
.product-card:hover { transform: translateY(-10px); z-index: 5; }
.product-img { width: 100%; height: 280px; position: relative; overflow: hidden; border-radius: 15px 15px 0 0; cursor: pointer; }
.product-img img { width: 100%; height: 100%; object-fit: cover; }
.product-info-section { padding: 1rem 1.2rem; cursor: pointer; flex-grow: 1; }
.product-name { font-family: 'Poppins', sans-serif; font-size: 1.1rem; margin: 0 0 0.2rem; color: var(--primary-color); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.product-meta { font-size: 0.85rem; color: var(--text-light); opacity: 0.8; margin-bottom: 0.5rem; text-transform: uppercase; display: flex; justify-content: space-between; align-items: center; }
.product-price { color: var(--accent-color); font-size: 1.2rem; font-weight: 600; margin-bottom: 1rem; }
.admin-stock { color: #e74c3c; font-size: 0.9rem; font-weight: bold; margin-top: 5px; }
.action-buttons { padding: 0 15px 15px; display: flex; gap: 10px; }
.btn-cart, .btn-quick { flex: 1; padding: 0.8rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: 0.3s; display: flex; align-items: center; justify-content: center; gap: 5px; font-size: 0.9rem; text-decoration: none; }
.btn-cart { background: var(--primary-color); color: var(--secondary-color); width: 100%; }
.btn-cart:hover { background: var(--accent-color); color: var(--white); }
.btn-quick { background: transparent; border: 1px solid var(--accent-color); color: var(--accent-color); }
.btn-quick:hover { background: var(--accent-color); color: var(--white); }
.btn-wishlist { position: absolute; top: 15px; right: 15px; z-index: 20; background: rgba(255,255,255,0.2); backdrop-filter: blur(5px); border: none; border-radius: 50%; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: 0.3s; }
.btn-wishlist .material-icons { font-size: 20px; color: white; }
.btn-wishlist.active .material-icons { color: #e74c3c; }
.btn-view-all { display: inline-flex; align-items: center; gap: 10px; padding: 12px 30px; border-radius: 50px; background: linear-gradient(135deg, #1a2a6c, #2d4a9e); color: #fff; text-decoration: none; font-weight: 600; transition: 0.3s; box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
.btn-view-all:hover { transform: translateY(-3px); background: var(--accent-color); color: #000; }

/* About & Contact */
#about { background-color: var(--bg-light); padding: 6rem 5%; text-align: center; }
#about .main-heading { color: #ffffff; margin-bottom: 1.5rem; font-size: 2.8rem; }
#about .main-content { color: #cccccc; max-width: 900px; margin: 0 auto 5rem; line-height: 1.8; font-size: 1.1rem; }
.sub-content { display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 3rem; max-width: 1600px; margin: 0 auto; }
.about-container { background-color: #020205; padding: 4rem 2.5rem; border-radius: 15px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.3); transition: transform 0.3s ease; border: 1px solid rgba(255,255,255,0.05); }
.about-container:hover { transform: translateY(-10px); border-color: var(--accent-color); }
.about-container h2 { color: #ffffff; font-size: 1.4rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 2rem; }
.about-icon { font-size: 4.5rem; color: #ffffff; margin-bottom: 2rem; display: block; }
.about-container .para { color: #aaaaaa; font-size: 1.05rem; line-height: 1.7; margin-bottom: 2.5rem; }
.btn-read-more { background-color: #ffffff; color: #000000; border: none; padding: 14px 0; width: 100%; border-radius: 8px; font-weight: 700; font-size: 1rem; cursor: pointer; transition: 0.3s; text-transform: capitalize; }
.btn-read-more:hover { background-color: var(--accent-color); color: #fff; }

#contact { background-color: var(--bg-light); padding: 6rem 5% 8rem; text-align: center; }
#contact .main-heading { color: #fff; margin-bottom: 1.5rem; font-size: 2.8rem; }
#contact .main-content { color: #ccc; margin-bottom: 4rem; font-size: 1.1rem; }
.contact-container { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 40px; max-width: 1600px; margin: 0 auto; }
.contact-map { height: 100%; min-height: 550px; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.1); }
.contact-map iframe { width: 100%; height: 100%; border: none; }
.contact-content { display: flex; flex-direction: column; gap: 2rem; }
.info-card { background-color: var(--card-dark); padding: 35px; border-radius: 15px; display: flex; align-items: center; gap: 25px; text-align: left; box-shadow: 0 5px 15px rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.1); transition: 0.3s; }
.info-card:hover { transform: translateX(5px); border-color: var(--accent-color); }
.info-icon { width: 60px; height: 60px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.info-icon .material-icons { font-size: 30px; color: var(--accent-color); }
.info-text h3 { color: #fff; font-size: 1.3rem; font-weight: 700; margin-bottom: 8px; }
.info-text p { color: #ccc; font-size: 1.05rem; margin: 0; }
.contact-form-wrapper { background-color: var(--card-dark); padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.1); text-align: left; }
.contact-form-wrapper h2 { color: #fff; font-size: 1.8rem; margin-bottom: 2rem; font-weight: 700; }
.input-box { margin-bottom: 1.5rem; }
.input-box input, .input-box textarea { width: 100%; padding: 15px 20px; background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.2); border-radius: 10px; color: #fff; font-size: 1rem; outline: none; transition: 0.3s; }
.input-box textarea { resize: vertical; min-height: 150px; }
.input-box input:focus, .input-box textarea:focus { border-color: var(--accent-color); background: rgba(0,0,0,0.4); }
.input-box input::placeholder, .input-box textarea::placeholder { color: rgba(255,255,255,0.5); }
.btn-send { width: 100%; padding: 15px; background: linear-gradient(135deg, #f39c12, #e67e22); color: #fff; border: none; border-radius: 10px; font-weight: 700; font-size: 1.1rem; cursor: pointer; transition: 0.3s; margin-top: 10px; }
.btn-send:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(243, 156, 18, 0.4); }

#footer { background: var(--footer-color); padding: 4rem 5%; text-align: center; color: var(--primary-color); }
.social-icons { display: flex; justify-content: center; gap: 2rem; margin-bottom: 1.5rem; }
.footer-icon { width: 35px; filter: brightness(0) invert(1); }
.view-all-container{ text-align: center; }

/* === RESPONSIVE TAMBAHAN (About, Contact, Product) === */
@media (max-width: 900px) {
    .contact-container { grid-template-columns: 1fr !important; gap: 30px; }
    .sub-content { grid-template-columns: 1fr !important; padding: 0 15px; } 
    .contact-map { min-height: 300px; order: 3; }
    .contact-content { order: 1; }
    .contact-form-wrapper { order: 2; padding: 25px; }
}

@media (max-width: 768px) {
    .home-content h1 { font-size: 2.2rem; line-height: 1.2; }
    .home-content h2 { font-size: 1rem; }
    .home-content button { padding: 0.8rem 1.5rem; font-size: 0.9rem; }
    
    .slider-container { padding: 0 10px; margin-bottom: 2rem; }
    .product-card { min-width: 160px; max-width: 160px; }
    .product-img { height: 180px; }
    .product-name { font-size: 0.95rem; }
    .product-meta { font-size: 0.7rem; }
    .product-price { font-size: 1rem; }
    
    .slider-btn { width: 30px; height: 30px; opacity: 1; background: rgba(243, 156, 18, 0.9); }
    .products-slider { gap: 15px; }
    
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
                    <li class="menu-items"><a href="#header">Home</a></li>
                    <li class="menu-items dropdown-nav">
                        <a href="javascript:void(0)" id="productBtn">Products <span class="arrow">▾</span></a>
                        
                        <ul class="dropdown-content" id="productDropdown">
                            <li><a href="products.php?kategori=Wanita">Women's</a></li>
                            <li><a href="products.php?kategori=Pria">Men's</a></li>
                            <li><a href="products.php?kategori=Unisex">Unisex</a></li>
                        </ul>
                    </li>
                    <li class="menu-items"><a href="#about">About</a></li>
                    <li class="menu-items"><a href="#contact">Contact</a></li>
                    
                    <?php if(isset($_SESSION['status']) && $_SESSION['status'] == 'login'): ?>
                        <li class="menu-items">
                            <a href="cart.php" class="cart-icon-container">
                                <span class="cart-icon">🛒</span>
                                <span class="cart-text">Cart</span>
                                <?php if($cart_count > 0): ?><span class="cart-badge"><?= $cart_count ?></span><?php endif; ?>
                            </a>
                        </li>

                        <li class="menu-items">
                            <a href="favorit.php" class="cart-icon-container" id="fav-container">
                                <span class="material-icons">favorite</span>
                                <span class="fav-text">Favourite</span>
                                <?php if($fav_count > 0): ?><span class="cart-badge" id="fav-badge"><?= $fav_count ?></span><?php endif; ?>
                            </a>
                        </li>
                        <li class="menu-items profile-container">
                            <img class="profile-pic" id="profileBtn"src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['username']); ?>&background=f39c12&color=fff">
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

        <main id="home">
            <video class="home-video" autoplay muted loop playsinline>
                <source src="video/parfum.mp4" type="video/mp4">
            </video>
            <div class="home-overlay"></div>
            <div class="home-content">
                <h2>TEMUKAN AROMA DIRIMU</h2>
                <h1>ENJOY <b>50% OFF</b><br>ON SELECTED FRAGRANCES</h1>
                <p>SCENTIS – When Scent Becomes Identity</p>
                <button onclick="document.getElementById('products').scrollIntoView()">
                    View All Product <img src="images/right-arrow.png" alt="" style="width:20px; filter:invert(1);">
                </button>
            </div>
        </main>
    </header>

    <article id="products">
        
        <h2 class="section-title">WOMEN'S OFFERS</h2>
        <div class="slider-container">
            <button class="slider-btn btn-prev" onclick="scrollSlider('sliderWomen', -1)">
                <span class="material-icons">chevron_left</span>
            </button>
            <div class="products-slider" id="sliderWomen">
                <?php if (empty($women_products)): ?>
                    <p style="text-align:center; width:100%; color:#fff;">Belum ada produk wanita.</p>
                <?php else: ?>
                    <?php foreach ($women_products as $product): ?>
                        <div class="product-card" data-name="<?php echo strtolower($product['name']); ?>" data-type="<?php echo strtolower($product['type']); ?>">
                            
                            <?php if (!$isAdmin): ?>
                                <button class="btn-wishlist" onclick="toggleFavorit(<?= $product['id']; ?>, this); event.stopPropagation();">
                                    <span class="material-icons">favorite</span>
                                </button>
                            <?php endif; ?>

                            <div class="product-img" onclick="window.location.href='detail_produk.php?id=<?php echo $product['id']; ?>'">
                                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" onerror="this.src='images/default-perfume.jpg'">
                                <?php if (isset($product['stok']) && $product['stok'] <= 0): ?>
                                    <span style="position:absolute; top:10px; left:10px; background:gray; color:white; padding:4px 8px; border-radius:5px; font-size:0.7rem; font-weight:bold;">❌ Habis</span>
                                <?php endif; ?>
                            </div>

                            <div class="product-info-section" onclick="window.location.href='detail_produk.php?id=<?php echo $product['id']; ?>'">
                                <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <div class="product-meta">
                                    <span><?php echo htmlspecialchars($product['type']); ?></span>
                                    <span><?php echo htmlspecialchars($product['volume']); ?> ML</span>
                                </div>
                                <h4 class="product-price">IDR <?php echo number_format($product['price'], 0, ',', '.'); ?></h4>
                                
                                <?php if ($isAdmin): ?>
                                    <p class="admin-stock">Stok Tersedia: <?php echo $product['stok']; ?></p>
                                <?php endif; ?>
                            </div>

                            <div class="action-buttons">
                                <?php if (!$isAdmin): ?>
                                    <form method="POST" action="" onsubmit="return checkLogin(event)" style="flex:1;">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
                                        <input type="hidden" name="product_type" value="<?php echo htmlspecialchars($product['type']); ?>">
                                        <input type="hidden" name="product_price" value="<?php echo $product['price']; ?>">
                                        <input type="hidden" name="product_image" value="<?php echo $product['image']; ?>">
                                        <input type="hidden" name="add_to_cart" value="1">
                                        <button type="submit" class="btn-cart" <?php echo ($product['stok'] <= 0) ? 'disabled' : ''; ?>>
                                            <span class="material-icons" style="font-size:16px;">shopping_cart</span>
                                            <?php echo ($product['stok'] <= 0) ? 'HABIS' : 'Cart'; ?>
                                        </button>
                                    </form>
                                    <a href="detail_produk.php?id=<?php echo $product['id']; ?>" class="btn-quick">
                                        <span class="material-icons" style="font-size:16px;">visibility</span> Detail
                                    </a>
                                <?php else: ?>
                                    <a href="detail_produk.php?id=<?php echo $product['id']; ?>" class="btn-quick" style="width:100%;">
                                        <span class="material-icons" style="font-size:16px;">visibility</span> Lihat Detail Produk
                                    </a>
                                <?php endif; ?>
                            </div>

                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <button class="slider-btn btn-next" onclick="scrollSlider('sliderWomen', 1)">
                <span class="material-icons">chevron_right</span>
            </button>
        </div>

        <h2 class="section-title">MEN'S OFFERS</h2>
        <div class="slider-container">
            <button class="slider-btn btn-prev" onclick="scrollSlider('sliderMen', -1)">
                <span class="material-icons">chevron_left</span>
            </button>
            <div class="products-slider" id="sliderMen">
                <?php if (empty($men_products)): ?>
                    <p style="text-align:center; width:100%; color:#fff;">Belum ada produk pria.</p>
                <?php else: ?>
                    <?php foreach ($men_products as $product): ?>
                        <div class="product-card" data-name="<?php echo strtolower($product['name']); ?>" data-type="<?php echo strtolower($product['type']); ?>">
                            
                            <?php if (!$isAdmin): ?>
                                <button class="btn-wishlist" onclick="toggleFavorit(<?= $product['id']; ?>, this); event.stopPropagation();">
                                    <span class="material-icons">favorite</span>
                                </button>
                            <?php endif; ?>

                            <div class="product-img" onclick="window.location.href='detail_produk.php?id=<?php echo $product['id']; ?>'">
                                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" onerror="this.src='images/default-perfume.jpg'">
                                <?php if (isset($product['stok']) && $product['stok'] <= 0): ?>
                                    <span style="position:absolute; top:10px; left:10px; background:gray; color:white; padding:4px 8px; border-radius:5px; font-size:0.7rem; font-weight:bold;">❌ Habis</span>
                                <?php endif; ?>
                            </div>

                            <div class="product-info-section" onclick="window.location.href='detail_produk.php?id=<?php echo $product['id']; ?>'">
                                <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <div class="product-meta">
                                    <span><?php echo htmlspecialchars($product['type']); ?></span>
                                    <span><?php echo htmlspecialchars($product['volume']); ?> ML</span>
                                </div>
                                <h4 class="product-price">IDR <?php echo number_format($product['price'], 0, ',', '.'); ?></h4>

                                <?php if ($isAdmin): ?>
                                    <p class="admin-stock">Stok Tersedia: <?php echo $product['stok']; ?></p>
                                <?php endif; ?>
                            </div>

                            <div class="action-buttons">
                                <?php if (!$isAdmin): ?>
                                    <form method="POST" action="" onsubmit="return checkLogin(event)" style="flex:1;">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
                                        <input type="hidden" name="product_type" value="<?php echo htmlspecialchars($product['type']); ?>">
                                        <input type="hidden" name="product_price" value="<?php echo $product['price']; ?>">
                                        <input type="hidden" name="product_image" value="<?php echo $product['image']; ?>">
                                        <input type="hidden" name="add_to_cart" value="1">
                                        <button type="submit" class="btn-cart" <?php echo ($product['stok'] <= 0) ? 'disabled' : ''; ?>>
                                            <span class="material-icons" style="font-size:16px;">shopping_cart</span>
                                            <?php echo ($product['stok'] <= 0) ? 'HABIS' : 'Cart'; ?>
                                        </button>
                                    </form>
                                    <a href="detail_produk.php?id=<?php echo $product['id']; ?>" class="btn-quick">
                                        <span class="material-icons" style="font-size:16px;">visibility</span> Detail
                                    </a>
                                <?php else: ?>
                                    <a href="detail_produk.php?id=<?php echo $product['id']; ?>" class="btn-quick" style="width:100%;">
                                        <span class="material-icons" style="font-size:16px;">visibility</span> Lihat Detail Produk
                                    </a>
                                <?php endif; ?>
                            </div>

                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <button class="slider-btn btn-next" onclick="scrollSlider('sliderMen', 1)">
                <span class="material-icons">chevron_right</span>
            </button>
        </div>

        <div class="view-all-container">
            <a href="products.php" class="btn-view-all">Lihat Semua Koleksi ➜</a>
        </div>
    </article>

    <section id="about">
        <h1 class="main-heading">About Us</h1>
        <p class="main-content">
            SCENTIS lahir dari keyakinan bahwa setiap individu memiliki aroma khas yang merepresentasikan kepribadiannya.
        </p>
        
        <div class="sub-content">
            <div class="about-container">
                <h2>FILOSOFI KAMI</h2>
                <span class="material-icons about-icon">graphic_eq</span>
                <p class="para">Setiap aroma memiliki makna. SCENTIS percaya bahwa parfum bukan sekadar wangi, tapi cara mengekspresikan jati diri.</p>
                <button class="btn-read-more">Read more</button>
            </div>
            
            <div class="about-container">
                <h2>KUALITAS PREMIUM</h2>
                <span class="material-icons about-icon">dashboard</span>
                <p class="para">Kami menggunakan bahan pilihan dari seluruh dunia dan meraciknya dengan teliti agar tahan lama, lembut, dan berkelas.</p>
                <button class="btn-read-more">Read more</button>
            </div>
            
            <div class="about-container">
                <h2>IDENTITAS AROMA</h2>
                <span class="material-icons about-icon">hub</span>
                <p class="para">Setiap botol SCENTIS diciptakan untuk membangkitkan kenangan. Aroma bukan sekadar wewangian – tapi identitasmu.</p>
                <button class="btn-read-more">Read more</button>
            </div>
        </div>
    </section>

    <section id="contact">
        <h1 class="main-heading">Contact Us</h1>
        <p class="main-content">Hubungi kami untuk informasi lebih lanjut tentang produk SCENTIS</p>

        <div class="contact-container">
            <div class="contact-map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.666427009756!2d106.82496411476882!3d-6.17511029552917!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5d2db8c5617%3A0x4e446b7ac891d84f!2sJakarta!5e0!3m2!1sen!2sid!4v1629899000000!5m2!1sen!2sid" allowfullscreen="" loading="lazy"></iframe>
            </div>

            <div class="contact-content">
                <div class="info-card">
                    <div class="info-icon"><span class="material-icons">home</span></div>
                    <div class="info-text">
                        <h3>Address</h3>
                        <p>74700 Jl. H. Jayun, Arif, Cilincing</p>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-icon"><span class="material-icons">phone</span></div>
                    <div class="info-text">
                        <h3>Phone</h3>
                        <p>+62 821-2442-4211</p>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-icon"><span class="material-icons">email</span></div>
                    <div class="info-text">
                        <h3>Email</h3>
                        <p>reja_arip@gmail.com</p>
                    </div>
                </div>
            </div>

            <div class="contact-form-wrapper">
                <form action="send_email.php" method="POST">
                    <h2>Send Message</h2>
                    <div class="input-box">
                        <input type="text" placeholder="Full Name" required>
                    </div>
                    <div class="input-box">
                        <input type="email" placeholder="Email" required>
                    </div>
                    <div class="input-box">
                        <textarea placeholder="Type your Message..." required></textarea>
                    </div>
                    <button type="submit" class="btn-send">Send</button>
                </form>
            </div>
        </div>
    </section>

    <footer id="footer">
        <div class="social-icons">
            <img class="footer-icon" src="images/instagram-icon.png">
            <img class="footer-icon" src="images/whatsapp.png">
        </div>
        <p>© 2025 SCENTIS - All Rights Reserved</p>
    </footer>

    <div class="modal" id="loginModal">
        <div class="modal-content">
            <h2>Login Diperlukan</h2>
            <p>Anda harus login terlebih dahulu untuk menambahkan produk ke keranjang.</p>
            <div class="modal-buttons">
                <button class="modal-btn modal-btn-primary" onclick="window.location.href='login.php'">Login Sekarang</button>
                <button class="modal-btn modal-btn-secondary" onclick="closeModal()">Batal</button>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });

        document.addEventListener("DOMContentLoaded", () => {
            const hamburger = document.getElementById("hamburger");
            const menu = document.getElementById("menu");
            if(hamburger && menu) {
                hamburger.addEventListener("click", () => {
                    hamburger.classList.toggle("active");
                    menu.classList.toggle("active");
                });
            }
        });

        function checkLogin(event) {
            <?php if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login'): ?>
                event.preventDefault();
                document.getElementById('loginModal').style.display = 'flex';
                return false;
            <?php endif; ?>
            return true;
        }
        function closeModal() { document.getElementById('loginModal').style.display='none'; }
        window.onclick = function(e) { if(e.target == document.getElementById('loginModal')) closeModal(); }

        document.addEventListener("DOMContentLoaded", function() {
    
        // =========================================
        // 1. LOGIKA DROPDOWN PRODUCTS (Klik Buka, Mouse Pergi Tutup)
        // =========================================
        const productBtn = document.getElementById("productBtn");
        const productDropdown = document.getElementById("productDropdown");
        const productLi = document.querySelector(".dropdown-nav");

        if (productBtn && productDropdown && productLi) {
            // Klik untuk toggle (buka/tutup)
            productBtn.addEventListener("click", function(e) {
                e.preventDefault(); e.stopPropagation();
                productDropdown.classList.toggle("show");
                productLi.classList.toggle("active");
                
                // Tutup profile jika sedang terbuka agar tidak tumpang tindih
                if(document.getElementById("profileDropdown")) {
                    document.getElementById("profileDropdown").classList.remove("show");
                }
            });

            // Mouse pergi untuk tutup otomatis
            productLi.addEventListener("mouseleave", function() {
                productDropdown.classList.remove("show");
                productLi.classList.remove("active");
            });
        }

        // =========================================
        // 2. LOGIKA DROPDOWN PROFILE (Klik Buka, Mouse Pergi Tutup)
        // =========================================
        const profileBtn = document.getElementById("profileBtn");
        const profileDropdown = document.getElementById("profileDropdown");
        const profileContainer = document.querySelector(".profile-container");

        if (profileBtn && profileDropdown && profileContainer) {
            // Klik foto profil untuk buka menu
            profileBtn.addEventListener("click", function(e) {
                e.preventDefault(); e.stopPropagation();
                profileDropdown.classList.toggle("show");

                // Tutup menu products jika sedang terbuka
                if(productDropdown) {
                    productDropdown.classList.remove("show");
                    if(productLi) productLi.classList.remove("active");
                }
            });

            // Mouse pergi dari area profil untuk tutup otomatis
            profileContainer.addEventListener("mouseleave", function() {
                profileDropdown.classList.remove("show");
            });
        }

        // =========================================
        // 3. KLIK DI LUAR (Safety Net)
        // =========================================
        document.addEventListener("click", function(e) {
            // Tutup Products jika klik di luar
            if (productDropdown && productDropdown.classList.contains("show")) {
                if (!productLi.contains(e.target)) {
                    productDropdown.classList.remove("show");
                    productLi.classList.remove("active");
                }
            }
            // Tutup Profile jika klik di luar
            if (profileDropdown && profileDropdown.classList.contains("show")) {
                if (!profileContainer.contains(e.target)) {
                    profileDropdown.classList.remove("show");
                }
            }
        });

    });

        // === FUNGSI SLIDER DUAL ===
        function scrollSlider(sliderId, direction) {
            const slider = document.getElementById(sliderId);
            const scrollAmount = 300; 
            if(direction === 1) {
                slider.scrollLeft += scrollAmount;
            } else {
                slider.scrollLeft -= scrollAmount;
            }
        }

        function filterProducts() {
            const keyword = document.getElementById("navbarSearch").value.toLowerCase();
            const products = document.querySelectorAll(".product-card");
            products.forEach(product => {
                const name = product.dataset.name;
                const type = product.dataset.type;
                product.style.display = (name.includes(keyword) || type.includes(keyword)) ? "flex" : "none";
            });
        }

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
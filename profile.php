<?php
session_start();
require_once 'Config/Database.php';

// Proteksi Halaman
if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login') {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$role = $_SESSION['role'];

// Ambil Data User
$query_user = mysqli_query($connection, "SELECT * FROM tb_user WHERE id_user = '$id_user'");
$user = mysqli_fetch_assoc($query_user);
$jk = $user['jk'] ?? ''; 

// Inisialisasi variabel default
$total_order = 0; $total_wishlist = 0; $total_voucher = 0;
$pending_orders = 0; $total_products = 0; $total_users = 0;

if ($role == 'member') {
    $q_order = mysqli_query($connection, "SELECT COUNT(*) as total FROM tb_transaksi WHERE id_user = '$id_user'");
    $total_order = mysqli_fetch_assoc($q_order)['total'] ?? 0;
    
    $q_wishlist = mysqli_query($connection, "SELECT COUNT(*) as total FROM tb_favorit WHERE id_user = '$id_user'");
    $total_wishlist = mysqli_fetch_assoc($q_wishlist)['total'] ?? 0;
    
    $total_voucher = 2; 
} else {
    $q_pending = mysqli_query($connection, "SELECT COUNT(*) as total FROM tb_transaksi WHERE status_order IN ('Menunggu Pembayaran', 'Dikemas')");
    $pending_orders = mysqli_fetch_assoc($q_pending)['total'] ?? 0;
    
    $q_prod = mysqli_query($connection, "SELECT COUNT(*) as total FROM tb_parfum");
    $total_products = mysqli_fetch_assoc($q_prod)['total'] ?? 0;
    
    $q_users = mysqli_query($connection, "SELECT COUNT(*) as total FROM tb_user WHERE role = 'member'");
    $total_users = mysqli_fetch_assoc($q_users)['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Scentis - <?= htmlspecialchars($user['username']); ?></title>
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
            padding: 0; 
        }
        
        .container { 
            max-width: 1200px; 
            margin: 40px auto; 
            padding: 0 20px; 
        }
        
        .profile-header { 
            background: var(--card); 
            padding: 40px; 
            border-radius: 20px; 
            display: flex; 
            align-items: center; 
            gap: 30px; 
            margin-bottom: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .profile-header img { 
            width: 120px; 
            height: 120px; 
            border-radius: 50%; 
            border: 4px solid var(--accent); 
            object-fit: cover; 
            flex-shrink: 0;
        }
        
        .profile-info h1 {
            margin: 0;
            font-size: 2rem;
        }
        
        .profile-info p {
            opacity: 0.6;
            margin-top: 5px;
        }
        
        .stats-grid { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            gap: 20px; 
            margin-bottom: 30px; 
        }
        
        .stat-card { 
            background: var(--card); 
            padding: 30px; 
            border-radius: 20px; 
            text-align: center; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.2); 
            transition: 0.3s; 
        }
        
        .stat-card:hover { 
            transform: translateY(-5px); 
        }
        
        .stat-card .material-icons {
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .stat-card h3 { 
            margin: 5px 0; 
            font-size: 1.8rem; 
            font-weight: 700; 
        }
        
        .stat-card p { 
            margin: 0; 
            font-size: 0.85rem; 
            opacity: 0.7; 
        }
        
        .content-grid { 
            display: grid; 
            grid-template-columns: 320px 1fr; 
            gap: 30px; 
            align-items: start; 
        }
        
        .sidebar-card { 
            background: var(--card); 
            border-radius: 20px; 
            padding: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .nav-link { 
            width: 100%; 
            background: none; 
            border: none; 
            color: var(--text); 
            padding: 15px; 
            text-align: left; 
            display: flex; 
            align-items: center; 
            gap: 15px; 
            cursor: pointer; 
            border-radius: 12px; 
            transition: 0.3s; 
            margin-bottom: 5px;
            font-size: 0.95rem;
        }
        
        .nav-link:hover { 
            background: rgba(255,255,255,0.05); 
        }
        
        .nav-link.active { 
            background: var(--accent); 
            color: var(--bg); 
            font-weight: 700; 
        }
        
        .nav-footer { 
            display: grid; 
            grid-template-columns: 1fr 1fr; 
            gap: 10px; 
            margin-top: 15px; 
            border-top: 1px solid rgba(255,255,255,0.1); 
            padding-top: 15px; 
        }
        
        .btn-side { 
            padding: 12px; 
            border-radius: 10px; 
            text-decoration: none; 
            font-size: 0.85rem; 
            font-weight: 600; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            gap: 5px;
            transition: 0.3s;
        }
        
        .btn-side:hover {
            transform: translateY(-2px);
        }
        
        .btn-home { 
            background: #2d4a9e; 
            color: white; 
        }
        
        .btn-logout { 
            background: #e74c3c; 
            color: white; 
        }
        
        .main-card { 
            background: var(--card); 
            border-radius: 20px; 
            min-height: 550px; 
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .tab-content { 
            display: none; 
            padding: 40px; 
            animation: fadeIn 0.4s ease; 
        }
        
        .tab-content.active { 
            display: block; 
        }
        
        .tab-content h2 {
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 1.5rem;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            opacity: 0.7;
            font-size: 0.9rem;
        }
        
        .form-control { 
            width: 100%; 
            padding: 12px; 
            border-radius: 8px; 
            border: 1px solid rgba(255,255,255,0.1); 
            background: rgba(0,0,0,0.3); 
            color: white; 
            box-sizing: border-box; 
            margin-bottom: 20px;
            font-family: inherit;
            font-size: 0.95rem;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--accent);
        }
        
        .radio-group {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .radio-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }
        
        .btn-save { 
            background: var(--accent); 
            color: var(--bg); 
            border: none; 
            padding: 12px 25px; 
            border-radius: 8px; 
            font-weight: 700; 
            cursor: pointer;
            transition: 0.3s;
            font-size: 0.95rem;
        }
        
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(243, 156, 18, 0.3);
        }
        
        .order-nav { 
            display: flex; 
            background: rgba(0,0,0,0.2); 
            margin: -40px -40px 30px -40px; 
            border-bottom: 1px solid rgba(255,255,255,0.1); 
            overflow-x: auto; 
        }
        
        .order-filter { 
            flex: 1; 
            padding: 20px 10px; 
            border: none; 
            background: none; 
            color: var(--text); 
            cursor: pointer; 
            font-size: 0.75rem; 
            border-bottom: 3px solid transparent; 
            transition: 0.3s; 
            white-space: nowrap;
            min-width: 100px;
        }
        
        .order-filter.active { 
            border-bottom-color: var(--accent); 
            color: var(--accent); 
            font-weight: 600; 
        }
        
        @keyframes fadeIn { 
            from { opacity: 0; transform: translateY(10px); } 
            to { opacity: 1; transform: translateY(0); } 
        }
        
        /* ========== RESPONSIVE DESIGN ========== */
        
        /* Tablet (max-width: 1024px) */
        @media (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 280px 1fr;
                gap: 20px;
            }
            
            .sidebar-card {
                padding: 15px;
            }
            
            .nav-link {
                padding: 12px;
                font-size: 0.9rem;
                gap: 12px;
            }
        }
        
        /* Tablet Portrait (max-width: 768px) */
        @media (max-width: 768px) {
            .container {
                margin: 20px auto;
                padding: 0 15px;
            }
            
            .profile-header {
                padding: 30px 20px;
                gap: 20px;
                margin-bottom: 20px;
            }
            
            .profile-header img {
                width: 90px;
                height: 90px;
                border: 3px solid var(--accent);
            }
            
            .profile-info h1 {
                font-size: 1.5rem;
            }
            
            .profile-info p {
                font-size: 0.85rem;
            }
            
            .stats-grid {
                gap: 15px;
                margin-bottom: 20px;
            }
            
            .stat-card {
                padding: 20px 15px;
            }
            
            .stat-card .material-icons {
                font-size: 28px;
                margin-bottom: 8px;
            }
            
            .stat-card h3 {
                font-size: 1.5rem;
            }
            
            .stat-card p {
                font-size: 0.8rem;
            }
            
            .content-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .sidebar-card {
                padding: 15px;
            }
            
            .nav-footer {
                grid-template-columns: 1fr 1fr;
            }
            
            .tab-content {
                padding: 30px 20px;
            }
            
            .order-nav {
                margin: -30px -20px 20px -20px;
            }
            
            .order-filter {
                padding: 15px 10px;
                font-size: 0.7rem;
                min-width: 90px;
            }
        }
        
        /* Mobile (max-width: 640px) */
        @media (max-width: 640px) {
            .container {
                padding: 0 10px;
            }
            
            .profile-header {
                flex-direction: column;
                text-align: center;
                padding: 25px 15px;
            }
            
            .profile-header img {
                width: 80px;
                height: 80px;
            }
            
            .profile-info h1 {
                font-size: 1.3rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            
            .stat-card {
                padding: 20px;
                display: flex;
                align-items: center;
                text-align: left;
                gap: 20px;
            }
            
            .stat-card .material-icons {
                font-size: 32px;
                margin-bottom: 0;
            }
            
            .stat-card-content {
                flex: 1;
            }
            
            .nav-link {
                padding: 12px 10px;
                font-size: 0.9rem;
                gap: 10px;
            }
            
            .nav-link .material-icons {
                font-size: 20px;
            }
            
            .tab-content {
                padding: 25px 15px;
            }
            
            .tab-content h2 {
                font-size: 1.3rem;
                margin-bottom: 20px;
            }
            
            .form-control {
                padding: 10px;
                font-size: 0.9rem;
            }
            
            .radio-group {
                flex-direction: column;
                gap: 12px;
            }
            
            .btn-save {
                width: 100%;
                padding: 14px;
            }
            
            .order-nav {
                margin: -25px -15px 15px -15px;
            }
            
            .order-filter {
                padding: 12px 8px;
                font-size: 0.65rem;
                min-width: 80px;
            }
        }
        
        /* Small Mobile (max-width: 480px) */
        @media (max-width: 480px) {
            .profile-header img {
                width: 70px;
                height: 70px;
            }
            
            .profile-info h1 {
                font-size: 1.2rem;
            }
            
            .profile-info p {
                font-size: 0.8rem;
            }
            
            .stat-card {
                padding: 15px;
                gap: 15px;
            }
            
            .stat-card .material-icons {
                font-size: 28px;
            }
            
            .stat-card h3 {
                font-size: 1.3rem;
            }
            
            .nav-link {
                padding: 10px;
                font-size: 0.85rem;
            }
            
            .btn-side {
                padding: 10px;
                font-size: 0.8rem;
                gap: 4px;
            }
            
            .btn-side .material-icons {
                font-size: 16px !important;
            }
            
            .tab-content {
                padding: 20px 12px;
            }
            
            .tab-content h2 {
                font-size: 1.2rem;
            }
            
            .form-label {
                font-size: 0.85rem;
            }
            
            .form-control {
                padding: 8px;
                font-size: 0.85rem;
            }
        }
        
        /* Extra Small Mobile (max-width: 360px) */
        @media (max-width: 360px) {
            .profile-header {
                padding: 20px 12px;
            }
            
            .profile-header img {
                width: 65px;
                height: 65px;
            }
            
            .profile-info h1 {
                font-size: 1.1rem;
            }
            
            .stat-card {
                padding: 12px;
            }
            
            .stat-card .material-icons {
                font-size: 24px;
            }
            
            .stat-card h3 {
                font-size: 1.2rem;
            }
            
            .stat-card p {
                font-size: 0.75rem;
            }
            
            .nav-link {
                padding: 8px;
                font-size: 0.8rem;
                gap: 8px;
            }
            
            .nav-link .material-icons {
                font-size: 18px;
            }
            
            .order-filter {
                font-size: 0.6rem;
                min-width: 70px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="profile-header">
        <?php $foto = !empty($user['gambar']) ? "assets/img/profile/".$user['gambar'] : "https://ui-avatars.com/api/?name=".urlencode($user['username'])."&background=f39c12&color=fff"; ?>
        <img src="<?= $foto ?>" alt="Profile">
        <div class="profile-info">
            <h1><?= htmlspecialchars($user['username']); ?></h1>
            <p><?= strtoupper($role) ?> SCENTIS</p>
        </div>
    </div>

    <div class="stats-grid">
        <?php if($role == 'member'): ?>
            <div class="stat-card">
                <span class="material-icons" style="color:var(--accent);">shopping_bag</span>
                <div class="stat-card-content">
                    <h3><?= $total_order ?></h3>
                    <p>Total Order</p>
                </div>
            </div>
            <div class="stat-card">
                <span class="material-icons" style="color:#ff4757;">favorite</span>
                <div class="stat-card-content">
                    <h3><?= $total_wishlist ?></h3>
                    <p>Wishlist</p>
                </div>
            </div>
            <div class="stat-card">
                <span class="material-icons" style="color:#2ecc71;">confirmation_number</span>
                <div class="stat-card-content">
                    <h3><?= $total_voucher ?></h3>
                    <p>Voucher</p>
                </div>
            </div>
        <?php else: ?>
            <div class="stat-card">
                <span class="material-icons" style="color:#3498db;">notifications_active</span>
                <div class="stat-card-content">
                    <h3><?= $pending_orders ?></h3>
                    <p>Pesanan Baru</p>
                </div>
            </div>
            <div class="stat-card">
                <span class="material-icons" style="color:#9b59b6;">inventory_2</span>
                <div class="stat-card-content">
                    <h3><?= $total_products ?></h3>
                    <p>Total Produk</p>
                </div>
            </div>
            <div class="stat-card">
                <span class="material-icons" style="color:#e67e22;">group</span>
                <div class="stat-card-content">
                    <h3><?= $total_users ?></h3>
                    <p>Member</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="content-grid">
        <div class="sidebar-card">
            <nav>
                <button class="nav-link active" onclick="openTab(event, 'akun')">
                    <span class="material-icons">person</span> Akun Saya
                </button>
                <?php if($role == 'member'): ?>
                    <button class="nav-link" onclick="openTab(event, 'pesanan')">
                        <span class="material-icons">shopping_bag</span> Pesanan Saya
                    </button>
                <?php else: ?>
                    <button class="nav-link" onclick="openTab(event, 'toko')">
                        <span class="material-icons">store</span> Ringkasan Toko
                    </button>
                <?php endif; ?>
                <button class="nav-link" onclick="openTab(event, 'keamanan')">
                    <span class="material-icons">security</span> Keamanan
                </button>

                <div class="nav-footer">
                    <?php if($role == 'admin'): ?>
                        <a href="view/admin/index.php" class="btn-side btn-home" style="background: #27ae60;">
                            <span class="material-icons" style="font-size:18px">dashboard</span> Panel
                        </a>
                    <?php else: ?>
                        <a href="index2.php" class="btn-side btn-home">
                            <span class="material-icons" style="font-size:18px">home</span> Beranda
                        </a>
                    <?php endif; ?>
                    
                    <a href="view/logout.php" class="btn-side btn-logout" onclick="return confirm('Keluar?')">
                        <span class="material-icons" style="font-size:18px">logout</span> Logout
                    </a>
                </div>
            </nav>
        </div>

        <div class="main-card">
            <div id="akun" class="tab-content active">
                <h2>Informasi Profil</h2>
                <form action="update_profile.php" method="POST">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= $user['email'] ?>" required>
                    
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="no_telp" class="form-control" value="<?= $user['no_telp'] ?? '' ?>">
                    
                    <label class="form-label">Jenis Kelamin</label>
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="jk" value="L" <?= ($jk=='L')?'checked':'' ?>> 
                            Laki-laki
                        </label>
                        <label>
                            <input type="radio" name="jk" value="P" <?= ($jk=='P')?'checked':'' ?>> 
                            Perempuan
                        </label>
                    </div>
                    
                    <?php if($role == 'member'): ?>
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="4"><?= $user['alamat'] ?></textarea>
                    <?php endif; ?>
                    
                    <button type="submit" class="btn-save">Simpan Perubahan</button>
                </form>
            </div>

            <?php if($role == 'member'): ?>
                <div id="pesanan" class="tab-content">
                    <div class="order-nav">
                        <button class="order-filter active" onclick="filterOrder(this, 'Semua')">Semua</button>
                        <button class="order-filter" onclick="filterOrder(this, 'Menunggu Pembayaran')">Belum Bayar</button>
                        <button class="order-filter" onclick="filterOrder(this, 'Dikemas')">Dikemas</button>
                        <button class="order-filter" onclick="filterOrder(this, 'Dikirim')">Dikirim</button>
                        <button class="order-filter" onclick="filterOrder(this, 'Selesai')">Selesai</button>
                        <button class="order-filter" onclick="filterOrder(this, 'Dibatalkan')">Dibatalkan</button>
                    </div>
                    <div id="order-display-area"></div>
                </div>
            <?php else: ?>
                <div id="toko" class="tab-content">
                    <div style="text-align:center; padding:50px 0;">
                        <h2>Halo, Admin!</h2>
                        <a href="view/admin/index.php" class="btn-save" style="text-decoration:none; display:inline-block; margin-top: 20px;">BUKA PANEL ADMIN</a>
                    </div>
                </div>
            <?php endif; ?>

            <div id="keamanan" class="tab-content">
                <h2>Keamanan Akun</h2>
                <form action="update_password.php" method="POST">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control" required>
                    <button type="submit" class="btn-save" style="background:none; border:2px solid var(--accent); color:var(--accent);">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function openTab(evt, tabName) {
    var i, tabcontent, navlinks;
    tabcontent = document.getElementsByClassName("tab-content");
    for (i = 0; i < tabcontent.length; i++) tabcontent[i].style.display = "none";
    navlinks = document.getElementsByClassName("nav-link");
    for (i = 0; i < navlinks.length; i++) navlinks[i].classList.remove("active");
    document.getElementById(tabName).style.display = "block";
    evt.currentTarget.classList.add("active");
    if(tabName === 'pesanan') {
        let btnDefault = document.querySelector('.order-filter.active') || document.querySelector('.order-filter');
        filterOrder(btnDefault, 'Semua');
    }
}

function filterOrder(btn, status) {
    if(!btn) return;
    var filters = document.getElementsByClassName("order-filter");
    for (var i = 0; i < filters.length; i++) filters[i].classList.remove("active");
    btn.classList.add("active");

    const area = document.getElementById('order-display-area');
    if(area) {
        area.innerHTML = '<p style="text-align:center; opacity:0.5; margin-top:50px;">Sedang memuat data...</p>';
        fetch('get_orders.php?status=' + encodeURIComponent(status))
            .then(response => response.text())
            .then(data => { area.innerHTML = data; });
    }
}
</script>
</body>
</html>
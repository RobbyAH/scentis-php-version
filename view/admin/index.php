<?php
session_start();
include '../../Config/Database.php';

// 1. Cek Login Admin
if (!isset($_SESSION['status']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../login.php");
    exit;
}

// 2. AMBIL DATA ADMIN YANG SEDANG LOGIN
$id_admin_login = $_SESSION['id_user'];
$q_admin_login = mysqli_query($connection, "SELECT * FROM tb_user WHERE id_user = '$id_admin_login'");
$d_admin_login = mysqli_fetch_assoc($q_admin_login);
$nama_admin_asli = $d_admin_login['username']; 

// 3. QUERY STATISTIK DASHBOARD

// A. Total Parfum
$q_parfum = mysqli_query($connection, "SELECT COUNT(*) as total FROM tb_parfum");
$total_parfum = mysqli_fetch_assoc($q_parfum)['total'];

// B. Total Member
$q_member = mysqli_query($connection, "SELECT COUNT(*) as total FROM tb_user WHERE role='member'");
$total_member = mysqli_fetch_assoc($q_member)['total'];

// C. Pesanan Aktif (Belum Selesai)
$q_order_new = mysqli_query($connection, "SELECT COUNT(*) as total FROM tb_transaksi WHERE status_order != 'Selesai' AND status_order != 'Dibatalkan'");
$total_order = mysqli_fetch_assoc($q_order_new)['total'];

// D. TOTAL PENDAPATAN (BARU)
// Menghitung jumlah uang hanya dari transaksi yang statusnya 'Selesai'
$q_revenue = mysqli_query($connection, "SELECT SUM(total_bayar) as omzet FROM tb_transaksi WHERE status_order = 'Selesai'");
$d_revenue = mysqli_fetch_assoc($q_revenue);
// Jika null (belum ada order selesai), set jadi 0
$total_pendapatan = $d_revenue['omzet'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Admin Scentis</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        /* === TEMPLATE GAYA UTAMA === */
        :root { 
            --bg-dark: #050021; 
            --sidebar-bg: #0b0e2b;
            --header-bg: #0b0e2b;
            --card-bg: #141E61; 
            --accent: #f39c12; 
            --text: #eee;
            --header-h: 70px;
            --sidebar-w: 260px;
        }

        body { 
            font-family: 'Poppins', sans-serif; 
            background: var(--bg-dark); 
            color: var(--text); 
            margin: 0; 
            overflow-x: hidden;
        }

        /* HEADER & SIDEBAR */
        .topbar { position: fixed; top: 0; left: 0; right: 0; height: var(--header-h); background: var(--header-bg); display: flex; align-items: center; justify-content: space-between; padding: 0 30px; border-bottom: 1px solid rgba(255,255,255,0.05); z-index: 1000; }
        .brand { font-size: 1.5rem; font-weight: 700; color: var(--accent); letter-spacing: 2px; }
        .admin-profile { display: flex; align-items: center; gap: 10px; font-size: 0.9rem; }
        .admin-img { width: 35px; height: 35px; border-radius: 50%; background: var(--accent); display: flex; align-items: center; justify-content: center; font-weight: bold; color: var(--bg-dark); }

        .sidebar { position: fixed; top: var(--header-h); left: 0; width: var(--sidebar-w); height: 100vh; background: var(--sidebar-bg); padding: 30px 20px; border-right: 1px solid rgba(255,255,255,0.05); box-sizing: border-box; z-index: 900; }
        .nav-link { display: flex; align-items: center; padding: 12px 15px; color: rgba(255,255,255,0.7); text-decoration: none; border-radius: 10px; margin-bottom: 8px; transition: 0.3s; font-size: 0.95rem; }
        .nav-link:hover, .nav-link.active { background: var(--accent); color: var(--bg-dark); font-weight: 600; box-shadow: 0 5px 15px rgba(243, 156, 18, 0.2); }
        .nav-link .material-icons { margin-right: 15px; }

        /* KONTEN UTAMA */
        .main-content { margin-top: var(--header-h); margin-left: var(--sidebar-w); padding: 40px; }

        /* WIDGET KOTAK (STATS) */
        /* Update grid jadi 4 kolom karena ada tambahan card pendapatan */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: var(--card-bg); padding: 25px; border-radius: 15px; border: 1px solid rgba(255,255,255,0.05); display: flex; align-items: center; gap: 20px; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); border-color: var(--accent); }
        .icon-box { width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 30px; color: white; }
        
        /* Warna-warni Icon */
        .bg-orange { background: linear-gradient(135deg, #f39c12, #e67e22); box-shadow: 0 5px 15px rgba(243, 156, 18, 0.3); }
        .bg-blue { background: linear-gradient(135deg, #3498db, #2980b9); box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3); }
        .bg-green { background: linear-gradient(135deg, #2ecc71, #27ae60); box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3); }
        /* Warna Baru untuk Pendapatan (Ungu) */
        .bg-purple { background: linear-gradient(135deg, #9b59b6, #8e44ad); box-shadow: 0 5px 15px rgba(155, 89, 182, 0.3); }

        .stat-info h3 { margin: 0; font-size: 1.8rem; }
        .stat-info p { margin: 0; opacity: 0.6; font-size: 0.85rem; }
        .stat-info .money { font-size: 1.2rem; font-weight:bold; color: #fff; }

        /* TABEL */
        .section-title { margin-bottom: 20px; color: var(--accent); display: flex; align-items: center; gap: 10px; }
        .card { background: var(--card-bg); border-radius: 15px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.05); overflow-x: auto; margin-bottom: 40px; }
        table { width: 100%; border-collapse: collapse; min-width: 800px; }
        th { text-align: left; padding: 15px; font-size: 0.8rem; color: rgba(255,255,255,0.5); text-transform: uppercase; border-bottom: 1px solid rgba(255,255,255,0.1); }
        td { padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 0.9rem; vertical-align: middle; }
        
        .badge { padding: 5px 10px; border-radius: 5px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .status-wait { background: rgba(231, 76, 60, 0.2); color: #ff6b6b; border: 1px solid #ff6b6b; }
        .status-ok { background: rgba(46, 204, 113, 0.2); color: #2ecc71; border: 1px solid #2ecc71; }
        
        .btn-small { text-decoration: none; font-size: 0.8rem; color: var(--accent); border: 1px solid var(--accent); padding: 5px 10px; border-radius: 5px; transition: 0.3s; }
        .btn-small:hover { background: var(--accent); color: var(--bg-dark); }
        
    </style>
</head>
<body>

    <div class="topbar">
        <div class="brand">SCENTIS ADMIN</div>
        <div class="admin-profile">
            <span>Halo, <?= htmlspecialchars($nama_admin_asli) ?></span>
            <div class="admin-img"><?= strtoupper(substr($nama_admin_asli, 0, 1)) ?></div>
        </div>
    </div>

    <div class="sidebar">
        <p style="opacity:0.5; font-size:0.8rem; margin-bottom:10px;">MENU UTAMA</p>
        
        <a href="index.php" class="nav-link active">
            <span class="material-icons">dashboard</span> Dashboard
        </a>
        <a href="master-parfum.php" class="nav-link">
            <span class="material-icons">inventory_2</span> Data Parfum
        </a>
        <a href="transaksi.php" class="nav-link">
            <span class="material-icons">receipt_long</span> Transaksi
        </a>
        <a href="data_member.php" class="nav-link">
            <span class="material-icons">group</span> Data Member
        </a>

        <div style="margin-top: 50px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;">
            <a href="../../index2.php" class="nav-link" target="_blank" style="color: #2ecc71; margin-bottom: 10px;">
                <span class="material-icons">public</span> Lihat Website
            </a>

            <a href="../logout.php" class="nav-link" style="color: #ff6b6b;">
                <span class="material-icons">logout</span> Logout
            </a>
        </div>
    </div>

    <div class="main-content">
        <h1>Ringkasan Toko</h1>
        <p style="opacity:0.6; margin-bottom:30px;">Selamat datang kembali, <strong><?= htmlspecialchars($nama_admin_asli) ?></strong>!</p>

        <div class="stats-grid">
            <div class="stat-card" style="border-color: #9b59b6;">
                <div class="icon-box bg-purple"><span class="material-icons">payments</span></div>
                <div class="stat-info">
                    <div class="money">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></div>
                    <p>Total Pendapatan</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-box bg-green"><span class="material-icons">shopping_bag</span></div>
                <div class="stat-info">
                    <h3><?= $total_order ?></h3>
                    <p>Pesanan Aktif</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-box bg-blue"><span class="material-icons">group</span></div>
                <div class="stat-info">
                    <h3><?= $total_member ?></h3>
                    <p>Member Terdaftar</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="icon-box bg-orange"><span class="material-icons">inventory_2</span></div>
                <div class="stat-info">
                    <h3><?= $total_parfum ?></h3>
                    <p>Total Parfum</p>
                </div>
            </div>
        </div>

        <h3 class="section-title"><span class="material-icons">receipt_long</span> Pesanan Terbaru Masuk</h3>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID Order</th>
                        <th>Member</th>
                        <th>Tanggal</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Query Pesanan Terbaru (Limit 5)
                    $q_recent = mysqli_query($connection, "SELECT t.*, u.username 
                                                           FROM tb_transaksi t 
                                                           JOIN tb_user u ON t.id_user = u.id_user 
                                                           ORDER BY t.tanggal_transaksi DESC LIMIT 5");
                    
                    if(mysqli_num_rows($q_recent) > 0):
                        while($row = mysqli_fetch_assoc($q_recent)):
                    ?>
                    <tr>
                        <td>#<?= $row['id_transaksi'] ?></td>
                        <td><strong><?= htmlspecialchars($row['username']) ?></strong></td>
                        <td><?= date('d/m/Y', strtotime($row['tanggal_transaksi'])) ?></td>
                        <td style="color:var(--accent); font-weight:bold;">Rp <?= number_format($row['total_bayar']) ?></td>
                        <td>
                            <?php 
                                $st = $row['status_order'];
                                $cls = ($st == 'Selesai' || $st == 'Dikirim') ? 'status-ok' : 'status-wait';
                            ?>
                            <span class="badge <?= $cls ?>"><?= $st ?></span>
                        </td>
                        <td>
                            <a href="transaksi.php" class="btn-small">Lihat Detail</a>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="6" style="text-align:center; padding:30px; opacity:0.5;">Belum ada pesanan terbaru.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <h3 class="section-title"><span class="material-icons">people</span> Member Baru Bergabung</h3>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>No. Telp</th>
                        <th>Gender</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $q_new_mem = mysqli_query($connection, "SELECT * FROM tb_user WHERE role='member' ORDER BY id_user DESC LIMIT 5");
                    while($m = mysqli_fetch_assoc($q_new_mem)):
                    ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($m['username']) ?></strong></td>
                        <td><?= htmlspecialchars($m['email']) ?></td>
                        <td><?= htmlspecialchars($m['no_telp'] ?: '-') ?></td>
                        <td><?= $m['jk'] == 'L' ? 'Pria' : 'Wanita' ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>
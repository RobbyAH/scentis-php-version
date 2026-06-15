<?php
session_start();
include '../../Config/Database.php';

// 1. Cek Login Admin
if (!isset($_SESSION['status']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../login.php");
    exit;
}

// 2. Ambil Data Admin Login (Untuk Nama di Header)
$id_admin = $_SESSION['id_user'];
$q_admin = mysqli_query($connection, "SELECT * FROM tb_user WHERE id_user = '$id_admin'");
$d_admin = mysqli_fetch_assoc($q_admin);
$nama_admin = $d_admin['username'];

// 3. Query Ambil Data Member
$query_sql = "SELECT * FROM tb_user WHERE role = 'member' ORDER BY id_user DESC";
$query = mysqli_query($connection, $query_sql);
$count_mem = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Member - Admin Scentis</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        /* === TEMPLATE GAYA (Sama persis dengan Dashboard & Transaksi) === */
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

        /* TABEL */
        .card { background: var(--card-bg); border-radius: 15px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.05); overflow-x: auto; margin-bottom: 40px; }
        table { width: 100%; border-collapse: collapse; min-width: 900px; }
        th { text-align: left; padding: 15px; font-size: 0.8rem; color: rgba(255,255,255,0.5); text-transform: uppercase; border-bottom: 1px solid rgba(255,255,255,0.1); }
        td { padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 0.9rem; vertical-align: middle; }
        
        tr:hover { background: rgba(255,255,255,0.02); }
    </style>
</head>
<body>

    <div class="topbar">
        <div class="brand">SCENTIS ADMIN</div>
        <div class="admin-profile">
            <span>Halo, <?= htmlspecialchars($nama_admin) ?></span>
            <div class="admin-img"><?= strtoupper(substr($nama_admin, 0, 1)) ?></div>
        </div>
    </div>

    <div class="sidebar">
        <p style="opacity:0.5; font-size:0.8rem; margin-bottom:10px;">MENU UTAMA</p>
        
        <a href="index.php" class="nav-link">
            <span class="material-icons">dashboard</span> Dashboard
        </a>
        <a href="master-parfum.php" class="nav-link">
            <span class="material-icons">inventory_2</span> Data Parfum
        </a>
        <a href="transaksi.php" class="nav-link">
            <span class="material-icons">receipt_long</span> Transaksi
        </a>
        
        <a href="data_member.php" class="nav-link active">
            <span class="material-icons">group</span> Data Member
        </a>

        <div style="margin-top: 50px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;">
            <a href="../../index2.php" class="nav-link" target="_blank" style="color: #2ecc71; margin-bottom: 10px;">
                <span class="material-icons">public</span> Lihat Website
            </a>
            <a href="../../view/logout.php" class="nav-link" style="color: #ff6b6b;">
                <span class="material-icons">logout</span> Logout
            </a>
        </div>
    </div>

    <div class="main-content">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 30px;">
            <div>
                <h1 style="margin:0;">Manajemen Member</h1>
                <p style="opacity:0.6; margin:0; font-size:0.9rem;">Daftar pelanggan yang terdaftar di sistem.</p>
            </div>
            <div style="background:var(--accent); color:var(--bg-dark); padding:10px 20px; border-radius:10px; font-weight:700;">
                Total: <?= $count_mem ?> Member
            </div>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>USERNAME</th>
                        <th>EMAIL</th>
                        <th>TELEPON</th>
                        <th>GENDER</th>
                        <th>ALAMAT PENGIRIMAN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($query) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td>
                                <strong style="color:var(--accent);"><?= htmlspecialchars($row['username']) ?></strong>
                            </td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['no_telp'] ?: '-') ?></td>
                            <td>
                                <?= $row['jk'] == 'L' ? 'Laki-laki' : ($row['jk'] == 'P' ? 'Perempuan' : '-') ?>
                            </td>
                            <td style="max-width: 300px; line-height:1.4; opacity:0.8;">
                                <?= htmlspecialchars($row['alamat'] ?: 'Belum diatur') ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding: 50px; opacity:0.5;">Belum ada member terdaftar.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
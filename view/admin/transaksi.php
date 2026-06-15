<?php
session_start();
include '../../Config/Database.php';

// 1. Cek Login Admin
if (!isset($_SESSION['status']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../login.php");
    exit;
}

// 2. Ambil Data Admin Login
$id_admin = $_SESSION['id_user'];
$q_admin = mysqli_query($connection, "SELECT * FROM tb_user WHERE id_user = '$id_admin'");
$d_admin = mysqli_fetch_assoc($q_admin);
$nama_admin = $d_admin['username'];

// 3. Query Data Transaksi
$query_sql = "SELECT t.*, u.username, p.nama_parfum 
              FROM tb_transaksi t 
              JOIN tb_user u ON t.id_user = u.id_user 
              LEFT JOIN tb_parfum p ON t.id_produk = p.id_parfum
              ORDER BY t.id_transaksi DESC";

$query = mysqli_query($connection, $query_sql) or die("Query Error: " . mysqli_error($connection));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi - Admin Scentis</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        /* === TEMPLATE GAYA === */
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
        
        /* STATUS BADGES */
        .badge { padding: 5px 10px; border-radius: 5px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .status-wait { background: rgba(231, 76, 60, 0.2); color: #ff6b6b; border: 1px solid #ff6b6b; }
        .status-check { background: rgba(243, 156, 18, 0.2); color: #f39c12; border: 1px solid #f39c12; }
        .status-ok { background: rgba(46, 204, 113, 0.2); color: #2ecc71; border: 1px solid #2ecc71; }
        .status-sent { background: rgba(52, 152, 219, 0.2); color: #3498db; border: 1px solid #3498db; }
        /* [BARU] Status Dibatalkan */
        .status-cancel { background: rgba(255, 255, 255, 0.1); color: #aaa; border: 1px solid #777; text-decoration: line-through; }

        /* BUTTONS */
        .btn-action { text-decoration: none; padding: 8px 15px; border-radius: 8px; font-size: 0.85rem; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; transition: 0.3s; color: var(--bg); }
        .btn-blue { background: #3498db; color: white; }
        .btn-green { background: #2ecc71; color: white; }
        /* [BARU] Tombol Merah */
        .btn-red { background: #e74c3c; color: white; }
        
        .btn-blue:hover { background: #2980b9; } 
        .btn-green:hover { background: #27ae60; }
        .btn-red:hover { background: #c0392b; }

        .thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 2px solid rgba(255,255,255,0.2); transition: 0.3s; }
        .thumb:hover { transform: scale(2); border-color: var(--accent); z-index: 10; position: relative; }
        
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
        <a href="index.php" class="nav-link"><span class="material-icons">dashboard</span> Dashboard</a>
        <a href="master-parfum.php" class="nav-link"><span class="material-icons">inventory_2</span> Data Parfum</a>
        <a href="transaksi.php" class="nav-link active"><span class="material-icons">receipt_long</span> Transaksi</a>
        <a href="data_member.php" class="nav-link"><span class="material-icons">group</span> Data Member</a>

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
                <h1 style="margin:0;">Kelola Pesanan</h1>
                <p style="opacity:0.6; margin:0; font-size:0.9rem;">Daftar semua transaksi masuk dan statusnya.</p>
            </div>
            <div style="background:var(--accent); color:var(--bg-dark); padding:10px 20px; border-radius:10px; font-weight:700;">
                <?= mysqli_num_rows($query) ?> Data
            </div>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Member</th>
                        <th>Produk</th>
                        <th>Metode</th>
                        <th>Total</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($query) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td>#<?= $row['id_transaksi'] ?></td>
                            <td>
                                <strong style="color:var(--accent);"><?= htmlspecialchars($row['username']) ?></strong><br>
                                <span style="font-size:0.75rem; opacity:0.6;"><?= date('d/m/Y H:i', strtotime($row['tanggal_transaksi'])) ?></span>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['nama_parfum'] ?? 'Produk ID: '.$row['id_produk']) ?> 
                                <br><span style="opacity:0.6; font-size:0.8rem;">Qty: <?= $row['jumlah'] ?></span>
                            </td>
                            <td><?= $row['metode_pembayaran'] ?></td>
                            <td style="font-weight:bold;">Rp <?= number_format($row['total_bayar']) ?></td>
                            
                            <td>
                                <?php if(!empty($row['bukti_pembayaran'])): ?>
                                    <a href="../../assets/img/bukti/<?= $row['bukti_pembayaran'] ?>" target="_blank">
                                        <img src="../../assets/img/bukti/<?= $row['bukti_pembayaran'] ?>" class="thumb" title="Lihat Bukti">
                                    </a>
                                <?php else: ?>
                                    <span style="font-size:0.8rem; opacity:0.3;">-</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php 
                                    $s = $row['status_order'];
                                    $class = 'status-wait';
                                    
                                    if($s == 'Menunggu Konfirmasi') $class = 'status-check';
                                    if($s == 'Dikemas') $class = 'status-ok';
                                    if($s == 'Dikirim' || $s == 'Selesai') $class = 'status-sent';
                                    if($s == 'Dibatalkan') $class = 'status-cancel'; // [BARU]
                                ?>
                                <span class="badge <?= $class ?>"><?= $s ?></span>
                            </td>

                            <td>
                                <?php if($s == 'Menunggu Konfirmasi' || ($s == 'Menunggu Pembayaran' && $row['metode_pembayaran'] == 'COD')): ?>
                                    <a href="query/konfirmasi_order.php?id=<?= $row['id_transaksi'] ?>&act=terima" class="btn-action btn-blue" onclick="return confirm('Bukti Valid? Terima Pesanan ini?')">
                                        <span class="material-icons" style="font-size:16px">check_circle</span> Terima
                                    </a>
                                    
                                    <a href="query/konfirmasi_order.php?id=<?= $row['id_transaksi'] ?>&act=tolak" class="btn-action btn-red" onclick="return confirm('Tolak dan batalkan pesanan ini? Stok akan dikembalikan.')" style="margin-left:5px;">
                                        <span class="material-icons" style="font-size:16px">cancel</span> Tolak
                                    </a>

                                <?php elseif($s == 'Dikemas'): ?>
                                    <a href="query/konfirmasi_order.php?id=<?= $row['id_transaksi'] ?>&act=kirim" class="btn-action btn-green" onclick="return confirm('Pastikan barang sudah diserahkan ke kurir!')">
                                        <span class="material-icons" style="font-size:16px">local_shipping</span> Kirim
                                    </a>
                                <?php else: ?>
                                    <span style="opacity:0.3; font-size:0.9rem;">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" style="text-align:center; padding: 50px; opacity:0.5;">Belum ada data transaksi.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
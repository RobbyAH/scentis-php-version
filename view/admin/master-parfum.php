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

// 3. Query Ambil Data Parfum
$query_parfum = mysqli_query($connection, "SELECT * FROM tb_parfum ORDER BY id_parfum DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Master Parfum - Admin Scentis</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        /* === TEMPLATE GAYA UTAMA (Sama persis dengan Dashboard & Transaksi) === */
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

        /* HEADER HALAMAN & TOMBOL TAMBAH */
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .page-header h1 { margin: 0; font-size: 1.8rem; }
        .btn-add { background: var(--accent); color: var(--bg-dark); padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 700; display: flex; align-items: center; gap: 8px; transition: 0.3s; box-shadow: 0 5px 15px rgba(243, 156, 18, 0.3); }
        .btn-add:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(243, 156, 18, 0.5); }

        /* TABEL */
        .card { background: var(--card-bg); border-radius: 15px; padding: 0; box-shadow: 0 10px 30px rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.05); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; min-width: 900px; }
        th { text-align: center; padding: 20px; font-size: 0.8rem; color: rgba(255,255,255,0.7); text-transform: uppercase; border-bottom: 1px solid rgba(255,255,255,0.1); background: rgba(0,0,0,0.2); }
        td { padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 0.9rem; vertical-align: middle; text-align: center; color: #ddd; }
        tr:hover { background: rgba(255,255,255,0.02); }

        /* GAMBAR PRODUK */
        .img-produk { width: 50px; height: 50px; object-fit: cover; border-radius: 10px; border: 2px solid rgba(255,255,255,0.1); }

        /* TOMBOL AKSI TABEL */
        .action-box { display: flex; justify-content: center; gap: 8px; }
        .btn-icon { width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 8px; color: white; text-decoration: none; transition: 0.3s; }
        .btn-edit { background: #3498db; }
        .btn-edit:hover { background: #2980b9; transform: translateY(-2px); }
        .btn-del { background: #e74c3c; }
        .btn-del:hover { background: #c0392b; transform: translateY(-2px); }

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
        <a href="master-parfum.php" class="nav-link active">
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
            <a href="../../view/logout.php" class="nav-link" style="color: #ff6b6b;">
                <span class="material-icons">logout</span> Logout
            </a>
        </div>
    </div>

    <div class="main-content">
        
        <div class="page-header">
            <div>
                <h1>Master Data Parfum</h1>
                <p style="opacity:0.6; margin:0;">Kelola stok, harga, dan varian parfum.</p>
            </div>
            <a href="query/add-parfum.php" class="btn-add">
                <span class="material-icons">add</span> Tambah Parfum
            </a>
        </div>

        <div class="card" style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th style="width: 100px;">Gambar</th>
                        <th style="text-align: left; padding-left: 20px;">Nama Parfum</th>
                        <th>Kode</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($query_parfum) > 0): ?>
                        <?php 
                        $no = 1;
                        while($d = mysqli_fetch_assoc($query_parfum)): 
                            // Cek gambar ada atau tidak
                            $img = !empty($d['gambar']) ? "../../assets/img/parfum/".$d['gambar'] : "../../assets/img/no-image.jpg";
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td>
                                <img src="<?= $img ?>" class="img-produk" onerror="this.src='https://via.placeholder.com/60?text=No+Img'">
                            </td>
                            <td style="text-align: left; font-weight: 600; color:white; padding-left:20px;">
                                <?= htmlspecialchars($d['nama_parfum']); ?>
                            </td>
                            <td><span style="opacity:0.6; font-size:0.85rem;"><?= htmlspecialchars($d['kode_produk']); ?></span></td>
                            <td><span style="background:rgba(255,255,255,0.1); padding:4px 10px; border-radius:20px; font-size:0.75rem;"><?= htmlspecialchars($d['kategori']); ?></span></td>
                            <td style="color: var(--accent); font-weight:bold;">Rp <?= number_format($d['harga_jual'], 0, ',', '.'); ?></td>
                            <td>
                                <?php if($d['stok'] > 5): ?>
                                    <span style="color:#2ecc71; font-weight:bold;"><?= $d['stok']; ?></span>
                                <?php else: ?>
                                    <span style="color:#e74c3c; font-weight:bold;"><?= $d['stok']; ?> (Menipis)</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="action-box">
                                    <a href="query/update-parfum.php?id_parfum=<?= $d['id_parfum']; ?>" class="btn-icon btn-edit" title="Edit">
                                        <span class="material-icons" style="font-size:18px;">edit</span>
                                    </a>
                                    <a href="query/delete-parfum.php?id_parfum=<?= $d['id_parfum']; ?>" class="btn-icon btn-del" title="Hapus" onclick="return confirm('Yakin ingin menghapus parfum ini?')">
                                        <span class="material-icons" style="font-size:18px;">delete</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" style="padding: 50px; opacity: 0.5;">Belum ada data parfum.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
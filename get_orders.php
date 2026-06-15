<?php
session_start();
require_once 'Config/Database.php';

// Cek sesi login
if(!isset($_SESSION['id_user'])) {
    echo '<p style="text-align:center; color:red;">Sesi habis, silakan login ulang.</p>';
    exit;
}

$id_user = $_SESSION['id_user'];
$status = $_GET['status'] ?? 'Semua';

// QUERY FILTER
if ($status == 'Semua') {
    $sql = "SELECT * FROM tb_transaksi WHERE id_user = '$id_user' ORDER BY id_transaksi DESC";
} else {
    $sql = "SELECT * FROM tb_transaksi WHERE id_user = '$id_user' AND status_order = '$status' ORDER BY id_transaksi DESC";
}

$result = mysqli_query($connection, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $st = $row['status_order'];
        
        // --- LOGIKA VISUAL PROGRESS BAR ---
        $pos = "0%";
        $icon = "local_shipping"; // Icon truk default
        $color = "#f39c12"; // Warna default (emas)

        if($st == 'Dikemas') { $pos = "25%"; }
        if($st == 'Dikirim') { $pos = "60%"; }
        if($st == 'Selesai') { 
            $pos = "100%"; 
            $color = "#2ecc71"; // Hijau
            $icon = "check_circle"; // Centang
        }
        if($st == 'Dibatalkan') { 
            $pos = "100%"; // Penuh tapi merah
            $color = "#e74c3c"; // Merah
            $icon = "cancel"; // Silang
        }
        
        echo '<div style="background:rgba(255,255,255,0.05); padding:25px; border-radius:15px; margin-bottom:20px; border:1px solid rgba(255,255,255,0.1)">';
        
        // --- HEADER KARTU ---
        echo '  <div style="display:flex; justify-content:space-between; align-items:center;">';
        echo '    <strong>#SCNT-'.$row['id_transaksi'].'</strong>';
        
        // Badge Status Warna-warni
        $badge_bg = $color;
        $badge_text = '#050021';
        if($st == 'Dibatalkan') { $badge_text = '#fff'; } // Teks putih kalau merah

        echo '    <span style="background:'.$badge_bg.'; color:'.$badge_text.'; padding:4px 10px; border-radius:5px; font-size:0.7rem; font-weight:700">'.strtoupper($st).'</span>';
        echo '  </div>';
        
        // --- BAR PROGRESS ---
        echo '  <div style="position:relative; height:4px; background:#333; margin:40px 0 30px 0; border-radius:10px">';
        
        // Garis Progress
        echo '    <div style="position:absolute; height:100%; background:'.$color.'; width:'.$pos.'; transition:1.5s; border-radius:10px;"></div>';
        
        // Icon berjalan
        echo '    <span class="material-icons" style="position:absolute; top:-18px; left:'.$pos.'; transform:translateX(-50%); color:'.$color.'; font-size:35px; transition:1.5s">'.$icon.'</span>';
        echo '  </div>';
        
        // --- INFO HARGA ---
        echo '  <div style="display:flex; justify-content:space-between; font-size:0.75rem; opacity:0.6; margin-bottom:15px;"><span>Gudang Pusat</span><span>Rumah Anda</span></div>';
        echo '  <p style="font-size:0.9rem; margin:0">Total Bayar: <strong>Rp '.number_format($row['total_bayar']).'</strong></p>';

        // --- TOMBOL AKSI ---
        
        // 1. Tombol Terima Barang (Jika Dikirim)
        if ($st == 'Dikirim') {
            echo '<a href="konfirmasi_terima.php?id='.$row['id_transaksi'].'" onclick="return confirm(\'Apakah barang sudah benar-benar sampai?\')" style="display:block; margin-top:15px; background:#27ae60; color:white; text-align:center; padding:10px; border-radius:8px; text-decoration:none; font-weight:bold; transition:0.3s;">
                    <span class="material-icons" style="font-size:16px; vertical-align:middle;">check_circle</span> Pesanan Diterima
                  </a>';
        }
        
        // 2. Tombol Bayar & Batal (Jika Menunggu Pembayaran)
        // INI BAGIAN PENTING UNTUK FITUR BATAL
        if ($st == 'Menunggu Pembayaran') {
            echo '<div style="display:flex; gap:10px; margin-top:15px;">';
            
            // Tombol Bayar (Kuning)
            echo '<a href="pembayaran.php?id='.$row['id_transaksi'].'" style="flex:1; background:linear-gradient(45deg, #f39c12, #e67e22); color:#050021; text-align:center; padding:12px; border-radius:8px; text-decoration:none; font-weight:bold; box-shadow:0 5px 15px rgba(243, 156, 18, 0.3);">
                    Bayar Sekarang
                  </a>';

            // Tombol Batal (Merah/Transparan)
            echo '<a href="cancel_order.php?id='.$row['id_transaksi'].'" onclick="return confirm(\'Yakin ingin membatalkan pesanan ini?\')" style="flex:1; background:rgba(231, 76, 60, 0.1); color:#e74c3c; border:1px solid #e74c3c; text-align:center; padding:12px; border-radius:8px; text-decoration:none; font-weight:bold;">
                    Batalkan
                  </a>';
            echo '</div>';
        }
        
        echo '</div>'; // Tutup Card
    }
} else {
    // Tampilan Kosong
    echo '<div style="text-align:center; padding:50px 0; opacity:0.3;">';
    echo '  <span class="material-icons" style="font-size:60px">receipt_long</span>';
    echo '  <p>Belum ada pesanan kategori "'.$status.'".</p>';
    echo '</div>';
}
?>
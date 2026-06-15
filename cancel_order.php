<?php
session_start();
require_once 'Config/Database.php';

// 1. Cek Login & ID
if (!isset($_SESSION['id_user']) || empty($_GET['id'])) {
    header("Location: profile.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$id_transaksi = mysqli_real_escape_string($connection, $_GET['id']);

// 2. AMBIL DATA TRANSAKSI DULU (PENTING!)
// Kita perlu tahu 'id_produk' dan 'jumlah' yang dibeli untuk mengembalikan stok
$query_cek = "SELECT id_produk, jumlah, status_order 
              FROM tb_transaksi 
              WHERE id_transaksi = '$id_transaksi' 
              AND id_user = '$id_user'";

$result_cek = mysqli_query($connection, $query_cek);
$data = mysqli_fetch_assoc($result_cek);

// 3. PROSES PEMBATALAN & RESTOCK
if ($data) {
    if ($data['status_order'] == 'Menunggu Pembayaran') {
        
        // A. Update Status Jadi 'Dibatalkan'
        $update_status = mysqli_query($connection, "UPDATE tb_transaksi SET status_order = 'Dibatalkan' WHERE id_transaksi = '$id_transaksi'");

        // B. KEMBALIKAN STOK (RESTOCK)
        // Stok di tabel parfum ditambah (+) sesuai jumlah yang dibatalkan
        $id_produk = $data['id_produk'];
        $qty_batal = $data['jumlah'];
        
        $update_stok = mysqli_query($connection, "UPDATE tb_parfum SET stok = stok + $qty_batal WHERE id_parfum = '$id_produk'");

        if ($update_status && $update_stok) {
            echo "<script>alert('Pesanan dibatalkan & Stok dikembalikan.'); window.location='profile.php';</script>";
        } else {
            echo "<script>alert('Gagal memproses sistem.'); window.location='profile.php';</script>";
        }

    } else {
        // Jika status sudah 'Dikemas' atau 'Dikirim', tidak boleh batal
        echo "<script>alert('Pesanan tidak bisa dibatalkan karena sudah diproses admin.'); window.location='profile.php';</script>";
    }
} else {
    echo "<script>alert('Data transaksi tidak ditemukan.'); window.location='profile.php';</script>";
}
?>
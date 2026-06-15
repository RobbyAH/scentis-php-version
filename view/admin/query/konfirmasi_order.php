<?php
session_start();
// Sesuaikan path database (naik 3 folder: query -> admin -> view -> scentis5 -> Config)
include '../../../Config/Database.php';

// Cek Login Admin
if (!isset($_SESSION['status']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../../login.php");
    exit;
}

// Ambil Data dari URL
$id = $_GET['id'];
$act = $_GET['act'];
$query = ""; // Variabel penampung query
$message = ""; // Pesan alert

if ($act == 'terima') {
    // 1. TERIMA PESANAN (Status: Dikemas)
    // Stok tidak perlu diubah karena sudah berkurang saat user Checkout
    $query = "UPDATE tb_transaksi SET status_order = 'Dikemas' WHERE id_transaksi = '$id'";
    $message = "Pesanan Dikonfirmasi! Status berubah menjadi Dikemas.";

} elseif ($act == 'kirim') {
    // 2. KIRIM BARANG (Status: Dikirim)
    $query = "UPDATE tb_transaksi SET status_order = 'Dikirim' WHERE id_transaksi = '$id'";
    $message = "Status Diubah Menjadi Dikirim!";

} elseif ($act == 'tolak') {
    // 3. TOLAK PESANAN (Status: Dibatalkan + Restock)
    
    // Langkah A: Ambil data produk & jumlah dari transaksi ini dulu
    $cek_data = mysqli_query($connection, "SELECT id_produk, jumlah FROM tb_transaksi WHERE id_transaksi = '$id'");
    $data = mysqli_fetch_assoc($cek_data);

    if ($data) {
        $id_produk = $data['id_produk'];
        $jumlah_balikin = $data['jumlah'];

        // Langkah B: Kembalikan Stok ke Master Parfum
        $restock = mysqli_query($connection, "UPDATE tb_parfum SET stok = stok + $jumlah_balikin WHERE id_parfum = '$id_produk'");

        // Langkah C: Update Status Transaksi
        if ($restock) {
            $query = "UPDATE tb_transaksi SET status_order = 'Dibatalkan' WHERE id_transaksi = '$id'";
            $message = "Pesanan Ditolak! Stok produk telah dikembalikan otomatis.";
        } else {
            echo "<script>alert('Gagal mengembalikan stok!'); window.location.href = '../transaksi.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Data transaksi tidak ditemukan!'); window.location.href = '../transaksi.php';</script>";
        exit;
    }
}

// EKSEKUSI QUERY TERAKHIR (UPDATE STATUS)
if (!empty($query)) {
    if (mysqli_query($connection, $query)) {
        echo "<script>
                alert('$message');
                window.location.href = '../transaksi.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($connection);
    }
} else {
    // Jika act tidak dikenali
    header("Location: ../transaksi.php");
}
?>
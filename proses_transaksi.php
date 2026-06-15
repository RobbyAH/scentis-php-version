<?php
session_start();
require_once 'Config/Database.php';

// Cek Login
if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login') {
    header("Location: login.php"); exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_user = $_SESSION['id_user'];
    
    // Amankan input string
    $alamat = mysqli_real_escape_string($connection, $_POST['alamat']);
    $no_telp = mysqli_real_escape_string($connection, $_POST['no_telp']);
    
    $kurir = $_POST['kurir'];
    $metode_bayar = $_POST['metode_bayar'];
    
    // Data Array dari Checkout (Karena bisa beli banyak barang sekaligus)
    $id_produk_arr = $_POST['id_produk']; // Array
    $qty_arr = $_POST['qty'];             // Array
    $subtotal_arr = $_POST['subtotal'];   // Array

    // Tentukan Status Awal
    // Kita set 'Menunggu Pembayaran' dulu untuk COD agar Admin bisa ACC/Tolak.
    $status_order = 'Menunggu Pembayaran'; 
    
    $tanggal = date('Y-m-d H:i:s');
    $berhasil = true;
    $id_transaksi_baru = 0; // Untuk redirect nanti

    // === LOOPING UTAMA: MEMPROSES SETIAP BARANG DALAM KERANJANG ===
    for ($i = 0; $i < count($id_produk_arr); $i++) {
        $id_produk = $id_produk_arr[$i];
        $jumlah = $qty_arr[$i];
        
        // Atur Total Bayar Per Item
        // Strategi: Ongkir (20.000) dibebankan ke item pertama saja agar total pas.
        $total_per_baris = $subtotal_arr[$i];
        if ($i == 0) { 
            $total_per_baris += 20000; // Tambah Ongkir Flat 20rb di item pertama
        }

        // 1. CEK & KURANGI STOK DULU
        $cek_stok = mysqli_query($connection, "SELECT stok FROM tb_parfum WHERE id_parfum = '$id_produk'");
        $data_stok = mysqli_fetch_assoc($cek_stok);

        if ($data_stok['stok'] >= $jumlah) {
            // Kurangi Stok
            mysqli_query($connection, "UPDATE tb_parfum SET stok = stok - $jumlah WHERE id_parfum = '$id_produk'");

            // 2. INSERT KE TABEL TRANSAKSI
            $query = "INSERT INTO tb_transaksi (id_user, id_produk, jumlah, total_bayar, alamat_pengiriman, no_telp, kurir, metode_pembayaran, status_order, tanggal_transaksi) 
                      VALUES ('$id_user', '$id_produk', '$jumlah', '$total_per_baris', '$alamat', '$no_telp', '$kurir', '$metode_bayar', '$status_order', '$tanggal')";
            
            if (mysqli_query($connection, $query)) {
                // Ambil ID terakhir untuk keperluan redirect pembayaran (ambil yg terakhir saja)
                $id_transaksi_baru = mysqli_insert_id($connection);
            } else {
                $berhasil = false;
            }
        } else {
            // Jika stok habis mendadak
            echo "<script>alert('Maaf, stok salah satu produk habis saat anda checkout!'); window.location='cart.php';</script>";
            exit;
        }
    }

    // === FINISHING ===
    if ($berhasil) {
        // 3. KOSONGKAN KERANJANG BELANJA
        unset($_SESSION['cart']);

        if ($metode_bayar == 'COD') {
            // Jika COD, langsung ke profil (Status Menunggu Pembayaran -> Admin ACC)
            echo "<script>alert('Pesanan COD berhasil dibuat! Tunggu konfirmasi Admin.'); window.location='profile.php';</script>";
        } else {
            // Jika Transfer, arahkan ke halaman Upload Bukti
            echo "<script>alert('Pesanan berhasil! Silakan upload bukti pembayaran.'); window.location='pembayaran.php?id=$id_transaksi_baru';</script>";
        }
    } else {
        echo "<script>alert('Gagal membuat pesanan. Silakan coba lagi.'); window.location='checkout.php';</script>";
    }
}
?>
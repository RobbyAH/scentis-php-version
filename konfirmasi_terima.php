<?php
session_start();
require_once 'Config/Database.php';

// Cek Login
if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login') {
    header("Location: login.php");
    exit;
}

$id_transaksi = $_GET['id'];
$id_user = $_SESSION['id_user'];

// Update Status menjadi Selesai
// Pastikan hanya user pemilik pesanan yang bisa mengubahnya
$query = "UPDATE tb_transaksi SET status_order = 'Selesai' WHERE id_transaksi = '$id_transaksi' AND id_user = '$id_user'";

if (mysqli_query($connection, $query)) {
    echo "<script>
            alert('Terima kasih! Pesanan telah diselesaikan.');
            window.location.href = 'profile.php';
          </script>";
} else {
    echo "Gagal mengupdate status.";
}
?>
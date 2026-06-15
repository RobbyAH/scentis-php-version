<?php
session_start();
require_once '../../../Config/Database.php';

$id = $_GET['id'];
$estimasi = date('Y-m-d', strtotime('+3 days')); // Estimasi 3 hari dari sekarang

$query = "UPDATE tb_transaksi SET status_order = 'Dikirim', estimasi_tiba = '$estimasi' WHERE id_transaksi = '$id'";

if(mysqli_query($connection, $query)){
    header("Location: ../index.php?pesan=verif_sukses");
}
?>
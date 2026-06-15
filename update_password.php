<?php
session_start();
require_once 'Config/Database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_user = $_SESSION['id_user'];
    $password_baru = $_POST['password'];

    // Validasi jika input kosong
    if (empty($password_baru)) {
        echo "<script>alert('Password baru tidak boleh kosong!'); window.location='profile.php';</script>";
        exit;
    }

    // Update password di database (Tanpa enkripsi sesuai database Anda saat ini)
    $query = "UPDATE tb_user SET password = '$password_baru' WHERE id_user = '$id_user'";

    if (mysqli_query($connection, $query)) {
        echo "<script>alert('Password berhasil diperbarui!'); window.location='profile.php';</script>";
    } else {
        echo "Error Database: " . mysqli_error($connection);
    }
}
?>
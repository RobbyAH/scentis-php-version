<?php
session_start();

include '../config/Database.php';

// Menggunakan real_escape_string agar lebih aman dari hacker
$username = mysqli_real_escape_string($connection, $_POST['username']);
$password = md5($_POST['password']);
$role_input = $_POST['role'];

// Query untuk cek user
$user = mysqli_query($connection, "SELECT * FROM tb_user WHERE username = '$username' AND password = '$password' AND role = '$role_input'");

$check = mysqli_num_rows($user);

if ($check > 0) {
    $data = mysqli_fetch_assoc($user);
    
    // --- BAGIAN INI YANG WAJIB ADA UNTUK FITUR FAVORIT ---
    $_SESSION['id_user']  = $data['id_user']; // BARU: Menyimpan ID user agar bisa simpan favorit
    // ----------------------------------------------------
    
    $_SESSION['username'] = $username;
    $_SESSION['role']     = $data['role'];
    $_SESSION['status']   = 'login';
    
    // Redirect berdasarkan role
    if ($data['role'] == 'admin') {
        header('location:admin/');
    } elseif ($data['role'] == 'member') {
        header('location:../index2.php');
    } else {
        header('location:../index2.php');
    }
} else {
    // Login gagal
    header('location:../login.php?pesan=gagal');
}
?>
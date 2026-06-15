<?php
session_start();
require_once 'Config/Database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil input dari form
    $username_input = mysqli_real_escape_string($connection, $_POST['username']);
    $email_input    = mysqli_real_escape_string($connection, $_POST['email']);
    
    // Cek apakah kombinasi username DAN email ada di database
    $query = mysqli_query($connection, "SELECT * FROM tb_user WHERE username = '$username_input' AND email = '$email_input'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        $otp = rand(100000, 999999);
        
        // Simpan data ke session untuk proses login otomatis nanti
        $_SESSION['otp_temp']      = $otp;
        $_SESSION['id_user_temp']  = $data['id_user'];
        $_SESSION['role_temp']     = $data['role'];
        $_SESSION['username_temp'] = $data['username'];

        // Tampilkan simulasi kode OTP
        echo "<script>
                alert('KODE VERIFIKASI ANDA: $otp');
                window.location.href='verifikasi_otp.php';
              </script>";
    } else {
        // Jika salah satu salah (username atau email), berikan pesan error
        echo "<script>alert('Kombinasi Username dan Email tidak ditemukan!'); window.history.back();</script>";
    }
}
?>
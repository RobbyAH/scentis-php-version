<?php
session_start();

// Validasi Keamanan: Mencegah akses langsung tanpa proses lupa password
if (!isset($_SESSION['otp_temp'])) {
    header("Location: lupa_password.php");
    exit;
}

if (isset($_POST['verifikasi'])) {
    if ($_POST['otp_input'] == $_SESSION['otp_temp']) {
        // LOGIN OTOMATIS: Membuat session resmi
        $_SESSION['id_user']  = $_SESSION['id_user_temp'];
        $_SESSION['username'] = $_SESSION['username_temp'];
        $_SESSION['role']     = $_SESSION['role_temp'];
        $_SESSION['status']   = 'login';

        // Bersihkan session temporary
        unset($_SESSION['otp_temp'], $_SESSION['id_user_temp'], $_SESSION['username_temp'], $_SESSION['role_temp']);

        echo "<script>
                alert('Verifikasi Berhasil! Selamat datang kembali.');
                window.location.href='profile.php?pesan=wajib_ganti';
              </script>";
    } else {
        echo "<script>alert('Kode OTP Salah! Silakan cek kembali.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Kode - Scentis</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #050021; /* Warna dasar gelap Scentis */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: #fff;
            padding: 50px 40px;
            border-radius: 30px;
            width: 100%;
            max-width: 500px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }

        h2 {
            color: #333;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        p {
            color: #888;
            font-size: 16px;
            margin-bottom: 30px;
        }

        .input-group {
            margin-bottom: 30px;
        }

        input {
            width: 100%;
            padding: 20px;
            border: 1.5px solid #ccc;
            border-radius: 15px;
            font-size: 32px;
            text-align: center;
            letter-spacing: 15px; /* Memberi jarak antar angka agar rapi */
            font-weight: 600;
            color: #333;
            box-shadow: inset 0 2px 5px rgba(0,0,0,0.05);
            transition: 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #f39c12;
            box-shadow: 0 0 10px rgba(243, 156, 18, 0.2);
        }

        .btn-verifikasi {
            width: 100%;
            padding: 18px;
            /* Gradien Ungu ke Oranye sesuai gambar */
            background: linear-gradient(90deg, #4b2c73 0%, #f39c12 100%);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(243, 156, 18, 0.3);
        }

        .btn-verifikasi:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(243, 156, 18, 0.5);
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Verifikasi Kode</h2>
        <p>Masukkan kode yang muncul di alert sebelumnya</p>

        <form method="POST">
            <div class="input-group">
                <input type="text" name="otp_input" maxlength="6" placeholder="000000" required autofocus>
            </div>
            <button type="submit" name="verifikasi" class="btn-verifikasi">Verifikasi</button>
        </form>
    </div>

</body>
</html>
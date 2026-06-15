<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Parfum Trevisi</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Mengambil CSS dari login.php agar desain konsisten */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #070F2B 100%, #0d05ffff 50%);
            padding: 20px;
        }

        .login-container {
            background-color: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px 35px;
            width: 100%;
            max-width: 420px;
            text-align: center;
        }

        h2 { color: #333; font-size: 1.8em; margin-bottom: 8px; }
        .login-subtitle { color: #888; font-size: 0.9em; margin-bottom: 25px; }

        .input-group {
            position: relative;
            margin-bottom: 25px; /* Memberi jarak antar kotak input */
            text-align: left;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            z-index: 1;
            color: #667eea;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 15px 15px 15px 45px; /* 45px di kiri untuk memberi ruang bagi ikon */
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 14px;
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
}

        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #4b2c73, #f39c12);
            color: #fff;
            border: none;
            border-radius: 999px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(243, 156, 18, 0.35);
            transition: all 0.3s ease;
            text-transform: uppercase;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(243, 156, 18, 0.5);
        }

        .signup-link { margin-top: 25px; font-size: 0.9em; color: #666; }
        .signup-link a { color: #667eea; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="login-container">
    <h2>Atur Ulang Password</h2>
    <p class="login-subtitle">Masukkan Username dan Email Anda untuk verifikasi</p>
    
    <form action="proses_lupa_password.php" method="post">
        <div class="input-group">
            <span class="input-icon">👤</span>
            <input type="text" name="username" placeholder="Masukkan Username Anda" required />
        </div>

        <div class="input-group">
            <span class="input-icon">✉️</span>
            <input type="email" name="email" placeholder="Masukkan Email Anda" required />
        </div>

        <button type="submit">Kirim Verifikasi</button>
    </form>

    <div class="signup-link">
        Ingat password? <a href="login.php">Kembali ke Login</a>
    </div>
</div>
</div>
</body>
</html>
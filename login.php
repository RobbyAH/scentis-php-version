<?php
session_start();

$errorMsg = '';
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == 'gagal') {
        $errorMsg = '<div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <h5><i class="icon fas fa-ban"></i> Alert!</h5>
        Username, Password, atau Role salah!
    </div>';
    } elseif ($_GET['pesan'] == 'logout') {
        $errorMsg = '
        <div class="alert alert-success alert-dismissible">
             <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
             <h5><i class="icon fas fa-check"></i> Alert!</h5>
             Anda berhasil Logout!
         </div>';
    } elseif ($_GET['pesan'] == 'notlogin') {
        $errorMsg = '
        <div class="alert alert-warning alert-dismissible">
             <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
             <h5><i class="icon fas fa-exclamation-triangle"></i> Alert!</h5>
             Anda harus login dulu!
         </div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LOGIN USER</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* === Reset & Base Styles === */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', Arial, sans-serif;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #070F2B 100%, #0d05ffff 50%);
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Animated Background Elements */
        body::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -250px;
            right: -250px;
            animation: float 6s ease-in-out infinite;
        }

        body::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            bottom: -200px;
            left: -200px;
            animation: float 8s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(20px); }
        }

        /* === Login Container === */
        .login-container {
            background-color: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px 35px;
            width: 100%;
            max-width: 420px;
            text-align: center;
            position: relative;
            z-index: 10;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header {
            margin-bottom: 35px;
        }

        .login-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #070F2B 70%, #FFC107 50%);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: white;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .login-container h2 {
            color: #333;
            font-size: 1.8em;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .login-subtitle {
            color: #888;
            font-size: 0.9em;
            font-weight: 300;
        }

        /* === Form Styles === */
        .input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
            font-size: 18px;
            z-index: 1;
        }

        .login-form input[type="text"],
        .login-form input[type="password"],
        .login-form select {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
            font-family: 'Poppins', Arial, sans-serif;
        }

        .login-form select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23667eea' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            padding-right: 40px;
        }

        .login-form input[type="text"]:focus,
        .login-form input[type="password"]:focus,
        .login-form select:focus {
            outline: none;
            border-color: #667eea;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .login-form input::placeholder {
            color: #aaa;
        }

        .login-form select option {
            padding: 10px;
        }

        .login-form button[type="submit"] {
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
            letter-spacing: 1px;
        }

        .login-form button[type="submit"]:hover {
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 10px 30px rgba(243, 156, 18, 0.5);
        }

        .login-form button[type="submit"]:active {
            transform: translateY(0);
        }

        /* === Divider === */
        .divider {
            display: flex;
            align-items: center;
            margin: 25px 0;
            color: #aaa;
            font-size: 0.85em;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e0e0e0;
        }

        .divider span {
            padding: 0 15px;
        }

        /* === Sign Up Link === */
        .signup-link {
            margin-top: 25px;
            font-size: 0.9em;
            color: #666;
        }

        .signup-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .signup-link a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        /* === Alert Styles === */
        .alert {
            width: 100%;
            max-width: 420px;
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 12px;
            text-align: left;
            font-size: 0.9em;
            position: relative;
            z-index: 10;
            animation: slideDown 0.3s ease-out;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert h5 {
            margin: 0 0 5px 0;
            font-size: 1em;
            font-weight: 600;
        }

        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
        }

        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
        }

        .alert-warning {
            color: #856404;
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
        }

        .alert-dismissible {
            padding-right: 3.5rem;
        }

        .alert-dismissible .close {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            color: inherit;
            background-color: transparent;
            border: 0;
            font-size: 1.3rem;
            line-height: 1;
            cursor: pointer;
            opacity: 0.6;
            transition: opacity 0.3s ease;
        }

        .alert-dismissible .close:hover {
            opacity: 1;
        }

        .alert .icon {
            display: inline-block;
            margin-right: 5px;
        }

        /* === Responsive === */
        @media (max-width: 480px) {
            .login-container {
                padding: 30px 25px;
            }

            .login-container h2 {
                font-size: 1.5em;
            }
        }

        /* === Forgot Password Style === */
        .forgot-password {
            text-align: right;
            margin-top: -15px;
            margin-bottom: 25px;
        }

        .forgot-password a {
            font-size: 0.85em;
            color: #888;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .forgot-password a:hover {
            color: #667eea;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <?= $errorMsg; ?>

    <div class="login-container">
        <div class="login-header">
            <div class="login-icon">👤</div>
            <h2>Selamat Datang!</h2>
            <p class="login-subtitle">Silakan login untuk melanjutkan</p>
        </div>

        <form class="login-form" action="view/cek_login.php" method="post">
            <div class="input-group">
                <span class="input-icon">👤</span>
                <input type="text" name="username" placeholder="Masukkan Username" required />
            </div>
            
            <div class="input-group">
                <span class="input-icon">🔒</span>
                <input type="password" name="password" placeholder="Masukkan Password" required />
            </div>

            <div class="forgot-password">
                <a href="lupa_password.php">Lupa Password?</a>
            </div>

            <div class="input-group">
                <span class="input-icon">👥</span>
                <select name="role" required>
                    <option value="" disabled selected>Pilih Role</option>
                    <option value="admin">Admin</option>
                    <option value="member">Member</option>
                </select>
            </div>
            
            <button type="submit">Login</button>
        </form>
        
        <div class="divider">
            <span>atau</span>
        </div>
        
        <div class="signup-link">
            Belum punya akun? <a href="daftar.php">Daftar di sini</a>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var closeButtons = document.querySelectorAll('.alert .close');
            closeButtons.forEach(function(button) {
                button.addEventListener('click', function() {
                    var alert = this.closest('.alert');
                    alert.style.animation = 'slideUp 0.3s ease-out';
                    setTimeout(function() {
                        alert.style.display = 'none';
                    }, 300);
                });
            });
        });
    </script>
</body>
</html>
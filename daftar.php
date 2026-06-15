<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Parfum Trevisi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* CSS tetap sama */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #070F2B 100%, #0d05ffff 50%); min-height: 100vh; display: flex; justify-content: center; align-items: center; position: relative; overflow: hidden; }
        body::before { content: ''; position: absolute; width: 500px; height: 500px; background: rgba(26, 58, 92, 0.3); border-radius: 50%; bottom: -250px; left: -250px; }
        body::after { content: ''; position: absolute; width: 400px; height: 400px; background: rgba(15, 40, 71, 0.4); border-radius: 50%; top: -200px; right: -200px; }
        .container { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); width: 90%; max-width: 450px; position: relative; z-index: 1; }
        .logo { width: 80px; height: 80px; background: linear-gradient(135deg, #4a5f7f 0%, #2d3e54 100%); border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; }
        h2 { text-align: center; color: #2d3e54; margin-bottom: 10px; font-size: 28px; }
        .subtitle { text-align: center; color: #888; margin-bottom: 30px; font-size: 14px; }
        .form-group { margin-bottom: 20px; position: relative; }
        .input-wrapper { position: relative; display: flex; align-items: center; background: #f5f7fa; border-radius: 10px; padding: 15px; transition: all 0.3s ease; }
        .input-wrapper:focus-within { background: #e8eef5; box-shadow: 0 0 0 2px rgba(74, 95, 127, 0.2); }
        .input-wrapper i { color: #4a5f7f; margin-right: 12px; font-size: 18px; }
        input { flex: 1; border: none; background: transparent; outline: none; font-size: 15px; color: #2d3e54; }
        .btn-login { width: 100%; padding: 15px; background: linear-gradient(90deg, #6b4e9b 0%, #d4873b 100%); border: none; border-radius: 10px; color: white; font-size: 16px; font-weight: 600; cursor: pointer; transition: transform 0.2s ease, box-shadow 0.2s ease; margin-top: 10px; }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(107, 78, 155, 0.4); }
        .divider { text-align: center; margin: 25px 0; color: #ccc; position: relative; }
        .divider::before, .divider::after { content: ''; position: absolute; top: 50%; width: 45%; height: 1px; background: #e0e0e0; }
        .divider::before { left: 0; } .divider::after { right: 0; }
        .register-link { text-align: center; color: #666; font-size: 14px; }
        .register-link a { color: #4a7ba7; text-decoration: none; font-weight: 600; }
        .alert { padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo"></div>
        <h2>Daftar Akun</h2>
        <p class="subtitle">Silakan isi formulir untuk mendaftar</p>

       <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $host = 'localhost';
            $dbname = 'db_parfum';
            $username = 'root';
            $password = '';

            try {
                $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $nama = htmlspecialchars($_POST['nama']);
                $no_telp = htmlspecialchars($_POST['no_telp']);
                $email = htmlspecialchars($_POST['email']);
                $username_input = htmlspecialchars($_POST['username']);
                $password_input = $_POST['password'];
                $confirm_password = $_POST['confirm_password'];

                if (empty($nama) || empty($no_telp) || empty($email) || empty($username_input) || empty($password_input) || empty($confirm_password)) {
                    echo '<div class="alert alert-error">Semua field harus diisi!</div>';
                } elseif ($password_input !== $confirm_password) {
                    echo '<div class="alert alert-error">Password dan konfirmasi password tidak cocok!</div>';
                } elseif (strlen($password_input) < 6) {
                    echo '<div class="alert alert-error">Password minimal 6 karakter!</div>';
                } else {
                    // Cek Username
                    $stmt = $conn->prepare("SELECT * FROM tb_user WHERE username = :username");
                    $stmt->execute(['username' => $username_input]);
                    
                    if ($stmt->rowCount() > 0) {
                        echo '<div class="alert alert-error">Username sudah terdaftar!</div>';
                    } else {
                        // Cek Email
                        $stmt_email = $conn->prepare("SELECT * FROM tb_user WHERE email = :email");
                        $stmt_email->execute(['email' => $email]);

                        if ($stmt_email->rowCount() > 0) {
                            echo '<div class="alert alert-error">Email sudah digunakan akun lain!</div>';
                        } else {
                            $hashed_password = md5($password_input); 
                            
                            $stmt = $conn->prepare("INSERT INTO tb_user (nama_user, username, password, role, no_telp, email) VALUES (:nama, :username, :password, 'member', :telp, :email)");
                            
                            $stmt->execute([
                                'nama'     => $nama,
                                'username' => $username_input,
                                'password' => $hashed_password,
                                'telp'     => $no_telp,
                                'email'    => $email
                            ]);
                            
                            echo '<div class="alert alert-success">Pendaftaran berhasil! Silakan <a href="login.php">login</a></div>';
                        }
                    } // Penutup else username
                } // Penutup else validasi input
            } catch(PDOException $e) {
                echo '<div class="alert alert-error">Error: ' . $e->getMessage() . '</div>';
            }
        }
        ?>

        <form method="POST" action="">
            <div class="form-group">
                <div class="input-wrapper">
                    <i class="fas fa-user"></i>
                    <input type="text" name="nama" placeholder="Nama Lengkap" required>
                </div>
            </div>

            <div class="form-group">
                <div class="input-wrapper">
                    <i class="fas fa-phone"></i>
                    <input type="number" name="no_telp" placeholder="Nomor Telepon" required>
                </div>
            </div>

            <div class="form-group">
                <div class="input-wrapper">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Alamat Email" required>
                </div>
            </div>

            <div class="form-group">
                <div class="input-wrapper">
                    <i class="fas fa-user-circle"></i>
                    <input type="text" name="username" placeholder="Username" required>
                </div>
            </div>

            <div class="form-group">
                <div class="input-wrapper">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
            </div>

            <div class="form-group">
                <div class="input-wrapper">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>
                </div>
            </div>

            <button type="submit" class="btn-login">DAFTAR</button>
        </form>

        <div class="divider">atau</div>

        <div class="register-link">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </div>
    </div>
</body>
</html>
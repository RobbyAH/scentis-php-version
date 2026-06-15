<?php
session_start();
require_once 'Config/Database.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login') {
    header("Location: login.php");
    exit;
}

$id_transaksi = $_GET['id'];
$query = mysqli_query($connection, "SELECT * FROM tb_transaksi WHERE id_transaksi = '$id_transaksi'");
$data = mysqli_fetch_assoc($query);

// Cegah akses jika transaksi bukan milik user ini
if ($data['id_user'] != $_SESSION['id_user']) {
    header("Location: index2.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Scentis</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { 
            --bg: #050021; 
            --card: #141E61; 
            --accent: #f39c12; 
            --text: #eee; 
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body { 
            font-family: 'Poppins', sans-serif; 
            background: var(--bg); 
            color: var(--text); 
            margin: 0; 
            padding: 40px 20px; 
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .container { 
            max-width: 600px; 
            width: 100%;
            margin: 0 auto; 
        }
        
        .card { 
            background: var(--card); 
            padding: 40px; 
            border-radius: 20px; 
            text-align: center; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.5); 
            border: 1px solid rgba(255,255,255,0.1); 
        }
        
        .icon-wallet {
            font-size: 60px;
            color: var(--accent);
            margin-bottom: 20px;
        }
        
        h2 {
            margin: 0 0 10px 0;
            font-size: 1.8rem;
            font-weight: 700;
        }
        
        .subtitle {
            opacity: 0.8;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }
        
        .total-amount { 
            font-size: 2.5rem; 
            color: var(--accent); 
            font-weight: 700; 
            margin: 20px 0; 
            word-break: break-word;
        }
        
        .bank-info { 
            background: rgba(255,255,255,0.05); 
            padding: 25px; 
            border-radius: 15px; 
            margin: 30px 0; 
            border: 1px dashed rgba(255,255,255,0.3); 
        }
        
        .bank-logo {
            height: 30px;
            margin-bottom: 15px;
            background: white;
            padding: 5px 10px;
            border-radius: 4px;
        }
        
        .bank-info h3 {
            margin: 0 0 5px 0;
            font-size: 1.5rem;
            letter-spacing: 2px;
        }
        
        .bank-info p {
            margin: 5px 0 0 0;
            opacity: 0.8;
            font-size: 0.9rem;
        }
        
        .form-section {
            margin-top: 30px;
        }
        
        .form-label {
            display: block;
            text-align: left;
            margin-bottom: 10px;
            font-weight: 600;
            font-size: 0.95rem;
        }
        
        .file-input { 
            margin-top: 10px; 
            width: 100%; 
            padding: 12px; 
            background: rgba(0,0,0,0.3); 
            border-radius: 10px; 
            border: 1px solid rgba(255,255,255,0.2); 
            color: white; 
            font-family: inherit;
            font-size: 0.9rem;
            cursor: pointer;
        }
        
        .file-input::-webkit-file-upload-button {
            background: var(--accent);
            color: var(--bg);
            border: none;
            padding: 8px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            margin-right: 10px;
        }
        
        .btn-upload { 
            background: linear-gradient(45deg, var(--accent), #e67e22);
            color: var(--bg); 
            padding: 16px 30px; 
            border: none; 
            border-radius: 12px; 
            font-weight: 700; 
            cursor: pointer; 
            width: 100%; 
            font-size: 1.1rem; 
            margin-top: 20px; 
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(243, 156, 18, 0.3);
        }
        
        .btn-upload:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(243, 156, 18, 0.5);
        }
        
        .link-later {
            margin-top: 25px;
            display: block;
        }
        
        .link-later a {
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }
        
        .link-later a:hover {
            color: var(--accent);
        }
        
        /* ========== RESPONSIVE DESIGN ========== */
        
        /* Tablet (max-width: 768px) */
        @media (max-width: 768px) {
            body {
                padding: 30px 20px;
            }
            
            .card {
                padding: 35px 25px;
            }
            
            .icon-wallet {
                font-size: 50px;
                margin-bottom: 15px;
            }
            
            h2 {
                font-size: 1.6rem;
            }
            
            .total-amount {
                font-size: 2.2rem;
                margin: 15px 0;
            }
            
            .bank-info {
                padding: 20px;
                margin: 25px 0;
            }
            
            .bank-logo {
                height: 28px;
                margin-bottom: 12px;
            }
            
            .bank-info h3 {
                font-size: 1.3rem;
            }
        }
        
        /* Mobile (max-width: 480px) */
        @media (max-width: 480px) {
            body {
                padding: 20px 15px;
            }
            
            .container {
                max-width: 100%;
            }
            
            .card {
                padding: 30px 20px;
                border-radius: 15px;
            }
            
            .icon-wallet {
                font-size: 45px;
                margin-bottom: 12px;
            }
            
            h2 {
                font-size: 1.4rem;
                margin-bottom: 8px;
            }
            
            .subtitle {
                font-size: 0.9rem;
                margin-bottom: 15px;
            }
            
            .total-amount {
                font-size: 1.8rem;
                margin: 15px 0;
            }
            
            .bank-info {
                padding: 18px 15px;
                margin: 20px 0;
                border-radius: 12px;
            }
            
            .bank-logo {
                height: 25px;
                margin-bottom: 10px;
                padding: 4px 8px;
            }
            
            .bank-info h3 {
                font-size: 1.2rem;
                letter-spacing: 1px;
            }
            
            .bank-info p {
                font-size: 0.85rem;
            }
            
            .form-section {
                margin-top: 25px;
            }
            
            .form-label {
                font-size: 0.9rem;
                margin-bottom: 8px;
            }
            
            .file-input {
                padding: 10px;
                font-size: 0.85rem;
                border-radius: 8px;
            }
            
            .file-input::-webkit-file-upload-button {
                padding: 6px 12px;
                font-size: 0.85rem;
                margin-right: 8px;
            }
            
            .btn-upload {
                padding: 14px 25px;
                font-size: 1rem;
                margin-top: 18px;
                border-radius: 10px;
            }
            
            .link-later {
                margin-top: 20px;
            }
            
            .link-later a {
                font-size: 0.85rem;
            }
        }
        
        /* Small Mobile (max-width: 360px) */
        @media (max-width: 360px) {
            body {
                padding: 15px 10px;
            }
            
            .card {
                padding: 25px 15px;
            }
            
            .icon-wallet {
                font-size: 40px;
            }
            
            h2 {
                font-size: 1.3rem;
            }
            
            .subtitle {
                font-size: 0.85rem;
            }
            
            .total-amount {
                font-size: 1.6rem;
                margin: 12px 0;
            }
            
            .bank-info {
                padding: 15px 12px;
                margin: 18px 0;
            }
            
            .bank-logo {
                height: 22px;
            }
            
            .bank-info h3 {
                font-size: 1.1rem;
            }
            
            .bank-info p {
                font-size: 0.8rem;
            }
            
            .file-input {
                padding: 8px;
                font-size: 0.8rem;
            }
            
            .file-input::-webkit-file-upload-button {
                padding: 5px 10px;
                font-size: 0.8rem;
            }
            
            .btn-upload {
                padding: 12px 20px;
                font-size: 0.95rem;
            }
            
            .link-later a {
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <span class="material-icons icon-wallet">account_balance_wallet</span>
        <h2>Selesaikan Pembayaran</h2>
        <p class="subtitle">Silakan transfer sesuai nominal di bawah ini:</p>
        
        <div class="total-amount">IDR <?= number_format($data['total_bayar']) ?></div>
        
        <div class="bank-info">
            <img src="https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg" alt="BCA" class="bank-logo">
            <h3>123-456-7890</h3>
            <p>a.n. SCENTIS OFFICIAL</p>
        </div>

        <form action="proses_upload.php" method="POST" enctype="multipart/form-data" class="form-section">
            <input type="hidden" name="id_transaksi" value="<?= $id_transaksi ?>">
            
            <label class="form-label">Upload Bukti Transfer</label>
            <input type="file" name="bukti" class="file-input" required accept="image/*">
            
            <button type="submit" class="btn-upload">Kirim Bukti Pembayaran</button>
        </form>
        
        <div class="link-later">
            <a href="profile.php">Bayar Nanti (Masuk ke Riwayat Pesanan)</a>
        </div>
    </div>
</div>

</body>
</html>
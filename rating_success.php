<?php
session_start();

if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login') {
    header('Location: login.php');
    exit;
}

$order_id = $_GET['order_id'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terima Kasih - SCENTIS</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-color: #EEEEEE;
            --secondary-color: #0F044C;
            --accent-color: #f39c12;
            --bg-light: #0F044C;
            --white: #141E61;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: var(--bg-light);
            color: var(--primary-color);
            min-height: 100vh;
            padding: 2rem 5%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .success-container {
            max-width: 600px;
            background: var(--white);
            padding: 3rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
        }

        .success-icon {
            font-size: 5rem;
            animation: bounce 1s ease;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 2rem;
            color: var(--accent-color);
            margin: 1.5rem 0;
        }

        p {
            font-size: 1.1rem;
            opacity: 0.8;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .btn-group {
            display: flex;
            gap: 1rem;
        }

        .btn {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            color: var(--primary-color);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(243, 156, 18, 0.4);
        }

        .btn-secondary {
            background: rgba(238, 238, 238, 0.1);
            color: var(--primary-color);
            border: 2px solid rgba(238, 238, 238, 0.3);
        }

        .btn-secondary:hover {
            background: rgba(238, 238, 238, 0.2);
        }

        @media (max-width: 768px) {
            .success-container {
                padding: 2rem;
            }

            h1 {
                font-size: 1.5rem;
            }

            .btn-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">🎉</div>
        <h1>Terima Kasih atas Penilaian Anda!</h1>
        <p>
            Ulasan Anda sangat berarti bagi kami dan membantu pelanggan lain dalam membuat keputusan pembelian.
            Kami berharap Anda menikmati produk SCENTIS!
        </p>

        <div class="btn-group">
            <a href="index2.php#products" class="btn btn-primary">🛍️ Belanja Lagi</a>
            <a href="orders.php" class="btn btn-secondary">📦 Lihat Pesanan</a>
        </div>
    </div>
</body>
</html>
<?php
session_start();
require_once 'Config/Database.php';

// Cek login
if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login') {
    header('Location: login.php');
    exit;
}

$id_user = $_SESSION['id_user'];

// Query untuk mengambil produk yang HANYA ada di daftar favorit user
$query = "SELECT tb_parfum.* FROM tb_parfum 
          JOIN tb_favorit ON tb_parfum.id_parfum = tb_favorit.id_parfum 
          WHERE tb_favorit.id_user = '$id_user' 
          ORDER BY tb_favorit.created_at DESC";

$result = mysqli_query($connection, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist - SCENTIS</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body { 
            background-color: #050021; 
            color: #eee; 
            font-family: 'Poppins', sans-serif; 
            padding: 0;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Back Button Section */
        .btn-back-container {
            padding: 30px 0 20px 0;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #141E61, #050021);
            color: #f39c12;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: 600;
            border: 1px solid #f39c12;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .btn-back:hover {
            background: #f39c12;
            color: #050021;
            transform: translateX(-5px);
            box-shadow: 0 8px 20px rgba(243, 156, 18, 0.4);
        }

        .btn-back .material-icons {
            font-size: 20px;
        }
        
        /* Page Title */
        h1 { 
            text-align: center; 
            color: #f39c12; 
            margin: 20px 0 40px 0;
            font-size: 2.5rem;
            font-weight: 700;
        }
        
        /* Product Grid */
        .grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); 
            gap: 25px;
            padding-bottom: 50px;
        }
        
        .product-card { 
            background: #141E61; 
            padding: 25px; 
            border-radius: 20px; 
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,0.05);
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(243, 156, 18, 0.2);
            border-color: rgba(243, 156, 18, 0.3);
        }
        
        .product-card img { 
            width: 100%; 
            border-radius: 15px; 
            height: 250px; 
            object-fit: cover;
            margin-bottom: 15px;
            border: 2px solid rgba(243, 156, 18, 0.2);
        }
        
        .product-card h3 {
            margin: 15px 0 10px 0;
            font-size: 1.2rem;
            font-weight: 600;
            color: #fff;
        }
        
        .product-card p {
            color: #f39c12;
            font-size: 1.3rem;
            font-weight: 700;
            margin: 10px 0 15px 0;
        }
        
        .btn-detail {
            display: inline-block;
            color: #f39c12;
            text-decoration: none;
            padding: 10px 20px;
            border: 2px solid #f39c12;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .btn-detail:hover {
            background: #f39c12;
            color: #050021;
            transform: scale(1.05);
        }
        
        /* Empty State */
        .empty { 
            text-align: center; 
            padding: 100px 20px; 
            grid-column: 1/-1;
        }
        
        .empty-icon {
            font-size: 80px;
            color: rgba(243, 156, 18, 0.3);
            margin-bottom: 20px;
        }
        
        .empty p {
            font-size: 1.2rem;
            opacity: 0.7;
            margin-bottom: 20px;
        }
        
        .empty a {
            display: inline-block;
            color: #fff;
            background: #f39c12;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .empty a:hover {
            background: #e67e22;
            transform: scale(1.05);
        }
        
        /* ========== RESPONSIVE DESIGN ========== */
        
        /* Tablet Large (max-width: 1200px) */
        @media (max-width: 1200px) {
            .grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 20px;
            }
        }
        
        /* Tablet (max-width: 1024px) */
        @media (max-width: 1024px) {
            .container {
                padding: 0 20px;
            }
            
            h1 {
                font-size: 2.2rem;
                margin: 15px 0 30px 0;
            }
            
            .grid {
                grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
                gap: 18px;
            }
            
            .product-card {
                padding: 20px;
            }
            
            .product-card img {
                height: 220px;
            }
        }
        
        /* Tablet Portrait (max-width: 768px) */
        @media (max-width: 768px) {
            .container {
                padding: 0 15px;
            }
            
            .btn-back-container {
                padding: 20px 0 15px 0;
            }
            
            .btn-back {
                padding: 10px 20px;
                font-size: 0.9rem;
                gap: 8px;
            }
            
            .btn-back .material-icons {
                font-size: 18px;
            }
            
            h1 {
                font-size: 2rem;
                margin: 15px 0 25px 0;
            }
            
            .grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
                padding-bottom: 40px;
            }
            
            .product-card {
                padding: 15px;
            }
            
            .product-card img {
                height: 180px;
                border-radius: 12px;
            }
            
            .product-card h3 {
                font-size: 1rem;
                margin: 10px 0 8px 0;
            }
            
            .product-card p {
                font-size: 1.1rem;
                margin: 8px 0 12px 0;
            }
            
            .btn-detail {
                padding: 8px 16px;
                font-size: 0.85rem;
            }
            
            .empty {
                padding: 80px 20px;
            }
            
            .empty-icon {
                font-size: 60px;
            }
            
            .empty p {
                font-size: 1rem;
            }
        }
        
        /* Mobile (max-width: 640px) */
        @media (max-width: 640px) {
            .container {
                padding: 0 12px;
            }
            
            .btn-back-container {
                padding: 15px 0 10px 0;
            }
            
            .btn-back {
                padding: 8px 16px;
                font-size: 0.85rem;
                gap: 6px;
            }
            
            .btn-back .material-icons {
                font-size: 16px;
            }
            
            h1 {
                font-size: 1.8rem;
                margin: 10px 0 20px 0;
            }
            
            .grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
                padding-bottom: 30px;
            }
            
            .product-card {
                padding: 12px;
                border-radius: 15px;
            }
            
            .product-card img {
                height: 150px;
                border-radius: 10px;
                margin-bottom: 10px;
            }
            
            .product-card h3 {
                font-size: 0.9rem;
                margin: 8px 0 6px 0;
            }
            
            .product-card p {
                font-size: 1rem;
                margin: 6px 0 10px 0;
            }
            
            .btn-detail {
                padding: 6px 12px;
                font-size: 0.8rem;
                margin-top: 8px;
            }
            
            .empty {
                padding: 60px 15px;
            }
            
            .empty-icon {
                font-size: 50px;
                margin-bottom: 15px;
            }
            
            .empty p {
                font-size: 0.95rem;
                margin-bottom: 15px;
            }
            
            .empty a {
                padding: 10px 25px;
                font-size: 0.9rem;
            }
        }
        
        /* Small Mobile (max-width: 480px) */
        @media (max-width: 480px) {
            .container {
                padding: 0 10px;
            }
            
            .btn-back {
                padding: 8px 14px;
                font-size: 0.8rem;
            }
            
            h1 {
                font-size: 1.6rem;
                margin: 10px 0 18px 0;
            }
            
            .grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }
            
            .product-card {
                padding: 10px;
            }
            
            .product-card img {
                height: 130px;
            }
            
            .product-card h3 {
                font-size: 0.85rem;
                margin: 6px 0 5px 0;
            }
            
            .product-card p {
                font-size: 0.95rem;
                margin: 5px 0 8px 0;
            }
            
            .btn-detail {
                padding: 6px 10px;
                font-size: 0.75rem;
            }
        }
        
        /* Extra Small Mobile (max-width: 360px) */
        @media (max-width: 360px) {
            h1 {
                font-size: 1.4rem;
            }
            
            .grid {
                gap: 8px;
            }
            
            .product-card {
                padding: 8px;
            }
            
            .product-card img {
                height: 120px;
                border-radius: 8px;
            }
            
            .product-card h3 {
                font-size: 0.8rem;
            }
            
            .product-card p {
                font-size: 0.9rem;
            }
            
            .btn-detail {
                padding: 5px 10px;
                font-size: 0.7rem;
            }
            
            .empty-icon {
                font-size: 40px;
            }
            
            .empty p {
                font-size: 0.85rem;
            }
            
            .empty a {
                padding: 8px 20px;
                font-size: 0.85rem;
            }
        }
        
        /* Single Column for Very Small Screens */
        @media (max-width: 320px) {
            .grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            
            .product-card img {
                height: 180px;
            }
            
            .product-card h3 {
                font-size: 0.95rem;
            }
            
            .product-card p {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="btn-back-container">
            <a href="index2.php" class="btn-back">
                <span class="material-icons">arrow_back</span>
                Kembali Belanja
            </a>
        </div>
        
        <h1>❤️ MY WISHLIST</h1>

        <div class="grid">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="product-card">
                        <img src="assets/img/parfum/<?= $row['gambar']; ?>" alt="<?= $row['nama_parfum']; ?>" onerror="this.src='images/default.jpg'">
                        <h3><?= $row['nama_parfum']; ?></h3>
                        <p>IDR <?= number_format($row['harga_jual'], 0, ',', '.'); ?></p>
                        <a href="detail_produk.php?id=<?= $row['id_parfum']; ?>" class="btn-detail">View Detail</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty">
                    <div class="empty-icon">
                        <span class="material-icons" style="font-size: inherit;">favorite_border</span>
                    </div>
                    <p>Belum ada produk favorit. Mulailah menyukai produk kami!</p>
                    <a href="index2.php">Mulai Belanja</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
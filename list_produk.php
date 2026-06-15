<?php
session_start();
// 1. Koneksi database
include "config/Database.php";

// Inisialisasi keranjang
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Proses tambah ke keranjang (Add to Cart)
if (isset($_POST['add_to_cart']) && isset($_SESSION['status']) && $_SESSION['status'] == 'login') {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];

    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $product_id) {
            $item['quantity']++;
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $product_id,
            'name' => $product_name,
            'price' => $product_price,
            'image' => $product_image,
            'quantity' => 1
        ];
    }
    header('Location: index2.php#products');
    exit;
}

// 2. Ambil data parfum dari database
$query_parfum = mysqli_query($connection, "SELECT * FROM tb_parfum WHERE status = 'aktif' ORDER BY id_parfum DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scentis - Katalog Parfum</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* CSS UNTUK MENIRU DESAIN GAMBAR */
        :root {
            --bg-dark: #0a1128;
            --card-navy: #141E61;
            --accent-orange: #f39c12;
            --text-white: #ffffff;
            --text-gray: #bdc3c7;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-white);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 8%;
            background: rgba(10, 17, 40, 0.95);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid #2c3e5f;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: var(--accent-orange);
            letter-spacing: 2px;
        }

        .products {
            padding: 100px 8% 50px;
        }

        .products-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        /* CARD STYLE SESUAI GAMBAR */
        .product {
            background: var(--card-navy);
            border-radius: 15px;
            overflow: hidden;
            transition: 0.3s;
            display: flex;
            flex-direction: column;
        }

        .product:hover {
            transform: translateY(-5px);
        }

        .product-image {
            width: 100%;
            height: 350px;
            /* Tinggi box gambar sesuai referensi */
            background: #050021;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-info {
            padding: 25px;
        }

        .product-category {
            font-size: 13px;
            color: var(--accent-orange);
            text-transform: uppercase;
            font-weight: bold;
            display: block;
            margin-bottom: 15px;
        }

        .product-info h3 {
            font-size: 22px;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .product-details {
            display: flex;
            gap: 15px;
            color: var(--text-gray);
            font-size: 15px;
            margin-bottom: 20px;
        }

        .product-price {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        /* BUTTON STYLE SESUAI GAMBAR */
        .add-to-cart {
            width: 100%;
            padding: 14px;
            background: var(--accent-orange);
            color: white;
            border: none;
            border-radius: 12px;
            /* Melengkung sesuai gambar */
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: 0.2s;
        }

        .add-to-cart:hover {
            background: #e67e22;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: var(--card-navy);
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            border: 1px solid var(--accent-orange);
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="logo">SCENTIS</div>
        <div class="nav-icons">
            <a href="cart.php" style="color:white; text-decoration:none;"><i class="fas fa-shopping-cart"></i>
                (<?= count($_SESSION['cart']) ?>)</a>
        </div>
    </nav>

    <section id="products" class="products">
        <div class="products-container">
            <?php
            while ($row = mysqli_fetch_assoc($query_parfum)):
                // Tentukan folder gambar
                $img_path = !empty($row['gambar']) ? "assets/img/parfum/" . $row['gambar'] : "assets/img/parfum/default.png";
                ?>
                <div class="product">
                    <div class="product-image">
                        <img src="<?= $img_path; ?>" alt="<?= $row['nama_parfum']; ?>">
                    </div>
                    <div class="product-info">
                        <span class="product-category"><?= $row['kategori']; ?></span>
                        <h3><?= $row['nama_parfum']; ?></h3>

                        <div class="product-details">
                            <span><i class="fas fa-flask"></i> <?= $row['volume']; ?>ml</span>
                            <span><i class="fas fa-wind"></i> <?= $row['aroma']; ?></span>
                        </div>

                        <p class="product-price">Rp <?= number_format($row['harga_jual'], 0, ',', '.'); ?></p>

                        <form method="POST" onsubmit="return checkLogin(event)">
                            <input type="hidden" name="product_id" value="<?= $row['id_parfum']; ?>">
                            <input type="hidden" name="product_name" value="<?= $row['nama_parfum']; ?>">
                            <input type="hidden" name="product_price" value="<?= $row['harga_jual']; ?>">
                            <input type="hidden" name="product_image" value="<?= $img_path; ?>">
                            <button type="submit" name="add_to_cart" class="add-to-cart">
                                <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <div id="loginModal" class="modal">
        <div class="modal-content">
            <h3>Belum Login</h3>
            <p style="margin: 15px 0;">Silakan login untuk belanja.</p>
            <a href="login.php"
                style="background:var(--accent-orange); color:white; padding:10px 20px; border-radius:30px; text-decoration:none; font-weight:bold;">Login
                Sekarang</a>
            <button onclick="closeModal()"
                style="background:none; border:none; color:white; cursor:pointer; margin-left:15px;">Batal</button>
        </div>
    </div>

    <script>
        function checkLogin(event) {
            <?php if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login'): ?>
                event.preventDefault();
                document.getElementById('loginModal').classList.add('active');
                return false;
            <?php endif; ?>
            return true;
        }
        function closeModal() { document.getElementById('loginModal').classList.remove('active'); }
    </script>
</body>

</html>
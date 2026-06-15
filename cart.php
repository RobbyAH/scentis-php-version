<?php
session_start();

// Cek Login
if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login') {
    header('Location: login.php?pesan=notlogin');
    exit;
}

// Proses hapus item
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $remove_id) {
            unset($_SESSION['cart'][$key]);
            $_SESSION['cart'] = array_values($_SESSION['cart']); 
            break;
        }
    }
    header('Location: cart.php');
    exit;
}

// Proses update quantity
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $id => $qty) {
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $id) {
                $item['quantity'] = max(1, intval($qty)); 
                break;
            }
        }
    }
    header('Location: cart.php');
    exit;
}

// Proses clear cart
if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    header('Location: cart.php');
    exit;
}

// Hitung total
$total_belanja = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total_belanja += $item['price'] * $item['quantity'];
    }
}

// Biaya Tambahan
$ongkir = 20000; // Disamakan dengan checkout.php (sebelumnya 15rb, di checkout 20rb)
$grand_total = $total_belanja + $ongkir;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - SCENTIS</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* === RESET & VARIABLES === */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        :root {
            --bg: #050021;
            --card-bg: #141E61;
            --glass: rgba(255, 255, 255, 0.05);
            --accent: #f39c12;
            --text: #EEEEEE;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            padding-bottom: 2rem;
        }

        /* === NAVBAR === */
        .navbar {
            padding: 1.5rem 5%;
            display: flex; justify-content: space-between; align-items: center;
            background: rgba(20, 30, 97, 0.98);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 2rem;
        }
        .logo-text { font-family: 'Poppins'; font-weight: 700; font-size: 1.5rem; color: #fff; }
        .back-btn {
            display: flex; align-items: center; gap: 8px;
            color: var(--accent); text-decoration: none; font-weight: 600;
            border: 1px solid var(--accent); padding: 8px 20px; border-radius: 50px;
            transition: 0.3s;
        }
        .back-btn:hover { background: var(--accent); color: var(--bg); }

        /* === LAYOUT === */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 5%; }
        
        .cart-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            align-items: start;
        }

        /* === CART ITEMS === */
        .cart-card {
            background: var(--glass);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 15px;
            padding: 20px;
            display: flex; gap: 20px;
            align-items: center;
            margin-bottom: 15px;
            transition: 0.3s;
        }
        .cart-card:hover { transform: translateY(-3px); background: rgba(255,255,255,0.08); }

        .item-img {
            width: 100px; height: 100px;
            border-radius: 10px;
            object-fit: cover;
            background: #fff;
        }

        .item-info { flex: 1; }
        .item-name { font-family: 'Poppins'; font-size: 1.2rem; font-weight: 600; margin-bottom: 5px; }
        .item-cat { font-size: 0.85rem; color: #aaa; text-transform: uppercase; margin-bottom: 5px; }
        .item-price { color: var(--accent); font-weight: 600; font-size: 1.1rem; }

        /* === QTY CONTROL === */
        .qty-group {
            display: flex; align-items: center; gap: 10px;
            background: rgba(255,255,255,0.1);
            padding: 5px 10px; border-radius: 50px;
            width: fit-content;
        }
        .qty-btn {
            background: none; border: none; color: white;
            font-size: 1.2rem; cursor: pointer; display: flex;
        }
        .qty-input {
            width: 30px; background: none; border: none;
            color: white; text-align: center; font-weight: bold;
        }
        .remove-btn {
            color: #e74c3c; background: none; border: none;
            cursor: pointer; display: flex; align-items: center; justify-content: center;
            padding: 10px; border-radius: 50%; transition: 0.3s;
        }
        .remove-btn:hover { background: rgba(231, 76, 60, 0.2); }

        /* === ACTION BUTTONS === */
        .cart-actions { margin-top: 20px; display: flex; gap: 15px; }
        .btn-update, .btn-clear {
            padding: 12px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; transition: 0.3s;
            display: flex; align-items: center; gap: 8px;
        }
        .btn-update { background: var(--card-bg); color: var(--text); border: 1px solid rgba(255,255,255,0.2); }
        .btn-update:hover { background: rgba(255,255,255,0.1); }
        .btn-clear { background: rgba(231, 76, 60, 0.2); color: #e74c3c; }
        .btn-clear:hover { background: #e74c3c; color: white; }

        /* === SUMMARY CARD === */
        .summary-card {
            background: var(--card-bg);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 25px; border-radius: 15px;
            position: sticky; top: 100px;
        }
        .summary-title { font-family: 'Poppins'; font-size: 1.3rem; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .row { display: flex; justify-content: space-between; margin-bottom: 15px; color: #ccc; }
        .row.total { color: var(--accent); font-weight: bold; font-size: 1.3rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px; margin-top: 10px; }
        
        .checkout-btn {
            display: block; width: 100%; text-align: center;
            background: linear-gradient(135deg, var(--accent), #e67e22);
            color: #050021; padding: 15px; border-radius: 50px;
            font-weight: bold; text-decoration: none; margin-top: 20px;
            box-shadow: 0 5px 20px rgba(243, 156, 18, 0.4);
            transition: 0.3s;
        }
        .checkout-btn:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(243, 156, 18, 0.6); }

        /* === EMPTY STATE === */
        .empty-state { text-align: center; padding: 5rem 2rem; background: var(--glass); border-radius: 20px; }
        .empty-icon { font-size: 5rem; color: #555; margin-bottom: 20px; }
        .btn-shop { display: inline-block; padding: 10px 30px; background: var(--accent); color: white; text-decoration: none; border-radius: 50px; font-weight: bold; margin-top: 20px; }

        @media (max-width: 768px) {
            .cart-grid { grid-template-columns: 1fr; }
            .cart-card { flex-direction: column; text-align: center; }
            .cart-actions { flex-direction: column; }
            .qty-group { margin: 10px auto; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo-text">🛒 Keranjang</div>
    <a href="index2.php" class="back-btn"><span class="material-icons">arrow_back</span> Lanjut Belanja</a>
</nav>

<div class="container">
    <?php if (empty($_SESSION['cart'])): ?>
        <div class="empty-state">
            <div class="empty-icon"><span class="material-icons" style="font-size: 5rem;">production_quantity_limits</span></div>
            <h2>Keranjang Masih Kosong</h2>
            <p>Sepertinya kamu belum memilih parfum favoritmu.</p>
            <a href="index2.php#products" class="btn-shop">Mulai Belanja</a>
        </div>
    <?php else: ?>
        <form method="POST" action="">
            <div class="cart-grid">
                
                <div>
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                        <div class="cart-card">
                            <img src="<?php echo $item['image']; ?>" class="item-img" onerror="this.src='images/default-perfume.jpg'">
                            
                            <div class="item-info">
                                <div class="item-cat"><?php echo htmlspecialchars($item['type']); ?></div>
                                <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                <div class="item-price">IDR <?php echo number_format($item['price'], 0, ',', '.'); ?></div>
                            </div>

                            <div class="qty-group">
                                <button type="button" class="qty-btn" onclick="updateQty(<?php echo $item['id']; ?>, -1)">-</button>
                                <input type="number" id="qty-<?php echo $item['id']; ?>" name="quantity[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" class="qty-input" readonly>
                                <button type="button" class="qty-btn" onclick="updateQty(<?php echo $item['id']; ?>, 1)">+</button>
                            </div>

                            <a href="?remove=<?php echo $item['id']; ?>" class="remove-btn" onclick="return confirm('Hapus item ini?')">
                                <span class="material-icons">delete</span>
                            </a>
                        </div>
                    <?php endforeach; ?>

                    <div class="cart-actions">
                        <button type="submit" name="update_cart" class="btn-update">
                            <span class="material-icons">sync</span> Update Keranjang
                        </button>
                        <a href="?clear=1" class="btn-clear" onclick="return confirm('Yakin kosongkan keranjang?')">
                            <span class="material-icons">delete_sweep</span> Kosongkan
                        </a>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-title">Ringkasan Pesanan</div>
                    <div class="row">
                        <span>Subtotal Produk</span>
                        <span>IDR <?php echo number_format($total_belanja, 0, ',', '.'); ?></span>
                    </div>
                    <div class="row">
                        <span>Biaya Pengiriman</span>
                        <span>IDR <?php echo number_format($ongkir, 0, ',', '.'); ?></span>
                    </div>
                    <div class="row total">
                        <span>Total Bayar</span>
                        <span>IDR <?php echo number_format($grand_total, 0, ',', '.'); ?></span>
                    </div>
                    
                    <a href="checkout.php" class="checkout-btn">
                        <span class="material-icons" style="vertical-align: middle;">payment</span> Checkout Sekarang
                    </a>
                </div>

            </div>
        </form>
    <?php endif; ?>
</div>

<script>
function updateQty(id, change) {
    const input = document.getElementById('qty-' + id);
    let val = parseInt(input.value);
    
    val += change;
    if (val < 1) val = 1;
    
    input.value = val;
}
</script>

</body>
</html>
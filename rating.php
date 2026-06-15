<?php
session_start();

if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login') {
    header('Location: login.php');
    exit;
}

$order_id = $_GET['order_id'] ?? '';
$order = null;
$current_username = $_SESSION['username'];

if ($order_id && isset($_SESSION['orders'])) {
    foreach ($_SESSION['orders'] as $o) {
        // Pastikan order milik user yang login dan statusnya delivered
        if ($o['order_id'] == $order_id && 
            $o['status'] == 'delivered' && 
            $o['user'] == $current_username) {
            $order = $o;
            break;
        }
    }
}

if (!$order) {
    header('Location: orders.php');
    exit;
}

// Proses submit rating
if (isset($_POST['submit_rating'])) {
    $ratings = $_POST['rating'] ?? [];
    $reviews = $_POST['review'] ?? [];
    
    // Simpan rating ke session
    if (!isset($_SESSION['ratings'])) {
        $_SESSION['ratings'] = [];
    }
    
    foreach ($order['items'] as $item) {
        $product_id = $item['id'];
        if (isset($ratings[$product_id])) {
            $_SESSION['ratings'][] = [
                'order_id' => $order_id,
                'product_id' => $product_id,
                'product_name' => $item['name'],
                'user' => $_SESSION['username'],
                'rating' => $ratings[$product_id],
                'review' => $reviews[$product_id] ?? '',
                'date' => date('Y-m-d H:i:s')
            ];
        }
    }
    
    // Update order status
    foreach ($_SESSION['orders'] as &$o) {
        if ($o['order_id'] == $order_id) {
            $o['rated'] = true;
            break;
        }
    }
    
    header('Location: rating_success.php?order_id=' . $order_id);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beri Penilaian - SCENTIS</title>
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
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 3rem;
        }

        h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .subtitle {
            opacity: 0.7;
            font-size: 1.1rem;
        }

        .rating-container {
            background: var(--white);
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
        }

        .product-rating {
            margin-bottom: 2.5rem;
            padding-bottom: 2.5rem;
            border-bottom: 2px solid rgba(238, 238, 238, 0.2);
        }

        .product-rating:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .product-info {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .product-img {
            width: 100px;
            height: 100px;
            border-radius: 10px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-details h3 {
            font-family: 'Poppins', sans-serif;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .product-details p {
            opacity: 0.7;
        }

        .star-rating {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            align-items: center;
        }

        .star-rating label {
            opacity: 0.7;
            font-weight: 600;
            min-width: 120px;
        }

        .stars {
            display: flex;
            gap: 0.3rem;
        }

        .star {
            font-size: 2rem;
            cursor: pointer;
            transition: all 0.2s ease;
            opacity: 0.3;
        }

        .star:hover,
        .star.active {
            opacity: 1;
            transform: scale(1.2);
        }

        .review-input {
            margin-bottom: 1rem;
        }

        .review-input label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            opacity: 0.9;
        }

        .review-input textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid rgba(238, 238, 238, 0.3);
            background: rgba(238, 238, 238, 0.05);
            color: var(--primary-color);
            border-radius: 8px;
            font-size: 1rem;
            font-family: 'Roboto', sans-serif;
            resize: vertical;
            min-height: 100px;
        }

        .review-input textarea:focus {
            outline: none;
            border-color: var(--accent-color);
            background: rgba(238, 238, 238, 0.1);
        }

        .btn-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            color: var(--primary-color);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(243, 156, 18, 0.4);
        }

        .btn-skip {
            background: rgba(238, 238, 238, 0.1);
            color: var(--primary-color);
            border: 2px solid rgba(238, 238, 238, 0.3);
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-skip:hover {
            background: rgba(238, 238, 238, 0.2);
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 1.8rem;
            }

            .rating-container {
                padding: 1.5rem;
            }

            .product-info {
                flex-direction: column;
            }

            .star-rating {
                flex-direction: column;
                align-items: flex-start;
            }

            .btn-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>⭐ Beri Penilaian</h1>
            <p class="subtitle">Bagaimana pengalaman Anda dengan produk kami?</p>
        </div>

        <div class="rating-container">
            <form method="POST" action="" id="ratingForm">
                <?php foreach ($order['items'] as $item): 
                    // Handle image path
                    $image_path = '';
                    if (isset($item['image'])) {
                        if (strpos($item['image'], 'images/') !== false) {
                            $image_path = $item['image'];
                        } else {
                            $image_path = 'images/' . $item['image'];
                        }
                    } else {
                        $image_path = 'images/parfum-' . $item['id'] . '.jpg';
                    }
                ?>
                    <div class="product-rating">
                        <div class="product-info">
                            <div class="product-img">
                                <img src="<?php echo $image_path; ?>" 
                                     alt="<?php echo htmlspecialchars($item['name']); ?>"
                                     onerror="this.src='images/parfum-1.jpg'">
                            </div>
                            <div class="product-details">
                                <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                <p><?php echo htmlspecialchars($item['type']); ?></p>
                            </div>
                        </div>

                        <div class="star-rating">
                            <label>Penilaian:</label>
                            <div class="stars" data-product="<?php echo $item['id']; ?>">
                                <span class="star" data-rating="1">⭐</span>
                                <span class="star" data-rating="2">⭐</span>
                                <span class="star" data-rating="3">⭐</span>
                                <span class="star" data-rating="4">⭐</span>
                                <span class="star" data-rating="5">⭐</span>
                            </div>
                            <input type="hidden" name="rating[<?php echo $item['id']; ?>]" value="" required>
                        </div>

                        <div class="review-input">
                            <label>Ulasan (opsional):</label>
                            <textarea name="review[<?php echo $item['id']; ?>]" placeholder="Ceritakan pengalaman Anda dengan produk ini..."></textarea>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="btn-group">
                    <button type="submit" name="submit_rating" class="btn btn-submit">
                        ✓ Kirim Penilaian
                    </button>
                    <a href="orders.php" class="btn btn-skip">Lewati</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Star rating functionality
        document.querySelectorAll('.stars').forEach(starsContainer => {
            const stars = starsContainer.querySelectorAll('.star');
            const productId = starsContainer.dataset.product;
            const input = document.querySelector(`input[name="rating[${productId}]"]`);
            
            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const rating = this.dataset.rating;
                    input.value = rating;
                    
                    // Update visual
                    stars.forEach(s => {
                        if (s.dataset.rating <= rating) {
                            s.classList.add('active');
                        } else {
                            s.classList.remove('active');
                        }
                    });
                });
                
                star.addEventListener('mouseover', function() {
                    const rating = this.dataset.rating;
                    stars.forEach(s => {
                        if (s.dataset.rating <= rating) {
                            s.style.opacity = '1';
                        } else {
                            s.style.opacity = '0.3';
                        }
                    });
                });
            });
            
            starsContainer.addEventListener('mouseleave', function() {
                const currentRating = input.value;
                stars.forEach(s => {
                    if (currentRating && s.dataset.rating <= currentRating) {
                        s.style.opacity = '1';
                    } else {
                        s.style.opacity = '0.3';
                    }
                });
            });
        });

        // Form validation
        document.getElementById('ratingForm').addEventListener('submit', function(e) {
            const ratings = document.querySelectorAll('input[name^="rating"]');
            let hasError = false;
            
            ratings.forEach(rating => {
                if (!rating.value) {
                    hasError = true;
                }
            });
            
            if (hasError) {
                e.preventDefault();
                alert('Mohon berikan penilaian untuk semua produk!');
            }
        });
    </script>
</body>
</html>
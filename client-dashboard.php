<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: landing.php');
    exit();
}

$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];

// Fetch active products
$sql = "SELECT * FROM products WHERE archived = 0 ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - JCBelle Bakery</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Quicksand:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --pink-light: #FFE5E5;
            --pink-medium: #FFB6C1;
            --pink-dark: #FF91A4;
            --pink-accent: #FF6B9D;
            --white: #FFFFFF;
            --text-dark: #5D3A3A;
            --text-light: #8B6B6B;
        }

        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(135deg, #FFE5E5 0%, #FFF0F5 50%, #FFE5E5 100%);
            min-height: 100vh;
            color: var(--text-dark);
        }

        /* Navigation */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            padding: 1.5rem 0;
            box-shadow: 0 4px 20px rgba(255, 107, 157, 0.15);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1600px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--pink-accent);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logo::before {
            content: '🧁';
            font-size: 2rem;
        }

        .nav-right {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .user-info {
            background: white;
            padding: 0.7rem 1.5rem;
            border-radius: 50px;
            border: 2px solid var(--pink-medium);
        }

        .user-name {
            color: var(--pink-accent);
            font-weight: 700;
        }

        .nav-btn {
            padding: 0.7rem 1.8rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            font-family: 'Quicksand', sans-serif;
        }

        .btn-home {
            background: white;
            color: var(--pink-accent);
            border: 2px solid var(--pink-accent);
        }

        .btn-home:hover {
            background: var(--pink-accent);
            color: white;
            transform: translateY(-2px);
        }

        .btn-logout {
            background: var(--text-light);
            color: white;
        }

        .btn-logout:hover {
            background: var(--text-dark);
            transform: translateY(-2px);
        }

        /* Dashboard Container */
        .dashboard-container {
            max-width: 1600px;
            margin: 2rem auto;
            padding: 0 2rem 4rem;
        }

        .dashboard-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 3rem;
            border-radius: 30px;
            margin-bottom: 3rem;
            box-shadow: 0 10px 40px rgba(255, 107, 157, 0.15);
            border: 3px solid rgba(255, 182, 193, 0.3);
            text-align: center;
        }

        .dashboard-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            color: var(--pink-accent);
            margin-bottom: 1rem;
        }

        .dashboard-header p {
            font-size: 1.2rem;
            color: var(--text-light);
        }

        .welcome-banner {
            background: linear-gradient(135deg, var(--pink-accent), var(--pink-dark));
            color: white;
            padding: 2rem;
            border-radius: 25px;
            margin-bottom: 3rem;
            text-align: center;
            box-shadow: 0 8px 25px rgba(255, 107, 157, 0.3);
        }

        .welcome-banner h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
        }

        .welcome-banner p {
            font-size: 1.1rem;
            opacity: 0.95;
        }

        /* Products Section */
        .products-section {
            margin-top: 2rem;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: var(--pink-accent);
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, transparent, var(--pink-accent), transparent);
            margin: 1rem auto 0;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2.5rem;
        }

        .product-card {
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(255, 107, 157, 0.15);
            transition: all 0.4s ease;
            position: relative;
            border: 3px solid var(--pink-light);
        }

        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--pink-accent), var(--pink-medium));
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(255, 107, 157, 0.25);
            border-color: var(--pink-accent);
        }

        .product-card:hover::before {
            transform: scaleX(1);
        }

        .product-image {
            width: 100%;
            height: 280px;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .product-card:hover .product-image {
            transform: scale(1.1);
        }

        .product-image-wrapper {
            overflow: hidden;
            background: var(--pink-light);
        }

        .product-body {
            padding: 2rem;
        }

        .product-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--text-dark);
            margin-bottom: 0.8rem;
            font-weight: 600;
        }

        .product-price {
            font-size: 2rem;
            font-weight: 700;
            color: var(--pink-accent);
            margin-bottom: 0.5rem;
        }

        .product-quantity {
            color: var(--text-light);
            font-size: 0.95rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .product-quantity::before {
            content: '📦';
        }

        .product-description {
            color: var(--text-light);
            line-height: 1.6;
            font-size: 1rem;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(255, 107, 157, 0.15);
        }

        .empty-state h3 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--text-light);
            margin-bottom: 1rem;
        }

        .empty-state p {
            color: var(--text-light);
            font-size: 1.1rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-header h1 {
                font-size: 2rem;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            .nav-right {
                flex-direction: column;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="landing.php" class="logo">JCBelle Bakery</a>
            <div class="nav-right">
                <div class="user-info">
                    <span class="user-name"><?php echo htmlspecialchars($user_name); ?></span>
                </div>
                <a href="admin.php" class="nav-btn" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; border: none;">⚙️ Admin Dashboard</a>
                <a href="landing.php" class="nav-btn btn-home">🏠 Home</a>
                <form action="auth.php" method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="logout">
                    <button type="submit" class="nav-btn btn-logout">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Dashboard Container -->
    <div class="dashboard-container">
        <div class="welcome-banner">
            <h2>Welcome back, <?php echo htmlspecialchars($user_name); ?>! 🎉</h2>
            <p>Explore our delicious collection of freshly baked products</p>
        </div>

        <div class="dashboard-header">
            <h1>My Dashboard</h1>
            <p>Browse all available products from JCBelle Bakery</p>
        </div>

        <!-- Products Section -->
        <div class="products-section">
            <h2 class="section-title">Available Products</h2>
            
            <?php if ($result && $result->num_rows > 0): ?>
                <div class="products-grid">
                    <?php while($product = $result->fetch_assoc()): ?>
                        <div class="product-card">
                            <div class="product-image-wrapper">
                                <img src="<?php echo htmlspecialchars($product['picture']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     class="product-image">
                            </div>
                            <div class="product-body">
                                <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <div class="product-price">₱<?php echo number_format($product['price'], 2); ?></div>
                                <div class="product-quantity">In Stock: <?php echo $product['quantity']; ?> units</div>
                                <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <h3>No Products Available</h3>
                    <p>Our bakers are preparing something special! Check back soon.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>

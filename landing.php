<?php
session_start();
require_once 'config.php';

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $_SESSION['user_name'] ?? '';

// Fetch active products
$sql = "SELECT * FROM products WHERE archived = 0 ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JCBelle Bakery - Fresh Pastries</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Quicksand:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(to bottom, #fef5f8 0%, #fde8ef 100%);
            min-height: 100vh;
        }

        /* Header */
        header {
            background: white;
            padding: 1.2rem 3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.8rem;
            font-weight: bold;
            color: #c2185b;
            font-family: 'Playfair Display', serif;
        }

        .logo-icon {
            font-size: 2rem;
        }

        nav {
            display: flex;
            gap: 2.5rem;
            align-items: center;
        }

        nav a {
            text-decoration: none;
            color: #555;
            font-size: 1rem;
            transition: color 0.3s;
            font-weight: 500;
        }

        nav a:hover {
            color: #c2185b;
        }

        .auth-buttons {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .user-welcome {
            color: #c2185b;
            font-weight: 600;
            margin-right: 1rem;
        }

        .btn-login {
            padding: 0.7rem 2rem;
            border: 2px solid #c2185b;
            background: white;
            color: #c2185b;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s;
            font-family: 'Quicksand', sans-serif;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #fce4ec;
        }

        .btn-signup, .btn-dashboard {
            padding: 0.7rem 2rem;
            border: none;
            background: #c2185b;
            color: white;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            font-family: 'Quicksand', sans-serif;
            font-weight: 600;
        }

        .btn-signup:hover, .btn-dashboard:hover {
            background: #ad1457;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(194, 24, 91, 0.3);
        }

        .btn-logout {
            padding: 0.7rem 2rem;
            border: 2px solid #c2185b;
            background: white;
            color: #c2185b;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s;
            font-family: 'Quicksand', sans-serif;
            font-weight: 600;
        }

        .btn-logout:hover {
            background: #fff5f8;
        }

        /* Hero Section */
        .hero-section {
            max-width: 1400px;
            margin: 3rem auto;
            padding: 3rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .hero-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            color: #2c2c2c;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .hero-content .highlight {
            color: #c2185b;
        }

        .hero-content p {
            font-size: 1.1rem;
            color: #666;
            line-height: 1.8;
            margin-bottom: 2rem;
        }

        .btn-order {
            padding: 1rem 2.5rem;
            background: #c2185b;
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(194, 24, 91, 0.2);
            font-family: 'Quicksand', sans-serif;
            font-weight: 600;
        }

        .btn-order:hover {
            background: #ad1457;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(194, 24, 91, 0.35);
        }

        /* Product Grid from Database */
        .products-section {
            max-width: 1400px;
            margin: 4rem auto;
            padding: 0 3rem;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: #c2185b;
            text-align: center;
            margin-bottom: 3rem;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }

        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            border: 3px solid #c2185b;
            transition: all 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(194, 24, 91, 0.15);
        }

        .product-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-info h3 {
            font-family: 'Playfair Display', serif;
            color: #c2185b;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .product-price {
            font-size: 1.8rem;
            color: #c2185b;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .product-quantity {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.8rem;
        }

        .product-info p {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Hero Images Grid */
        .hero-images {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }

        .hero-image-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            border: 3px solid #c2185b;
            transition: all 0.3s;
            position: relative;
        }

        .hero-image-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(194, 24, 91, 0.15);
        }

        .hero-image-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .hero-image-label {
            position: absolute;
            top: 15px;
            right: 15px;
            background: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 1.2rem;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 0;
            border-radius: 25px;
            width: 90%;
            max-width: 450px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        .modal-header {
            background: linear-gradient(135deg, #c2185b, #ad1457);
            color: white;
            padding: 2rem;
            position: relative;
        }

        .modal-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            margin: 0;
        }

        .close {
            color: white;
            position: absolute;
            right: 1.5rem;
            top: 1.5rem;
            font-size: 2rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }

        .close:hover {
            transform: scale(1.2);
        }

        .modal-body {
            padding: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 0.9rem;
            border: 2px solid #ffe5e5;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s;
            font-family: 'Quicksand', sans-serif;
        }

        .form-group input:focus {
            outline: none;
            border-color: #c2185b;
            box-shadow: 0 0 0 3px rgba(194, 24, 91, 0.1);
        }

        .btn-submit {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #c2185b, #ad1457);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Quicksand', sans-serif;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(194, 24, 91, 0.3);
        }

        .form-footer {
            text-align: center;
            margin-top: 1.5rem;
            color: #666;
        }

        .form-footer a {
            color: #c2185b;
            cursor: pointer;
            text-decoration: underline;
            font-weight: 600;
        }

        .error-message {
            background: #fee;
            color: #c00;
            padding: 0.8rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            display: none;
        }

        .success-message {
            background: #efe;
            color: #0a0;
            padding: 0.8rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            display: none;
        }

        /* Responsive */
        @media (max-width: 968px) {
            .hero-section {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .hero-content h1 {
                font-size: 2.5rem;
            }

            header {
                padding: 1rem 1.5rem;
            }

            nav {
                gap: 1.5rem;
            }
        }

        @media (max-width: 640px) {
            .hero-images {
                grid-template-columns: 1fr;
            }
            
            .auth-buttons {
                flex-direction: column;
                gap: 0.5rem;
            }

            .btn-login, .btn-signup {
                padding: 0.6rem 1.5rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="logo">
            <span class="logo-icon">🧁</span>
            JCBelle Bakery
        </div>
        <nav>
            <a href="#products">Products</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
        </nav>
        <div class="auth-buttons">
            <?php if ($is_logged_in): ?>
                <span class="user-welcome">Hello, <?php echo htmlspecialchars($user_name); ?>! 👋</span>
                <a href="client-dashboard.php" class="btn-dashboard">👥 Client Dashboard</a>
                <a href="admin.php" class="btn-dashboard" style="background: linear-gradient(135deg, #667eea, #764ba2);">⚙️ Admin Dashboard</a>
                <button class="btn-logout" onclick="handleLogout()">Logout</button>
            <?php else: ?>
                <button class="btn-login" onclick="openLogin()">Login</button>
                <button class="btn-signup" onclick="openSignup()">Sign Up</button>
            <?php endif; ?>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <h1>Freshly Baked <span class="highlight">Happiness</span> Every Day</h1>
            <p>Experience the magic of artisan baking with our handcrafted pastries, cakes, and breads. Made with love, served with care.</p>
            <button class="btn-order" onclick="document.getElementById('products').scrollIntoView({behavior: 'smooth'})">
                Explore Our Menu
            </button>
        </div>
        <div class="hero-images">
            <div class="hero-image-card">
                <img src="jc1.jpg" alt="Delicious pastries">
                <div class="hero-image-label">🥐</div>
            </div>
            <div class="hero-image-card">
                <img src="jc2.jpeg" alt="Fresh bread">
                <div class="hero-image-label">🍞</div>
            </div>
            <div class="hero-image-card">
                <img src="jc3.jpg" alt="Sweet cakes">
                <div class="hero-image-label">🎂</div>
            </div>
            <div class="hero-image-card">
                <img src="jc4.jpeg" alt="Cupcakes">
                <div class="hero-image-label">🧁</div>
            </div>
        </div>
    </section>

    <!-- Products Section (From Database) -->
    <section class="products-section" id="products">
        <h2 class="section-title">Our Delicious Products</h2>
        
        <?php if ($result && $result->num_rows > 0): ?>
            <div class="products-grid">
                <?php while($product = $result->fetch_assoc()): ?>
                    <div class="product-card">
                        <img src="<?php echo htmlspecialchars($product['picture']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             class="product-image">
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <div class="product-price">₱<?php echo number_format($product['price'], 2); ?></div>
                            <div class="product-quantity">In Stock: <?php echo $product['quantity']; ?> units</div>
                            <p><?php echo htmlspecialchars($product['description']); ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 3rem; color: #666;">
                <p style="font-size: 1.2rem;">No products available at the moment. Check back soon!</p>
            </div>
        <?php endif; ?>
    </section>

    <!-- Login Modal -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <span class="close" onclick="closeLogin()">&times;</span>
                <h2>Welcome Back!</h2>
            </div>
            <div class="modal-body">
                <div id="loginError" class="error-message"></div>
                <form id="loginForm" onsubmit="handleLogin(event)">
                    <div class="form-group">
                        <label for="login-email">Email Address</label>
                        <input type="email" id="login-email" name="email" placeholder="Enter your email" required>
                    </div>
                    <div class="form-group">
                        <label for="login-password">Password</label>
                        <input type="password" id="login-password" name="password" placeholder="Enter your password" required>
                    </div>
                    <button type="submit" class="btn-submit">Login</button>
                </form>
                <div class="form-footer">
                    Don't have an account? <a onclick="switchToSignup()">Sign Up</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Signup Modal -->
    <div id="signupModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <span class="close" onclick="closeSignup()">&times;</span>
                <h2>Create Account</h2>
            </div>
            <div class="modal-body">
                <div id="signupError" class="error-message"></div>
                <form id="signupForm" onsubmit="handleSignup(event)">
                    <div class="form-group">
                        <label for="signup-name">Full Name</label>
                        <input type="text" id="signup-name" name="name" placeholder="Enter your full name" required>
                    </div>
                    <div class="form-group">
                        <label for="signup-email">Email Address</label>
                        <input type="email" id="signup-email" name="email" placeholder="Enter your email" required>
                    </div>
                    <div class="form-group">
                        <label for="signup-password">Password</label>
                        <input type="password" id="signup-password" name="password" placeholder="Create a password" required>
                    </div>
                    <div class="form-group">
                        <label for="signup-confirm">Confirm Password</label>
                        <input type="password" id="signup-confirm" name="confirm" placeholder="Confirm your password" required>
                    </div>
                    <button type="submit" class="btn-submit">Sign Up</button>
                </form>
                <div class="form-footer">
                    Already have an account? <a onclick="switchToLogin()">Login</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Modal Functions
        function openLogin() {
            document.getElementById('loginModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeLogin() {
            document.getElementById('loginModal').style.display = 'none';
            document.body.style.overflow = 'auto';
            document.getElementById('loginError').style.display = 'none';
        }

        function openSignup() {
            document.getElementById('signupModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeSignup() {
            document.getElementById('signupModal').style.display = 'none';
            document.body.style.overflow = 'auto';
            document.getElementById('signupError').style.display = 'none';
        }

        function switchToSignup() {
            closeLogin();
            openSignup();
        }

        function switchToLogin() {
            closeSignup();
            openLogin();
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const loginModal = document.getElementById('loginModal');
            const signupModal = document.getElementById('signupModal');
            if (event.target == loginModal) {
                closeLogin();
            }
            if (event.target == signupModal) {
                closeSignup();
            }
        }

        // Form Handlers
        async function handleLogin(event) {
            event.preventDefault();
            
            const formData = new FormData();
            formData.append('action', 'login');
            formData.append('email', document.getElementById('login-email').value);
            formData.append('password', document.getElementById('login-password').value);
            
            try {
                const response = await fetch('auth.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    // Redirect directly to client dashboard
                    window.location.href = 'client-dashboard.php';
                } else {
                    const errorDiv = document.getElementById('loginError');
                    errorDiv.textContent = result.error || 'Login failed';
                    errorDiv.style.display = 'block';
                }
            } catch (error) {
                alert('An error occurred. Please try again.');
            }
        }

        async function handleSignup(event) {
            event.preventDefault();
            
            const password = document.getElementById('signup-password').value;
            const confirm = document.getElementById('signup-confirm').value;

            if (password !== confirm) {
                const errorDiv = document.getElementById('signupError');
                errorDiv.textContent = 'Passwords do not match!';
                errorDiv.style.display = 'block';
                return;
            }

            const formData = new FormData();
            formData.append('action', 'signup');
            formData.append('name', document.getElementById('signup-name').value);
            formData.append('email', document.getElementById('signup-email').value);
            formData.append('password', password);
            
            try {
                const response = await fetch('auth.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    // Redirect directly to client dashboard
                    window.location.href = 'client-dashboard.php';
                } else {
                    const errorDiv = document.getElementById('signupError');
                    errorDiv.textContent = result.error || 'Signup failed';
                    errorDiv.style.display = 'block';
                }
            } catch (error) {
                alert('An error occurred. Please try again.');
            }
        }

        async function handleLogout() {
            if (confirm('Are you sure you want to logout?')) {
                const formData = new FormData();
                formData.append('action', 'logout');
                
                await fetch('auth.php', {
                    method: 'POST',
                    body: formData
                });
                
                window.location.reload();
            }
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>

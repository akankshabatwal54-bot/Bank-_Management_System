<?php
include 'config/config.php';

// Redirect to dashboard if already logged in
if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Bank Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <div class="container">
            <div class="navbar-brand">Bank Management System</div>
            <ul class="navbar-menu">
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php" class="btn btn-primary">Register</a></li>
            </ul>
        </div>
    </nav>

    <main>
        <div class="container">
            <div class="hero">
                <h1>Welcome to Our Bank</h1>
                <p>Secure, Fast, and Reliable Banking Solutions</p>
                <div class="hero-buttons">
                    <a href="register.php" class="btn btn-primary">Create Account</a>
                    <a href="login.php" class="btn btn-warning">Login</a>
                </div>
            </div>

            <section class="features">
                <div class="feature-card">
                    <div class="feature-icon">💳</div>
                    <h3>Easy Account Creation</h3>
                    <p>Create your bank account in minutes with our simple registration process.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">💰</div>
                    <h3>Deposit & Withdraw</h3>
                    <p>Manage your funds easily with our intuitive deposit and withdrawal system.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Transaction History</h3>
                    <p>Track all your transactions with our comprehensive transaction history feature.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3>Secure & Safe</h3>
                    <p>Your data is protected with industry-standard security measures.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📱</div>
                    <h3>Responsive Design</h3>
                    <p>Access your account anytime, anywhere on any device.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🎯</div>
                    <h3>24/7 Available</h3>
                    <p>Our banking services are available 24 hours a day, 7 days a week.</p>
                </div>
            </section>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 Bank Management System. All rights reserved.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>

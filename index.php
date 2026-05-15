<?php
// ==========================================
// index.php
// Home page with authentication support
// ==========================================
require_once 'auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - WalkTech Computer Repair Services</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">
           <img src="images/logo.jpeg" alt="WalkTech Logo" style="max-height: 50px;">
            <h1><span>Computer Services</span></h1>
        </div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="services.html">Services</a></li>
            <li><a href="portfolio.html">Portfolio</a></li>
            <li><a href="faq.html">FAQ</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="contact.php">Contact</a></li>
            <?php if (isLoggedIn()): ?>
                <li><a href="dashboard.php" class="login-btn"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="logout.php" class="login-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" class="login-btn"><i class="fas fa-user-circle"></i> Login</a></li>
                <li><a href="register.php" class="login-btn">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <section id="home">
        <div class="hero">
            <h2>Reliable Computer Repair & IT Support</h2>
            <p>Fast, trusted, and professional tech solutions for students, businesses, and individuals in Mbarara & Uganda. WalkTech brings repair services to your doorstep — or visit us!</p>
            <a href="services.html" class="btn">Explore Services <i class="fas fa-arrow-right"></i></a>
        </div>
    </section>

    <div class="container">
        <section>
            <h2 class="section-title"><i class="fas fa-info-circle"></i> Why WalkTech?</h2>
            <div class="services-grid">
                <div class="service-card">
                    <i class="fas fa-clock"></i>
                    <h3>Quick Turnaround</h3>
                    <p>Most repairs within 24-48 hours.</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-certificate"></i>
                    <h3>Certified Experts</h3>
                    <p>Highly trained technicians.</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-hand-holding-usd"></i>
                    <h3>Affordable Pricing</h3>
                    <p>Fair rates for students & businesses.</p>
                </div>
            </div>
        </section>
    </div>

    <?php if (!isLoggedIn()): ?>
    <!-- Call to Action Section -->
    <div class="container" style="margin-top: 3rem;">
        <section style="text-align: center; background: linear-gradient(135deg, #0b2b3d 0%, #4ecdc4 100%); color: white; padding: 3rem; border-radius: 28px;">
            <h2>Need Your Computer Fixed?</h2>
            <p style="color: rgba(255,255,255,0.9);">Join WalkTech today and track your repairs in real-time</p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 2rem;">
                <a href="login.php" class="btn" style="background: white; color: #0b2b3d;">Login to Account</a>
                <a href="register.php" class="btn" style="background: transparent; border: 2px solid white;">Create New Account</a>
            </div>
        </section>
    </div>
    <?php else: ?>
    <!-- User Welcome Section -->
    <div class="container" style="margin-top: 3rem;">
        <section style="text-align: center; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 3rem; border-radius: 28px;">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! 👋</h2>
            <p style="color: rgba(255,255,255,0.9);">Access your dashboard to submit repair requests and track their status</p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 2rem;">
                <a href="dashboard.php" class="btn" style="background: white; color: #059669;">Go to Dashboard</a>
            </div>
        </section>
    </div>
    <?php endif; ?>

    <footer>
        <p>&copy; 2025 WalkTech Computer Services — Mbarara University of Science & Technology | All rights reserved</p>
    </footer>

</body>
</html>

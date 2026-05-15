<?php
// ==========================================
// contact.php
// Contact form with database saving
// ==========================================
require_once 'auth.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill in all required fields (Name, Email, Message).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, message, created_at) VALUES (?, ?, ?, ?, NOW())");
        
        if ($stmt) {
            $stmt->bind_param("ssss", $name, $email, $phone, $message);
            
            if ($stmt->execute()) {
                $success = 'Thank you for contacting us! A technician will respond within 2 hours.';
            } else {
                $error = 'Failed to send message. Please try again. Error: ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = 'Database error. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - WalkTech Computer Services</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .contact-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            background: white;
            border-radius: 28px;
            padding: 2rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        }
        .contact-info { flex: 1; }
        .contact-form { flex: 1.5; }
        .form-group { margin-bottom: 1.2rem; }
        input, textarea {
            width: 100%;
            padding: 0.9rem;
            border-radius: 16px;
            border: 1px solid #cbdbe0;
            font-size: 1rem;
        }
        .btn-submit {
            background: #0b2b3d;
            color: white;
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 40px;
            font-weight: bold;
            cursor: pointer;
        }
        .success-msg {
            background: #dcfce7;
            color: #16a34a;
            padding: 0.8rem;
            border-radius: 12px;
            margin-bottom: 1rem;
        }
        .error-msg {
            background: #fee2e2;
            color: #dc2626;
            padding: 0.8rem;
            border-radius: 12px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-laptop-code"></i>
            <h1>WalkTech <span>Computer Services</span></h1>
        </div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="services.html">Services</a></li>
            <li><a href="portfolio.html">Portfolio</a></li>
            <li><a href="faq.html">FAQ</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="contact.php">Contact</a></li>
            <?php if (isLoggedIn()): ?>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="logout.php" class="login-btn">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" class="login-btn">Login</a></li>
                <li><a href="register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <div class="container">
        <h2 class="section-title"><i class="fas fa-envelope-open-text"></i> Get In Touch</h2>
        
        <div class="contact-wrapper">
            <div class="contact-info">
                <i class="fas fa-phone-alt" style="font-size: 2rem; color:#4ecdc4;"></i>
                <p><strong>Phone:</strong> +256 771 234 567</p>
                <i class="fas fa-envelope" style="font-size: 2rem; color:#4ecdc4; margin-top:1rem;"></i>
                <p><strong>Email:</strong> support@walktech.ug</p>
                <i class="fas fa-clock" style="font-size: 2rem; color:#4ecdc4; margin-top:1rem;"></i>
                <p><strong>Hours:</strong> Mon-Fri: 8am-6pm, Sat: 9am-3pm</p>
                <p style="margin-top:1.5rem"><i class="fab fa-whatsapp"></i> WhatsApp: +256 702 345 678</p>
                <p style="margin-top:1rem"><i class="fas fa-map-marker-alt"></i> P.O BOX 1410 Mbarara, Uganda</p>
            </div>
            
            <div class="contact-form">
                <?php if ($success): ?>
                    <div class="success-msg"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Full Name *" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email Address *" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <input type
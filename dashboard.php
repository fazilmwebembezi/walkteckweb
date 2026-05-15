<?php
// ==========================================
// dashboard.php
// User dashboard - view and create repair requests
// ==========================================
require_once 'auth.php';
redirectIfNotLoggedIn();

$user = getCurrentUser();
$request_success = '';
$request_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_request'])) {
    $device_type = trim($_POST['device_type'] ?? '');
    $issue_description = trim($_POST['issue_description'] ?? '');
    
    if (empty($device_type) || empty($issue_description)) {
        $request_error = 'Please fill in all fields.';
    } else {
        $user_id = $_SESSION['user_id'];
        $stmt = $conn->prepare("INSERT INTO repair_requests (user_id, device_type, issue_description, status, created_at) VALUES (?, ?, ?, 'pending', NOW())");
        
        if ($stmt) {
            $stmt->bind_param("iss", $user_id, $device_type, $issue_description);
            
            if ($stmt->execute()) {
                $request_success = 'Your repair request has been submitted successfully!';
            } else {
                $request_error = 'Failed to submit request. Error: ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $request_error = 'Database error. Please try again.';
        }
    }
}

// Fetch user's repair requests
$stmt = $conn->prepare("SELECT id, device_type, issue_description, status, created_at FROM repair_requests WHERE user_id = ? ORDER BY created_at DESC");

if ($stmt) {
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $repair_requests = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $repair_requests = [];
    $request_error = 'Error fetching requests.';
}

// Status badge colors
$status_colors = [
    'pending' => '#f59e0b',
    'in_progress' => '#3b82f6',
    'completed' => '#10b981',
    'cancelled' => '#ef4444'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - WalkTech Computer Services</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
        .dashboard-card {
            background: white;
            border-radius: 24px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
        }
        .dashboard-card h3 {
            margin-bottom: 1rem;
            color: #0b2b3d;
            border-bottom: 2px solid #4ecdc4;
            padding-bottom: 0.5rem;
        }
        .request-table {
            width: 100%;
            border-collapse: collapse;
        }
        .request-table th, .request-table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #e2edf2;
        }
        .request-table th {
            background: #f0f4f8;
            font-weight: 600;
        }
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            color: white;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 0.75rem;
            border-radius: 12px;
            border: 1px solid #cbdbe0;
        }
        .btn-submit {
            background: #0b2b3d;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 40px;
            cursor: pointer;
        }
        .success-msg {
            background: #dcfce7;
            color: #16a34a;
            padding: 0.75rem;
            border-radius: 12px;
            margin-bottom: 1rem;
        }
        .error-msg {
            background: #fee2e2;
            color: #dc2626;
            padding: 0.75rem;
            border-radius: 12px;
            margin-bottom: 1rem;
        }
        .welcome-banner {
            background: linear-gradient(135deg, #133e4e 0%, #0b2b3d 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 24px;
            margin-bottom: 2rem;
        }
        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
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
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="logout.php" class="login-btn">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="welcome-banner">
            <h2><i class="fas fa-user-circle"></i> Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
            <p>Manage your repair requests and track their status below.</p>
        </div>

        <div class="dashboard-grid">
            <!-- Submit New Repair Request -->
            <div class="dashboard-card">
                <h3><i class="fas fa-plus-circle"></i> Submit New Repair Request</h3>
                
                <?php if ($request_success): ?>
                    <div class="success-msg"><?php echo htmlspecialchars($request_success); ?></div>
                <?php endif; ?>
                
                <?php if ($request_error): ?>
                    <div class="error-msg"><?php echo htmlspecialchars($request_error); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Device Type *</label>
                        <select name="device_type" required>
                            <option value="">Select device type</option>
                            <option value="Laptop">Laptop</option>
                            <option value="Desktop">Desktop Computer</option>
                            <option value="MacBook">MacBook</option>
                            <option value="Tablet">Tablet</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Issue Description *</label>
                        <textarea name="issue_description" rows="4" placeholder="Describe the problem you're experiencing..." required></textarea>
                    </div>
                    <button type="submit" name="submit_request" class="btn-submit">Submit Request <i class="fas fa-paper-plane"></i></button>
                </form>
            </div>

            <!-- My Repair Requests -->
            <div class="dashboard-card">
                <h3><i class="fas fa-history"></i> My Repair Requests</h3>
                
                <?php if (count($repair_requests) > 0): ?>
                    <table class="request-table">
                        <thead>
                            <tr><th>ID</th><th>Device</th><th>Issue</th><th>Status</th><th>Date</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($repair_requests as $request): ?>
                                <tr>
                                    <td>#<?php echo $request['id']; ?></td>
                                    <td><?php echo htmlspecialchars($request['device_type']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($request['issue_description'], 0, 50)) . '...'; ?></td>
                                    <td>
                                        <span class="status-badge" style="background: <?php echo $status_colors[$request['status']] ?? '#6b7280'; ?>">
                                            <?php echo ucfirst($request['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($request['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="color: #6b7280; text-align: center;">You haven't submitted any repair requests yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 WalkTech Computer Services — Mbarara University of Science & Technology</p>
    </footer>
</body>
</html>
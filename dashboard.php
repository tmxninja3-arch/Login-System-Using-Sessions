<?php
session_start();

// Protect dashboard
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Get session data
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$email = $_SESSION['email'];
$theme = $_SESSION['theme'];

// Theme colors
if ($theme == 'dark') {
    $bg = '#1a1a2e';
    $card = '#f7f2f2';
    $text = '#ffffff';
} elseif ($theme == 'warm') {
    $bg = '#f7bd67';
    $card = '#ffffff';
    $text = '#5d4037';
} else {
    $bg = '#f8f9fa';
    $card = '#ffffff';
    $text = '#212529';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: <?php echo $bg; ?>;
            color: <?php echo $text; ?>;
            min-height: 100vh;
        }
        .card {
            background: <?php echo $card; ?>;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">🏠 Dashboard</span>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </nav>
    
    <div class="container mt-5">
        <!-- Welcome Card -->
        <div class="card p-4 mb-4 text-center shadow">
            <h2>👋 Welcome, <?php echo $username; ?>!</h2>
            <span class="badge bg-success">Session Active</span>
        </div>
        
        <div class="row">
            <!-- Session Info -->
            <div class="col-md-6">
                <div class="card p-4 shadow">
                    <h5>📋 Session Details</h5>
                    <hr>
                    <p><b>User ID:</b> <?php echo $user_id; ?></p>
                    <p><b>Username:</b> <?php echo $username; ?></p>
                    <p><b>Email:</b> <?php echo $email; ?></p>
                    <p><b>Theme:</b> <?php echo ucfirst($theme); ?></p>
                </div>
            </div>
            
            <!-- Cookie Info -->
            <div class="col-md-6">
                <div class="card p-4 shadow">
                    <h5>🍪 Cookie Status</h5>
                    <hr>
                    <p>
                        <b>Remember Username:</b> 
                        <?php echo isset($_COOKIE['remember_username']) ? '✅ ' . $_COOKIE['remember_username'] : '❌ Not Set'; ?>
                    </p>
                    <p>
                        <b>Theme Cookie:</b> 
                        <?php echo isset($_COOKIE['user_theme']) ? '✅ ' . $_COOKIE['user_theme'] : '❌ Not Set'; ?>
                    </p>
                    <p><b>Expiry:</b> 60 seconds</p>
                </div>
            </div>
        </div>
        
        <!-- Logout Button -->
        <div class="text-center mt-4">
            <a href="logout.php" class="btn btn-danger btn-lg">🚪 Logout</a>
        </div>
    </div>
</body>
</html>
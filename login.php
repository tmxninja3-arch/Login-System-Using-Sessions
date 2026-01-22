<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

// Get cookie values
$saved_username = isset($_COOKIE['remember_username']) ? $_COOKIE['remember_username'] : '';
$theme = isset($_COOKIE['user_theme']) ? $_COOKIE['user_theme'] : 'light';

// Get error message
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
unset($_SESSION['error']);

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
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: <?php echo $bg; ?>;
            color: <?php echo $text; ?>;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .card {
            background: <?php echo $card; ?>;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card p-4 shadow">
                    <h3 class="text-center mb-4">🔐 Login</h3>
                    
                    <!-- Theme Badge -->
                    <p class="text-center">
                        <span class="badge bg-secondary">Theme: <?php echo ucfirst($theme); ?></span>
                    </p>
                    
                    <!-- Error Message -->
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <!-- Login Form -->
                    <form action="auth.php" method="POST">
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" 
                                   value="<?php echo $saved_username; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" name="remember_me" class="form-check-input" 
                                   <?php echo $saved_username ? 'checked' : ''; ?>>
                            <label class="form-check-label">Remember Me</label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                    
                    <!-- Demo Users -->
                    <div class="mt-4 p-3 bg-light text-dark rounded">
                        <small>
                            <b>User1:</b> ram / ram@gmail.com / Ram@123 (Dark)<br>
                            <b>User2:</b> prakash / prakash@gmail.com / Prakash@123 (Warm)<br>
                            <b>User3:</b> rahul / rahul@gmail.com / Rahul@123 (Light)
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
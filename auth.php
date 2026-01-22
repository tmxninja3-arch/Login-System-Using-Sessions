<?php
session_start();
require_once 'includes/validation.php';

// Check POST request
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: login.php");
    exit();
}

// Get form data
$username = trim($_POST['username']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$remember_me = isset($_POST['remember_me']);

// Validate inputs
$error = validateUsername($username);
if (!$error) $error = validateEmail($email);
if (!$error) $error = validatePassword($password);

if ($error) {
    $_SESSION['error'] = $error;
    header("Location: login.php");
    exit();
}

// Dummy Users Database
$users = [
    ['id' => 1, 'username' => 'Ram', 'email' => 'ram@gmail.com', 'password' => 'Ram@123', 'theme' => 'dark'],
    ['id' => 2, 'username' => 'Prakash', 'email' => 'prakash@gmail.com', 'password' => 'Prakash@123', 'theme' => 'warm'],
    ['id' => 3, 'username' => 'Rahul', 'email' => 'rahul@gmail.com', 'password' => 'Rahul@123', 'theme' => 'light']
];

// Check credentials
$logged_user = null;
foreach ($users as $user) {
    if ($user['username'] == $username && $user['email'] == $email && $user['password'] == $password) {
        $logged_user = $user;
        break;
    }
}

// If login successful
if ($logged_user) {
    // Set session
    $_SESSION['user_id'] = $logged_user['id'];
    $_SESSION['username'] = $logged_user['username'];
    $_SESSION['email'] = $logged_user['email'];
    $_SESSION['theme'] = $logged_user['theme'];
    
    // Cookie expiry (60 seconds for testing)
    $expiry = time() + 60;
    
    // Set cookies
    if ($remember_me) {
        setcookie("remember_username", $username, $expiry, "/");
    } else {
        setcookie("remember_username", "", time() - 3600, "/");
    }
    setcookie("user_theme", $logged_user['theme'], $expiry, "/");
    
    header("Location: dashboard.php");
    exit();
} else {
    $_SESSION['error'] = "Invalid credentials!";
    header("Location: login.php");
    exit();
}
?>
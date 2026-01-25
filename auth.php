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

// Validate inputs (format validation)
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

$found_user = null;

// STEP 1: Check if username exists
foreach ($users as $user) {
    if (strtolower($user['username']) == strtolower($username)) {
        $found_user = $user;
        break;
    }
}

if (!$found_user) {
    $_SESSION['error'] = "Invalid username";
    $_SESSION['error_field'] = "username";
    header("Location: login.php");
    exit();
}
if (strtolower($found_user['email']) != strtolower($email)) {
    $_SESSION['error'] = "Invalid email";
    $_SESSION['error_field'] = "email";
    header("Location: login.php");
    exit();
}

// STEP 3: Check if password matches
if ($found_user['password'] != $password) {
    $_SESSION['error'] = "Invalid password";
    $_SESSION['error_field'] = "password";
    header("Location: login.php");
    exit();
}

// Set session
$_SESSION['user_id'] = $found_user['id'];
$_SESSION['username'] = $found_user['username'];
$_SESSION['email'] = $found_user['email'];
$_SESSION['theme'] = $found_user['theme'];

// Cookie expiry 
$expiry = time() + 60;

// Set cookies
if ($remember_me) {
    setcookie("remember_username", $username, $expiry, "/");
} else {
    setcookie("remember_username", "", time() - 3600, "/");
}
setcookie("user_theme", $found_user['theme'], $expiry, "/");

// Clear any previous errors
unset($_SESSION['error']);
unset($_SESSION['error_field']);

header("Location: dashboard.php");
exit();
?>
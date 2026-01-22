<?php
// Username Validation
function validateUsername($username) {
    if (empty($username)) {
        return "Username is required";
    }
    if (strlen($username) < 3) {
        return "Username must be at least 3 characters";
    }
    return "";
}

// Email Validation
function validateEmail($email) {
    if (empty($email)) {
        return "Email is required";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid email format";
    }
    return "";
}

// Password Validation
function validatePassword($password) {
    if (empty($password)) {
        return "Password is required";
    }
    if (strlen($password) < 6) {
        return "Password must be at least 6 characters";
    }
    if (!preg_match('/[A-Z]/', $password)) {
        return "Password must have uppercase letter";
    }
    if (!preg_match('/[0-9]/', $password)) {
        return "Password must have a number";
    }
    if (!preg_match('/[@$!%*?&]/', $password)) {
        return "Password must have special character";
    }
    return "";
}
?>
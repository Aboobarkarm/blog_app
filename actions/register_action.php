<?php
session_start();
require_once '../config/db.php';

// Clear previous messages
$_SESSION['errors'] = [];
$_SESSION['old'] = [];

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// Store old input
$_SESSION['old'] = [
    'name' => $name,
    'email' => $email
];

// Validation
if (empty($name)) {
    $_SESSION['errors']['name'] = "Name is required.";
}
if (empty($email)) {
    $_SESSION['errors']['email'] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['errors']['email'] = "Invalid email format.";
}
if (empty($password)) {
    $_SESSION['errors']['password'] = "Password is required.";
} elseif (strlen($password) < 6) {
    $_SESSION['errors']['password'] = "Password must be at least 6 characters.";
}
if (empty($confirm_password)) {
    $_SESSION['errors']['confirm_password'] = "Please confirm your password.";
} elseif ($password !== $confirm_password) {
    $_SESSION['errors']['confirm_password'] = "Passwords do not match.";
}

// If errors exist, redirect back
if (!empty($_SESSION['errors'])) {
    header("Location: ../register_form.php");
    exit;
}

// Check if email already exists
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->rowCount() > 0) {
    $_SESSION['errors']['email'] = "Email is already registered.";
    header("Location: ../register_form.php");
    exit;
}

// Hash password and insert
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$success = $stmt->execute([$name, $email, $hashed_password]);

if ($success) {
    $_SESSION['success'] = "Registration successful. You can now log in.";
    $_SESSION['old'] = [];
    header("Location: ../login_form.php");
    exit;
} else {
    $_SESSION['errors']['general'] = "Registration failed. Please try again.";
    header("Location: register_form.php");
    exit;
}
?>

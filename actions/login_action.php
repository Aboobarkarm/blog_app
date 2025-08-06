<?php

error_reporting(E_ALL);
ini_set("display_errors", 1);


session_start();
require_once '../config/db.php';

// Clear previous messages
$_SESSION['errors'] = [];
$_SESSION['old'] = [];

// Get and sanitize input
$email = trim($_POST['email']);
$password = $_POST['password'];

// Store old input
$_SESSION['old'] = [
    'email' => $email
];

// Validation
if (empty($email)) {
    $_SESSION['errors']['email'] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['errors']['email'] = "Invalid email format.";
}

if (empty($password)) {
    $_SESSION['errors']['password'] = "Password is required.";
}

// If errors exist, redirect back
if (!empty($_SESSION['errors'])) {
    header("Location: ../login_form.php");
    exit;
}

// Check if user exists
$stmt = $pdo->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || !password_verify($password, $user['password'])) {
    $_SESSION['errors']['general'] = "Invalid email or password.";
    header("Location: ../login_form.php");
    exit;
}

// Login successful
$_SESSION['user'] = [
    'id' => $user['id'],
    'name' => $user['name'],
    'email' => $user['email']
];



$_SESSION['success'] = "Welcome back, " . htmlspecialchars($user['name']) . "!";
$_SESSION['old'] = [];

header("Location: ../dashboard.php"); 
exit;


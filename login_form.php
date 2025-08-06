<?php 

error_reporting(E_ALL);
ini_set("display_errors", 1);


session_start();

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$success = $_SESSION['success'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login page</title>
  <style>
    body {
      margin: 10px;
      font-family: system-ui, sans-serif;
      background-color: #000;
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-container {
      background-color: #1a1a1a;
      padding: 2rem;
      border-radius: 10px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 0 10px rgba(0, 191, 255, 0.2);
    }

    h2 {
      text-align: center;
      margin-bottom: 1.5rem;
      color: #00bfff;
    }

    form {
      display: flex;
      flex-direction: column;
    }

    label {
      margin-bottom: 0.5rem;
      font-weight: bold;
    }

    input[type="email"],
    input[type="password"] {
      padding: 0.75rem;
      margin-bottom: 1rem;
      border: none;
      border-radius: 5px;
      background-color: #111;
      color: #fff;
    }

    input.error {
      border: 1px solid #ff4444;
    }

    button {
      padding: 0.75rem;
      background-color: #00bfff;
      color: #000;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #009acd;
    }

    .link {
      text-align: center;
      margin-top: 1rem;
    }

    .link a {
      color: #00bfff;
      text-decoration: none;
    }

    .link a:hover {
      text-decoration: underline;
    }

    .error-message {
      background-color: #ff4444;
      color: #fff;
      padding: 0.75rem;
      border-radius: 5px;
      margin-bottom: 1rem;
      font-size: 0.9rem;
    }

    .field-error {
      color: #ff4444;
      font-size: 0.8rem;
      margin-top: -0.5rem;
      margin-bottom: 0.5rem;
    }

    .success-message {
      background-color: #00ff88;
      color: #000;
      padding: 0.75rem;
      border-radius: 5px;
      margin-bottom: 1rem;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Login to Your Account</h2>

    <?php if (!empty($errors['general'])): ?>
      <div class="error-message"><?= $errors['general'] ?></div>
    <?php endif; ?>

    <form method="POST" action="actions/login_action.php">
      
      <label for="email">Email</label>
      <input 
        type="email" 
        id="email" 
        name="email" 
        placeholder="Enter your email" 
        value="<?= htmlspecialchars($old['email'] ?? '') ?>"
        class="<?= isset($errors['email']) ? 'error' : '' ?>"
      />
      <?php if (isset($errors['email'])): ?>
        <div class="field-error"><?= $errors['email'] ?></div>
      <?php endif; ?>

      <label for="password">Password</label>
      <input 
        type="password" 
        id="password" 
        name="password" 
        placeholder="Enter your password" 
        class="<?= isset($errors['password']) ? 'error' : '' ?>"
      />
      <?php if (isset($errors['password'])): ?>
        <div class="field-error"><?= $errors['password'] ?></div>
      <?php endif; ?>

      <button type="submit">Login</button>
    </form>

    <div class="link">
      <p>Don't have an account? <a href="register_form.php">Register</a></p>
    </div>
  </div>

  <?php
  unset($_SESSION['errors']);
  unset($_SESSION['old']);
  ?>
</body>
</html>

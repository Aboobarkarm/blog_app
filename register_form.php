<?php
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
  <title>Register page</title>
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

    .register-container {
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

    input[type="text"],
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
  <div class="register-container">
    <h2>Create Your Account</h2>

    <?php if (!empty($success)): ?>
      <div class="success-message"><?= $success ?></div>
    <?php endif; ?>

    <?php if (!empty($errors['general'])): ?>
      <div class="error-message"><?= $errors['general'] ?></div>
    <?php endif; ?>

    <form method="POST" action="actions/register_action.php">
      
      <label for="name">Name</label>
      <input 
        type="text" 
        id="name" 
        name="name" 
        placeholder="Enter your name" 
        value="<?= htmlspecialchars($old['name'] ?? '') ?>"
        class="<?= isset($errors['name']) ? 'error' : '' ?>"
      />
      <?php if (isset($errors['name'])): ?>
        <div class="field-error"><?= $errors['name'] ?></div>
      <?php endif; ?>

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
        placeholder="Create a password (min 6 chars)" 
        class="<?= isset($errors['password']) ? 'error' : '' ?>"
      />
      <?php if (isset($errors['password'])): ?>
        <div class="field-error"><?= $errors['password'] ?></div>
      <?php endif; ?>

      <label for="confirm_password">Confirm Password</label>
      <input 
        type="password" 
        id="confirm_password" 
        name="confirm_password" 
        placeholder="Confirm your password" 
        class="<?= isset($errors['confirm_password']) ? 'error' : '' ?>"
      />
      <?php if (isset($errors['confirm_password'])): ?>
        <div class="field-error"><?= $errors['confirm_password'] ?></div>
      <?php endif; ?>

      <button type="submit">Register</button>
    </form>

    <div class="link">
      <p>Already have an account? <a href="login_form.php">Login</a></p>
    </div>
  </div>

  <?php
  // Clear session messages
  unset($_SESSION['errors']);
  unset($_SESSION['old']);
  unset($_SESSION['success']);
  ?>
</body>
</html>

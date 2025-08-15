<?php
include 'db.php';
session_start();

// Initialize errors and success
$errors = [];
$success = false;

// Check if errors are stored in session (from previous post)
if (isset($_SESSION['errors'])) {
    $errors = $_SESSION['errors'];
    unset($_SESSION['errors']);
}

// Check for success flag in URL query string
$success = isset($_GET['success']) && $_GET['success'] == 1;

// Handle POST submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $surname = trim($_POST['surname']);
    $email = strtolower(trim($_POST['email']));
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    // Validate fields
    if (empty($name) || empty($surname) || empty($email) || empty($password) || empty($confirm)) {
        $errors[] = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    } elseif ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    } else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = "An account with this email already exists.";
        } else {
            // All good: insert user
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO users (name, surname, email, password, is_admin, created_at) VALUES (?, ?, ?, ?, 0, NOW())");
            $insert->bind_param("ssss", $name, $surname, $email, $hashed);
            if ($insert->execute()) {
                // Redirect with success flag to avoid resubmission
                header('Location: signup.php?success=1');
                exit;
            } else {
                $errors[] = "Something went wrong. Please try again.";
            }
        }

        $stmt->close();
    }

    // If errors, store them in session and redirect to clear POST data
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('Location: signup.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Sign Up | Books By Azriel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto&display=swap');

    body {
      font-family: 'Roboto', sans-serif;
      background: #fdf6f0;
      color: #3b2f2f;
      margin: 0;
    }

    main {
      max-width: 500px;
      margin: 80px auto;
      background: #fff8f1;
      padding: 40px;
      border-radius: 14px;
      box-shadow: 0 5px 20px rgba(107,66,38,0.15);
    }

    h2 {
      font-family: 'Playfair Display', serif;
      font-size: 2.2rem;
      text-align: center;
      color: #6b4226;
      margin-bottom: 30px;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #5a3c17;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      margin-bottom: 20px;
      font-size: 1rem;
      box-sizing: border-box;
    }

    button {
      background: #c46a27;
      color: #fdf6f0;
      font-weight: bold;
      padding: 12px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 1rem;
      width: 100%;
      transition: background 0.3s ease;
    }

    button:hover {
      background: #a7531c;
    }

    .message {
      margin-bottom: 20px;
      padding: 12px;
      border-radius: 8px;
      font-size: 0.95rem;
    }

    .error {
      background: #fddede;
      color: #c0392b;
    }

    .success {
      background: #ddf9e7;
      color: #27ae60;
      text-align: center;
    }

    p.login-link {
      text-align: center;
      margin-top: 20px;
      font-size: 0.95rem;
    }

    a {
      color: #c46a27;
      font-weight: 600;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }

    /* Show password checkbox inline with label */
    .show-password-container {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      margin-bottom: 20px;
      user-select: none;
    }

    .show-password-container label {
      cursor: pointer;
      margin: 0;
    }
  </style>
</head>
<body>

<?php include 'header.php'; ?>

<main>
  <h2>Create Account</h2>

  <?php if (!empty($errors)): ?>
    <div class="message error">
      <ul>
        <?php foreach ($errors as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php elseif ($success): ?>
    <div class="message success">
      🎉 Registration successful! <br> <a href="login.php">Click here to log in</a>
    </div>
  <?php endif; ?>

  <form method="post" autocomplete="off">
    <label for="name">First Name</label>
    <input type="text" id="name" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">

    <label for="surname">Surname</label>
    <input type="text" id="surname" name="surname" required value="<?= htmlspecialchars($_POST['surname'] ?? '') ?>">

    <label for="email">Email Address</label>
    <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <label for="confirm">Confirm Password</label>
    <input type="password" id="confirm" name="confirm" required>

    <div class="show-password-container">
      <label for="showPassword">Show Password</label>
      <input type="checkbox" id="showPassword" onclick="togglePasswordVisibility()">
    </div>

    <button type="submit">Register</button>
  </form>

  <p class="login-link">Already have an account? <a href="login.php">Log In</a></p>
</main>

<script>
function togglePasswordVisibility() {
  const password = document.getElementById('password');
  const confirm = document.getElementById('confirm');
  const type = password.type === 'password' ? 'text' : 'password';
  password.type = type;
  confirm.type = type;
}
</script>

<?php include 'footer.php'; ?>

</body>
</html>

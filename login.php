<?php
include 'db.php';
session_start();

$errors = [];

// If user is already logged in, redirect to homepage or dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Handle POST login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email']));
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $errors[] = "Please enter both email and password.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    } else {
        // Fetch user by email
        $stmt = $conn->prepare("SELECT id, name, surname, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $user['password'])) {
                // Login success - store user info in session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_surname'] = $user['surname'];
                $_SESSION['user_email'] = $user['email'];

                // Redirect to homepage or dashboard
                header('Location: index.php');
                exit;
            } else {
                $errors[] = "Incorrect password.";
            }
        } else {
            $errors[] = "No account found with that email.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login | Books By Azriel</title>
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
      background: #fddede;
      color: #c0392b;
    }

    p.signup-link {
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
  <h2>Log In</h2>

  <?php if (!empty($errors)): ?>
    <div class="message">
      <ul>
        <?php foreach ($errors as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" autocomplete="off">
    <label for="email">Email Address</label>
    <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <div class="show-password-container">
      <label for="showPassword">Show Password</label>
      <input type="checkbox" id="showPassword" onclick="togglePasswordVisibility()">
    </div>

    <button type="submit">Log In</button>
  </form>

  <p class="signup-link">Don't have an account? <a href="signup.php">Create one</a></p>
</main>

<script>
function togglePasswordVisibility() {
  const password = document.getElementById('password');
  const type = password.type === 'password' ? 'text' : 'password';
  password.type = type;
}
</script>

<?php include 'footer.php'; ?>

</body>
</html>

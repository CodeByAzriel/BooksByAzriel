<?php
include 'db.php'; 

$successMsg = '';
$errorMsg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        $errorMsg = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = "Please enter a valid email address.";
    } else {
        $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            $successMsg = "Your message has been sent. Thank you!";
            $name = $email = $message = '';
        } else {
            $errorMsg = "Something went wrong. Please try again.";
        }

        $stmt->close();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contact Us - Books By Azriel</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto&display=swap');

    body {
      font-family: 'Roboto', sans-serif;
      background: #fdf6f0;
      color: #3b2f2f;
      margin: 0;
      padding: 0;
    }

    main {
      max-width: 700px;
      margin: 60px auto;
      background: #fff8f1;
      padding: 40px;
      border-radius: 14px;
      box-shadow: 0 6px 18px rgba(107, 66, 38, 0.2);
    }

    h2 {
      font-family: 'Playfair Display', serif;
      font-size: 2.4rem;
      text-align: center;
      color: #6b4226;
      margin-bottom: 30px;
    }

    form label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
      color: #6b4226;
    }

    input[type="text"],
    input[type="email"],
    textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border-radius: 10px;
      border: 1px solid #c8b7ae;
      font-size: 1rem;
      background: #fffdfb;
    }

    textarea {
      resize: vertical;
      min-height: 120px;
    }

    button {
      background: #c46a27;
      color: #fdf6f0;
      font-weight: 700;
      padding: 14px 30px;
      font-size: 1.1rem;
      border-radius: 40px;
      border: none;
      cursor: pointer;
      box-shadow: 0 6px 18px rgba(196, 106, 39, 0.6);
      transition: background-color 0.3s ease;
    }

    button:hover {
      background: #a75a1e;
      box-shadow: 0 8px 22px rgba(167, 90, 30, 0.8);
    }

    .message {
      text-align: center;
      font-weight: bold;
      margin-bottom: 20px;
      font-size: 1.1rem;
    }

    .error {
      color: #e74c3c;
    }

    .success {
      color: #27ae60;
    }

    @media (max-width: 600px) {
      main {
        margin: 30px 20px;
        padding: 25px;
      }
    }
  </style>
</head>
<body>

<?php include 'header.php'; ?>

<main>
  <h2>Contact Us</h2>

  <?php if ($errorMsg): ?>
    <div class="message error"><?php echo htmlspecialchars($errorMsg); ?></div>
  <?php elseif ($successMsg): ?>
    <div class="message success"><?php echo htmlspecialchars($successMsg); ?></div>
  <?php endif; ?>

  <form method="post" action="contact.php">
    <label for="name">Name</label>
    <input type="text" name="name" id="name" required value="<?php echo htmlspecialchars($name ?? ''); ?>">

    <label for="email">Email</label>
    <input type="email" name="email" id="email" required value="<?php echo htmlspecialchars($email ?? ''); ?>">

    <label for="message">Message</label>
    <textarea name="message" id="message" required><?php echo htmlspecialchars($message ?? ''); ?></textarea>

    <button type="submit">Send Message</button>
  </form>
</main>

<?php include 'footer.php'; ?>

</body>
</html>

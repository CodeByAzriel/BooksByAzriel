<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Books By Azriel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto&display=swap" rel="stylesheet">

  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Roboto', sans-serif;
      background-color: #fdf6f0;
      color: #3b2f2f;
      line-height: 1.6;
    }

    a {
      text-decoration: none;
      color: inherit;
    }

    header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background-color: #6b4226;
      padding: 15px 30px;
      color: #fdf6f0;
      font-family: 'Playfair Display', serif;
      box-shadow: 0 4px 14px rgba(107,66,38,0.4);
      user-select: none;
      flex-wrap: nowrap;
    }

    .logo-title {
      display: flex;
      align-items: center;
      gap: 15px;
      flex: 0 1 auto;
    }

    .logo-title img {
      height: 90px;
      display: block;
    }

    .site-title {
      font-weight: 700;
      font-size: 2.4rem;
      margin: 0;
      color: #fdf6f0;
      text-shadow: 1px 1px 5px #523917;
      white-space: nowrap;
    }

    nav {
      display: flex;
      gap: 10px;
      flex: 0 0 auto;
      align-items: center;
    }

    nav a {
      display: inline-block;
      padding: 6px 16px;
      background-color: #5a3c17; /* darker brown */
      color: #fdf6f0;
      font-weight: 600;
      font-size: 0.9rem;
      border-radius: 20px;
      box-shadow: 0 3px 10px rgba(90,60,23, 0.6);
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
      text-align: center;
      white-space: nowrap;
    }

    nav a:hover,
    nav a:focus {
      background-color: #7c5723; /* lighter brown on hover */
      box-shadow: 0 5px 16px rgba(124,87,35, 0.8);
      outline: none;
    }

    @media (max-width: 600px) {
      header {
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
      }

      nav {
        flex-wrap: wrap;
        justify-content: center;
        width: 100%;
      }

      .logo-title {
        justify-content: center;
        width: 100%;
      }

      .site-title {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>

<header>
  <div class="logo-title">
    <a href="index.php" aria-label="Home">
      <img src="images/by-azriel-logo.png" alt="By Azriel Logo">
    </a>
    <h1 class="site-title">Books By Azriel 📚</h1>
  </div>

  <nav aria-label="Main navigation">
    <a href="index.php">Home</a>
    <a href="books.php">Browse Books</a>
    <a href="cart.php">Cart</a>
    <a href="about.php">About</a>

    <?php if (!empty($_SESSION['user_id'])): ?>
      <a href="logout.php">Log Out</a>
    <?php else: ?>
      <a href="signup.php">Sign Up</a>
      <a href="login.php">Log In</a>
    <?php endif; ?>

    <a href="contact.php">Contact</a>
  </nav>
</header>

<?php
include 'db.php';
session_start();

// Fetch 3 featured books (quantity > 0), latest created
$sqlFeaturedBooks = "SELECT * FROM books WHERE quantity > 0 ORDER BY created_at DESC LIMIT 3";
$resultFeaturedBooks = $conn->query($sqlFeaturedBooks);

// Fetch popular authors (top 5 by number of books)
$sqlPopularAuthors = "SELECT author FROM books WHERE quantity > 0 GROUP BY author ORDER BY COUNT(*) DESC LIMIT 5";
$resultPopularAuthors = $conn->query($sqlPopularAuthors);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Books By Azriel - Home of Book Lovers</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto&display=swap" rel="stylesheet">
  <style>
    /* Reset and base */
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
    /* Header styles */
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
      background-color: #5a3c17;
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
      background-color: #7c5723;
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

    /* Hero Section */
    .hero {
      background: url('images/Fantasy-library-2.jpg') center/cover no-repeat;
      color: #fff;
      height: 500px;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      position: relative;
    }
    .hero::after {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(107, 66, 38, 0.6);
      z-index: 0;
    }
    .hero-content {
      position: relative;
      z-index: 1;
      max-width: 600px;
    }
    .hero h1 {
      font-family: 'Playfair Display', serif;
      font-size: 2.8rem;
      margin-bottom: 1rem;
    }
    .hero p {
      font-size: 1.3rem;
      margin-bottom: 1.8rem;
    }
    .btn-primary {
      background-color: #c46a27;
      color: #fff;
      padding: 14px 36px;
      font-size: 1.1rem;
      border-radius: 40px;
      font-weight: 700;
      box-shadow: 0 6px 18px rgba(196, 106, 39, 0.6);
    }
    .btn-primary:hover {
      background-color: #a75a1e;
    }

    /* Sections */
    .section {
      max-width: 1000px;
      margin: 60px auto 40px;
      padding: 0 20px;
    }
    .section h2 {
      font-family: 'Playfair Display', serif;
      font-size: 2.2rem;
      color: #6b4226;
      margin-bottom: 30px;
      text-align: center;
    }

    /* Book Grid */
    .books-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 28px;
    }
    .book-card {
      background: #fff8f1;
      border-radius: 14px;
      padding: 15px;
      box-shadow: 0 6px 18px rgba(107,66,38,0.15);
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      transition: box-shadow 0.3s ease;
    }
    .book-card:hover {
      box-shadow: 0 10px 30px rgba(107,66,38,0.35);
    }
    .book-card img {
      max-width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 12px;
    }
    .book-title {
      font-weight: 700;
      font-size: 1.2rem;
      color: #6b4226;
    }
    .book-author {
      font-size: 1rem;
      color: #a77e54;
      margin: 6px 0;
      font-style: italic;
    }
    .book-price {
      font-weight: 700;
      color: #c46a27;
      font-size: 1.1rem;
    }
    .book-quantity {
      font-weight: 600;
      color: #e74c3c;
      margin: 10px 0;
    }
    .view-button {
      background-color: #6b4226;
      color: #fdf6f0;
      padding: 8px 20px;
      border-radius: 25px;
      font-weight: 600;
      font-size: 1rem;
      text-decoration: none;
      display: inline-block;
      margin-top: auto;
      transition: background-color 0.3s ease;
    }
    .view-button:hover {
      background-color: #a75a1e;
    }

    /* Authors Carousel */
    .authors-carousel {
      display: flex;
      gap: 20px;
      justify-content: center;
      flex-wrap: wrap;
      font-weight: 700;
      font-size: 1.2rem;
      color: #6b4226;
    }
    .author-item {
      background-color: #fff8f1;
      padding: 12px 25px;
      border-radius: 35px;
      box-shadow: 0 5px 15px rgba(107,66,38,0.15);
    }

    /* Quote Section */
    .quote-section {
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem;
      color: #6b4226;
      font-style: italic;
      max-width: 700px;
      margin: 80px auto 100px;
      text-align: center;
      padding: 0 15px;
    }

    /* Footer */
    footer {
      background: #6b4226;
      color: #fdf6f0;
      text-align: center;
      padding: 18px 10px;
      font-size: 0.95rem;
    }

    /* Responsive */
    @media (max-width: 500px) {
      .hero h1 {
        font-size: 2rem;
      }
      .hero p {
        font-size: 1.1rem;
      }
      .book-card img {
        height: 240px;
      }
      .section h2 {
        font-size: 1.8rem;
      }
    }
  </style>
</head>
<body>

<header>
  <div class="logo-title">
    <a href="index.php" aria-label="Home">
      <img src="images/by-azriel-logo.png" alt="By Azriel Logo" style="height:90px;">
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

<section class="hero">
  <div class="hero-content">
    <h1>For The Love of Books, By Azriel</h1>
    <p>Discover stories that speak to your soul. Carefully curated, lovingly presented.</p>
    <a href="books.php" class="btn-primary">Browse Books</a>
  </div>
</section>

<section class="section">
  <h2>Featured Books</h2>
  <div class="books-grid">
    <?php if ($resultFeaturedBooks && $resultFeaturedBooks->num_rows > 0): ?>
      <?php while ($book = $resultFeaturedBooks->fetch_assoc()): ?>
        <div class="book-card">
          <img src="<?= htmlspecialchars($book['image_url']) ?>" alt="<?= htmlspecialchars($book['title']) ?> cover">
          <div class="book-title"><?= htmlspecialchars($book['title']) ?></div>
          <div class="book-author">by <?= htmlspecialchars($book['author']) ?></div>
          <div class="book-price">R<?= number_format($book['price'], 2) ?></div>
          <?php if ($book['quantity'] <= 4 && $book['quantity'] > 0): ?>
            <div class="book-quantity">Only <?= (int)$book['quantity'] ?> left!</div>
          <?php endif; ?>
          <a class="view-button" href="book.php?id=<?= $book['id'] ?>">View Details</a>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No featured books available right now.</p>
    <?php endif; ?>
  </div>
</section>

<section class="section">
  <h2>Popular Authors</h2>
  <div class="authors-carousel">
    <?php if ($resultPopularAuthors && $resultPopularAuthors->num_rows > 0): ?>
      <?php while ($author = $resultPopularAuthors->fetch_assoc()): ?>
        <div class="author-item"><?= htmlspecialchars($author['author']) ?></div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No popular authors yet.</p>
    <?php endif; ?>
  </div>
</section>

<section class="quote-section">
  “A room without books is like a body without a soul.” — Marcus Tullius Cicero
</section>

<footer>
&copy; <?php echo date("Y"); ?> By Azriel. This is a personal project created for educational and portfolio purposes only. No real purchases are processed.

</footer>

</body>
</html>

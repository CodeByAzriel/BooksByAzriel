<?php
include 'db.php';


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid book ID.");
}

$bookId = (int) $_GET['id'];

$sql = "SELECT * FROM books WHERE id = $bookId LIMIT 1";
$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    die("Book not found.");
}

$book = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($book['title']); ?> - Book Details | Books By Azriel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto&display=swap');
    
    body {
      font-family: 'Roboto', sans-serif;
      margin: 0;
      background: #fdf6f0;
      color: #3b2f2f;
    }

    main {
      max-width: 1100px;
      margin: 60px auto;
      padding: 30px;
      background: #fff8f1;
      border-radius: 14px;
      box-shadow: 0 5px 18px rgba(107,66,38,0.2);
    }

    .book-details {
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
    }

    .book-details img {
      max-width: 340px;
      width: 100%;
      border-radius: 12px;
      box-shadow: 0 3px 12px rgba(0,0,0,0.15);
    }

    .book-info {
      flex: 1;
    }

    .book-info h2 {
      font-family: 'Playfair Display', serif;
      font-size: 2.4rem;
      color: #6b4226;
      margin-bottom: 12px;
    }

    .book-info p {
      font-size: 1.1rem;
      margin-bottom: 14px;
    }

    .price {
      font-weight: 700;
      color: #c46a27;
      font-size: 1.3rem;
      margin-bottom: 10px;
    }

    .low-stock {
      color: #e74c3c;
      font-weight: bold;
      margin-bottom: 12px;
    }

    form {
      margin-top: 20px;
    }

    input[type="number"] {
      padding: 8px;
      font-size: 1rem;
      width: 70px;
      margin-right: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    button {
      background: #c46a27;
      color: #fdf6f0;
      font-weight: bold;
      border: none;
      padding: 10px 18px;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background: #a7531c;
    }

    .back-button {
      display: inline-block;
      margin-top: 30px;
      color: #6b4226;
      font-weight: 600;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .back-button:hover {
      color: #c46a27;
    }

    .login-prompt {
      margin-top: 1rem;
      font-weight: bold;
      color: #c46a27;
    }

    .login-prompt a {
      color: #6b4226;
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .book-details {
        flex-direction: column;
        align-items: center;
      }
    }
  </style>
</head>
<body>

<?php include 'header.php'; ?>

<main>
  <div class="book-details">
    <img src="<?php echo htmlspecialchars($book['image_url']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">

    <div class="book-info">
      <h2><?php echo htmlspecialchars($book['title']); ?></h2>
      <p><strong>Author:</strong> <?php echo htmlspecialchars($book['author']); ?></p>
      <p><strong>Genre:</strong> <?php echo htmlspecialchars($book['genre']); ?></p>
      <p><?php echo nl2br(htmlspecialchars($book['description'])); ?></p>
      <p class="price">R<?php echo number_format($book['price'], 2); ?></p>

      <?php if ($book['quantity'] == 0): ?>
        <p class="low-stock">Out of Stock</p>
      <?php elseif ($book['quantity'] <= 4): ?>
        <p class="low-stock">Only <?php echo $book['quantity']; ?> left!</p>
      <?php endif; ?>

      <?php if ($book['quantity'] > 0): ?>
        <?php if (isset($_SESSION['user_id'])): ?>
          <!-- Logged in: show Add to Cart -->
          <form method="post" action="cart.php">
            <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
            <input type="number" name="quantity" value="1" min="1" max="<?php echo $book['quantity']; ?>" required>
            <button type="submit" name="add_to_cart">Add to Cart</button>
          </form>
        <?php else: ?>
          <!-- Not logged in: show login prompt -->
          <p class="login-prompt">
            Please <a href="login.php">log in</a> to add this book to your cart.
          </p>
        <?php endif; ?>
      <?php endif; ?>

      <a class="back-button" href="books.php">← Back to Books</a>
    </div>
  </div>
</main>

<?php include 'footer.php'; ?>

</body>
</html>

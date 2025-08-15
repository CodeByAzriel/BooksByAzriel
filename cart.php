<?php
session_start();
include 'db.php';

// ✅ Add to Cart Logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $bookId = (int)$_POST['book_id'];
    $quantity = (int)$_POST['quantity'];
    if ($quantity < 1) $quantity = 1;

    // Fetch book stock
    $result = $conn->query("SELECT quantity FROM books WHERE id = $bookId");
    if ($result && $result->num_rows > 0) {
        $book = $result->fetch_assoc();
        $availableQty = (int)$book['quantity'];

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$bookId])) {
            $_SESSION['cart'][$bookId] += $quantity;
            if ($_SESSION['cart'][$bookId] > $availableQty) {
                $_SESSION['cart'][$bookId] = $availableQty;
            }
        } else {
            $_SESSION['cart'][$bookId] = min($quantity, $availableQty);
        }
    }

    header("Location: cart.php");
    exit;
}

// ✅ Remove from Cart
if (isset($_GET['remove'])) {
    $removeId = (int)$_GET['remove'];
    if (isset($_SESSION['cart'][$removeId])) {
        unset($_SESSION['cart'][$removeId]);
    }
    header("Location: cart.php");
    exit;
}

// ✅ Checkout Redirect
if (isset($_POST['checkout'])) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php?redirect=payment.php");
        exit;
    } else {
        header("Location: payment.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Your Cart | Books By Azriel</title>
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
      max-width: 1100px;
      margin: 60px auto;
      background: #fff8f1;
      padding: 30px;
      border-radius: 14px;
      box-shadow: 0 5px 18px rgba(107, 66, 38, 0.2);
    }

    h2 {
      font-family: 'Playfair Display', serif;
      font-size: 2rem;
      margin-bottom: 25px;
      color: #6b4226;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 30px;
    }

    th, td {
      padding: 14px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #f0e1d3;
      color: #5a3c17;
      font-weight: 700;
    }

    td {
      font-size: 1rem;
    }

    .remove-btn {
      background: #e74c3c;
      color: white;
      padding: 6px 12px;
      border-radius: 6px;
      font-weight: bold;
      text-decoration: none;
      transition: background-color 0.3s ease;
    }

    .remove-btn:hover {
      background: #c0392b;
    }

    .total {
      text-align: right;
      font-size: 1.3rem;
      font-weight: 700;
      color: #c46a27;
      margin-top: 20px;
    }

    .empty-cart {
      font-size: 1.1rem;
      text-align: center;
      color: #6b4226;
      padding: 40px 0;
    }

    .checkout-button {
      background-color: #c46a27;
      color: #fdf6f0;
      border: none;
      padding: 12px 24px;
      font-weight: bold;
      border-radius: 8px;
      cursor: pointer;
      float: right;
      transition: background-color 0.3s ease;
      margin-top: 20px;
    }

    .checkout-button:hover {
      background-color: #a7531c;
    }

    @media (max-width: 768px) {
      table, thead, tbody, th, td, tr {
        display: block;
      }

      thead tr {
        display: none;
      }

      td {
        position: relative;
        padding-left: 50%;
        margin-bottom: 12px;
      }

      td::before {
        position: absolute;
        left: 10px;
        font-weight: bold;
        color: #6b4226;
        content: attr(data-label);
      }

      .total {
        text-align: center;
      }

      .checkout-button {
        float: none;
        display: block;
        width: 100%;
      }
    }
  </style>
</head>
<body>

<?php include 'header.php'; ?>

<main>
  <h2>Your Shopping Cart</h2>

  <?php if (empty($_SESSION['cart'])): ?>
    <p class="empty-cart">Your cart is currently empty. Browse some books and add them to your collection! 📚</p>
  <?php else: ?>
    <?php
      $total = 0;
      echo "<table><thead><tr><th>Book</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Action</th></tr></thead><tbody>";

      foreach ($_SESSION['cart'] as $bookId => $qty) {
          $bookQuery = $conn->query("SELECT * FROM books WHERE id = $bookId");
          if ($bookQuery && $bookQuery->num_rows > 0) {
              $book = $bookQuery->fetch_assoc();
              $subtotal = $book['price'] * $qty;
              $total += $subtotal;

              echo "<tr>";
              echo "<td data-label='Book'>" . htmlspecialchars($book['title']) . "</td>";
              echo "<td data-label='Price'>R" . number_format($book['price'], 2) . "</td>";
              echo "<td data-label='Quantity'>" . (int)$qty . "</td>";
              echo "<td data-label='Subtotal'>R" . number_format($subtotal, 2) . "</td>";
              echo "<td data-label='Action'><a class='remove-btn' href='cart.php?remove=$bookId' onclick='return confirm(\"Remove this book from cart?\")'>Remove</a></td>";
              echo "</tr>";
          }
      }

      echo "</tbody></table>";
      echo "<div class='total'>Total: R" . number_format($total, 2) . "</div>";
    ?>

    <form method="post">
      <button type="submit" name="checkout" class="checkout-button">Proceed to Checkout</button>
    </form>
  <?php endif; ?>
</main>

<?php include 'footer.php'; ?>

</body>
</html>

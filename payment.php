<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay_now'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $method = $_POST['payment_method'];
    $card = trim($_POST['card_number'] ?? '');
    $exp_date = trim($_POST['expiry_date'] ?? '');
    $cvv = trim($_POST['cvv'] ?? '');

    // Validate required fields depending on payment method
    if ($name === '' || $email === '' || $address === '') {
        $errors[] = "Please fill in all required fields.";
    }
    if ($method === 'card' && ($card === '' || $exp_date === '' || $cvv === '')) {
        $errors[] = "Please fill in all card details.";
    }

    if (empty($errors)) {
        foreach ($_SESSION['cart'] as $bid => $qty) {
            $bid = (int)$bid;
            $qty = (int)$qty;
            $r = $conn->query("SELECT quantity FROM books WHERE id=$bid");
            if ($r && $r->num_rows > 0) {
                $b = $r->fetch_assoc();
                if ((int)$b['quantity'] >= $qty) {
                    $stmt = $conn->prepare("INSERT INTO orders (book_id, quantity, order_date, customer_name, customer_email, status) VALUES (?, ?, NOW(), ?, ?, 'Processing')");
                    $stmt->bind_param("iiss", $bid, $qty, $name, $email);
                    $stmt->execute();
                    $conn->query("UPDATE books SET quantity = quantity - $qty WHERE id = $bid");
                }
            }
        }
        unset($_SESSION['cart']);
        header("Location: thank_you.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Checkout | Books By Azriel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    body {
      font-family: 'Roboto', sans-serif;
      background: #fdf6f0;
      margin: 0;
      color: #3b2f2f;
    }
    main {
      max-width: 700px;
      margin: 60px auto;
      background: #fff8f1;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 5px 18px rgba(107, 66, 38, 0.2);
    }
    h2 {
      font-family: 'Playfair Display', serif;
      color: #6b4226;
      font-size: 2rem;
      margin-bottom: 25px;
    }
    label {
      display: block;
      margin-top: 14px;
      font-weight: bold;
    }
    input, select {
      width: 100%;
      padding: 10px;
      margin-top: 6px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1rem;
      box-sizing: border-box;
    }
    .card-section {
      margin-top: 20px;
      display: none; /* Initially hidden, shown via JS when payment_method = card */
    }
    .card-row {
      display: flex;
      gap: 10px;
    }
    .card-row input {
      flex: 1;
    }
    button {
      margin-top: 25px;
      background: #c46a27;
      color: #fff;
      padding: 12px 24px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      transition: background 0.3s ease;
      width: 100%;
      font-size: 1.1rem;
    }
    button:disabled {
      background: #ccc;
      cursor: not-allowed;
    }
    button:hover:not(:disabled) {
      background: #a7531c;
    }
    .error {
      color: #e74c3c;
      font-weight: bold;
      margin-top: 10px;
    }
    @media (max-width: 480px) {
      .card-row {
        flex-direction: column;
      }
    }
  </style>
  <script>
    function toggleCardFields() {
      const paymentMethod = document.querySelector('[name="payment_method"]').value;
      const cardSection = document.getElementById('card-section');
      cardSection.style.display = paymentMethod === 'card' ? 'block' : 'none';
      validateForm();
    }
    function validateForm() {
      const f = document.forms['checkoutForm'];
      const btn = document.getElementById('payBtn');
      const nameFilled = f.name.value.trim() !== '';
      const emailFilled = f.email.value.trim() !== '';
      const addressFilled = f.address.value.trim() !== '';
      const paymentMethod = f.payment_method.value;
      const cardNumFilled = f.card_number.value.trim() !== '';
      const expDateFilled = f.expiry_date.value.trim() !== '';
      const cvvFilled = f.cvv.value.trim() !== '';

      if (paymentMethod === 'card') {
        btn.disabled = !(nameFilled && emailFilled && addressFilled && cardNumFilled && expDateFilled && cvvFilled);
      } else {
        btn.disabled = !(nameFilled && emailFilled && addressFilled);
      }
    }
    document.addEventListener('DOMContentLoaded', () => {
      document.forms['checkoutForm'].addEventListener('input', validateForm);
      document.querySelector('[name="payment_method"]').addEventListener('change', toggleCardFields);
      toggleCardFields();
    });
  </script>
</head>
<body>
<?php include 'header.php'; ?>
<main>
  <h2>Checkout</h2>
  <?php if (!empty($errors)): ?>
    <div class="error"><?= implode('<br>', $errors) ?></div>
  <?php endif; ?>
  <form name="checkoutForm" method="post" novalidate>
    <label for="name">Full Name</label>
    <input id="name" type="text" name="name" required>

    <label for="email">Email</label>
    <input id="email" type="email" name="email" required>

    <label for="address">Shipping Address</label>
    <input id="address" type="text" name="address" required>

    <label for="payment_method">Payment Method</label>
    <select id="payment_method" name="payment_method" required>
      <option value="card">Card</option>
      <option value="cod">Cash on Delivery</option>
    </select>

    <div id="card-section" class="card-section">
      <label for="card_number">Card Number</label>
      <input id="card_number" type="text" name="card_number" maxlength="16" placeholder="1234 5678 9012 3456" autocomplete="off">

      <div class="card-row">
        <div style="flex: 1;">
          <label for="expiry_date">Expiry Date</label>
          <input id="expiry_date" type="text" name="expiry_date" maxlength="5" placeholder="MM/YY" autocomplete="off">
        </div>
        <div style="flex: 1;">
          <label for="cvv">CVV</label>
          <input id="cvv" type="text" name="cvv" maxlength="4" placeholder="123" autocomplete="off">
        </div>
      </div>
    </div>

    <button type="submit" name="pay_now" id="payBtn" disabled>Pay Now</button>
  </form>
</main>
<?php include 'footer.php'; ?>
</body>
</html>

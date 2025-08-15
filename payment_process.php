<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simulate order saving
    $address = htmlspecialchars($_POST['address']);
    $shipping = $_POST['shipping'];
    $payment = $_POST['payment'];

    // You can save order to DB here

    // Clear cart
    unset($_SESSION['cart']);

    header("Location: thank_you.php");
    exit;
} else {
    header("Location: cart.php");
    exit;
}

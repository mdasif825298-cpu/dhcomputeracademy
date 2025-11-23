<?php
require_once 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=checkout.php");
    exit;
}

if (empty($_SESSION['cart'])) {
    header("Location: products.php");
    exit;
}

$pageTitle = "Checkout";
$user_id = $_SESSION['user_id'];
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Mock Payment Processing
    $payment_method = $_POST['payment_method'];
    $transaction_id = 'TXN-' . strtoupper(uniqid());
    $payment_status = 'completed'; // Simulate success

    // Create Order
    $sql = "INSERT INTO orders (user_id, total_amount, payment_status, transaction_id) VALUES ($user_id, $total, '$payment_status', '$transaction_id')";

    if ($conn->query($sql) === TRUE) {
        $order_id = $conn->insert_id;

        // Insert Order Items
        foreach ($_SESSION['cart'] as $prod_id => $item) {
            $price = $item['price'];
            $conn->query("INSERT INTO order_items (order_id, product_id, price) VALUES ($order_id, $prod_id, $price)");
        }

        // Clear Cart
        unset($_SESSION['cart']);

        header("Location: order-success.php?id=$order_id");
        exit;
    } else {
        $error = "Error creating order: " . $conn->error;
    }
}

include 'includes/header.php';
?>

<div class="container mt-5">
    <h2 class="mb-4">Checkout</h2>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Payment Details</h5>
                </div>
                <div class="card-body">
                    <form method="POST" id="checkoutForm">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="card" value="card"
                                checked>
                            <label class="form-check-label" for="card">
                                Credit/Debit Card (Stripe Mock)
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="paypal"
                                value="paypal">
                            <label class="form-check-label" for="paypal">
                                PayPal (Mock)
                            </label>
                        </div>

                        <!-- Mock Card Inputs -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-outline">
                                    <input type="text" class="form-control" placeholder="Card Number" />
                                    <label class="form-label">Card Number</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-outline">
                                    <input type="text" class="form-control" placeholder="MM/YY" />
                                    <label class="form-label">Expiry</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-outline">
                                    <input type="text" class="form-control" placeholder="CVV" />
                                </div>

                                <?php include 'includes/footer.php'; ?>
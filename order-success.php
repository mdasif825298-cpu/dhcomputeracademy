<?php
require_once 'includes/config.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$order_id = $_GET['id'];
$pageTitle = "Order Confirmed";
include 'includes/header.php';
?>

<div class="container mt-5 text-center"
    style="min-height: 60vh; display: flex; flex-direction: column; justify-content: center;">
    <div class="mb-4">
        <i class="fas fa-check-circle text-success fa-5x"></i>
    </div>
    <h1 class="mb-3">Thank You!</h1>
    <h4 class="mb-4">Your order #<?php echo $order_id; ?> has been placed successfully.</h4>
    <p class="lead mb-4">You can download your products from your profile page.</p>

    <div>
        <a href="profile.php" class="btn btn-primary btn-lg me-2">Go to My Profile</a>
        <a href="products.php" class="btn btn-outline-secondary btn-lg">Continue Shopping</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
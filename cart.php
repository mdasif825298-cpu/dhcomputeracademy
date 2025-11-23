<?php
require_once 'includes/config.php';
$pageTitle = "Shopping Cart";

// Handle Remove
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

include 'includes/header.php';
?>

<div class="page-header text-center">
    <div class="container">
        <h1 class="fw-bold">Your Cart</h1>
        <p class="text-muted">Review your items before checkout</p>
    </div>
</div>

<div class="container mb-5">
    <?php if (empty($_SESSION['cart'])): ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
            <h3 class="text-muted">Your cart is empty</h3>
            <a href="products.php" class="btn btn-primary btn-lg mt-3">Start Shopping</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4 py-3">Product</th>
                                        <th class="py-3">Price</th>
                                        <th class="py-3 text-end pe-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $total = 0;
                                    foreach ($_SESSION['cart'] as $id => $item) {
                                        $total += $item['price'];
                                        $img_src = $item['image'] ? 'assets/uploads/' . $item['image'] : 'https://via.placeholder.com/50';
                                        ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <img src="<?php echo $img_src; ?>" class="rounded me-3 shadow-sm"
                                                        style="width: 60px; height: 60px; object-fit: cover;">
                                                    <div>
                                                        <h6 class="mb-0 fw-bold"><?php echo $item['title']; ?></h6>
                                                        <small class="text-muted">Digital Download</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="fw-bold text-primary">₹<?php echo $item['price']; ?></td>
                                            <td class="text-end pe-4">
                                                <a href="cart.php?remove=<?php echo $id; ?>"
                                                    class="btn btn-link text-danger p-0" data-mdb-toggle="tooltip"
                                                    title="Remove item">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-4">Order Summary</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span>₹<?php echo number_format($total, 2); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Tax (5%)</span>
                            <span>₹<?php echo number_format($total * 0.05, 2); ?></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="h5 fw-bold">Total</span>
                            <span class="h5 fw-bold text-primary">₹<?php echo number_format($total * 1.05, 2); ?></span>
                        </div>

                        <div class="mb-3">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Promo Code">
                                <button class="btn btn-outline-secondary" type="button">Apply</button>
                            </div>
                        </div>

                        <a href="checkout.php" class="btn btn-primary btn-lg btn-block shadow-sm">
                            Proceed to Checkout <i class="fas fa-arrow-right ms-2"></i>
                        </a>

                        <div class="mt-3 text-center">
                            <small class="text-muted"><i class="fas fa-lock me-1"></i> Secure Checkout</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
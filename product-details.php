<?php
require_once 'includes/config.php';

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM products WHERE id = $id AND status='active'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    header("Location: products.php");
    exit;
}

$product = $result->fetch_assoc();
$pageTitle = $product['title'];

// Handle Add to Cart
if (isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $product_id = $product['id'];
    if (isset($_SESSION['cart'][$product_id])) {
        // Product already in cart
    } else {
        $_SESSION['cart'][$product_id] = [
            'title' => $product['title'],
            'price' => $product['price'],
            'image' => $product['image']
        ];
    }
    $msg = "Product added to cart!";
}

include 'includes/header.php';
?>

<div class="container mt-5">
    <?php if (isset($msg)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $msg; ?>
            <button type="button" class="btn-close" data-mdb-dismiss="alert" aria-label="Close"></button>
            <a href="cart.php" class="alert-link">View Cart</a>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-6 mb-4">
            </button>
            </form>

            <hr class="my-4">

            <div class="d-flex align-items-center">
                <i class="fas fa-shield-alt fa-2x text-success me-3"></i>
                <div>
                    <h6 class="mb-0">Secure Payment</h6>
                    <small class="text-muted">Your payment information is safe with us.</small>
                </div>
            </div>
            <div class="d-flex align-items-center mt-3">
                <i class="fas fa-download fa-2x text-info me-3"></i>
                <div>
                    <h6 class="mb-0">Instant Download</h6>
                    <small class="text-muted">Get access to your files immediately after purchase.</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products (Simple implementation: same category) -->
    <div class="mt-5">
        <h3>Related Products</h3>
        <div class="row mt-3">
            <?php
            $cat = $conn->real_escape_string($product['category']);
            $sql_related = "SELECT * FROM products WHERE category='$cat' AND id != $id AND status='active' LIMIT 3";
            $result_related = $conn->query($sql_related);

            if ($result_related->num_rows > 0) {
                while ($rel = $result_related->fetch_assoc()) {
                    $rel_img = $rel['image'] ? 'assets/uploads/' . $rel['image'] : 'https://via.placeholder.com/300';
                    echo '<div class="col-md-4 mb-3">
                            <div class="card">
                                <img src="' . $rel_img . '" class="card-img-top" style="height: 200px; object-fit: cover;">
                                <div class="card-body">
                                    <h5 class="card-title">' . $rel['title'] . '</h5>
                                    <p class="card-text">₹' . $rel['price'] . '</p>
                                    <a href="product-details.php?id=' . $rel['id'] . '" class="btn btn-sm btn-outline-primary">View</a>
                                </div>
                            </div>
                          </div>';
                }
            } else {
                echo "<p>No related products found.</p>";
            }
            ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
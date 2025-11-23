<?php
require_once 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$pageTitle = "My Wishlist";

// Handle Remove
if (isset($_GET['remove'])) {
    $wishlist_id = $_GET['remove'];
    $conn->query("DELETE FROM wishlist WHERE id=$wishlist_id AND user_id=$user_id");
    header("Location: wishlist.php");
    exit;
}

// Handle Add (if passed via GET)
if (isset($_GET['add'])) {
    $product_id = $_GET['add'];
    // Check if already exists
    $check = $conn->query("SELECT id FROM wishlist WHERE user_id=$user_id AND product_id=$product_id");
    if ($check->num_rows == 0) {
        $conn->query("INSERT INTO wishlist (user_id, product_id) VALUES ($user_id, $product_id)");
    }
    header("Location: wishlist.php");
    exit;
}

include 'includes/header.php';
?>

<div class="page-header text-center">
    <div class="container">
        <h1 class="fw-bold">My Wishlist</h1>
        <p class="text-muted">Saved items for later</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <?php
        $sql = "SELECT w.id as wishlist_id, p.* FROM wishlist w JOIN products p ON w.product_id = p.id WHERE w.user_id = $user_id ORDER BY w.created_at DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $img_src = $row['image'] ? 'assets/uploads/' . $row['image'] : 'https://via.placeholder.com/300';
                ?>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="bg-image hover-overlay ripple" data-mdb-ripple-color="light">
                            <img src="<?php echo $img_src; ?>" class="card-img-top" style="height: 200px; object-fit: cover;" />
                            <a href="product-details.php?id=<?php echo $row['id']; ?>">
                                <div class="mask" style="background-color: rgba(251, 251, 251, 0.15);"></div>
                            </a>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold"><?php echo $row['title']; ?></h5>
                            <p class="card-text text-primary fw-bold">₹<?php echo $row['price']; ?></p>
                            <div class="mt-auto d-grid gap-2">
                                <a href="product-details.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">View
                                    Product</a>
                                <a href="wishlist.php?remove=<?php echo $row['wishlist_id']; ?>"
                                    class="btn btn-outline-danger btn-sm">Remove</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='col-12 text-center py-5'>
                    <i class='far fa-heart fa-4x text-muted mb-3'></i>
                    <h4 class='text-muted'>Your wishlist is empty</h4>
                    <a href='products.php' class='btn btn-primary mt-3'>Browse Products</a>
                  </div>";
        }
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
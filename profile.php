<?php
require_once 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$pageTitle = "My Profile";

include 'includes/header.php';
?>

<div class="bg-primary text-white py-5 mb-5"
    style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));">
    <div class="container">
        <div class="d-flex align-items-center">
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user_name); ?>&background=random&size=128"
                class="rounded-circle border border-4 border-white shadow me-4">
            <div>
                <h2 class="fw-bold mb-1">Welcome, <?php echo $user_name; ?>!</h2>
                <p class="mb-0 opacity-75"><i
                        class="fas fa-user-tag me-2"></i><?php echo ucfirst($_SESSION['user_role']); ?> Account</p>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <div class="col-lg-3 mb-4">
            <div class="card shadow-sm border-0">
                <div class="list-group list-group-flush rounded-3">
                    <a href="profile.php" class="list-group-item list-group-item-action active" aria-current="true">
                        <i class="fas fa-shopping-bag me-2"></i> My Orders
                    </a>
                    <a href="account-settings.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-user-cog me-2"></i> Account Settings
                    </a>
                    <a href="wishlist.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-heart me-2"></i> Wishlist
                    </a>
                    <a href="logout.php" class="list-group-item list-group-item-action text-danger">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Recent Orders & Downloads</h5>
                </div>
                <div class="card-body">
                    <?php
                    $sql = "SELECT o.id as order_id, o.total_amount, o.created_at, o.payment_status, 
                                   oi.product_id, p.title, p.file_path, p.image 
                            FROM orders o 
                            JOIN order_items oi ON o.id = oi.order_id 
                            JOIN products p ON oi.product_id = p.id 
                            WHERE o.user_id = $user_id 
                            ORDER BY o.created_at DESC";

                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        $current_order = null;
                        while ($row = $result->fetch_assoc()) {
                            if ($current_order != $row['order_id']) {
                                if ($current_order !== null)
                                    echo "</div></div>"; // Close previous order
                                $current_order = $row['order_id'];

                                $status_badge = $row['payment_status'] == 'completed' ? 'badge-success' : 'badge-warning';

                                echo "<div class='card mb-3 border'>";
                                echo "<div class='card-header bg-light d-flex justify-content-between align-items-center'>";
                                echo "<div><strong>Order #{$row['order_id']}</strong> <span class='text-muted mx-2'>|</span> <small>{$row['created_at']}</small></div>";
                                echo "<div><span class='fw-bold me-3'>₹{$row['total_amount']}</span><span class='badge {$status_badge} rounded-pill'>" . ucfirst($row['payment_status']) . "</span></div>";
                                echo "</div>";
                                echo "<div class='card-body p-0'>";
                            }

                            $img_src = $row['image'] ? 'assets/uploads/' . $row['image'] : 'https://via.placeholder.com/50';

                            echo "<div class='d-flex justify-content-between align-items-center p-3 border-bottom'>";
                            echo "<div class='d-flex align-items-center'>";
                            echo "<img src='{$img_src}' class='rounded me-3' style='width: 50px; height: 50px; object-fit: cover;'>";
                            echo "<span class='fw-bold'>{$row['title']}</span>";
                            echo "</div>";

                            if ($row['payment_status'] == 'completed' && $row['file_path']) {
                                echo "<a href='download.php?file={$row['file_path']}' class='btn btn-success btn-sm btn-rounded shadow-sm'><i class='fas fa-download me-1'></i> Download</a>";
                            } else {
                                echo "<span class='text-muted small'><i class='fas fa-clock me-1'></i> Processing</span>";
                            }
                            echo "</div>";
                        }
                        echo "</div></div>"; // Close last order
                    } else {
                        echo "<div class='text-center py-5'>
                                <img src='https://cdn-icons-png.flaticon.com/512/2038/2038854.png' width='100' class='mb-3 opacity-50'>
                                <h5 class='text-muted'>No orders yet</h5>
                                <a href='products.php' class='btn btn-primary mt-2'>Browse Products</a>
                              </div>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
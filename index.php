<?php
require_once 'includes/config.php';
$pageTitle = "Home";
include 'includes/header.php';
?>

<!-- Hero Section -->
<div class="hero-section text-center">
    <div class="container">
        <div class="hero-content">
            <h1 class="display-3 fw-bold mb-4">Unlock Your Potential</h1>
            <h4 class="mb-4 opacity-75">Premium Digital Resources for Modern Developers</h4>
            <div class="d-flex justify-content-center gap-3">
                <a class="btn btn-light btn-lg px-5 text-primary fw-bold" href="products.php" role="button">Explore
                    Products</a>
                <a class="btn btn-outline-light btn-lg px-5" href="#featured" role="button">Learn More</a>
            </div>
        </div>
    </div>
</div>

<!-- Featured Products -->
<div class="container mt-5" id="featured">
    <div class="text-center mb-5 fade-in-up">
        <h6 class="text-primary fw-bold text-uppercase ls-2">Best Sellers</h6>
        <h2 class="fw-bold">Featured Products</h2>
    </div>

    <div class="row">
        <?php
        $sql = "SELECT * FROM products WHERE status='active' ORDER BY created_at DESC LIMIT 3";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $delay = 0;
            while ($row = $result->fetch_assoc()) {
                $img_src = $row['image'] ? 'assets/uploads/' . $row['image'] : 'https://via.placeholder.com/300';
                $delay += 0.2;
                ?>
                <div class="col-lg-4 col-md-6 mb-4"
                    style="animation: fadeInUp 0.8s ease-out <?php echo $delay; ?>s forwards; opacity: 0;">
                    <div class="card h-100">
                        <div class="bg-image hover-overlay ripple" data-mdb-ripple-color="light">
                            <img src="<?php echo $img_src; ?>" class="card-img-top" style="height: 250px; object-fit: cover;" />
                            <a href="product-details.php?id=<?php echo $row['id']; ?>">
                                <div class="mask" style="background-color: rgba(251, 251, 251, 0.15);"></div>
                            </a>
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold"><?php echo $row['title']; ?></h5>
                            <p class="card-text text-muted text-truncate"><?php echo $row['description']; ?></p>
                            <h4 class="text-primary mb-3">₹<?php echo $row['price']; ?></h4>
                            <a href="product-details.php?id=<?php echo $row['id']; ?>"
                                class="btn btn-primary btn-rounded w-100">View Details</a>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='col-12 text-center'><p>No products found.</p></div>";
        }
        ?>
    </div>
    <div class="text-center mt-4 mb-5">
        <a href="products.php" class="btn btn-outline-primary btn-lg btn-rounded">View All Products</a>
    </div>
</div>

<!-- Features/Stats Section -->
<div class="bg-light py-5 mb-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <i class="fas fa-bolt fa-3x text-warning mb-3"></i>
                <h5>Instant Access</h5>
                <p class="text-muted">Download your files immediately after purchase.</p>
            </div>
            <div class="col-md-4 mb-4">
                <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                <h5>Secure Payment</h5>
                <p class="text-muted">100% secure payments via Stripe & PayPal.</p>
            </div>
            <div class="col-md-4 mb-4">
                <i class="fas fa-headset fa-3x text-info mb-3"></i>
                <h5>24/7 Support</h5>
                <p class="text-muted">We are here to help you anytime.</p>
            </div>
        </div>
    </div>
</div>

<!-- Testimonials Section -->
<div class="container mb-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">What Our Students Say</h2>
    </div>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="testimonial-card shadow-sm h-100">
                <div class="text-center">
                    <img src="https://ui-avatars.com/api/?name=Anna+Deynah&background=random"
                        class="rounded-circle mb-3" width="60">
                    <h5 class="mb-1">Anna Deynah</h5>
                    <small class="text-muted">Web Developer</small>
                </div>
                <p class="text-center mt-3 text-muted">
                    "The resources here are top-notch. Saved me hours of coding time!"
                </p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="testimonial-card shadow-sm h-100">
                <div class="text-center">
                    <img src="https://ui-avatars.com/api/?name=John+Doe&background=random" class="rounded-circle mb-3"
                        width="60">
                    <h5 class="mb-1">John Doe</h5>
                    <small class="text-muted">Freelancer</small>
                </div>
                <p class="text-center mt-3 text-muted">
                    "Highly recommended for anyone looking for quality digital assets."
                </p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="testimonial-card shadow-sm h-100">
                <div class="text-center">
                    <img src="https://ui-avatars.com/api/?name=Maria+Kate&background=random" class="rounded-circle mb-3"
                        width="60">
                    <h5 class="mb-1">Maria Kate</h5>
                    <small class="text-muted">Student</small>
                </div>
                <p class="text-center mt-3 text-muted">
                    "Great support team and affordable prices. Will buy again!"
                </p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
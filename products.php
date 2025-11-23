<?php
require_once 'includes/config.php';
$pageTitle = "Products";
include 'includes/header.php';
?>

<div class="page-header text-center">
    <div class="container">
        <h1 class="fw-bold">Our Products</h1>
        <p class="text-muted lead">Explore our collection of premium digital assets</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3 mb-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">Filters</h5>
                    <form action="" method="GET">
                        <div class="mb-3">
                            <label class="form-label">Search</label>
                            <div class="input-group">
                                <input type="search" class="form-control" name="search" placeholder="Keyword..."
                                    value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="cat1" checked>
                                <label class="form-check-label" for="cat1">All Categories</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="cat2">
                                <label class="form-check-label" for="cat2">Templates</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="cat3">
                                <label class="form-check-label" for="cat3">E-books</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Price Range</label>
                            <input type="range" class="form-range" min="0" max="100" id="customRange2">
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="col-lg-9">
            <div class="row">
                <?php
                $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
                $sql = "SELECT * FROM products WHERE status='active'";
                if ($search) {
                    $sql .= " AND (title LIKE '%$search%' OR description LIKE '%$search%')";
                }
                $sql .= " ORDER BY created_at DESC";

                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    $delay = 0;
                    while ($row = $result->fetch_assoc()) {
                        $img_src = $row['image'] ? 'assets/uploads/' . $row['image'] : 'https://via.placeholder.com/300';
                        $delay += 0.1;
                        ?>
                        <div class="col-md-6 col-xl-4 mb-4"
                            style="animation: fadeInUp 0.5s ease-out <?php echo $delay; ?>s forwards; opacity: 0;">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="bg-image hover-overlay ripple" data-mdb-ripple-color="light">
                                    <img src="<?php echo $img_src; ?>" class="card-img-top"
                                        style="height: 200px; object-fit: cover;" />
                                    <a href="product-details.php?id=<?php echo $row['id']; ?>">
                                        <div class="mask" style="background-color: rgba(251, 251, 251, 0.15);"></div>
                                    </a>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-light text-dark"><?php echo $row['category']; ?></span>
                                        <span class="text-muted small"><i class="far fa-clock me-1"></i>New</span>
                                    </div>
                                    <h5 class="card-title fw-bold"><?php echo $row['title']; ?></h5>
                                    <p class="card-text text-muted text-truncate"><?php echo $row['description']; ?></p>
                                    <div class="mt-auto d-flex justify-content-between align-items-center">
                                        <h4 class="text-primary mb-0">₹<?php echo $row['price']; ?></h4>
                                        <a href="product-details.php?id=<?php echo $row['id']; ?>"
                                            class="btn btn-outline-primary btn-sm btn-rounded">
                                            <i class="fas fa-shopping-cart me-1"></i> Buy
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<div class='col-12 text-center py-5'><h4 class='text-muted'>No products found matching your criteria.</h4></div>";
                }
                ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
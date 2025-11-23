<?php
require_once 'includes/config.php';
$pageTitle = "Contact Us";

$msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Mock sending email
    $msg = "Thank you for contacting us! We will get back to you shortly.";
}

include 'includes/header.php';
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Contact Us</h2>

    <?php if ($msg): ?>
        <div class="alert alert-success"><?php echo $msg; ?></div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form method="POST">
                        <div class="form-outline mb-4">
                            <input type="text" id="name" name="name" class="form-control" required />
                            <label class="form-label" for="name">Name</label>
                        </div>

                        <div class="form-outline mb-4">
                            <input type="email" id="email" name="email" class="form-control" required />
                            <label class="form-label" for="email">Email address</label>
                        </div>

                        <div class="form-outline mb-4">
                            <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                            <label class="form-label" for="message">Message</label>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block mb-4">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
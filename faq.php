<?php
require_once 'includes/config.php';
$pageTitle = "FAQ";
include 'includes/header.php';
?>

<div class="container mt-5">
    <h2 class="text-center mb-5">Frequently Asked Questions</h2>

    <div class="accordion" id="accordionExample">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseOne"
                    aria-expanded="true" aria-controls="collapseOne">
                    How do I download my products?
                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                data-mdb-parent="#accordionExample">
                <div class="accordion-body">
                    After purchasing, go to your <strong>Profile</strong> page. You will see a list of your orders and a
                    "Download" button next to each product.
                </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse"
                    data-mdb-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    What payment methods do you accept?
                </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                data-mdb-parent="#accordionExample">
                <div class="accordion-body">
                    We accept all major credit/debit cards via Stripe and PayPal.
                </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse"
                    data-mdb-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    Can I get a refund?
                </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                data-mdb-parent="#accordionExample">
                <div class="accordion-body">
                    Since our products are digital downloads, we generally do not offer refunds. However, if you face
                    technical issues, please contact support.
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
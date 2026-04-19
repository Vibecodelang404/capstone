<?php
$pageTitle = "Kakai's Kutkutin System";
$basePath = "./";
include './includes/header.php';
?>
<main class="container py-5">
    <div class="hero-panel mb-4">
        <div class="row g-4 align-items-center">
            <div class="col-lg-8">
                <div class="text-uppercase small fw-semibold opacity-75">Capstone Title</div>
                <h1 class="display-6 fw-bold mb-3">Kakai's Kutkutin Wholesale and Retail System</h1>
                <p class="mb-0 opacity-75">Responsive web-based POS, inventory management, sales control, and profitability analytics built with PHP, MySQL, Bootstrap, Bootstrap Table, SweetAlert2, and Chart.js.</p>
            </div>
            <div class="col-lg-4">
                <div class="section-card">
                    <div class="fw-bold mb-3">Open a dashboard</div>
                    <div class="d-grid gap-2">
                        <a href="./admin/dashboard.php" class="btn btn-primary">Admin Dashboard</a>
                        <a href="./cashier/pos.php" class="btn btn-success">Cashier POS</a>
                        <a href="./stockman/inventory.php" class="btn btn-warning">Stockman Inventory</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include './includes/footer.php'; ?>

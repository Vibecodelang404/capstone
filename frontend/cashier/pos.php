<?php
$pageTitle = "Cashier POS | Kakai's Kutkutin";
$basePath = "../";
$pageScripts = ["../assets/js/pos.js"];
include '../includes/header.php';
?>
<div class="app-shell">
    <aside class="app-sidebar">
        <div class="app-brand">
            <small class="text-uppercase fw-semibold">Cashier Dashboard</small>
            <h3 class="fw-bold mt-2 mb-1">Quick POS Panel</h3>
            <p class="mb-0 small">Fast selling and easy transaction recording for daily operations.</p>
        </div>
        <nav>
            <a class="sidebar-link active" href="#cashier-dashboard"><i class="bi bi-grid-fill"></i><span>Dashboard</span></a>
            <a class="sidebar-link" href="#sales-panel"><i class="bi bi-cart3"></i><span>Sales (POS)</span></a>
            <a class="sidebar-link" href="#transaction-history"><i class="bi bi-clock-history"></i><span>Transaction History</span></a>
        </nav>
        <div class="sidebar-footer mt-4 pt-3 border-top border-secondary-subtle">
            <div class="small">Role: Cashier</div>
            <div class="small">Focused on speed and accuracy</div>
        </div>
    </aside>

    <main class="app-main">
        <div class="topbar">
            <div class="hero-panel flex-grow-1">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                    <div>
                        <div class="text-uppercase small fw-semibold opacity-75">Daily Selling Workspace</div>
                        <h1 class="h3 fw-bold mb-2" id="cashier-dashboard">Simple, responsive, and cashier-friendly POS</h1>
                        <p class="mb-0 opacity-75">Retail sales are per pack, wholesale sales are per box, and totals adjust automatically before confirming.</p>
                    </div>
                    <div class="metric-chip bg-white text-dark">
                        <i class="bi bi-lightning-charge-fill"></i>
                        <span>Fast selling flow</span>
                    </div>
                </div>
            </div>
            <div class="topbar-card">
                <div class="small text-muted">POS mode</div>
                <div class="fw-bold">Retail and wholesale</div>
            </div>
        </div>

        <section class="row g-4 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-label">Sales Today</div>
                    <div class="stat-value" id="salesToday">PHP 0.00</div>
                    <div class="stat-trend">Current day total sales</div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-label">Transactions Today</div>
                    <div class="stat-value" id="transactionsToday">0</div>
                    <div class="stat-trend">Number of confirmed sales today</div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-label">Available Products</div>
                    <div class="stat-value" id="availableProducts">0</div>
                    <div class="stat-trend">Ready for selling in the POS list</div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-label">Current Unit Mode</div>
                    <div class="stat-value text-capitalize" id="currentSaleType">Retail</div>
                    <div class="stat-trend">Retail = packs, Wholesale = boxes</div>
                </div>
            </div>
        </section>

        <section class="row g-4">
            <div class="col-xl-8 page-anchor" id="sales-panel">
                <div class="section-card mb-4">
                    <div class="section-heading">
                        <div>
                            <h2 class="h5 mb-1">Product List</h2>
                            <p class="text-muted mb-0">Tap a product card to add it to the current order.</p>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <input type="search" class="form-control" id="productSearch" placeholder="Search kutkutin product name or SKU">
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" id="saleType">
                                <option value="retail">Retail (Per Pack)</option>
                                <option value="wholesale">Wholesale (Per Box)</option>
                            </select>
                        </div>
                    </div>
                    <div id="productGrid" class="pos-product-grid"></div>
                </div>

                <div class="section-card table-shell page-anchor" id="transaction-history">
                    <div class="section-heading">
                        <div>
                            <h2 class="h5 mb-1">Transaction History</h2>
                            <p class="text-muted mb-0">Recent sales from the POS terminal.</p>
                        </div>
                    </div>
                    <table id="transactionHistoryTable" class="table"
                        data-toggle="table"
                        data-pagination="true"
                        data-page-size="5">
                        <thead>
                            <tr>
                                <th data-field="id">Sale #</th>
                                <th data-field="cashier_name">Cashier</th>
                                <th data-field="sale_type">Type</th>
                                <th data-field="total_amount">Amount</th>
                                <th data-field="total_profit">Profit</th>
                                <th data-field="created_at">Date</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="section-card">
                    <div class="section-heading">
                        <div>
                            <h2 class="h5 mb-1">Current Order</h2>
                            <p class="text-muted mb-0">Adjust quantity in packs or boxes based on the selected mode.</p>
                        </div>
                    </div>
                    <div id="cartItems" class="cart-list mb-3"></div>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="stat-card">
                                <div class="stat-label">Items</div>
                                <div class="stat-value h4 mb-0" id="cartCount">0</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-card">
                                <div class="stat-label">Estimated Profit</div>
                                <div class="stat-value h4 mb-0" id="cartProfit">PHP 0.00</div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Total Amount</span>
                            <strong class="fs-4" id="cartTotal">PHP 0.00</strong>
                        </div>
                        <button type="button" class="btn btn-primary w-100 btn-lg" id="confirmSaleBtn">Confirm Sale</button>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>
<?php include '../includes/footer.php'; ?>

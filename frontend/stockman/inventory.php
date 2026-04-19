<?php
$pageTitle = "Stockman Inventory | Kakai's Kutkutin";
$basePath = "../";
$pageScripts = ["../assets/js/stockman.js"];
include '../includes/header.php';
?>
<div class="app-shell">
    <aside class="app-sidebar">
        <div class="app-brand">
            <small class="text-uppercase fw-semibold">Stockman Dashboard</small>
            <h3 class="fw-bold mt-2 mb-1">Inventory Handler</h3>
            <p class="mb-0 small">Manage product quantities, restock low items, and keep records updated.</p>
        </div>
        <nav>
            <a class="sidebar-link active" href="#stockman-dashboard"><i class="bi bi-grid-fill"></i><span>Dashboard</span></a>
            <a class="sidebar-link" href="#inventory-section"><i class="bi bi-box-seam-fill"></i><span>Inventory</span></a>
            <a class="sidebar-link" href="#restock-section"><i class="bi bi-arrow-repeat"></i><span>Stock In / Restock</span></a>
        </nav>
        <div class="sidebar-footer mt-4 pt-3 border-top border-secondary-subtle">
            <div class="small">Role: Stockman</div>
            <div class="small">Focused on inventory management</div>
        </div>
    </aside>

    <main class="app-main">
        <div class="topbar">
            <div class="hero-panel flex-grow-1">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                    <div>
                        <div class="text-uppercase small fw-semibold opacity-75">Inventory Control Center</div>
                        <h1 class="h3 fw-bold mb-2" id="stockman-dashboard">Track products, stock levels, and restocking updates</h1>
                        <p class="mb-0 opacity-75">Use this panel to view product records, update quantities, and add new inventory items.</p>
                    </div>
                    <div class="metric-chip bg-white text-dark">
                        <i class="bi bi-boxes"></i>
                        <span>Stock-focused workflow</span>
                    </div>
                </div>
            </div>
            <div class="topbar-card">
                <div class="small text-muted">Inventory mode</div>
                <div class="fw-bold">Restock and maintain</div>
            </div>
        </div>

        <section class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-label">Total Products</div>
                    <div class="stat-value" id="totalProducts">0</div>
                    <div class="stat-trend">Items currently tracked in inventory</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-label">Low Stock Items</div>
                    <div class="stat-value" id="lowStockItems">0</div>
                    <div class="stat-trend">Products already at or below threshold</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-label">Total Units On Hand</div>
                    <div class="stat-value" id="totalUnits">0</div>
                    <div class="stat-trend">Current quantity across all products</div>
                </div>
            </div>
        </section>

        <section class="row g-4">
            <div class="col-xl-8">
                <div class="section-card table-shell page-anchor" id="inventory-section">
                    <div class="section-heading">
                        <div>
                            <h2 class="h5 mb-1">Product Inventory</h2>
                            <p class="text-muted mb-0">View products, current stocks, and pricing details.</p>
                        </div>
                    </div>
                    <table id="inventoryTable" class="table"
                        data-toggle="table"
                        data-search="true"
                        data-pagination="true"
                        data-page-size="6">
                        <thead>
                            <tr>
                                <th data-field="sku">SKU</th>
                                <th data-field="name">Product</th>
                                <th data-field="cost_price">Cost</th>
                                <th data-field="retail_price">Retail</th>
                                <th data-field="wholesale_price">Wholesale</th>
                                <th data-field="packs_per_box">Packs/Box</th>
                                <th data-field="stock_qty">Stock Packs</th>
                                <th data-field="status">Status</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>

            <div class="col-xl-4 page-anchor" id="restock-section">
                <div class="section-card mb-4">
                    <div class="section-heading">
                        <div>
                            <h2 class="h5 mb-1">Restock Existing Product</h2>
                            <p class="text-muted mb-0">Increase stock quantity for an existing item.</p>
                        </div>
                    </div>
                    <form id="restockForm" class="row g-3">
                        <div class="col-12">
                            <select class="form-select" id="restockProductId" required></select>
                        </div>
                        <div class="col-12">
                            <input type="number" min="1" class="form-control" id="restockQuantity" placeholder="Quantity to add" required>
                        </div>
                        <div class="col-12">
                            <textarea class="form-control" id="restockNotes" rows="3" placeholder="Notes (optional)"></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success w-100">Save Restock</button>
                        </div>
                    </form>
                </div>

                <div class="section-card">
                    <div class="section-heading">
                        <div>
                            <h2 class="h5 mb-1">Add New Product</h2>
                            <p class="text-muted mb-0">Create a fresh inventory record with starting stock.</p>
                        </div>
                    </div>
                    <form id="addProductForm" class="row g-3">
                        <div class="col-12">
                            <input type="text" class="form-control" id="newSku" placeholder="SKU" required>
                        </div>
                        <div class="col-12">
                            <input type="text" class="form-control" id="newName" placeholder="Product name" required>
                        </div>
                        <div class="col-md-6">
                            <input type="number" min="0.01" step="0.01" class="form-control" id="newCostPrice" placeholder="Cost price" required>
                        </div>
                        <div class="col-md-6">
                            <input type="number" min="0.01" step="0.01" class="form-control" id="newRetailPrice" placeholder="Retail price" required>
                        </div>
                        <div class="col-md-6">
                            <input type="number" min="0.01" step="0.01" class="form-control" id="newWholesalePrice" placeholder="Wholesale price" required>
                        </div>
                        <div class="col-md-6">
                            <input type="number" min="1" class="form-control" id="newPacksPerBox" placeholder="Packs per box" value="12" required>
                        </div>
                        <div class="col-md-6">
                            <input type="number" min="1" class="form-control" id="newStockQty" placeholder="Starting stock" required>
                        </div>
                        <div class="col-12">
                            <input type="number" min="1" class="form-control" id="newThreshold" placeholder="Low stock threshold" value="10" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary w-100">Add Product</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>
</div>
<?php include '../includes/footer.php'; ?>

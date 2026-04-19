<?php
$pageTitle = "Admin Dashboard | Kakai's Kutkutin";
$basePath = "../";
$pageScripts = ["../assets/js/charts.js"];
include '../includes/header.php';
?>
<div class="app-shell">
    <aside class="app-sidebar">
        <div class="app-brand">
            <small class="text-uppercase fw-semibold">Admin Dashboard</small>
            <h3 class="fw-bold mt-2 mb-1">Kakai's Kutkutin</h3>
            <p class="mb-0 small">Inventory management, sales control, and profitability monitoring.</p>
        </div>
        <nav>
            <a class="sidebar-link active" href="#dashboard"><i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span></a>
            <a class="sidebar-link" href="#inventory"><i class="bi bi-box-seam-fill"></i><span>Inventory</span></a>
            <a class="sidebar-link" href="#sales"><i class="bi bi-receipt-cutoff"></i><span>Sales</span></a>
            <a class="sidebar-link" href="#profitability"><i class="bi bi-graph-up-arrow"></i><span>Profitability Analysis</span></a>
            <a class="sidebar-link" href="#reports"><i class="bi bi-file-earmark-bar-graph-fill"></i><span>Reports</span></a>
            <a class="sidebar-link" href="#users"><i class="bi bi-people-fill"></i><span>Users</span></a>
        </nav>
        <div class="sidebar-footer mt-4 pt-3 border-top border-secondary-subtle">
            <div class="small">Role: Owner / Manager</div>
            <div class="small">Full control and business insights</div>
        </div>
    </aside>

    <main class="app-main">
        <div class="topbar">
            <div class="hero-panel flex-grow-1">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                    <div>
                        <div class="text-uppercase small fw-semibold opacity-75">Decision-Making Center</div>
                        <h1 class="h3 fw-bold mb-2" id="dashboard">Sales, profit, and inventory at a glance</h1>
                        <p class="mb-0 opacity-75">Track daily performance, monitor stock risks, and see which products are driving revenue.</p>
                    </div>
                    <div class="metric-chip bg-white text-dark">
                        <i class="bi bi-calendar-check"></i>
                        <span>Live operational summary</span>
                    </div>
                </div>
            </div>
            <div class="topbar-card">
                <div class="small text-muted">System focus</div>
                <div class="fw-bold">Monitoring and profitability</div>
            </div>
        </div>

        <section class="row g-4 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-label">Total Sales Today</div>
                    <div class="stat-value" id="totalSalesToday">PHP 0.00</div>
                    <div class="stat-trend">Gross sales for the current day</div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-label">Total Profit Today</div>
                    <div class="stat-value" id="totalProfitToday">PHP 0.00</div>
                    <div class="stat-trend">Net earnings based on current transactions</div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-label">Monthly Sales Summary</div>
                    <div class="stat-value" id="monthlySalesSummary">PHP 0.00</div>
                    <div class="stat-trend">Combined sales for the latest recorded months</div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-label">Low Stock Alerts</div>
                    <div class="stat-value" id="lowStockAlerts">0</div>
                    <div class="stat-trend">Products that need attention or restocking</div>
                </div>
            </div>
        </section>

        <section class="row g-4 mb-4">
            <div class="col-xl-8">
                <div class="section-card h-100 page-anchor" id="sales">
                    <div class="section-heading">
                        <div>
                            <h2 class="h5 mb-1">Sales Overview</h2>
                            <p class="text-muted mb-0">Daily performance for the last 7 days.</p>
                        </div>
                        <span class="metric-chip"><i class="bi bi-bar-chart-fill"></i>Daily / Weekly</span>
                    </div>
                    <canvas id="salesChart" height="110"></canvas>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="section-card h-100 page-anchor" id="profitability">
                    <div class="section-heading">
                        <div>
                            <h2 class="h5 mb-1">Profit Overview</h2>
                            <p class="text-muted mb-0">Monthly sales and profit snapshot.</p>
                        </div>
                        <span class="metric-chip"><i class="bi bi-cash-stack"></i>Margin Watch</span>
                    </div>
                    <canvas id="profitChart" height="210"></canvas>
                </div>
            </div>
        </section>

        <section class="row g-4 mb-4">
            <div class="col-xl-7">
                <div class="section-card table-shell page-anchor" id="reports">
                    <div class="section-heading">
                        <div>
                            <h2 class="h5 mb-1">Recent Transactions</h2>
                            <p class="text-muted mb-0">Latest sales activity recorded in the POS.</p>
                        </div>
                    </div>
                    <table id="recentTransactionsTable" class="table"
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
            <div class="col-xl-5">
                <div class="section-card page-anchor" id="inventory">
                    <div class="section-heading">
                        <div>
                            <h2 class="h5 mb-1">Inventory Status</h2>
                            <p class="text-muted mb-0">Products that are below or near the stock threshold.</p>
                        </div>
                    </div>
                    <div id="lowStockList" class="inventory-list"></div>
                </div>
            </div>
        </section>

        <section class="row g-4">
            <div class="col-xl-6">
                <div class="section-card">
                    <div class="section-heading">
                        <div>
                            <h2 class="h5 mb-1">Top Selling Products</h2>
                            <p class="text-muted mb-0">Best-performing kutkutin items based on quantity sold.</p>
                        </div>
                    </div>
                    <div id="topSellingList" class="inventory-list"></div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="section-card page-anchor" id="users">
                    <div class="section-heading">
                        <div>
                            <h2 class="h5 mb-1">Quick Notes</h2>
                            <p class="text-muted mb-0">Optional users module can be added later for account maintenance.</p>
                        </div>
                    </div>
                    <div class="inventory-list">
                        <div class="inventory-item">
                            <div>
                                <div class="fw-bold">Owner / Manager</div>
                                <div class="text-muted small">Uses the dashboard for overall monitoring.</div>
                            </div>
                            <span class="status-pill ok">Active role</span>
                        </div>
                        <div class="inventory-item">
                            <div>
                                <div class="fw-bold">Cashier</div>
                                <div class="text-muted small">Handles daily POS transactions and sales recording.</div>
                            </div>
                            <span class="status-pill warn">Fast-selling workflow</span>
                        </div>
                        <div class="inventory-item">
                            <div>
                                <div class="fw-bold">Stockman</div>
                                <div class="text-muted small">Maintains quantities, stock-ins, and low-stock follow-up.</div>
                            </div>
                            <span class="status-pill low">Inventory critical role</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>
<?php include '../includes/footer.php'; ?>

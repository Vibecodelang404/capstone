(function () {
    var salesChart;
    var profitChart;

    function renderLowStocks(items) {
        var container = document.getElementById("lowStockList");

        if (!container) {
            return;
        }

        if (!items.length) {
            container.innerHTML = '<div class="empty-state">No low stock alerts right now.</div>';
            return;
        }

        container.innerHTML = items.map(function (item) {
            return '' +
                '<div class="inventory-item">' +
                    '<div>' +
                        '<div class="fw-bold">' + item.name + '</div>' +
                        '<div class="text-muted small">SKU: ' + item.sku + ' • Threshold: ' + item.low_stock_threshold + '</div>' +
                    '</div>' +
                    '<span class="status-pill low">' + item.stock_qty + ' left</span>' +
                '</div>';
        }).join("");
    }

    function renderTopSelling(items) {
        var container = document.getElementById("topSellingList");

        if (!container) {
            return;
        }

        if (!items.length) {
            container.innerHTML = '<div class="empty-state">No sales recorded yet.</div>';
            return;
        }

        container.innerHTML = items.map(function (item, index) {
            return '' +
                '<div class="inventory-item">' +
                    '<div>' +
                        '<div class="fw-bold">' + (index + 1) + '. ' + item.name + '</div>' +
                        '<div class="text-muted small">SKU: ' + item.sku + '</div>' +
                    '</div>' +
                    '<div class="text-end">' +
                        '<div class="fw-bold">' + window.KakaiApp.formatNumber(item.total_qty) + ' sold</div>' +
                        '<div class="text-muted small">' + window.KakaiApp.formatCurrency(item.total_sales) + '</div>' +
                    '</div>' +
                '</div>';
        }).join("");
    }

    function renderTransactionTable(rows) {
        $("#recentTransactionsTable").bootstrapTable("load", rows.map(function (row) {
            return {
                id: row.id,
                cashier_name: row.cashier_name || "N/A",
                sale_type: row.sale_type,
                total_amount: window.KakaiApp.formatCurrency(row.total_amount),
                total_profit: window.KakaiApp.formatCurrency(row.total_profit),
                created_at: new Date(row.created_at).toLocaleString()
            };
        }));
    }

    function buildCharts(data) {
        var salesCtx = document.getElementById("salesChart");
        var profitCtx = document.getElementById("profitChart");

        if (salesChart) {
            salesChart.destroy();
        }

        if (profitChart) {
            profitChart.destroy();
        }

        salesChart = new Chart(salesCtx, {
            type: "line",
            data: {
                labels: data.daily_overview.map(function (item) { return item.label; }),
                datasets: [
                    {
                        label: "Sales",
                        data: data.daily_overview.map(function (item) { return item.sales_total; }),
                        borderColor: "#2563eb",
                        backgroundColor: "rgba(37, 99, 235, 0.18)",
                        fill: true,
                        tension: 0.35
                    },
                    {
                        label: "Profit",
                        data: data.daily_overview.map(function (item) { return item.profit_total; }),
                        borderColor: "#0f766e",
                        backgroundColor: "rgba(15, 118, 110, 0.12)",
                        fill: true,
                        tension: 0.35
                    }
                ]
            },
            options: {
                plugins: {
                    legend: {
                        position: "bottom"
                    }
                }
            }
        });

        profitChart = new Chart(profitCtx, {
            type: "bar",
            data: {
                labels: data.monthly_summary.map(function (item) { return item.month_label; }),
                datasets: [
                    {
                        label: "Monthly Sales",
                        data: data.monthly_summary.map(function (item) { return item.total_sales; }),
                        backgroundColor: "#1d4ed8"
                    },
                    {
                        label: "Monthly Profit",
                        data: data.monthly_summary.map(function (item) { return item.total_profit; }),
                        backgroundColor: "#0f766e"
                    }
                ]
            },
            options: {
                plugins: {
                    legend: {
                        position: "bottom"
                    }
                }
            }
        });
    }

    function loadDashboard() {
        window.KakaiApp.fetchJson("../../api/admin/get_dashboard.php")
            .then(function (response) {
                var data = response.data;
                var monthlySalesTotal = data.monthly_summary.reduce(function (sum, item) {
                    return sum + Number(item.total_sales || 0);
                }, 0);

                document.getElementById("totalSalesToday").textContent = window.KakaiApp.formatCurrency(data.today.sales);
                document.getElementById("totalProfitToday").textContent = window.KakaiApp.formatCurrency(data.today.profit);
                document.getElementById("monthlySalesSummary").textContent = window.KakaiApp.formatCurrency(monthlySalesTotal);
                document.getElementById("lowStockAlerts").textContent = window.KakaiApp.formatNumber(data.inventory_status.low_stock_count);

                buildCharts(data);
                renderLowStocks(data.low_stocks);
                renderTopSelling(data.top_selling);
                renderTransactionTable(data.recent_transactions);
            })
            .catch(function (error) {
                Swal.fire("Dashboard Error", error.message, "error");
            });
    }

    document.addEventListener("DOMContentLoaded", function () {
        if (!document.getElementById("salesChart")) {
            return;
        }

        $("#recentTransactionsTable").bootstrapTable();
        loadDashboard();
    });
})();

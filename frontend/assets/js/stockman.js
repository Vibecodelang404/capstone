(function () {
    var state = {
        products: []
    };

    function buildStatus(product) {
        if (Number(product.stock_qty) <= Number(product.low_stock_threshold)) {
            return '<span class="status-pill low">Low stock</span>';
        }

        if (Number(product.stock_qty) <= Number(product.low_stock_threshold) + 5) {
            return '<span class="status-pill warn">Monitor</span>';
        }

        return '<span class="status-pill ok">Healthy</span>';
    }

    function fillSelectors(products) {
        var select = document.getElementById("restockProductId");
        select.innerHTML = '<option value="">Select product to restock</option>' + products.map(function (product) {
            return '<option value="' + product.id + '">' + product.name + ' (' + product.sku + ')</option>';
        }).join("");
    }

    function renderTable(products) {
        $("#inventoryTable").bootstrapTable("load", products.map(function (product) {
            return {
                sku: product.sku,
                name: product.name,
                cost_price: window.KakaiApp.formatCurrency(product.cost_price),
                retail_price: window.KakaiApp.formatCurrency(product.retail_price) + " / pack",
                wholesale_price: window.KakaiApp.formatCurrency(product.wholesale_price) + " / box",
                packs_per_box: window.KakaiApp.formatNumber(product.packs_per_box),
                stock_qty: window.KakaiApp.formatNumber(product.stock_qty),
                status: buildStatus(product)
            };
        }));
    }

    function renderStats(stats) {
        document.getElementById("totalProducts").textContent = window.KakaiApp.formatNumber(stats.total_products);
        document.getElementById("lowStockItems").textContent = window.KakaiApp.formatNumber(stats.low_stock_items);
        document.getElementById("totalUnits").textContent = window.KakaiApp.formatNumber(stats.total_units);
    }

    function loadInventory() {
        window.KakaiApp.fetchJson("../../api/inventory/get_products.php")
            .then(function (response) {
                state.products = response.data.products;
                renderTable(state.products);
                renderStats(response.data.stats);
                fillSelectors(state.products);
            })
            .catch(function (error) {
                Swal.fire("Inventory Error", error.message, "error");
            });
    }

    function restockProduct(event) {
        event.preventDefault();

        var payload = {
            mode: "restock",
            product_id: Number(document.getElementById("restockProductId").value),
            quantity: Number(document.getElementById("restockQuantity").value),
            notes: document.getElementById("restockNotes").value
        };

        window.KakaiApp.fetchJson("../../api/inventory/update_stock.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(payload)
        })
            .then(function (response) {
                Swal.fire("Restock Saved", response.message, "success");
                event.target.reset();
                loadInventory();
            })
            .catch(function (error) {
                Swal.fire("Restock Error", error.message, "error");
            });
    }

    function addProduct(event) {
        event.preventDefault();

        var payload = {
            mode: "create",
            sku: document.getElementById("newSku").value,
            name: document.getElementById("newName").value,
            cost_price: Number(document.getElementById("newCostPrice").value),
            retail_price: Number(document.getElementById("newRetailPrice").value),
            wholesale_price: Number(document.getElementById("newWholesalePrice").value),
            packs_per_box: Number(document.getElementById("newPacksPerBox").value),
            quantity: Number(document.getElementById("newStockQty").value),
            low_stock_threshold: Number(document.getElementById("newThreshold").value)
        };

        window.KakaiApp.fetchJson("../../api/inventory/update_stock.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(payload)
        })
            .then(function (response) {
                Swal.fire("Product Added", response.message, "success");
                event.target.reset();
                document.getElementById("newPacksPerBox").value = "12";
                document.getElementById("newThreshold").value = "10";
                loadInventory();
            })
            .catch(function (error) {
                Swal.fire("Add Product Error", error.message, "error");
            });
    }

    document.addEventListener("DOMContentLoaded", function () {
        if (!document.getElementById("inventoryTable")) {
            return;
        }

        $("#inventoryTable").bootstrapTable();
        document.getElementById("restockForm").addEventListener("submit", restockProduct);
        document.getElementById("addProductForm").addEventListener("submit", addProduct);
        loadInventory();
    });
})();

(function () {
    var state = {
        products: [],
        filteredProducts: [],
        cart: [],
        saleType: "retail"
    };

    function getPrice(product) {
        return state.saleType === "wholesale"
            ? Number(product.wholesale_price)
            : Number(product.retail_price);
    }

    function getUnitLabel() {
        return state.saleType === "wholesale" ? "box" : "pack";
    }

    function getAvailableQty(product) {
        if (state.saleType === "wholesale") {
            return Math.floor(Number(product.stock_qty) / Math.max(1, Number(product.packs_per_box || 1)));
        }

        return Number(product.stock_qty);
    }

    function getProfit(product) {
        if (state.saleType === "wholesale") {
            return getPrice(product) - (Number(product.cost_price) * Math.max(1, Number(product.packs_per_box || 1)));
        }

        return getPrice(product) - Number(product.cost_price);
    }

    function renderStats(dashboard) {
        document.getElementById("salesToday").textContent = window.KakaiApp.formatCurrency(dashboard.sales_today);
        document.getElementById("transactionsToday").textContent = window.KakaiApp.formatNumber(dashboard.transactions_today);
        document.getElementById("availableProducts").textContent = window.KakaiApp.formatNumber(state.products.length);
        document.getElementById("currentSaleType").textContent = state.saleType + " / " + getUnitLabel();
    }

    function renderProducts() {
        var grid = document.getElementById("productGrid");

        if (!state.filteredProducts.length) {
            grid.innerHTML = '<div class="empty-state">No matching products found.</div>';
            return;
        }

        var visibleProducts = state.filteredProducts.filter(function (product) {
            return getAvailableQty(product) > 0;
        });

        if (!visibleProducts.length) {
            grid.innerHTML = '<div class="empty-state">No products available for the selected unit mode.</div>';
            return;
        }

        grid.innerHTML = visibleProducts.map(function (product) {
            var lowStockClass = Number(product.stock_qty) <= Number(product.low_stock_threshold) ? "low" : "ok";
            var availableQty = getAvailableQty(product);
            return '' +
                '<button type="button" class="product-tile text-start" data-product-id="' + product.id + '">' +
                    '<div class="d-flex justify-content-between align-items-start gap-2 mb-2">' +
                        '<div>' +
                            '<div class="fw-bold">' + product.name + '</div>' +
                            '<div class="small text-muted">' + product.sku + '</div>' +
                        '</div>' +
                        '<span class="status-pill ' + lowStockClass + '">' + availableQty + ' ' + getUnitLabel() + '(s)</span>' +
                    '</div>' +
                    '<div class="small text-muted mb-1">Price</div>' +
                    '<div class="fw-bold mb-2">' + window.KakaiApp.formatCurrency(getPrice(product)) + ' / ' + getUnitLabel() + '</div>' +
                    '<div class="small text-muted">Stock packs: ' + product.stock_qty + ' • ' + product.packs_per_box + ' packs per box</div>' +
                '</button>';
        }).join("");

        grid.querySelectorAll("[data-product-id]").forEach(function (button) {
            button.addEventListener("click", function () {
                addToCart(Number(button.getAttribute("data-product-id")));
            });
        });
    }

    function renderCart() {
        var cartItems = document.getElementById("cartItems");
        var cartCount = 0;
        var total = 0;
        var profit = 0;

        if (!state.cart.length) {
            cartItems.innerHTML = '<div class="empty-state">No items in the order yet.</div>';
        } else {
            cartItems.innerHTML = state.cart.map(function (item) {
                cartCount += item.qty;
                total += item.qty * getPrice(item.product);
                profit += item.qty * getProfit(item.product);

                return '' +
                    '<div class="cart-item">' +
                        '<div class="d-flex justify-content-between gap-2">' +
                            '<div>' +
                                '<div class="fw-bold">' + item.product.name + '</div>' +
                                '<div class="small text-muted">' + window.KakaiApp.formatCurrency(getPrice(item.product)) + ' per ' + getUnitLabel() + '</div>' +
                            '</div>' +
                            '<button type="button" class="btn btn-sm btn-outline-danger remove-item" data-product-id="' + item.product.id + '">' +
                                '<i class="bi bi-trash3"></i>' +
                            '</button>' +
                        '</div>' +
                        '<div class="d-flex justify-content-between align-items-center mt-3 gap-2">' +
                            '<div class="input-group qty-control">' +
                                '<button type="button" class="btn btn-outline-secondary qty-btn" data-action="minus" data-product-id="' + item.product.id + '">-</button>' +
                                '<input type="number" min="1" max="' + getAvailableQty(item.product) + '" value="' + item.qty + '" class="form-control text-center qty-input" data-product-id="' + item.product.id + '">' +
                                '<button type="button" class="btn btn-outline-secondary qty-btn" data-action="plus" data-product-id="' + item.product.id + '">+</button>' +
                            '</div>' +
                            '<strong>' + window.KakaiApp.formatCurrency(item.qty * getPrice(item.product)) + '</strong>' +
                        '</div>' +
                    '</div>';
            }).join("");
        }

        document.getElementById("cartCount").textContent = window.KakaiApp.formatNumber(cartCount);
        document.getElementById("cartTotal").textContent = window.KakaiApp.formatCurrency(total);
        document.getElementById("cartProfit").textContent = window.KakaiApp.formatCurrency(profit);

        bindCartEvents();
    }

    function bindCartEvents() {
        document.querySelectorAll(".remove-item").forEach(function (button) {
            button.addEventListener("click", function () {
                state.cart = state.cart.filter(function (item) {
                    return item.product.id !== Number(button.getAttribute("data-product-id"));
                });
                renderCart();
            });
        });

        document.querySelectorAll(".qty-btn").forEach(function (button) {
            button.addEventListener("click", function () {
                var productId = Number(button.getAttribute("data-product-id"));
                var action = button.getAttribute("data-action");
                updateQty(productId, action === "plus" ? 1 : -1);
            });
        });

        document.querySelectorAll(".qty-input").forEach(function (input) {
            input.addEventListener("change", function () {
                var productId = Number(input.getAttribute("data-product-id"));
                setQty(productId, Number(input.value));
            });
        });
    }

    function updateQty(productId, change) {
        state.cart = state.cart.map(function (item) {
            if (item.product.id === productId) {
                var nextQty = item.qty + change;
                item.qty = Math.min(Math.max(nextQty, 1), getAvailableQty(item.product));
            }

            return item;
        });

        renderCart();
    }

    function setQty(productId, quantity) {
        state.cart = state.cart.map(function (item) {
            if (item.product.id === productId) {
                item.qty = Math.min(Math.max(quantity || 1, 1), getAvailableQty(item.product));
            }

            return item;
        });

        renderCart();
    }

    function addToCart(productId) {
        var product = state.products.find(function (entry) {
            return Number(entry.id) === productId;
        });

        if (!product) {
            return;
        }

        var existing = state.cart.find(function (entry) {
            return entry.product.id === productId;
        });

        if (existing) {
            existing.qty = Math.min(existing.qty + 1, getAvailableQty(existing.product));
        } else {
            state.cart.push({ product: product, qty: 1 });
        }

        renderCart();
    }

    function renderHistory(rows) {
        $("#transactionHistoryTable").bootstrapTable("load", rows.map(function (row) {
            return {
                id: row.id,
                cashier_name: row.cashier_name || "Cashier",
                sale_type: row.sale_type,
                total_amount: window.KakaiApp.formatCurrency(row.total_amount),
                total_profit: window.KakaiApp.formatCurrency(row.total_profit),
                created_at: new Date(row.created_at).toLocaleString()
            };
        }));
    }

    function filterProducts(term) {
        var needle = term.trim().toLowerCase();
        state.filteredProducts = state.products.filter(function (product) {
            return product.name.toLowerCase().includes(needle) || product.sku.toLowerCase().includes(needle);
        });
        renderProducts();
    }

    function loadPosData() {
        window.KakaiApp.fetchJson("../../api/pos/get_products.php")
            .then(function (response) {
                state.products = response.data.products;
                state.filteredProducts = response.data.products;
                renderStats(response.data.dashboard);
                renderProducts();
                renderHistory(response.data.history);
                renderCart();
            })
            .catch(function (error) {
                Swal.fire("POS Error", error.message, "error");
            });
    }

    function confirmSale() {
        if (!state.cart.length) {
            Swal.fire("Empty Order", "Please add at least one item before confirming.", "warning");
            return;
        }

        var payload = {
            cashier_id: 2,
            sale_type: state.saleType,
            items: state.cart.map(function (item) {
                return {
                    product_id: item.product.id,
                    qty: item.qty
                };
            })
        };

        window.KakaiApp.fetchJson("../../api/pos/process_sale.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(payload)
        })
            .then(function (response) {
                Swal.fire("Sale Confirmed", response.message, "success");
                state.cart = [];
                loadPosData();
            })
            .catch(function (error) {
                Swal.fire("Sale Error", error.message, "error");
            });
    }

    document.addEventListener("DOMContentLoaded", function () {
        if (!document.getElementById("productGrid")) {
            return;
        }

        $("#transactionHistoryTable").bootstrapTable();

        document.getElementById("saleType").addEventListener("change", function (event) {
            state.saleType = event.target.value;
            document.getElementById("currentSaleType").textContent = state.saleType + " / " + getUnitLabel();
            state.cart = state.cart.filter(function (item) {
                return getAvailableQty(item.product) > 0;
            }).map(function (item) {
                item.qty = Math.min(item.qty, getAvailableQty(item.product));
                return item;
            });
            renderProducts();
            renderCart();
        });

        document.getElementById("productSearch").addEventListener("input", function (event) {
            filterProducts(event.target.value);
        });

        document.getElementById("confirmSaleBtn").addEventListener("click", confirmSale);

        loadPosData();
    });
})();

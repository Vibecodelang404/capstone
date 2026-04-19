(function () {
    function formatCurrency(value) {
        return new Intl.NumberFormat("en-PH", {
            style: "currency",
            currency: "PHP"
        }).format(Number(value || 0));
    }

    function formatNumber(value) {
        return new Intl.NumberFormat("en-PH").format(Number(value || 0));
    }

    function fetchJson(url, options) {
        return fetch(url, options).then(function (response) {
            return response.json().then(function (data) {
                if (!response.ok || data.status === "error") {
                    throw new Error(data.message || "Request failed.");
                }

                return data;
            });
        });
    }

    window.KakaiApp = {
        formatCurrency: formatCurrency,
        formatNumber: formatNumber,
        fetchJson: fetchJson
    };
})();

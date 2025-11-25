// public/js/orders.js
document.addEventListener("DOMContentLoaded", function () {
    // Track button: could open a lightweight modal or navigate to order tracking page
    document.querySelectorAll(".btn-track").forEach((btn) => {
        btn.addEventListener("click", (e) => {
            const id = btn.dataset.orderId;
            // default behaviour: navigate to order tracking route if exists
            // change URL path to your real tracking route if you have one
            const trackingUrl = `/orders/${id}/track`;
            // try to navigate — backend should handle if route exists
            window.location.href = trackingUrl;
        });
    });

    // Cancel button: show confirm then call cancel endpoint via fetch (csrf token required)
    document.querySelectorAll(".btn-cancel").forEach((btn) => {
        btn.addEventListener("click", async (e) => {
            const id = btn.dataset.orderId;
            if (!confirm("Are you sure you want to cancel this order?")) return;

            try {
                const token = document
                    .querySelector('meta[name="csrf-token"]')
                    ?.getAttribute("content");
                const resp = await fetch(`/orders/${id}/cancel`, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": token || "",
                    },
                    body: JSON.stringify({}),
                });
                if (resp.ok) {
                    // simple refresh to update order status — you could instead update DOM
                    window.location.reload();
                } else {
                    const txt = await resp.text();
                    alert(
                        "Failed to cancel order: " + (txt || resp.statusText)
                    );
                }
            } catch (err) {
                alert("Network error while cancelling order.");
                console.error(err);
            }
        });
    });
});

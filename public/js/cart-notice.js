// public/js/cart-notice.js
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("add-to-cart-form");
    if (!form) return;

    const addToCartBtn = form.querySelector(
        'button.btn-primary[type="submit"]'
    );
    if (!addToCartBtn) return;

    let hideTimer = null;

    function showCartNotice(message) {
        let toast = document.getElementById("cart-notice-toast");
        if (!toast) {
            toast = document.createElement("div");
            toast.id = "cart-notice-toast";

            // layout
            toast.style.position = "fixed";
            toast.style.top = "16px";
            toast.style.left = "50%";
            toast.style.transform = "translateX(-50%) translateY(-10px)";
            toast.style.zIndex = "9999";
            toast.style.display = "flex";
            toast.style.alignItems = "center";
            toast.style.gap = "8px";

            // look (green, on-brand-ish)
            toast.style.padding = "9px 18px";
            toast.style.borderRadius = "999px";
            toast.style.background = "#198754"; // green like bootstrap "success"
            toast.style.color = "#fff";
            toast.style.fontSize = "14px";
            toast.style.boxShadow = "0 8px 24px rgba(0,0,0,0.18)";

            // animation
            toast.style.opacity = "0";
            toast.style.transition =
                "opacity 0.18s ease-out, transform 0.18s ease-out";

            document.body.appendChild(toast);
        }

        toast.innerHTML = `
      <span style="font-size:16px; line-height:1;">✔</span>
      <span>${message || "Item added to cart"}</span>
    `;

        // show
        requestAnimationFrame(function () {
            toast.style.opacity = "1";
            toast.style.transform = "translateX(-50%) translateY(0)";
        });

        // clear previous timer if spam-clicked
        if (hideTimer) clearTimeout(hideTimer);

        // hide after 2.5s
        hideTimer = setTimeout(function () {
            toast.style.opacity = "0";
            toast.style.transform = "translateX(-50%) translateY(-10px)";
        }, 2500);
    }

    // Only for Add to Cart (not Buy Now)
    addToCartBtn.addEventListener("click", function () {
        showCartNotice("Item added to cart");
        // form still submits as normal
    });
});

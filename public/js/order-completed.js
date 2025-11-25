// public/js/customer/orders/order-completed.js
(function () {
    // Ensure any leftover body overflow hidden from previous pages is cleared
    try {
        if (document && document.body) {
            document.body.style.overflow = document.body.style.overflow || "";
            // explicitly remove 'hidden' if present
            if (document.body.style.overflow === "hidden")
                document.body.style.overflow = "";
        }
    } catch (e) {
        /* ignore */
    }

    // Copy order number
    const copyBtn = document.getElementById("copyBtn");
    const orderCodeEl = document.getElementById("orderCode");
    const copyNotice = document.getElementById("copyNotice");

    if (copyBtn && orderCodeEl) {
        copyBtn.addEventListener("click", async function () {
            const text = orderCodeEl.textContent.trim();
            try {
                await navigator.clipboard.writeText(text);
            } catch (e) {
                // fallback
                const ta = document.createElement("textarea");
                ta.value = text;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand("copy");
                document.body.removeChild(ta);
            }
            if (copyNotice) {
                copyNotice.classList.add("show");
                setTimeout(() => copyNotice.classList.remove("show"), 1500);
            }
        });
    }

    // Simple confetti effect (vanilla JS canvas) - plays once
    const canvas = document.getElementById("confettiCanvas");
    if (!canvas) return;
    const ctx = canvas.getContext && canvas.getContext("2d");
    if (!ctx) return;

    let W = (canvas.width = window.innerWidth);
    let H = (canvas.height = window.innerHeight);
    const confettiCount = Math.min(120, Math.floor((W * H) / 70000));
    const pieces = [];

    function rand(min, max) {
        return Math.random() * (max - min) + min;
    }
    function createPiece() {
        return {
            x: rand(0, W),
            y: rand(-H, 0),
            w: rand(6, 12),
            h: rand(8, 18),
            vx: rand(-0.8, 0.8),
            vy: rand(2, 5),
            rot: rand(0, 360),
            vr: rand(-8, 8),
            fill: ["#ef4444", "#f59e0b", "#10b981", "#3b82f6", "#8b5cf6"][
                Math.floor(rand(0, 5))
            ],
        };
    }
    for (let i = 0; i < confettiCount; i++) pieces.push(createPiece());

    let ticks = 0;
    function render() {
        ctx.clearRect(0, 0, W, H);
        for (let p of pieces) {
            p.x += p.vx;
            p.y += p.vy;
            p.rot += p.vr;
            p.vy += 0.02;
            ctx.save();
            ctx.translate(p.x, p.y);
            ctx.rotate((p.rot * Math.PI) / 180);
            ctx.fillStyle = p.fill;
            ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
            ctx.restore();
            if (p.y > H + 40 && ticks < 160) {
                p.x = rand(0, W);
                p.y = rand(-H, -20);
                p.vy = rand(2, 5);
            }
        }
        ticks++;
        if (ticks < 400) requestAnimationFrame(render);
        else ctx.clearRect(0, 0, W, H);
    }

    window.addEventListener("load", function () {
        window.addEventListener(
            "resize",
            function () {
                W = canvas.width = window.innerWidth;
                H = canvas.height = window.innerHeight;
            },
            { passive: true }
        );
        // Slight delay so browser finishes layout/scroll restore before heavy paint
        setTimeout(render, 80);
    });
})();

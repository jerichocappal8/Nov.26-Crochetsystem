// minimal, defensive admin chat script
document.addEventListener("DOMContentLoaded", function () {
    const wrap = document.getElementById("chat-wrap");
    if (!wrap) return;

    const baseFetchUrl = wrap.dataset.fetchUrl || "";
    const postUrl = wrap.dataset.postUrl || "";
    const token = wrap.dataset.csrfToken || "";

    // if either URL missing, do nothing (prevents route errors)
    if (!baseFetchUrl || !postUrl) return;

    // require axios if available; otherwise try fetch fallback
    const useAxios = typeof window.axios !== "undefined";
    if (useAxios) {
        axios.defaults.headers.common["X-CSRF-TOKEN"] = token;
        axios.defaults.headers.common["Accept"] = "application/json";
    }

    const chatBox = document.getElementById("chat-box");
    const form = document.getElementById("chat-form");
    const input = document.getElementById("message-input");
    const sendBtn = document.getElementById("send-btn");

    function escapeHtml(s = "") {
        return String(s)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function renderMsg(m) {
        const cls = m.from_admin ? "from-admin" : "from-user";
        const who = m.from_admin ? "You (Admin)" : "Customer";
        const time = m.created_at
            ? new Date(m.created_at).toLocaleString()
            : "";
        const div = document.createElement("div");
        div.className = "chat-message " + cls;
        if (m.id) div.dataset.msgId = m.id;
        div.innerHTML =
            '<div class="chat-meta"><span class="chat-who">' +
            escapeHtml(who) +
            '</span><time class="chat-time">' +
            escapeHtml(time) +
            "</time></div>" +
            '<div class="chat-body">' +
            escapeHtml(m.body) +
            "</div>";
        return div;
    }

    function scrollChat() {
        if (!chatBox) return;
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    // state
    let lastId = null;

    function appendNew(items) {
        if (!Array.isArray(items) || items.length === 0) return;
        // initial render
        if (!lastId) {
            chatBox.innerHTML = "";
            items.forEach((m) => chatBox.appendChild(renderMsg(m)));
            lastId = items[items.length - 1]?.id ?? lastId;
            scrollChat();
            return;
        }
        // append only new
        const idx = items.findIndex((i) => String(i.id) === String(lastId));
        const newItems = idx === -1 ? items : items.slice(idx + 1);
        if (newItems.length === 0) return;
        newItems.forEach((m) => chatBox.appendChild(renderMsg(m)));
        lastId = newItems[newItems.length - 1]?.id ?? lastId;
        scrollChat();
    }

    // load messages (with cache-buster)
    async function loadMessages() {
        try {
            const url =
                baseFetchUrl +
                (baseFetchUrl.includes("?") ? "&" : "?") +
                "_=" +
                Date.now();
            let res;
            if (useAxios) {
                res = await axios.get(url, {
                    headers: { "Cache-Control": "no-cache" },
                });
                appendNew(res.data || []);
            } else {
                const r = await fetch(url, {
                    cache: "no-store",
                    headers: { Accept: "application/json" },
                });
                if (!r.ok) return;
                const data = await r.json();
                appendNew(data || []);
            }
        } catch (err) {
            // fail silently but log for dev
            // console.error('loadMessages', err);
        }
    }

    // polling
    const POLL_MS = 3000;
    let pollHandle = setInterval(loadMessages, POLL_MS);
    window.addEventListener("focus", loadMessages);
    document.addEventListener("visibilitychange", function () {
        if (document.visibilityState === "visible") {
            loadMessages();
            clearInterval(pollHandle);
            pollHandle = setInterval(loadMessages, POLL_MS);
        } else {
            clearInterval(pollHandle);
            pollHandle = setInterval(loadMessages, POLL_MS * 6);
        }
    });

    // initial fetch
    loadMessages();

    // auto-resize textarea (simple)
    function autoResize(el) {
        if (!el) return;
        el.style.height = "auto";
        el.style.height = Math.min(el.scrollHeight, 180) + "px";
    }
    if (input) {
        autoResize(input);
        input.addEventListener("input", () => autoResize(input));
        // Enter to send (Shift+Enter -> newline)
        input.addEventListener("keydown", (e) => {
            if (e.key === "Enter" && !e.shiftKey) {
                e.preventDefault();
                if (sendBtn) sendBtn.click();
            }
        });
    }

    // optimistic append helper
    function optimisticAppend(body) {
        const tmp = {
            id: "tmp-" + Date.now(),
            from_admin: true,
            body,
            created_at: new Date().toISOString(),
        };
        const node = renderMsg(tmp);
        node.style.opacity = "0.85";
        if (chatBox) chatBox.appendChild(node);
        scrollChat();
        return node;
    }

    // submit handler
    if (form) {
        form.addEventListener("submit", async function (e) {
            e.preventDefault();
            if (!input) return;
            const body = input.value.trim();
            if (!body) return;
            if (sendBtn) sendBtn.disabled = true;
            const optimisticNode = optimisticAppend(body);
            input.value = "";
            autoResize(input);

            try {
                if (useAxios) {
                    const res = await axios.post(postUrl, { body });
                    if (res && res.data) {
                        // remove optimistic node then append server response
                        if (optimisticNode && optimisticNode.parentNode)
                            optimisticNode.parentNode.removeChild(
                                optimisticNode
                            );
                        appendNew(
                            Array.isArray(res.data) ? res.data : [res.data]
                        );
                    } else {
                        await loadMessages();
                    }
                } else {
                    const r = await fetch(postUrl, {
                        method: "POST",
                        headers: {
                            Accept: "application/json",
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": token,
                        },
                        body: JSON.stringify({ body }),
                    });
                    if (r.ok) {
                        const data = await r.json();
                        if (optimisticNode && optimisticNode.parentNode)
                            optimisticNode.parentNode.removeChild(
                                optimisticNode
                            );
                        appendNew(Array.isArray(data) ? data : [data]);
                    } else {
                        throw new Error("post failed");
                    }
                }
            } catch (err) {
                // replace optimistic with error text but do not throw
                if (optimisticNode) {
                    const b = optimisticNode.querySelector(".chat-body");
                    if (b) b.textContent = "Failed to send — try again.";
                    optimisticNode.style.background = "#ffecec";
                }
                // console.error('send failed', err);
            } finally {
                if (sendBtn) sendBtn.disabled = false;
                setTimeout(loadMessages, 700);
            }
        });
    }
});

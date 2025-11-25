// public/js/customerchat.js
document.addEventListener("DOMContentLoaded", function () {
    const wrap = document.getElementById("chat-wrap");
    if (!wrap) return;

    const fetchUrl = wrap.dataset.fetchUrl;
    const postUrl = wrap.dataset.postUrl;
    const token = wrap.dataset.csrfToken;

    const chatBox = document.getElementById("chat-box");
    const form = document.getElementById("chat-form");
    const input = document.getElementById("message-input");
    const sendBtn = document.getElementById("send-btn");
    const typingIndicator = document.getElementById("typing-indicator");
    const attachmentInput = document.getElementById("attachment-input");
    const attachBtn = document.querySelector(".chat-attach-btn");

    const previewBox = document.getElementById("attachment-preview");
    const previewName = document.querySelector(".chat-attachment-name");
    const previewClear = document.querySelector(".chat-attachment-remove");

    axios.defaults.headers.common["X-CSRF-TOKEN"] = token;
    axios.defaults.headers.common["Accept"] = "application/json";

    // clicking the paperclip opens file picker
    if (attachBtn && attachmentInput) {
        attachBtn.addEventListener("click", (e) => {
            e.preventDefault();
            attachmentInput.click();
        });

        attachmentInput.addEventListener("change", () => {
            const file = attachmentInput.files[0];
            if (file) {
                previewName.textContent = file.name;
                previewBox.style.display = "flex";
            } else {
                previewName.textContent = "";
                previewBox.style.display = "none";
            }
        });
    }

    // remove selected file
    if (previewClear) {
        previewClear.addEventListener("click", () => {
            attachmentInput.value = "";
            previewName.textContent = "";
            previewBox.style.display = "none";
        });
    }

    // auto-resize textarea
    function autoResize(el) {
        el.style.height = "auto";
        el.style.height = Math.min(el.scrollHeight, 180) + "px";
    }
    autoResize(input);
    input.addEventListener("input", () => autoResize(input));

    function escapeHtml(unsafe) {
        if (!unsafe) return "";
        return String(unsafe)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // render one message (with clickable images)
    function renderOneMessage(m) {
        const isAdmin = !!m.from_admin;

        const container = document.createElement("div");
        container.className =
            "chat-message " + (isAdmin ? "from-admin" : "from-user");
        if (m.id) container.dataset.msgId = m.id;

        const meta = document.createElement("div");
        meta.className = "chat-meta";

        const whoSpan = document.createElement("span");
        whoSpan.className = "chat-who";
        whoSpan.textContent = isAdmin ? "Admin" : "You";

        const timeEl = document.createElement("time");
        timeEl.className = "chat-time";
        try {
            const d = new Date(m.created_at);
            timeEl.textContent = d.toLocaleString();
        } catch (e) {
            timeEl.textContent = m.created_at || "";
        }

        meta.appendChild(whoSpan);
        meta.appendChild(timeEl);

        const body = document.createElement("div");
        body.className = "chat-body";
        body.textContent = m.body || "";

        // images: array of URLs
        if (Array.isArray(m.images)) {
            m.images.forEach((url) => {
                if (!url) return;
                const att = document.createElement("div");
                att.className = "chat-attachment";

                const link = document.createElement("a");
                link.href = url;
                link.target = "_blank";
                link.rel = "noopener";

                const img = document.createElement("img");
                img.className = "chat-image";
                img.src = url;
                img.alt = "Attachment";

                link.appendChild(img);
                att.appendChild(link);
                body.appendChild(att);
            });
        }

        container.appendChild(meta);
        container.appendChild(body);

        return container;
    }

    function scrollChat() {
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    async function loadMessages() {
        try {
            const url =
                fetchUrl +
                (fetchUrl.includes("?") ? "&" : "?") +
                "_=" +
                Date.now();
            const res = await axios.get(url, {
                headers: { "Cache-Control": "no-cache" },
            });
            if (res && Array.isArray(res.data)) {
                chatBox.innerHTML = "";
                res.data.forEach((m) => {
                    chatBox.appendChild(renderOneMessage(m));
                });
                scrollChat();
            }
        } catch (err) {
            console.error("Messages load failed", err);
        }
    }

    const POLL_MS = 3000;
    let pollHandle = setInterval(loadMessages, POLL_MS);

    document.addEventListener("visibilitychange", function () {
        clearInterval(pollHandle);
        if (document.visibilityState === "visible") {
            loadMessages();
            pollHandle = setInterval(loadMessages, POLL_MS);
        } else {
            pollHandle = setInterval(loadMessages, POLL_MS * 6);
        }
    });
    window.addEventListener("focus", loadMessages);
    loadMessages();

    // Enter to send, Shift+Enter for newline
    input.addEventListener("keydown", (e) => {
        if (e.key === "Enter" && !e.shiftKey) {
            e.preventDefault();
            sendBtn.click();
        }
    });

    // typing indicator (local only)
    let typing = false,
        typingTimer = null;
    input.addEventListener("input", () => {
        if (!typing) {
            typing = true;
            typingIndicator.textContent = "Typing...";
            typingIndicator.setAttribute("aria-hidden", "false");
        }
        clearTimeout(typingTimer);
        typingTimer = setTimeout(() => {
            typing = false;
            typingIndicator.textContent = "";
            typingIndicator.setAttribute("aria-hidden", "true");
        }, 1200);
    });

    // submit: send text + file via FormData
    form.addEventListener("submit", async function (e) {
        e.preventDefault();

        const formData = new FormData(form);
        const body = String(formData.get("body") || "").trim();
        const file = attachmentInput && attachmentInput.files[0];

        if (!body && !file) {
            return;
        }

        sendBtn.disabled = true;

        try {
            const res = await axios.post(postUrl, formData, {
                headers: {
                    "X-CSRF-TOKEN": token,
                    Accept: "application/json",
                    "Content-Type": "multipart/form-data",
                },
            });

            if (res && res.data) {
                chatBox.appendChild(renderOneMessage(res.data));
                scrollChat();
            }

            // clear form + preview
            form.reset();
            previewName.textContent = "";
            previewBox.style.display = "none";
            autoResize(input);
        } catch (err) {
            console.error("Send failed", err);
            alert("Could not send message.");
        } finally {
            sendBtn.disabled = false;
        }
    });
});

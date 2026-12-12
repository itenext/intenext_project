@php
$wa = preg_replace('/\D/', '', (string) config('intenext.whatsapp'));
$waUrl = $wa ? 'https://wa.me/' . $wa . '?text=' . urlencode('Hello Intenext Solutions, I would like to discuss a project.') : '';

try {
$faqs = \App\Models\ChatbotFaq::active()->orderBy('sort_order')->orderBy('id')->limit(6)->get(['id', 'question']);
} catch (\Throwable $e) {
$faqs = collect();
}

$faqsJson = json_encode($faqs->map(fn ($f) => ['id' => $f->id, 'q' => $f->question])->values());
@endphp

<style>
    .icb {
        position: fixed;
        right: 1.25rem;
        bottom: 1.25rem;
        z-index: 60;
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-family: inherit;
    }

    .icb[hidden],
    .icb-panel[hidden] {
        display: none;
    }

    /* ---------- Launcher: label + bubble ---------- */
    .icb-label {
        padding: 0.5rem 0.95rem;
        border-radius: 9999px;
        white-space: nowrap;
        font-size: 0.8rem;
        font-weight: 700;
        color: #30385f;
        background: #fff;
        box-shadow: 0 10px 24px -10px rgb(32 39 71 / 0.55), 0 0 0 1px rgb(32 39 71 / 0.06);
        animation: icb-label-in 0.5s ease 1s both;
    }

    .icb-open .icb-label {
        display: none;
    }

    @keyframes icb-label-in {
        from {
            opacity: 0;
            transform: translateX(8px);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    .icb-bubble {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 3.75rem;
        height: 3.75rem;
        border: 2px solid transparent;
        border-radius: 9999px;
        cursor: pointer;
        color: #30385f;
        background:
            linear-gradient(#fff, #eef1f9) padding-box,
            linear-gradient(135deg, #5268b5, #202747) border-box;
        box-shadow: 0 14px 30px -8px rgb(32 39 71 / 0.6), 0 0 0 4px rgb(255 255 255 / 0.18);
        transition: transform 0.2s ease;
        animation: icb-pulse 2.6s ease-out infinite;
    }

    .icb-bubble:hover {
        transform: scale(1.06);
    }

    .icb-bubble:focus-visible {
        outline: 3px solid #5268b5;
        outline-offset: 3px;
    }

    .icb-bubble svg {
        width: 1.9rem;
        height: 1.9rem;
    }

    .icb-bubble .icb-x {
        display: none;
    }

    @keyframes icb-pulse {
        0% {
            box-shadow: 0 14px 30px -8px rgb(32 39 71 / 0.6), 0 0 0 4px rgb(255 255 255 / 0.18), 0 0 0 0 rgb(82 104 181 / 0.5);
        }

        70%,
        100% {
            box-shadow: 0 14px 30px -8px rgb(32 39 71 / 0.6), 0 0 0 4px rgb(255 255 255 / 0.18), 0 0 0 16px rgb(82 104 181 / 0);
        }
    }

    /* Open state: the bubble turns into a navy close button. */
    .icb-open .icb-bubble {
        color: #fff;
        animation: none;
        background:
            linear-gradient(135deg, #30385f, #5268b5) padding-box,
            linear-gradient(135deg, #5268b5, #202747) border-box;
    }

    .icb-open .icb-bubble .icb-x {
        display: block;
    }

    .icb-open .icb-bubble .icb-chat {
        display: none;
    }

    .icb-dot {
        position: absolute;
        top: 0.05rem;
        right: 0.05rem;
        width: 0.85rem;
        height: 0.85rem;
        border-radius: 9999px;
        background: #22c55e;
        border: 2px solid #fff;
    }

    .icb-open .icb-dot {
        display: none;
    }

    /* ---------- Chat panel ---------- */
    .icb-panel {
        position: fixed;
        right: 1.25rem;
        bottom: 6rem;
        z-index: 60;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        width: min(22.5rem, calc(100vw - 1.5rem));
        height: min(34rem, calc(100dvh - 8rem));
        border-radius: 1.25rem;
        background: #fff;
        box-shadow: 0 28px 60px -20px rgb(32 39 71 / 0.55), 0 0 0 1px rgb(32 39 71 / 0.08);
        animation: icb-in 0.22s ease;
    }

    @keyframes icb-in {
        from {
            opacity: 0;
            transform: translateY(10px) scale(0.98);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    .icb-head {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        padding: 0.85rem 1rem;
        color: #fff;
        background: linear-gradient(135deg, #202747, #30385f 60%, #5268b5);
    }

    .icb-avatar {
        display: grid;
        place-items: center;
        flex: none;
        width: 2.4rem;
        height: 2.4rem;
        border-radius: 9999px;
        background: #fff;
        overflow: hidden;
    }

    .icb-avatar img {
        width: 1.7rem;
        height: 1.7rem;
        object-fit: contain;
    }

    .icb-title {
        font-size: 0.95rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .icb-sub {
        margin-top: 0.1rem;
        font-size: 0.72rem;
        color: rgb(255 255 255 / 0.75);
    }

    .icb-head-btn {
        display: inline-grid;
        place-items: center;
        width: 2rem;
        height: 2rem;
        margin-left: auto;
        border: 0;
        border-radius: 9999px;
        color: #fff;
        background: rgb(255 255 255 / 0.12);
        cursor: pointer;
    }

    .icb-head-btn:hover {
        background: rgb(255 255 255 / 0.22);
    }

    .icb-head-btn svg {
        width: 1.05rem;
        height: 1.05rem;
    }

    .icb-body {
        display: flex;
        flex: 1;
        flex-direction: column;
        gap: 0.6rem;
        overflow-y: auto;
        padding: 1rem;
        background: #f5f7fb;
        overscroll-behavior: contain;
    }

    .icb-msg {
        max-width: 86%;
        padding: 0.6rem 0.85rem;
        border-radius: 1rem;
        font-size: 0.875rem;
        line-height: 1.45;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .icb-bot {
        align-self: flex-start;
        color: #202435;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-bottom-left-radius: 0.25rem;
    }

    .icb-user {
        align-self: flex-end;
        color: #fff;
        background: #30385f;
        border-bottom-right-radius: 0.25rem;
    }

    .icb-typing {
        display: inline-flex;
        gap: 0.25rem;
        padding: 0.75rem 0.9rem;
    }

    .icb-typing span {
        width: 0.4rem;
        height: 0.4rem;
        border-radius: 9999px;
        background: #94a3b8;
        animation: icb-bounce 1s infinite ease-in-out;
    }

    .icb-typing span:nth-child(2) {
        animation-delay: 0.15s;
    }

    .icb-typing span:nth-child(3) {
        animation-delay: 0.3s;
    }

    @keyframes icb-bounce {

        0%,
        80%,
        100% {
            transform: translateY(0);
            opacity: 0.5;
        }

        40% {
            transform: translateY(-4px);
            opacity: 1;
        }
    }

    .icb-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
    }

    .icb-chip {
        padding: 0.4rem 0.75rem;
        border: 1px solid rgb(48 56 95 / 0.25);
        border-radius: 9999px;
        font: inherit;
        font-size: 0.8rem;
        font-weight: 600;
        text-align: left;
        color: #30385f;
        background: #fff;
        cursor: pointer;
        transition: background 0.15s ease, color 0.15s ease;
    }

    .icb-chip:hover {
        color: #fff;
        background: #30385f;
    }

    .icb-link {
        align-self: flex-start;
        padding: 0.45rem 0.9rem;
        border-radius: 9999px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #fff;
        text-decoration: none;
        background: #30385f;
    }

    .icb-link:hover {
        background: #202747;
    }

    .icb-lead {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        padding: 0.85rem;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        background: #fff;
    }

    .icb-lead input,
    .icb-foot input[type="text"] {
        box-sizing: border-box;
        width: 100%;
        padding: 0.55rem 0.7rem;
        border: 1px solid #cbd5e1;
        border-radius: 0.6rem;
        font: inherit;
        font-size: 0.875rem;
        color: #202435;
        background: #fff;
    }

    .icb-lead input:focus,
    .icb-foot input[type="text"]:focus {
        outline: 2px solid rgb(82 104 181 / 0.45);
        border-color: #5268b5;
    }

    .icb-hp {
        position: absolute !important;
        left: -9999px !important;
        width: 1px !important;
        height: 1px !important;
        opacity: 0;
    }

    .icb-err {
        font-size: 0.78rem;
        font-weight: 600;
        color: #dc2626;
    }

    .icb-submit {
        padding: 0.6rem 1rem;
        border: 0;
        border-radius: 9999px;
        font: inherit;
        font-size: 0.85rem;
        font-weight: 700;
        color: #fff;
        background: #30385f;
        cursor: pointer;
    }

    .icb-submit:hover {
        background: #202747;
    }

    .icb-submit:disabled {
        opacity: 0.6;
        cursor: wait;
    }

    .icb-foot {
        border-top: 1px solid #e2e8f0;
        padding: 0.6rem 0.75rem 0.7rem;
        background: #fff;
    }

    .icb-row {
        display: flex;
        gap: 0.5rem;
    }

    .icb-send {
        display: inline-grid;
        place-items: center;
        flex: none;
        width: 2.4rem;
        height: 2.4rem;
        border: 0;
        border-radius: 9999px;
        color: #fff;
        background: #30385f;
        cursor: pointer;
    }

    .icb-send:hover {
        background: #202747;
    }

    .icb-send svg {
        width: 1.05rem;
        height: 1.05rem;
    }

    .icb-links {
        display: flex;
        flex-wrap: wrap;
        gap: 0.9rem;
        margin-top: 0.55rem;
        font-size: 0.75rem;
    }

    .icb-links button,
    .icb-links a {
        padding: 0;
        border: 0;
        font: inherit;
        font-weight: 600;
        color: #5268b5;
        text-decoration: none;
        background: none;
        cursor: pointer;
    }

    .icb-links button:hover,
    .icb-links a:hover {
        text-decoration: underline;
    }

    @media (max-width: 479px) {
        .icb {
            right: 0.9rem;
            bottom: 0.9rem;
        }

        .icb-label {
            display: none;
        }

        .icb-panel {
            right: 0.75rem;
            left: 0.75rem;
            bottom: 5.5rem;
            width: auto;
            height: min(34rem, calc(100dvh - 7rem));
        }

        .icb-lead input,
        .icb-foot input[type="text"] {
            font-size: 16px;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .icb-panel,
        .icb-typing span {
            animation: none;
        }

        .icb-bubble {
            transition: none;
            animation: none;
        }

        .icb-label {
            animation: none;
        }
    }

    @media print {
        .icb {
            display: none;
        }
    }
</style>

<div id="icb" class="icb" hidden
    data-ask="{{ route('chatbot.ask') }}"
    data-lead="{{ route('chatbot.lead') }}"
    data-csrf="{{ csrf_token() }}"
    data-faqs="{{ $faqsJson }}">

    <section id="icb-panel" class="icb-panel" role="dialog" aria-label="Chat with Intenext Solutions" hidden>
        <header class="icb-head">
            <span class="icb-avatar"><img src="{{ asset('images/logo/intenext-logo.webp') }}" alt="" width="28" height="28"></span>
            <div>
                <p class="icb-title">Intenext Assistant</p>
                <p class="icb-sub">Instant answers from our team's FAQ</p>
            </div>
            <button type="button" id="icb-close" class="icb-head-btn" aria-label="Close chat">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </header>

        <div id="icb-body" class="icb-body" aria-live="polite"></div>

        <div class="icb-foot">
            <form id="icb-form" class="icb-row" autocomplete="off">
                <input id="icb-input" type="text" maxlength="200" placeholder="Type your question..." aria-label="Type your question">
                <button type="submit" class="icb-send" aria-label="Send">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m22 2-7 20-4-9-9-4Z" />
                        <path d="M22 2 11 13" />
                    </svg>
                </button>
            </form>
            <div class="icb-links">
                <button type="button" id="icb-talk">Talk to our team</button>
                @if($waUrl)
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer">Chat on WhatsApp</a>
                @endif
            </div>
        </div>
    </section>

    <span class="icb-label" aria-hidden="true">Chat with us</span>

    <button type="button" id="icb-bubble" class="icb-bubble" aria-expanded="false" aria-controls="icb-panel" aria-label="Open chat">
        <svg class="icb-chat" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 8V4H8" />
            <rect width="16" height="12" x="4" y="8" rx="2" />
            <path d="M2 14h2" />
            <path d="M20 14h2" />
            <path d="M15 13v2" />
            <path d="M9 13v2" />
        </svg>
        <svg class="icb-x" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M18 6 6 18" />
            <path d="m6 6 12 12" />
        </svg>
        <span class="icb-dot" aria-hidden="true"></span>
    </button>
</div>

<script>
    (function() {
        var root = document.getElementById("icb");
        if (!root) return;
        root.hidden = false; // the bubble only appears when JavaScript works

        var panel = root.querySelector("#icb-panel");
        var bubble = root.querySelector("#icb-bubble");
        var closeBtn = root.querySelector("#icb-close");
        var body = root.querySelector("#icb-body");
        var form = root.querySelector("#icb-form");
        var input = root.querySelector("#icb-input");
        var talkBtn = root.querySelector("#icb-talk");

        var faqs = [];
        try {
            faqs = JSON.parse(root.dataset.faqs || "[]");
        } catch (e) {
            faqs = [];
        }

        var reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        var greeted = false;
        var busy = false;
        var lastQuestion = "";

        function el(tag, cls, text) {
            var n = document.createElement(tag);
            if (cls) n.className = cls;
            if (text) n.textContent = text;
            return n;
        }

        function toBottom() {
            body.scrollTop = body.scrollHeight;
        }

        function say(text, who) {
            var m = el("div", "icb-msg icb-" + who, text);
            body.appendChild(m);
            toBottom();
            return m;
        }

        function safeUrl(u) {
            return typeof u === "string" && (/^\/(?!\/)/.test(u) || /^https?:\/\//i.test(u));
        }

        function addLink(label, url) {
            if (!label || !safeUrl(url)) return;
            var a = el("a", "icb-link", label);
            a.href = url;
            if (/^https?:\/\//i.test(url)) {
                a.target = "_blank";
                a.rel = "noopener noreferrer";
            }
            body.appendChild(a);
            toBottom();
        }

        function chips(items) {
            var wrap = el("div", "icb-chips");
            items.forEach(function(it) {
                var b = el("button", "icb-chip", it.label);
                b.type = "button";
                b.addEventListener("click", function() {
                    if (!busy) it.run();
                });
                wrap.appendChild(b);
            });
            body.appendChild(wrap);
            toBottom();
        }

        function typing() {
            var t = el("div", "icb-msg icb-bot icb-typing");
            t.appendChild(el("span"));
            t.appendChild(el("span"));
            t.appendChild(el("span"));
            body.appendChild(t);
            toBottom();
            return t;
        }

        function later(fn) {
            if (reduce) fn();
            else setTimeout(fn, 350);
        }

        function post(url, data) {
            return fetch(url, {
                method: "POST",
                credentials: "same-origin",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": root.dataset.csrf,
                    "X-Requested-With": "XMLHttpRequest"
                },
                body: JSON.stringify(data)
            }).then(function(r) {
                return r.json().catch(function() {
                    return {};
                }).then(function(j) {
                    return {
                        status: r.status,
                        json: j
                    };
                });
            });
        }

        function errorText(r) {
            if (r && r.status === 429) return "Bahut zyada requests ho gayi hain. Kripya thodi der baad try karein.";
            return "Kuch gadbad ho gayi. Kripya thodi der baad try karein.";
        }

        function showTopics() {
            if (!faqs.length) return;
            chips(faqs.map(function(f) {
                return {
                    label: f.q,
                    run: function() {
                        say(f.q, "user");
                        ask({
                            faq_id: f.id
                        }, f.q);
                    }
                };
            }));
        }

        function followUp() {
            var items = [];
            if (faqs.length) items.push({
                label: "More topics",
                run: showTopics
            });
            items.push({
                label: "Talk to our team",
                run: function() {
                    showLead("");
                }
            });
            chips(items);
        }

        function greet() {
            say("Namaste! \uD83D\uDC4B Main Intenext Solutions ka assistant hoon. Aap kis baare mein jaanna chahte hain? Neeche se topic chunein ya apna sawal likhein.", "bot");
            showTopics();
        }

        function ask(payload, text) {
            busy = true;
            lastQuestion = text || "";
            var t = typing();
            post(root.dataset.ask, payload).then(function(r) {
                later(function() {
                    t.remove();
                    busy = false;
                    if (r.status === 200 && r.json && r.json.found) {
                        say(r.json.answer, "bot");
                        addLink(r.json.link_label, r.json.link_url);
                        followUp();
                    } else if (r.status === 200) {
                        say("Iska jawab main nahi de paunga. Apna naam aur phone chhodiye, team aapko call karegi.", "bot");
                        showLead(lastQuestion);
                    } else {
                        say(errorText(r), "bot");
                    }
                });
            }).catch(function() {
                later(function() {
                    t.remove();
                    busy = false;
                    say(errorText(null), "bot");
                });
            });
        }

        function showLead(question) {
            var old = body.querySelector(".icb-lead");
            if (old) {
                old.querySelector("input").focus();
                return;
            }

            var f = el("form", "icb-lead");
            var name = el("input");
            name.type = "text";
            name.name = "name";
            name.placeholder = "Your name";
            name.required = true;
            name.maxLength = 120;
            name.autocomplete = "name";
            name.setAttribute("aria-label", "Your name");
            var phone = el("input");
            phone.type = "tel";
            phone.name = "phone";
            phone.placeholder = "Phone number";
            phone.required = true;
            phone.maxLength = 20;
            phone.autocomplete = "tel";
            phone.setAttribute("aria-label", "Phone number");
            var email = el("input");
            email.type = "email";
            email.name = "email";
            email.placeholder = "Email (optional)";
            email.maxLength = 190;
            email.autocomplete = "email";
            email.setAttribute("aria-label", "Email (optional)");
            var hp = el("input", "icb-hp");
            hp.type = "text";
            hp.name = "website";
            hp.tabIndex = -1;
            hp.autocomplete = "off";
            hp.setAttribute("aria-hidden", "true");
            var err = el("p", "icb-err");
            err.hidden = true;
            var btn = el("button", "icb-submit", "Request a call back");
            btn.type = "submit";

            [name, phone, email, hp, err, btn].forEach(function(n) {
                f.appendChild(n);
            });

            f.addEventListener("submit", function(e) {
                e.preventDefault();
                if (busy) return;
                busy = true;
                btn.disabled = true;
                err.hidden = true;

                post(root.dataset.lead, {
                    name: name.value.trim(),
                    phone: phone.value.trim(),
                    email: email.value.trim(),
                    question: question || "",
                    website: hp.value
                }).then(function(r) {
                    busy = false;
                    if (r.status === 200 && r.json && r.json.ok) {
                        f.remove();
                        say("Dhanyavaad! Hamari team jald hi aapse sampark karegi.", "bot");
                        return;
                    }
                    btn.disabled = false;
                    var msg = errorText(r);
                    if (r.status === 422 && r.json && r.json.errors) {
                        var first = Object.keys(r.json.errors)[0];
                        if (first && r.json.errors[first][0]) msg = r.json.errors[first][0];
                    }
                    err.textContent = msg;
                    err.hidden = false;
                }).catch(function() {
                    busy = false;
                    btn.disabled = false;
                    err.textContent = errorText(null);
                    err.hidden = false;
                });
            });

            body.appendChild(f);
            toBottom();
            name.focus();
        }

        function setOpen(open) {
            root.classList.toggle("icb-open", open);
            panel.hidden = !open;
            bubble.setAttribute("aria-expanded", String(open));
            bubble.setAttribute("aria-label", open ? "Close chat" : "Open chat");
            if (open) {
                if (!greeted) {
                    greeted = true;
                    greet();
                }
                setTimeout(function() {
                    input.focus();
                }, 60);
            }
        }

        bubble.addEventListener("click", function() {
            setOpen(panel.hidden);
        });
        closeBtn.addEventListener("click", function() {
            setOpen(false);
            bubble.focus();
        });
        document.addEventListener("keydown", function(e) {
            if (e.key === "Escape" && !panel.hidden) {
                setOpen(false);
                bubble.focus();
            }
        });
        talkBtn.addEventListener("click", function() {
            showLead("");
        });

        form.addEventListener("submit", function(e) {
            e.preventDefault();
            if (busy) return;
            var text = input.value.trim().slice(0, 200);
            if (!text) return;
            input.value = "";
            say(text, "user");
            ask({
                message: text
            }, text);
        });
    })();
</script>
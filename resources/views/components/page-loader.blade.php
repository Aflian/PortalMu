{{-- Loading overlay untuk setiap transisi halaman (klik tautan / submit form). --}}
<style>
    #page-loader {
        position: fixed;
        inset: 0;
        z-index: 200;
        display: grid;
        place-items: center;
        background: rgba(244, 246, 248, 0.88);
        -webkit-backdrop-filter: blur(2px);
        backdrop-filter: blur(2px);
        font-family: "Instrument Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
        opacity: 0;
        transition: opacity 160ms cubic-bezier(0.2, 0, 0, 1);
    }
    #page-loader[hidden] { display: none !important; }
    #page-loader.pl-visible { opacity: 1; }

    #page-progress {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        z-index: 201;
        overflow: hidden;
        background: rgba(15, 98, 254, 0.12);
    }
    #page-progress[hidden] { display: none !important; }
    #page-progress span {
        position: absolute;
        top: 0;
        bottom: 0;
        width: 40%;
        border-radius: 999px;
        background: linear-gradient(90deg, rgba(15, 98, 254, 0), #0F62FE, rgba(15, 98, 254, 0));
        animation: pl-sweep 1.1s cubic-bezier(0.65, 0, 0.35, 1) infinite;
    }
    @keyframes pl-sweep {
        from { left: -40%; }
        to { left: 100%; }
    }

    .pl-card {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px 22px 16px 16px;
        border: 1px solid #E2E8EE;
        border-radius: 8px;
        background: #FFFFFF;
        box-shadow: 0 8px 24px rgba(16, 32, 46, 0.10);
        transform: translateY(6px) scale(0.99);
        transition: transform 180ms cubic-bezier(0.2, 0, 0, 1);
    }
    #page-loader.pl-visible .pl-card { transform: translateY(0) scale(1); }
    .pl-mark {
        position: relative;
        display: grid;
        place-items: center;
        width: 44px;
        height: 44px;
        flex: none;
    }
    .pl-mark img {
        width: 36px;
        height: 36px;
        object-fit: contain;
        border-radius: 4px;
    }
    .pl-mark::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 8px;
        border: 2px solid rgba(15, 98, 254, 0.18);
        border-top-color: #0F62FE;
        animation: pl-spin 760ms linear infinite;
    }
    @keyframes pl-spin { to { transform: rotate(360deg); } }
    .pl-copy { min-width: 0; }
    .pl-label {
        display: block;
        margin: 0;
        font-size: 14px;
        font-weight: 600;
        line-height: 20px;
        letter-spacing: -0.01em;
        color: #10202E;
    }
    .pl-hint {
        display: block;
        margin: 2px 0 0;
        font-size: 12px;
        line-height: 18px;
        color: #5B6B7A;
    }
    @media (max-width: 420px) {
        .pl-card { padding: 14px 18px 14px 14px; gap: 12px; }
        .pl-hint { display: none; }
    }
    @media (prefers-reduced-motion: reduce) {
        #page-loader, .pl-card { transition: none; }
        #page-progress span { animation: none; left: 0; width: 100%; opacity: 0.5; }
        .pl-mark::after { animation: none; border: 2px solid rgba(15, 98, 254, 0.35); }
    }
</style>

<div id="page-progress" aria-hidden="true" hidden><span></span></div>

<div id="page-loader" role="status" aria-live="polite" aria-label="Memuat halaman" hidden>
    <div class="pl-card">
        <span class="pl-mark" aria-hidden="true">
            <img src="{{ asset('images/template/logo.png') }}" alt="" width="36" height="36" decoding="async">
        </span>
        <span class="pl-copy">
            <span class="pl-label" data-loader-label>Memuat halaman…</span>
            <span class="pl-hint">Menyiapkan konten terbaru</span>
        </span>
    </div>
</div>

<script>
    (function () {
        var overlay = document.getElementById('page-loader');
        var progress = document.getElementById('page-progress');
        if (!overlay || !progress) return;

        var label = overlay.querySelector('[data-loader-label]');
        var pending = false;
        var displayTimer = null;
        var guardTimer = null;

        function reset() {
            window.clearTimeout(displayTimer);
            window.clearTimeout(guardTimer);
            pending = false;
            overlay.classList.remove('pl-visible');
            overlay.hidden = true;
            progress.hidden = true;
            document.documentElement.removeAttribute('aria-busy');
        }

        function paint(text) {
            if (label && text) label.textContent = text;
            overlay.hidden = false;
            document.documentElement.setAttribute('aria-busy', 'true');
            window.requestAnimationFrame(function () { overlay.classList.add('pl-visible'); });
            window.clearTimeout(guardTimer);
            guardTimer = window.setTimeout(reset, 15000);
        }

        function schedule(text) {
            if (pending) return;
            pending = true;
            progress.hidden = false;
            window.clearTimeout(displayTimer);
            displayTimer = window.setTimeout(function () { paint(text); }, 200);
        }

        function isSameDocumentAnchor(url) {
            return url.pathname === window.location.pathname &&
                url.search === window.location.search &&
                url.hash !== '';
        }

        document.addEventListener('click', function (event) {
            if (event.defaultPrevented || event.button !== 0) return;
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

            var link = event.target && event.target.closest ? event.target.closest('a[href]') : null;
            if (!link) return;
            if (link.hasAttribute('data-no-loader') || link.hasAttribute('download')) return;
            if (link.target && link.target !== '_self') return;

            var href = link.getAttribute('href');
            if (!href || href.charAt(0) === '#' || /^(mailto:|tel:|javascript:)/i.test(href)) return;

            var url;
            try { url = new URL(link.href, window.location.href); } catch (error) { return; }
            if (url.origin !== window.location.origin || isSameDocumentAnchor(url)) return;

            window.setTimeout(function () {
                if (!event.defaultPrevented) schedule('Memuat halaman…');
            }, 0);
        }, false);

        document.addEventListener('submit', function (event) {
            var form = event.target;
            if (!form || form.nodeName !== 'FORM' || event.defaultPrevented) return;
            if (form.hasAttribute('data-no-loader')) return;
            if (form.target && form.target !== '_self') return;

            window.setTimeout(function () {
                if (!event.defaultPrevented) schedule('Memproses permintaan…');
            }, 0);
        }, false);

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) reset();
        });
    })();
</script>

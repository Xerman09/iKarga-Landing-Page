<aside
    id="ikarga-cookie-banner"
    role="region"
    aria-label="Cookie and Data Privacy Consent"
    class="fixed inset-x-0 bottom-0 z-50 border-t border-border-subtle bg-bg-surface/95 px-4 py-3 shadow-lg backdrop-blur sm:py-4"
    data-cookie-banner
>
    <div class="mx-auto flex max-w-6xl flex-col items-start justify-between gap-3 sm:flex-row sm:items-center sm:gap-4">
        <div class="text-xs leading-relaxed text-text-secondary">
            <p class="font-semibold text-text-primary">
                Cookie &amp; RA 10173 Data Privacy Notice
            </p>
            <p class="mt-1">
                iKarga (Powered by USIntellix) uses strictly necessary session and CSRF cookies to secure your account.
                Optional analytics cookies remain disabled unless you explicitly accept. Read our
                <a href="{{ route('legal.privacy') }}" class="font-semibold text-brand-primary underline">Privacy Policy</a>
                and
                <a href="{{ route('legal.cookies') }}" class="font-semibold text-brand-primary underline">Cookie Policy</a>
                or contact our DPO at
                <a href="mailto:dpo@ikarga.ph" class="font-semibold text-brand-primary underline">dpo@ikarga.ph</a>.
            </p>
        </div>

        <div class="flex w-full items-center gap-2 sm:w-auto sm:shrink-0">
            <button
                type="button"
                data-cookie-choice="essential"
                class="min-h-11 flex-1 rounded-lg border border-border-subtle bg-bg-canvas px-3 py-2 text-center text-xs font-semibold text-text-primary transition hover:bg-brand-tint focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary sm:flex-none sm:px-4"
            >
                Essential Only
            </button>
            <button
                type="button"
                data-cookie-choice="all"
                class="min-h-11 flex-1 rounded-lg bg-brand-primary px-3 py-2 text-center text-xs font-semibold leading-tight text-white transition hover:opacity-90 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary sm:flex-none sm:px-4"
            >
                Accept Optional Analytics
            </button>
        </div>
    </div>

    <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">
        (function () {
            try {
                const banner = document.getElementById('ikarga-cookie-banner');
                if (!banner) return;
                const saved = localStorage.getItem('ikarga-cookie-consent');
                if (saved === 'essential' || saved === 'all') {
                    banner.style.display = 'none';
                    return;
                }
                // Reserve room at the end of the page only while the fixed banner is
                // showing, so it never covers the footer and leaves no gap once dismissed.
                const reserveSpace = function () {
                    document.body.style.paddingBottom = banner.offsetHeight + 'px';
                };
                reserveSpace();
                window.addEventListener('resize', reserveSpace);
                banner.querySelectorAll('[data-cookie-choice]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        const choice = btn.getAttribute('data-cookie-choice') || 'essential';
                        localStorage.setItem('ikarga-cookie-consent', choice);
                        banner.style.display = 'none';
                        window.removeEventListener('resize', reserveSpace);
                        document.body.style.paddingBottom = '';
                    });
                });
            } catch (e) {
                // Keep banner accessible if storage is unavailable
            }
        })();
    </script>
</aside>

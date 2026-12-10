{{-- Exit-intent prompt. Uses the configured WhatsApp contact and existing quotation page. --}}
@if (!empty($site['whatsapp_url']))
    @php
        $exitWhatsAppMessage = "Hi Trinity Mabati, I'd like help roofing my project. Please assist me.";
        $exitWhatsAppUrl = $site['whatsapp_url'] . (str_contains($site['whatsapp_url'], '?') ? '&' : '?') . 'text=' . rawurlencode($exitWhatsAppMessage);
    @endphp
    <style>
        .trinity-exit { position: fixed; inset: 0; z-index: 90; display: none; align-items: center; justify-content: center; padding: 20px; background: rgba(12, 18, 24, .68); }
        .trinity-exit.is-visible { display: flex; }
        .trinity-exit__card { position: relative; display: grid; grid-template-columns: minmax(0,  .95fr) minmax(0, 1.05fr); align-items: stretch; gap: 0; width: min(960px, 100%); min-height: 410px; max-height: min(620px, calc(100vh - 40px)); padding: 0; overflow: hidden; border: 0; border-radius: 8px; background: #fff; box-shadow: 0 26px 90px rgba(0,0,0,.32); }
        .trinity-exit__image { display: block; width: 100%; height: 100%; min-height: 410px; max-height: 620px; object-fit: cover; border: 0; border-radius: 0; background: #f1f3f5; }
        .trinity-exit__content { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 28px; padding: 58px clamp(28px, 5vw, 64px); }
        .trinity-exit__copy { display: flex; align-items: center; justify-content: center; text-align: center; }
        .trinity-exit__title { margin: 0; color: #17212b; font-size: clamp(30px, 4vw, 42px); font-weight: 750; line-height: 1.12; letter-spacing: -.03em; text-align: center; }
        .trinity-exit__actions { display: flex; flex-direction: column; width: min(310px, 100%); gap: 12px; }
        .trinity-exit__button { display: inline-flex; min-height: 52px; align-items: center; justify-content: center; gap: 8px; padding: 13px 18px; border: 0; border-radius: 8px; color: #fff; font-size: 15px; font-weight: 700; text-align: center; text-decoration: none; transition: filter .15s ease, transform .15s ease; }
        .trinity-exit__button:hover { filter: brightness(.94); transform: translateY(-1px); }
        .trinity-exit__button--whatsapp { background: #16834a; }
        .trinity-exit__button--quote { background: var(--primary-color, #a51f2b); }
        .trinity-exit__close { position: absolute; top: 12px; right: 12px; z-index: 1; display: grid; width: 38px; height: 38px; place-items: center; border: 0; border-radius: 50%; background: rgba(238, 240, 242, .94); color: #29323b; font-size: 24px; line-height: 1; cursor: pointer; }
        @media (max-width: 640px) {
            .trinity-exit { padding: 14px; }
            .trinity-exit__card { display: flex; width: min(520px, 100%); min-height: 0; max-height: calc(100vh - 28px); }
            .trinity-exit__image { display: none; }
            .trinity-exit__content { width: 100%; gap: 24px; padding: 64px 26px 32px; }
            .trinity-exit__title { font-size: clamp(26px, 7vw, 34px); }
            .trinity-exit__actions { width: 100%; }
            .trinity-exit__button { min-height: 48px; font-size: 14px; }
            .trinity-exit__close { top: 9px; right: 9px; width: 34px; height: 34px; font-size: 22px; }
        }
        @media (prefers-reduced-motion: reduce) { .trinity-exit__button { transition: none; } }
    </style>
    <div class="trinity-exit" id="trinity-exit-popup" aria-hidden="true">
        <section class="trinity-exit__card" role="dialog" aria-modal="true" aria-labelledby="trinity-exit-title">
            <img class="trinity-exit__image" src="{{ url('public/images/trinity-mabati-product-4.webp') }}"
                alt="Quality roofing sheets from Trinity Mabati" loading="lazy">
            <div class="trinity-exit__content">
                <div class="trinity-exit__copy">
                    <h2 class="trinity-exit__title" id="trinity-exit-title">Let us roof your project</h2>
                </div>
                <div class="trinity-exit__actions">
                    <a class="trinity-exit__button trinity-exit__button--whatsapp" href="{{ $exitWhatsAppUrl }}"
                        target="_blank" rel="noopener noreferrer">
                        <i class="fab fa-whatsapp" aria-hidden="true"></i> WhatsApp Us
                    </a>
                    <a class="trinity-exit__button trinity-exit__button--quote" href="{{ route('frontend.quotation.index') }}">
                        Get a Quote
                    </a>
                </div>
            </div>
            <button type="button" class="trinity-exit__close" aria-label="Close popup" data-exit-close>&times;</button>
        </section>
    </div>
    <script>
        (function () {
            const popup = document.getElementById('trinity-exit-popup');
            if (!popup) return;
            const closeButton = popup.querySelector('[data-exit-close]');
            const sessionKey = 'trinity_exit_popup_shown_v2';
            let shownThisTab = false;

            // Check whether this tab has already displayed the exit-intent prompt.
            function hasShownExitPopup() {
                try {
                    return shownThisTab || sessionStorage.getItem(sessionKey) === '1';
                } catch (error) {
                    return shownThisTab;
                }
            }

            // Record the display for this tab session so the prompt cannot repeat in this tab.
            function recordExitPopupShown() {
                shownThisTab = true;
                try {
                    sessionStorage.setItem(sessionKey, '1');
                } catch (error) {
                    // Keep the in-memory guard when browser storage is unavailable.
                }
            }

            // Hide the prompt after it has been displayed; it will not reopen in this tab.
            function dismissExitPopup() {
                popup.classList.remove('is-visible');
                popup.setAttribute('aria-hidden', 'true');
            }

            // Show the prompt once when a desktop visitor moves the pointer out through the top edge.
            function showExitPopup(event) {
                if (event.clientY > 0 || window.matchMedia('(pointer: coarse)').matches || popup.classList.contains('is-visible') || hasShownExitPopup()) return;
                recordExitPopupShown();
                popup.classList.add('is-visible');
                popup.setAttribute('aria-hidden', 'false');
                closeButton.focus({preventScroll: true});
            }

            document.addEventListener('mouseout', function (event) {
                if (!event.relatedTarget && !event.toElement) showExitPopup(event);
            });
            closeButton.addEventListener('click', dismissExitPopup);
            popup.addEventListener('click', function (event) {
                if (event.target === popup) dismissExitPopup();
            });
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && popup.classList.contains('is-visible')) dismissExitPopup();
            });
        })();
    </script>
@endif

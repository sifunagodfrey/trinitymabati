{{-- Compact exit-intent prompt. Uses the configured WhatsApp contact and existing quotation page. --}}
@if (!empty($site['whatsapp_url']))
    @php
        $exitWhatsAppMessage = "Hi Trinity Mabati, I'd like help roofing my project. Please assist me.";
        $exitWhatsAppUrl = $site['whatsapp_url'] . (str_contains($site['whatsapp_url'], '?') ? '&' : '?') . 'text=' . rawurlencode($exitWhatsAppMessage);
    @endphp
    <style>
        .trinity-exit { position: fixed; inset: 0; z-index: 90; display: none; align-items: center; justify-content: center; padding: 18px; background: rgba(12, 18, 24, .62); }
        .trinity-exit.is-visible { display: flex; }
        .trinity-exit__card { position: relative; display: grid; grid-template-columns: minmax(100px,  .85fr) minmax(180px, 1.35fr) minmax(145px, .9fr); align-items: center; gap: clamp(12px, 2.2vw, 30px); width: min(760px, 100%); min-height: 190px; padding: 22px 54px 22px 22px; overflow: hidden; border: 1px solid #e7e9ed; border-radius: 8px; background: #fff; box-shadow: 0 22px 70px rgba(0,0,0,.24); }
        .trinity-exit__image { width: 100%; aspect-ratio: 1 / 1; max-height: 150px; object-fit: cover; border-radius: 8px; background: #f1f3f5; }
        .trinity-exit__copy { display: flex; align-items: center; justify-content: center; text-align: center; }
        .trinity-exit__title { margin: 0; color: #17212b; font-size: clamp(20px, 3vw, 30px); font-weight: 750; line-height: 1.15; letter-spacing: -.03em; text-align: center; }
        .trinity-exit__actions { display: flex; flex-direction: column; gap: 10px; }
        .trinity-exit__button { display: inline-flex; min-height: 46px; align-items: center; justify-content: center; gap: 8px; padding: 11px 14px; border-radius: 8px; color: #fff; font-size: 14px; font-weight: 700; text-align: center; text-decoration: none; transition: filter .15s ease, transform .15s ease; }
        .trinity-exit__button:hover { filter: brightness(.94); transform: translateY(-1px); }
        .trinity-exit__button--whatsapp { background: #16834a; }
        .trinity-exit__button--quote { background: var(--primary-color, #a51f2b); }
        .trinity-exit__close { position: absolute; top: 9px; right: 10px; display: grid; width: 34px; height: 34px; place-items: center; border: 0; border-radius: 50%; background: #eef0f2; color: #29323b; font-size: 22px; line-height: 1; cursor: pointer; }
        @media (max-width: 560px) {
            .trinity-exit { padding: 12px; }
            .trinity-exit__card { grid-template-columns: 76px minmax(0, 1fr) 116px; gap: 10px; min-height: 130px; padding: 14px 38px 14px 12px; }
            .trinity-exit__image { max-height: 76px; }
            .trinity-exit__title { font-size: clamp(15px, 4vw, 19px); }
            .trinity-exit__actions { gap: 7px; }
            .trinity-exit__button { min-height: 38px; padding: 8px 7px; font-size: 11px; }
            .trinity-exit__close { top: 5px; right: 5px; width: 28px; height: 28px; font-size: 19px; }
        }
        @media (max-width: 360px) {
            .trinity-exit__card { grid-template-columns: 58px minmax(0, 1fr) 100px; gap: 7px; padding-left: 9px; }
            .trinity-exit__image { max-height: 58px; }
            .trinity-exit__button { font-size: 10px; }
        }
        @media (prefers-reduced-motion: reduce) { .trinity-exit__button { transition: none; } }
    </style>
    <div class="trinity-exit" id="trinity-exit-popup" aria-hidden="true">
        <section class="trinity-exit__card" role="dialog" aria-modal="true" aria-labelledby="trinity-exit-title">
            <img class="trinity-exit__image" src="{{ url('public/images/hrinity-mabati-hero.webp') }}"
                alt="Quality roofing sheets from Trinity Mabati" loading="lazy">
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
            <button type="button" class="trinity-exit__close" aria-label="Close popup" data-exit-close>&times;</button>
        </section>
    </div>
    <script>
        (function () {
            const popup = document.getElementById('trinity-exit-popup');
            if (!popup) return;
            const card = popup.querySelector('.trinity-exit__card');
            const closeButton = popup.querySelector('[data-exit-close]');
            // Hide the prompt without recording a permanent dismissal; a new exit intent can show it again.
            function dismissExitPopup() {
                popup.classList.remove('is-visible');
                popup.setAttribute('aria-hidden', 'true');
            }

            // Show the card whenever a desktop visitor moves the pointer out through the top edge.
            function showExitPopup(event) {
                if (event.clientY > 0 || window.matchMedia('(pointer: coarse)').matches || popup.classList.contains('is-visible')) return;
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
            card.addEventListener('mouseleave', function () {
                if (popup.classList.contains('is-visible')) dismissExitPopup();
            });
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && popup.classList.contains('is-visible')) dismissExitPopup();
            });
        })();
    </script>
@endif

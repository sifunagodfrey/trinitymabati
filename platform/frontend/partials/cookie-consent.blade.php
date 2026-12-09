{{-- First-party cookie notice and Google Consent Mode preference controls. --}}
<style>
    .trinity-cookie-banner { position: fixed; right: 0; bottom: 0; left: 0; z-index: 100; display: none; border-top: 1px solid #e5e7eb; background: #fff; color: #20242a; box-shadow: 0 -8px 30px rgba(0,0,0,.10); }
    .trinity-cookie-banner.is-visible { display: block; }
    .trinity-cookie-banner__inner { display: flex; max-width: 1440px; margin: 0 auto; align-items: center; justify-content: space-between; gap: 24px; padding: 18px 28px; }
    .trinity-cookie-banner__copy { min-width: 0; }
    .trinity-cookie-banner__title { margin: 0 0 5px; font-size: 17px; font-weight: 700; }
    .trinity-cookie-banner__text { margin: 0; color: #555d66; font-size: 14px; line-height: 1.6; }
    .trinity-cookie-banner__text a { color: var(--primary-color, #a51f2b); text-decoration: underline; }
    .trinity-cookie-banner__actions { display: flex; flex-shrink: 0; flex-wrap: wrap; justify-content: flex-end; gap: 10px; }
    .trinity-cookie-banner__button { min-height: 46px; padding: 10px 17px; border: 1px solid var(--primary-color, #a51f2b); border-radius: 8px; background: #fff; color: var(--primary-color, #a51f2b); font-size: 14px; font-weight: 700; cursor: pointer; }
    .trinity-cookie-banner__button--accept { background: var(--primary-color, #a51f2b); color: #fff; }
    @media (max-width: 760px) {
        .trinity-cookie-banner__inner { align-items: stretch; flex-direction: column; gap: 14px; padding: 16px; }
        .trinity-cookie-banner__actions { justify-content: stretch; }
        .trinity-cookie-banner__button { flex: 1 1 130px; }
    }
</style>
<div class="trinity-cookie-banner" id="trinity-cookie-banner" role="region" aria-label="Cookie preferences" aria-live="polite">
    <div class="trinity-cookie-banner__inner">
        <div class="trinity-cookie-banner__copy">
            <h2 class="trinity-cookie-banner__title">Cookies and privacy</h2>
            <p class="trinity-cookie-banner__text">
                Essential cookies keep the store, cart and checkout working. With your permission, analytics cookies help us understand site visits and improve your experience.
                Read our <a href="{{ route('frontend.cookie-policy') }}">Cookie Policy</a> and
                <a href="{{ route('frontend.privacy-policy.public') }}">Privacy Policy</a>.
            </p>
        </div>
        <div class="trinity-cookie-banner__actions">
            <button type="button" class="trinity-cookie-banner__button" data-cookie-reject>Reject optional cookies</button>
            <button type="button" class="trinity-cookie-banner__button trinity-cookie-banner__button--accept" data-cookie-accept>Accept optional cookies</button>
        </div>
    </div>
</div>
<script>
    (function () {
        const cookieName = 'trinity_cookie_consent';
        const banner = document.getElementById('trinity-cookie-banner');

        // Read the visitor's first-party consent choice without relying on third-party storage.
        function readConsent() {
            const entry = document.cookie.split('; ').find(row => row.startsWith(cookieName + '='));
            if (!entry) return null;
            try {
                const value = JSON.parse(decodeURIComponent(entry.substring(cookieName.length + 1)));
                return {analytics: value.analytics === true, marketing: value.marketing === true};
            } catch (_) { return null; }
        }

        // Save consent for six months; essential Laravel session cookies remain independent of optional consent.
        function saveConsent(analytics, marketing) {
            const value = encodeURIComponent(JSON.stringify({analytics, marketing, updatedAt: new Date().toISOString()}));
            document.cookie = cookieName + '=' + value + '; Max-Age=15552000; Path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
            window.trinityCookieConsent = {analytics, marketing};
            window.dispatchEvent(new CustomEvent('trinity:consent-updated', {detail: window.trinityCookieConsent}));
            banner?.classList.remove('is-visible');
        }

        // Expose the current choice before any deferred Google Analytics code checks consent.
        window.trinityCookieConsent = readConsent() || {analytics: false, marketing: false};
        window.dispatchEvent(new CustomEvent('trinity:consent-updated', {detail: window.trinityCookieConsent}));
        if (!readConsent()) banner?.classList.add('is-visible');

        banner?.querySelector('[data-cookie-accept]')?.addEventListener('click', function () {
            saveConsent(true, true);
        });
        banner?.querySelector('[data-cookie-reject]')?.addEventListener('click', function () {
            saveConsent(false, false);
        });

        // Allow visitors to reopen the banner from the footer to revise their choice.
        document.querySelectorAll('[data-open-cookie-settings]').forEach(function (button) {
            button.addEventListener('click', function () {
                banner?.classList.add('is-visible');
            });
        });
    })();
</script>

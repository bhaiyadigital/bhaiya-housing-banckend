<style>
    /* Hide scrollbar for Chrome, Safari and Opera */
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    /* Hide scrollbar for IE, Edge and Firefox */
    .no-scrollbar {
        -ms-overflow-style: none;  /* IE and Edge */
        scrollbar-width: none;  /* Firefox */
    }
</style>
<div class="relative mt-0 pt-0">
    <div>

        {{--
            Google reCAPTCHA v3 (invisible — no checkbox UI).
            Site key comes from config/services.php -> env('RECAPTCHA_SITE_KEY').
            Loaded once, guarded in case the site already includes it elsewhere.
        --}}
        @if(!isset($recaptchaSiteKey))
            @php($recaptchaSiteKey = config('services.recaptcha.site_key'))
        @endif
        @if($recaptchaSiteKey)
        <script>
            window.__recaptchaSiteKey = @json($recaptchaSiteKey);

            // The reCAPTCHA script is large, so it is fetched only when someone starts using a form.
            // Resolves true when grecaptcha is ready to use, false if it could not be loaded.
            window.loadRecaptcha = function () {
                if (window.__recaptchaLoading) return window.__recaptchaLoading;

                window.__recaptchaLoading = new Promise(function (resolve) {
                    function ready() { window.grecaptcha.ready(function () { resolve(true); }); }
                    function failed() { window.__recaptchaLoading = null; resolve(false); }

                    if (window.grecaptcha && window.grecaptcha.ready) { ready(); return; }

                    var script = document.createElement('script');
                    script.src = 'https://www.google.com/recaptcha/api.js?render=' + encodeURIComponent(window.__recaptchaSiteKey);
                    script.async = true;
                    script.onload = ready;
                    script.onerror = function () { script.remove(); failed(); };
                    setTimeout(failed, 10000);
                    document.head.appendChild(script);
                });

                return window.__recaptchaLoading;
            };

            (function () {
                function warmUp(e) {
                    if (e.target.matches && e.target.matches('input, textarea, select')) {
                        window.loadRecaptcha();
                        document.removeEventListener('focusin', warmUp);
                    }
                }
                document.addEventListener('focusin', warmUp);
            })();
        </script>
        @once
        <style>
            /*
                Google's default reCAPTCHA v3 badge is a small fixed
                bottom-right shield icon — it visually collides with our
                own floating buttons in that corner. Hiding it is allowed
                by Google's terms ONLY if the required attribution text
                (see the form's "protected by reCAPTCHA" note) is shown
                somewhere on the page instead.
            */
            .grecaptcha-badge { visibility: hidden !important; }
        </style>
        @endonce
        @endif

        {{-- Phone Button — (বাম পাশে নিচে) --}}
        @if($setting?->extra)
        <div class="fixed lg:bottom-10 bottom-8 lg:left-20 left-4 z-40 w-fit">
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $setting->extra) }}"
                aria-label="Call us">
                <div class="relative w-12 h-12 flex items-center justify-center bg-[linear-gradient(180deg,#0088CD_0%,#A855F7_100%)] rounded-full shadow-lg cursor-pointer overflow-hidden">
                    <svg class="text-white relative z-10" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                        <path d="M9.39 6.01c.18.25.31.48.4.7.09.21.14.42.14.61 0 .24-.07.48-.21.71-.13.23-.32.47-.56.71l-.76.79c-.11.11-.16.24-.16.4 0 .08.01.15.03.23.03.08.06.14.08.2.18.33.49.76.93 1.28.45.52.93 1.05 1.45 1.58.54.53 1.06 1.02 1.59 1.47.52.44.95.74 1.29.92.05.02.11.05.18.08.08.03.16.04.25.04.17 0 .3-.06.41-.17l.76-.75c.25-.25.49-.44.72-.56.23-.14.46-.21.71-.21.19 0 .39.04.61.13.22.09.45.22.7.39l3.31 2.35c.26.18.44.39.55.64.1.25.16.5.16.78 0 .36-.08.73-.25 1.09-.17.36-.39.7-.68 1.02-.49.54-1.03.93-1.64 1.18-.6.25-1.25.38-1.95.38-1.02 0-2.11-.24-3.26-.73s-2.3-1.15-3.44-1.98a28.75 28.75 0 0 1-3.28-2.8 28.414 28.414 0 0 1-2.79-3.27c-.82-1.14-1.48-2.28-1.96-3.41C2.24 8.67 2 7.58 2 6.54c0-.68.12-1.33.36-1.93.24-.61.62-1.17 1.15-1.67C4.15 2.31 4.85 2 5.59 2c.28 0 .56.06.81.18.26.12.49.3.67.56"
                            stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span class="absolute inset-0 before:absolute before:top-0 before:left-[-75%] before:h-full before:w-[50%] before:bg-gradient-to-r before:from-transparent before:via-white/60 before:to-transparent before:skew-x-12 before:animate-shine" aria-hidden="true"></span>
                </div>
            </a>
        </div>
        @endif

        {{-- Chat Toggle + Socials — (বাম পাশে, ফোনের ঠিক উপরে) --}}
        @if($socials->isNotEmpty())
        {{-- the box is as tall as the hidden icons, so it must not catch taps meant for the page behind it --}}
        <div class="fixed lg:bottom-26 bottom-24 lg:left-20 left-4 z-40 pointer-events-none">
            <div class="relative flex flex-col items-center gap-2">

                {{-- Dynamic Social Icons --}}
                <div id="chat-icons"
                    class="flex flex-col items-center gap-2 transform transition-all duration-500 opacity-0 translate-y-6 pointer-events-none"
                    aria-hidden="true">

                    @php
                        // DB-stored icon HTML ($social->short) renders invisible for
                        // some platforms (same issue fixed in footer) — use known
                        // white SVGs by platform name, DB icon only as fallback.
                        $chatSocialIcons = [
                            'facebook' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>',
                            'instagram' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>',
                            'youtube' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22.54 6.42a2.78 2.78 0 00-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 00-1.95 1.96A29 29 0 001 12a29 29 0 00.46 5.58 2.78 2.78 0 001.95 1.96C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 001.95-1.96A29 29 0 0023 12a29 29 0 00-.46-5.58z"/><polygon points="9.75 15.02 15.5 12 9.75 8.98" fill="#0f2018"/></svg>',
                            'whatsapp' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12c0 1.85.5 3.57 1.37 5.06L2 22l4.94-1.37A9.96 9.96 0 0012 22c5.52 0 10-4.48 10-10S17.52 2 12 2z"/><path d="M17 15.17c0 .18-.04.37-.13.55-.12.23-.28.44-.5.62-.32.27-.67.4-1.04.4-.51 0-1.06-.12-1.63-.37a12.1 12.1 0 01-1.72-.99 12.6 12.6 0 01-3.04-3.04c-.42-.57-.75-1.14-.99-1.72-.25-.57-.37-1.12-.37-1.63 0-.36.13-.71.4-1.04.27-.32.58-.48.92-.48.13 0 .26.03.38.08.13.06.24.15.33.28l1.16 1.64c.09.13.15.24.19.35.04.1.07.2.07.3 0 .12-.04.24-.11.36-.07.12-.16.24-.28.36l-.38.4c-.06.06-.08.12-.08.2 0 .08.02.15.05.22.09.17.25.39.47.64.39.45.81.87 1.26 1.26.25.22.47.37.64.46.07.03.14.05.22.05.09 0 .15-.03.21-.09l.38-.38c.13-.13.25-.22.36-.28.12-.07.23-.1.36-.1.1 0 .2.02.31.07l1.66 1.18c.13.09.22.2.28.32.05.12.08.25.08.38z"/></svg>',
                            'linkedin' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>',
                            'messenger' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C6.36 2 2 6.13 2 11.7c0 2.91 1.19 5.44 3.14 7.17V22l3.22-1.77c1.1.3 2.32.47 3.64.47 5.64 0 10-4.13 10-9.7S17.64 2 12 2zm1.19 12.53l-2.55-2.72-4.98 2.72 5.48-5.81 2.61 2.72 4.92-2.72-5.48 5.81z"/></svg>',
                        ];
                        $chatSocialIcon = function ($social) use ($chatSocialIcons) {
                            $key = strtolower(trim($social->title ?? $social->name ?? ''));
                            foreach ($chatSocialIcons as $name => $svg) {
                                if (str_contains($key, $name)) return $svg;
                            }
                            return $social->short;
                        };
                    @endphp
                    @foreach($socials as $social)
                    <a href="{{ $social->url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Visit Bhaiya Housing on {{ $social->title }}"
                        title="Visit Bhaiya Housing on {{ $social->title }}"
                        tabindex="-1">
                        <div class="w-12 h-12 flex items-center justify-center rounded-full shadow-lg cursor-pointer transition-colors duration-300 hover:opacity-80 text-white [&_svg]:w-[22px] [&_svg]:h-[22px] [&_svg]:block"
                            style="background:{{ ($social->extra && !str_starts_with(trim($social->extra), '{')) ? $social->extra : '#1a73e8' }};">
                            {!! $chatSocialIcon($social) !!}
                        </div>
                    </a>
                    @endforeach

                </div>

                {{-- Toggle Button --}}
                <button
                    id="chat-toggle-btn"
                    type="button"
                    aria-expanded="false"
                    aria-controls="chat-icons"
                    aria-label="Open chat options"
                    class="pointer-events-auto relative w-12 h-12 flex items-center justify-center bg-[linear-gradient(180deg,#0088CD_0%,#A855F7_100%)] rounded-full shadow-lg cursor-pointer overflow-hidden border-0 p-0 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2">
                    <svg class="text-white relative z-10" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                        <path d="M4.13 5.55C2.8 7.12 2 9.11 2 11.26c0 2.9 1.44 5.48 3.68 7.18V22l3.36-1.89c.94.27 1.93.41 2.96.41 5.52 0 10-4.15 10-9.26C22 6.15 17.52 2 12 2c-1.38 0-2.7.26-3.89.73"
                            stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="m11.28 9.25-3.78 4.5 3.69-.9 1.55.9 3.76-4.5-3.51.9-1.71-.9Z"
                            stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span class="absolute inset-0 before:absolute before:top-0 before:left-[-75%] before:h-full before:w-[50%] before:bg-gradient-to-r before:from-transparent before:via-white/50 before:to-transparent before:skew-x-12 before:animate-shine" aria-hidden="true"></span>
                </button>

            </div>
        </div>
        @endif

        {{-- Scroll to Top Button — (ডান পাশে নিচে) --}}
        <button
            id="scroll-to-top-btn"
            type="button"
            aria-label="Scroll to top"
            class="fixed lg:bottom-10 bottom-8 lg:right-20 right-4 z-40 w-12 h-12 flex items-center justify-center bg-[linear-gradient(180deg,#0088CD_0%,#A855F7_100%)] rounded-full shadow-lg border-0 p-0 cursor-pointer overflow-hidden opacity-0 translate-y-6 pointer-events-none transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2">
            <svg class="text-white relative z-10" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <polyline points="18 15 12 9 6 15"></polyline>
            </svg>
            <span class="absolute inset-0 before:absolute before:top-0 before:left-[-75%] before:h-full before:w-[50%] before:bg-gradient-to-r before:from-transparent before:via-white/50 before:to-transparent before:skew-x-12 before:animate-shine" aria-hidden="true"></span>
        </button>

        {{-- ===================== Apartment Inquiry Chat Widget — (ডান পাশে, scroll-to-top এর ঠিক উপরে) ===================== --}}




    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // Guard against this whole script running more than once — if this
        // partial ever gets included twice on the same page (layout +
        // page-level include, for example), every button below would get
        // TWO click listeners, firing two concurrent submissions from a
        // single click. That race condition explains inconsistent
        // behavior between browsers (whichever request's response lands
        // last wins the UI state), even when the first request already
        // saved to the DB successfully.
        if (window.__floatingWidgetsInitialized) {
            return;
        }
        window.__floatingWidgetsInitialized = true;

        // Resolves with a fresh reCAPTCHA v3 token, or null if the site key
        // isn't configured / the script hasn't loaded — submission still
        // works in that case, it's just unprotected (e.g. local dev without keys).
        function getRecaptchaToken(action) {
            if (!window.loadRecaptcha) {
                return Promise.resolve(null);
            }
            return window.loadRecaptcha().then(function(loaded) {
                if (!loaded) {
                    return null;
                }
                return window.grecaptcha.execute(window.__recaptchaSiteKey, { action: action })
                    .then(function(token) { return token; }, function() { return null; });
            });
        }

        // --- Chat Toggle Logic ---
        const toggleBtn = document.getElementById('chat-toggle-btn');
        const chatIcons = document.getElementById('chat-icons');
        if (toggleBtn && chatIcons) {
            const chatLinks = chatIcons.querySelectorAll('a');
            let isOpen = false;

            toggleBtn.addEventListener('click', function() {
                isOpen = !isOpen;
                if (isOpen) {
                    chatIcons.classList.remove('opacity-0', 'translate-y-6', 'pointer-events-none');
                    chatIcons.classList.add('opacity-100', 'translate-y-0', 'pointer-events-auto');
                    chatIcons.setAttribute('aria-hidden', 'false');
                    toggleBtn.setAttribute('aria-expanded', 'true');
                    toggleBtn.setAttribute('aria-label', 'Close chat options');
                    chatLinks.forEach(link => link.removeAttribute('tabindex'));
                } else {
                    chatIcons.classList.remove('opacity-100', 'translate-y-0', 'pointer-events-auto');
                    chatIcons.classList.add('opacity-0', 'translate-y-6', 'pointer-events-none');
                    chatIcons.setAttribute('aria-hidden', 'true');
                    toggleBtn.setAttribute('aria-expanded', 'false');
                    toggleBtn.setAttribute('aria-label', 'Open chat options');
                    chatLinks.forEach(link => link.setAttribute('tabindex', '-1'));
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && isOpen) {
                    toggleBtn.click();
                    toggleBtn.focus();
                }
            });
        }

        // --- Scroll to Top Logic ---
        const scrollTopBtn = document.getElementById('scroll-to-top-btn');
        if (scrollTopBtn) {
            // স্ক্রল ৩০০ পিক্সেল অতিক্রম করলে বাটনটি দেখাবে
            window.addEventListener('scroll', function() {
                if (window.scrollY > 300) {
                    scrollTopBtn.classList.remove('opacity-0', 'translate-y-6', 'pointer-events-none');
                    scrollTopBtn.classList.add('opacity-100', 'translate-y-0', 'pointer-events-auto');
                } else {
                    scrollTopBtn.classList.remove('opacity-100', 'translate-y-0', 'pointer-events-auto');
                    scrollTopBtn.classList.add('opacity-0', 'translate-y-6', 'pointer-events-none');
                }
            });

            // বাটনে ক্লিক করলে স্মুথ স্ক্রল হয়ে উপরে যাবে
            scrollTopBtn.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }

        // --- Apartment Inquiry Widget Logic ---
        const inquiryToggleBtn = document.getElementById('inquiry-toggle-btn');
        const inquiryCard = document.getElementById('inquiry-card');
        const inquiryCloseBtn = document.getElementById('inquiry-close-btn');
        const inquiryForm = document.getElementById('inquiry-form');
        const inquiryError = document.getElementById('inquiry-error');
        const successOverlay = document.getElementById('inquiry-success-overlay');

        if (inquiryToggleBtn && inquiryCard) {

            const DISMISS_KEY = 'inquiryWidgetDismissed';

            function markInquiryDismissed() {
                try { sessionStorage.setItem(DISMISS_KEY, '1'); } catch (e) {}
            }

            function wasInquiryDismissed() {
                try { return sessionStorage.getItem(DISMISS_KEY) === '1'; } catch (e) { return false; }
            }

            // On mobile the ticker wraps to several lines, so its real height
            // varies. Measure it (and the header) and cap the card so it
            // never slides underneath them.
            function fitInquiryCard() {
                if (window.innerWidth >= 1024) {
                    inquiryCard.style.maxHeight = '';
                    return;
                }
                const ticker = document.querySelector('.bh-ticker-text');
                const header = document.getElementById('site-header');
                const tickerBottom = ticker && ticker.parentElement ? ticker.parentElement.getBoundingClientRect().bottom : 0;
                const headerBottom = header ? header.getBoundingClientRect().bottom : 0;
                const top = Math.max(tickerBottom, headerBottom, 0) + 8;
                const bottomOffset = 96; // matches bottom-24
                inquiryCard.style.maxHeight = Math.max(200, window.innerHeight - top - bottomOffset) + 'px';
            }
            window.addEventListener('resize', fitInquiryCard);

            function openInquiryCard() {
                fitInquiryCard();
                inquiryCard.classList.remove('hidden');
                // reflow before animating in
                requestAnimationFrame(() => {
                    inquiryCard.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
                    inquiryCard.classList.add('opacity-100', 'scale-100');
                });
                inquiryToggleBtn.setAttribute('aria-expanded', 'true');
                inquiryToggleBtn.setAttribute('aria-label', 'Close apartment inquiry form');
                // Page scroll stays enabled on purpose — no overflow lock on <body>.
            }

            function closeInquiryCard() {
                inquiryCard.classList.remove('opacity-100', 'scale-100');
                inquiryCard.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
                inquiryToggleBtn.setAttribute('aria-expanded', 'false');
                inquiryToggleBtn.setAttribute('aria-label', 'Open apartment inquiry form');
                setTimeout(() => inquiryCard.classList.add('hidden'), 300);
                // Once dismissed (in any way) it should not auto-pop again
                // on later pages this session — only manual clicks reopen it.
                markInquiryDismissed();
            }

            function isInquiryOpen() {
                return !inquiryCard.classList.contains('hidden') && inquiryCard.classList.contains('opacity-100');
            }

            inquiryToggleBtn.addEventListener('click', function() {
                isInquiryOpen() ? closeInquiryCard() : openInquiryCard();
            });

            inquiryCloseBtn.addEventListener('click', closeInquiryCard);

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && isInquiryOpen()) {
                    closeInquiryCard();
                }
            });

            // Auto-open the form once per browser session, on desktop only. On
            // phones and tablets it covered most of the screen on arrival (bad
            // for visitors and for Google's mobile speed and popup rules), so
            // there it opens only from the floating button.
            // Once the user closes it (× button, Escape,
            // clicking the toggle to close, or a successful submit), it
            // will NOT auto-open again on subsequent page loads this
            // session — it just sits as a normal floating button that
            // opens only when clicked.
            // Exception: the customer / landowner contact pages already have
            // their own form, so the popup must not cover it on arrival.
            const skipInquiryAutoOpen = @json(request()->routeIs('contact', 'landowner'));
            const isDesktop = window.matchMedia('(min-width: 1024px)').matches; // same breakpoint as the card layout
            if (isDesktop && !skipInquiryAutoOpen && !wasInquiryDismissed()) {
                setTimeout(openInquiryCard, 900);
            }

            // --- Form submit (AJAX) ---
            // inquiryForm is a <div>, not a real <form>, so there's no native
            // submit event or FormData(form) shortcut — fields are collected
            // and validated manually, and the request fires on a button click.
            const inquirySubmitBtn = document.getElementById('inquiry-submit-btn');

            function resetInquiryFieldStyles() {
                inquiryForm.querySelectorAll('input, textarea').forEach(function(el) {
                    el.classList.remove('border-red-500');
                });
            }

            if (inquiryForm && inquirySubmitBtn) {
                let inquirySubmitInFlight = false;

                inquirySubmitBtn.addEventListener('click', function() {
                    if (inquirySubmitInFlight) {
                        return; // a request is already out — ignore extra clicks
                    }

                    inquiryError.classList.add('hidden');
                    resetInquiryFieldStyles();

                    const nameEl = document.getElementById('inquiry-name');
                    const phoneEl = document.getElementById('inquiry-phone');
                    const missing = [];

                    if (!nameEl.value.trim()) { missing.push(nameEl); }
                    if (!phoneEl.value.trim()) { missing.push(phoneEl); }

                    if (missing.length) {
                        missing.forEach(el => el.classList.add('border-red-500'));
                        inquiryError.textContent = 'Name and Phone are required.';
                        inquiryError.classList.remove('hidden');
                        missing[0].focus();
                        return;
                    }

                    inquirySubmitInFlight = true;
                    const originalLabel = inquirySubmitBtn.textContent;
                    inquirySubmitBtn.disabled = true;
                    inquirySubmitBtn.textContent = 'Sending...';

                    getRecaptchaToken('inquiry_submit').then(function(token) {
                        const formData = new FormData();
                        inquiryForm.querySelectorAll('input, textarea').forEach(function(el) {
                            if (el.name) { formData.append(el.name, el.value); }
                        });
                        if (token) {
                            formData.append('g-recaptcha-response', token);
                        }

                        // Add fb_event_id for CAPI deduplication
                        const fbEventId = 'lead_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
                        formData.append('fb_event_id', fbEventId);

                        // Fire the Pixel event
                        if (typeof fbq === 'function') {
                            const name = document.getElementById('inquiry-name')?.value || '';
                            const phone = document.getElementById('inquiry-phone')?.value || '';
                            const email = document.getElementById('inquiry-email')?.value || '';
                            fbq('track', 'Lead', {
                                content_name: 'contact_inquiry',
                                em: email,
                                ph: phone,
                                fn: name
                            }, {eventID: fbEventId});
                        }

                        return fetch(inquiryForm.dataset.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: formData,
                        });
                    })
                        .then(async (res) => {
                            const raw = await res.text();
                            let data = {};
                            try { data = raw ? JSON.parse(raw) : {}; } catch (parseErr) {
                                // Response wasn't valid JSON — log the raw body so the
                                // real cause (HTML error page, redirect, etc.) is visible
                                // in the console instead of a generic message.
                                console.error('Inquiry form: non-JSON response', res.status, raw);
                            }
                            if (!res.ok) {
                                const err = new Error('Request failed with status ' + res.status);
                                err.data = data;
                                throw err;
                            }
                            return data;
                        })
                        .then(function() {
                            inquiryForm.querySelectorAll('input[type="text"], input[type="tel"], input[type="email"], textarea').forEach(function(el) {
                                el.value = '';
                            });
                            closeInquiryCard();
                            showSuccessOverlay();
                        })
                        .catch(function(err) {
                            // Log the actual error (network failure, blocked
                            // request, parse error, etc.) so it's visible in
                            // the console instead of only the generic message.
                            console.error('Inquiry form submit failed:', err);
                            const messages = err && err.data && err.data.errors
                                ? Object.values(err.data.errors).flat().join(' ')
                                : 'Something went wrong. Please check the form and try again.';
                            inquiryError.textContent = messages;
                            inquiryError.classList.remove('hidden');
                        })
                        .finally(function() {
                            inquirySubmitInFlight = false;
                            inquirySubmitBtn.disabled = false;
                            inquirySubmitBtn.textContent = originalLabel;
                        });
                });
            }
        }

        function showSuccessOverlay() {
    if (!successOverlay) return;
    // Make overlay interactive
    successOverlay.classList.remove('hidden', 'pointer-events-none');
    requestAnimationFrame(() => successOverlay.classList.add('opacity-100'));

    // Close button handling – hides overlay when X is clicked
    const closeBtn = document.getElementById('inquiry-success-close-btn');
    if (closeBtn) {
        closeBtn.addEventListener('click', () => {
            successOverlay.classList.remove('opacity-100');
            // after transition, hide element and restore pointer-events-none
            setTimeout(() => {
                successOverlay.classList.add('hidden', 'pointer-events-none');
            }, 300);
        });
    }
}
    });
</script>
@endpush
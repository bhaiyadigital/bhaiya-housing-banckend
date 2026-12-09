    @php $showBanner = (bool) config('app.maintenance_banner', false); @endphp
    @if ($showBanner)
    <!-- ── Top Announcement Ticker (enable with MAINTENANCE_BANNER=true) ── -->
    <div id="top-ticker" class="fixed top-0 left-0 w-full z-[51] border-b border-black/10 bg-white py-1.5 md:py-2 px-3 md:px-4 text-center text-black text-xs leading-snug md:leading-normal md:text-base tracking-wide"
        style="font-family: 'Jost', sans-serif;">
        <p class="bh-ticker-text m-0">
            We are currently updating some information on our website to serve you better. We’ll be back soon!
            For urgent inquiries, please contact us at
            <a href="tel:+8801938886333" class="whitespace-nowrap text-black font-semibold underline underline-offset-2 hover:opacity-70 transition-opacity">+880 1938-886333</a>
        </p>
    </div>
    @endif

    <style>
        @keyframes bh-ticker-text-anim {
            0% {
                opacity: 0;
                transform: translateY(-6px);
            }
            14%, 100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .bh-ticker-text {
            animation: bh-ticker-text-anim 5s ease-out infinite;
        }
    </style>

    <style>
        /* Mobile only: line the logo and menu button up with the page content (24px gutter).
           The logo SVG is 180x75; a 180x60 box letterboxed it and left an 18px gap on the left,
           and .container added another 32px of padding on top of the header padding. */
        @media (max-width: 767px) {
            #site-header { padding-left: 24px; padding-right: 24px; }
            #site-header .container { padding-left: 0; padding-right: 4px; }
            #site-header img[alt="Bhaiya Housing logo"] { width: 144px; height: 60px; aspect-ratio: 144 / 60; }
            /* centre the three menu lines vertically so they sit on the same line as the logo */
            #site-header #menuToggle { justify-content: center; }
        }
    </style>

        <!-- ── Header ── -->
        <header id="site-header" class="fixed {{ $showBanner ? 'top-9' : 'top-0' }} left-0 w-full z-50 py-4 md:py-6 p-4 md:p-0"
            style="transition: transform 0.4s ease, background 0.4s ease; transform: translateZ(0); z-index: 50;">
        <div class="container  flex items-center justify-between mx-auto m-auto">
            <!-- Logo -->
            <a href="/" class="z-50 flex-shrink-0" aria-label="home page logo">

                <img src="{{ asset($setting->img_path) }}" alt="Bhaiya Housing logo" title="Bhaiya Housing logo" width="180" height="60"
                    style="aspect-ratio: 180 / 60; display: block;" fetchpriority="high" loading="eager" decoding="sync">

                <span class="hidden text-white font-semibold tracking-widest text-base md:text-xl"
                    style="font-family:'Jost',sans-serif;">
                    {{ strtoupper($setting->title ?? 'BHAIYA HOUSING') }}
                </span>

            </a>
            <!-- Hamburger -->
            <button id="menuToggle" onclick="openMenu()" class="z-50 flex flex-col gap-1.5 group cursor-pointer p-3 -m-3"
                aria-label="Open menu">
                <span
                    class="w-7 md:w-8 h-px bg-white transition-all duration-300 group-hover:w-9 md:group-hover:w-10"></span>
                <span
                    class="w-4 md:w-5 h-px bg-white transition-all duration-300 group-hover:w-9 md:group-hover:w-10"></span>
                <span
                    class="w-7 md:w-8 h-px bg-white transition-all duration-300 group-hover:w-9 md:group-hover:w-10"></span>
            </button>
        </div>
    </header>

    {{-- The ticker wraps to several lines on mobile, so keep the header
         directly below it instead of at a fixed 36px offset. --}}
    <script>
        (function () {
            var ticker = document.getElementById('top-ticker');
            var header = document.getElementById('site-header');
            if (!ticker || !header) return;
            function place() { header.style.top = ticker.offsetHeight + 'px'; }
            place();
            window.addEventListener('resize', place);
            window.addEventListener('load', place);
            if (window.ResizeObserver) new ResizeObserver(place).observe(ticker);
        })();
    </script>

    <!-- ── Full Screen Menu Overlay ── -->
    <div id="menuOverlay" class="fixed inset-0 z-[100] flex flex-col pointer-events-none" style="background:#0f2018;">

        <!-- BG texture -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <img src="{{ asset('assets/images/menu-bg.webp') }}" alt="" width="1920" height="1080"
                class="w-full h-full object-cover opacity-15" loading="lazy" />
        </div>

        <!-- Right side bg image -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden" style="z-index:0;">
            <div class="absolute right-0 top-0 w-1/2 h-full opacity-50"
                style="background-image: url('/assets/images/bg-news.png'); background-repeat: repeat-y; background-size: 100% auto;">
            </div>
        </div>

        <!-- Top bar -->
        <div class="relative z-10 flex items-center justify-between px-6 sm:px-8 md:px-14 py-5 md:py-7 flex-shrink-0">
            <a href="/" aria-label="home page image">
                <img src="{{ asset($setting->img_path ?? '') }}" alt="{{ $setting->title ?? 'Bhaiya' }}" title="{{ $setting->title ?? 'Bhaiya' }}" width="120"
                    height="40" class="h-8 md:h-10 w-auto object-contain" loading="lazy" />
                <span class="hidden text-white font-semibold text-lg tracking-widest"
                    style="font-family:'Jost',sans-serif;">
                    {{ strtoupper($setting->title ?? 'BHAIYA HOUSING') }}
                </span>
            </a>
            <button onclick="closeMenu()" aria-label="Close menu"
                class="text-white opacity-70 hover:opacity-100 transition-opacity duration-300 cursor-pointer p-4 -m-4">
                <svg width="24" height="24" viewBox="0 0 28 28" fill="none" stroke="white" stroke-width="1.5"
                    stroke-linecap="round" aria-hidden="true">
                    <line x1="4" y1="4" x2="24" y2="24" />
                    <line x1="24" y1="4" x2="4" y2="24" />
                </svg>
            </button>
        </div>

        <!-- Body: Image left + Nav right -->
        <div
            class="relative z-10 flex flex-1 items-center justify-center md:justify-around px-6 sm:px-8 md:px-14 gap-8 overflow-hidden">

            <!-- Left: Hover Image — hidden on mobile -->
            <div class="hidden md:block w-5/12 flex-shrink-0 pr-8 lg:pr-16">
                <div class="overflow-hidden" style="height:clamp(220px,38vw,500px);" id="menuImageWrap">
                    <img id="menuImage" src="{{ asset('assets/images/m3.webp') }}" alt="" width="600"
                        height="800" class="w-full h-full object-cover transition-all duration-500"
                        style="transform:scale(1.05);" loading="lazy" decoding="async" />
                </div>
            </div>

            <!-- Right: Nav links -->
            <div class="flex flex-1 items-center justify-center md:justify-end">
                <div class="flex flex-col justify-end gap-4 md:gap-6 w-full max-w-xs md:max-w-none nav-container">

                    @php
                        $staticLinks = [
                            ['href' => '/', 'label' => 'Home', 'key' => 'home'],
                            ['href' => '/about', 'label' => 'About Us', 'key' => 'about'],
                            ['href' => '/projects', 'label' => 'Projects', 'key' => 'projects'],
                            ['href' => '/concerns', 'label' => 'Other Concerns', 'key' => 'concerns'],
                            ['href' => '/career', 'label' => 'Career', 'key' => 'career'],
                            // ['href' => '/event', 'label' => 'News & Events', 'key' => 'events'],
                        ];

                    @endphp

                    @foreach ($staticLinks as $link)
                        <a href="{{ $link['href'] }}"  aria-label="Visit our {{ $link['label'] }} page"
                            class="header-menu-list group transition-opacity duration-300 hover:opacity-100 flex items-center gap-3 md:gap-4 md:ml-32"
                            data-img="{{ isset($menuImages[$link['key']]) ? asset($menuImages[$link['key']]->img_path) : asset('assets/images/m1.jpg') }}"
                            onmouseover="hoverLink(this)" onmouseout="unhoverLink(this)">
                            <span
                                class="block h-px bg-white w-0 group-hover:w-16 md:group-hover:w-24 transition-all duration-500 ease-out opacity-0 group-hover:opacity-100 flex-shrink-0"></span>
                            <span>{{ $link['label'] }}</span>
                        </a>
                    @endforeach

                    <!-- Contact Us -->
                    <a href="{{ route('contact') }}#contact-section"
                        class="header-menu-list group transition-opacity duration-300 hover:opacity-100 flex items-center gap-4 md:gap-6 md:ml-32"
                        data-img="{{ isset($menuImages['contact']) ? asset($menuImages['contact']->img_path) : asset('assets/images/m1.jpg') }}"
                        onmouseover="hoverLink(this)" onmouseout="unhoverLink(this)">
                        <span
                            class="block h-px bg-white w-0 group-hover:w-16 md:group-hover:w-24 transition-all duration-500 ease-out opacity-0 group-hover:opacity-100 flex-shrink-0"></span>
                        <span>Contact Us</span>
                    </a>

                    <!-- Sub links -->
                    <div class="flex flex-col sm:flex-row items-start sm:items-center  gap-4 md:gap-6 pl-1 mt-1 md:ml-48">
                        <a href="{{ route('landowner') }}#landowner-section" aria-label="landowner contact"
                            class="group text-white/50 hover:text-white transition-colors duration-200 flex items-center gap-2"
                            style="font-family:'Jost',sans-serif; font-size:12px; font-weight:300; letter-spacing:0.08em;">
                            <span
                                class="block h-px bg-white/40 w-0 group-hover:w-6 transition-all duration-300 ease-out flex-shrink-0"></span>
                            As A Landowner
                        </a>
                        <a href="{{ route('contact') }}#contact-section" aria-label="customer contact"
                            class="group text-white/50 hover:text-white transition-colors duration-200 flex items-center gap-2"
                            style="font-family:'Jost',sans-serif; font-size:12px; font-weight:300; letter-spacing:0.08em;">
                            <span
                                class="block h-px bg-white/40 w-0 group-hover:w-6 transition-all duration-300 ease-out flex-shrink-0"></span>
                            As A Customer
                        </a>
                        <a href="{{ route('office.locations') }}" aria-label="office locations"
                            class="group text-white/50 hover:text-white transition-colors duration-200 flex items-center gap-2"
                            style="font-family:'Jost',sans-serif; font-size:12px; font-weight:300; letter-spacing:0.08em;">
                            <span
                                class="block h-px bg-white/40 w-0 group-hover:w-6 transition-all duration-300 ease-out flex-shrink-0"></span>
                            Office Locations
                        </a>
                    </div>

                </div>
            </div>

            <!-- Vertical line — hidden on mobile -->
            <div class="hidden md:block self-stretch w-px ml-4 lg:ml-8 flex-shrink-0"
                style="background:rgba(255,255,255,0.2);"></div>

        </div>

    </div>

    <style>
        #menuOverlay {
            clip-path: inset(0 0 100% 0);
            transition: clip-path 0.8s cubic-bezier(0.77, 0, 0.175, 1);
        }

        #menuOverlay.is-open {
            clip-path: inset(0 0 0 0);
        }

        .nav-container>a,
        .nav-container>div {
            opacity: 0;
            transform: translateY(80px);
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        #menuOverlay.is-open .nav-container>a,
        #menuOverlay.is-open .nav-container>div {
            opacity: 1;
            transform: translateY(0);
            transition: opacity 0.8s ease, transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        #menuOverlay.is-open .nav-container>a:nth-child(1) {
            transition-delay: 0.30s;
        }

        #menuOverlay.is-open .nav-container>a:nth-child(2) {
            transition-delay: 0.40s;
        }

        #menuOverlay.is-open .nav-container>a:nth-child(3) {
            transition-delay: 0.50s;
        }

        #menuOverlay.is-open .nav-container>a:nth-child(4) {
            transition-delay: 0.60s;
        }

        #menuOverlay.is-open .nav-container>a:nth-child(5) {
            transition-delay: 0.70s;
        }

        #menuOverlay.is-open .nav-container>a:nth-child(6) {
            transition-delay: 0.80s;
        }

        #menuOverlay.is-open .nav-container>a:nth-child(7) {
            transition-delay: 0.90s;
        }

        /* Contact Us */
        #menuOverlay.is-open .nav-container>div:nth-child(8) {
            transition-delay: 1.00s;
        }

        /* Sub-links */

        #menuImageWrap {
            opacity: 0;
            transform: translateY(60px);
            transition: all 0.4s ease;
        }

        #menuOverlay.is-open #menuImageWrap {
            opacity: 1;
            transform: translateY(0);
            transition: all 1s cubic-bezier(0.16, 1, 0.3, 1);
            transition-delay: 0.4s;
        }


        .header-menu-list:hover {
            opacity: 1;
        }
    </style>


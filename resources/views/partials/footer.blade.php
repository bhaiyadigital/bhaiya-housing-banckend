<footer class="w-full relative z-10 mt-0 pt-0" style="background:#0f2018;">

  <style>
    /* ─── ১. মোবাইল ভিউ সিএসএস (শুধুমাত্র মোবাইলের জন্য) ─── */
    @media (max-width: 1023px) {
      .mobile-nav-link {
        font-size: 24px !important;
        font-weight: 300 !important;
        color: #ffffff !important;
        text-decoration: none !important;
        transition: color 0.3s ease, padding-left 0.3s ease;
      }

      .mobile-nav-link:hover {
        color: #C0A46F !important;
        padding-left: 6px;
      }

      .mobile-corp-address,
      .mobile-corp-address *,
      .mobile-head-office-address,
      .mobile-head-office-address * {
        color: #C0A46F !important;
        /* গোল্ডেন কালার */
        font-size: 18px !important;
        font-weight: 300 !important;
        line-height: 1.7 !important;
        transition: color 0.3s ease;
      }

      .mobile-corp-address:hover,
      .mobile-corp-address:hover *,
      .mobile-head-office-address:hover,
      .mobile-head-office-address:hover * {
        color: #ffffff !important;
      }

      /* আইকনের শেইপ নিখুঁত রাখার জন্য fill: currentColor রিমুভ করা হয়েছে */
      .mobile-social-link svg,
      .mobile-social-link i {
        width: 24px !important;
        height: 24px !important;
        font-size: 24px !important;
        display: inline-block;
        vertical-align: middle;
        transition: transform 0.3s ease, color 0.3s ease;
      }

      .mobile-social-link:hover svg,
      .mobile-social-link:hover i {
        color: #C0A46F !important;
        transform: scale(1.15);
      }
    }

    /* ─── ২. ডেস্কটপ ভিউ সিএসএস (প্রথম প্রম্পটের অরিজিনাল স্টাইল) ─── */
    @media (min-width: 1024px) {

      .desktop-corp-address,
      .desktop-corp-address *,
      .desktop-head-office-address,
      .desktop-head-office-address * {
        color: white !important;
        transition: color 0.3s ease;
      }

      .desktop-corp-address:hover,
      .desktop-corp-address:hover *,
      .desktop-head-office-address:hover,
      .desktop-head-office-address:hover * {
        color: #C0A46F !important;
      }

      .cc .text-sm {
        font-size: 17px !important;
      }

      .desktop-social-link svg,
      .desktop-social-link i {
        width: 20px !important;
        height: 20px !important;
        font-size: 20px !important;
        display: inline-block;
        vertical-align: middle;
        transition: opacity 0.2s;
      }
    }

    /* Footer nav gentle buttons + social + newsletter */
    .footer-nav-btn {
      display: inline-flex; align-items: center;
      padding: 9px 20px; border-radius: 999px;
      border: 1px solid rgba(255,255,255,.28);
      background: rgba(255,255,255,.05);
      color: #fff !important; text-decoration: none !important;
      font-weight: 300; line-height: 1.2;
      transition: background .3s ease, border-color .3s ease, color .3s ease, transform .3s ease;
    }
    .footer-nav-btn:hover {
      background: rgba(192,164,111,.18); border-color: #C0A46F;
      color: #C0A46F !important; transform: translateY(-2px);
    }
    .footer-social-link {
      display: inline-flex; align-items: center; justify-content: center;
      width: 42px; height: 42px; border-radius: 999px;
      border: 1px solid rgba(255,255,255,.28);
      background: rgba(255,255,255,.05); color: #fff !important;
      transition: background .3s ease, border-color .3s ease, transform .3s ease;
    }
    .footer-social-link:hover { background: rgba(192,164,111,.18); border-color: #C0A46F; transform: translateY(-2px); }
    .footer-social-link svg { width: 20px !important; height: 20px !important; display: block; }
    .footer-newsletter input[type="email"] {
      flex: 1 1 auto; min-width: 0; padding: 11px 18px; border-radius: 999px;
      border: 1px solid rgba(255,255,255,.28); background: rgba(255,255,255,.06);
      color: #fff; outline: none;
    }
    .footer-newsletter input[type="email"]::placeholder { color: rgba(255,255,255,.55); }
    .footer-newsletter input[type="email"]:focus { border-color: #C0A46F; }
    .footer-newsletter button {
      padding: 11px 24px; border-radius: 999px; border: 1px solid #C0A46F;
      background: #C0A46F; color: #0f2018; font-weight: 600; cursor: pointer;
      transition: background .3s ease, color .3s ease;
    }
    .footer-newsletter button:hover { background: transparent; color: #C0A46F; }
  </style>

  @php
    $footerSocialIcons = [
      'facebook' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>',
      'instagram' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>',
      'youtube' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22.54 6.42a2.78 2.78 0 00-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 00-1.95 1.96A29 29 0 001 12a29 29 0 00.46 5.58 2.78 2.78 0 001.95 1.96C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 001.95-1.96A29 29 0 0023 12a29 29 0 00-.46-5.58z"/><polygon points="9.75 15.02 15.5 12 9.75 8.98" fill="#0f2018"/></svg>',
      'whatsapp' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12c0 1.85.5 3.57 1.37 5.06L2 22l4.94-1.37A9.96 9.96 0 0012 22c5.52 0 10-4.48 10-10S17.52 2 12 2z"/><path d="M17 15.17c0 .18-.04.37-.13.55-.12.23-.28.44-.5.62-.32.27-.67.4-1.04.4-.51 0-1.06-.12-1.63-.37a12.1 12.1 0 01-1.72-.99 12.6 12.6 0 01-3.04-3.04c-.42-.57-.75-1.14-.99-1.72-.25-.57-.37-1.12-.37-1.63 0-.36.13-.71.4-1.04.27-.32.58-.48.92-.48.13 0 .26.03.38.08.13.06.24.15.33.28l1.16 1.64c.09.13.15.24.19.35.04.1.07.2.07.3 0 .12-.04.24-.11.36-.07.12-.16.24-.28.36l-.38.4c-.06.06-.08.12-.08.2 0 .08.02.15.05.22.09.17.25.39.47.64.39.45.81.87 1.26 1.26.25.22.47.37.64.46.07.03.14.05.22.05.09 0 .15-.03.21-.09l.38-.38c.13-.13.25-.22.36-.28.12-.07.23-.1.36-.1.1 0 .2.02.31.07l1.66 1.18c.13.09.22.2.28.32.05.12.08.25.08.38z"/></svg>',
      'linkedin' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>',
      'messenger' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C6.36 2 2 6.13 2 11.7c0 2.91 1.19 5.44 3.14 7.17V22l3.22-1.77c1.1.3 2.32.47 3.64.47 5.64 0 10-4.13 10-9.7S17.64 2 12 2zm1.19 12.53l-2.55-2.72-4.98 2.72 5.48-5.81 2.61 2.72 4.92-2.72-5.48 5.81z"/></svg>',
    ];
    $footerSocialIcon = function ($social) use ($footerSocialIcons) {
      $key = strtolower(trim($social->title ?? $social->name ?? ''));
      foreach ($footerSocialIcons as $name => $svg) {
        if (str_contains($key, $name)) return $svg;
      }
      return $social->short;
    };
  @endphp

<div class="container mx-auto px-6 lg:px-14 pt-16 pb-10">

    <!-- ================================================================= -->
    <!-- ─── ১. মোবাইল ভিউ (lg:hidden) ─── -->
    <!-- ================================================================= -->
    <div class="lg:hidden">

      <!-- Logo (clickable) -->
      <div class="mb-10">
        <a href="/" aria-label="Bhaiya Housing home" class="inline-block">
          <img src="{{ $setting?->img_path ? asset($setting->img_path) : '' }}"
            alt="{{ $setting?->title ?? 'Bhaiya Housing' }}" title="Go to homepage" width="180" height="60" class="w-[180px]"
            onerror="this.style.display='none'; this.nextElementSibling.style.display='block';" />
          <span class="hidden text-white text-2xl font-semibold tracking-widest">
            {{ strtoupper($setting?->title ?? 'BHAIYA HOUSING') }}
          </span>
        </a>
      </div>

      <!-- Navigation Buttons -->
      <nav class="flex flex-wrap gap-3 mb-8">
        <a href="/" aria-label="Home page" class="footer-nav-btn text-lg">Home</a>
        <a href="/about" aria-label="Learn more about us" class="footer-nav-btn text-lg">About Us</a>
        <a href="/projects" aria-label="learn about projects" class="footer-nav-btn text-lg">Projects</a>
        <a href="/customer-contact" aria-label="customer contact" class="footer-nav-btn text-lg">Contact Us</a>
        <a href="{{ route('office.locations') }}" aria-label="office locations" class="footer-nav-btn text-lg">Office Locations</a>
        <a href="/blog" aria-label="blog pages" class="footer-nav-btn text-lg">Blog</a>
        @foreach($pages as $page)
        <a href="{{ route('page.show', $page->name) }}" aria-label="other pages" class="footer-nav-btn text-lg">
          {{ $page->title }}
        </a>
        @endforeach
      </nav>

      <!-- Social Links -->
      @if($socials->isNotEmpty())
      <div class="flex flex-wrap items-center gap-3 mb-2">
        @foreach($socials as $social)
        <a href="{{ $social->url }}" target="_blank" rel="noopener"
          aria-label="Visit Bhaiya Housing on {{ $social->title ?? $social->name }}" title="Visit Bhaiya Housing on {{ $social->title ?? $social->name }}"
          class="footer-social-link">
          {!! $footerSocialIcon($social) !!}
        </a>
        @endforeach
      </div>
      @endif

        <!-- Newsletter -->
        <div class="footer-newsletter mt-8 max-w-md">
          <p class="text-white text-lg font-semibold mb-3">Subscribe to our newsletter</p>
          <form method="POST" action="{{ route('newsletter.subscribe') }}" class="flex gap-3">
            @csrf
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Your email address" aria-label="Email address" required>
            <button type="submit">Subscribe</button>
          </form>
          @if(session('newsletter_success'))
          <p class="text-[#C0A46F] text-sm mt-3">{{ session('newsletter_success') }}</p>
          @endif
          @if(session('newsletter_error'))
          <p class="text-red-300 text-sm mt-3">{{ session('newsletter_error') }}</p>
          @endif
        </div>

      <!-- Horizontal Divider Line -->
      <div class="w-full h-[1px] bg-white/20 mb-10"></div>

      <!-- Contact Info Section -->
      <div class="space-y-8 text-left">
        @if($setting?->extra)
        <p class="text-white text-[20px] font-normal tracking-wide transition-colors duration-300 hover:text-[#C0A46F]">
          <a href="tel:{{ preg_replace('/[^0-9+]/', '', $setting->extra) }}" aria-label="phone number" class="no-underline text-white hover:text-[#C0A46F]">
            {{ $setting->extra }}
          </a>
        </p>
        @endif

        @if($setting?->short)
        <p class="text-white text-[20px] font-light transition-colors duration-300 hover:text-[#C0A46F]">
          <a href="mailto:{{ $setting->short }}" aria-label="email" class="no-underline text-white hover:text-[#C0A46F]">
            {{ $setting->short }}
          </a>
        </p>
        @endif

        @if($setting?->body_2)
        <div>
          <p class="flex items-center gap-2 text-white text-lg font-bold mb-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" class="w-5 h-5 shrink-0 text-[#C0A46F]" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
            </svg>
            Corporate Office:
          </p>
          <a href="{{ 'https://www.google.com/maps/search/?api=1&query=' . urlencode(strip_tags($setting->body_2)) }}" target="_blank" rel="noopener" aria-label="Corporate office on Google Maps" class="no-underline">
            <div class="mobile-corp-address pl-7">
              {!! $setting->body_2 !!}
            </div>
          </a>
        </div>
        @endif

        @if($setting?->body)
        <div>
          <p class="flex items-center gap-2 text-white text-lg font-bold mb-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" class="w-5 h-5 shrink-0 text-[#C0A46F]" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
            </svg>
            Head Office:
          </p>
          <a href="{{ 'https://www.google.com/maps/search/?api=1&query=' . urlencode(strip_tags($setting->body)) }}" target="_blank" rel="noopener" aria-label="Head office on Google Maps" class="no-underline">
            <div class="mobile-head-office-address pl-7">
              {!! $setting->body !!}
            </div>
          </a>
        </div>
        @endif
      </div>

    </div>


    <!-- ================================================================= -->
    <!-- ─── ২. ডেস্কটপ ভিউ (hidden lg:flex) ─── -->
    <!-- ================================================================= -->
    <div class="hidden lg:flex lg:flex-row lg:items-stretch gap-12 lg:gap-20">

      <!-- ── Left: Logo + Contact ── -->
      <div class="w-full lg:max-w-sm cc">

        <!-- Logo -->
        <div class="mb-8">
          <a href="/" aria-label="Bhaiya Housing home" class="inline-block">
            <img src="{{ $setting?->img_path ? asset($setting->img_path) : '' }}"
              alt="{{ $setting?->title ?? 'Bhaiya Housing' }}" title="Go to homepage" width="180" height="60" class="w-[180px]"
              onerror="this.style.display='none'; this.nextElementSibling.style.display='block';" />
            <span class="hidden text-white text-2xl font-semibold tracking-widest">
              {{ strtoupper($setting?->title ?? 'BHAIYA HOUSING') }}
            </span>
          </a>
        </div>

        <!-- Phone -->
        @if($setting?->extra)
        <p class="text-white text-sm font-normal tracking-wide mb-3 transition-colors duration-300 hover:text-[#C0A46F]">
          <a href="tel:{{ preg_replace('/[^0-9+]/', '', $setting->extra) }}" aria-label="phone number" class="no-underline text-white hover:text-[#C0A46F]">
            {{ $setting->extra }}
          </a>
        </p>
        @endif

        <!-- Email -->
        @if($setting?->short)
        <div class="mb-6">
          <a href="mailto:{{ $setting->short }}" aria-label="email address"
            class="text-white text-sm font-light transition-colors duration-300 no-underline hover:text-[#C0A46F]">
            {{ $setting->short }}
          </a>
        </div>
        @endif

        <!-- Corporate Office -->
        @if($setting?->body_2)
        <div class="mb-5">
          <p class="flex items-center gap-2 text-white text-sm font-bold mb-1">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" class="w-4 h-4 shrink-0 text-[#C0A46F]" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
            </svg>
            Corporate Office:
          </p>
          <a href="{{ 'https://www.google.com/maps/search/?api=1&query=' . urlencode(strip_tags($setting->body_2)) }}" target="_blank" rel="noopener" aria-label="Corporate office on Google Maps" class="no-underline">
            <div class="desktop-corp-address text-[18px] font-light leading-relaxed pl-6">
              {!! $setting->body_2 !!}
            </div>
          </a>
        </div>
        @endif

        <!-- Head Office -->
        @if($setting?->body)
        <div class="mb-8">
          <p class="flex items-center gap-2 text-white text-sm font-bold mb-1">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" class="w-4 h-4 shrink-0 text-[#C0A46F]" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
            </svg>
            Head Office:
          </p>
          <a href="{{ 'https://www.google.com/maps/search/?api=1&query=' . urlencode(strip_tags($setting->body)) }}" target="_blank" rel="noopener" aria-label="Head office on Google Maps" class="no-underline">
            <div class="desktop-head-office-address text-[18px] font-light leading-relaxed pl-6">
              {!! $setting->body !!}
            </div>
          </a>
        </div>
        @endif

      </div>

      <!-- ── Right: Slogan top, Nav bottom ── -->
      <div class="flex flex-col justify-between flex-1 gap-10 lg:gap-0">

        <!-- Slogan -->
        @if($setting?->name)
        <p class="text-white text-[18px] font-light md:mt-16 leading-loose ">
          {{ $setting->name }}
        </p>
        @endif

        <!-- Nav -->
        <nav class="flex flex-wrap gap-3">
          <a href="/" aria-label="Home page" class="footer-nav-btn text-lg">Home</a>
          <a href="/about" aria-label="Learn more about us" class="footer-nav-btn text-lg">About Us</a>
          <a href="/projects" aria-label="project page" class="footer-nav-btn text-lg">Projects</a>
          {{-- <a href="/event" aria-label="Learn more about event" class="footer-nav-btn text-lg">News &amp; Events</a> --}}
          <a href="/customer-contact" aria-label="contact us" class="footer-nav-btn text-lg">Contact Us</a>
          <a href="{{ route('office.locations') }}" aria-label="office locations" class="footer-nav-btn text-lg">Office Locations</a>
          <a href="/blog" aria-label="Learn more about blog" class="footer-nav-btn text-lg">Blog</a>
          @foreach($pages as $page)
          <a href="{{ route('page.show', $page->name) }}" aria-label="page name"
            class="footer-nav-btn text-lg">
            {{ $page->title }}
          </a>
          @endforeach
        </nav>

        <!-- Social Links -->
        @if($socials->isNotEmpty())
        <div class="flex flex-wrap items-center gap-3 mt-8">
          @foreach($socials as $social)
          <a href="{{ $social->url }}" target="_blank" rel="noopener"
            aria-label="Visit Bhaiya Housing on {{ $social->title ?? $social->name }}" title="Visit Bhaiya Housing on {{ $social->title ?? $social->name }}"
            class="footer-social-link">
            {!! $footerSocialIcon($social) !!}
          </a>
          @endforeach
        </div>
        @endif

        <!-- Newsletter -->
        <div class="footer-newsletter mt-8 max-w-md">
          <p class="text-white text-lg font-semibold mb-3">Subscribe to our newsletter</p>
          <form method="POST" action="{{ route('newsletter.subscribe') }}" class="flex gap-3">
            @csrf
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Your email address" aria-label="Email address" required>
            <button type="submit">Subscribe</button>
          </form>
          @if(session('newsletter_success'))
          <p class="text-[#C0A46F] text-sm mt-3">{{ session('newsletter_success') }}</p>
          @endif
          @if(session('newsletter_error'))
          <p class="text-red-300 text-sm mt-3">{{ session('newsletter_error') }}</p>
          @endif
        </div>


      </div>

    </div>

  </div>

  <!-- ── Bottom Bar ── -->
  <div class="border-t border-white border-opacity-10 mt-6">
    <div class="container mx-auto px-6 lg:px-14 py-5 flex flex-col sm:flex-row items-center justify-between gap-3">
      <p class="text-white text-sm font-light text-center sm:text-left">
        &copy; {{ date('Y') }} {{ $setting?->title ?? 'Bhaiya Housing Ltd.' }}
      </p>
      <p class="flex items-center gap-2 text-white text-sm font-light">
        Designed & Developed By <a href="https://www.bhaiyadigital.com" aria-label="link of bhaiya digital" target="_blank" rel="noopener noreferrer" class="text-white hover:text-[#C0A46F]">Bhaiya Digital</a>
      </p>
    </div>
  </div>

</footer>
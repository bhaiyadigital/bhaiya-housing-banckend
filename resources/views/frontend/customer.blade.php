@extends('layouts.front')
 @section('title', 'Home page')

 @section('meta')
     @include('partials.meta', ['pageKey' => 'customer'])
 @endsection
 @section('content')

     {{-- ===== HERO ===== --}}
     <section class="hero-fixed fixed top-0 left-0 w-full overflow-hidden h-[85vh]">
         <img src="{{ $contactHero?->img_path ?? asset('assets/images/contact-customer.jpg') }}" alt="Contact Bhaiya Housing"
             class="absolute inset-0 w-full h-full object-cover" />
         <div class="absolute inset-0 bg-black/50"></div>

         <div class="absolute inset-0 flex items-center px-6 sm:px-10 md:px-20">
             <h1 class="text-white font-light md:pl-12 pt-20 md:pt-32 tracking-normal md:tracking-[-3px]"
                 style="font-size: clamp(32px, 3.85vw, 74px); line-height: 1.2; font-weight: 500;">
                 Contact us <br> as a <span class="font-migra-italic">Customer</span>
             </h1>
         </div>

     </section>
     <div class="h-[85vh] w-full pointer-events-none" style="position: relative; z-index: 2;"></div>

     {{-- ── Top Bar ── --}}
<style>
    .contact-bar-grid { display: grid; grid-template-columns: 1fr; gap: 20px; width: 100%; max-width: 980px; }
    .contact-bar-item p { margin: 0; }
    .contact-bar-label { color: #C0A46F; font-size: 12px; letter-spacing: 0.14em; text-transform: uppercase; margin-bottom: 6px !important; }
    .contact-addr-line { color: rgba(255,255,255,0.85); font-size: 16px; font-weight: 300; line-height: 1.55; }
    .contact-bar-row { display: flex; flex-wrap: wrap; gap: 14px 32px; align-items: center; padding-top: 16px; border-top: 1px solid rgba(255,255,255,0.15); }
    .contact-bar-link { display: inline-flex; align-items: center; gap: 8px; color: rgba(255,255,255,0.85); font-size: 16px; font-weight: 300; text-decoration: none; transition: color .2s; }
    .contact-bar-link:hover { color: #C0A46F; }
    .contact-bar-map { text-decoration: underline; text-underline-offset: 4px; }
    @media (min-width: 768px) {
        .contact-bar-grid { grid-template-columns: 1fr 1fr; gap: 20px 48px; }
        .contact-bar-row { grid-column: 1 / -1; }
        .contact-addr-line, .contact-bar-link { font-size: 17px; }
    }
</style>
     <div class="contact-bar w-full relative z-10 flex flex-col md:flex-row md:items-center gap-6 md:gap-12 py-8 md:py-10 px-6 sm:px-10 md:px-16 lg:px-[100px]"
         style="background:#152018;">

         <p class="text-white font-medium text-xl md:text-2xl md:mr-auto" style="white-space:nowrap;">Let's talk!</p>

         <div class="contact-bar-grid">

             @if ($setting?->body)
                 <div class="contact-bar-item">
                     <p class="contact-bar-label">Head Office</p>
                     <p class="contact-addr-line">{!! strip_tags($setting->body, '<br>') !!}</p>
                 </div>
             @endif

             @if ($setting?->body_2)
                 <div class="contact-bar-item">
                     <p class="contact-bar-label">Corporate Office</p>
                     <p class="contact-addr-line">{!! strip_tags($setting->body_2, '<br>') !!}</p>
                 </div>
             @endif

             <div class="contact-bar-row">
                 @if ($setting?->extra)
                     <a href="tel:{{ preg_replace('/[^0-9+]/', '', $setting->extra) }}" class="contact-bar-link">
                         <svg style="flex-shrink:0" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                             <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81 19.79 19.79 0 01.19 1.22 2 2 0 012.18 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z" />
                         </svg>
                         {{ $setting->extra }}
                     </a>
                 @endif
                 @if ($setting?->short)
                     <a href="mailto:{{ $setting->short }}" class="contact-bar-link">
                         <svg style="flex-shrink:0" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                             <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                             <polyline points="22,6 12,13 2,6" />
                         </svg>
                         {{ $setting->short }}
                     </a>
                 @endif
                 <a href="{{ route('office.locations') }}" class="contact-bar-link contact-bar-map">View all offices &amp; map &rarr;</a>
             </div>

         </div>
     </div>

     {{-- ── Main Section ── --}}
     <section class="relative w-full overflow-hidden py-20" style="background:#F6F6F6;">
         <div class="absolute inset-0 pointer-events-none" style="z-index:0;">
             <img src="/assets/images/bg-news.png" alt="" class="w-1/3 h-full object-cover opacity-50"
                 onerror="this.style.display='none';" />
         </div>

         <div class="relative z-10 container mx-auto px-6 lg:px-14">
             <div class="flex flex-col md:flex-row gap-16 items-start">

                 <!-- ── Left: Images ── -->
                 <div class="w-full md:w-5/12 relative h-[280px] sm:h-[320px] md:h-[360px] flex-shrink-0">

                     <!-- Image 1: back-left -->
                     <div
                         class="absolute overflow-hidden shadow-xl w-[170px] sm:w-[200px] md:w-[260px] h-[210px] sm:h-[250px] md:h-[310px] left-0 top-[20px] md:top-[30px] z-10">
                         <img src="{{ $contactImages[1]->img_path ?? asset('assets/images/contact-bottom.jpg') }}"
                             alt="{{ $contactImages[1]->title ?? 'Interior' }}" class="w-full h-full object-cover"
                             onerror="this.parentElement.style.background='#b8b0a8'; this.style.display='none';" />
                     </div>

                     <div class="absolute overflow-hidden shadow-xl scroll-move z-20 w-12 h-12 sm:w-16 sm:h-16 md:w-20 md:h-20 left-[35%] sm:left-[40%] md:left-[180px] top-[50px] md:top-[80px]"
                         data-axis="Y">
                         <img src="{{ asset('images/contact-stone-bg.webp') }}" alt=""
                             class="w-full h-full object-cover"
                             onerror="this.parentElement.style.background='#b8b0a8'; this.style.display='none';" />
                     </div>

                     <div
                         class="absolute overflow-hidden shadow-2xl w-[170px] sm:w-[200px] md:w-[260px] h-[210px] sm:h-[250px] md:h-[310px] right-0 md:right-auto md:left-[220px] lg:left-[250px] top-[60px] md:top-[80px] z-20">
                         <img src="{{ $contactImages[0]->img_path ?? '' }}" alt="{{ $contactImages[0]->title ?? 'Dining' }}"
                             class="w-full h-full object-cover"
                             onerror="this.parentElement.style.background='#9a9290'; this.style.display='none';" />
                     </div>

                 </div>


                 <!-- ── Right: Contact Form ── -->
                 <div id="contact-section" class="w-full md:flex-1 pt-2" style="scroll-margin-top: 110px;">
                     <div class="absolute -right-32 -top-32 inset-y-0 mt-32 font-migra-italic  opacity-80 scroll-move pointer-events-none"
                         data-axis="-X" style="z-index:0;">
                         <span
                             style=" font-size:clamp(80px,15vw,220px); font-weight:700; color:rgba(0,0,0,0.045);  letter-spacing: 4px; white-space:nowrap;">GetIn</span>

                     </div>

                     {{-- ── Success Message ── --}}
                     @if (session('success'))
                         <div id="successMsg" class="flex items-center gap-3 mt-6 px-5 py-4 text-sm font-light"
                             style="background:#e6f0e7; border-left:3px solid #152018; color:#152018; scroll-margin-top: 140px;">
                             <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                 <polyline points="20 6 9 17 4 12" />
                             </svg>
                             {{ session('success') }}
                         </div>
                     @endif
                     <form id="contactForm" action="{{ route('contact.store') }}" method="POST" novalidate>
                         @csrf

                         {{-- Name --}}
                         <div class="mb-6"
                             style="border-bottom:1px solid {{ $errors->has('name') ? '#c0392b' : '#b8b0a8' }};">
                             <input aria-label="Your name" type="text" name="name" value="{{ old('name') }}" placeholder="Name *"
                                 class="w-full bg-transparent text-sm font-light text-gray-700 py-3 outline-none placeholder-gray-400" />
                             @error('name')
                                 <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
                             @enderror
                         </div>

                         {{-- Email + Phone --}}
                         <div class="flex gap-6 mb-6">
                             <div class="flex-1"
                                 style="border-bottom:1px solid {{ $errors->has('email') ? '#c0392b' : '#b8b0a8' }};">
                                 <input aria-label="Email address" type="email" name="email" value="{{ old('email') }}" placeholder="Email *"
                                     class="w-full bg-transparent text-sm font-light text-gray-700 py-3 outline-none placeholder-gray-400" />
                                 @error('email')
                                     <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
                                 @enderror
                             </div>
                             <div class="flex-1"
                                 style="border-bottom:1px solid {{ $errors->has('phone') ? '#c0392b' : '#b8b0a8' }};">
                                 <input aria-label="Phone number" type="tel" name="phone" value="{{ old('phone') }}"
                                     placeholder="Contact Number *"
                                     class="w-full bg-transparent text-sm font-light text-gray-700 py-3 outline-none placeholder-gray-400" />
                                 @error('phone')
                                     <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
                                 @enderror
                             </div>
                         </div>

                         {{-- Subject --}}
                         <div class="mb-6"
                             style="border-bottom:1px solid {{ $errors->has('subject') ? '#c0392b' : '#b8b0a8' }};">
                             <input aria-label="Subject" type="text" name="subject" value="{{ old('subject') }}" placeholder="Subject *"
                                 class="w-full bg-transparent text-sm font-light text-gray-700 py-3 outline-none placeholder-gray-400" />
                             @error('subject')
                                 <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
                             @enderror
                         </div>

                         {{-- Message --}}
                         <div class="mb-8"
                             style="border-bottom:1px solid {{ $errors->has('message') ? '#c0392b' : '#b8b0a8' }};">
                             <textarea aria-label="Message" rows="3" name="message" placeholder="Message *"
                                 class="w-full bg-transparent text-sm font-light text-gray-700 py-3 outline-none placeholder-gray-400 resize-none">{{ old('message') }}</textarea>
                             @error('message')
                                 <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
                             @enderror
                         </div>

                         {{-- Submit --}}
                         <button type="submit"
                             class="px-10 py-3 text-sm font-light tracking-widest text-white transition-all duration-300 hover:opacity-80"
                             style="background:#152018; letter-spacing:0.08em;">
                             Submit
                         </button>

                         @error('g-recaptcha-response')
                             <p class="text-xs mt-3" style="color:#c0392b;">{{ $message }}</p>
                         @enderror
                         @if (config('services.recaptcha.site_key'))
                             <p class="text-xs mt-4" style="color:#8a8580; font-weight:300; max-width:420px;">
                                 This site is protected by reCAPTCHA and the Google
                                 <a href="https://policies.google.com/privacy" target="_blank" rel="noopener" style="text-decoration:underline;">Privacy Policy</a> and
                                 <a href="https://policies.google.com/terms" target="_blank" rel="noopener" style="text-decoration:underline;">Terms of Service</a> apply.
                             </p>
                         @endif
                         <div class="absolute right-32 -bottom-64 mt-64 inset-y-0  font-migra-italic opacity-80 scroll-move pointer-events-none"
                             data-axis="X" style="z-index:0;">

                             <span
                                 style="font-size:clamp(80px,15vw,220px); font-weight:700; color:rgba(0,0,0,0.045); line-height:0.9; white-space:nowrap;">Touch</span>
                         </div>
                     </form>

                 </div>
             </div>
         </div>
     </section>
    <div class="cursor-dot" id="cursor-dot"></div>

     {{-- ── After submit: scroll to success message / first error ── --}}
     @if ($errors->any() || session('success'))
         <script>
             document.addEventListener('DOMContentLoaded', function() {
                 const target = document.getElementById('successMsg') ||
                     document.querySelector('#contactForm .text-xs[style*="#c0392b"]') ||
                     document.getElementById('contact-section');

                 if (target) {
                     // browser scroll restoration override korar jonno ektu delay
                     setTimeout(function() {
                         target.scrollIntoView({
                             behavior: 'smooth',
                             block: 'center'
                         });
                     }, 150);
                 }

                 // Success message 6s por auto-hide
                 const successMsg = document.getElementById('successMsg');
                 if (successMsg) {
                     setTimeout(function() {
                         successMsg.style.transition = 'opacity .4s';
                         successMsg.style.opacity = '0';
                         setTimeout(function() {
                             successMsg.remove();
                         }, 400);
                     }, 6000);
                 }
             });
         </script>
     @endif

 @endsection

 @push('scripts')
     @include('partials.recaptcha-form-helper')
     <script>
         document.addEventListener('DOMContentLoaded', function() {

             if (typeof fbq !== 'undefined') {
                 fbq('track', 'ViewContent', {
                     content_name: 'Contact Page',
                     content_category: 'Customer Support'
                 });
             }

             const contactForm = document.getElementById('contactForm');
             if (contactForm) {
                 contactForm.addEventListener('submit', function(e) {
                     e.preventDefault();
                     const fbEventId = 'lead_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);

                     let input = document.createElement('input');
                     input.type = 'hidden';
                     input.name = 'fb_event_id';
                     input.value = fbEventId;
                     this.appendChild(input);

                     if (typeof fbq === 'function') {
                         const name = document.querySelector('input[name="name"]')?.value || '';
                         const phone = document.querySelector('input[name="phone"]')?.value || '';
                         const email = document.querySelector('input[name="email"]')?.value || '';
                         fbq('track', 'Lead', {
                             content_name: 'customer_contact',
                             em: email,
                             ph: phone,
                             fn: name
                         }, {eventID: fbEventId});
                     }

                     // ask reCAPTCHA for a token while the short Facebook-event delay passes, then send the form
                     const form = this;
                     if (form.dataset.sending) return;
                     form.dataset.sending = '1';
                     const submitBtn = form.querySelector('button[type="submit"]');
                     if (submitBtn) { submitBtn.disabled = true; submitBtn.style.opacity = '.6'; }
                     Promise.all([
                         window.getFormRecaptchaToken ? window.getFormRecaptchaToken('customer_contact') : Promise.resolve(null),
                         new Promise(resolve => setTimeout(resolve, 400))
                     ]).then(function (res) {
                         if (res[0]) {
                             const t = document.createElement('input');
                             t.type = 'hidden';
                             t.name = 'g-recaptcha-response';
                             t.value = res[0];
                             form.appendChild(t);
                         }
                         HTMLFormElement.prototype.submit.call(form);
                     });
                 });
             }

         });
     </script>
 @endpush

 @push('pixel_events')
     @if (session('success'))
         fbq('track', 'Contact');
     @endif
 @endpush
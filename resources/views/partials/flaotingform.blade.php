        <div id="inquiry-widget" class="fixed lg:bottom-26 bottom-24 lg:right-20 right-4 z-50">

            {{-- Floating toggle button (messenger-style) --}}
            <button
                id="inquiry-toggle-btn"
                type="button"
                aria-expanded="false"
                aria-controls="inquiry-card"
                aria-label="Open apartment inquiry form"
                class="relative w-12 h-12 flex items-center justify-center bg-[linear-gradient(180deg,#0088CD_0%,#A855F7_100%)] rounded-full shadow-lg cursor-pointer overflow-hidden border-0 p-0 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2">
                <svg class="text-white relative z-10" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                    viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <span class="absolute inset-0 before:absolute before:top-0 before:left-[-75%] before:h-full before:w-[50%] before:bg-gradient-to-r before:from-transparent before:via-white/50 before:to-transparent before:skew-x-12 before:animate-shine" aria-hidden="true"></span>
            </button>

            {{-- Inquiry form card --}}
            <div id="inquiry-card"
                class="hidden opacity-0 scale-95 pointer-events-none origin-bottom-right transition-all duration-300
                       fixed lg:absolute inset-x-4 bottom-24 lg:inset-auto lg:bottom-16 lg:right-0
                       lg:w-80 w-auto max-h-[calc(100dvh-15rem)] lg:max-h-[80vh] overflow-y-auto no-scrollbar bg-white rounded-2xl shadow-2xl"
                role="dialog" aria-modal="false" aria-labelledby="inquiry-card-title">

                <div class="flex items-start justify-between gap-3 p-4 rounded-t-2xl bg-[#0F2018] text-white">
                    <h3 id="inquiry-card-title" class="font-semibold leading-snug">
                        Are you interested in buying an apartment?
                    </h3>
                    <button id="inquiry-close-btn" type="button" aria-label="Close form"
                        class="shrink-0 w-7 h-7 flex items-center justify-center rounded-full bg-white/20 hover:bg-white/30 border-0 cursor-pointer">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>

     
                <div id="inquiry-form" class="p-4 space-y-3" data-action="{{ route('contact.inquiry') }}">
                    @csrf
                    <input type="hidden" name="type" value="lead">
                    <input type="hidden" name="subject" value="Interested to buy an apartment">
                    <input type="hidden" name="source" value="floating_widget">

                    <div>
                        <label for="inquiry-name" class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                        <input id="inquiry-name" name="name" type="text" required
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder-gray-400 bg-white focus:outline-none focus:ring-2 focus:ring-[#0088CD]">
                    </div>

                    <div>
                        <label for="inquiry-phone" class="block text-sm font-medium text-gray-700 mb-1">Phone <span class="text-red-500">*</span></label>
                        <input id="inquiry-phone" name="phone" type="tel" autocomplete="tel" required
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder-gray-400 bg-white focus:outline-none focus:ring-2 focus:ring-[#0088CD]">
                    </div>

                    <div>
                        <label for="inquiry-email" class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-gray-400 text-xs">(optional)</span></label>
                        <input id="inquiry-email" name="email" type="email"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder-gray-400 bg-white focus:outline-none focus:ring-2 focus:ring-[#0088CD]">
                    </div>

                    <div>
                        <div>
    <label for="inquiry-designation" class="block text-sm font-medium text-gray-700 mb-1">Your Profession <span class="text-gray-400 text-xs">(optional)</span></label>
    <input id="inquiry-designation" name="designation" type="text"
        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder-gray-400 bg-white focus:outline-none focus:ring-2 focus:ring-[#0088CD]">
</div>
<div>
    <label for="inquiry-estimate-budget" class="block text-sm font-medium text-gray-700 mb-1">Estimated Budget <span class="text-gray-400 text-xs">(optional)</span></label>
    <input id="inquiry-estimate-budget" name="estimate_budget" type="text"
        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder-gray-400 bg-white focus:outline-none focus:ring-2 focus:ring-[#0088CD]">
</div>
                    </div>

                    <div>
                        <label for="inquiry-message" class="block text-sm font-medium text-gray-700 mb-1">Message <span class="text-gray-400 text-xs">(optional)</span></label>
                        <textarea id="inquiry-message" name="message" rows="3"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder-gray-400 bg-white resize-none focus:outline-none focus:ring-2 focus:ring-[#0088CD]"></textarea>
                    </div>

                    <p id="inquiry-error" class="hidden text-sm text-red-500"></p>

                    <button type="button" id="inquiry-submit-btn"
                        class="w-full mt-1 py-2.5 rounded-lg font-medium text-white bg-[#0F2018] cursor-pointer border-0 disabled:opacity-60">
                        Submit
                    </button>

                    @if($recaptchaSiteKey ?? config('services.recaptcha.site_key'))
                    <p class="text-[11px] leading-snug text-gray-400 text-center mt-2">
                        This site is protected by reCAPTCHA and the Google
                        <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer" class="underline">Privacy Policy</a> and
                        <a href="https://policies.google.com/terms" target="_blank" rel="noopener noreferrer" class="underline">Terms of Service</a> apply.
                    </p>
                    @endif
                </div>
            </div>
        </div>
                {{-- Centered "submitted" success overlay --}}
        <div id="inquiry-success-overlay"
    class="hidden opacity-0 fixed inset-0 z-[60] flex items-center justify-center pointer-events-none transition-opacity duration-300 bg-black/20">
    <div class="bg-white rounded-2xl shadow-2xl px-8 py-6 flex flex-col items-center gap-3 mx-4 relative">
                <button id="inquiry-success-close-btn" class="absolute top-2 right-2 text-gray-500 hover:text-gray-600 text-3xl leading-none cursor-pointer">×</button>
        <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
        </div>
        <p class="text-center">
            <span class="block font-semibold text-gray-900 text-xl">Thank you!</span>
            <span class="block text-gray-800 mt-1">Your information has been submitted successfully. Our team will contact you shortly.</span>
        </p>
        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $setting->extra ?? '+8801938886333') }}" class="mt-2 px-4 py-2 bg-[#0F2018] text-white rounded hover:bg-[#0F2018]/90">Call us : {{ $setting->extra ?? '+880 1938-886333' }}</a>
    </div>
</div>
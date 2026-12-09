@extends('layouts.front')
@section('title', $office->title . ' - Office Locations - ' . ($setting->title ?? 'Bhaiya Housing'))

@section('meta')
    @include('partials.meta', ['pageKey' => 'office-locations'])
@endsection

@section('content')

    {{-- ===== HERO ===== --}}
    <section class="hero-fixed fixed top-0 left-0 w-full overflow-hidden h-[70vh] md:h-[80vh]">
        <img src="{{ $contactHero?->img_path ?? asset('assets/images/contact-customer.jpg') }}" alt="{{ $office->title }}" title="Photo: {{ $office->title }}"
            class="absolute inset-0 w-full h-full object-cover" />
        <div class="absolute inset-0 bg-black/50"></div>

        <div class="absolute inset-0 flex items-center px-6 sm:px-10 md:px-20">
            <h1 class="text-white font-light md:pl-12 pt-20 md:pt-32 tracking-normal md:tracking-[-3px]"
                style="font-size: clamp(32px, 3.85vw, 68px); line-height: 1.2; font-weight: 500;">
                {{ $office->title }}
            </h1>
        </div>
    </section>
    <div class="h-[70vh] md:h-[80vh] w-full pointer-events-none" style="position: relative; z-index: 2;"></div>

    <section class="relative w-full overflow-hidden py-16 md:py-24" style="background:#F6F6F6;">
        <div class="absolute inset-0 pointer-events-none" style="z-index:0;">
            <img src="/assets/images/bg-news.png" alt="" class="w-1/3 h-full object-cover opacity-50"
                onerror="this.style.display='none';" />
        </div>

        <div class="relative z-10 container mx-auto px-6 sm:px-10 md:px-16 lg:px-[100px]">

            <div class="bg-white rounded-xl shadow-sm p-5 md:p-6 mb-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border border-gray-100">
                <div>
                    <h2 class="text-xl md:text-2xl font-bold text-gray-900 tracking-tight" style="font-family:'Jost',sans-serif;">
                        {{ $office->title }}
                    </h2>
                    <a href="{{ route('office.locations') }}" class="text-sm text-gray-500 hover:text-[#C0A46F] transition-colors">&larr; All Office Locations</a>
                </div>
                @include('partials.share-buttons', ['shareTitle' => $office->title . ' - ' . ($setting->title ?? 'Bhaiya Housing')])
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-7">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 md:p-8">
                    @if ($office->location)
                        <div class="mb-4">
                            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-gray-900 mb-1.5">
                                <svg class="w-4 h-4 text-[#152018]" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                                </svg>
                                <span>Address</span>
                            </div>
                            <p class="text-sm text-gray-600 leading-relaxed pl-6">
                                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode(strip_tags($office->location)) }}"
                                    target="_blank" rel="noopener" class="hover:text-[#C0A46F] transition-colors">{!! nl2br(e($office->location)) !!}</a>
                            </p>
                        </div>
                    @endif

                    @php
                        $officePhone = $office->short ?: ($setting->extra ?? null);
                        $officeEmail = $office->body_3 ?: ($setting->short ?? null);
                    @endphp
                    @if ($officePhone || $office->body || $office->body_2 || $officeEmail)
                        <div class="mb-5">
                            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-gray-900 mb-2">
                                <svg class="w-4 h-4 text-[#152018]" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                                </svg>
                                <span>Contact Details</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pl-6 text-sm">
                                @if ($officePhone)
                                    <div>
                                        <span class="block text-[11px] text-gray-400 font-medium">Primary Phone</span>
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $officePhone) }}" class="font-medium text-gray-800 hover:text-[#C0A46F] transition-colors">{{ $officePhone }}</a>
                                    </div>
                                @endif
                                @if ($office->body)
                                    <div>
                                        <span class="block text-[11px] text-gray-400 font-medium">Alternative Phone</span>
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $office->body) }}" class="font-medium text-gray-800 hover:text-[#C0A46F] transition-colors">{{ $office->body }}</a>
                                    </div>
                                @endif
                                @if ($office->body_2)
                                    @php
                                        $waRaw = preg_replace('/[^0-9]/', '', $office->body_2);
                                        if (str_starts_with($waRaw, '0')) {
                                            $waNum = '880' . substr($waRaw, 1);
                                        } elseif (!str_starts_with($waRaw, '880')) {
                                            $waNum = '880' . $waRaw;
                                        } else {
                                            $waNum = $waRaw;
                                        }
                                    @endphp
                                    <div>
                                        <span class="block text-[11px] text-gray-400 font-medium">WhatsApp</span>
                                        <a href="https://wa.me/{{ $waNum }}" target="_blank" rel="noopener" class="font-medium text-emerald-600 hover:underline">{{ $office->body_2 }}</a>
                                    </div>
                                @endif
                                @if ($officeEmail)
                                    <div>
                                        <span class="block text-[11px] text-gray-400 font-medium">Email</span>
                                        <a href="mailto:{{ $officeEmail }}" class="font-medium text-gray-800 hover:text-[#C0A46F] transition-colors truncate block" title="{{ $officeEmail }}">{{ $officeEmail }}</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($office->body_4 || $office->meta_title)
                        <div class="mb-5">
                            <div class="text-xs font-bold uppercase tracking-wider text-gray-900 mb-1.5">Opening Info</div>
                            @if ($office->body_4)
                                <span class="block text-xs font-semibold text-rose-600">{{ $office->body_4 }}</span>
                            @endif
                            @if ($office->meta_title)
                                <span class="block text-xs font-medium text-gray-500 mt-0.5">{{ $office->meta_title }} Off</span>
                            @endif
                        </div>
                    @endif

                    @if ($office->url)
                        <a href="{{ $office->url }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 border border-rose-500 text-rose-500 hover:bg-rose-500 hover:text-white rounded-lg text-xs font-medium transition-all duration-200">
                            <span>Get Directions</span>
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                <polyline points="15 3 21 3 21 9"></polyline>
                                <line x1="10" y1="14" x2="21" y2="3"></line>
                            </svg>
                        </a>
                    @endif
                </div>

                @if ($office->location)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden min-h-[320px]">
                        <iframe title="Map: {{ $office->title }}" class="w-full h-full min-h-[320px] border-0"
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                            src="https://www.google.com/maps?q={{ urlencode(strip_tags($office->location)) }}&output=embed"></iframe>
                    </div>
                @endif
            </div>

        </div>
    </section>

@endsection

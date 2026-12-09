@extends('layouts.front')

@section('meta')
    @include('partials.meta', ['pageKey' => 'career', 'record' => $careerOverview, 'schemas' => [\App\Support\Seo::itemList($jobPositions->map(fn($j) => ['name' => $j->title, 'url' => route('job.details', $j->name)]))]])
@endsection

@section('content')
    <!-- ===== HERO ===== -->
    <section
        class="fixed hero-fixed  top-0 left-0 w-full z-0 overflow-hidden
                h-[600px] md:h-[700px] lg:h-[900px]">
        <!-- Background Image -->
        <img src="{{ asset($career->img_path ?? '') }}" alt="Careers at Bhaiya Housing" title="Photo: Careers at Bhaiya Housing" class="absolute inset-0 w-full h-full object-cover">

        <!-- Dark Overlay -->
        <div class="absolute inset-0 bg-black/50"></div>

        <!-- Text -->
        <div class="absolute inset-0 flex items-center px-6 sm:px-10 md:px-20">
            <h1 class="text-white font-semibold pl-4 sm:pl-8 md:pl-12 pt-16 sm:pt-24 md:pt-32"
                style="font-size: clamp(32px, 3.85vw, 90px); line-height: 1.2;">
                {!! $career->title ?? '' !!}
            </h1>
        </div>

    </section>
    <div class="h-[600px] md:h-[700px] lg:h-[900px] w-full pointer-events-none" style="position: relative; z-index: 2;">
    </div>

    <!-- Career Section -->
    <section class="relative z-10 w-full overflow-hidden py-16 bg-[#F6F6F6]">

        <!-- Background Decoration Image (Full width) -->
        <div class="absolute inset-0 pointer-events-none z-0">
            <img loading="lazy" decoding="async" src="{{ asset('images/career-bg-sm.webp') }}" alt="" class="w-full h-full object-cover opacity-70">
        </div>

        <div class="overview mb-10">
            @php
                $overviewImages = is_array($careerOverview?->img_paths)
                    ? $careerOverview->img_paths
                    : json_decode($careerOverview?->img_paths ?? '[]', true);
                $rightImg = $overviewImages[0] ?? null;
            @endphp

            <div class="relative z-10 container mx-auto  ">

                <!-- Row 1: Two text columns -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-16 mb-16">
                    <div class="text-lg font-normal text-gray-700 leading-relaxed pl-20">
                        {!! $careerOverview?->short ?? '' !!}
                    </div>
                    <div class="text-md font-normal text-gray-700 leading-relaxed px-5">
                        {!! $careerOverview?->body ?? '' !!}
                    </div>
                </div>

                <!-- Row 2: Left small image + Right large image -->
                <div class="flex flex-col md:flex-row gap-10 items-start">

                    <!-- Left image container with Stones -->
                    <div class="relative w-full md:w-4/12 flex-shrink-0">
                        <!-- Main Image -->
                        @if ($careerOverview?->img_path)
                            <div class="relative z-10">
                                <img src="{{ asset($careerOverview->img_path) }}" alt="Working at Bhaiya Housing" title="Photo: Working at Bhaiya Housing"
                                    class="w-full object-cover shadow-sm" style="height: 450px;">
                            </div>
                        @endif

                        <!-- Gold Splash Image (contact-stone-bg.png) - ছবির নিচে এবং বামে থাকবে -->
                        <img src="{{ asset('images/contact-stone-bg.webp') }}" alt=""
                            class="absolute pointer-events-none scroll-move" data-axis="Y"
                            style="width: 140px; bottom: -40px; left: -60px; z-index: 5;">

                        <!-- Black Stone Image (mission-stone.png) - একদম কোণায় উপরে থাকবে -->
                        <img src="{{ asset('images/mission-stone.webp') }}" alt=""
                            class="absolute pointer-events-none scroll-move" data-axis="Y"
                            style="width: 80px; bottom: -10px; left: -20px; z-index: 20;"
                            onerror="this.style.display='none';">
                    </div>

                    <!-- Right large image -->
                    <div class="w-full md:w-8/12">
                        @if ($rightImg)
                            <img src="{{ asset($rightImg) }}" alt="Bhaiya Housing office" title="Photo: Bhaiya Housing office" class="w-full object-cover scroll-move"
                                data-axis="Y" style="height: 450px;">
                        @endif
                    </div>
                </div>

                <!-- Row 3: Bottom paragraph - Align with the second image -->
                @if ($careerOverview?->body_2)
                    <div class="mt-12 md:ml-[36%] lg:ml-[35%]">
                        <div class="text-[15px] font-normal text-gray-700 leading-relaxed max-w-[750px] px-5">
                            {!! $careerOverview->body_2 !!}
                        </div>
                    </div>
                @endif

            </div>
        </div>
        <!-- Available Job Positions -->
        <div class="job-position">
            <div class="absolute inset-0 pointer-events-none z-0">
                <img loading="lazy" decoding="async" src="{{ asset('images/career-bg-sm.webp') }}" alt=""
                    class="w-full h-full object-cover opacity-10" onerror="this.style.display='none';">
            </div>

            <div class="absolute bottom-0 right-0 pointer-events-none z-0">
                <img src="{{ asset('assets/images/reviewstonebg.webp') }}" alt=""
                    style="width:120px; opacity:0.85;" onerror="this.style.display='none';">
            </div>

            <div class="relative z-10 container mx-auto px-6 lg:px-14">

                <!-- Heading -->
                <h2 class="font-light text-gray-900 mb-12" style="font-size:clamp(28px,4.5vw,64px); font-weight:300;">
                    Available job positions
                </h2>

                <!-- Job List -->
                <div class="md:ml-[28%]">

                    @foreach ($jobPositions as $job)
                        <div class="py-6" style="border-top:1px solid #c8c0b4;">
                            <h2 class="text-gray-800 font-normal mb-1"
                                style="font-size:clamp(18px,2vw,34px); font-weight:400;">
                                {{ $job->title ?? '' }}
                            </h2>
                            <p class="text-lg font-light text-gray-500 leading-loose mb-6" style="line-height:1.4;">
                                {!! $job->short ?? '' !!}
                            </p>
                            <a href="{{ route('job.details', $job->name) }}" aria-label="job details route"
                                class="mt-0 inline-block px-8 py-2.5 border border-gray-700 text-md font-light text-gray-700 tracking-wide transition-all duration-300 hover:bg-gray-900 hover:text-white hover:border-gray-900">
                                Apply Now
                            </a>
                        </div>
                    @endforeach
                    <div class=" absolute pointer-events-none scroll-move" data-axis="Y"
                        style="right:-140px; bottom:-60px; z-index:3;">
                        <img src="{{ asset('images/overview-stone.webp') }}" alt=""
                            style="height:220px;width: 220px; " />
                    </div>
                    <!-- Bottom border -->
                    <div style="border-top:1px solid #c8c0b4;"></div>

                </div>
            </div>
        </div>

    </section>

    <!-- Apply For A Role Section -->

    <section id="apply-job-section" class="relative w-full overflow-hidden py-20" style="background:#1B281F;">

        <div class="absolute inset-0 pointer-events-none z-0">
            <img src="{{ asset('images/form-bg.webp') }}" alt="" class="w-full h-full object-cover opacity-20"
                onerror="this.style.display='none';">
        </div>

        <div class="relative z-10 container mx-auto px-6 lg:px-14">

            <h2 class="text-white font-semibold mb-14"
                style="font-size:clamp(36px,6vw,80px); font-weight:600; letter-spacing:-0.01em;">
                Apply For A Role
            </h2>

            <!-- Success Message -->
            @if (session('success'))
                <div class="bg-green-100 text-green-700 text-sm px-4 py-3 rounded mb-8">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('job.apply') }}" method="POST" enctype="multipart/form-data" class="space-y-10">
                @csrf

                <!-- Row 1: Full Name + Mobile -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-10">
                    <!-- Name -->
                    <div>
                        <div
                            style="border-bottom:1px solid {{ $errors->has('name') ? '#ef4444' : 'rgba(255,255,255,0.25)' }};">
                            <input aria-label="Your name" type="text" name="name" placeholder="Your Full Name*" value="{{ old('name') }}"
                                class="w-full bg-transparent text-white text-sm font-light py-3 outline-none placeholder-white/40">
                        </div>
                        @error('name')
                            <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <div
                            style="border-bottom:1px solid {{ $errors->has('phone') ? '#ef4444' : 'rgba(255,255,255,0.25)' }};">
                            <input aria-label="Phone number" type="tel" name="phone" placeholder="Your Mobile Number*"
                                value="{{ old('phone') }}"
                                class="w-full bg-transparent text-white text-sm font-light py-3 outline-none placeholder-white/40">
                        </div>
                        @error('phone')
                            <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Row 2: Email + Subject -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-10">
                    <!-- Email -->
                    <div>
                        <div
                            style="border-bottom:1px solid {{ $errors->has('email') ? '#ef4444' : 'rgba(255,255,255,0.25)' }};">
                            <input aria-label="Email address" type="email" name="email" placeholder="Your Email Address*"
                                value="{{ old('email') }}"
                                class="w-full bg-transparent text-white text-sm font-light py-3 outline-none placeholder-white/40">
                        </div>
                        @error('email')
                            <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Subject -->
                    <div>
                        <div
                            style="border-bottom:1px solid {{ $errors->has('subject') ? '#ef4444' : 'rgba(255,255,255,0.25)' }};">
                            <input aria-label="Subject" type="text" name="subject" placeholder="Write Your Subject*"
                                value="{{ old('subject') }}"
                                class="w-full bg-transparent text-white text-sm font-light py-3 outline-none placeholder-white/40">
                        </div>
                        @error('subject')
                            <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Row 3: Job Select -->
                <div>
                    <div
                        style="border-bottom:1px solid {{ $errors->has('content_id') ? '#ef4444' : 'rgba(255,255,255,0.25)' }};">
                        <label for="job_position" class="sr-only">Select a Position</label>
                        <select id="job_position" name="content_id"
                            class="w-full bg-transparent text-white text-sm font-light py-3 outline-none appearance-none cursor-pointer"
                            style="background-color: transparent;">
                            <option value="" class="bg-[#1B281F] text-white/40">Select a Position*</option>
                            @foreach ($jobList as $job)
                                <option value="{{ $job->id }}" class="bg-[#1B281F] text-white"
                                    {{ old('content_id') == $job->id ? 'selected' : '' }}>
                                    {{ $job->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('content_id')
                        <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Row 4: Upload Resume -->
                <div>
                    <div class="flex items-center gap-4 mb-4">
                        <p class="text-white text-sm font-normal">Upload Your Resume</p>
                        <p class="text-white/40 text-xs font-light">PDF only, max 2 MB</p>
                    </div>
                    <label for="resumeUpload" class="flex items-center gap-3 cursor-pointer w-fit">
                        <div
                            class="w-12 h-12 rounded-full border {{ $errors->has('resume') ? 'border-red-500' : 'border-white/40' }} flex items-center justify-center transition-all duration-300 hover:border-white hover:bg-white/10">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4" />
                                <polyline points="17 8 12 3 7 8" />
                                <line x1="12" y1="3" x2="12" y2="15" />
                            </svg>
                        </div>
                        <span id="fileLabel" class="text-white text-sm font-light opacity-70">Attach Your
                            Resume*</span>
                    </label>
                    <input type="file" id="resumeUpload" name="resume" accept=".pdf" class="hidden"
                        onchange="document.getElementById('fileLabel').textContent = this.files[0]?.name || 'Attach Your Resume*'">
                    @error('resume')
                        <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit"
                        class="px-10 py-3 border border-white text-white text-sm font-light tracking-widest transition-all duration-300 hover:bg-white hover:text-gray-900">
                        Apply Now
                    </button>
                </div>

            </form>
        </div>

        <div class="absolute pointer-events-none scroll-move z-[1000]" data-axis="Y" style="left:-140px; bottom:-60px;">
            <img src="{{ asset('images/overview-stone.webp') }}" alt=""
                style="height:220px; width: 220px;" />
        </div>
    </section>
    <x-extra-content :data="$content" />
    <div class="cursor-dot" id="cursor-dot"></div>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            if (typeof fbq !== 'undefined') {
                fbq('track', 'ViewContent', {
                    content_name: 'Career Page',
                    content_category: 'Career',
                });
            }

        });
    </script>
@endpush

@push('pixel_events')
    @if (session('success'))
        fbq('track', 'Lead', {
        content_name: 'Job Application',
        content_category: 'Career',
        });
    @endif
@endpush

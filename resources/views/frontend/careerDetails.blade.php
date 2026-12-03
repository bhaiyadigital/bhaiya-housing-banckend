@extends('layouts.front')
@section('meta')
    @include('partials.meta', [
        'pageKey'     => 'career',
        'title'       => \App\Support\Seo::title($job, 'Bhaiya Housing Career'),
        'description' => \App\Support\Seo::firstText($job->meta_description, $job->short),
        'crumb'       => $job->title,
        'parent'      => ['Career', url('/career')],
        'schemas'     => [\App\Support\Seo::jobPosting($job)],
        'keywords'    => $job->meta_keywords,
    ])
@endsection
@section('content')

<!-- HERO -->
<section class="hero-fixed fixed top-0 left-0 w-full overflow-hidden h-[600px] md:h-[700px] lg:h-[800px]"
    style="z-index:1; transform-origin:top center; will-change:transform;">

    {{-- Background --}}
    <div class="absolute inset-0" style="background:#1B281F;"></div>

    {{-- Optional subtle texture/overlay --}}
    <div class="absolute inset-0 opacity-20"
        style="background: radial-gradient(ellipse at 70% 50%, #2d4a33, transparent 70%);"></div>

    {{-- Content --}}
    <div class="absolute inset-0 flex items-center">
        <div class="container mx-auto px-6 lg:px-14">
            <!-- items-end কে items-start md:items-end এবং gap-y-8 করা হয়েছে যাতে মোবাইলে সুন্দরভাবে এলাইনড থাকে -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-y-8 md:gap-y-0">

                {{-- Left: Title --}}
                <div>
                    <!-- pt-32 কে pt-20 md:pt-32 এবং font-size এ clamp ব্যবহার করা হয়েছে -->
                    <h1 class="text-white mb-6 pt-20 md:pt-32 tracking-normal md:tracking-[-3px]"
                        style="font-size: clamp(32px, 3.85vw, 74px); font-weight: 300; line-height: 1.2;">
                        <span class="font-migra-italic">{{ $job->title }}</span>
                    </h1>
                    <div style="border-top:1px solid rgba(255,255,255,0.4); width:min(600px, 80vw);"></div>
                </div>

                {{-- Right: Meta --}}
                <div class="mt-6 md:mt-0 space-y-3 text-left">
                    @php
                        // Department lives in body_4. Older entries kept it in `extra`; use that only when
                        // it is real text (it may hold the project settings JSON by mistake).
                        $department = trim(strip_tags((string) ($job->body_4 ?? '')));
                        if ($department === '' && is_string($job->extra) && !str_starts_with(trim($job->extra), '{')) {
                            $department = trim($job->extra);
                        }
                    @endphp
                    @if($department !== '')
                    <div>
                        <p class="text-white/50 text-xs font-medium uppercase tracking-wider">Department</p>
                        <p class="text-white ">{{ $department }}</p>
                    </div>
                    @endif
                    @if($job->location)
                    <div>
                        <p class="text-white/50 text-xs font-medium uppercase tracking-wider">Location</p>
                        <p class="text-white">{{ $job->location }}</p>
                    </div>
                    @endif
                    @if($job->body_2)
                    <div>
                        <p class="text-white/50 text-xs font-medium uppercase tracking-wider">Job Type</p>
                        <p class="text-white ">{!! $job->body_2 !!}</p>
                    </div>
                    @endif
                    @if($job->body_3)
                    <div>
                        <p class="text-white/50 text-xs font-medium uppercase tracking-wider">Experience</p>
                        <p class="text-white text-sm">{!! $job->body_3 !!}</p>
                    </div>
                    @endif

                </div>

            </div>
        </div>
    </div>

</section>
<div class="w-full pointer-events-none  h-[600px] md:h-[700px] lg:h-[800px]"></div>


<!-- DETAIL + FORM -->
<section class="relative z-10 w-full py-12 md:py-20 bg-white overflow-hidden">
    <div class="container mx-auto px-4 sm:px-6 lg:px-14">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-16">

            <!-- Left: Job Details -->
            <div class="prose prose-sm max-w-none job-body">
                {!! $job->body !!}

                <a href="{{ route('career') }}" aria-label="career"
                    class="mt-10 inline-block px-8 py-2.5 border border-gray-700 text-sm font-light text-gray-700 tracking-wide transition-all duration-300 hover:bg-gray-900 hover:text-white">
                    Go Back
                </a>
            </div>

            <!-- Right: Apply Form -->
<div id="apply-job-section" class="relative bg-[#1B281F] p-6 sm:p-8 md:p-10">

    <h2 class="text-white mb-8 md:mb-10 pl-0 sm:pl-8 md:pl-16"
        style="font-family: Migra, serif; font-size: clamp(24px, 4vw, 56px); font-weight: 300;">
        Apply For A Role
    </h2>

    <!-- Success Message -->
    @if(session('success'))
    <div class="bg-green-100 text-green-700 text-sm px-4 py-3 rounded mb-6">
        {{ session('success') }}
    </div>
    @endif

    <!-- General Error Message (Optional: সব ভুল একসাথে উপরে দেখানোর জন্য) -->
    @if ($errors->any())
    <div class="bg-red-100 text-red-700 text-sm px-4 py-3 rounded mb-6">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('job.apply') }}" method="POST" enctype="multipart/form-data"
        class="space-y-6 md:space-y-8 pl-0 sm:pl-8 md:pl-16">
        @csrf
        <input type="hidden" name="content_id" value="{{ $job->id }}">
        <input type="hidden" name="job_title" value="{{ $job->title }}">

        <!-- Name Input -->
        <div>
            <div style="border-bottom: 1px solid {{ $errors->has('name') ? '#ef4444' : 'rgba(255,255,255,0.25)' }};">
                <input aria-label="Your name" type="text" name="name" placeholder="Your Full Name*" value="{{ old('name') }}"
                    class="w-full bg-transparent text-white text-sm font-light py-3 outline-none placeholder-white/40">
            </div>
            @error('name')
                <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Phone Input -->
        <div>
            <div style="border-bottom: 1px solid {{ $errors->has('phone') ? '#ef4444' : 'rgba(255,255,255,0.25)' }};">
                <input aria-label="Phone number" type="tel" name="phone" placeholder="Your Mobile Number*" value="{{ old('phone') }}"
                    class="w-full bg-transparent text-white text-sm font-light py-3 outline-none placeholder-white/40">
            </div>
            @error('phone')
                <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Email Input -->
        <div>
            <div style="border-bottom: 1px solid {{ $errors->has('email') ? '#ef4444' : 'rgba(255,255,255,0.25)' }};">
                <input aria-label="Email address" type="email" name="email" placeholder="Your Email Address*" value="{{ old('email') }}"
                    class="w-full bg-transparent text-white text-sm font-light py-3 outline-none placeholder-white/40">
            </div>
            @error('email')
                <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Subject Input -->
        <div>
            <div style="border-bottom: 1px solid {{ $errors->has('subject') ? '#ef4444' : 'rgba(255,255,255,0.25)' }};">
                <input aria-label="Subject" type="text" name="subject" placeholder="Write Your Subject*" value="{{ old('subject') }}"
                    class="w-full bg-transparent text-white text-sm font-light py-3 outline-none placeholder-white/40">
            </div>
            @error('subject')
                <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Resume Upload -->
        <div>
            <p class="text-white text-sm font-normal mb-3">Upload Your Resume</p>
            <label for="resumeUpload" class="flex items-center gap-3 cursor-pointer w-fit">
                <div class="w-12 h-12 rounded-full border {{ $errors->has('resume') ? 'border-red-500' : 'border-white/40' }} flex items-center justify-center hover:border-white hover:bg-white/10 transition-all flex-shrink-0">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5">
                        <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4" />
                        <polyline points="17 8 12 3 7 8" />
                        <line x1="12" y1="3" x2="12" y2="15" />
                    </svg>
                </div>
                <span id="fileLabel" class="text-white text-sm font-light opacity-70">Attach Your Resume*</span>
            </label>
            <input type="file" id="resumeUpload" name="resume" accept=".pdf" class="hidden"
                onchange="document.getElementById('fileLabel').textContent = this.files[0]?.name || 'Attach Your Resume*'">
            <p class="text-white/60 text-xs mt-2">PDF Files Only || Max 2MB</p>
            @error('resume')
                <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit"
            class="px-10 py-3 border border-white text-white text-sm font-light tracking-widest transition-all duration-300 hover:bg-white hover:text-gray-900">
            Apply Now
        </button>

        <p class="text-white/60 text-xs leading-relaxed">
            By applying for this job listing, you agree to our Data Privacy Policy for recruitment and job applications.
        </p>
    </form>
</div>{{-- /form card — NO overflow-hidden here --}}

        </div>
    </div>

    {{-- Stone: section-level absolute, left column-এর উপরে দেখাবে --}}
    <div class="absolute pointer-events-none scroll-move hidden md:block"
        data-axis="Y"
        style="left: clamp(30%, 50%, 44%);
               bottom: -10px;
               z-index: 20;">
        <img src="{{ asset('images/overview-stone.webp') }}" alt=""
            style="width: clamp(120px, 12vw, 220px); height: clamp(120px, 12vw, 220px);"
            onerror="this.style.display='none'" />
    </div>

</section>

@endsection


@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        if (typeof fbq !== 'undefined') {
            fbq('track', 'ViewContent', {
                content_name: '{{ addslashes($job->title) }}',
                content_category: 'Job Position',
                content_ids: ['{{ $job->id }}'],
                content_type: 'job'
            });
        }

    });
</script>
@endpush

@push('pixel_events')
@if(session('success'))
fbq('track', 'Lead', {
content_name: '{{ addslashes($job->title) }}',
content_category: 'Job Application',
content_ids: ['{{ $job->id }}'],
});
@endif
@endpush

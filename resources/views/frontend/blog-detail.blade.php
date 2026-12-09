@extends('layouts.front')
@section('meta')
    @include('partials.meta', [
        'pageKey' => 'blogs',
        'title' => \App\Support\Seo::title($blog),
        'description' => \App\Support\Seo::firstText($blog->meta_description, $blog->short, $blog->body),
        'crumb' => $blog->title,
        'parent' => ['Blog', url('/blog')],
        'schemas' => [\App\Support\Seo::blogPosting($blog)],
        'keywords' => $blog->meta_keywords,
        'image' => $blog->img_path ? asset($blog->img_path) : null,
    ])
@endsection
@push('styles')
    <style>
        table {
            width: 100%;
        }

        table th,
        table td {
            border: 1px solid black !important;
            padding: 3px 5px;
        }

        ul {
            list-style: disc;
            padding-left: 20px;
        }

        ol {
            list-style: decimal;
            padding-left: 20px;
        }

        .blog-content h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .blog-content h2 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .blog-content h3 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .blog-content h4 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .blog-content h5 {
            font-size: 18px;
            font-weight: 600;
        }

        .blog-content h6 {
            font-size: 16px;
            font-weight: 600;
        }

        .blog-content p {
            margin-bottom: 16px;
            line-height: 1.8;
        }

        .blog-content ul {
            list-style: disc;
            padding-left: 24px;
            margin-bottom: 16px;
        }

        .blog-content ol {
            list-style: decimal;
            padding-left: 24px;
            margin-bottom: 16px;
        }

        .blog-content li {
            margin-bottom: 0;
        }

        .blog-content strong {
            font-weight: 700;
        }

        .blog-content img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            margin: 16px 0;
        }

        .blog-content h1,
        .blog-content h2,
        .blog-content h3,
        .blog-content h4,
        .blog-content h5 {
            margin: 0;
            margin-top: 10px;
        }

        p {
            margin: 0;
        }

        .blog-content h2,
        .blog-content h3 {
            font-weight: 400;
            font-size: 20px;
            line-height: 26px;
            margin-bottom: 5px;
        }

        .blog-content p {
            font-size: 15px;
            line-height: 23px;
            text-align: justify;
            color: #333333fa;
        }

        .hr {
            height: 1px;
            background: gainsboro;
            margin-top: 30px;
        }
    </style>
@endpush
@section('content')
@section('content')
    @php
        $extra = json_decode($blog->extra, true) ?? [];
        $isAdmin = auth()->check();

        $canSeeBody = (!\App\Support\Html::isBlank($blog->body)) && (($extra['status_body'] ?? '1') == '1' || $isAdmin);
        $canSeeBody2 = (!\App\Support\Html::isBlank($blog->body_2)) && (($extra['status_body_2'] ?? '1') == '1' || $isAdmin);
        $canSeeBody3 = (!\App\Support\Html::isBlank($blog->body_3)) && (($extra['status_body_3'] ?? '1') == '1' || $isAdmin);
    @endphp
    <!-- ১. Hero Section (Olive Background) -->

    <section class="  bg-white" style="border: 1px solid gainsboro; margin-top:150px">
        <div class="container mx-auto px-6 md:px-10  ">
            <!-- Image Overlap using Negative Margin -->
            <div class="flex   gap-2 text-sm bg-white/70  px-4 py-2 rounded-full  border-gray-100"
                style="align-items:center;">

                <a href="{{ route('front.home') }}" aria-label="url" class="text-gray-600 hover:text-black">
                    Home
                </a>

                <span class="text-gray-300">›</span>

                <a href="{{ route('blog.index') ?? '#' }}" aria-label="blog page" class="text-gray-600 hover:text-black">
                    Blog
                </a>

                <span class="text-gray-300">›</span>

                {{-- One line. Shows as many whole words as fit, then "..." (see fit-words script below).
                     Without JS the CSS ellipsis is the fallback. --}}
                <span class="text-black font-semibold fit-words" data-lines="1" data-full="{{ $blog->title }}"
                    title="{{ $blog->title }}"
                    style="flex:1 1 0; min-width:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $blog->title }}</span>

            </div>
        </div>
    </section>

    <!-- ২. Main Content Section -->
    <section class="bg-white   pb-20" style="padding-top: 30px;">
        <div class="container mx-auto px-6 md:px-10">

            <!-- Meta Bar: Category + Date + Read Time -->


            <!-- Grid Layout (Social | Content | Related) -->
            <div class="grid grid-cols-12 gap-8 lg:gap-16">

                <!-- Left Sidebar: Social Icons (Sticky) -->
                <div class="hidden lg:flex lg:col-span-1 justify-center">
                    <div class="sticky top-32 flex flex-col gap-6 h-fit pt-2">
                        @foreach ($socials as $social)
                            <a href="{{ $social->url }}" target="_blank" aria-label="Visit our social media profile"
                                class="w-9 h-9 rounded-full bg-[#4D6356] flex items-center justify-center hover:bg-[#2c4294] transition-all shadow-sm text-white text-sm">
                                {!! $social->short !!}
                            </a>
                        @endforeach

                    </div>
                </div>

                <!-- Middle: Article Body (Col 7) -->
                <div class="col-span-12 lg:col-span-7">
                    <div class="flex flex-wrap justify-between items-center pb-6 gap-4">
                        <!-- Left side: Label + Edit Button -->
                        <div class="flex items-center gap-3">
                            <span
                                class="bg-[#1A1A1A] text-white px-5 py-2 text-base font-semibold uppercase tracking-[0.2em] rounded-sm">
                                {{ $blog->project->title ?? 'Blog' }}
                            </span>

                            @auth
                                <a href="{{ route('content.edit', ['type' => 'blogs', 'id' => $blog->id]) }}"
                                    class="flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 text-gray-800 text-base uppercase tracking-widest border border-gray-300 rounded shadow-sm hover:bg-black hover:text-white transition-all duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Edit Content
                                </a>
                            @endauth
                        </div>

                        <!-- Right side: Date -->
                        <div class="text-gray-500 text-sm font-bold uppercase tracking-widest flex items-center">
                            {{ $blog->start_date ? \Carbon\Carbon::parse($blog->start_date)->format('d F Y') : $blog->created_at->format('d F Y') }}
                        </div>
                    </div>
                    <img src="{{ asset($blog->img_path) }}" class="w-full " alt="{{ $blog->title }}" title="Photo: {{ $blog->title }}" />
                    <h1 class="text-3xl md:text-[30px] font-bold text-gray-900 leading-[1.1] mb-3 mt-4">
                        {{ $blog->title }}
                    </h1>

                    <!-- WYSIWYG Content with Tailwind Arbitrary Variants for List Icons -->
                    <div class="text-gray-700 leading-[1.9] text-base space-y-8 blog-content
                                    [&_ul]:list-none [&_ul]:pl-0 [&_ul]:my-8
                                    {{-- [&_li]:relative [&_li]:pl-10 [&_li]:mb-4 [&_li]:font-medium --}}
                                    {{-- [&_li::before]:content-['\f058'] [&_li::before]:font-['Font_Awesome_6_Free'] [&_li::before]:font-black
                                    [&_li::before]:absolute [&_li::before]:left-0 [&_li::before]:text-black [&_li::before]:text-xl --}}
                                    [&_p]:mb-6 [&_img]:rounded-md [&_img]:shadow-sm">

                        {{-- Short Description --}}
                        <div class="blog-content-area prose prose-slate max-w-none mb-8">
                            {!! $blog->short !!}
                        </div>

                        {{-- Main Body --}}
                        @if ($canSeeBody)
                            <div
                                class="blog-content-area prose prose-slate max-w-none {{ $isAdmin && ($extra['status_body'] ?? '1') == '0' ? 'border-2 border-dashed border-red-300 p-2' : '' }}">
                                @if ($isAdmin && ($extra['status_body'] ?? '1') == '0')
                                    <div class="text-[10px] text-red-500 font-bold">Inactive Box 1</div>
                                @endif
                                {!! $blog->body !!}
                            </div>
                        @endif

                        {{-- Body 2 --}}
                        @if ($canSeeBody2)
                            <div
                                class="blog-content-area prose prose-slate max-w-none {{ $isAdmin && ($extra['status_body_2'] ?? '1') == '0' ? 'border-2 border-dashed border-red-300 p-2' : '' }}">
                                @if ($isAdmin && ($extra['status_body_2'] ?? '1') == '0')
                                    <div class="text-[10px] text-red-500 font-bold">Inactive Box 2</div>
                                @endif
                                {!! $blog->body_2 !!}
                            </div>
                        @endif

                        {{-- Body 3 --}}
                        @if ($canSeeBody3)
                            <div
                                class="blog-content-area prose prose-slate max-w-none {{ $isAdmin && ($extra['status_body_3'] ?? '1') == '0' ? 'border-2 border-dashed border-red-300 p-2' : '' }}">
                                @if ($isAdmin && ($extra['status_body_3'] ?? '1') == '0')
                                    <div class="text-[10px] text-red-500 font-bold">Inactive Box 3</div>
                                @endif
                                {!! $blog->body_3 !!}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Right Sidebar: Related Posts (Sticky) -->
                <div class="col-span-12 lg:col-span-4">
                    <div class="sticky top-32 lg:pl-4 h-fit">
                        <h3
                            class="text-sm font-bold text-gray-900 mb-8 uppercase tracking-[0.2em] border-l-4 border-[#5B5F4C] pl-4">
                            Related Blog
                        </h3>
                        <div class="flex flex-col gap-10">
                            @foreach ($blogs->where('id', '!=', $blog->id) as $rb)
                                <a href="{{ route('blog.details', $rb->name) }}" class="flex items-start gap-4 group"
                                    aria-label="Read related blog post">
                                    <div class="w-28 h-28 flex-shrink-0 overflow-hidden bg-gray-100 rounded-sm">
                                        <img src="{{ asset(\App\Support\ImageOptimizer::small($rb->img_path)) }}"
                                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                            alt="{{ $rb->title }}" title="Photo: {{ $rb->title }}" />
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-xs font-bold text-gray-600 uppercase tracking-widest mb-1">
                                            {{ $rb->start_date ? \Carbon\Carbon::parse($rb->start_date)->format('d F Y') : $rb->created_at->format('d F Y') }}
                                        </span>
                                        <h4
                                            class="text-gray-900 font-bold leading-snug text-sm transition-colors group-hover:text-[#5B5F4C]">
                                            {{ $rb->title }}
                                        </h4>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
@push('scripts')
<script>
    // Show as many WHOLE words as fit (1 line for the breadcrumb, 3 lines for related posts),
    // then "...". Never cuts in the middle of a word.
    (function () {
        function fits(el, lines) {
            if (lines === 1) return el.scrollWidth <= el.clientWidth + 1;
            var lh = parseFloat(getComputedStyle(el).lineHeight) || 20;
            return el.getBoundingClientRect().height <= lh * lines + 1;
        }
        function fit(el) {
            var full = el.getAttribute('data-full') || el.textContent;
            var lines = parseInt(el.getAttribute('data-lines') || '1', 10);
            el.textContent = full;
            if (fits(el, lines)) return;
            var words = full.split(/\s+/);
            while (words.length > 1) {
                words.pop();
                var text = words.join(' ').replace(/[\s,:;\-–—]+$/, '') + '...';
                el.textContent = text;
                if (fits(el, lines)) return;
            }
        }
        function run() { document.querySelectorAll('.fit-words').forEach(fit); }
        var t;
        window.addEventListener('resize', function () { clearTimeout(t); t = setTimeout(run, 120); });
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run); else run();
        window.addEventListener('load', run);
        if (document.fonts && document.fonts.ready) document.fonts.ready.then(run);
    })();
</script>
<script>
    (function() {
        function trackBlog() {
            if (typeof fbq === 'function') {
                fbq('track', 'ViewContent', {
                    content_name: '{{ $blog->title }}',
                    content_category: 'Blog',
                    content_type: 'article',
                    content_ids: ['{{ $blog->id }}']
                });
            } else {
                setTimeout(trackBlog, 500); // পিক্সেল রেডি না হওয়া পর্যন্ত অপেক্ষা করবে
            }
        }
        trackBlog();
    })();
</script>
@endpush

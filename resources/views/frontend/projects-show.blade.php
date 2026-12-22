 @extends('layouts.front')

 @section('meta')
     @php

         $pImg = $project->img_path
             ? asset($project->img_path)
             : (isset($imgPaths[0])
                 ? $imgPaths[0]
                 : asset($setting->img_path ?? 'assets/images/logo.png'));
     @endphp

     @include('partials.meta', [
         'pageKey' => 'projects',
         'title' => \App\Support\Seo::title($project),
         // "short" only holds the project type, so the written description is used first
         'description' => \App\Support\Seo::projectDescription($project),
         'crumb' => $project->title,
         'parent' => ['Projects', route('projects')],
         'schemas' => [\App\Support\Seo::realEstateListing($project), \App\Support\Seo::project($project, array_merge([$pImg], $imgPaths))],
         'keywords' => $project->meta_keywords,
         'image' => $pImg,
     ])
 @endsection
 @push('styles')
     {{-- the top photo is the largest thing on the first screen, so it is requested first --}}
     @if (!empty($heroMobile))
         <link rel="preload" as="image" href="{{ $heroMobile }}" media="(max-width: 480px)" fetchpriority="high">
         <link rel="preload" as="image" href="{{ $imgPaths[0] }}" media="not all and (max-width: 480px)" fetchpriority="high">
     @elseif (!empty($imgPaths[0]))
         <link rel="preload" as="image" href="{{ $imgPaths[0] }}" fetchpriority="high">
     @endif
     @include('partials.was-h1-style')
     <style>
         .blog-content-area hr {
             display: none !important;
         }

         /* মেইন ব্লগ কন্টেন্ট এরিয়া */
         .blog-content-area {
             line-height: 1.8;
             font-size: 17px;
             color: #333;
             font-family: 'Ubuntu', sans-serif;
         }

         /* হেডিং স্টাইল */
         .blog-content-area h1,
         .blog-content-area h2,
         .blog-content-area h3,
         .blog-content-area h4 {
             color: #111;
             font-weight: 700;
             margin-top: 2rem;
             margin-bottom: 1rem;
             line-height: 1.3;
         }

         .blog-content-area h1 {
             font-size: 2.2rem;
         }

         .blog-content-area h2 {
             font-size: 1.8rem;
             border-left: 5px solid #ce9131;
             padding-left: 15px;
         }

         .blog-content-area h3 {
             font-size: 1.5rem;
         }

         /* প্যারাগ্রাফ */
         .blog-content-area p {
             margin-bottom: 1.5rem;
             text-align: justify;
         }

         /* লিস্ট (Tailwind এ ডিফল্টভাবে ডট দেখায় না, এটি সেটি ঠিক করবে) */
         .blog-content-area ul {
             list-style-type: disc !important;
             margin-left: 2rem;
             margin-bottom: 1.5rem;
         }

         .blog-content-area ol {
             list-style-type: decimal !important;
             margin-left: 2rem;
             margin-bottom: 1.5rem;
         }

         .blog-content-area li {
             margin-bottom: 0.5rem;
         }

         /* ইমেজ স্টাইল */
         .blog-content-area img {
             max-width: 100%;
             height: auto;
             border-radius: 12px;
             margin: 2rem auto;
             display: block;
             box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
         }

         /* টেবিল স্টাইল */
         .blog-content-area table {
             width: 100%;
             border-collapse: collapse;
             margin: 2rem 0;
         }

         .blog-content-area table th,
         .blog-content-area table td {
             border: 1px solid #e2e8f0;
             padding: 12px 15px;
             text-align: left;
         }

         .blog-content-area table th {
             background-color: #f8fafc;
             font-weight: 700;
         }

         /* ব্লককোট (Quotes) */
         .blog-content-area blockquote {
             border-left: 4px solid #ce9131;
             background: #fff9f0;
             padding: 20px;
             font-style: italic;
             margin-bottom: 1.5rem;
             font-size: 1.1rem;
         }

         /* লিংক স্টাইল */
         .blog-content-area a {
             color: #ce9131;
             text-decoration: underline;
             font-weight: 500;
         }
     </style>
 @endpush
 @section('content')
     @php
         $extra = is_array($extra) ? $extra : json_decode($project->extra, true) ?? [];
         $isAdmin = auth()->check();

         $hasBody = !\App\Support\Html::isBlank($project->body);
         $hasBody2 = !\App\Support\Html::isBlank($project->body_2);
         $hasBody3 = !\App\Support\Html::isBlank($project->body_3);
         $hasBody4 = !\App\Support\Html::isBlank($project->body_4);

         $canSeeBody = $hasBody && (($extra['status_body'] ?? '1') == '1' || $isAdmin);
         $canSeeBody2 = $hasBody2 && (($extra['status_body_2'] ?? '1') == '1' || $isAdmin);
         $canSeeBody3 = $hasBody3 && (($extra['status_body_3'] ?? '1') == '1' || $isAdmin);
         $canSeeBody4 = $hasBody4 && (($extra['status_body_4'] ?? '1') == '1' || $isAdmin);
     @endphp
     <section
         class="hero-fixed fixed top-0 left-0 w-full overflow-hidden
                h-[600px] md:h-[700px] lg:h-[900px]">
         <picture>
             @if (!empty($heroMobile))
                 <source media="(max-width: 480px)" srcset="{{ str_replace(' ', '%20', $heroMobile) }}">
             @endif
             <img src="{{ $imgPaths[0] ?? '' }}" alt="{{ $project->title }}" title="Photo: {{ $project->title }}" class="absolute inset-0 w-full h-full object-cover" fetchpriority="high" />
         </picture>
         <div class="absolute inset-0 bg-black/50"></div>
         <div class="absolute inset-0 flex items-center px-6 sm:px-10 md:px-20">
             <h1 class="text-white font-light pl-4 sm:pl-8 md:pl-12 pt-16 sm:pt-24 md:pt-32"
                 style="font-size: clamp(32px, 3.85vw, 90px); line-height: 1.2;">
                 {{ $project->title }}
             </h1>
         </div>
     </section>
     <div class="h-[600px] md:h-[700px] lg:h-[900px] w-full pointer-events-none" style="position: relative; z-index: 2;">
     </div>

     {{-- ===== AT A GLANCE ===== --}}
     <section class="relative z-10 w-full" style="background:#ffffff;">


         <div class="absolute inset-0 pointer-events-none overflow-hidden" style="z-index:10;">
             <div class="absolute right-0 top-0 w-1/3 h-full opacity-50"
                 style="background-image: url('{{ asset('images/bg-news.png') }}'); background-repeat: repeat-y; background-size: 100% auto;">
             </div>

             @auth
                 @if (isset($project))
                     <div class="absolute top-5 right-5 p-4  pointer-events-auto z-50">
                         <a href="{{ route('content.edit', ['project', $project->id]) }}" target="_blank"
                             class="w-full bg-[#2C4798] hover:bg-[#1a368a] text-white py-3 px-5 rounded-md font-bold text-base flex items-center justify-center gap-2 transition-all shadow-md active:scale-95"
                             style="text-decoration: none;">
                             <i class="fa-solid fa-pen-to-square"></i>
                             Edit This Project
                         </a>
                     </div>
                 @endif
             @endauth
         </div>
         <div class="container mx-auto px-6 lg:px-14 py-20">
             <div class="flex flex-col md:flex-row gap-16 items-start">
                 <!-- Left: Content -->
                 <div class="w-full md:w-1/2">
                     <p class="text-sm font-light text-gray-500 mb-6 tracking-wide">
                         @if ($canSeeBody3)
                             @if ($isAdmin && ($extra['status_body_3'] ?? '1') == '0')
                                 <span class="absolute -top-4 left-0 text-[9px] bg-red-500 text-white px-1 uppercase">Box 3
                                     Inactive</span>
                             @endif
                             {{ $project->body_3 }}
                         @else
                             {{ $project->title }}
                         @endif
                     </p>
                     <h2 class="font-light text-gray-700 mb-12" style="font-size:clamp(36px,5vw,72px);">
                         At a glance
                     </h2>

                     <div style="border-top:1px solid #e0dbd4;">

                         @if ($project->location)
                             <div class="flex gap-8 py-4" style="border-bottom:1px solid #e0dbd4;">
                                 <p class="text-sm font-light text-gray-500 w-40 flex-shrink-0">Location</p>
                                 <p class="text-sm font-light text-gray-700">{{ $project->location }}</p>
                             </div>
                         @endif

                         @if ($project->short)
                             <div class="flex gap-8 py-4" style="border-bottom:1px solid #e0dbd4;">
                                 <p class="text-sm font-light text-gray-500 w-40 flex-shrink-0">Project Type</p>
                                 <p class="text-sm font-light text-gray-700">{{ $project->short }}</p>
                             </div>
                         @endif

                         @if (!empty($extra['size']))
                             <div class="flex gap-8 py-4" style="border-bottom:1px solid #e0dbd4;">
                                 <p class="text-sm font-light text-gray-500 w-40 flex-shrink-0">Size</p>
                                 <div class="text-sm font-light text-gray-700">
                                     @php
                                         $sizes = is_array($extra['size']) ? $extra['size'] : [$extra['size']];
                                         $sizes = array_filter($sizes, fn($v) => trim($v) !== '');
                                     @endphp
                                     @foreach ($sizes as $size)
                                         <p class="mb-1">{{ $size }}</p>
                                     @endforeach
                                 </div>
                             </div>
                         @endif

                         @if (!empty($extra['building_height']))
                             <div class="flex gap-8 py-4" style="border-bottom:1px solid #e0dbd4;">
                                 <p class="text-sm font-light text-gray-500 w-40 flex-shrink-0">Building Height</p>
                                 <p class="text-sm font-light text-gray-700">{{ $extra['building_height'] }}</p>
                             </div>
                         @endif

                         @if (!empty($extra['facing']))
                             <div class="flex gap-8 py-4" style="border-bottom:1px solid #e0dbd4;">
                                 <p class="text-sm font-light text-gray-500 w-40 flex-shrink-0">Facing</p>
                                 <p class="text-sm font-light text-gray-700">{{ $extra['facing'] }}</p>
                             </div>
                         @endif

                         @php
                             $statusLabels = ['ongoing' => 'Ongoing', 'upcoming' => 'Upcoming', 'complete' => 'Complete'];
                             $availabilityLabels = ['available' => 'Available', 'limited-units-available' => 'Limited Units Available', 'sold-out' => 'Sold Out'];
                             $rawStatus = trim($extra['status'] ?? '');
                             // Old records kept Available/Sold Out inside status, or only the sold_out flag.
                             $availability = trim($extra['availability'] ?? '');
                             if ($availability === '' && isset($availabilityLabels[strtolower($rawStatus)])) {
                                 $availability = strtolower($rawStatus);
                             }
                             if ($availability === '' && !empty($extra['sold_out'])) {
                                 $availability = 'sold-out';
                             }
                             $statusValue = isset($availabilityLabels[strtolower($rawStatus)]) ? '' : $rawStatus;
                             $statusLabel = $statusLabels[strtolower($statusValue)] ?? $statusValue;
                             $availabilityLabel = $availabilityLabels[strtolower($availability)] ?? $availability;
                         @endphp
                         @if ($statusLabel !== '')
                             <div class="flex gap-8 py-4" style="border-bottom:1px solid #e0dbd4;">
                                 <p class="text-sm font-light text-gray-500 w-40 flex-shrink-0">Status</p>
                                 <p class="text-sm font-light text-gray-700">{{ $statusLabel }}</p>
                             </div>
                         @endif
                         @if ($availabilityLabel !== '')
                             <div class="flex gap-8 py-4" style="border-bottom:1px solid #e0dbd4;">
                                 <p class="text-sm font-light text-gray-500 w-40 flex-shrink-0">Availability</p>
                                 <p class="text-sm font-light text-gray-700">{{ $availabilityLabel }}</p>
                             </div>
                         @endif

                     </div>
                 </div>

                 <!-- Right: Image -->
                 <div class="hidden md:block md:w-1/3 h-[350px] md:h-[600px] relative scroll-move" data-axis="Y"
                     style="margin-top: -20%;z-index:100">
                     <img src="{{ $imgPaths[1] ?? '' }}" alt="{{ $project->title }}" title="Photo: {{ $project->title }}" loading="lazy" fetchpriority="low"
                         class="w-full object-cover shadow-2xl" style="height: clamp(500px, 70vh, 800px);"
                         onerror="this.parentElement.style.background='#c0b8b0'; this.style.display='none';" />
                 </div>

             </div>
         </div>
     </section>

     {{-- ===== GALLERY (2 images) ===== --}}
     @if (!empty($imgPaths[2]) || !empty($imgPaths[3]))
         <section class="relative z-10 w-full overflow-hidden py-10 md:py-16" style="background:#ffffff;">
             <div class="container mx-auto px-6 lg:px-14">
                 <div class="relative flex flex-col md:flex-row gap-6 md:gap-8 items-start">

                     <!-- Left Image -->
                     <div class="relative w-full md:w-1/2">
                         <img src="{{ $imgPaths[2] ?? '' }}" alt="{{ $project->title }} - gallery photo 1" title="Photo: {{ $project->title }} - gallery photo 1" loading="lazy" fetchpriority="low" class="w-full object-cover shadow-lg"
                             style="height: clamp(220px, 40vw, 500px);"
                             onerror="this.parentElement.style.background='#c0b8b0'; this.style.display='none';" />

                         <!-- Left stone -->
                         <img src="{{ asset('images/middle-stone.webp') }}" alt=""
                             class="absolute pointer-events-none float-down scroll-move" md:block data-axis="Y"
                             style="width: clamp(60px, 8vw, 150px);
                           height: clamp(60px, 8vw, 150px);
                           bottom: clamp(-30px, -3vw, -20px);
                           left: clamp(-20px, -3vw, -60px);
                           z-index: 2;"
                             onerror="this.style.display='none';" />
                     </div>

                     <!-- Right Image -->
                     <div class="relative w-full md:w-1/2">
                         <img src="{{ $imgPaths[3] ?? '' }}" alt="{{ $project->title }} - gallery photo 2" title="Photo: {{ $project->title }} - gallery photo 2" loading="lazy" fetchpriority="low" class="w-full object-cover shadow-lg"
                             style="height: clamp(220px, 40vw, 500px);"
                             onerror="this.parentElement.style.background='#b0b8b8'; this.style.display='none';" />

                         <!-- Right stone -->
                         <img src="{{ asset('images/mission-stone.webp') }}" alt=""
                             class="absolute pointer-events-none float-up scroll-move" md:block data-axis="Y"
                             style="width: clamp(60px, 8vw, 150px);
                           height: clamp(60px, 8vw, 150px);
                           top: clamp(-16px, -2vw, -24px);
                           right: clamp(-16px, -3vw, -50px);
                           z-index: 2;"
                             onerror="this.style.display='none';" />
                     </div>

                 </div>
             </div>
         </section>
     @endif
     {{-- MODERN FACILITIES SECTION HIDDEN: remove `false &&` below to show it again (featured projects only).
          Its text is the same hard-coded list for every project (2,250 sq. ft., gym, rooftop garden...). --}}
     @if (false && in_array(strtoupper((string) ($extra['featured'] ?? $project->featured ?? '')), ['YES', '1', 'TRUE'], true))
     <section class="relative z-10 w-full overflow-hidden" style="font-family:'Jost',sans-serif;">

         <!-- BG Image -->
         <div class="absolute inset-0" style="z-index:0;">
             <img src="{{ asset('images/bg1.webp') }}" alt="" class="w-full h-full object-cover"
                 onerror="this.style.display='none';" />
             <div class="absolute inset-0" style="background:rgba(13,26,17,0.88);"></div>
         </div>

         <!-- Content -->
         <div class="relative z-10 container mx-auto px-6 lg:px-14 pt-16 pb-0">

             <!-- Heading -->
             <h2 class="text-white font-light mb-16" style="font-size:clamp(24px,4vw,56px); font-weight:300;">
                 Modern facilities for comfortable living
             </h2>

             <!-- Grid -->
             <div class="w-full" style="border-top:1px solid rgba(255,255,255,0.15);">

                 <!-- Row 1 -->
                 <div class="flex" style="border-bottom:1px solid rgba(255,255,255,0.15);">

                     <!-- Spacious Apartments -->
                     <div class="flex-1 flex flex-col justify-between py-10 pr-8 hover:bg-white/5 transition-all duration-300 cursor-pointer"
                         style="border-right:1px solid rgba(255,255,255,0.15);">
                         <svg class="w-8 h-8 mb-16 opacity-80" viewBox="0 0 32 32" fill="none" stroke="white"
                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                             <rect x="4" y="8" width="24" height="20" rx="1" />
                             <path d="M10 28V20h12v8" />
                             <path d="M4 14h24" />
                             <path d="M13 8V4h6v4" />
                         </svg>
                         <p class="text-white text-xs font-light uppercase opacity-80"
                             style="letter-spacing:0.1em; line-height:1.8;">Spacious 2,250 Sq. Ft.<br />Apartments</p>
                     </div>

                     <!-- Smart Access -->
                     <div class="flex-1 flex flex-col justify-between py-10 px-8 hover:bg-white/5 transition-all duration-300 cursor-pointer"
                         style="border-right:1px solid rgba(255,255,255,0.15);">
                         <svg class="w-8 h-8 mb-16 opacity-80" viewBox="0 0 32 32" fill="none" stroke="white"
                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                             <circle cx="16" cy="16" r="10" />
                             <circle cx="16" cy="16" r="4" />
                             <path d="M16 2v4M16 26v4M2 16h4M26 16h4" />
                         </svg>
                         <p class="text-white text-xs font-light uppercase opacity-80"
                             style="letter-spacing:0.1em; line-height:1.8;">Smart Access Control &amp;<br />Fire Safety</p>
                     </div>

                     <!-- Gym & Rooftop -->
                     <div class="flex-1 flex flex-col justify-between py-10 px-8 hover:bg-white/5 transition-all duration-300 cursor-pointer"
                         style="border-right:1px solid rgba(255,255,255,0.15);">
                         <svg class="w-8 h-8 mb-16 opacity-80" viewBox="0 0 32 32" fill="none" stroke="white"
                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                             <path d="M4 16h4M24 16h4M8 16h2V10h4v12h4V10h4v6h2" />
                             <circle cx="4" cy="16" r="2" />
                             <circle cx="28" cy="16" r="2" />
                         </svg>
                         <p class="text-white text-xs font-light uppercase opacity-80"
                             style="letter-spacing:0.1em; line-height:1.8;">Modern Gym &amp;<br />Rooftop Garden</p>
                     </div>

                     <!-- Children's Play Area -->
                     <div class="flex-1 flex flex-col justify-between py-10 px-8 hover:bg-white/5 transition-all duration-300 cursor-pointer"
                         style="border-right:1px solid rgba(255,255,255,0.15);">
                         <svg class="w-8 h-8 mb-16 opacity-80" viewBox="0 0 32 32" fill="none" stroke="white"
                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                             <circle cx="16" cy="8" r="4" />
                             <path d="M10 28v-8a6 6 0 0112 0v8" />
                             <path d="M6 22h4M22 22h4" />
                         </svg>
                         <p class="text-white text-xs font-light uppercase opacity-80"
                             style="letter-spacing:0.1em; line-height:1.8;">Children's Play Area &amp;<br />Easy City
                             Access</p>
                     </div>

                     <!-- Walking Paths -->
                     <div
                         class="flex-1 flex flex-col justify-between py-10 pl-8 hover:bg-white/5 transition-all duration-300 cursor-pointer">
                         <svg class="w-8 h-8 mb-16 opacity-80" viewBox="0 0 32 32" fill="none" stroke="white"
                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                             <path d="M6 28L16 8l10 20" />
                             <path d="M10 20h12" />
                             <path d="M16 8V4" />
                             <path d="M13 4h6" />
                         </svg>
                         <p class="text-white text-xs font-light uppercase opacity-80"
                             style="letter-spacing:0.1em; line-height:1.8;">Walking Paths &amp;<br />Landscaped
                             Surroundings</p>
                     </div>

                 </div>

                 <!-- Row 2 -->
                 <div class="flex">

                     <!-- CCTV -->
                     <div class="flex-1 flex flex-col justify-between py-10 pr-8 hover:bg-white/5 transition-all duration-300 cursor-pointer"
                         style="border-right:1px solid rgba(255,255,255,0.15);">
                         <svg class="w-8 h-8 mb-16 opacity-80" viewBox="0 0 32 32" fill="none" stroke="white"
                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                             <circle cx="16" cy="14" r="6" />
                             <circle cx="16" cy="14" r="2" />
                             <path d="M16 20v8M10 28h12" />
                             <path d="M8 8l-4-4M24 8l4-4" />
                         </svg>
                         <p class="text-white text-xs font-light uppercase opacity-80"
                             style="letter-spacing:0.1em; line-height:1.8;">24/7 Security &amp;<br />CCTV Surveillance</p>
                     </div>

                     <!-- Elevator -->
                     <div class="flex-1 flex flex-col justify-between py-10 px-8 hover:bg-white/5 transition-all duration-300 cursor-pointer"
                         style="border-right:1px solid rgba(255,255,255,0.15);">
                         <svg class="w-8 h-8 mb-16 opacity-80" viewBox="0 0 32 32" fill="none" stroke="white"
                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                             <rect x="6" y="2" width="20" height="28" rx="1" />
                             <path d="M12 12l4-4 4 4M12 20l4 4 4-4" />
                             <line x1="16" y1="8" x2="16" y2="24" />
                         </svg>
                         <p class="text-white text-xs font-light uppercase opacity-80"
                             style="letter-spacing:0.1em; line-height:1.8;">High-Speed Elevators &amp;<br />Power Backup
                         </p>
                     </div>

                     <!-- Parking -->
                     <div class="flex-1 flex flex-col justify-between py-10 px-8 hover:bg-white/5 transition-all duration-300 cursor-pointer"
                         style="border-right:1px solid rgba(255,255,255,0.15);">
                         <svg class="w-8 h-8 mb-16 opacity-80" viewBox="0 0 32 32" fill="none" stroke="white"
                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                             <rect x="2" y="10" width="28" height="16" rx="2" />
                             <path d="M8 26v4M24 26v4" />
                             <path d="M2 16h28" />
                             <circle cx="9" cy="22" r="2" />
                             <circle cx="23" cy="22" r="2" />
                         </svg>
                         <p class="text-white text-xs font-light uppercase opacity-80"
                             style="letter-spacing:0.1em; line-height:1.8;">Secure Parking &amp;<br />Community Hall</p>
                     </div>

                     <!-- Maintenance -->
                     <div class="flex-1 flex flex-col justify-between py-10 px-8 hover:bg-white/5 transition-all duration-300 cursor-pointer"
                         style="border-right:1px solid rgba(255,255,255,0.15);">
                         <svg class="w-8 h-8 mb-16 opacity-80" viewBox="0 0 32 32" fill="none" stroke="white"
                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                             <circle cx="16" cy="16" r="4" />
                             <path
                                 d="M16 2v4M16 26v4M2 16h4M26 16h4M6.34 6.34l2.83 2.83M22.83 22.83l2.83 2.83M6.34 25.66l2.83-2.83M22.83 9.17l2.83-2.83" />
                         </svg>
                         <p class="text-white text-xs font-light uppercase opacity-80"
                             style="letter-spacing:0.1em; line-height:1.8;">Dedicated Maintenance<br />Team</p>
                     </div>

                     <!-- Retail -->
                     <div
                         class="flex-1 flex flex-col justify-between py-10 pl-8 hover:bg-white/5 transition-all duration-300 cursor-pointer">
                         <svg class="w-8 h-8 mb-16 opacity-80" viewBox="0 0 32 32" fill="none" stroke="white"
                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                             <path d="M4 6h24l-2 10H6L4 6z" />
                             <path d="M6 16v10h20V16" />
                             <path d="M13 28v-6h6v6" />
                             <path d="M4 6H2M30 6h-2" />
                         </svg>
                         <p class="text-white text-xs font-light uppercase opacity-80"
                             style="letter-spacing:0.1em; line-height:1.8;">Convenient Retail and<br />Dining Spaces Nearby
                         </p>
                     </div>

                 </div>

             </div>
         </div>

     </section>
     @endif


     @if ($canSeeBody || $canSeeBody2)
         <section class="relative z-10 w-full overflow-hidden py-32 bg-[#F6F6F6]">

             <!-- Background Decoration Image -->
             <div class="absolute inset-0 pointer-events-none z-0">
                 <img loading="lazy" decoding="async" src="{{ asset('images/career-bg-sm.webp') }}" alt="" class="w-full h-full object-cover">
             </div>

             <div class="relative z-10 max-w-7xl mx-auto px-6">
                 <div class="flex flex-col md:flex-row items-start gap-10 pt-8">

                     <!-- Left Column: Primary Body -->
                     @if ($canSeeBody)
                         <div class="w-full md:w-1/2 text-gray-800 prose max-w-none md:block scroll-move {{ $isAdmin && ($extra['status_body'] ?? '1') == '0' ? 'border-2 border-dashed border-red-300 p-2' : '' }}"
                             data-axis="-Y">
                             @if ($isAdmin && ($extra['status_body'] ?? '1') == '0')
                                 <div class="text-xs] text-red-500 font-bold mb-1 uppercase"></div>
                             @endif
                             {!! \App\Support\Html::demoteH1($project->body) !!}
                         </div>
                     @endif

                     <!-- Right Column: Body 2 & Body 4 Stacked -->
                     <div class="w-full md:w-1/2 flex flex-col gap-12">
                         @if ($canSeeBody2)
                             <div class="text-gray-800 prose max-w-none scroll-move {{ $isAdmin && ($extra['status_body_2'] ?? '1') == '0' ? 'border-2 border-dashed border-red-300 p-2' : '' }}"
                                 md:block data-axis="Y">
                                 @if ($isAdmin && ($extra['status_body_2'] ?? '1') == '0')
                                     <div class="text-xs text-red-500 font-bold mb-1 uppercase"></div>
                                 @endif
                                 {!! \App\Support\Html::demoteH1($project->body_2) !!}
                             </div>
                         @endif

                     </div>

                 </div>
             </div>
         </section>
     @endif

     {{-- ===== GALLERY SLIDER ===== --}}
     @if ($sliderTotal > 0)
         <section class="relative z-10 w-full overflow-hidden py-10 lg:py-20" style="background:#fff; min-height: 500px;">
             <!-- Background "Gallery" Text -->
             <div class="absolute top-0 right-0 pointer-events-none select-none overflow-hidden" style="z-index:0;">
                 <span
                     style="font-family:'Cormorant Garamond',serif; font-size:clamp(100px,20vw,280px); font-weight:700; color:rgba(0,0,0,0.05); white-space:nowrap; line-height:1;">Gallery</span>
             </div>

             @php
                 // same positions the slideshow script uses, so no image tag starts out empty
                 $slide = fn($n) => $sliderImages[(($n % $sliderTotal) + $sliderTotal) % $sliderTotal];
             @endphp

             <!-- Slider Track -->
             <div class="relative z-10 w-full flex items-start gap-2 lg:gap-3 overflow-hidden px-0"
                 style="height: clamp(300px, 45vw, 520px);">

                 <!-- Far Left (half outside, smallest) -->
                 <div class="flex-shrink-0 overflow-hidden cursor-pointer relative group"
                     style="width: clamp(50px, 7vw, 110px); height: 68%; margin-left: -30px; align-self: flex-start;"
                     onclick="galleryGoTo((galleryState.active - 2 + galleryState.total) % galleryState.total)">
                     <img id="leftImg1" src="{{ $slide(-2) }}" loading="lazy" alt="{{ $project->title }}" title="Photo: {{ $project->title }}"
                         class="w-full h-full object-cover block transition-all duration-700 group-hover:scale-105"
                         style="filter:brightness(0.5);" />
                 </div>

                 <!-- Left (medium height) -->
                 <div class="flex-shrink-0 overflow-hidden cursor-pointer relative group"
                     style="width: 25%; height: 68%; align-self: flex-start;"
                     onclick="galleryGoTo((galleryState.active - 1 + galleryState.total) % galleryState.total)">
                     <img id="leftImg2" src="{{ $slide(-1) }}" loading="lazy" alt="{{ $project->title }}" title="Photo: {{ $project->title }}"
                         class="w-full h-full object-cover block transition-all duration-700 group-hover:scale-105"
                         style="filter:brightness(0.52);" />
                 </div>

                 <!-- Center (tallest, full height) -->
                 <div class="flex-1 overflow-hidden cursor-pointer relative group"
                     style="height: 100%; align-self: flex-start;" onclick="galleryOpenLightbox(galleryState.active)">
                     <img id="centerImg" src="{{ $slide(0) }}" loading="lazy" alt="{{ $project->title }}" title="Photo: {{ $project->title }}" class="w-full h-full object-cover block"
                         style="filter:brightness(1); transition: opacity 0.4s ease, transform 0.55s ease;" />
                     <div
                         class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-500 flex items-center justify-center">
                         <div
                             class="opacity-0 group-hover:opacity-100 transition-all duration-300 bg-white/20 backdrop-blur-sm rounded-full p-3">
                             <svg width="22" height="22" fill="none" stroke="white" stroke-width="2"
                                 viewBox="0 0 24 24">
                                 <circle cx="11" cy="11" r="8" />
                                 <path d="m21 21-4.35-4.35M11 8v6M8 11h6" />
                             </svg>
                         </div>
                     </div>
                 </div>

                 <!-- Right (medium height) -->
                 <div class="flex-shrink-0 overflow-hidden cursor-pointer relative group"
                     style="width: clamp(70px, 11vw, 170px); height: 52%; align-self: flex-start;"
                     onclick="galleryGoTo((galleryState.active + 1) % galleryState.total)">
                     <img id="rightImg1" src="{{ $slide(1) }}" loading="lazy" alt="{{ $project->title }}" title="Photo: {{ $project->title }}"
                         class="w-full h-full object-cover block transition-all duration-700 group-hover:scale-105"
                         style="filter:brightness(0.52);" />
                 </div>

                 <!-- Far Right (half outside, smallest) -->
                 <div class="flex-shrink-0 overflow-hidden cursor-pointer relative group"
                     style="width: clamp(50px, 7vw, 110px); height: 52%; margin-right: -30px; align-self: flex-start;"
                     onclick="galleryGoTo((galleryState.active + 2) % galleryState.total)">
                     <img id="rightImg2" src="{{ $slide(2) }}" loading="lazy" alt="{{ $project->title }}" title="Photo: {{ $project->title }}"
                         class="w-full h-full object-cover block transition-all duration-700 group-hover:scale-105"
                         style="filter:brightness(0.5);" />
                 </div>

             </div>

             <!-- Controls -->
             <div class="relative z-10 flex items-center gap-6 mt-10 px-6 lg:px-16">

                 <!-- Progress bar -->
                 <div class="w-32 lg:w-56 h-[1px] bg-gray-400 relative flex-shrink-0">
                     <div id="galleryProgress" class="absolute left-0 top-0 h-[1px] bg-black transition-all duration-700"
                         style="width:0%;"></div>
                 </div>

                 <!-- Counter -->
                 <span id="galleryCounter" class="text-xs tracking-widest text-gray-500 flex-shrink-0"
                     style="font-family:'Cormorant Garamond',serif;">01 / 01</span>

                 <!-- Arrows -->
                 <div class="flex gap-3 flex-shrink-0">
                     <button onclick="galleryMove(-1)" aria-label="Previous"
                         class="w-9 h-9 rounded-full border border-gray-400 flex items-center justify-center hover:bg-black hover:border-black group transition-all duration-300">
                         <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             class="text-gray-600 group-hover:text-white transition-colors">
                             <path d="M15 18l-6-6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                         </svg>
                     </button>
                     <button onclick="galleryMove(1)" aria-label="Next"
                         class="w-9 h-9 rounded-full border border-gray-400 flex items-center justify-center hover:bg-black hover:border-black group transition-all duration-300">
                         <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             class="text-gray-600 group-hover:text-white transition-colors">
                             <path d="M9 18l6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                         </svg>
                     </button>
                 </div>

             </div>

         </section>

         <!-- ===== LIGHTBOX ===== -->
         <div id="galleryLightbox" class="fixed inset-0 z-[9999] items-center justify-center"
             style="display:none; background:rgba(0,0,0,0.95);">

             <div class="absolute top-5 right-5 z-10 flex gap-2">
                 <button onclick="galleryZoom(0.8)" aria-label="Zoom Out"
                     class="w-10 h-10 rounded-full border border-white/30 flex items-center justify-center text-white hover:bg-white/15 transition-all">
                     <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2">
                         <circle cx="11" cy="11" r="8" />
                         <path d="m21 21-4.35-4.35M8 11h6" />
                     </svg>
                 </button>
                 <button onclick="galleryZoom(1.25)" aria-label="Zoom In"
                     class="w-10 h-10 rounded-full border border-white/30 flex items-center justify-center text-white hover:bg-white/15 transition-all">
                     <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2">
                         <circle cx="11" cy="11" r="8" />
                         <path d="m21 21-4.35-4.35M11 8v6M8 11h6" />
                     </svg>
                 </button>
                 <button onclick="galleryFullscreen()" aria-label="Fullscreen"
                     class="w-10 h-10 rounded-full border border-white/30 flex items-center justify-center text-white hover:bg-white/15 transition-all">
                     <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2">
                         <path
                             d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3" />
                     </svg>
                 </button>
                 <button onclick="galleryCloseLightbox()" aria-label="Close"
                     class="w-10 h-10 rounded-full border border-white/30 flex items-center justify-center text-white hover:bg-white/15 transition-all">
                     <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2">
                         <path d="M18 6L6 18M6 6l12 12" />
                     </svg>
                 </button>
             </div>

             <button onclick="galleryLightboxMove(-1)" aria-label="Previous"
                 class="absolute left-4 top-1/2 -translate-y-1/2 z-10 w-11 h-11 rounded-full border border-white/30 flex items-center justify-center text-white hover:bg-white/10 transition-all">
                 <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2">
                     <path d="M15 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round" />
                 </svg>
             </button>

             <button onclick="galleryLightboxMove(1)" aria-label="Next"
                 class="absolute right-4 top-1/2 -translate-y-1/2 z-10 w-11 h-11 rounded-full border border-white/30 flex items-center justify-center text-white hover:bg-white/10 transition-all">
                 <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2">
                     <path d="M9 18l6-6-6-6" stroke-linecap="round" stroke-linejoin="round" />
                 </svg>
             </button>

             <div class="w-full h-full flex items-center justify-center px-16 overflow-hidden">
                 <img id="lightboxImg" src="{{ $sliderImages[0] ?? asset('images/event.webp') }}" loading="lazy" alt="{{ $project->title }}" title="Photo: {{ $project->title }}"
                     style="max-width:88vw; max-height:84vh; object-fit:contain; transform:scale(1); transition:transform 0.3s ease; transform-origin:center center; cursor:zoom-in;" />
             </div>

             <div class="absolute bottom-5 left-1/2 -translate-x-1/2 text-white/50 text-sm tracking-widest"
                 id="lightboxCounter" style="font-family:'Cormorant Garamond',serif;"></div>
         </div>
     @endif
     @if ($canSeeBody4)
         <section class="w-full relative z-20 py-12 md:py-24 bg-white border-t border-gray-100">
             <div class="container mx-auto">

                 <details class="group {{ ($isAdmin && ($extra['status_body_4'] ?? '1') == '0') ? 'border-2 border-dashed border-red-300 p-4' : '' }} rounded-lg">

                     <summary class="flex items-center justify-between cursor-pointer list-none select-none border border-gray-300 rounded-lg px-6 py-4 transition-all duration-300 hover:bg-gray-50 group-open:bg-gray-50">
                         <div class="flex flex-col items-start">
                             @if($isAdmin && ($extra['status_body_4'] ?? '1') == '0')
                                 <div class="text-[10px] font-bold mb-1 uppercase tracking-widest"></div>
                             @endif

                             <h2 class="text-gray-900 font-semibold text-2xl">
                                 {{ $extra['title_body_4'] ?? 'Additional Details' }}
                             </h2>
                         </div>

                         <span class="text-gray-400 transition-transform duration-500 group-open:rotate-180">
                             <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                             </svg>
                         </span>
                     </summary>

                     <div class="mt-8 border-t border-gray-100 pt-8">
                         <div class="blog-content-area prose prose-sm max-w-none custom-content text-gray-700">
                             {!! \App\Support\Html::demoteH1($project->body_4) !!}
                         </div>
                     </div>
                 </details>

             </div>
         </section>
     @endif
     {{-- ===== LOCATION ===== --}}
     @if (!empty($project->map_url))
         <section class="relative w-full flex flex-col md:flex-row"
             style="height:clamp(400px,55vw,600px); font-family:'Jost',sans-serif;">

             <div class="flex flex-col justify-between px-10 py-16 md:w-5/12 flex-shrink-0"
                 style="background:#152018; padding-left:100px;">
                 <h2 class="text-white font-light" style="font-size:clamp(32px,5vw,72px); font-weight:300;">
                     Location
                 </h2>
                 <p class="text-white text-xl font-light opacity-70" style="line-height:1.8; max-width:380px;">
                     {{ $project->location }}
                 </p>
             </div>

             <div class="flex-1 relative">
                 @if (!empty($extra['map_url']))
                     <div id="map-loading" class="absolute inset-0 flex items-center justify-center bg-gray-200 z-10">
                         <p class="text-gray-500 text-sm">Fetching map...</p>
                     </div>

                     <div id="map-error"
                         class="absolute inset-0 flex items-center justify-center bg-gray-200 z-10 hidden">
                         <p class="text-gray-500 text-sm">Map unavailable</p>
                     </div>

                     <iframe id="project-map" src="{{ $extra['map_url'] }}" title="Project Location Map"
                         class="w-full h-full border-0" allowfullscreen loading="lazy"
                         referrerpolicy="no-referrer-when-downgrade">
                     </iframe>


                     </script>
                 @else
                     <div class="w-full h-full flex items-center justify-center bg-gray-200">
                         <p class="text-gray-500 text-sm">Map unavailable</p>
                     </div>
                 @endif
             </div>

         </section>
     @endif

 @endsection
 @push('scripts')
     <script>
         document.addEventListener('DOMContentLoaded', function() {
             const iframe = document.getElementById('project-map');
             const loading = document.getElementById('map-loading');
             const error = document.getElementById('map-error');
             if (!iframe) return; // this project page has no map

             let loaded = false;

             iframe.onload = function() {
                 loaded = true;
                 loading.classList.add('hidden');
             };

             setTimeout(() => {
                 if (!loaded) {
                     loading.classList.add('hidden');
                     error.classList.remove('hidden');
                 }
             }, 10000); // 10 seconds timeout
         });
         (function() {
             const images = @json($sliderImages);
             const galleryProjectName = @json($project->title ?? 'Bhaiya Housing project');
             // Descriptive alt text for gallery photos, e.g. "Park Oasis - photo 3 of 12"
             function galleryAlt(n) {
                 return galleryProjectName + ' - photo ' + (idx(n) + 1) + ' of ' + images.length;
             }
             const total = images.length;
             let autoTimer = null;

             window.galleryState = {
                 active: 0,
                 total,
                 zoom: 1
             };

             function idx(n) {
                 return ((n % total) + total) % total;
             }

             function updateGallery(immediate) {
                 const a = galleryState.active;
                 const centerImg = document.getElementById('centerImg');

                 if (!immediate) {
                     centerImg.style.opacity = '0';
                     centerImg.style.transform = 'scale(1.04)';
                 }

                 setTimeout(() => {
                     [['leftImg1', a - 2], ['leftImg2', a - 1], ['centerImg', a],
                      ['rightImg1', a + 1], ['rightImg2', a + 2]].forEach(([id, n]) => {
                         const el = document.getElementById(id);
                         el.src = images[idx(n)];
                         el.alt = galleryAlt(n);
                     });

                     centerImg.style.opacity = '1';
                     centerImg.style.transform = 'scale(1)';

                     document.getElementById('galleryProgress').style.width =
                         ((a + 1) / total * 100) + '%';

                     document.getElementById('galleryCounter').textContent =
                         String(a + 1).padStart(2, '0') + ' / ' + String(total).padStart(2, '0');

                 }, immediate ? 0 : 350);
             }

             window.galleryMove = function(step) {
                 galleryState.active = idx(galleryState.active + step);
                 updateGallery(false);
                 resetAuto();
             };

             window.galleryGoTo = function(i) {
                 galleryState.active = idx(i);
                 updateGallery(false);
                 resetAuto();
             };

             // Lightbox
             window.galleryOpenLightbox = function() {
                 galleryState.zoom = 1;
                 const lb = document.getElementById('galleryLightbox');
                 lb.style.display = 'flex';
                 document.body.style.overflow = 'hidden';
                 document.getElementById('lightboxImg').style.transform = 'scale(1)';
                 updateLightbox();
             };

             window.galleryCloseLightbox = function() {
                 document.getElementById('galleryLightbox').style.display = 'none';
                 document.body.style.overflow = '';
                 galleryState.zoom = 1;
             };

             window.galleryLightboxMove = function(step) {
                 galleryState.active = idx(galleryState.active + step);
                 galleryState.zoom = 1;
                 document.getElementById('lightboxImg').style.transform = 'scale(1)';
                 updateGallery(false);
                 updateLightbox();
             };

             window.galleryZoom = function(factor) {
                 galleryState.zoom = Math.min(Math.max(galleryState.zoom * factor, 0.5), 5);
                 document.getElementById('lightboxImg').style.transform = `scale(${galleryState.zoom})`;
             };

             window.galleryFullscreen = function() {
                 const el = document.getElementById('galleryLightbox');
                 if (!document.fullscreenElement) el.requestFullscreen?.();
                 else document.exitFullscreen?.();
             };

             function updateLightbox() {
                 const a = galleryState.active;
                 document.getElementById('lightboxImg').src = images[idx(a)];
                 document.getElementById('lightboxImg').alt = galleryAlt(a);
                 document.getElementById('lightboxCounter').textContent =
                     String(a + 1).padStart(2, '0') + ' / ' + String(total).padStart(2, '0');
             }

             // Auto slideshow — 4 seconds
             function startAuto() {
                 autoTimer = setInterval(() => {
                     galleryState.active = idx(galleryState.active + 1);
                     updateGallery(false);
                 }, 4000);
             }

             function resetAuto() {
                 clearInterval(autoTimer);
                 startAuto();
             }

             // Keyboard
             document.addEventListener('keydown', e => {
                 const lb = document.getElementById('galleryLightbox');
                 if (lb.style.display === 'none') return;
                 if (e.key === 'ArrowRight') galleryLightboxMove(1);
                 if (e.key === 'ArrowLeft') galleryLightboxMove(-1);
                 if (e.key === 'Escape') galleryCloseLightbox();
                 if (e.key === '+') galleryZoom(1.25);
                 if (e.key === '-') galleryZoom(0.8);
             });

             document.getElementById('galleryLightbox').addEventListener('click', function(e) {
                 if (e.target === this) galleryCloseLightbox();
             });

             document.addEventListener('DOMContentLoaded', () => {
                 updateGallery(true);
                 startAuto();
             });
             if (document.readyState !== 'loading') {
                 updateGallery(true);
                 startAuto();
             }
         })();
     </script>
 @endpush

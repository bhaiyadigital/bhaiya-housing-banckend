 @extends('layouts.front')
 @section('meta')
     @include('partials.meta', ['pageKey' => 'projects', 'schemas' => [\App\Support\Seo::collectionPage('Projects', $allProjects->map(fn($p) => ['name' => $p['title'], 'url' => $p['url']]))]])
 @endsection

 @section('content')
     {{-- Hero --}}
     <section class="hero-fixed fixed top-0 left-0 w-full overflow-hidden h-[600px] md:h-[700px] lg:h-[900px]"
         style="z-index:1; transform-origin:top center; will-change:transform;">

         <img src="{{ $projectHero->img_path ?? '' }}" alt="Bhaiya Housing projects" title="Photo: Bhaiya Housing projects" class="absolute inset-0 w-full h-full object-cover" />

         <div class="absolute inset-0 bg-black/50"></div>

         <div class="absolute inset-0 flex items-center px-6 sm:px-10 md:px-20">
             <h1 class="text-white md:pl-12 pt-20 md:pt-32 font-light tracking-normal md:tracking-[-4px]"
                 style="font-size: clamp(32px, 3.85vw, 74px); line-height: 1.2;">
                 Where <span class="font-migra-italic">innovation</span>
                 meets <span class="font-migra-italic">quality & trust</span>
             </h1>
         </div>

     </section>

     {{-- Spacer --}}
     <div class="h-[600px] md:h-[700px] lg:h-[900px] w-full pointer-events-none" style="position:relative; z-index:2;">
     </div>

     {{-- Project section --}}
     <section class="relative w-full overflow-hidden py-10 md:py-16 mt-16 md:mt-32"
         style="z-index:2;
           background:url('{{ asset('assets/images/testimonial-bg-sm.webp') }}') center center / cover no-repeat, #F6F6F6;
           box-shadow:0 -12px 40px rgba(0,0,0,0.15);">

         {{-- Ghost BG text: Signature — desktop only --}}
         <div class="hidden md:block absolute top-0 -right-32 pointer-events-none select-none overflow-hidden scroll-move"
             data-axis="-X" style="z-index:0;">
             <span class="font-migra-italic"
                 style="font-size:clamp(60px,18.3vw,260px); color:rgba(0,0,0,0.07); white-space:nowrap; line-height:1;">
                 Signature
             </span>
         </div>

         {{-- BG decorative image --}}
         <div class="absolute inset-0 pointer-events-none mt-8" style="z-index:0;">
             <img src="/assets/images/bg-image.avif" alt="" class="w-full h-full object-cover opacity-10"
                 onerror="this.style.display='none';" />
         </div>

         <!-- কন্টেইনারে রেসপন্সিভ সাইড প্যাডিং (px-6 md:px-12 lg:px-14) যোগ করা হয়েছে -->
         <div class="relative z-10 container mx-auto px-6 md:px-12 lg:px-14">

             {{-- Heading (মোবাইলে ফন্ট-সাইজ সুন্দর দেখানোর জন্য clamp ব্যবহার করা হয়েছে) --}}
             <h2 class="mb-8 md:mb-10 font-light text-gray-900"
                 style="font-size: clamp(34px, 5.5vw, 75px); line-height:1.15; letter-spacing: -0.02em;">
                 <span style="font-weight:500;">Discover Our </span>
                 <span class="font-migra-italic">Signature Projects</span>
             </h2>

             {{-- Filters --}}

             <style>
                 .filter-bar {
                     border-bottom: 1px solid #c8c0b4;
                 }

                 .filter-item {
                     border-bottom: 1px solid #c8c0b4;
                 }

                 @media (min-width: 640px) {
                     .filter-item {
                         border-bottom: none;
                         border-right: 1px solid #c8c0b4;
                     }

                     .filter-item:last-child {
                         border-right: none;
                     }
                 }
             </style>

             <div class="filter-bar flex flex-col sm:flex-row">

                 {{-- Status --}}
                 <div class="filter-item flex-1 relative min-w-0">
                     <label for="filterStatus" class="sr-only">Filter by Status</label>
                     <select id="filterStatus" onchange="applyFilters()"
                         class="w-full max-w-full truncate bg-transparent appearance-none text-sm font-light text-gray-700 py-3 md:py-4 pr-10 pl-4 sm:pl-6 cursor-pointer outline-none"
                         style="border:none;">
                         <option value="all">All Status</option>
                         <option value="upcoming">Upcoming</option>
                         <option value="ongoing">Ongoing</option>
                         <option value="complete">Handover</option>
                        </select>
                     <div class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-gray-500">
                         <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                             <path d="M3 5l4 4 4-4" stroke="#666" stroke-width="1.3" stroke-linecap="round"
                                 stroke-linejoin="round" />
                         </svg>
                     </div>
                 </div>

                 {{-- Type --}}
                 <div class="filter-item flex-1 relative min-w-0">
                     <label for="filterType" class="sr-only">Filter by Type</label>
                     <select id="filterType" onchange="applyFilters()"
                         class="w-full max-w-full truncate bg-transparent appearance-none text-sm font-light text-gray-700 py-3 md:py-4 pr-10 pl-4 sm:pl-6 cursor-pointer outline-none"
                         style="border:none;">
                         <option value="all">All Types</option>
                         <option value="residential">Residential</option>
                         <option value="commercial">Commercial</option>
                     </select>
                     <div class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-gray-500">
                         <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                             <path d="M3 5l4 4 4-4" stroke="#666" stroke-width="1.3" stroke-linecap="round"
                                 stroke-linejoin="round" />
                         </svg>
                     </div>
                 </div>

                 {{-- Location --}}
                 <div class="filter-item flex-1 relative min-w-0">
                     <label for="filterLocation" class="sr-only">Filter by Location</label>
                     <select id="filterLocation" onchange="applyFilters()"
                         class="w-full max-w-full truncate bg-transparent appearance-none text-sm font-light text-gray-700 py-3 md:py-4 pr-10 pl-4 sm:pl-6 cursor-pointer outline-none"
                         style="border:none;">
                         <option value="all">All Locations</option>
                         @foreach ($projectLocations as $loc)
                             <option value="{{ strtolower($loc) }}">{{ $loc }}</option>
                         @endforeach
                     </select>
                     <div class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-gray-500">
                         <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                             <path d="M3 5l4 4 4-4" stroke="#666" stroke-width="1.3" stroke-linecap="round"
                                 stroke-linejoin="round" />
                         </svg>
                     </div>
                 </div>

             </div>

             {{-- Ghost BG text: PROJECTS — desktop only --}}
             <div class="absolute pointer-events-none select-none overflow-hidden scroll-move mt-32 hidden md:block"
                 data-axis="X" style="z-index:0;">
                 <span class="font-migra-italic"
                     style="font-size:clamp(80px,16.3vw,240px); color:rgba(0,0,0,0.07); white-space:nowrap; line-height:1;">
                     PROJECTS
                 </span>
             </div>

             {{-- Every project is rendered here so search engines can follow the links.
                  The script below only shows or hides these cards (filters, Load More). --}}
             <div id="projectsGrid" class="grid grid-cols-2 lg:grid-cols-4 gap-x-4 lg:gap-x-8 gap-y-8 md:gap-y-12 mt-10 md:mt-12">
                 @foreach ($allProjects as $p)
                     @php($cardTitle = html_entity_decode($p['title'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'))
                     <a href="{{ $p['url'] }}" aria-label="View {{ $cardTitle }}"
                         title="{{ $cardTitle }} – {{ $p['type'] ? ucfirst($p['type']) . ' ' : '' }}Project by Bhaiya Housing"
                         class="block group" data-id="{{ $p['id'] }}"
                         @if ($loop->index >= 8) style="display:none" @endif>
                         <div class="group cursor-pointer pl-4 md:pl-0">
                             <div class="overflow-hidden mb-4 aspect-[4/3] md:aspect-[4/5] w-full" style="position:relative;">
                                 @if ($p['sold_out'])
                                     <span class="absolute top-2 left-2 md:top-3 md:left-3 z-[2] text-white text-[10px] md:text-xs font-semibold tracking-[.08em] uppercase px-2 py-1 md:px-3 md:py-[5px] rounded-[3px] whitespace-nowrap" style="background:#b91c1c;">Sold Out</span>
                                 @elseif (($p['availability'] ?? '') === 'available')
                                     <span class="absolute top-2 left-2 md:top-3 md:left-3 z-[2] text-white text-[10px] md:text-xs font-semibold tracking-[.08em] uppercase px-2 py-1 md:px-3 md:py-[5px] rounded-[3px]" style="background:#3d89ff;max-width:calc(100% - 16px);">{{ ($p['availability_text'] ?? '') !== '' ? $p['availability_text'] : 'Available' }}</span>
                                 @elseif (($p['availability'] ?? '') === 'limited-units-available')
                                     <span class="absolute top-2 left-2 md:top-3 md:left-3 z-[2] text-white text-[10px] md:text-xs font-semibold tracking-[.08em] uppercase px-2 py-1 md:px-3 md:py-[5px] rounded-[3px] whitespace-nowrap" style="background:#3d89ff;"><span class="md:hidden">Limited Units</span><span class="hidden md:inline">Limited Units Available</span></span>
                                 @endif
                                 <img src="{{ $p['img'] }}" alt="{{ $cardTitle }}" title="Photo: {{ $cardTitle }}" loading="lazy"
                                     class="w-full h-full object-cover transition-transform duration-700 ease-in-out group-hover:scale-105"
                                     onerror="this.parentElement.style.background='#c8bfb0'; this.style.display='none';" />
                             </div>
                             <div class="px-2 md:px-0">
                                 <h3 class="text-base md:text-xl font-medium text-gray-900">{{ $cardTitle }}</h3>
                                 <p class="text-xs md:text-sm text-gray-500 mt-1">{{ html_entity_decode($p['location'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8') }}</p>
                             </div>
                         </div>
                     </a>
                 @endforeach
             </div>

             {{-- No results --}}
             <p id="noResults" class="text-center text-gray-500 py-16 {{ $allProjects->isEmpty() ? '' : 'hidden' }}" style="font-weight:300;">
                 No Projects Found
             </p>

             {{-- Load More --}}
             <div class="flex justify-center mb-4 mt-10 md:mt-16 {{ $allProjects->count() > 8 ? '' : 'hidden' }}" id="loadMoreWrap">
                 <button onclick="loadMore()"
                     class="px-8 md:px-12 py-3 border border-gray-800 text-gray-800 text-sm font-light tracking-widest transition-all duration-300 hover:bg-gray-900 hover:text-white"
                     style="letter-spacing:0.1em;">
                     Load More
                 </button>
             </div>

         </div>
     </section>
     <x-extra-content :data="$content" />
     <div class="cursor-dot" id="cursor-dot"></div>
 @endsection
 @push('scripts')
     <script>
         const ALL_PROJECTS = @json($allProjects);
         const PER_PAGE = 8;
         let visibleCount = PER_PAGE;
         let filtered = [...ALL_PROJECTS];

         // ── Helper to safely extract project Status ──
         function getStatus(p) {
             // যদি সরাসরি p.status এ টেক্সট থাকে (যেমন 'ongoing')
             if (typeof p.status === 'string' && p.status !== '1' && p.status !== '0') {
                 return p.status;
             }
             // নতুবা JSON extra ফিল্ড চেক করবে
             let extra = {};
             if (typeof p.extra === 'string') {
                 try {
                     extra = JSON.parse(p.extra);
                 } catch (e) {}
             } else if (p.extra) {
                 extra = p.extra;
             }
             return extra.status || '';
         }

         // ── Does a project match the selected status? Status (Ongoing/Handover) and
         //    Availability (Available/Sold Out) are separate, so a project can be both. ──
         function statusMatches(p, selected) {
             if (selected === 'all') return true;
             if (selected === 'sold-out') return !!p.sold_out;
             return getStatus(p).toLowerCase() === selected
                 || (p.availability || '').toLowerCase() === selected;
         }

         // ── Helper to safely extract project Type ──
         function getType(p) {
             if (p.type) return p.type;
             return p.short || ''; // 'short' কলামে Residential/Commercial টাইপ থাকলে
         }

         // ── Grid render: show the matching cards already on the page, hide the rest ──
         function renderGrid() {
             const grid = document.getElementById('projectsGrid');
             const noRes = document.getElementById('noResults');
             const loadWrap = document.getElementById('loadMoreWrap');

             const visibleIds = new Set(filtered.slice(0, visibleCount).map(p => String(p.id)));

             grid.querySelectorAll(':scope > a').forEach(card => {
                 card.style.display = visibleIds.has(card.dataset.id) ? '' : 'none';
             });

             noRes.classList.toggle('hidden', filtered.length > 0);
             loadWrap.classList.toggle('hidden', visibleCount >= filtered.length);
         }

         // ── Update Location Dropdown options dynamically ──
         function updateLocationDropdown() {
             const selectedStatus = document.getElementById('filterStatus').value.toLowerCase();
             const selectedType = document.getElementById('filterType').value.toLowerCase();
             const locationSelect = document.getElementById('filterLocation');
             const currentlySelectedLocation = locationSelect.value.toLowerCase();

             const filteredLocations = new Set();

             ALL_PROJECTS.forEach(project => {
                 const projectStatus = getStatus(project).toLowerCase();
                 const projectType = getType(project).toLowerCase();

                 // স্ট্যাটাস এবং টাইপ ম্যাচ করছে কিনা যাচাই
                 const matchesStatus = statusMatches(project, selectedStatus);
                 const matchesType = (selectedType === 'all' || projectType.includes(selectedType));

                 if (matchesStatus && matchesType && project.location) {
                     filteredLocations.add(project.location);
                 }
             });

             // ড্রপডাউন খালি করে "All Locations" এবং রি-ফিল্টার করা লোকেশনগুলো সেট করা
             locationSelect.innerHTML = '<option value="all">All Locations</option>';

             let locationStillExists = false;

             filteredLocations.forEach(loc => {
                 const locValue = loc.toLowerCase();
                 const option = document.createElement('option');
                 option.value = locValue;
                 option.textContent = loc;

                 // যদি আগের সিলেক্ট করা লোকেশনটি এখনও ফিল্টারে থাকে, সেটি সিলেক্টেড থাকবে
                 if (locValue === currentlySelectedLocation) {
                     option.selected = true;
                     locationStillExists = true;
                 }
                 locationSelect.appendChild(option);
             });

             // যদি আগের সিলেক্ট করা লোকেশনটি ফিল্টারে না থাকে, তবে ড্রপডাউন 'all' এ রিসেট হবে
             if (!locationStillExists && currentlySelectedLocation !== 'all') {
                 locationSelect.value = 'all';
             }
         }

         // ── Filter apply (ডুপ্লিকেট রিমুভ করে দুটিকে মার্জ করা হয়েছে) ──
         function applyFilters() {
             // ১. আগে স্ট্যাটাস ও টাইপ অনুযায়ী লোকেশন ড্রপডাউন পরিবর্তন করা হবে
             updateLocationDropdown();

             // ২. ড্রপডাউনের বর্তমান সিলেক্টেড ভ্যালুগুলো সংগ্রহ করা
             const status = document.getElementById('filterStatus').value.toLowerCase();
             const type = document.getElementById('filterType').value.toLowerCase();
             const location = document.getElementById('filterLocation').value.toLowerCase();

             // ৩. ফাইনাল প্রোজেক্ট ফিল্টারিং
             filtered = ALL_PROJECTS.filter(p => {
                 const projectStatus = getStatus(p).toLowerCase();
                 const projectType = getType(p).toLowerCase();
                 const projectLoc = (p.location || '').toLowerCase();

                 const matchStatus = statusMatches(p, status);
                 const matchType = type === 'all' || projectType.includes(type);
                 const matchLocation = location === 'all' || projectLoc.includes(location);

                 return matchStatus && matchType && matchLocation;
             });

             visibleCount = PER_PAGE;
             renderGrid();
             syncFilterLabels();
         }

         // ── Load More ──
         function loadMore() {
             visibleCount += PER_PAGE;
             renderGrid();
         }

         // ── Custom filter dropdown: native select list er width device er baire
         //    chole jay, tai list ta nijer div e, filter box er soman width e ──
         function syncFilterLabels() {
             document.querySelectorAll('.filter-item select').forEach(function (sel) {
                 const btn = sel.parentElement.querySelector('.filter-btn-label');
                 if (btn && sel.selectedOptions[0]) btn.textContent = sel.selectedOptions[0].textContent;
             });
         }

         function closeFilterMenus(except) {
             document.querySelectorAll('.filter-menu').forEach(function (m) {
                 if (m !== except) m.style.display = 'none';
             });
         }

         document.querySelectorAll('.filter-item select').forEach(function (sel) {
             const wrap = sel.parentElement;
             sel.style.display = 'none';

             const btn = document.createElement('button');
             btn.type = 'button';
             btn.className = 'w-full max-w-full text-left bg-transparent text-sm font-light text-gray-700 py-3 md:py-4 pr-10 pl-4 sm:pl-6 cursor-pointer outline-none';
             btn.style.border = 'none';
             btn.innerHTML = '<span class="filter-btn-label"></span>';
             wrap.insertBefore(btn, sel.nextSibling);

             const menu = document.createElement('div');
             menu.className = 'filter-menu';
             menu.style.cssText = 'display:none;position:absolute;left:0;right:0;top:100%;z-index:50;background:#fff;border:1px solid #c8c0b4;box-shadow:0 12px 30px rgba(0,0,0,.12);max-height:260px;overflow-y:auto;box-sizing:border-box;';
             wrap.appendChild(menu);

             btn.addEventListener('click', function (e) {
                 e.stopPropagation();
                 const opening = menu.style.display === 'none';
                 closeFilterMenus(menu);
                 if (!opening) { menu.style.display = 'none'; return; }
                 menu.innerHTML = '';
                 Array.from(sel.options).forEach(function (opt) {
                     const item = document.createElement('button');
                     item.type = 'button';
                     item.textContent = opt.textContent;
                     item.style.cssText = 'display:block;width:100%;text-align:left;background:' +
                         (opt.value === sel.value ? '#f3efe8' : '#fff') +
                         ';border:none;padding:10px 16px;font-size:14px;font-weight:300;color:#374151;cursor:pointer;white-space:normal;word-break:break-word;';
                     item.addEventListener('click', function () {
                         sel.value = opt.value;
                         menu.style.display = 'none';
                         applyFilters();
                     });
                     menu.appendChild(item);
                 });
                 menu.style.display = 'block';
             });
         });

         document.addEventListener('click', function () { closeFilterMenus(null); });

         // ── Page load-এ প্রথমবার ড্রপডাউন ও গ্রিড সিঙ্ক করা ──
         updateLocationDropdown();
         renderGrid();
         syncFilterLabels();
     </script>
 @endpush

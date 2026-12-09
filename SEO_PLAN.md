# SEO Fix Plan — bhaiyahousing.com

Source: SEO Audit Report (3 December 2026, 38 pages crawled). Checked against this codebase and, for a few items, the live site.

**Status key:** `[ ]` to do · `[x]` done
**Type:** `CODE` = change in this repo · `SERVER` = nginx / .env on the live server · `ADMIN` = edit in the admin panel · `TEAM` = information needed from the business

---

## Current state

| Area | Now | Target |
|---|---|---|
| Mobile Performance (Home) | 65 | 85+ |
| Mobile LCP (Home) | 16.6 s | 2.5 s or less |
| Mobile page weight (Home) | 7.5 MB | under 2.5 MB |
| Mobile LCP (Reflection 12) | 14.0 s | 2.5 s or less |
| Project links in `/projects` raw HTML | 0 (4 of 19 after JS) | 19 of 19 |

Already good: HTTPS redirect, canonical/viewport/lang tags, sitemap, real 404 status, CLS 0.

---

## Phase 0 — Urgent (day 1)

### 0.1 [ ] Close public registration — **not in the report, most urgent**
`https://bhaiyahousing.com/register` returns 200 with a working form. `Auth::routes()` ([routes/web.php](routes/web.php)) enables it, and the admin routes only check `auth`, so anyone who registers can reach contacts, job applications and content editing.
- `CODE` **done** (not yet deployed): `Auth::routes(['register' => false]);`
- Check the `users` table on live for unknown accounts and delete them.
- `CODE`: protect or remove the public `/cc` cache-clear route (same file).

### 0.2 [ ] Remove the "We'll be back soon" banner — Critical
The code already hides it by default ([header.blade.php](resources/views/partials/header.blade.php), `config/app.php`), but it is still on the live home page.
- `SERVER`: set `MAINTENANCE_BANNER=false` in live `.env` (or delete the line), then `php artisan config:cache`. If it still shows, the deployed code is old: redeploy.
- `CODE`: add `data-nosnippet` to the `#top-ticker` div and drop "We'll be back soon" from the text for future use.

### 0.3 [ ] Redirect duplicate URLs — Critical / High
`www.` and `/index.php/...` both return 200 on live.
- `SERVER` (nginx):
```nginx
# separate server block (needs SSL cert covering www)
server {
    listen 443 ssl;
    server_name www.bhaiyahousing.com;
    # ssl_certificate ... ;
    return 301 https://bhaiyahousing.com$request_uri;
}

# inside the main server block
if ($request_uri ~* "^/index\.php(/|\?|$)") {
    rewrite ^/index\.php/?(.*)$ /$1 permanent;
}
rewrite ^/(.+)/$ /$1 permanent;   # trailing slash (check it does not hit real folders)
server_tokens off;
```
- `SERVER`: `APP_URL=https://bhaiyahousing.com`
- `CODE`: in [AppServiceProvider.php](app/Providers/AppServiceProvider.php) call `URL::forceRootUrl(config('app.url'))` and `URL::forceScheme('https')` in production, so canonicals never use the request host.
- Test after deploy: login, forms and `php artisan` generated links still work.

---

## Phase 1 — Crawling and wrong content (week 1)

### 1.1 [x] Server-render the project list — Critical (code done, not deployed; alt with location and area-text links still open)
[projects.blade.php](resources/views/frontend/projects.blade.php) builds all cards in JavaScript from `ALL_PROJECTS`.
- `CODE`: output all cards with Blade `@foreach` and real `<a href>`, with `data-status`, `data-type`, `data-location`, `data-soldout`. JavaScript only shows/hides them (keep filters and Load More).
- Images: `loading="lazy"`, `width`/`height`, alt = "Name – Location".
- Link the project names in the area text on this page (this text may be admin content: `meta_info` → `projects`).

### 1.2 [ ] Server-render News & Events and link it — High (server rendering done, not deployed; menu links open)
- `CODE`: same change in [event.blade.php](resources/views/frontend/event.blade.php); show "No Data Found" only when the list is empty.
- `CODE`: un-comment the News & Events links in [header.blade.php](resources/views/partials/header.blade.php) and [footer.blade.php](resources/views/partials/footer.blade.php) (2 places). Confirm with the team first, since someone hid them on purpose.

### 1.3 [ ] Home page project links — High
- `CODE`: in [index.blade.php](resources/views/frontend/index.blade.php) give every featured project thumbnail a real link, and add "View all projects" → `/projects`.

### 1.4 [ ] Fix wrong content — Critical / High
| Item | Action | Type |
|---|---|---|
| Career: Sales Executive shows Project Manager text | Write the real job summary, responsibilities, qualifications (use H2/H3) | ADMIN + TEAM |
| Sheuly's Garden: size, bedrooms, road no., status conflict | Confirm facts, then fix body, At a glance, title, description | TEAM → ADMIN |
| Anwar's Sunshine: sizes identical to Sheuly's Garden | Verify | TEAM → ADMIN |
| Urbanshore: 2,148 vs 2,128 sq. ft. | Confirm one figure | TEAM → ADMIN |
| Delphinium: 1,345–1,640 vs 1345–1500 | Confirm | TEAM → ADMIN |
| Reflection 12: "upcoming" vs "Ongoing", no full address | Confirm | TEAM → ADMIN |
| Bhaiya Olivia: "ready" vs "Ongoing", 3-4 vs 4 bed | Confirm | TEAM → ADMIN |
| Southern Centre: "Rajarbag", "Buy a Apartment", type | Fix spelling, set Residential & Commercial | ADMIN |
| Empty news article (Latest Project Completion) | Write 300–600 words, or unpublish until ready | TEAM → ADMIN |

---

## Phase 2 — Mobile speed (weeks 1–2)

### 2.1 [ ] Videos — Critical / High (lazy loading done, not deployed; compression and posters open)
- `CODE` [index.blade.php](resources/views/frontend/index.blade.php): `lazyHeroVideo` and `heroVideo` use `autoplay` with a direct `src`. Add a `poster`, move the URL to `data-src`, remove `autoplay`, and start with IntersectionObserver. Skip on screens under 768 px and on data-saver. The loader in [scripts.blade.php](resources/views/partials/scripts.blade.php) already handles `source[data-src]`.
- Compress videos to under 800 KB. `public/videos` also has an 84 MB file (`177951167071444.mp4`): check where it is used.
- `heroVideoSource` falls back to a `.webp` file as `video/mp4`: fix the fallback.

### 2.2 [ ] LCP image — Critical (logo preload removed; rest open)
- Check the LCP element in PageSpeed Insights first.
- `CODE`: the home hero image fades/zooms in and the headline starts at `opacity-0`; remove the delay on mobile if either is the LCP element.
- Remove the logo preload with `fetchpriority="high"` in [front.blade.php](resources/views/layouts/front.blade.php) so it does not compete with the hero.

### 2.3 [x] Move the preload tag inside `<head>` — High (code done, not deployed)
Lines 2–4 of [index.blade.php](resources/views/frontend/index.blade.php) print `<link rel="preload">` before `<!DOCTYPE html>` (confirmed live). Wrap it in `@push('styles')`.

### 2.4 [ ] Fix the 3 missing fonts — High
[app.css](resources/css/app.css) points to `../../public/fonts/*.woff2`. `public/fonts` is missing locally, and the live CSS still has the unresolved path (404). Local copies are saved in `storage/app/font-backup/` (hashed names).
- `CODE`: restore the 3 files into `public/fonts/` (copy and rename), use `url('/fonts/...')`, **commit them**, rebuild.

### 2.5 [ ] Compression and HTTP/2 — High / Medium (gzip done on server; HTTP/2 open)
Live CSS has no `Content-Encoding` and is served over HTTP/1.1.
- `SERVER`:
```nginx
http2 on;
gzip on;
gzip_vary on;
gzip_types text/css application/javascript application/json image/svg+xml application/xml;
location /build/ { expires 1y; add_header Cache-Control "public, immutable"; }
```

### 2.6 [ ] Images — High / Medium (upload conversion and `php artisan images:optimize` done; not yet run on live: dry run first, then `--apply`; undo with `--restore=<backup file>`)
- `CODE`: convert to WebP and resize on upload in `uploadImage()` ([ContentController.php](app/Http/Controllers/ContentController.php)), max width about 1600 px. Needs GD or Imagick on the server.
- `CODE`: one-off artisan command to convert existing images and update `img_path` / `img_paths` (back up the DB and `public/images` first).
- Priority: Reflection 12 and 14 PNGs (670 KB–1.1 MB), About page SVG (593 KB), event gallery JPGs, Park Oasis.
- `uploadVideo()` keeps the original file name, so same names overwrite each other: make names unique.

### 2.7 [ ] JavaScript and CSS — High / Medium (lazy reCAPTCHA and code splitting done; large background images recompressed; deploy needs `npm run build`)
- `CODE`: load reCAPTCHA only on first form focus or popup open ([floating.blade.php](resources/views/partials/floating.blade.php), [recaptcha-form-helper.blade.php](resources/views/partials/recaptcha-form-helper.blade.php)). Test all forms afterwards: `contact.inquiry` requires the token.
- `CODE`: code-split [app.js](resources/js/app.js): load GSAP, Swiper, GLightbox only where used.
- `CODE`: add `defer` to `main.js`; check whether it is still needed (it repeats menu functions in `app.js`).

### 2.8 [x] Inquiry popup on mobile — High (auto-open removed below 1024 px; deploy pending)
It opens 900 ms after load ([floating.blade.php](resources/views/partials/floating.blade.php), `setTimeout(openInquiryCard, 900)`).
- `CODE`: no auto-open under 1024 px; or show a small bottom bar after 30 s / 50% scroll. This may reduce leads, so get the team's agreement.

---

## Phase 3 — On-page SEO and technical clean-up (weeks 2–3)

### 3.1 [~] [meta.blade.php](resources/views/partials/meta.blade.php) — one pass
- **Done:** `&amp;amp;`, `&nbsp;`, line breaks and the schema street address are now cleaned.
- **Done:** brand added to titles without an admin Meta Title, new listing-page titles, short breadcrumbs with the section level, page-level JSON-LD.
- Cut descriptions at a word boundary.
- Brand suffix: append "| Bhaiya Housing" when a title lacks it.
- Update `$pageDefaults` with the new titles and descriptions (table below).
- Default share image: 1200×630 JPG instead of the SVG logo; fall back to it when `asset($page->img_path)` is empty.
- Organization schema: clean `streetAddress`, add the correct `postalCode` (the report says 1000; confirm it against the Banani address), `foundingDate` 2011 (1972 on `parentOrganization`). Fix the fallback text "Building dreams since 1972".
- Breadcrumbs: Home > Section > Page, with the short name.
- Add `@stack('schema')` for page-level JSON-LD.

### 3.2 [x] Structured data — High
- **Done** in [Seo.php](app/Support/Seo.php). Still to do after deploy: check pages in the Rich Results Test. Fix the Sales Executive job text in admin, because JobPosting repeats it.
`CODE`: `ApartmentComplex` (project), `BlogPosting` (blog), `NewsArticle` / `Event` (news, event), `JobPosting` (career), `LocalBusiness` (office locations). Validate with Rich Results Test. Only output fields that have real data.

### 3.3 [~] Headings
- **Done:** news/event pages have one H1, `<h1>` inside project, news and event bodies prints as `<h2>` with the same look, blog list titles are H2. No visible text was added. Home, projects, about and event-list headings are unchanged.
| Page | Change | File |
|---|---|---|
| Home | Keyword H1 (keep slogan as styled text) | index |
| Home | "Building dreams for decades" block repeated 3×: render once with responsive CSS | index |
| Projects | "Our Apartment Projects in Dhaka & Cumilla" | projects |
| News/Event detail | Banner line becomes `<p>`; title is the only H1 | news-event-detail |
| Project pages | H1 "Name: Apartments in Area"; convert `<h1>` inside body fields to `<h2>` (fixes Sheuly's, Rich Ville, Velvet Vista, Kazi Kuthi) | projects-show |
| Copyright page | Intro paragraph H1 → `<p>` | ADMIN |
| About, Event list | New H1; 80–150 word intro on Event | about, event |
| Blog list | Post titles H2 | blogs |

### 3.4 [~] Images, alt text and empty `src`
- **Done:** alt texts in the templates (decorative images now `alt=""`). Still to do: empty `src` images, logo titles in admin.
- Home: generic alts ("grid image", "right side iamge", "stone"); do not render `<img>` when `$extraImages[n]` is empty.
- Project pages: slider and lightbox `<img src="">` (6 per page): print the first images server-side or create them in JS. Replace "Gallery 1/2" alts; `alt=""` for decorative stones.
- Concerns: about 60 logos with alt "Brand": use the logo `title` (`CODE`), then fill titles (`ADMIN`). Add width/height and lazy loading.
- About: strip HTML from the hero alt. Event gallery: "Event name – photo n".

### 3.5 [ ] Sitemap, robots, errors, indexing
- `CODE` [WebController.php](app/Http/Controllers/WebController.php) `sitemap()`: `/office-locations` **added**; still to do: add `lastmod` to static pages, skip content types without a public page.
- **Done** `CODE` [robots.txt](public/robots.txt): add `Sitemap: https://bhaiyahousing.com/sitemap.xml`.
- `CODE` login and password pages: `noindex,nofollow` **done**; still to do: replace the "Laravel" title (also `APP_NAME` on live).
- `CODE`: create `resources/views/errors/404.blade.php` with header, footer and links.
- Optional: `public/llms.txt`.

### 3.6 [ ] Security headers — Medium / Low
`SERVER` (after 0.3 works): HSTS, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`; CSP in report-only mode first.

### 3.7 [ ] Accessibility and tracking
- Popup phone field `type="number"` → `type="tel"` with `autocomplete="tel"` (also update the reset selector in the same script). Label all contact and career form fields.
- Improve contrast; descriptive link text instead of "View Project" / "Learn More".
- Search Console: verify domain property, submit sitemap. GA4 key events: form submit, call, WhatsApp.

### 3.8 [ ] New titles and descriptions
Where to edit: project, blog, event, job and policy pages → `ADMIN` (meta title / description fields). Listing pages → `ADMIN` `meta_info` if set, otherwise `$pageDefaults`.

| Page | New title |
|---|---|
| Home | Bhaiya Housing \| Real Estate Developer in Dhaka, Bangladesh |
| About | About Bhaiya Housing \| Real Estate Developer Since 2011 |
| Projects | Apartments for Sale in Dhaka \| Bhaiya Housing Projects |
| Career | Career at Bhaiya Housing \| Real Estate Jobs in Dhaka |
| Sales Executive | Sales Executive Job in Dhaka \| Bhaiya Housing Career |
| Site Engineer | Site Engineer Job in Dhaka \| Bhaiya Housing Career |
| Blog | Real Estate Blog Bangladesh: Apartment Guides \| Bhaiya Housing |
| Landowner | Landowner Joint Venture in Dhaka \| Bhaiya Housing |
| Reflection 14 | The Reflection 14 \| 4 Bed Apartments in Jolshiri Abashon |
| Delphinium | Delphinium Kalyanpur \| 3-4 Bed Flats by Bhaiya Housing |
| Anwar's Sunshine | Anwar's Sunshine \| Ready 2-3 Bed Flats in Sukrabad |
| Sheuly's Garden | Sheuly's Garden \| Apartments in Jolshiri Abashon |

The full list with all descriptions is in the report's **On-Page SEO** sheet. Confirm sizes and status before publishing.

---

## Phase 4 — Content and off-page (month 1 onwards)

- [ ] **Thin project pages** (Gulf Panorama, Momin's Magnolia, Delphinium, Reflection 12, Chandrokatha, Evening Lights, Faruk Heights, Ahmed Tower, Anwar's Sunshine): 500–800 unique words each. `TEAM` + `ADMIN`
- [ ] **Project template** (all 19): spec table, floor plan, map, brochure download, FAQ, related projects in the same area. `CODE` + `ADMIN`. Bug found in [projects-show.blade.php](resources/views/frontend/projects-show.blade.php): the Location section checks `$project->map_url`, but the admin saves the map in `extra['map_url']`, so the map does not appear. Fix the condition early.
- [ ] **Blog**: 2–4 posts a month (area guides, buying process, registration cost, home loan, joint venture), each linked to projects. Add author and updated date. Fix the two existing posts (subheadings, `.jfif` names, relative links).
- [ ] **Landowner page**: 400–600 words and FAQs. **Customer contact**: map, hours, buying steps, FAQs.
- [ ] **Event pages**: recap past fairs.
- [ ] **Area landing pages**: Bashundhara, Jolshiri Abashon, Uttara, Badda.
- [ ] **Trust**: company vs group timeline, REHAB / RAJUK, handover count (only if true).
- [ ] **Local SEO**: phone, hours, map per office; Google Business Profile with identical name, address, phone.
- [ ] **Off-page**: review backlinks and rankings; citations in property portals and directories.
- [ ] Rename misspelled image files (`gulf-panaroma`, `cumaila`) with 301 redirects.

---

## Information needed from the team
1. Correct facts for Sheuly's Garden, Anwar's Sunshine, Urbanshore, Delphinium, Reflection 12, Olivia.
2. Real Sales Executive job description.
3. Content for the empty news article.
4. OK to show News & Events in the menu?
5. OK to stop the popup auto-opening on mobile?
6. Live server access (nginx, `.env`).
7. Project content: floor plans, brochures, map links, photos.

## After each deploy
```bash
npm run build
php artisan optimize:clear && php artisan config:cache
```
- [ ] `/register` returns 404
- [ ] `www` and `/index.php/about` return 301
- [ ] "View source" on `/projects` shows all project links
- [ ] All forms submit (popup, customer, landowner, job application)
- [ ] PageSpeed mobile for Home and one project page; Rich Results Test
- [ ] Resubmit sitemap in Search Console

## Not covered by the audit
Search Console data, real-user Core Web Vitals, backlinks, keyword rankings and search volumes.

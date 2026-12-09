{{-- Custom share buttons: share current page on FB / X / WhatsApp,
     copy link, and YouTube channel link when a YouTube social exists. --}}
@php
    $shareUrl = url()->current();
    $shareTitle = $shareTitle ?? ($setting->title ?? 'Bhaiya Housing');
    $youtubeSocial = isset($socials) ? $socials->first(fn ($s) => str_contains(strtolower($s->title ?? $s->name ?? ''), 'youtube')) : null;
    $shareBtn = 'inline-flex items-center justify-center w-10 h-10 rounded-full border border-gray-200 bg-gray-50 text-gray-700 hover:bg-[#C0A46F] hover:border-[#C0A46F] hover:text-white transition-colors [&_svg]:w-[18px] [&_svg]:h-[18px] [&_svg]:block';
@endphp
<div class="flex items-center gap-2" aria-label="Share this page">
    <span class="text-sm font-medium text-gray-500 mr-1">Share:</span>
    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}" target="_blank" rel="noopener"
        aria-label="Share on Facebook" title="Share on Facebook" class="{{ $shareBtn }}">
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
    </a>
    <a href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($shareTitle) }}" target="_blank" rel="noopener"
        aria-label="Share on X" title="Share on X" class="{{ $shareBtn }}">
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.9 2H22l-6.77 7.74L23.2 22h-6.24l-4.89-6.4L6.47 22H3.34l7.24-8.28L2.8 2h6.4l4.42 5.85L18.9 2zm-1.1 18.1h1.73L7.28 3.8H5.42L17.8 20.1z"/></svg>
    </a>
    <a href="https://wa.me/?text={{ urlencode($shareTitle . ' ' . $shareUrl) }}" target="_blank" rel="noopener"
        aria-label="Share on WhatsApp" title="Share on WhatsApp" class="{{ $shareBtn }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12c0 1.85.5 3.57 1.37 5.06L2 22l4.94-1.37A9.96 9.96 0 0012 22c5.52 0 10-4.48 10-10S17.52 2 12 2z"/><path d="M17 15.17c0 .18-.04.37-.13.55-.12.23-.28.44-.5.62-.32.27-.67.4-1.04.4-.51 0-1.06-.12-1.63-.37a12.1 12.1 0 01-1.72-.99 12.6 12.6 0 01-3.04-3.04c-.42-.57-.75-1.14-.99-1.72-.25-.57-.37-1.12-.37-1.63 0-.36.13-.71.4-1.04.27-.32.58-.48.92-.48.13 0 .26.03.38.08.13.06.24.15.33.28l1.16 1.64c.09.13.15.24.19.35.04.1.07.2.07.3 0 .12-.04.24-.11.36-.07.12-.16.24-.28.36l-.38.4c-.06.06-.08.12-.08.2 0 .08.02.15.05.22.09.17.25.39.47.64.39.45.81.87 1.26 1.26.25.22.47.37.64.46.07.03.14.05.22.05.09 0 .15-.03.21-.09l.38-.38c.13-.13.25-.22.36-.28.12-.07.23-.1.36-.1.1 0 .2.02.31.07l1.66 1.18c.13.09.22.2.28.32.05.12.08.25.08.38z"/></svg>
    </a>
    @if ($youtubeSocial?->url)
        <a href="{{ $youtubeSocial->url }}" target="_blank" rel="noopener"
            aria-label="Bhaiya Housing on YouTube" title="Bhaiya Housing on YouTube" class="{{ $shareBtn }}">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22.54 6.42a2.78 2.78 0 00-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 00-1.95 1.96A29 29 0 001 12a29 29 0 00.46 5.58 2.78 2.78 0 001.95 1.96C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 001.95-1.96A29 29 0 0023 12a29 29 0 00-.46-5.58z"/><polygon points="9.75 15.02 15.5 12 9.75 8.98" fill="#fff"/></svg>
        </a>
    @endif
    <button type="button" aria-label="Copy link" title="Copy link" class="{{ $shareBtn }} cursor-pointer"
        onclick="navigator.clipboard && navigator.clipboard.writeText(@js($shareUrl)).then(() => { this.title = 'Link copied'; this.setAttribute('aria-label', 'Link copied'); });">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/></svg>
    </button>
</div>

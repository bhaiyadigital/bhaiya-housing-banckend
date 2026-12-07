@extends('layouts.front')

@section('meta')
    <title>Page Not Found | Bhaiya Housing Ltd.</title>
    <meta name="robots" content="noindex, follow">
@endsection

{{-- A wrong URL does not start a session, so the enquiry form could not be submitted from here --}}
@section('withoutInquiry', '1')

@push('styles')
    {{-- plain CSS, so this page does not depend on a new asset build --}}
    <style>
        .nf-hero { position: relative; z-index: 10; background: #1B281F radial-gradient(ellipse at 70% 40%, rgba(45, 74, 51, .55), transparent 70%); color: #fff; padding: 160px 24px 96px; min-height: 80vh; display: flex; align-items: center; justify-content: center; text-align: center; }
        .nf-box { max-width: 760px; }
        .nf-code { font-size: clamp(80px, 16vw, 180px); line-height: 1; font-weight: 300; margin: 0; opacity: .9; }
        .nf-title { font-size: clamp(28px, 4vw, 48px); line-height: 1.25; font-weight: 300; margin: 12px 0 16px; }
        .nf-text { font-size: 17px; line-height: 1.7; opacity: .8; margin: 0 0 36px; }
        .nf-links { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; list-style: none; padding: 0; margin: 0; }
        .nf-links a { display: inline-block; padding: 11px 24px; border: 1px solid rgba(255, 255, 255, .45); font-size: 14px; letter-spacing: .02em; transition: background .3s ease, color .3s ease; }
        .nf-links a:hover, .nf-links a:focus-visible { background: #fff; color: #1B281F; }
        .nf-links a.nf-main { background: #fff; border-color: #fff; color: #1B281F; }
        .nf-links a.nf-main:hover { background: transparent; color: #fff; }
    </style>
@endpush

@section('content')
    <section class="nf-hero">
        <div class="nf-box">
            <p class="nf-code font-migra-italic" aria-hidden="true">404</p>
            <h1 class="nf-title">Page not found</h1>
            <p class="nf-text">The page you are looking for may have been moved, renamed or removed.<br>
                Please choose one of the links below.</p>
            <ul class="nf-links">
                <li><a class="nf-main" href="{{ url('/') }}">Back to Home</a></li>
                <li><a href="{{ url('/projects') }}">Our Projects</a></li>
                <li><a href="{{ url('/about') }}">About Us</a></li>
                <li><a href="{{ url('/career') }}">Career</a></li>
                <li><a href="{{ url('/customer-contact') }}">Contact as Customer</a></li>
                <li><a href="{{ url('/landowner-contact') }}">Contact as Landowner</a></li>
            </ul>
        </div>
    </section>
@endsection

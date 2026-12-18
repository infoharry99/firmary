@extends('layouts.app')

@section('title', 'How It Works — Firmery')
@section('meta_description', 'See how Firmery\'s four-stage Practice Automation Audit works: Book & Pay, 90-Minute Structured Interview, 3–4 Page PDF Report in 5 working days, and 30-Minute Walkthrough.')

@push('schema')
@php
    $howSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'HowTo',
                'name' => 'How the Firmery Practice Automation Audit Works',
                'description' => 'Four-stage structured workflow assessment for UK accountancy practices.',
                'step' => [
                    ['@type' => 'HowToStep', 'position' => 1, 'name' => 'Book & Pay', 'text' => 'Select Starter, Pro, or Scale tier, receive an invoice, and pay prior to scheduling.'],
                    ['@type' => 'HowToStep', 'position' => 2, 'name' => 'Interview', 'text' => '90-minute structured video interview with managing partner and operations lead.'],
                    ['@type' => 'HowToStep', 'position' => 3, 'name' => 'Deliverable', 'text' => 'Receive your 3–4 page written PDF audit report within five working days.'],
                    ['@type' => 'HowToStep', 'position' => 4, 'name' => 'Walkthrough', 'text' => '30-minute video or phone call to review findings and discuss next steps.'],
                ],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'How It Works', 'item' => route('how-it-works')],
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($howSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <section class="bg-surface border-b border-outline py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 flex flex-col gap-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-muted">
                <a href="{{ route('home') }}" class="hover:text-on-surface font-body text-body-sm">Home</a>
                <span class="font-body text-body-sm">/</span>
                <span class="font-body text-body-sm text-on-surface">How It Works</span>
            </nav>
            <span class="font-body text-label-sm uppercase text-rust-action">Four-Stage Process</span>
            <h1 class="font-headline text-display-xl-mobile lg:text-display-xl text-on-surface max-w-4xl text-balance">A Clear Process. Practical Recommendations. No Pressure.</h1>
            <p class="font-body text-body-md lg:text-body-lg text-muted max-w-prose">From selecting your audit tier to walking through your written report, every stage is structured around your practice's schedule.</p>
        </div>
    </section>

    <!-- TIMELINE -->
    <section class="bg-surface-secondary border-b border-outline py-14 lg:py-20">
        <div class="max-w-5xl mx-auto px-5 lg:px-6 flex flex-col gap-6">
            <article class="bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                <div class="lg:col-span-4 flex flex-col gap-2">
                    <span class="font-mono text-mono-sm text-rust-action">STEP 01</span>
                    <h2 class="font-headline text-headline-md text-on-surface-elevated">Book &amp; Pay</h2>
                </div>
                <ul class="lg:col-span-8 flex flex-col gap-2.5">
                    <li class="flex items-start sm:items-center gap-3"><span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">check_circle</span><span class="font-body text-body-md text-on-surface-elevated">Select the appropriate audit tier (Starter, Pro, or Scale)</span></li>
                    <li class="flex items-start sm:items-center gap-3"><span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">check_circle</span><span class="font-body text-body-md text-on-surface-elevated">Receive your invoice directly from Firmery</span></li>
                    <li class="flex items-start sm:items-center gap-3"><span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">check_circle</span><span class="font-body text-body-md text-on-surface-elevated">Pay by bank transfer or GoCardless Direct Debit</span></li>
                    <li class="flex items-start sm:items-center gap-3"><span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">check_circle</span><span class="font-body text-body-md text-on-surface-elevated">Your 90-minute interview is scheduled immediately after payment</span></li>
                </ul>
            </article>

            <article class="bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                <div class="lg:col-span-4 flex flex-col gap-2">
                    <span class="font-mono text-mono-sm text-rust-action">STEP 02</span>
                    <h2 class="font-headline text-headline-md text-on-surface-elevated">Interview</h2>
                </div>
                <ul class="lg:col-span-8 flex flex-col gap-2.5">
                    <li class="flex items-start sm:items-center gap-3"><span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">check_circle</span><span class="font-body text-body-md text-on-surface-elevated">90-minute structured video interview</span></li>
                    <li class="flex items-start sm:items-center gap-3"><span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">check_circle</span><span class="font-body text-body-md text-on-surface-elevated">Discuss current workflows with managing partner and operations lead</span></li>
                    <li class="flex items-start sm:items-center gap-3"><span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">check_circle</span><span class="font-body text-body-md text-on-surface-elevated">Understand operational processes without handing over system credentials</span></li>
                    <li class="flex items-start sm:items-center gap-3"><span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">check_circle</span><span class="font-body text-body-md text-on-surface-elevated">Map where administrative time is spent each month</span></li>
                </ul>
            </article>

            <article class="bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                <div class="lg:col-span-4 flex flex-col gap-2">
                    <span class="font-mono text-mono-sm text-rust-action">STEP 03</span>
                    <h2 class="font-headline text-headline-md text-on-surface-elevated">Deliverable</h2>
                </div>
                <ul class="lg:col-span-8 flex flex-col gap-2.5">
                    <li class="flex items-start sm:items-center gap-3"><span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">check_circle</span><span class="font-body text-body-md text-on-surface-elevated">3–4 page written PDF report</span></li>
                    <li class="flex items-start sm:items-center gap-3"><span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">check_circle</span><span class="font-body text-body-md text-on-surface-elevated">Delivered within five working days of the interview</span></li>
                    <li class="flex items-start sm:items-center gap-3"><span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">check_circle</span><span class="font-body text-body-md text-on-surface-elevated">Includes top three ranked automation opportunities</span></li>
                    <li class="flex items-start sm:items-center gap-3"><span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">check_circle</span><span class="font-body text-body-md text-on-surface-elevated">Includes tier recommendation and 30-day credit details</span></li>
                </ul>
            </article>

            <article class="bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                <div class="lg:col-span-4 flex flex-col gap-2">
                    <span class="font-mono text-mono-sm text-rust-action">STEP 04</span>
                    <h2 class="font-headline text-headline-md text-on-surface-elevated">Walkthrough</h2>
                </div>
                <ul class="lg:col-span-8 flex flex-col gap-2.5">
                    <li class="flex items-start sm:items-center gap-3"><span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">check_circle</span><span class="font-body text-body-md text-on-surface-elevated">30-minute video or phone call</span></li>
                    <li class="flex items-start sm:items-center gap-3"><span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">check_circle</span><span class="font-body text-body-md text-on-surface-elevated">Discuss findings and answer partner questions</span></li>
                    <li class="flex items-start sm:items-center gap-3"><span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">check_circle</span><span class="font-body text-body-md text-on-surface-elevated">Review potential next steps—report updated if new opportunities emerge</span></li>
                    <li class="flex items-start sm:items-center gap-3"><span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">check_circle</span><span class="font-body text-body-md text-on-surface-elevated">No pressure to proceed with implementation or sign a retainer</span></li>
                </ul>
            </article>
        </div>
    </section>

    <!-- OPTIONAL DISCOVERY CALL -->
    <section class="bg-primary text-on-primary py-14 lg:py-20">
        <div class="max-w-4xl mx-auto px-5 lg:px-6 text-center flex flex-col items-center gap-6">
            <span class="font-body text-label-sm uppercase text-accent-gold">Optional First Step</span>
            <h2 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-primary">Prefer to Speak First?</h2>
            <p class="font-body text-body-lg text-surface-secondary max-w-prose">Before purchasing an audit, you can book a free 20-minute Discovery Call to discuss your practice structure and confirm whether the audit is the right fit.</p>
            <div class="flex flex-col sm:flex-row flex-wrap items-center justify-center gap-4 pt-2 w-full sm:w-auto">
                <a href="{{ route('pricing') }}" class="inline-flex w-full sm:w-auto items-center justify-center px-6 py-3.5 rounded-DEFAULT bg-rust-action text-on-rust-action hover:bg-accent-rust transition-colors duration-state-change"><span class="font-body text-label-lg">View Audit Pricing</span></a>
                <a href="{{ route('discovery-call') }}" class="inline-flex w-full sm:w-auto items-center justify-center px-6 py-3.5 rounded-DEFAULT bg-navy-tint text-on-primary border border-accent-gold hover:bg-primary transition-colors duration-state-change"><span class="font-body text-label-lg">Book Free 20-Minute Discovery Call</span></a>
            </div>
        </div>
    </section>
@endsection

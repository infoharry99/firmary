@extends('layouts.app')

@section('title', 'About Firmery — Business Automation Consultancy')
@section('meta_description', 'Firmery (Azeem Automations Ltd.) is a specialist UK business automation consultancy for accountancy practices, using an audit-first methodology.')
@section('og_image', asset('images/workflow-review.jpg'))

@push('schema')
@php
    $aboutSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'AboutPage',
                'name' => 'About Firmery',
                'url' => route('about'),
                'mainEntity' => ['@id' => url('/') . '#organization'],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'About Firmery', 'item' => route('about')],
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($aboutSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <!-- HERO -->
    <section class="bg-surface border-b border-outline py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 flex flex-col gap-8">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-muted">
                <a href="{{ route('home') }}" class="hover:text-on-surface font-body text-body-sm">Home</a>
                <span class="font-body text-body-sm">/</span>
                <span class="font-body text-body-sm text-on-surface">About Firmery</span>
            </nav>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-7 flex flex-col gap-5">
                    <span class="font-body text-label-sm uppercase text-rust-action">About Firmery · Azeem Automations Ltd.</span>
                    <h1 class="font-headline text-display-xl-mobile lg:text-display-xl text-on-surface text-balance">Better Systems Start With Understanding Your Workflows.</h1>
                    <p class="font-body text-body-md lg:text-body-lg text-muted max-w-prose text-pretty">Firmery is a specialist business automation consultancy focused on helping UK accountancy practices identify where team time is lost and which operational improvements merit investment.</p>
                </div>
                <div class="lg:col-span-5">
                    <div class="bg-surface-elevated border border-outline rounded-lg overflow-hidden">
                        <img src="{{ asset('images/workflow-review.jpg') }}" alt="Firmery consultancy workflow review session" width="1200" height="800" loading="eager" decoding="async" class="w-full h-64 object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- WHO WE ARE & OUR APPROACH -->
    <section class="bg-surface-secondary border-b border-outline py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            <article class="lg:col-span-6 bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 flex flex-col gap-4 h-full">
                <span class="font-body text-label-sm uppercase text-rust-action">Who We Are</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface-elevated">Specialist Business Automation Consulting</h2>
                <p class="font-body text-body-md text-muted">Firmery (operated by Azeem Automations Ltd.) is not a generic software development agency, IT outsourcing provider, or general digital marketing firm. We work specifically as a business automation consultancy for UK accountancy practices.</p>
                <p class="font-body text-body-md text-muted">Our role is to diagnose operational bottlenecks, estimate where administrative hours are leaking, and deliver practical, written recommendations before any build work begins.</p>
            </article>

            <article class="lg:col-span-6 bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 flex flex-col gap-4 h-full">
                <span class="font-body text-label-sm uppercase text-rust-action">Our Approach</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface-elevated">An Audit-First Methodology</h2>
                <p class="font-body text-body-md text-muted">Most automation projects underperform when firms purchase tools before mapping how work actually happens. Firmery starts with a paid, structured Practice Automation Audit.</p>
                <p class="font-body text-body-md text-muted">By interviewing your managing partner and operations lead first, we ensure every recommendation is grounded in your team's real daily workflows—not assumptions.</p>
            </article>
        </div>
    </section>

    <!-- WHY WORKFLOW UNDERSTANDING MATTERS -->
    <section class="bg-surface border-b border-outline py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-5">
                <span class="font-body text-label-sm uppercase text-rust-action">Before You Automate</span>
                <h2 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface mt-2">Why Workflow Understanding Matters</h2>
            </div>
            <div class="lg:col-span-7 flex flex-col gap-4">
                <p class="font-body text-body-lg text-on-surface">Automating an unclear or fragmented process rarely saves time—it simply moves friction elsewhere.</p>
                <p class="font-body text-body-md text-muted">Understanding existing onboarding, document chasing, deadline tracking, and internal handoffs allows partners to see which tasks genuinely consume team hours, which tools already fit, and where a modest workflow change delivers more value than complex custom software.</p>
            </div>
        </div>
    </section>

    <!-- OUR METHODOLOGY (5 STAGES) -->
    <section class="bg-primary text-on-primary py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 flex flex-col gap-10 lg:gap-12">
            <div class="flex flex-col gap-2">
                <span class="font-body text-label-sm uppercase text-accent-gold">Our Methodology</span>
                <h2 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-primary">Five Disciplined Stages</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
                <div class="border-t border-accent-gold pt-5 flex flex-col gap-2">
                    <span class="font-mono text-mono-sm text-accent-gold">01</span>
                    <h3 class="font-headline text-headline-sm text-on-primary">Understand</h3>
                    <p class="font-body text-body-sm text-surface-secondary">Conduct a 90-minute structured interview across core practice operations.</p>
                </div>
                <div class="border-t border-accent-gold pt-5 flex flex-col gap-2">
                    <span class="font-mono text-mono-sm text-accent-gold">02</span>
                    <h3 class="font-headline text-headline-sm text-on-primary">Analyse</h3>
                    <p class="font-body text-body-sm text-surface-secondary">Estimate monthly hours spent and pinpoint where administrative time is leaking.</p>
                </div>
                <div class="border-t border-accent-gold pt-5 flex flex-col gap-2">
                    <span class="font-mono text-mono-sm text-accent-gold">03</span>
                    <h3 class="font-headline text-headline-sm text-on-primary">Prioritise</h3>
                    <p class="font-body text-body-sm text-surface-secondary">Rank the top three automation opportunities by impact, complexity, and tool fit.</p>
                </div>
                <div class="border-t border-accent-gold pt-5 flex flex-col gap-2">
                    <span class="font-mono text-mono-sm text-accent-gold">04</span>
                    <h3 class="font-headline text-headline-sm text-on-primary">Recommend</h3>
                    <p class="font-body text-body-sm text-surface-secondary">Deliver a 3–4 page written PDF report within five working days.</p>
                </div>
                <div class="border-t border-accent-gold pt-5 flex flex-col gap-2">
                    <span class="font-mono text-mono-sm text-accent-gold">05</span>
                    <h3 class="font-headline text-headline-sm text-on-primary">Discuss</h3>
                    <p class="font-body text-body-sm text-surface-secondary">Hold a 30-minute walkthrough call to review findings and answer questions.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- WHO WE WORK WITH & PHILOSOPHY -->
    <section class="bg-surface border-b border-outline py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            <div class="lg:col-span-6 bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 flex flex-col gap-4 h-full">
                <span class="font-body text-label-sm uppercase text-rust-action">Who We Work With</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface-elevated">UK Accountancy Practices</h2>
                <p class="font-body text-body-md text-muted">We focus exclusively on UK accountancy practices—from 1–2 person firms (Starter) and 3–10 staff practices (Pro) to larger 11+ staff practices (Scale)—where recurring compliance cycles create predictable administrative pressure.</p>
            </div>
            <div class="lg:col-span-6 bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 flex flex-col gap-4 h-full">
                <span class="font-body text-label-sm uppercase text-rust-action">Our Philosophy</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface-elevated">Practicality, Transparency &amp; Informed Decisions</h2>
                <p class="font-body text-body-md text-muted">We publish transparent tier pricing, never guarantee unrealistic savings, and never require a mandatory long-term retainer. Our goal is to equip practice leaders with clear written evidence so they can decide their next step with confidence.</p>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="bg-surface-secondary py-14 lg:py-20">
        <div class="max-w-4xl mx-auto px-5 lg:px-6 text-center flex flex-col items-center gap-6">
            <h2 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface-secondary">Discuss Your Practice Workflows</h2>
            <p class="font-body text-body-lg text-muted max-w-prose">Book a free 20-minute Discovery Call to explore whether the Practice Automation Audit is right for your firm.</p>
            <a href="{{ route('discovery-call') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-navy-tint transition-colors duration-state-change">
                <span class="font-body text-label-lg">Book a Discovery Call</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </section>
@endsection

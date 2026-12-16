@extends('layouts.app')

@section('title', 'Pricing — Firmery')
@section('meta_description', 'Transparent tier-based pricing for Firmery Practice Automation Audits: Starter (£997, 1–2 staff), Pro (£1,497, 3–10 staff), and Scale (£1,997, 11+ staff). Save 10% upfront or pay in 3 instalments.')

@push('schema')
@php
    $pricingSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'OfferCatalog',
                'name' => 'Practice Automation Audit Pricing Tiers',
                'itemListElement' => [
                    ['@type' => 'Offer', 'name' => 'Starter Tier (1–2 staff)', 'price' => '997', 'priceCurrency' => 'GBP', 'description' => 'Standard £997, or £897 upfront (10% discount), or 3 instalments.'],
                    ['@type' => 'Offer', 'name' => 'Pro Tier (3–10 staff)', 'price' => '1497', 'priceCurrency' => 'GBP', 'description' => 'Standard £1,497, or £1,347 upfront (10% discount), or 3 instalments.'],
                    ['@type' => 'Offer', 'name' => 'Scale Tier (11+ staff)', 'price' => '1997', 'priceCurrency' => 'GBP', 'description' => 'Standard £1,997, or £1,797 upfront (10% discount), or 3 instalments.'],
                ],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Pricing', 'item' => route('pricing')],
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($pricingSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <section class="bg-surface border-b border-outline py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 flex flex-col gap-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-muted">
                <a href="{{ route('home') }}" class="hover:text-on-surface font-body text-body-sm">Home</a>
                <span class="font-body text-body-sm">/</span>
                <span class="font-body text-body-sm text-on-surface">Pricing</span>
            </nav>
            <span class="font-body text-label-sm uppercase text-rust-action">Transparent Tier-Based Pricing</span>
            <h1 class="font-headline text-display-xl-mobile lg:text-display-xl text-on-surface text-balance">Practice Automation Audit Pricing</h1>
            <p class="font-body text-body-md lg:text-body-lg text-muted max-w-prose">Tier-priced according to practice headcount. Save 10% when paying upfront, or spread the standard fee across three instalments. Paid prior to the interview via invoice.</p>
        </div>
    </section>

    <!-- THREE TIER CARDS -->
    <section class="bg-surface-secondary border-b border-outline py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">
            <article class="bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 flex flex-col justify-between gap-6 h-full">
                <div class="flex flex-col gap-4">
                    <div class="border-b border-outline pb-5 flex flex-col gap-2">
                        <span class="font-body text-label-sm uppercase text-rust-action">Starter · 1–2 Staff</span>
                        <h2 class="font-headline text-display-lg text-on-surface-elevated tabular-nums">£997</h2>
                        <span class="font-body text-body-sm text-muted">Standard Audit Price</span>
                    </div>
                    <div class="flex flex-col gap-2">
                        <div class="flex justify-between"><span class="text-body-sm text-muted">Upfront (10% discount)</span><span class="text-title-md text-rust-action tabular-nums">£897</span></div>
                        <div class="flex justify-between"><span class="text-body-sm text-muted">3 Instalments</span><span class="text-body-sm text-on-surface tabular-nums">£333 + £332 + £332</span></div>
                    </div>
                </div>
                <a href="{{ route('contact.show', ['tier' => '1-2', 'enquiry' => 'audit']) }}" class="inline-flex w-full items-center justify-center px-6 py-3 rounded-DEFAULT bg-surface text-on-surface border border-primary hover:bg-surface-secondary transition-colors duration-state-change"><span class="font-body text-label-lg">Book &amp; Pay Starter</span></a>
            </article>

            <article class="bg-surface-elevated border-2 border-accent-gold rounded-lg p-6 lg:p-8 flex flex-col justify-between gap-6 h-full">
                <div class="flex flex-col gap-4">
                    <div class="border-b border-outline pb-5 flex flex-col gap-2">
                        <div class="flex items-center justify-between">
                            <span class="font-body text-label-sm uppercase text-rust-action">Pro · 3–10 Staff</span>
                            <span class="font-body text-label-sm uppercase px-2.5 py-1 rounded-sm bg-gold-tint text-on-surface">Popular</span>
                        </div>
                        <h2 class="font-headline text-display-lg text-on-surface-elevated tabular-nums">£1,497</h2>
                        <span class="font-body text-body-sm text-muted">Standard Audit Price</span>
                    </div>
                    <div class="flex flex-col gap-2">
                        <div class="flex justify-between"><span class="text-body-sm text-muted">Upfront (10% discount)</span><span class="text-title-md text-rust-action tabular-nums">£1,347</span></div>
                        <div class="flex justify-between"><span class="text-body-sm text-muted">3 Instalments</span><span class="text-body-sm text-on-surface tabular-nums">£499 + £499 + £499</span></div>
                    </div>
                </div>
                <a href="{{ route('contact.show', ['tier' => '3-10', 'enquiry' => 'audit']) }}" class="inline-flex w-full items-center justify-center px-6 py-3 rounded-DEFAULT bg-primary text-on-primary hover:bg-navy-tint transition-colors duration-state-change"><span class="font-body text-label-lg">Book &amp; Pay Pro</span></a>
            </article>

            <article class="bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 flex flex-col justify-between gap-6 h-full">
                <div class="flex flex-col gap-4">
                    <div class="border-b border-outline pb-5 flex flex-col gap-2">
                        <span class="font-body text-label-sm uppercase text-rust-action">Scale · 11+ Staff</span>
                        <h2 class="font-headline text-display-lg text-on-surface-elevated tabular-nums">£1,997</h2>
                        <span class="font-body text-body-sm text-muted">Standard Audit Price</span>
                    </div>
                    <div class="flex flex-col gap-2">
                        <div class="flex justify-between"><span class="text-body-sm text-muted">Upfront (10% discount)</span><span class="text-title-md text-rust-action tabular-nums">£1,797</span></div>
                        <div class="flex justify-between"><span class="text-body-sm text-muted">3 Instalments</span><span class="text-body-sm text-on-surface tabular-nums">£667 + £665 + £665</span></div>
                    </div>
                </div>
                <a href="{{ route('contact.show', ['tier' => '11+', 'enquiry' => 'audit']) }}" class="inline-flex w-full items-center justify-center px-6 py-3 rounded-DEFAULT bg-surface text-on-surface border border-primary hover:bg-surface-secondary transition-colors duration-state-change"><span class="font-body text-label-lg">Book &amp; Pay Scale</span></a>
            </article>
        </div>
    </section>

    <!-- COMPARISON TABLE & PAYMENT TERMS -->
    <section class="bg-surface border-b border-outline py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 flex flex-col gap-10">
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Full Tier Comparison</h2>
            <div class="bg-surface-elevated border border-outline rounded-lg overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[640px]">
                    <thead>
                        <tr class="bg-surface-secondary border-b border-outline">
                            <th scope="col" class="px-6 py-4"><span class="font-body text-label-sm uppercase text-on-surface-secondary">Feature</span></th>
                            <th scope="col" class="px-6 py-4"><span class="font-body text-label-sm uppercase text-on-surface-secondary">Starter (1–2 staff)</span></th>
                            <th scope="col" class="px-6 py-4"><span class="font-body text-label-sm uppercase text-rust-action">Pro (3–10 staff) · Popular</span></th>
                            <th scope="col" class="px-6 py-4"><span class="font-body text-label-sm uppercase text-on-surface-secondary">Scale (11+ staff)</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline">
                        <tr><td class="px-6 py-4"><span class="text-body-md text-on-surface">Standard Audit Price</span></td><td class="px-6 py-4 tabular-nums"><span class="text-body-md">£997</span></td><td class="px-6 py-4 tabular-nums"><span class="text-title-md text-primary">£1,497</span></td><td class="px-6 py-4 tabular-nums"><span class="text-body-md">£1,997</span></td></tr>
                        <tr><td class="px-6 py-4"><span class="text-body-md text-on-surface">Upfront Price (10% discount)</span></td><td class="px-6 py-4 tabular-nums"><span class="text-body-md text-rust-action">£897</span></td><td class="px-6 py-4 tabular-nums"><span class="text-title-md text-rust-action">£1,347</span></td><td class="px-6 py-4 tabular-nums"><span class="text-body-md text-rust-action">£1,797</span></td></tr>
                        <tr><td class="px-6 py-4"><span class="text-body-md text-on-surface">3-Instalment Schedule</span></td><td class="px-6 py-4 tabular-nums"><span class="text-body-sm text-muted">£333 + £332 + £332</span></td><td class="px-6 py-4 tabular-nums"><span class="text-body-sm text-muted">£499 + £499 + £499</span></td><td class="px-6 py-4 tabular-nums"><span class="text-body-sm text-muted">£667 + £665 + £665</span></td></tr>
                        <tr><td class="px-6 py-4"><span class="text-body-md text-on-surface">90-Min Structured Interview</span></td><td class="px-6 py-4"><span class="text-body-sm">Included</span></td><td class="px-6 py-4"><span class="text-body-sm">Included</span></td><td class="px-6 py-4"><span class="text-body-sm">Included</span></td></tr>
                        <tr><td class="px-6 py-4"><span class="text-body-md text-on-surface">3–4 Page PDF Report (5 Working Days)</span></td><td class="px-6 py-4"><span class="text-body-sm">Included</span></td><td class="px-6 py-4"><span class="text-body-sm">Included</span></td><td class="px-6 py-4"><span class="text-body-sm">Included</span></td></tr>
                        <tr><td class="px-6 py-4"><span class="text-body-md text-on-surface">30-Min Walkthrough Call</span></td><td class="px-6 py-4"><span class="text-body-sm">Included</span></td><td class="px-6 py-4"><span class="text-body-sm">Included</span></td><td class="px-6 py-4"><span class="text-body-sm">Included</span></td></tr>
                    </tbody>
                </table>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-2">
                    <h3 class="font-body text-title-md text-on-surface-elevated">Invoicing &amp; Payment Method</h3>
                    <p class="font-body text-body-sm text-muted">Once you select your tier, Firmery issues an invoice payable by bank transfer or GoCardless Direct Debit prior to scheduling the 90-minute interview.</p>
                </div>
                <div class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-2">
                    <h3 class="font-body text-title-md text-on-surface-elevated">Commercial Terms &amp; 30-Day Credit</h3>
                    <p class="font-body text-body-sm text-muted">Audits are non-refundable. There is no minimum retainer and no mandatory ongoing contract. The audit fee can be credited in full or in part towards setup if you proceed within 30 days, subject to the applicable arrangement.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

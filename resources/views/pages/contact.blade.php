@extends('layouts.app')

@section('title', 'Contact Firmery')
@section('meta_description', 'Contact Firmery (020 4600 7602 · azeem@firmery.co.uk) to request a Practice Automation Audit invoice or arrange a free 20-minute Discovery Call.')

@push('schema')
@php
    $contactSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'ContactPage',
                'name' => 'Contact Firmery',
                'url' => route('contact.show'),
                'mainEntity' => ['@id' => url('/') . '#organization'],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Contact', 'item' => route('contact.show')],
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($contactSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <section class="bg-surface border-b border-outline py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <div class="lg:col-span-5 flex flex-col gap-6">
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-muted">
                    <a href="{{ route('home') }}" class="hover:text-on-surface font-body text-body-sm">Home</a>
                    <span class="font-body text-body-sm">/</span>
                    <span class="font-body text-body-sm text-on-surface">Contact</span>
                </nav>
                <span class="font-body text-label-sm uppercase text-rust-action">Get in Touch</span>
                <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface">Speak With Firmery</h1>
                <p class="font-body text-body-md text-muted">To request an audit invoice, ask about our process, or arrange a free 20-minute Discovery Call, complete the enquiry form or contact us directly.</p>

                <div class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-4">
                    <div class="flex flex-col gap-1">
                        <span class="font-body text-label-sm uppercase text-muted">Phone</span>
                        <span class="font-body text-title-md text-on-surface tabular-nums">020 4600 7602</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="font-body text-label-sm uppercase text-muted">Email</span>
                        <a href="mailto:azeem@firmery.co.uk" class="text-title-md text-rust-action hover:underline">azeem@firmery.co.uk</a>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="font-body text-label-sm uppercase text-muted">Working Hours</span>
                        <span class="font-body text-body-md text-on-surface">Monday–Friday, 9 AM–6 PM UK time</span>
                    </div>
                </div>
            </div>

            <!-- CONTACT FORM -->
            <div class="lg:col-span-7 bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8">
                @if (session('status'))
                    <div role="status" class="mb-6 p-4 rounded-DEFAULT border border-success bg-surface text-success text-body-sm font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mb-6 p-4 rounded-DEFAULT border border-rust-action bg-rust-tint text-rust-action text-body-sm">
                        <p class="font-semibold mb-1">Please check the following fields:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="firmery-contact-form" method="POST" action="{{ route('contact.store') }}" class="flex flex-col gap-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="flex flex-col gap-1.5">
                            <label for="full_name" class="text-label-sm uppercase text-on-surface">Full Name *</label>
                            <input id="full_name" name="full_name" type="text" required value="{{ old('full_name') }}" placeholder="e.g. Sarah Jenkins" class="px-4 py-2.5 rounded-DEFAULT bg-surface border @error('full_name') border-rust-action @else border-outline @enderror text-body-md text-on-surface focus:border-primary focus:ring-0">
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label for="business_email" class="text-label-sm uppercase text-on-surface">Business Email *</label>
                            <input id="business_email" name="business_email" type="email" required value="{{ old('business_email') }}" placeholder="name@practice.co.uk" class="px-4 py-2.5 rounded-DEFAULT bg-surface border @error('business_email') border-rust-action @else border-outline @enderror text-body-md text-on-surface focus:border-primary focus:ring-0">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="flex flex-col gap-1.5">
                            <label for="company_name" class="text-label-sm uppercase text-on-surface">Company / Practice Name *</label>
                            <input id="company_name" name="company_name" type="text" required value="{{ old('company_name') }}" placeholder="Practice Name LLP" class="px-4 py-2.5 rounded-DEFAULT bg-surface border @error('company_name') border-rust-action @else border-outline @enderror text-body-md text-on-surface focus:border-primary focus:ring-0">
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label for="phone_number" class="text-label-sm uppercase text-on-surface">Phone Number *</label>
                            <input id="phone_number" name="phone_number" type="tel" required value="{{ old('phone_number') }}" placeholder="020 7946 0000" class="px-4 py-2.5 rounded-DEFAULT bg-surface border @error('phone_number') border-rust-action @else border-outline @enderror text-body-md text-on-surface focus:border-primary focus:ring-0">
                        </div>
                    </div>

                    @php
                        $selectedTier = old('team_size', request()->query('tier', ''));
                        $selectedEnquiry = old('enquiry_type', request()->query('enquiry', ''));
                    @endphp

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="flex flex-col gap-1.5">
                            <label for="team_size" class="text-label-sm uppercase text-on-surface">Number of Employees *</label>
                            <select id="team_size" name="team_size" required class="px-4 py-2.5 rounded-DEFAULT bg-surface border @error('team_size') border-rust-action @else border-outline @enderror text-body-md text-on-surface focus:border-primary focus:ring-0">
                                <option value="">Select practice size</option>
                                <option value="1-2" @selected($selectedTier === '1-2')>1–2 staff (Starter Tier)</option>
                                <option value="3-10" @selected($selectedTier === '3-10')>3–10 staff (Pro Tier)</option>
                                <option value="11+" @selected($selectedTier === '11+')>11+ staff (Scale Tier)</option>
                            </select>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label for="enquiry_type" class="text-label-sm uppercase text-on-surface">Enquiry Type *</label>
                            <select id="enquiry_type" name="enquiry_type" required class="px-4 py-2.5 rounded-DEFAULT bg-surface border @error('enquiry_type') border-rust-action @else border-outline @enderror text-body-md text-on-surface focus:border-primary focus:ring-0">
                                <option value="">Select enquiry type</option>
                                <option value="audit" @selected($selectedEnquiry === 'audit')>Book Practice Automation Audit</option>
                                <option value="discovery" @selected($selectedEnquiry === 'discovery')>Book Free 20-Minute Discovery Call</option>
                                <option value="general" @selected($selectedEnquiry === 'general')>General Enquiry</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="message" class="text-label-sm uppercase text-on-surface">Message *</label>
                        <textarea id="message" name="message" rows="4" required placeholder="Briefly describe your practice and which workflows you would like to review." class="px-4 py-2.5 rounded-DEFAULT bg-surface border @error('message') border-rust-action @else border-outline @enderror text-body-md text-on-surface focus:border-primary focus:ring-0">{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="inline-flex items-center justify-center px-6 py-3.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-navy-tint transition-colors duration-state-change cursor-pointer">
                        <span class="font-body text-label-lg">Send Enquiry</span>
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection

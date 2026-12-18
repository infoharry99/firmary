@extends('layouts.app')

@section('title', 'Privacy Policy — Firmery')
@section('meta_description', 'Privacy Policy for Firmery (Azeem Automations Ltd.): how we collect, use, and protect your UK accountancy enquiry data under UK GDPR.')

@section('content')
    <section class="py-12 lg:py-16">
        <div class="max-w-4xl mx-auto px-5 lg:px-6 flex flex-col gap-8">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-muted">
                <a href="{{ route('home') }}" class="hover:text-on-surface font-body text-body-sm">Home</a>
                <span class="font-body text-body-sm">/</span>
                <span class="font-body text-body-sm text-on-surface">Privacy Policy</span>
            </nav>
            <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface">Privacy Policy</h1>
            <p class="font-body text-body-sm text-muted">Data Controller: Azeem Automations Ltd. trading as Firmery (firmery.co.uk)</p>

            <div class="bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 flex flex-col gap-6">
                <section class="flex flex-col gap-2">
                    <h2 class="font-headline text-headline-sm text-on-surface-elevated">1. Information We Collect</h2>
                    <p class="font-body text-body-md text-muted">When you submit an enquiry or request a Practice Automation Audit, we collect your name, business email address, company name, telephone number, team size, and enquiry details.</p>
                </section>
                <section class="flex flex-col gap-2">
                    <h2 class="font-headline text-headline-sm text-on-surface-elevated">2. How We Use Your Data</h2>
                    <p class="font-body text-body-md text-muted">We use your contact details solely to respond to enquiries, issue invoices, schedule Discovery Calls or Audit Interviews, and deliver written audit reports.</p>
                </section>
                <section class="flex flex-col gap-2">
                    <h2 class="font-headline text-headline-sm text-on-surface-elevated">3. Data Protection &amp; Your Rights</h2>
                    <p class="font-body text-body-md text-muted">Under UK GDPR, you have the right to access, correct, or request deletion of your personal data. Contact azeem@firmery.co.uk or call 020 4600 7602 for privacy requests.</p>
                </section>
            </div>
        </div>
    </section>
@endsection

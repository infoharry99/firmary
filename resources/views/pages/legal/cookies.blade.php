@extends('layouts.app')

@section('title', 'Cookie Policy — Firmery')
@section('meta_description', 'Cookie Policy for Firmery (firmery.co.uk): essential session and CSRF security cookies used on the website.')

@section('content')
    <section class="py-12 lg:py-16">
        <div class="max-w-4xl mx-auto px-5 lg:px-6 flex flex-col gap-8">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-muted">
                <a href="{{ route('home') }}" class="hover:text-on-surface font-body text-body-sm">Home</a>
                <span class="font-body text-body-sm">/</span>
                <span class="font-body text-body-sm text-on-surface">Cookie Policy</span>
            </nav>
            <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface">Cookie Policy</h1>
            <p class="font-body text-body-sm text-muted">Azeem Automations Ltd. trading as Firmery (firmery.co.uk)</p>

            <div class="bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 flex flex-col gap-6">
                <section class="flex flex-col gap-2">
                    <h2 class="font-headline text-headline-sm text-on-surface-elevated">1. Essential Cookies</h2>
                    <p class="font-body text-body-md text-muted">Firmery uses strictly necessary cookies to support session security, CSRF form protection, and reliable page navigation.</p>
                </section>
                <section class="flex flex-col gap-2">
                    <h2 class="font-headline text-headline-sm text-on-surface-elevated">2. Managing Cookies</h2>
                    <p class="font-body text-body-md text-muted">You can control or disable cookies through your browser settings at any time. Disabling essential cookies may affect enquiry form submissions.</p>
                </section>
            </div>
        </div>
    </section>
@endsection

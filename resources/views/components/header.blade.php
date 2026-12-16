@php
    $navItems = [
        ['label' => 'Home', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'About', 'route' => 'about', 'active' => request()->routeIs('about')],
        ['label' => 'Services', 'route' => 'services', 'active' => request()->routeIs('services')],
        ['label' => 'Practice Automation Audit', 'route' => 'audit', 'active' => request()->routeIs('audit')],
        ['label' => 'How It Works', 'route' => 'how-it-works', 'active' => request()->routeIs('how-it-works')],
        ['label' => 'Pricing', 'route' => 'pricing', 'active' => request()->routeIs('pricing')],
        ['label' => 'Calculator', 'route' => 'calculator', 'active' => request()->routeIs('calculator')],
        ['label' => 'Insights', 'route' => 'insights.*', 'url' => route('insights.index'), 'active' => request()->routeIs('insights.*')],
        ['label' => 'Contact', 'route' => 'contact.show', 'active' => request()->routeIs('contact.*')],
    ];
@endphp

<header class="sticky top-0 z-50 bg-surface border-b border-outline">
    <div class="max-w-7xl mx-auto px-5 lg:px-6 h-16 lg:h-20 flex items-center justify-between gap-4 lg:gap-6">
        <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rust-action rounded-sm">
            <span class="font-headline text-headline-sm lg:text-headline-md text-primary tracking-tight uppercase">Firmery</span>
        </a>

        <nav aria-label="Primary Navigation" class="hidden lg:flex items-center gap-4 xl:gap-6">
            @foreach ($navItems as $item)
                <a href="{{ $item['url'] ?? route($item['route']) }}"
                   class="{{ $item['active'] ? 'text-on-surface border-b-2 border-rust-action py-1' : 'text-muted hover:text-on-surface transition-colors duration-state-change' }}">
                    <span class="font-body text-label-lg">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <a href="{{ route('discovery-call') }}"
               class="inline-flex items-center justify-center px-3.5 py-2 lg:px-5 lg:py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-navy-tint transition-colors duration-state-change shrink-0">
                <span class="font-body text-label-sm lg:hidden">Book Call</span>
                <span class="font-body text-label-lg hidden lg:inline">Book a Discovery Call</span>
            </a>

            <button id="mobile-menu-toggle"
                    type="button"
                    aria-label="Open navigation menu"
                    aria-expanded="false"
                    class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-DEFAULT bg-surface-elevated border border-outline text-on-surface">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
            </button>
        </div>
    </div>

    <nav id="mobile-nav" aria-label="Mobile Navigation" hidden class="lg:hidden bg-surface-elevated border-t border-outline px-5 py-4 flex flex-col gap-3">
        @foreach ($navItems as $item)
            <a href="{{ $item['url'] ?? route($item['route']) }}"
               class="py-1 {{ $item['active'] ? 'text-on-surface font-semibold' : 'text-muted hover:text-on-surface' }}">
                <span class="font-body text-label-lg">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>
</header>

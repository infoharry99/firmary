<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>@yield('title', 'Admin — Firmery')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/firmery.css') }}">
    <script src="{{ asset('js/firmery.js') }}" defer></script>
</head>
<body class="bg-surface text-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- SIDEBAR -->
        <aside class="w-full lg:w-64 bg-primary text-on-primary flex flex-col justify-between shrink-0">
            <div class="p-6 flex flex-col gap-8">
                <div class="flex items-center justify-between border-b border-navy-tint pb-5">
                    <a href="{{ route('admin.dashboard') }}" class="flex flex-col">
                        <span class="font-headline text-headline-md text-on-primary tracking-tight uppercase">Firmery</span>
                        <span class="font-mono text-mono-sm text-accent-gold">ADMIN CONSOLE</span>
                    </a>
                </div>

                <nav aria-label="Admin Navigation" class="flex flex-col gap-1.5">
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT transition-colors duration-state-change {{ request()->routeIs('admin.dashboard') ? 'bg-navy-tint text-on-primary border-l-2 border-accent-gold' : 'text-surface-secondary hover:bg-navy-tint/60' }}">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
                        <span class="font-body text-label-lg">Dashboard</span>
                    </a>
                    <a href="{{ route('admin.enquiries.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT transition-colors duration-state-change {{ request()->routeIs('admin.enquiries.*') ? 'bg-navy-tint text-on-primary border-l-2 border-accent-gold' : 'text-surface-secondary hover:bg-navy-tint/60' }}">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">mail</span>
                        <span class="font-body text-label-lg">Contact Requests</span>
                    </a>
                    <a href="{{ route('admin.insights.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-DEFAULT transition-colors duration-state-change {{ request()->routeIs('admin.insights.*') ? 'bg-navy-tint text-on-primary border-l-2 border-accent-gold' : 'text-surface-secondary hover:bg-navy-tint/60' }}">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">article</span>
                        <span class="font-body text-label-lg">Insights</span>
                    </a>
                </nav>
            </div>

            <div class="p-6 border-t border-navy-tint flex flex-col gap-3">
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 text-body-sm text-surface-secondary hover:text-on-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                    <span>View Public Site</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2 px-3.5 py-2 rounded-DEFAULT bg-navy-tint text-on-primary hover:bg-rust-action transition-colors duration-state-change text-label-lg cursor-pointer">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-surface-elevated border-b border-outline px-6 lg:px-10 h-16 flex items-center justify-between">
                <h1 class="font-headline text-headline-md text-on-surface">@yield('page_title', 'Dashboard')</h1>
                <span class="font-body text-body-sm text-muted">{{ auth()->user()->email }}</span>
            </header>

            <main class="flex-1 p-6 lg:p-10 max-w-6xl w-full">
                @if (session('status'))
                    <div role="status" class="mb-6 p-4 rounded-DEFAULT border border-success bg-surface-elevated text-success text-body-sm font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>

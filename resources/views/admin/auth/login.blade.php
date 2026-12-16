<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>Admin Sign In — Firmery</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/firmery.css') }}">
</head>
<body class="bg-surface text-on-surface font-body antialiased min-h-screen flex items-center justify-center p-5">
    <div class="w-full max-w-md bg-surface-elevated border border-outline rounded-lg p-8 flex flex-col gap-6">
        <div class="flex flex-col gap-2 border-b border-outline pb-5">
            <span class="font-mono text-mono-sm text-rust-action uppercase">Firmery Admin</span>
            <h1 class="font-headline text-display-lg-mobile text-on-surface-elevated">Sign In</h1>
            <p class="font-body text-body-sm text-muted">Manage contact requests and Firmery editorial insights.</p>
        </div>

        @if ($errors->any())
            <div role="alert" class="p-3.5 rounded-DEFAULT border border-rust-action bg-rust-tint text-rust-action text-body-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.attempt') }}" class="flex flex-col gap-4">
            @csrf
            <div class="flex flex-col gap-1.5">
                <label for="email" class="text-label-sm uppercase text-on-surface">Email Address</label>
                <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}" class="px-4 py-2.5 rounded-DEFAULT bg-surface border border-outline text-body-md text-on-surface focus:border-primary focus:ring-0">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password" class="text-label-sm uppercase text-on-surface">Password</label>
                <input id="password" name="password" type="password" required class="px-4 py-2.5 rounded-DEFAULT bg-surface border border-outline text-body-md text-on-surface focus:border-primary focus:ring-0">
            </div>

            <label class="inline-flex items-center gap-2 text-body-sm text-muted">
                <input type="checkbox" name="remember" class="rounded-sm border-outline text-primary focus:ring-0">
                <span>Keep me signed in</span>
            </label>

            <button type="submit" class="mt-2 inline-flex w-full items-center justify-center px-6 py-3 rounded-DEFAULT bg-primary text-on-primary hover:bg-navy-tint transition-colors duration-state-change font-body text-label-lg cursor-pointer">
                Sign In to Admin
            </button>
        </form>

        <div class="border-t border-outline pt-4 text-center">
            <a href="{{ route('home') }}" class="font-body text-body-sm text-muted hover:text-on-surface">← Return to Firmery Website</a>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Firmery — Business Automation Consultancy for UK Accountancy Practices')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/firmery.css') }}">
    <script src="{{ asset('js/firmery.js') }}" defer></script>
</head>
<body class="bg-surface text-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col">
        <x-header />

        <main id="top" class="flex-1">
            @yield('content')
        </main>

        <x-footer />
    </div>

    <x-whatsapp-button />
</body>
</html>

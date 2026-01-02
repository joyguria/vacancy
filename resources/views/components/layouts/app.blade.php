<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$title}} - Shishubadi</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />
    <!-- <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script> -->
    @vite('resources/css/app.css')
    @fluxAppearance
    @livewireStyles
    @yield('styles')
</head>
<body class="min-h-screen bg-white dark:bg-zinc-800 antialiased">    

    <div x-data="{ open: false, message: '' }"
        @notify.window="open = true; message = $event.detail.message; setTimeout(() => open = false, 5000)">        
        <div x-show="open" x-text="message" class="fixed bottom-10 right-5 bg-blue-500 text-white p-4 shadow-lg"></div>
    </div>

    {{ $slot }}
    @fluxScripts
    @livewireScripts
</body>
</html>
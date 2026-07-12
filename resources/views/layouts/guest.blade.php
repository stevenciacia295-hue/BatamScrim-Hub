<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'BatamScrim-Hub') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#0a0e1a] text-white">
    <div class="fixed inset-0 bg-[radial-gradient(ellipse_at_center,_#141f3f_0%,_#0a0e1a_70%)] pointer-events-none"></div>
    <div class="fixed inset-0 opacity-[0.04] pointer-events-none"
         style="background-image: repeating-linear-gradient(0deg, transparent, transparent 2px, rgba(255,255,255,0.03) 2px, rgba(255,255,255,0.03) 4px), repeating-linear-gradient(90deg, transparent, transparent 2px, rgba(255,255,255,0.03) 2px, rgba(255,255,255,0.03) 4px);">
    </div>

    <div class="relative z-10 min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
        <div data-aos="fade-down" class="mb-8 text-center">
            <a href="/" class="font-gaming text-2xl font-bold bg-gradient-to-r from-amber-400 to-yellow-500 bg-clip-text text-transparent tracking-[0.15em]">
                ⚡ BATAMSCRIM-HUB
            </a>
        </div>

        <div data-aos="fade-up" data-aos-duration="600" class="w-full sm:max-w-md bg-slate-900/60 backdrop-blur-md border border-amber-500/20 rounded-xl overflow-hidden shadow-[0_0_50px_-12px_rgba(251,191,36,0.15)]">
            <div class="h-[2px] bg-gradient-to-r from-amber-500/0 via-amber-400 to-amber-500/0"></div>
            <div class="p-6 sm:p-8">
                {{ $slot }}
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 700, once: true, easing: 'ease-out-cubic' });</script>
</body>
</html>

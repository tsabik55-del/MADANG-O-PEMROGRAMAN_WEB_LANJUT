<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'MADANG-O') }} — Sego Sambel Mbak Tatik</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:600,700,800|plus-jakarta-sans:400,500,600,700,800|jetbrains-mono:400,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script>document.documentElement.classList.add('js-reveal');</script>
    </head>
    <body class="bg-paper font-sans text-ink antialiased">
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="border-b-[1.5px] border-paper-line bg-paper/80">
                    <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
                        <div class="border-l-[3px] border-ember pl-4 sm:pl-5">
                            {{ $header }}
                        </div>
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        @stack('scripts')

        <script>
            (function () {
                const els = document.querySelectorAll('.reveal, .reveal-stagger');
                if (!els.length) return;
                const showAll = () => els.forEach(el => el.classList.add('is-visible'));
                if (!('IntersectionObserver' in window)) { showAll(); return; }
                const io = new IntersectionObserver((entries) => {
                    entries.forEach(e => {
                        if (e.isIntersecting) {
                            e.target.classList.add('is-visible');
                            io.unobserve(e.target);
                        }
                    });
                }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
                els.forEach(el => io.observe(el));
                setTimeout(showAll, 2500);
            })();
        </script>
    </body>
</html>

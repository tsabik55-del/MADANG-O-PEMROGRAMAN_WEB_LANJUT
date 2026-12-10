<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'MADANG-O') }} — Masuk</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:600,700,800|plus-jakarta-sans:400,500,600,700,800|jetbrains-mono:400,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-paper font-sans text-ink antialiased">
        <div class="flex min-h-screen items-center justify-center p-4 sm:p-8">
            <div class="grid w-full max-w-4xl overflow-hidden rounded-md border-[1.5px] border-paper-line shadow-[6px_6px_0_0_rgba(27,19,16,0.08)] md:grid-cols-2">

                {{-- Panel merek --}}
                <div class="sambal-hatch relative hidden flex-col justify-between overflow-hidden bg-brand-900 p-8 text-white md:flex">
                    <span class="pointer-events-none absolute inset-x-0 top-0 h-1.5 bg-ember"></span>

                    <div>
                        <a href="/" class="flex items-center gap-3">
                            <img src="{{ asset('image/logo.jpeg') }}" alt="Logo Sego Sambel Mbak Tatik"
                                 class="h-11 w-11 rounded-full border-2 border-ember object-cover">
                            <span class="leading-none">
                                <span class="block font-display text-lg font-extrabold tracking-tight">Sego Sambel</span>
                                <span class="block text-[11px] font-semibold text-brand-300">Mbak Tatik · Jombang</span>
                            </span>
                        </a>

                        <p class="mt-10 font-term text-[10px] uppercase tracking-[0.25em] text-ember">Warung mbak tatik</p>
                        <h1 class="mt-2 font-display text-3xl font-extrabold leading-[1.05]">Pesan sego sambel<br>tanpa antre<br>di loket.</h1>
                        <p class="mt-3 max-w-xs text-sm leading-relaxed text-brand-100">
                            Menu harian dan paket katering, bayar tunai, transfer, atau QRIS.
                        </p>

                        <div class="mt-4 flex flex-wrap gap-1.5">
                            @foreach(['Tunai', 'Transfer', 'QRIS'] as $bayar)
                                <span class="rounded-sm border-[1.5px] border-brand-700 bg-brand-950/40 px-2 py-1 font-term text-[9px] font-bold uppercase tracking-[0.12em] text-brand-100">
                                    {{ $bayar }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-10 border-t-[1.5px] border-dashed border-brand-700 pt-4">
                        <div class="flex items-end justify-between gap-3">
                            <div>
                                <p class="font-term text-[9px] uppercase tracking-[0.2em] text-brand-300">Buka setiap hari</p>
                                <p class="mt-1 font-display text-xl font-extrabold text-ember">08.00 — 20.00</p>
                            </div>
                            <span class="stamp text-ember">Jombang</span>
                        </div>
                    </div>
                </div>

                {{-- Panel formulir --}}
                <div class="bg-white p-6 sm:p-10">
                    <div class="mb-6 flex items-center gap-2 md:hidden">
                        <a href="/" class="flex items-center gap-2">
                            <img src="{{ asset('image/logo.jpeg') }}" alt="Logo Sego Sambel Mbak Tatik"
                                 class="h-9 w-9 rounded-full border-2 border-brand-800 object-cover">
                            <span class="leading-none">
                                <span class="block font-display text-base font-extrabold tracking-tight text-ink">Sego Sambel</span>
                                <span class="block text-[10px] font-semibold text-brand-700">Mbak Tatik · Jombang</span>
                            </span>
                        </a>
                    </div>
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>

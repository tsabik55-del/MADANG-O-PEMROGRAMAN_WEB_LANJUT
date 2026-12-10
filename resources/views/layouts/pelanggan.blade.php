<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Pesan Menu' }} — Sego Sambel Mbak Tatik</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:600,700,800|plus-jakarta-sans:400,500,600,700,800|jetbrains-mono:400,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
        .scrollbar-none::-webkit-scrollbar { display: none; }
        .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-paper font-sans text-ink antialiased" x-data="{ sidebarBuka: false }">

    {{-- Overlay gelap saat sidebar dibuka di layar kecil --}}
    <div x-show="sidebarBuka" x-cloak x-transition.opacity
         @click="sidebarBuka = false"
         class="fixed inset-0 z-20 bg-black/50 lg:hidden"></div>

    {{-- 1. SIDEBAR KIRI — papan nama warung --}}
    <aside :class="sidebarBuka ? 'translate-x-0' : '-translate-x-full'"
           class="sambal-hatch fixed inset-y-0 left-0 z-30 flex w-64 flex-col justify-between overflow-hidden bg-brand-900 p-4 text-white transition-transform duration-300 lg:translate-x-0">

        {{-- Aksen garis ember di tepi atas, seperti lis papan warung --}}
        <span class="pointer-events-none absolute inset-x-0 top-0 h-1.5 bg-ember"></span>

        <div class="relative">
            {{-- Logo & branding --}}
            <div class="mb-7 mt-2 flex items-center gap-3">
                <img src="{{ asset('image/logo.jpeg') }}" alt="Logo Mbak Tatik"
                     class="h-12 w-12 shrink-0 rounded-full border-2 border-ember object-cover">
                <div class="min-w-0">
                    <h1 class="font-display text-lg font-extrabold leading-none tracking-tight text-white">Sego Sambel</h1>
                    <p class="mt-1 text-[11px] font-semibold text-brand-200">Mbak Tatik · Jombang</p>
                </div>
            </div>

            <p class="mb-3 font-term text-[9px] uppercase tracking-[0.22em] text-brand-300">Menu warung</p>

            {{-- Navigasi --}}
            <nav class="space-y-1">
                <a href="{{ route('pelanggan.dashboard') }}"
                   class="group flex items-center gap-3 rounded-md px-3 py-2.5 text-xs transition
                          {{ request()->routeIs('pelanggan.dashboard')
                                ? 'bg-white text-brand-900 font-bold shadow-[3px_3px_0_0_rgba(0,0,0,0.25)]'
                                : 'text-brand-100 hover:bg-brand-800' }}">
                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('pelanggan.dashboard') ? 'text-brand-700' : 'text-ember' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16M4 12h16M4 19h10"/>
                    </svg>
                    <span>Menu &amp; Pesan</span>
                    <span class="ml-auto font-term text-[9px] {{ request()->routeIs('pelanggan.dashboard') ? 'text-brand-500' : 'text-brand-400' }}">01</span>
                </a>

                <a href="{{ route('pelanggan.orders.index') }}"
                   class="group flex items-center gap-3 rounded-md px-3 py-2.5 text-xs transition
                          {{ request()->routeIs('pelanggan.orders.*')
                                ? 'bg-white text-brand-900 font-bold shadow-[3px_3px_0_0_rgba(0,0,0,0.25)]'
                                : 'text-brand-100 hover:bg-brand-800' }}">
                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('pelanggan.orders.*') ? 'text-brand-700' : 'text-ember' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5a4 4 0 118 0v2M5 7h14l1 13H4L5 7z"/>
                    </svg>
                    <span>Riwayat Pesanan</span>
                    <span class="ml-auto font-term text-[9px] {{ request()->routeIs('pelanggan.orders.*') ? 'text-brand-500' : 'text-brand-400' }}">02</span>
                </a>
            </nav>

            {{-- Jam buka --}}
            <div class="mt-6 rounded-md border-[1.5px] border-dashed border-brand-700 bg-brand-950/40 p-3">
                <p class="font-term text-[9px] uppercase tracking-[0.2em] text-brand-300">Buka setiap hari</p>
                <p class="mt-1 font-display text-lg font-extrabold leading-none text-ember">08.00–20.00</p>
                <p class="mt-1 text-[10px] leading-relaxed text-brand-200">Pesanan disiapkan sesuai jam ambil.</p>
            </div>
        </div>

        {{-- Profil & keluar --}}
        <div class="space-y-2 border-t border-brand-700/70 pt-3" x-data="{ keluar: false }">
            <div class="flex items-center gap-2.5 rounded-md border border-brand-700/60 bg-brand-950/50 p-2">
                <div class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-ember text-xs font-black text-ink">
                    {{ mb_strtoupper(mb_substr(auth()->user()->name ?? 'P', 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <h4 class="truncate text-xs font-bold text-white">{{ auth()->user()->name }}</h4>
                    <p class="truncate text-[10px] text-brand-300">{{ auth()->user()->email }}</p>
                </div>
            </div>

            <button type="button" @click="keluar = true"
                    class="flex w-full items-center justify-center gap-1.5 rounded-md border border-brand-700 bg-brand-950 py-2 text-xs font-bold text-brand-100 transition hover:border-ember hover:text-ember">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 16l4-4-4-4M19 12H9M12 4H6a2 2 0 00-2 2v12a2 2 0 002 2h6"/>
                </svg>
                <span>Keluar / Ganti Akun</span>
            </button>

            {{-- Modal konfirmasi keluar --}}
            <template x-if="keluar">
                <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
                    <div class="nota w-full max-w-xs space-y-3 rounded-lg p-5 text-center">
                        <div class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-brand-100 text-brand-800">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 16l4-4-4-4M19 12H9M12 4H6a2 2 0 00-2 2v12a2 2 0 002 2h6"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-display text-sm font-extrabold text-ink">Konfirmasi Keluar</h3>
                            <p class="mt-1 text-xs text-ink-soft">Anda harus login kembali untuk memesan.</p>
                        </div>
                        <div class="flex gap-2 pt-1">
                            <button type="button" @click="keluar = false"
                                    class="btn-ghost flex-1 py-2 text-xs">
                                Batal
                            </button>
                            <form method="POST" action="{{ route('logout') }}" class="flex-1">
                                @csrf
                                <button type="submit" class="btn-ink w-full py-2 text-xs">
                                    Ya, Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </aside>

    {{-- 2. KONTEN UTAMA --}}
    <main class="min-h-screen min-w-0 p-4 sm:p-6 lg:ml-64">
        {{-- Bar atas layar kecil --}}
        <div class="mb-4 flex items-center justify-between gap-2 lg:hidden">
            <div class="flex items-center gap-2">
                <button type="button" @click="sidebarBuka = true"
                        class="grid h-9 w-9 place-items-center rounded-md border-[1.5px] border-paper-line bg-white text-ink shadow-[2px_2px_0_0_rgba(27,19,16,0.06)]"
                        aria-label="Buka menu">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <span class="font-display text-sm font-extrabold tracking-tight text-ink">Sego Sambel Mbak Tatik</span>
            </div>
            <span class="stamp text-brand-800">Pelanggan</span>
        </div>

        @if(session('success'))
            <div class="mb-4 flex items-start gap-2 rounded-md border-[1.5px] border-emerald-300 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-900">
                <span class="mt-0.5">✓</span><span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 flex items-start gap-2 rounded-md border-[1.5px] border-red-300 bg-red-50 px-4 py-3 text-xs font-semibold text-red-900">
                <span class="mt-0.5">!</span><span>{{ session('error') }}</span>
            </div>
        @endif

        {{ $slot }}
    </main>

    @stack('scripts')
</body>
</html>

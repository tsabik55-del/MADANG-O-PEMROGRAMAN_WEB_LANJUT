@php
    $role = auth()->check() ? auth()->user()->role : null;

    $homeRoute = match ($role) {
        'owner' => 'owner.dashboard',
        'karyawan' => 'karyawan.dashboard',
        default => 'pelanggan.dashboard',
    };

    $roleLabel = match ($role) {
        'owner' => 'Pemilik',
        'karyawan' => 'Karyawan',
        default => 'Pelanggan',
    };

    $roleColor = match ($role) {
        'owner' => 'bg-ember text-ink',
        'karyawan' => 'bg-white text-brand-900',
        default => 'bg-brand-700 text-white',
    };
@endphp

<div class="madang-nav">
    {{-- Pita pengumuman --}}
    <div class="bg-ember text-ink">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-1.5 sm:px-6 lg:px-8">
            <p class="flex items-center gap-2 font-term text-[9px] font-bold uppercase tracking-[0.14em]">
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-brand-800"></span>
                Pesan online · ambil di warung
            </p>
            <p class="hidden font-term text-[9px] font-bold uppercase tracking-[0.14em] sm:block">
                Buka 08.00–20.00 · Jombang
            </p>
        </div>
    </div>

    <nav x-data="{ open: false }" class="sambal-hatch border-b-[3px] border-ember bg-brand-900">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">

                {{-- Logo & nama warung --}}
                <div class="flex min-w-0 items-center gap-6">
                    <a href="{{ auth()->check() ? route($homeRoute) : route('login') }}" class="flex shrink-0 items-center gap-2.5">
                        <span class="grid h-10 w-10 place-items-center rounded-full border-[1.5px] border-ember bg-brand-950 p-0.5">
                            <img src="{{ asset('image/logo.jpeg') }}" alt="Logo Sego Sambel Mbak Tatik"
                                 class="h-full w-full rounded-full object-cover">
                        </span>
                        <span class="leading-none">
                            <span class="block font-display text-base font-extrabold tracking-tight text-white">Sego Sambel</span>
                            <span class="mt-0.5 block text-[10px] font-semibold text-ember">Mbak Tatik · Jombang</span>
                        </span>
                    </a>

                    {{-- Navigasi desktop --}}
                    @auth
                        <div class="hidden items-center gap-1 sm:flex">
                            <x-nav-link :href="route($homeRoute)" :active="request()->routeIs($homeRoute)">
                                Dasbor
                            </x-nav-link>

                            @if($role === 'owner')
                                <x-nav-link :href="route('owner.menus.index')" :active="request()->routeIs('owner.menus*')">Menu</x-nav-link>
                                <x-nav-link :href="route('owner.orders.index')" :active="request()->routeIs('owner.orders*')">Pesanan</x-nav-link>
                                <x-nav-link :href="route('owner.users.index')" :active="request()->routeIs('owner.users*')">Pengguna</x-nav-link>
                                <x-nav-link :href="route('owner.reports.index')" :active="request()->routeIs('owner.reports*')">Laporan</x-nav-link>
                            @elseif($role === 'karyawan')
                                <x-nav-link :href="route('karyawan.orders.index')" :active="request()->routeIs('karyawan.orders*')">Pesanan</x-nav-link>
                                <x-nav-link :href="route('karyawan.orders.create')" :active="request()->routeIs('karyawan.orders.create')">Pesanan manual</x-nav-link>
                            @else
                                <x-nav-link :href="route('pelanggan.orders.index')" :active="request()->routeIs('pelanggan.orders*')">Pesanan saya</x-nav-link>
                            @endif
                        </div>
                    @endauth
                </div>

                {{-- Akun --}}
                @auth
                    <div class="hidden items-center gap-2 sm:flex">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button type="button" class="inline-flex items-center gap-2 rounded-sm border-[1.5px] border-brand-700 bg-brand-950/60 px-2.5 py-1.5 text-xs font-bold text-white transition hover:border-ember">
                                    <span class="grid h-6 w-6 place-items-center rounded-full bg-ember text-[10px] font-black text-ink">
                                        {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                    <span class="max-w-[9rem] truncate">{{ Auth::user()->name }}</span>
                                    <span class="rounded-sm px-1.5 py-0.5 text-[9px] font-bold {{ $roleColor }}">{{ $roleLabel }}</span>
                                    <svg class="h-3.5 w-3.5 text-brand-300" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="flex items-center gap-2 border-b-[1.5px] border-paper-line px-4 py-2.5">
                                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full border-[1.5px] border-paper-line bg-brand-100 font-display text-xs font-black text-brand-800">
                                        {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-bold text-ink">{{ Auth::user()->name }}</p>
                                        <p class="truncate text-[10px] text-ink-faint">{{ Auth::user()->email }}</p>
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                        Keluar
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                @else
                    <div class="hidden items-center gap-2 sm:flex">
                        <a href="{{ route('login') }}" class="px-3 py-2 text-xs font-semibold text-brand-100 transition hover:text-white">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-ember px-4 py-2 text-xs">Daftar</a>
                    </div>
                @endauth

                {{-- Hamburger --}}
                <div class="flex items-center sm:hidden">
                    <button type="button" @click="open = ! open"
                            class="grid h-9 w-9 place-items-center rounded-md border-[1.5px] border-brand-700 text-white/85 hover:border-ember hover:text-ember"
                            aria-label="Buka menu">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Menu mobile --}}
        <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t-[1.5px] border-brand-700 sm:hidden">
            <div class="space-y-1.5 px-4 pb-3 pt-3">
                @auth
                    <p class="px-1 font-term text-[9px] uppercase tracking-[0.2em] text-brand-300">Navigasi</p>
                    <x-responsive-nav-link :href="route($homeRoute)" :active="request()->routeIs($homeRoute)">Dasbor</x-responsive-nav-link>

                    @if($role === 'owner')
                        <x-responsive-nav-link :href="route('owner.menus.index')" :active="request()->routeIs('owner.menus*')">Menu</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('owner.orders.index')" :active="request()->routeIs('owner.orders*')">Pesanan</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('owner.users.index')" :active="request()->routeIs('owner.users*')">Pengguna</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('owner.reports.index')" :active="request()->routeIs('owner.reports*')">Laporan</x-responsive-nav-link>
                    @elseif($role === 'karyawan')
                        <x-responsive-nav-link :href="route('karyawan.orders.index')" :active="request()->routeIs('karyawan.orders*')">Pesanan</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('karyawan.orders.create')" :active="request()->routeIs('karyawan.orders.create')">Pesanan manual</x-responsive-nav-link>
                    @else
                        <x-responsive-nav-link :href="route('pelanggan.orders.index')" :active="request()->routeIs('pelanggan.orders*')">Pesanan saya</x-responsive-nav-link>
                    @endif
                @endauth
            </div>

            <div class="border-t-[1.5px] border-brand-700 px-4 pb-4 pt-3">
                @auth
                    <div class="mb-2 flex items-center gap-2.5">
                        <span class="grid h-8 w-8 place-items-center rounded-full bg-ember text-[11px] font-black text-ink">
                            {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-xs font-bold text-white">{{ Auth::user()->name }}</p>
                            <p class="truncate text-[10px] text-brand-300">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                            Keluar
                        </x-responsive-nav-link>
                    </form>
                @else
                    <div class="space-y-2">
                        <a href="{{ route('login') }}" class="block rounded-md border-[1.5px] border-brand-700 bg-brand-950/40 px-3 py-2.5 text-xs font-semibold text-brand-100 hover:border-ember hover:text-white">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-ember block px-4 py-2.5 text-center text-xs">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>
</div>

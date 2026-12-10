<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'MADANG-O') }} — Sego Sambel Mbak Tatik</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:600,700,800|plus-jakarta-sans:400,500,600,700,800|jetbrains-mono:400,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script>document.documentElement.classList.add('js-reveal');</script>
    </head>
    <body class="bg-paper font-sans text-ink antialiased">
        @php
            $wa = preg_replace('/\D/', '', config('madang.whatsapp', ''));
            $waTampil = $wa ? implode('-', str_split('0'.substr($wa, 2), 4)) : '';
        @endphp

        {{-- Pita pengumuman --}}
        <div class="bg-brand-950 text-brand-100">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-1.5 sm:px-6">
                <p class="flex items-center gap-2 font-term text-[9px] font-bold uppercase tracking-[0.14em]">
                    <span class="inline-block h-1.5 w-1.5 rounded-full bg-ember"></span>
                    Warung buka tiap hari · 08.00–20.00
                </p>
                @if($wa)
                    <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener"
                       class="font-term text-[9px] font-bold uppercase tracking-[0.14em] text-ember hover:text-white">
                        WA {{ $waTampil }}
                    </a>
                @endif
            </div>
        </div>

        {{-- Bilah atas --}}
        <header class="sticky top-0 z-30 border-b-[1.5px] border-paper-line bg-paper/95 backdrop-blur">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6">
                <a href="/" class="flex items-center gap-2.5">
                    <span class="grid h-10 w-10 place-items-center rounded-full border-[1.5px] border-brand-800 bg-white p-0.5">
                        <img src="{{ asset('image/logo.jpeg') }}" alt="Logo Sego Sambel Mbak Tatik"
                             class="h-full w-full rounded-full object-cover">
                    </span>
                    <span class="leading-none">
                        <span class="block font-display text-base font-extrabold tracking-tight text-ink">Sego Sambel</span>
                        <span class="mt-0.5 block text-[10px] font-semibold text-brand-700">Mbak Tatik · Jombang</span>
                    </span>
                </a>

                <div class="hidden items-center gap-1 md:flex">
                    <a href="#menu" class="rounded-sm px-3 py-2 text-xs font-semibold text-ink-soft transition hover:bg-paper-deep hover:text-brand-800">Menu</a>
                    <a href="#cara-pesan" class="rounded-sm px-3 py-2 text-xs font-semibold text-ink-soft transition hover:bg-paper-deep hover:text-brand-800">Cara pesan</a>
                    <a href="#pembayaran" class="rounded-sm px-3 py-2 text-xs font-semibold text-ink-soft transition hover:bg-paper-deep hover:text-brand-800">Pembayaran</a>
                </div>

                @if (Route::has('login'))
                    <nav class="flex items-center gap-2">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-ink px-4 py-2 text-xs">Buka dasbor</a>
                        @else
                            <a href="{{ route('login') }}" class="hidden px-3 py-2 text-xs font-semibold text-ink-soft transition hover:text-brand-800 sm:inline-flex">Masuk</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn-ink px-4 py-2 text-xs">Daftar</a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </div>
        </header>

        {{-- Hero: tinta sambal di atas kertas --}}
        <section class="sambal-hatch relative overflow-hidden bg-brand-900 text-white">
            <div class="pointer-events-none absolute -right-24 -top-24 h-64 w-64 rounded-full bg-ember/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 left-1/4 h-72 w-72 rounded-full bg-brand-700/40 blur-3xl"></div>

            <div class="relative mx-auto grid max-w-6xl items-center gap-12 px-4 py-14 sm:px-6 sm:py-20 lg:grid-cols-[1.12fr_0.88fr]">
                <div class="hero-animate">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-sm border-[1.5px] border-brand-700 bg-brand-950/50 px-2.5 py-1 font-term text-[9px] font-bold uppercase tracking-[0.16em] text-ember">
                            <span class="h-1.5 w-1.5 rounded-full bg-ember"></span>
                            Warung mbak tatik
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-sm bg-ember px-2.5 py-1 font-term text-[9px] font-bold uppercase tracking-[0.16em] text-ink">
                            Masak harian
                        </span>
                    </div>

                    <h1 class="mt-5 font-display text-[2.6rem] font-extrabold leading-[0.98] tracking-tight sm:text-6xl">
                        Sego sambel,<br>
                        <span class="relative inline-block text-ember">
                            tanpa antre
                            <span class="absolute -bottom-1 left-0 h-[3px] w-full bg-ember/60"></span>
                        </span>
                        di loket.
                    </h1>
                    <p class="mt-5 max-w-md text-sm leading-relaxed text-brand-100">
                        Pilih menu harian atau paket katering, atur jam ambil, lalu bayar tunai, transfer, atau QRIS. Pesanan disiapkan sesuai jadwalmu.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-ember px-6 py-3 text-sm">Pesan sekarang</a>
                        @else
                            <a href="{{ route('register') }}" class="btn-ember px-6 py-3 text-sm">Pesan sekarang</a>
                            <a href="{{ route('login') }}" class="rounded-md border-[1.5px] border-white/30 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Masuk</a>
                        @endauth
                    </div>

                    <div class="mt-7 flex flex-wrap items-center gap-2">
                        @foreach([['08.00–20.00', 'Buka tiap hari'], ['3 metode', 'Tunai · transfer · QRIS'], ['Tanpa antre', 'Ambil sesuai jadwal']] as [$judul, $ket])
                            <div class="rounded-md border-[1.5px] border-brand-700/80 bg-brand-950/40 px-3 py-2">
                                <p class="font-term text-[10px] font-bold uppercase tracking-[0.12em] text-ember">{{ $judul }}</p>
                                <p class="mt-0.5 text-[10px] text-brand-200">{{ $ket }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Nota: motif utama halaman --}}
                <div class="relative mx-auto w-full max-w-sm">
                    <div class="absolute inset-0 translate-x-4 translate-y-4 rounded-md bg-brand-950"></div>
                    <span class="price-tag absolute -left-3 -top-3 z-10">Rp35.000</span>
                    <div class="nota nota-tear relative rounded-md p-5 text-ink">
                        <div class="flex items-start justify-between border-b-[1.5px] border-dashed border-paper-line pb-3">
                            <div>
                                <p class="font-term text-[9px] uppercase tracking-[0.2em] text-ink-faint">Nota pesanan</p>
                                <p class="mt-1 font-display text-lg font-extrabold leading-none">#MDG-0142</p>
                            </div>
                            <span class="stamp text-emerald-700">Lunas</span>
                        </div>

                        <div class="space-y-2 py-3 text-xs">
                            <div class="flex justify-between gap-3">
                                <span><span class="font-bold">1×</span> Nasi Sambel Ayam</span>
                                <span class="font-term">15.000</span>
                            </div>
                            <div class="flex justify-between gap-3">
                                <span><span class="font-bold">1×</span> Nasi Sambel Lele</span>
                                <span class="font-term">12.000</span>
                            </div>
                            <div class="flex justify-between gap-3 text-ink-soft">
                                <span class="pl-5 text-[11px]">Nasi daun jeruk</span>
                                <span class="font-term text-[11px]">+2.000</span>
                            </div>
                            <div class="flex justify-between gap-3">
                                <span><span class="font-bold">2×</span> Es Teh Manis</span>
                                <span class="font-term">6.000</span>
                            </div>
                        </div>

                        <div class="rule-dotted flex items-center justify-between pt-3">
                            <span class="font-term text-[10px] uppercase tracking-[0.15em] text-ink-faint">Total</span>
                            <span class="font-display text-xl font-extrabold text-brand-800">Rp35.000</span>
                        </div>

                        <div class="mt-3 flex items-center justify-between border-t border-paper-line pt-2 font-term text-[9px] uppercase tracking-[0.12em] text-ink-faint">
                            <span>Ambil · 12.30</span>
                            <span>QRIS</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Pita menu bergulir statis --}}
        <div class="overflow-hidden border-y-[1.5px] border-ember-deep bg-ember text-ink">
            <div class="mx-auto flex max-w-6xl items-center gap-6 overflow-hidden px-4 py-2 sm:px-6">
                <p class="shrink-0 whitespace-nowrap font-term text-[10px] font-bold uppercase tracking-[0.16em]">
                    Nasi sambel ayam
                    <span class="mx-2 text-brand-800">✦</span>
                    Nasi sambel lele
                    <span class="mx-2 text-brand-800">✦</span>
                    Tumpeng
                    <span class="mx-2 text-brand-800">✦</span>
                    Kotak panggang
                    <span class="mx-2 text-brand-800">✦</span>
                    Sego tahu tempe
                    <span class="mx-2 text-brand-800">✦</span>
                    Es teh manis
                </p>
            </div>
        </div>

        {{-- Menu pilihan dengan foto asli --}}
        <section id="menu" class="mx-auto max-w-6xl px-4 py-14 sm:px-6">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="font-term text-[10px] uppercase tracking-[0.25em] text-brand-700">Dari dapur</p>
                    <h2 class="mt-1 font-display text-3xl font-extrabold tracking-tight text-ink">Yang paling sering dipesan</h2>
                </div>
                <p class="max-w-xs text-xs text-ink-soft">Harga jelas, porsi warung. Foto diambil langsung dari menu yang kami masak.</p>
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-3 reveal-stagger">
                @php
                    $menu = [
                        ['Nasi Sambel Ayam', 'Rp15.000', 'image/segoayam.jpg', 'Sambel ayam khas, nasi putih hangat.', 'Nasi', 'bg-brand-100 text-brand-800'],
                        ['Nasi Sambel Lele', 'Rp12.000', 'image/segolele.jpg', 'Lele goreng renyah dengan sambel.', 'Lauk', 'bg-ember-soft text-ember-deep'],
                        ['Tumpeng', 'Rp250.000', 'image/10por.jpg', 'Nasi kuning untuk acara dan syukuran.', 'Paket', 'bg-emerald-100 text-emerald-800'],
                    ];
                @endphp
                @foreach($menu as [$nama, $harga, $foto, $ket, $kategori, $warna])
                    <article class="group overflow-hidden rounded-md border-[1.5px] border-paper-line bg-white shadow-[5px_5px_0_0_rgba(27,19,16,0.07)] transition hover:-translate-y-1 hover:border-brand-700">
                        <div class="relative h-44 overflow-hidden">
                            <img src="{{ asset($foto) }}" alt="{{ $nama }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            <span class="absolute left-3 top-3 rounded-sm px-2 py-1 font-term text-[9px] font-bold uppercase tracking-[0.12em] {{ $warna }}">{{ $kategori }}</span>
                            <span class="price-tag absolute bottom-3 right-3">{{ $harga }}</span>
                        </div>
                        <div class="flex items-start justify-between gap-3 p-4">
                            <div>
                                <h3 class="font-display text-base font-extrabold text-ink">{{ $nama }}</h3>
                                <p class="mt-1 text-xs leading-relaxed text-ink-soft">{{ $ket }}</p>
                            </div>
                            <span class="mt-1 grid h-7 w-7 shrink-0 place-items-center rounded-sm border-[1.5px] border-paper-line bg-paper text-xs font-bold text-brand-800 transition group-hover:border-brand-700 group-hover:bg-brand-800 group-hover:text-white">→</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- Papan andalan --}}
        <section class="border-y-[1.5px] border-paper-line bg-paper-deep">
            <div class="mx-auto grid max-w-6xl items-center gap-8 px-4 py-12 sm:px-6 lg:grid-cols-[0.85fr_1.15fr]">
                <div>
                    <p class="font-term text-[10px] uppercase tracking-[0.25em] text-brand-700">Papan warung</p>
                    <h2 class="mt-1 font-display text-3xl font-extrabold tracking-tight text-ink">Pilihan andalan Mbak Tatik.</h2>
                    <p class="mt-2 max-w-md text-xs leading-relaxed text-ink-soft">
                        Tiga menu yang hampir selalu ada setiap hari. Pesan lebih awal supaya tidak kehabisan saat jam makan.
                    </p>
                    <a href="{{ auth()->check() ? url('/dashboard') : route('register') }}" class="btn-ink mt-5 px-5 py-2.5 text-xs">
                        Lihat menu lengkap
                    </a>
                </div>

                <div class="menu-board p-5 sm:p-6">
                    <div class="flex items-center justify-between border-b-[1.5px] border-dashed border-brand-700 pb-3">
                        <p class="font-display text-lg font-extrabold text-ember">Menu hari ini</p>
                        <span class="stamp text-ember">Rekomendasi</span>
                    </div>

                    <ul class="mt-3 divide-y divide-dashed divide-brand-800/70 text-xs">
                        @foreach([['Nasi Sambel Ayam', 'Sambel ayam khas', '15.000'], ['Nasi Sambel Lele', 'Lele goreng renyah', '12.000'], ['Nasi Sambel Telor', 'Telor ceplok sambal', '11.000']] as [$nama, $ket, $harga])
                            <li class="flex items-baseline justify-between gap-3 py-2.5">
                                <span>
                                    <span class="font-bold text-white">{{ $nama }}</span>
                                    <span class="block text-[10px] text-brand-300">{{ $ket }}</span>
                                </span>
                                <span class="font-term text-sm font-bold text-ember">{{ $harga }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <p class="mt-3 border-t-[1.5px] border-dashed border-brand-700 pt-2 font-term text-[9px] uppercase tracking-[0.16em] text-brand-300">
                        Harga per porsi · bisa tambah nasi daun jeruk
                    </p>
                </div>
            </div>
        </section>

        {{-- Cara pesan: urutan nyata, jadi penomoran masuk akal --}}
        <section id="cara-pesan" class="mx-auto max-w-6xl px-4 py-14 sm:px-6">
            <h2 class="font-display text-3xl font-extrabold tracking-tight text-ink">Cara pesan</h2>
            <p class="mt-1 text-xs text-ink-soft">Tiga langkah, selesai sebelum sampai warung.</p>

            <ol class="mt-8 grid gap-5 sm:grid-cols-3">
                @php
                    $langkah = [
                        ['01', 'Pilih menu', 'Buka katalog, pilih varian nasi, tambahkan ke keranjang.', 'bg-brand-800 text-white', 'border-brand-200'],
                        ['02', 'Atur jadwal & bayar', 'Tentukan jam ambil, pilih tunai, transfer, atau QRIS.', 'bg-ember text-ink', 'border-ember'],
                        ['03', 'Ambil di warung', 'Tunjukkan nomor pesanan. Pesanan sudah disiapkan.', 'bg-emerald-700 text-white', 'border-emerald-200'],
                    ];
                @endphp
                @foreach($langkah as [$no, $judul, $isi, $warnaNo, $warnaGaris])
                    <li class="relative rounded-md border-[1.5px] bg-white p-5 {{ $warnaGaris }}">
                        <div class="flex items-center justify-between">
                            <span class="grid h-8 w-8 place-items-center rounded-sm font-term text-xs font-bold {{ $warnaNo }}">{{ $no }}</span>
                            <span class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Langkah {{ $no }}</span>
                        </div>
                        <h3 class="mt-3 font-display text-lg font-extrabold text-ink">{{ $judul }}</h3>
                        <p class="mt-1 text-xs leading-relaxed text-ink-soft">{{ $isi }}</p>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- Pembayaran --}}
        <section id="pembayaran" class="border-y-[1.5px] border-paper-line bg-paper-deep">
            <div class="mx-auto grid max-w-6xl items-center gap-8 px-4 py-14 sm:px-6 lg:grid-cols-[0.9fr_1.1fr]">
                <div>
                    <p class="font-term text-[10px] uppercase tracking-[0.25em] text-brand-700">Pembayaran</p>
                    <h2 class="mt-1 font-display text-3xl font-extrabold tracking-tight text-ink">Bayar dengan cara yang paling mudah.</h2>
                    <p class="mt-2 max-w-md text-xs leading-relaxed text-ink-soft">Semua pembayaran tercatat per pesanan. Untuk QRIS dan transfer, konfirmasi dari ponsel lalu kasir memverifikasi.</p>
                </div>

                <div class="grid gap-3 sm:grid-cols-3">
                    @php
                        $bayar = [
                            ['Tunai', 'Bayar di kasir saat ambil', 'bg-emerald-100 text-emerald-800', 'M3 6h18v12H3zM3 10h18'],
                            ['Transfer', 'Transfer bank, konfirmasi di aplikasi', 'bg-sky-100 text-sky-800', 'M4 10h16M4 10l4-6h8l4 6M5 10v9h14v-9'],
                            ['QRIS', 'Scan semua bank & e-wallet', 'bg-ember-soft text-ember-deep', 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM15 14h2v2h-2zM18 18h2v2h-2z'],
                        ];
                    @endphp
                    @foreach($bayar as [$nama, $ket, $warna, $ikon])
                        <div class="rounded-md border-[1.5px] border-paper-line bg-white p-4">
                            <span class="icon-tile {{ $warna }}">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon }}"/>
                                </svg>
                            </span>
                            <p class="mt-3 font-display text-base font-extrabold text-ink">{{ $nama }}</p>
                            <p class="mt-1 text-[11px] leading-relaxed text-ink-soft">{{ $ket }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
            <div class="sambal-hatch flex flex-wrap items-center justify-between gap-4 rounded-md border-[1.5px] border-brand-950 bg-brand-900 px-5 py-5 text-white sm:px-7">
                <div>
                    <p class="font-display text-xl font-extrabold">Siap pesan sego sambel?</p>
                    <p class="mt-0.5 text-xs text-brand-200">Daftar sekali, pesan kapan saja. Bisa juga langsung chat kasir.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @if($wa)
                        <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener"
                           class="rounded-md border-[1.5px] border-white/30 px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-white/10">
                            Chat kasir
                        </a>
                    @endif
                    <a href="{{ auth()->check() ? url('/dashboard') : route('register') }}" class="btn-ember px-5 py-2.5 text-xs">
                        {{ auth()->check() ? 'Buka dasbor' : 'Buat akun' }}
                    </a>
                </div>
            </div>
        </section>

        <footer class="border-t-[1.5px] border-paper-line bg-white">
            <div class="mx-auto grid max-w-6xl gap-6 px-4 py-8 sm:px-6 md:grid-cols-3">
                <div>
                    <p class="font-display text-base font-extrabold text-ink">Sego Sambel Mbak Tatik</p>
                    <p class="mt-1 text-[11px] leading-relaxed text-ink-soft">Warung sego sambel di Jombang. Masak harian, siap diambil sesuai jadwal pesanan.</p>
                </div>
                <div>
                    <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Jam buka</p>
                    <p class="mt-1 text-xs font-bold text-ink">Setiap hari · 08.00–20.00</p>
                    <p class="mt-0.5 text-[11px] text-ink-soft">Pesanan disiapkan sesuai jadwal ambil.</p>
                </div>
                <div>
                    <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Kontak</p>
                    @if($wa)
                        <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="mt-1 block text-xs font-bold text-brand-800 hover:underline">WA {{ $waTampil }}</a>
                    @endif
                    <p class="mt-0.5 text-[11px] text-ink-soft">Jombang, Jawa Timur</p>
                </div>
            </div>
            <div class="bg-brand-900">
                <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-1 px-4 py-3 text-center sm:flex-row sm:px-6 sm:text-left">
                    <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ember">Madang-O · Sego Sambel Mbak Tatik</p>
                    <p class="text-[10px] text-brand-300">Tugas Pemrograman Web Lanjut</p>
                </div>
            </div>
        </footer>

        <script>
            (function () {
                const els = document.querySelectorAll('.reveal, .reveal-stagger');
                if (!els.length) return;
                if (!('IntersectionObserver' in window)) {
                    els.forEach(el => el.classList.add('is-visible'));
                    return;
                }
                const io = new IntersectionObserver((entries) => {
                    entries.forEach(e => {
                        if (e.isIntersecting) {
                            e.target.classList.add('is-visible');
                            io.unobserve(e.target);
                        }
                    });
                }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
                els.forEach(el => io.observe(el));
                setTimeout(() => els.forEach(el => el.classList.add('is-visible')), 2500);
            })();
        </script>
    </body>
</html>

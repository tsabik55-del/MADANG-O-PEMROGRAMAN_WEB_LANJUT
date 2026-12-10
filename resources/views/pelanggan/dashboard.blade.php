<x-pelanggan-layout title="Menu & Pesan">
    <div x-data="dashboardPelanggan(@js($menuData), @js($kategoriData), @js($userData))"
         x-init="init()"
         class="mx-auto w-full max-w-7xl">

        {{-- ================= SAPAAN ================= --}}
        <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="font-term text-[9px] uppercase tracking-[0.22em] text-ink-faint">Halo, {{ auth()->user()->name }}</p>
                <h1 class="mt-0.5 font-display text-2xl font-extrabold tracking-tight text-ink">
                    Mau makan <span class="marker">apa</span> hari ini?
                </h1>
            </div>
            <p class="rounded-sm border-[1.5px] border-paper-line bg-white px-2.5 py-1 font-term text-[10px] text-ink-soft shadow-[2px_2px_0_0_rgba(27,19,16,0.05)]">
                {{ now()->format('d/m/Y') }}
            </p>
        </div>

        {{-- ================= TOPBAR ================= --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3 border-b-[1.5px] border-paper-line pb-4">
            <div class="flex min-w-0 flex-1 items-center gap-2">
                <div class="relative w-full max-w-xs">
                    <input type="text" x-model="pencarian" placeholder="Cari nasi, lele, tumpeng…"
                           class="w-full rounded-md border-[1.5px] border-paper-line bg-white py-2 pl-9 pr-3 text-xs text-ink shadow-[2px_2px_0_0_rgba(27,19,16,0.05)] focus:border-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-200">
                    <svg class="absolute left-3 top-2.5 h-3.5 w-3.5 text-ink-faint" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                    </svg>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="stamp text-emerald-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                    Pemesanan aktif
                </span>

                <div class="flex items-center gap-1.5 rounded-md border-[1.5px] border-paper-line bg-white px-3 py-1.5 font-term text-[11px] text-ink shadow-[2px_2px_0_0_rgba(27,19,16,0.05)]">
                    <svg class="h-3.5 w-3.5 text-brand-700" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/>
                    </svg>
                    <span x-text="jamRealtime" class="font-bold"></span>
                </div>

                <a :href="waLink" target="_blank" rel="noopener"
                   class="btn-ghost px-3 py-1.5 text-[11px]">
                    <svg class="h-3.5 w-3.5 text-brand-700" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a8 8 0 01-11.6 7.1L4 21l1.9-5.4A8 8 0 1121 12z"/>
                    </svg>
                    <span class="hidden sm:inline">Chat kasir</span>
                </a>

                <button type="button" @click="bukaKeranjang()" class="btn-ink px-3 py-1.5 text-[11px]">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h2l2.4 11.2a2 2 0 002 1.6h7.6a2 2 0 002-1.6L20 8H6"/>
                        <circle cx="10" cy="20" r="1"/><circle cx="17" cy="20" r="1"/>
                    </svg>
                    <span>Pesanan</span>
                    <span class="rounded-sm bg-white px-1.5 py-0.5 font-term text-[10px] font-bold text-brand-800" x-text="totalItem">0</span>
                </button>
            </div>
        </div>

        {{-- ================= BANNER BIODATA ================= --}}
        <template x-if="!biodataLengkap">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-md border-[1.5px] border-paper-line border-l-4 border-l-ember bg-ember-soft p-3">
                <div class="flex items-start gap-2.5">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-ember-deep" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 4l-8 14h19.4l-8-14a1.5 1.5 0 00-2.6 0z"/>
                    </svg>
                    <div>
                        <h4 class="font-display text-xs font-extrabold text-ink">Biodata belum lengkap</h4>
                        <p class="text-[11px] text-ink-soft">Lengkapi nama, nomor WhatsApp, dan alamat agar pesanan bisa diproses.</p>
                    </div>
                </div>
                <button type="button" @click="bukaBiodata()" class="btn-ember whitespace-nowrap px-3 py-1.5 text-[11px]">
                    Lengkapi biodata
                </button>
            </div>
        </template>

        {{-- ================= KATEGORI ================= --}}
        <div class="mb-6">
            <span class="mb-2 block font-term text-[9px] uppercase tracking-[0.2em] text-ink-faint">Kategori menu</span>
            <div class="flex flex-wrap gap-1.5">
                <button type="button" @click="kategoriAktif = 'semua'" class="chip" :data-active="kategoriAktif === 'semua'">
                    <span>🍱</span><span>Semua menu</span>
                </button>

                <template x-for="kat in kategori" :key="kat.id">
                    <button type="button" @click="kategoriAktif = kat.id" class="chip" :data-active="kategoriAktif === kat.id">
                        <span x-text="kat.ikon"></span>
                        <span x-text="kat.nama"></span>
                    </button>
                </template>
            </div>
        </div>

        {{-- ================= GRID MENU ================= --}}
        <div>
            <div class="mb-3 flex items-end justify-between border-b-[1.5px] border-paper-line pb-2">
                <h3 class="font-display text-lg font-extrabold tracking-tight text-ink" x-text="judulKategori"></h3>
                <span class="font-term text-[10px] uppercase tracking-[0.15em] text-ink-faint" x-text="menuTersaring.length + ' item'"></span>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4">
                <template x-for="item in menuTersaring" :key="item.id">
                    <article class="group flex flex-col justify-between overflow-hidden rounded-md border-[1.5px] border-paper-line bg-white shadow-[4px_4px_0_0_rgba(27,19,16,0.06)] transition hover:-translate-y-1 hover:border-brand-700">
                        <div class="relative cursor-pointer overflow-hidden" @click="bukaDetail(item)">
                            <template x-if="item.foto">
                                <img :src="item.foto" :alt="item.nama" class="h-32 w-full object-cover transition duration-500 group-hover:scale-105">
                            </template>
                            <template x-if="!item.foto">
                                <div class="grid h-32 w-full place-items-center bg-paper-deep text-4xl">🍚</div>
                            </template>
                            <template x-if="item.kategoriNama">
                                <span class="absolute left-2 top-2 rounded-sm bg-paper/95 px-2 py-1 font-term text-[9px] font-bold uppercase tracking-[0.1em] text-brand-800" x-text="item.kategoriNama"></span>
                            </template>
                            <span class="price-tag absolute bottom-2 right-2" x-text="formatRupiah(item.harga)"></span>
                            <div class="absolute inset-0 flex items-center justify-center bg-brand-950/40 font-term text-[9px] uppercase tracking-[0.2em] text-white opacity-0 transition group-hover:opacity-100">
                                Lihat deskripsi
                            </div>
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-3">
                            <div>
                                <h4 class="font-display text-sm font-extrabold leading-snug text-ink" x-text="item.nama"></h4>
                                <p class="mt-0.5 line-clamp-2 text-[10px] leading-relaxed text-ink-soft" x-text="item.deskripsi"></p>
                            </div>

                            <div class="mt-2.5 flex items-center justify-between gap-2 border-t border-paper-line pt-2">
                                <span class="font-term text-[9px] uppercase tracking-[0.12em] text-ink-faint">Porsi warung</span>
                                <button type="button" @click.stop="pilihOpsiDanTambah(item)"
                                        class="inline-flex h-7 items-center gap-1 rounded-sm bg-brand-800 px-2.5 text-[10px] font-bold text-white shadow-[2px_2px_0_0_rgba(27,19,16,0.2)] transition hover:bg-brand-700"
                                        :aria-label="'Tambah ' + item.nama">
                                    <span class="text-sm leading-none">+</span> Tambah
                                </button>
                            </div>
                        </div>
                    </article>
                </template>
            </div>

            <template x-if="menuTersaring.length === 0">
                <div class="mt-4 rounded-md border-[1.5px] border-dashed border-paper-line bg-white py-12 text-center">
                    <p class="font-display text-sm font-extrabold text-ink-soft">Menu tidak ditemukan.</p>
                    <p class="mt-1 text-[11px] text-ink-faint">Coba kata kunci atau kategori lain.</p>
                </div>
            </template>
        </div>

        {{-- ================= MODAL DETAIL MENU ================= --}}
        <template x-if="modalDetail">
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" @keydown.escape.window="modalDetail = false">
                <div class="nota w-full max-w-sm overflow-hidden rounded-md">
                    <template x-if="detailItem.foto">
                        <img :src="detailItem.foto" :alt="detailItem.nama" class="h-40 w-full object-cover">
                    </template>
                    <template x-if="!detailItem.foto">
                        <div class="grid h-40 w-full place-items-center bg-paper-deep text-6xl">🍚</div>
                    </template>
                    <div class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="font-display text-lg font-extrabold leading-tight text-ink" x-text="detailItem.nama"></h3>
                            <span class="shrink-0 rounded-sm bg-brand-800 px-2 py-1 font-term text-[11px] font-bold text-white" x-text="formatRupiah(detailItem.harga)"></span>
                        </div>
                        <div class="mt-3 border-l-2 border-ember pl-3 text-xs leading-relaxed text-ink-soft">
                            <p x-text="detailItem.deskripsi || 'Tidak ada deskripsi.'"></p>
                        </div>
                        <div class="mt-4 flex justify-end gap-2">
                            <button type="button" @click="modalDetail = false" class="btn-ghost px-3 py-2 text-xs">Tutup</button>
                            <button type="button" @click="modalDetail = false; pilihOpsiDanTambah(detailItem)" class="btn-ink px-3 py-2 text-xs">Pesan sekarang</button>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        {{-- ================= MODAL KUSTOMISASI ================= --}}
        <template x-if="modalOpsi">
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
                <div class="nota w-full max-w-sm space-y-3 rounded-md p-5">
                    <div class="border-b-[1.5px] border-dashed border-paper-line pb-2">
                        <p class="font-term text-[9px] uppercase tracking-[0.2em] text-ink-faint">Kustomisasi</p>
                        <h3 class="mt-0.5 font-display text-base font-extrabold text-ink" x-text="itemDipilih.nama"></h3>
                    </div>

                    <div>
                        <label class="mb-1 block text-[11px] font-bold text-ink-soft" x-text="itemDipilih.opsi?.label || 'Pilih varian'"></label>
                        <select x-model="opsiKustom[itemDipilih.id]"
                                class="w-full rounded-md border-[1.5px] border-paper-line bg-white p-2 text-xs text-ink focus:border-brand-700 focus:ring-brand-200">
                            <template x-for="ch in (itemDipilih.opsi?.choices || [])" :key="ch.key">
                                <option :value="ch.key" x-text="ch.label + (ch.delta > 0 ? ' (+' + formatRupiah(ch.delta) + ')' : '')"></option>
                            </template>
                        </select>
                    </div>

                    <div class="flex justify-end gap-2 pt-1">
                        <button type="button" @click="modalOpsi = false" class="btn-ghost px-3 py-2 text-xs">Batal</button>
                        <button type="button" @click="konfirmasiTambahKeranjang()" class="btn-ink px-3 py-2 text-xs">Masukkan keranjang</button>
                    </div>
                </div>
            </div>
        </template>

        {{-- ================= MODAL KERANJANG & CHECKOUT ================= --}}
        <template x-if="modalKeranjang">
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
                <div class="nota max-h-[88vh] w-full max-w-md overflow-y-auto rounded-md p-5">
                    <div class="flex items-start justify-between border-b-[1.5px] border-dashed border-paper-line pb-2">
                        <div>
                            <p class="font-term text-[9px] uppercase tracking-[0.2em] text-ink-faint">Nota pesanan</p>
                            <h3 class="mt-0.5 font-display text-base font-extrabold text-ink">Keranjang Anda</h3>
                        </div>
                        <button type="button" @click="modalKeranjang = false" class="grid h-7 w-7 place-items-center rounded-sm border-[1.5px] border-paper-line text-ink-soft hover:bg-paper-deep">✕</button>
                    </div>

                    <template x-if="keranjang.length === 0">
                        <div class="py-8 text-center">
                            <p class="font-display text-sm font-extrabold text-ink-soft">Keranjang masih kosong.</p>
                            <p class="mt-1 text-[11px] text-ink-faint">Pilih menu dulu ya.</p>
                        </div>
                    </template>

                    <template x-if="keranjang.length > 0">
                        <div class="my-3 space-y-3">
                            <template x-for="(k, idx) in keranjang" :key="k.uid">
                                <div class="flex items-center justify-between border-b border-dashed border-paper-line pb-2">
                                    <div class="min-w-0">
                                        <h5 class="truncate text-xs font-bold text-ink" x-text="k.nama"></h5>
                                        <p class="text-[10px] text-ink-faint" x-text="k.opsiLabel || 'Standar'"></p>
                                        <span class="font-term text-xs font-bold text-brand-800" x-text="formatRupiah(k.harga * k.jumlah)"></span>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-1.5">
                                        <button type="button" @click="ubahJumlah(idx, -1)"
                                                class="grid h-6 w-6 place-items-center rounded-sm border-[1.5px] border-paper-line bg-white text-xs font-bold text-ink-soft hover:bg-paper-deep">−</button>
                                        <span class="w-5 text-center font-term text-xs font-bold" x-text="k.jumlah"></span>
                                        <button type="button" @click="ubahJumlah(idx, 1)"
                                                class="grid h-6 w-6 place-items-center rounded-sm bg-brand-800 text-xs font-bold text-white hover:bg-brand-700">+</button>
                                    </div>
                                </div>
                            </template>

                            <div class="space-y-2.5 pt-1">
                                <template x-if="!biodataLengkap">
                                    <button type="button" @click="modalKeranjang = false; bukaBiodata()"
                                            class="w-full rounded-md border-[1.5px] border-paper-line border-l-4 border-l-ember bg-ember-soft px-3 py-2 text-left text-[11px] font-bold text-ink">
                                        Lengkapi biodata dulu (nama, WA, alamat) →
                                    </button>
                                </template>

                                <div>
                                    <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink-faint">Tanggal ambil / kirim</label>
                                    <input type="date" x-model="checkout.tanggal" :min="tanggalMin"
                                           class="w-full rounded-md border-[1.5px] border-paper-line bg-white p-2 text-xs text-ink focus:border-brand-700 focus:ring-brand-200">
                                </div>

                                <div>
                                    <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink-faint">Jam ambil / kirim</label>
                                    <input type="time" x-model="checkout.jam"
                                           class="w-full rounded-md border-[1.5px] border-paper-line bg-white p-2 text-xs text-ink focus:border-brand-700 focus:ring-brand-200">
                                </div>

                                <div>
                                    <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink-faint">Metode pembayaran</label>
                                    <select x-model="checkout.pembayaran"
                                            class="w-full rounded-md border-[1.5px] border-paper-line bg-white p-2 text-xs text-ink focus:border-brand-700 focus:ring-brand-200">
                                        <option value="tunai">Tunai / bayar di kasir</option>
                                        <option value="qris">QRIS (semua bank / e-wallet)</option>
                                        <option value="transfer">Transfer bank</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink-faint">Catatan (opsional)</label>
                                    <textarea x-model="checkout.catatan" rows="2" placeholder="Mis. sambal dipisah"
                                              class="w-full rounded-md border-[1.5px] border-paper-line bg-white p-2 text-xs text-ink focus:border-brand-700 focus:ring-brand-200"></textarea>
                                </div>

                                <div class="flex items-center justify-between border-t-[1.5px] border-dashed border-paper-line pt-2">
                                    <span class="text-xs font-bold text-ink">Total pembayaran</span>
                                    <span class="font-display text-xl font-extrabold text-brand-800" x-text="formatRupiah(subtotal)"></span>
                                </div>

                                <p x-show="pesanGalat" x-cloak class="rounded-sm bg-red-50 px-3 py-2 text-[11px] font-semibold text-red-700" x-text="pesanGalat"></p>

                                <button type="button" @click="prosesCheckout()" :disabled="memproses" class="btn-ember w-full py-2.5 text-xs uppercase tracking-wide disabled:opacity-60">
                                    <span x-show="!memproses">Konfirmasi pesanan</span>
                                    <span x-show="memproses" x-cloak>Memproses…</span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </template>

        {{-- ================= MODAL QRIS ================= --}}
        <template x-if="modalQRIS">
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
                <div class="nota nota-tear w-full max-w-xs space-y-3 rounded-md p-5 text-center">
                    <div class="border-b-[1.5px] border-dashed border-paper-line pb-2">
                        <p class="font-term text-[9px] uppercase tracking-[0.22em] text-ink-faint">Pembayaran</p>
                        <h3 class="mt-0.5 font-display text-lg font-extrabold text-ink">QRIS</h3>
                    </div>

                    <div class="rounded-md border-[1.5px] border-paper-line bg-white p-3">
                        <div class="mx-auto grid h-44 w-44 place-items-center overflow-hidden rounded-sm border border-paper-line bg-white">
                            <template x-if="qrisImage">
                                <img :src="qrisImage" alt="QRIS Madang O" class="h-full w-full object-contain" loading="eager" fetchpriority="high">
                            </template>
                            <template x-if="!qrisImage">
                                <div class="font-term text-[10px] uppercase tracking-wider text-ink-faint">Memuat QR…</div>
                            </template>
                        </div>
                        <p class="mt-2 text-[10px] text-ink-faint">Scan dengan m-banking / e-wallet</p>
                    </div>

                    <div class="flex items-end justify-between border-t border-paper-line pt-2 text-left">
                        <div>
                            <span class="block font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Total</span>
                            <span class="font-display text-xl font-extrabold text-brand-800" x-text="formatRupiah(pesananTerakhir.total || 0)"></span>
                        </div>
                        <span class="font-term text-[10px] text-ink-soft" x-text="'#' + (pesananTerakhir.nomor || '-')"></span>
                    </div>

                    <button type="button" @click="konfirmasiBayar()" :disabled="memproses" class="btn-ink w-full py-2.5 text-xs disabled:opacity-60">
                        Konfirmasi sudah bayar
                    </button>
                </div>
            </div>
        </template>

        {{-- ================= MODAL STATUS PESANAN ================= --}}
        <template x-if="modalStatus">
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
                <div class="nota w-full max-w-sm space-y-3 rounded-md p-5 text-center">
                    <div class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-brand-100 text-brand-800">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <h3 class="font-display text-base font-extrabold text-ink" x-text="pesanStatusJudul"></h3>
                    <p class="text-xs text-ink-soft" x-text="pesanStatusIsi"></p>
                    <p class="inline-block border-[1.5px] border-dashed border-paper-line px-3 py-1 font-term text-[10px] uppercase tracking-[0.15em] text-brand-800" x-text="'No. ' + (pesananTerakhir.nomor || '-')"></p>

                    <a :href="pesananTerakhir.detail_url || '#'" class="btn-ink block w-full py-2.5 text-xs">
                        Lihat detail pesanan
                    </a>
                    <button type="button" @click="modalStatus = false" class="btn-ghost w-full py-2 text-xs">
                        Kembali ke menu
                    </button>
                </div>
            </div>
        </template>

        {{-- ================= MODAL RIWAYAT ================= --}}
        <template x-if="modalRiwayat">
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
                <div class="nota max-h-[85vh] w-full max-w-md overflow-y-auto rounded-md p-5">
                    <div class="flex items-start justify-between border-b-[1.5px] border-dashed border-paper-line pb-2">
                        <div>
                            <p class="font-term text-[9px] uppercase tracking-[0.2em] text-ink-faint">Arsip nota</p>
                            <h3 class="mt-0.5 font-display text-base font-extrabold text-ink">Riwayat pesanan</h3>
                        </div>
                        <button type="button" @click="modalRiwayat = false" class="grid h-7 w-7 place-items-center rounded-sm border-[1.5px] border-paper-line text-ink-soft hover:bg-paper-deep">✕</button>
                    </div>

                    <div x-show="memuatRiwayat" x-cloak class="py-8 text-center font-term text-[10px] uppercase tracking-wider text-ink-faint">Memuat riwayat…</div>

                    <template x-if="!memuatRiwayat && riwayat.length === 0">
                        <div class="py-8 text-center">
                            <p class="font-display text-sm font-extrabold text-ink-soft">Belum ada pesanan.</p>
                        </div>
                    </template>

                    <div class="my-3 space-y-4">
                        <template x-for="r in riwayat" :key="r.id">
                            <div class="border-b-[1.5px] border-dashed border-paper-line pb-3">
                                <div class="flex items-center justify-between">
                                    <span class="font-term text-xs font-bold text-ink" x-text="'#' + r.nomor"></span>
                                    <span class="stamp text-brand-800" x-text="labelStatus(r.status)"></span>
                                </div>
                                <div class="mt-1.5 space-y-0.5 text-[10px] text-ink-soft">
                                    <p x-text="'Ambil: ' + (r.tanggal || '-') + ' ' + (r.jam || '')"></p>
                                    <p x-text="'Metode: ' + labelBayar(r.metode)"></p>
                                </div>
                                <template x-if="r.items && r.items.length">
                                    <ul class="mt-2 space-y-0.5 border-t border-paper-line pt-1.5 text-[10px] text-ink-soft">
                                        <template x-for="(it, i) in r.items" :key="i">
                                            <li class="flex justify-between gap-2">
                                                <span class="truncate">
                                                    <span x-text="it.jumlah + '× ' + it.nama"></span>
                                                    <span class="text-ink-faint" x-text="it.opsi ? ' — ' + it.opsi : ''"></span>
                                                </span>
                                                <span class="shrink-0 font-term" x-text="formatRupiah(it.subtotal)"></span>
                                            </li>
                                        </template>
                                    </ul>
                                </template>
                                <div class="mt-2 flex items-center justify-between">
                                    <a :href="r.detail_url" class="font-term text-[10px] font-bold uppercase tracking-wider text-brand-800 underline">Lihat detail →</a>
                                    <span class="font-term text-xs font-bold text-brand-800" x-text="formatRupiah(r.total)"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </template>

        {{-- ================= MODAL BIODATA ================= --}}
        <template x-if="modalBiodata">
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
                <div class="nota w-full max-w-sm space-y-2.5 rounded-md p-5">
                    <div class="border-b-[1.5px] border-dashed border-paper-line pb-2">
                        <p class="font-term text-[9px] uppercase tracking-[0.2em] text-ink-faint">Data pengiriman</p>
                        <h3 class="mt-0.5 font-display text-base font-extrabold text-ink">Lengkapi biodata</h3>
                    </div>

                    <div>
                        <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink-faint">Nama lengkap</label>
                        <input type="text" x-model="biodata.name" class="w-full rounded-md border-[1.5px] border-paper-line bg-white p-2 text-xs text-ink focus:border-brand-700 focus:ring-brand-200">
                    </div>
                    <div>
                        <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink-faint">No. WhatsApp</label>
                        <input type="tel" x-model="biodata.wa" placeholder="08xxxxxxxxxx" class="w-full rounded-md border-[1.5px] border-paper-line bg-white p-2 text-xs text-ink focus:border-brand-700 focus:ring-brand-200">
                    </div>
                    <div>
                        <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink-faint">Alamat pengiriman</label>
                        <textarea x-model="biodata.alamat" placeholder="Jalan, RT/RW, kelurahan…" class="h-16 w-full rounded-md border-[1.5px] border-paper-line bg-white p-2 text-xs text-ink focus:border-brand-700 focus:ring-brand-200"></textarea>
                    </div>

                    <p x-show="galatBiodata" x-cloak class="rounded-sm bg-red-50 px-3 py-2 text-[11px] font-semibold text-red-700" x-text="galatBiodata"></p>

                    <div class="flex justify-end gap-2 pt-1">
                        <button type="button" @click="modalBiodata = false" class="btn-ghost px-3 py-2 text-xs">Batal</button>
                        <button type="button" @click="simpanBiodata()" :disabled="memproses" class="btn-ink px-3 py-2 text-xs disabled:opacity-60">Simpan</button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    @push('scripts')
    <script>
        window.MADANGO_CART_KEY = 'madango_cart_{{ Auth::id() }}';

        window.MADANGO_URLS = {
            store: '{{ route('pelanggan.orders.store') }}',
            data: '{{ route('pelanggan.orders.data') }}',
            profile: '{{ route('pelanggan.profile.update') }}',
            qris: '{{ route('pelanggan.orders.qris', ['order' => '__ID__']) }}',
            bayar: '{{ route('pelanggan.orders.bayar', ['order' => '__ID__']) }}',
            whatsapp: '{{ config('madang.whatsapp') }}',
        };

        function dashboardPelanggan(menuAwal, kategoriAwal, userAwal) {
            return {
                menu: menuAwal || [],
                kategori: kategoriAwal || [],
                user: userAwal || { name: '', email: '', wa: '', alamat: '' },

                kategoriAktif: 'semua',
                pencarian: '',
                jamRealtime: '',

                modalDetail: false,
                modalOpsi: false,
                modalKeranjang: false,
                modalRiwayat: false,
                modalBiodata: false,
                modalQRIS: false,
                modalStatus: false,

                detailItem: {},
                itemDipilih: {},
                opsiKustom: {},

                keranjang: [],
                riwayat: [],
                memuatRiwayat: false,

                checkout: { tanggal: '', jam: '', pembayaran: 'tunai', catatan: '' },
                biodata: { name: '', wa: '', alamat: '' },

                pesananTerakhir: {},
                qrisImage: '',
                pesanGalat: '',
                galatBiodata: '',
                memproses: false,
                pesanStatusJudul: '',
                pesanStatusIsi: '',

                init() {
                    this.muatJam();
                    setInterval(() => this.muatJam(), 1000);

                    this.biodata = { name: this.user.name, wa: this.user.wa, alamat: this.user.alamat };

                    // Tanggal default hari ini, jam default satu jam ke depan.
                    const sekarang = new Date();
                    const lebih = new Date(sekarang.getTime() + 60 * 60 * 1000);
                    this.checkout.tanggal = lebih.toISOString().slice(0, 10);
                    this.checkout.jam = String(lebih.getHours()).padStart(2, '0') + ':' + String(lebih.getMinutes()).padStart(2, '0');

                    this.muatKeranjang();
                    this.$watch('keranjang', () => this.simpanKeranjang());
                },

                // ---------- util ----------
                formatRupiah(angka) {
                    return new Intl.NumberFormat('id-ID', {
                        style: 'currency', currency: 'IDR', maximumFractionDigits: 0,
                    }).format(Number(angka) || 0);
                },

                muatJam() {
                    this.jamRealtime = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                },

                labelStatus(status) {
                    const peta = {
                        menunggu_pembayaran: 'Menunggu Pembayaran',
                        diproses: 'Diproses',
                        siap: 'Siap Diambil',
                        dikirim: 'Dikirim',
                        selesai: 'Selesai',
                        dibatalkan: 'Dibatalkan',
                    };
                    return peta[status] || status || '-';
                },

                labelBayar(metode) {
                    const peta = { tunai: 'Tunai', transfer: 'Transfer', qris: 'QRIS' };
                    return peta[metode] || metode || '-';
                },

                get waLink() {
                    const nomor = String(window.MADANGO_URLS.whatsapp || '').replace(/\D/g, '');
                    const teks = encodeURIComponent('Halo Kasir Sego Sambel Mbak Tatik, saya mau bertanya soal pesanan saya.');
                    return nomor ? ('https://wa.me/' + nomor + '?text=' + teks) : '#';
                },

                // ---------- filter ----------
                get menuTersaring() {
                    const q = this.pencarian.trim().toLowerCase();
                    return this.menu.filter((item) => {
                        const cocokKategori = this.kategoriAktif === 'semua' || item.kategori === this.kategoriAktif;
                        const cocokCari = q === ''
                            || String(item.nama).toLowerCase().includes(q)
                            || String(item.deskripsi).toLowerCase().includes(q);
                        return cocokKategori && cocokCari;
                    });
                },

                get judulKategori() {
                    if (this.kategoriAktif === 'semua') return 'Semua Menu';
                    const kat = this.kategori.find((k) => k.id === this.kategoriAktif);
                    return kat ? 'Kategori: ' + kat.nama : 'Daftar Menu';
                },

                get tanggalMin() {
                    return new Date().toISOString().slice(0, 10);
                },

                // ---------- keranjang ----------
                get totalItem() {
                    return this.keranjang.reduce((akum, k) => akum + k.jumlah, 0);
                },

                get subtotal() {
                    return this.keranjang.reduce((akum, k) => akum + k.harga * k.jumlah, 0);
                },

                get biodataLengkap() {
                    return Boolean(this.user.wa && this.user.alamat && this.user.name);
                },

                muatKeranjang() {
                    try {
                        const mentah = JSON.parse(localStorage.getItem(window.MADANGO_CART_KEY) || '[]');
                        if (!Array.isArray(mentah)) return;
                        this.keranjang = mentah.filter((k) => k && Number(k.id) && Number(k.jumlah) > 0).map((k) => ({
                            uid: String(k.id) + '|' + (k.opsiKey || ''),
                            id: Number(k.id),
                            nama: String(k.nama || 'Menu'),
                            harga: Number(k.harga) || 0,
                            jumlah: Number(k.jumlah),
                            opsiKey: k.opsiKey || null,
                            opsiLabel: k.opsiLabel || null,
                        }));
                    } catch (e) {
                        localStorage.removeItem(window.MADANGO_CART_KEY);
                        this.keranjang = [];
                    }
                },

                simpanKeranjang() {
                    try {
                        localStorage.setItem(window.MADANGO_CART_KEY, JSON.stringify(this.keranjang));
                    } catch (e) {
                        // localStorage penuh / mode privat — abaikan.
                    }
                },

                bukaDetail(item) {
                    this.detailItem = item;
                    this.modalDetail = true;
                },

                pilihOpsiDanTambah(item) {
                    this.pesanGalat = '';
                    if (item.opsi && Array.isArray(item.opsi.choices) && item.opsi.choices.length) {
                        this.itemDipilih = item;
                        if (!this.opsiKustom[item.id]) {
                            this.opsiKustom[item.id] = item.opsi.choices[0].key;
                        }
                        this.modalOpsi = true;
                    } else {
                        this.tambahKeKeranjang(item, null);
                    }
                },

                konfirmasiTambahKeranjang() {
                    const item = this.itemDipilih;
                    const key = this.opsiKustom[item.id];
                    const pilihan = (item.opsi?.choices || []).find((c) => c.key === key) || null;
                    this.modalOpsi = false;
                    this.tambahKeKeranjang(item, pilihan);
                },

                tambahKeKeranjang(item, pilihan) {
                    const uid = String(item.id) + '|' + (pilihan ? pilihan.key : '');
                    const harga = Number(item.harga) + (pilihan ? Number(pilihan.delta || 0) : 0);
                    const ada = this.keranjang.find((k) => k.uid === uid);

                    if (ada) {
                        ada.jumlah += 1;
                    } else {
                        this.keranjang.push({
                            uid: uid,
                            id: item.id,
                            nama: item.nama,
                            harga: harga,
                            jumlah: 1,
                            opsiKey: pilihan ? pilihan.key : null,
                            opsiLabel: pilihan ? pilihan.label : null,
                        });
                    }

                    this.simpanKeranjang();
                    this.bukaKeranjang();
                },

                ubahJumlah(idx, delta) {
                    const baris = this.keranjang[idx];
                    if (!baris) return;
                    baris.jumlah += delta;
                    if (baris.jumlah <= 0) {
                        this.keranjang.splice(idx, 1);
                    }
                },

                bukaKeranjang() {
                    this.pesanGalat = '';
                    this.modalKeranjang = true;
                },

                bukaBiodata() {
                    this.galatBiodata = '';
                    this.biodata = { name: this.user.name, wa: this.user.wa, alamat: this.user.alamat };
                    this.modalBiodata = true;
                },

                // ---------- checkout ----------
                async prosesCheckout() {
                    this.pesanGalat = '';

                    if (this.keranjang.length === 0) {
                        this.pesanGalat = 'Keranjang masih kosong.';
                        return;
                    }
                    if (!this.biodataLengkap) {
                        this.modalKeranjang = false;
                        this.bukaBiodata();
                        return;
                    }
                    if (!this.checkout.tanggal || !this.checkout.jam) {
                        this.pesanGalat = 'Silakan pilih tanggal dan jam terlebih dahulu.';
                        return;
                    }

                    const waktu = new Date(this.checkout.tanggal + 'T' + this.checkout.jam + ':00');
                    if (isNaN(waktu.getTime()) || waktu <= new Date()) {
                        this.pesanGalat = 'Waktu ambil harus di masa depan.';
                        return;
                    }

                    this.memproses = true;

                    try {
                        const isi = new FormData();
                        isi.append('customer_name', this.user.name);
                        isi.append('phone', this.user.wa);
                        isi.append('pickup_datetime', this.checkout.tanggal + 'T' + this.checkout.jam);
                        isi.append('payment_method', this.checkout.pembayaran);
                        isi.append('notes', [this.user.alamat, this.checkout.catatan].filter(Boolean).join(' | '));
                        isi.append('cart_data', JSON.stringify(this.keranjang.map((k) => ({
                            id: k.id, quantity: k.jumlah, option: k.opsiKey,
                        }))));

                        const res = await fetch(window.MADANGO_URLS.store, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: isi,
                        });

                        const data = await res.json().catch(() => ({}));

                        if (!res.ok) {
                            const galatValidasi = data.errors ? Object.values(data.errors)[0][0] : null;
                            this.pesanGalat = data.message || galatValidasi || 'Pesanan gagal dibuat.';
                            return;
                        }

                        this.pesananTerakhir = data.order || {};
                        this.keranjang = [];
                        this.simpanKeranjang();
                        this.modalKeranjang = false;

                        if (this.checkout.pembayaran === 'tunai') {
                            this.pesanStatusJudul = 'Pesanan Diterima!';
                            this.pesanStatusIsi = 'Silakan bayar di kasir saat mengambil pesanan.';
                            this.modalStatus = true;
                        } else {
                            await this.bukaQris();
                        }
                    } catch (e) {
                        this.pesanGalat = 'Tidak dapat menghubungi server. Periksa koneksi Anda.';
                    } finally {
                        this.memproses = false;
                    }
                },

                async bukaQris() {
                    this.qrisImage = '';
                    this.modalQRIS = true;

                    // Tampilkan gambar QRIS statis langsung agar tidak terasa lama menunggu fetch.
                    this.qrisImage = "{{ asset('image/qris.jpg') }}";

                    // Tetap ambil endpoint untuk validasi status/pesanan (tanpa memblokir tampilan QR).
                    try {
                        const res = await fetch(window.MADANGO_URLS.qris.replace('__ID__', this.pesananTerakhir.id), {
                            headers: { 'Accept': 'application/json' },
                        });
                        const data = await res.json().catch(() => ({}));
                        if (res.ok && data.image_url) {
                            this.qrisImage = data.image_url;
                        } else if (!res.ok && data.message) {
                            this.pesanGalat = data.message;
                        }
                    } catch (e) {
                        // Biarkan gambar statis tetap tampil.
                    }
                },

                async konfirmasiBayar() {
                    this.memproses = true;

                    try {
                        const res = await fetch(window.MADANGO_URLS.bayar.replace('__ID__', this.pesananTerakhir.id), {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                        });
                        const data = await res.json().catch(() => ({}));

                        this.modalQRIS = false;
                        this.pesanStatusJudul = 'Pembayaran Diterima';
                        this.pesanStatusIsi = data.message || 'Pembayaran akan diverifikasi kasir.';
                        this.modalStatus = true;
                    } catch (e) {
                        this.pesanGalat = 'Konfirmasi gagal. Coba lagi.';
                    } finally {
                        this.memproses = false;
                    }
                },

                // ---------- riwayat ----------
                async bukaRiwayat() {
                    this.modalRiwayat = true;
                    this.memuatRiwayat = true;

                    try {
                        const res = await fetch(window.MADANGO_URLS.data, { headers: { 'Accept': 'application/json' } });
                        const data = await res.json().catch(() => ({ orders: [] }));
                        this.riwayat = Array.isArray(data.orders) ? data.orders : [];
                    } catch (e) {
                        this.riwayat = [];
                    } finally {
                        this.memuatRiwayat = false;
                    }
                },

                // ---------- biodata ----------
                async simpanBiodata() {
                    this.galatBiodata = '';

                    if (!this.biodata.name || !this.biodata.wa || !this.biodata.alamat) {
                        this.galatBiodata = 'Mohon lengkapi semua kolom.';
                        return;
                    }

                    this.memproses = true;

                    try {
                        const isi = new FormData();
                        isi.append('name', this.biodata.name);
                        isi.append('wa_number', this.biodata.wa);
                        isi.append('address', this.biodata.alamat);
                        isi.append('_method', 'PATCH');

                        const res = await fetch(window.MADANGO_URLS.profile, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: isi,
                        });

                        const data = await res.json().catch(() => ({}));

                        if (!res.ok) {
                            const galatValidasi = data.errors ? Object.values(data.errors)[0][0] : null;
                            this.galatBiodata = data.message || galatValidasi || 'Biodata gagal disimpan.';
                            return;
                        }

                        if (data.user) {
                            this.user = data.user;
                        }
                        this.modalBiodata = false;
                    } catch (e) {
                        this.galatBiodata = 'Tidak dapat menghubungi server.';
                    } finally {
                        this.memproses = false;
                    }
                },
            };
        }
    </script>
    @endpush
</x-pelanggan-layout>

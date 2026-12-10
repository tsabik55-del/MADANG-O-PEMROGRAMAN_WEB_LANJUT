<x-guest-layout>
    <div class="mb-6">
        <p class="font-term text-[9px] uppercase tracking-[0.22em] text-ink-faint">Verifikasi email</p>
        <h1 class="mt-1 font-display text-2xl font-extrabold tracking-tight text-ink">Cek email kamu</h1>
        <p class="mt-1 text-xs leading-relaxed text-ink-soft">
            Kami sudah mengirim tautan verifikasi. Klik tautan di email untuk mulai memesan. Belum menerima email?
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-md border-[1.5px] border-emerald-300 bg-emerald-50 px-3 py-2 text-[11px] font-semibold text-emerald-900">
            Tautan verifikasi baru sudah dikirim ke emailmu.
        </div>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>
                Kirim ulang email
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="link-ink text-xs">
                Keluar
            </button>
        </form>
    </div>
</x-guest-layout>

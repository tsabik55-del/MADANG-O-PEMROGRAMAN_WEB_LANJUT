<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="font-term text-[9px] uppercase tracking-[0.22em] text-ink-faint">Akun</p>
                <h2 class="mt-0.5 font-display text-2xl font-extrabold tracking-tight text-ink">Profil saya</h2>
                <p class="mt-0.5 text-xs text-ink-soft">{{ auth()->user()->email }}</p>
            </div>
            <span class="stamp text-brand-800">{{ ucfirst(auth()->user()->role) }}</span>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl space-y-5 px-4 py-8 sm:px-6 lg:px-8">
        <div class="panel p-5 sm:p-6">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="panel p-5 sm:p-6">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="panel panel-alert p-5 sm:p-6">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>

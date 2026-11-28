@php
    $user = auth()->user();
    $name = $user->name ?? 'Admin';
    $email = $user->email ?? 'admin@example.com';
@endphp

<div class="sticky top-0 z-20 -mt-4 bg-stone-100 pb-4 pt-4">
    <header class="flex items-center justify-between gap-4 rounded-2xl bg-white px-5 py-3 shadow-sm ring-1 ring-zinc-200/70">
        <div class="flex flex-1 items-center gap-3">
            <button @click="sidebarOpen = true" class="rounded-lg p-2 hover:bg-stone-100 lg:hidden" aria-label="Buka menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <form action="#" method="GET"
                  class="flex w-full max-w-sm items-center gap-2 rounded-full bg-stone-100 px-4 py-2 ring-1 ring-transparent focus-within:ring-amber-400">
                <svg class="h-4 w-4 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3-3"/>
                </svg>
                <input type="search" name="q" placeholder="Cari kendaraan, driver, booking..."
                       class="w-full bg-transparent text-sm outline-none placeholder:text-zinc-400">
            </form>
        </div>

        <div class="flex items-center gap-4">
            {{-- Notifikasi --}}
            <button class="relative rounded-full p-2 text-zinc-500 transition hover:bg-stone-100" aria-label="Notifikasi">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0"/>
                </svg>
                <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-amber-500 ring-2 ring-white"></span>
            </button>

            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-zinc-900 text-sm font-semibold text-amber-400">
                    {{ strtoupper(substr($name, 0, 1)) }}
                </div>
                <div class="hidden leading-tight sm:block">
                    <p class="text-sm font-semibold">{{ $name }}</p>
                    <p class="text-xs text-zinc-500">{{ $email }}</p>
                </div>
            </div>
        </div>
    </header>
</div>
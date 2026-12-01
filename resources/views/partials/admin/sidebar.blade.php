@php
    
    $link = function (array $names) {
        foreach ($names as $name) {
            if (Route::has($name)) {
                return route($name);
            }
        }
        return '#';
    };

    $menu = [
        [
            'label'  => 'Dashboard',
            'routes' => ['admin.dashboard', 'dashboard'],
            'match'  => ['admin.dashboard', 'dashboard'],
            'icon'   => 'M3 12l9-9 9 9M5 10v10h14V10',
        ],
        [
            'label'  => 'Kendaraan',
            'routes' => ['admin.kendaraan.index'],
            'match'  => ['admin.kendaraan.*'],
            'icon'   => 'M5 17h14M6 17l1-6h10l1 6M8 17v2m8-2v2',
        ],
        [
            'label'  => 'Driver',
            'routes' => ['drivers.index'],
            'match'  => ['drivers.index*'],
            'icon'   => 'M12 12a4 4 0 100-8 4 4 0 000 8zm-7 9a7 7 0 0114 0',
        ],
        [
            'label'  => 'Paket Rental',
            'routes' => ['paket.index'],
            'match'  => ['paket.index*'],
            'icon'   => 'M20 7l-8-4-8 4v10l8 4 8-4V7z',
        ],
         [
            'label'  => 'Bengkel',
            'routes' => ['bengkel.index'],
            'match'  => ['bengkel.index*'],
            'icon'   => 'M20 7l-8-4-8 4v10l8 4 8-4V7z',
        ],

    ];

    $general = [
        ['label' => 'Settings', 'icon' => 'M12 15a3 3 0 100-6 3 3 0 000 6zM19 12a7 7 0 11-14 0 7 7 0 0114 0z'],
        ['label' => 'Kontak',   'icon' => 'M3 8l9 6 9-6M5 6h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z'],
        ['label' => 'Logout',   'icon' => 'M15 12H3m0 0l4-4m-4 4l4 4M10 5V4a1 1 0 011-1h8a1 1 0 011 1v16a1 1 0 01-1 1h-8a1 1 0 01-1-1v-1'],
    ];
@endphp

<div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
     class="fixed inset-0 z-30 bg-black/50 lg:hidden" style="display:none"></div>

<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    class="fixed inset-y-4 left-4 z-40 flex w-60 flex-col overflow-y-auto rounded-2xl bg-white p-5 text-black shadow-sm ring-1 ring-zinc-200/70 transition-transform
           lg:sticky lg:inset-auto lg:top-4 lg:z-auto lg:h-[calc(100vh-2rem)] lg:shrink-0 lg:self-start">

   
    <a href="{{ $link($menu[0]['routes']) }}" class="mb-8 flex items-center gap-3">
        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-400 text-white">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14M6 17l1-6h10l1 6M8 17v2m8-2v2"/>
            </svg>
        </span>
        <span class="text-lg font-bold tracking-widest text-black">HITAM</span>
    </a>

    
    <p class="mb-3 px-3 text-[11px] font-semibold uppercase tracking-widest text-black">Menu</p>
    <nav class="space-y-1">
        @foreach ($menu as $item)
            @php
                $isActive = ! empty($item['match']) && request()->routeIs(...$item['match']);
            @endphp
            <a href="{{ $link($item['routes']) }}"
               @if($isActive) aria-current="page" @endif
               @class([
                'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition',
                'bg-amber-400 font-semibold text-white shadow-lg shadow-amber-400/30' => $isActive,
                'text-black hover:bg-stone-100' => ! $isActive,
            ])>
                <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                </svg>
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    
    <p class="mb-3 mt-8 px-3 text-[11px] font-semibold uppercase tracking-widest text-black">General</p>
    <nav class="space-y-1">
        @foreach ($general as $item)
            <a href="#" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-black transition hover:bg-stone-100">
                <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                </svg>
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

 
    {{-- <div class="mt-auto rounded-xl bg-stone-100 p-4">
        <p class="text-sm font-semibold text-black">Butuh bantuan?</p>
        <p class="mt-1 text-xs text-black/60">Hubungi tim support kapan saja.</p>
        <a href="#" class="mt-3 block rounded-lg bg-amber-400 py-2 text-center text-xs font-semibold text-white transition hover:bg-amber-500">
            Hubungi Kami
        </a>
    </div> --}}
</aside>
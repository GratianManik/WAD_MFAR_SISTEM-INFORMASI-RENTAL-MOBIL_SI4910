@props(['label', 'value' => 0, 'icon', 'trend' => null])

<div {{ $attributes->class('relative overflow-hidden rounded-2xl bg-white p-5 text-black shadow-sm ring-1 ring-zinc-200/70 transition hover:-translate-y-0.5 hover:shadow-md') }}>
    <div class="flex items-start justify-between">
        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/>
            </svg>
        </span>

        @if ($trend)
            <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-700">
                {{ $trend }}
            </span>
        @endif
    </div>

    <p class="mt-5 text-sm text-zinc-500">{{ $label }}</p>
    <p class="mt-1 text-3xl font-bold tracking-tight text-black">{{ $value }}</p>
</div>
@php
    $isActive = request()->routeIs($item['active']);
    $href = Route::has($item['route']) ? route($item['route']) : '#';
@endphp

<a href="{{ $href }}"
   @class([
       'flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition',
       'bg-gray-900 font-medium text-white' => $isActive,
       'text-gray-600 hover:bg-gray-200'    => ! $isActive,
   ])>
    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
    </svg>
    {{ $item['label'] }}
</a>
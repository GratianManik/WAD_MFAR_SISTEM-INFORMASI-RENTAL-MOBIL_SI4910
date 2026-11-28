@vite(['resources/css/app.css', 'resources/js/app.js'])
<body class="bg-stone-100 text-zinc-900 antialiased">
    <div x-data="{ sidebarOpen: false }" class="flex min-h-screen gap-4 p-4">

        @include('partials.admin.sidebar')

        <div class="flex min-w-0 flex-1 flex-col gap-4">
            @include('partials.admin.topbar')

            <main class="flex-1">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js" defer></script>
</body>
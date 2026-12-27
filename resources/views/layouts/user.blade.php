<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Car Rent</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>body { font-family: Inter, system-ui, sans-serif; }</style>
</head>
<body class="flex min-h-screen flex-col bg-zinc-100 text-zinc-800">
  <header class="border-b border-zinc-200 bg-white">
    <div class="flex min-h-[4rem] w-full flex-wrap items-center gap-x-10 px-6 md:h-16 md:flex-nowrap">
      <a href="{{ route('sewa.index') }}" class="text-xl font-bold">Car Rent</a>

      <nav class="flex gap-6 text-sm">
        {{-- <a href="{{ route('home') }}">Beranda</a> --}}
        {{-- <a href="{{ route('sewa.index') }}">Mobil</a> --}}
        @yield('nav_extra')
      </nav>

      <div class="ml-auto flex items-center gap-4 text-sm">
        @hasSection('topbar')
          <div class="w-48 sm:w-80 [&>div]:m-0">@yield('topbar')</div>
        @endif

        @auth
          <span class="hidden lg:block">{{ auth()->user()->name }}</span>
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-medium text-blue-600">Logout</button>
          </form>
        @else
          <a href="{{ route('login') }}">Login</a>
        @endauth
      </div>
    </div>
  </header>

  <main class="flex-1 @yield('main_class', 'mx-auto w-full max-w-6xl px-5 py-10')">@yield('content')</main>
  @yield('footer')
</body>
</html>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Job Board {{ isset($title) ? "- " . "$title" : "" }}</title>
            <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    </head>
<body>

    <!-- Navbar -->
    <nav class="bg-slate-800 text-white shadow-md">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-6">

            <!-- Logo -->
            <a href="/" class="text-2xl font-bold text-indigo-400">
                ≋
            </a>

            <!-- Navigation Links -->
            <div class="flex items-center gap-2">
              <x-nav-link href="/" :active="request()->is('/')">Dashborad</x-nav-link>
              <x-nav-link href="about" :active="request()->is('about')">About</x-nav-link>
              <x-nav-link href="contact" :active="request()->is('contact')">Contact</x-nav-link>
              <x-nav-link href="me" :active="request()->is('me')">Me</x-nav-link>
            </div>

            <!-- Right Side -->
            <div class="flex items-center gap-5">
                <button type="button" aria-label="Notifications"
                        class="text-xl text-gray-300 hover:text-white">
                    ♧
                </button>

                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-500 font-bold">
                    M
                </div>
            </div>

        </div>
    </nav>
    @if (isset($title))
    <header>
      <h1 class="text-3xl font-bold tracking-tight text-gray-900">{{ $title }}</h1>
    </header>
    @endif
    <!-- Page Content -->
    <main class="mx-auto max-w-6xl border-t border-gray-200 px-6 py-8">
        {{ $slot }}
    </main>
</body>
</html>

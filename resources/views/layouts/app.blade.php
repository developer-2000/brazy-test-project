<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'brazy')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 antialiased">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <a href="{{ route('home') }}" class="text-lg font-semibold">brazy</a>
            <nav class="flex gap-6 text-sm text-gray-600"></nav>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-6 py-10">
        @yield('content')
    </main>
</body>
</html>

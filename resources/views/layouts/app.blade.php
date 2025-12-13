<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <h1 class="text-2xl font-bold">
                <a href="/">{{ config('app.name', 'Laravel') }}</a>
            </h1>
            <nav class="space-x-4">
                <a href="/" class="text-blue-600 hover:underline">Home</a>
                <a href="{{ route('leverancier.index') }}" class="text-blue-600 hover:underline">Leveranciers</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="mt-12 py-6 text-center text-sm text-gray-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            &copy; {{ date('Y') }} Jamin opdracht
        </div>
    </footer>
</body>
</html>

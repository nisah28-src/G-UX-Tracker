<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Gelanggang' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-navbar />
</head>
<body class="flex min-h-screen flex-col bg-neutral-950 text-neutral-100">
    <main class="mx-auto w-full max-w-6xl flex-1 p-6">
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
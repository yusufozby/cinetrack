<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Reel Sinema</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-neutral-950 text-neutral-200 antialiased">
    <div class="flex min-h-screen items-center justify-center bg-[radial-gradient(ellipse_at_top,_rgba(220,38,38,0.15),_transparent_60%)] px-4 py-10">
        <div class="w-full max-w-md">
            <a href="{{ route('movies.index') }}" class="mb-8 block text-center text-3xl font-bold tracking-tight text-white">
                REEL<span class="text-red-600">.</span>
            </a>

            <div class="rounded-2xl border border-neutral-800 bg-neutral-900 p-8 shadow-2xl">
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>

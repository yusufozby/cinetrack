<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Reel Sinema')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>[x-cloak]{display:none !important}</style>
</head>
<style>
/* Renkler orijinal sayfadaki gibi; burada sadece koltuk şekilleri var */
#seat-picker .seat-button,
#seat-picker button[disabled]:not(#submit-button) {
    position: relative;
    border-radius: 12px 12px 5px 5px;
    box-shadow: inset 0 -7px 0 #0006;
    transition: none;
}

/* Kolçaklar */
#seat-picker .seat-button::before,
#seat-picker .seat-button::after {
    content: "";
    position: absolute;
    bottom: -3px;
    width: 7px;
    height: 20px;
    border-radius: 4px;
    background: inherit;
    filter: brightness(1.45);
}
#seat-picker .seat-button::before { left: -3px; }
#seat-picker .seat-button::after { right: -3px; }

/* Dolu koltuk: oturan seyirci */
#seat-picker button[disabled]:not(#submit-button) { font-size: 0; }
#seat-picker button[disabled]:not(#submit-button)::before,
#seat-picker button[disabled]:not(#submit-button)::after {
    content: "";
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    background: #737373;
}
/* kafa */
#seat-picker button[disabled]:not(#submit-button)::before {
    top: 4px;
    width: 14px;
    height: 14px;
    border-radius: 50%;
}
/* omuzlar */
#seat-picker button[disabled]:not(#submit-button)::after {
    bottom: 4px;
    width: 26px;
    height: 13px;
    border-radius: 13px 13px 3px 3px;
}
</style>
<body class="min-h-screen bg-neutral-950 text-neutral-200 antialiased">

    @php
        $navLinks = [
            ['label' => 'Filmler',    'route' => 'movies.index',    'active' => 'movies.*'],
            ['label' => 'Seanslar',   'route' => 'showtimes.index', 'active' => 'showtimes.*'],
            ['label' => 'Sinemalar',  'route' => 'cinemas.index',   'active' => 'cinemas.*'],
            ['label' => 'Oyuncular',  'route' => 'people.index',    'active' => 'people.*'],
        ];
    @endphp

    <header class="sticky top-0 z-50 border-b border-neutral-800 bg-neutral-950/90 backdrop-blur">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4">

            {{-- Sol: logo + ana linkler --}}
            <div class="flex items-center gap-8">
                <a href="{{ route('movies.index') }}" class="text-xl font-bold tracking-tight text-white">
                    REEL<span class="text-red-600">.</span>
                </a>

                <div class="hidden items-center gap-6 text-sm md:flex">
         <div class="hidden items-center gap-6 text-sm md:flex">

    <a href="{{ route('movies.index') }}"
       class="transition hover:text-white {{ request()->routeIs('movies.*') ? 'text-white' : 'text-neutral-300' }}">
        Filmler
         </a>

    <a href="{{ route('cinemas.index') }}"
       class="transition hover:text-white {{ request()->routeIs('cinemas.*') ? 'text-white' : 'text-neutral-300' }}">
        Sinemalar
    </a>

    <a href="{{ route('movies.index') }}"
       class="transition hover:text-white {{ request()->routeIs('people.*') ? 'text-white' : 'text-neutral-300' }}">
        Oyuncular
    </a>

</div>
                </div>
            </div>

            {{-- Sağ: kullanıcı alanı --}}
            <div class="flex items-center gap-4 text-sm">
                @auth
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                        <button type="button" @click="open = !open"
                                class="group flex items-center gap-2 rounded-full border border-neutral-800 bg-neutral-900 py-1 pl-1 pr-3 transition hover:border-neutral-600">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-red-600 text-xs font-semibold uppercase text-white">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </span>
                            <span class="hidden text-neutral-300 transition group-hover:text-white sm:block">
                                {{ auth()->user()->name }}
                            </span>
                            <svg class="h-4 w-4 text-neutral-500 transition" :class="open && 'rotate-180'" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                            </svg>
                        </button>

                        <div x-show="open" x-cloak x-transition.origin.top.right
                             class="absolute right-0 mt-2 w-56 overflow-hidden rounded-xl border border-neutral-800 bg-neutral-900 shadow-xl">

                            <div class="border-b border-neutral-800 px-4 py-3">
                                <p class="truncate text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                                <p class="truncate text-xs text-neutral-500">{{ auth()->user()->email }}</p>
                            </div>

                            {{-- Mobilde ana linkler buraya düşer --}}
                            <div class="border-b border-neutral-800 py-1 md:hidden">
                                @foreach($navLinks as $link)

                                        <a href="{{ route('movies.index') }}" class="block px-4 py-2 text-neutral-300 hover:bg-neutral-800 hover:text-white">
                                            {{ $link['label'] }}
                                        </a>
                                @endforeach
                            </div>

                            <div class="py-1">
                                <a href="{{ route('user.profile', auth()->user()) }}" class="block px-4 py-2 text-neutral-300 hover:bg-neutral-800 hover:text-white">Profilim</a>


                                    <a href="{{ route('bookings.index') }}" class="block px-4 py-2 text-neutral-300 hover:bg-neutral-800 hover:text-white">Rezervasyonlarım</a>

                            </div>

                            <form method="POST" action="{{ route('logout') }}" class="border-t border-neutral-800">
                                @csrf
                                <button class="block w-full px-4 py-2.5 text-left text-red-400 hover:bg-neutral-800 hover:text-red-300">
                                    Çıkış Yap
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-neutral-300 transition hover:text-white">Giriş Yap</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-red-600 px-4 py-2 font-medium text-white transition hover:bg-red-500">
                        Kayıt Ol
                    </a>
                @endauth
            </div>
        </nav>
    </header>

    @if(session('success'))
        <div class="mx-auto mt-4 max-w-7xl px-4">
            <div class="rounded-lg border border-green-800 bg-green-950 px-4 py-3 text-sm text-green-300">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="mt-20 border-t border-neutral-800 py-8 text-center text-sm text-neutral-500">
        © {{ date('Y') }} Reel Sinema. Tüm hakları saklıdır.
    </footer>
      @stack('scripts')
</body>
</html>

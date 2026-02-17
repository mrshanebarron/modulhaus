<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'ModulHaus' }} — ModulHaus</title>
    <meta name="description" content="{{ $description ?? 'Premium modular containers and residential housing. Built in Poland, delivered across Europe.' }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,700&family=DM+Serif+Display&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .font-serif { font-family: 'DM Serif Display', serif; }
        .bg-steel { background-color: #1a1d23; }
        .bg-steel-light { background-color: #23272f; }
        .text-steel { color: #1a1d23; }
        .text-amber { color: #d97706; }
        .bg-amber { background-color: #d97706; }
        .border-amber { border-color: #d97706; }
        .bg-warm { background-color: #f8f6f3; }
        .bg-warm-dark { background-color: #f0ece5; }
    </style>
</head>
<body class="bg-warm text-gray-800 antialiased" x-data="{ mobileMenu: false }">
    {{-- Navigation --}}
    <nav class="bg-steel sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-amber rounded flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <span class="text-white font-bold text-lg tracking-tight">ModulHaus</span>
                </a>
                <div class="hidden lg:flex items-center gap-8">
                    @foreach([
                        ['route' => 'about', 'label' => 'About Us'],
                        ['route' => 'projects', 'label' => 'Projects'],
                        ['route' => 'why-modules', 'label' => 'Why Modules?'],
                        ['route' => 'contact', 'label' => 'Contact'],
                    ] as $link)
                        <a href="{{ route($link['route']) }}" class="text-sm font-medium {{ request()->routeIs($link['route']) ? 'text-amber' : 'text-gray-300 hover:text-white' }} transition-colors">{{ $link['label'] }}</a>
                    @endforeach
                    <a href="{{ route('contact') }}" class="bg-amber text-white text-sm font-medium px-5 py-2.5 rounded hover:bg-yellow-600 transition-colors">Get a Quote</a>
                </div>
                <button @click="mobileMenu = !mobileMenu" class="lg:hidden text-gray-300 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>
        {{-- Mobile menu --}}
        <div x-show="mobileMenu" x-transition class="lg:hidden bg-steel-light border-t border-gray-700">
            <div class="px-6 py-4 space-y-3">
                @foreach([
                    ['route' => 'about', 'label' => 'About Us'],
                    ['route' => 'projects', 'label' => 'Projects'],
                    ['route' => 'why-modules', 'label' => 'Why Modules?'],
                    ['route' => 'contact', 'label' => 'Contact'],
                ] as $link)
                    <a href="{{ route($link['route']) }}" class="block text-sm font-medium {{ request()->routeIs($link['route']) ? 'text-amber' : 'text-gray-300' }}">{{ $link['label'] }}</a>
                @endforeach
            </div>
        </div>
    </nav>

    <main>
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="bg-steel text-gray-400">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16">
            <div class="grid md:grid-cols-4 gap-8">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 bg-amber rounded flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <span class="text-white font-bold text-lg">ModulHaus</span>
                    </div>
                    <p class="text-sm leading-relaxed max-w-md">Premium modular containers and residential housing. Designed in Poland, built to European standards, delivered across the continent.</p>
                </div>
                <div>
                    <h4 class="text-white text-sm font-semibold mb-4 uppercase tracking-wider">Navigation</h4>
                    <div class="space-y-2">
                        <a href="{{ route('about') }}" class="block text-sm hover:text-white transition-colors">About Us</a>
                        <a href="{{ route('projects') }}" class="block text-sm hover:text-white transition-colors">Projects</a>
                        <a href="{{ route('why-modules') }}" class="block text-sm hover:text-white transition-colors">Why Modules?</a>
                        <a href="{{ route('contact') }}" class="block text-sm hover:text-white transition-colors">Contact</a>
                    </div>
                </div>
                <div>
                    <h4 class="text-white text-sm font-semibold mb-4 uppercase tracking-wider">Contact</h4>
                    <div class="space-y-2 text-sm">
                        <p>ul. Przemysłowa 47</p>
                        <p>51-317 Wrocław, Poland</p>
                        <p class="mt-3">info@modulhaus.pl</p>
                        <p>+48 71 234 56 78</p>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-12 pt-8 text-sm text-center">
                &copy; {{ date('Y') }} ModulHaus Sp. z o.o. All rights reserved.
            </div>
        </div>
    </footer>
</body>
</html>

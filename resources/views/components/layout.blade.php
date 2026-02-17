<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'MotorVault' }} — MotorVault</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        dark: { DEFAULT: '#0a0a0a', card: '#111111', hover: '#1a1a1a', border: '#1f1f1f', muted: '#2a2a2a' },
                        gold: { DEFAULT: '#c9a96e', light: '#d4b87a', dark: '#b89558' },
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-dark text-gray-300 font-sans antialiased">

    {{-- Navigation --}}
    <nav x-data="{ open: false }" class="fixed top-0 w-full z-50 bg-dark/90 backdrop-blur-md border-b border-dark-border">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <a href="/" class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gold rounded flex items-center justify-center">
                        <svg class="w-4 h-4 text-dark" fill="currentColor" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/></svg>
                    </div>
                    <span class="text-white font-serif text-xl tracking-wide">Motor<span class="text-gold">Vault</span></span>
                </a>

                <div class="hidden md:flex items-center gap-8">
                    <a href="/" class="text-sm text-gray-400 hover:text-white transition-colors {{ request()->routeIs('home') ? 'text-white' : '' }}">Home</a>
                    <a href="/inventory" class="text-sm text-gray-400 hover:text-white transition-colors {{ request()->routeIs('inventory') ? 'text-white' : '' }}">Inventory</a>
                    <a href="/about" class="text-sm text-gray-400 hover:text-white transition-colors {{ request()->routeIs('about') ? 'text-white' : '' }}">About</a>
                    <a href="/contact" class="bg-gold text-dark font-medium text-sm px-5 py-2.5 rounded hover:bg-gold-light transition-colors">Contact Us</a>
                </div>

                <button @click="open = !open" class="md:hidden text-gray-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        {{-- Mobile menu --}}
        <div x-show="open" x-transition x-cloak class="md:hidden border-t border-dark-border bg-dark-card">
            <div class="px-6 py-4 space-y-3">
                <a href="/" class="block text-sm text-gray-300 hover:text-white">Home</a>
                <a href="/inventory" class="block text-sm text-gray-300 hover:text-white">Inventory</a>
                <a href="/about" class="block text-sm text-gray-300 hover:text-white">About</a>
                <a href="/contact" class="block text-sm text-gold font-medium">Contact Us</a>
            </div>
        </div>
    </nav>

    <main class="pt-20">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="bg-dark-card border-t border-dark-border mt-24">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16">
            <div class="grid md:grid-cols-4 gap-10">
                <div class="md:col-span-2">
                    <span class="text-white font-serif text-2xl tracking-wide">Motor<span class="text-gold">Vault</span></span>
                    <p class="text-gray-500 text-sm mt-3 max-w-sm leading-relaxed">Curating exceptional automobiles for discerning collectors and enthusiasts. Every vehicle in our collection is hand-selected for provenance, condition, and character.</p>
                </div>
                <div>
                    <h4 class="text-white font-medium text-sm mb-4">Showroom</h4>
                    <div class="space-y-2 text-sm text-gray-500">
                        <p>1847 Tamiami Trail</p>
                        <p>Sarasota, FL 34236</p>
                        <p class="pt-2">Mon–Fri: 9am–7pm</p>
                        <p>Sat: 10am–5pm</p>
                        <p>Sun: By Appointment</p>
                    </div>
                </div>
                <div>
                    <h4 class="text-white font-medium text-sm mb-4">Contact</h4>
                    <div class="space-y-2 text-sm text-gray-500">
                        <p>(941) 555-0182</p>
                        <p>sales@motorvault.com</p>
                    </div>
                </div>
            </div>
            <div class="border-t border-dark-border mt-12 pt-8 text-center">
                <p class="text-xs text-gray-600">&copy; {{ date('Y') }} MotorVault. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>

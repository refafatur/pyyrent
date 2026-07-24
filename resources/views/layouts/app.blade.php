<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PyyRent - Rental Mobil Premium')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            900: '#1e3a8a',
                        },
                        dark: {
                            800: '#1e293b',
                            900: '#0f172a',
                        }
                    },
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Alpine JS for Tailwind Interactive Elements -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8fafc;
            margin: 0;
            padding: 0;
        }
        
        /* Fade-in animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fadeIn {
            animation: fadeIn 0.8s ease-out forwards;
        }
        
        .animation-delay-300 {
            animation-delay: 0.3s;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen m-0 p-0">

    <!-- Header Navigation Tailwind -->
    <header x-data="{ open: false }" class="sticky top-0 z-50 bg-slate-900/95 backdrop-blur-md border-b border-slate-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-500 flex items-center justify-center shadow-lg shadow-blue-500/30">
                        <i class="bi bi-car-front-fill text-white text-xl"></i>
                    </div>
                    <span class="text-2xl font-extrabold bg-gradient-to-r from-blue-400 via-blue-200 to-white bg-clip-text text-transparent tracking-tight">
                        PyyRent
                    </span>
                </a>

                <!-- Desktop Nav Navigation -->
                <nav class="hidden md:flex items-center gap-6">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('home') ? 'bg-blue-600/20 text-blue-400 font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                        <i class="bi bi-house-door"></i> Beranda & Katalog
                    </a>
                    <a href="{{ route('rentals.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('rentals.*') ? 'bg-blue-600/20 text-blue-400 font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                        <i class="bi bi-receipt"></i> Semua Transaksi
                    </a>

                    <!-- @auth
                        <a href="{{ route('admin.cars.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm font-semibold rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-lg shadow-blue-600/25 hover:opacity-95 transition">
                            <i class="bi bi-speedometer2"></i> Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="flex items-center gap-2 px-4 py-2 text-sm font-semibold rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-lg shadow-blue-600/25 hover:opacity-95 transition">
                            <i class="bi bi-shield-lock"></i> Login Admin
                        </a>
                    @endauth -->
                </nav>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button @click="open = !open" class="p-2 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 focus:outline-none">
                        <i class="bi" :class="open ? 'bi-x-lg' : 'bi-list'" class="text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div x-show="open" x-transition class="md:hidden bg-slate-900 border-b border-slate-800 px-4 pt-2 pb-4 space-y-2">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-300 hover:bg-slate-800">Beranda & Katalog</a>
            <a href="{{ route('rentals.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-300 hover:bg-slate-800">Semua Transaksi</a>
            @auth
                <a href="{{ route('admin.cars.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-blue-400 hover:bg-slate-800">Dashboard Admin</a>
            @else
                <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-blue-400 hover:bg-slate-800">Login Admin</a>
            @endauth
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        <!-- Alerts Container (Inside main, will show over hero if needed) -->
        @if(session('success') || $errors->any())
            <div class="fixed top-24 left-1/2 -translate-x-1/2 z-50 w-full max-w-2xl px-4">
                @if(session('success'))
                    <div class="p-4 mb-4 text-sm text-emerald-800 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center gap-3 shadow-xl" role="alert">
                        <i class="bi bi-check-circle-fill text-emerald-600 text-xl"></i>
                        <div class="font-medium">{{ session('success') }}</div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-4 mb-4 text-sm text-rose-800 rounded-2xl bg-rose-50 border border-rose-200 shadow-xl" role="alert">
                        <div class="flex items-center gap-2 font-bold mb-1">
                            <i class="bi bi-exclamation-triangle-fill text-rose-600 text-lg"></i> Terjadi Kesalahan Input:
                        </div>
                        <ul class="list-disc list-inside space-y-1 text-rose-700 pl-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif
        
        @yield('content')
    </main>

    <!-- Footer Tailwind -->
    <footer class="bg-slate-950 text-slate-400 mt-16 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <i class="bi bi-car-front-fill text-blue-500 text-2xl"></i>
                        <span class="text-xl font-extrabold text-white">PyyRent</span>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Platform rental mobil profesional dengan pilihan unit terlengkap, kondisi prima, bersih, terawat, dan sistem pemesanan mudah 24 jam.
                    </p>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-3 text-sm tracking-wider uppercase">Menu Utama</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-blue-400 transition">Katalog Armada Mobil</a></li>
                        <li><a href="{{ route('rentals.index') }}" class="hover:text-blue-400 transition">Status Pemesanan</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-blue-400 transition">Portal Login Admin</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-3 text-sm tracking-wider uppercase">Layanan & Kontak</h4>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-center gap-2"><i class="bi bi-telephone text-blue-500"></i> (021) 8899-7766</li>
                        <li class="flex items-center gap-2"><i class="bi bi-whatsapp text-emerald-500"></i> +62 812-3456-7890</li>
                        <li class="flex items-center gap-2"><i class="bi bi-geo-alt text-rose-500"></i> Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-slate-900 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-2">
                <p>&copy; {{ date('Y') }} PyyRent - Uji Kompetensi Keahlian (UKK / BNSP).</p>
                <p>Built with Tailwind CSS & Laravel {{ app()->version() }}</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

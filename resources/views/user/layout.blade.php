<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Arcline Studio | Jasa Desain UI/UX & Digital Kreatif Premium</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet"/>
    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <!-- Tailwind Config -->
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "primary": "#4f46e5",
                        "primary-hover": "#4338ca",
                        "on-surface": "#0f172a",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f8fafc",
                        "surface-container": "#f1f5f9",
                        "outline": "#64748b",
                        "outline-variant": "#e2e8f0",
                        "background": "#fafafa",
                        "secondary": "#0ea5e9",
                        "error": "#ef4444",
                    },
                    "borderRadius": {
                        "DEFAULT": "0.5rem",
                        "lg": "0.75rem",
                        "xl": "1rem",
                        "2xl": "1.5rem",
                        "full": "9999px"
                    },
                    "fontFamily": {
                        "display": ["Space Grotesk", "sans-serif"],
                        "body": ["Plus Jakarta Sans", "sans-serif"],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-display {
            font-family: 'Space Grotesk', sans-serif;
        }
        /* Custom Premium UX Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #fafafa;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        /* Micro-animations */
        .hover-lift {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px -10px rgba(79, 70, 229, 0.15);
        }
        /* Active links indicator */
        .nav-link {
            position: relative;
            transition: color 0.3s ease;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background-color: #4f46e5;
            transition: width 0.3s ease;
            border-radius: 9999px;
        }
        .nav-link:hover::after, .nav-link.active::after {
            width: 100%;
        }
    </style>
</head>
<body class="bg-background text-on-surface antialiased selection:bg-primary selection:text-white">

<!-- Navigation Header -->
<header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-outline-variant h-16 flex items-center justify-center px-6">
    <div class="w-full max-w-6xl flex items-center justify-between">
        <!-- Brand -->
        <a href="{{ route('home') }}" class="flex items-center gap-1 hover:opacity-80 transition-all duration-300">
            <div class="overflow-hidden flex items-center justify-center h-16 w-16 -my-4 -ml-2 shrink-0">
                <img src="{{ asset('images/admin/logoarcline.png') }}" alt="Arcline Studio Logo" class="scale-[1.6] object-contain">
            </div>
            <span class="font-display text-xl font-bold tracking-tight text-on-surface">Arcline Studio</span>
        </a>
        <!-- Desktop Nav -->
        <nav class="hidden md:flex items-center gap-8">
            <a class="nav-link font-medium text-sm {{ request()->routeIs('home') ? 'text-primary active' : 'text-outline hover:text-primary' }}" href="{{ route('home') }}">Beranda</a>
            <a class="nav-link font-medium text-sm {{ request()->routeIs('about') ? 'text-primary active' : 'text-outline hover:text-primary' }}" href="{{ route('about') }}">Tentang Kami</a>
            <a class="nav-link font-medium text-sm {{ request()->routeIs('services') ? 'text-primary active' : 'text-outline hover:text-primary' }}" href="{{ route('services') }}">Layanan</a>
            <a class="nav-link font-medium text-sm {{ request()->routeIs('portfolio') ? 'text-primary active' : 'text-outline hover:text-primary' }}" href="{{ route('portfolio') }}">Portofolio</a>
        </nav>
        <!-- Actions -->
        <div class="hidden md:flex items-center gap-4">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a class="font-medium text-sm text-outline hover:text-primary transition-colors px-4 py-2" href="{{ route('admin.dashboard') }}">
                        Dasbor Admin
                    </a>
                @else
                    <a class="font-medium text-sm text-outline hover:text-primary transition-colors px-4 py-2" href="{{ route('portfolio') }}">
                        Status Proyek
                    </a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-error text-white font-medium text-sm px-5 py-2 rounded-lg hover:bg-error/90 transition-colors active:scale-95 shadow-sm">
                        Keluar
                    </button>
                </form>
            @else
                <a class="font-medium text-sm text-outline hover:text-primary transition-colors px-4 py-2" href="{{ route('login') }}">
                    Masuk Akun
                </a>
                <a class="bg-primary text-white font-medium text-sm px-5 py-2.5 rounded-lg hover:bg-primary-hover transition-colors active:scale-95 shadow-md shadow-primary/10" href="{{ route('order.create') }}">
                    Mulai Kolaborasi
                </a>
            @endauth
        </div>
        <!-- Mobile Toggle Button -->
        <button id="mobile-menu-toggle" class="md:hidden flex items-center p-2 text-on-surface hover:text-primary transition-colors" aria-label="Toggle Menu">
            <span class="material-symbols-outlined text-2xl" id="menu-icon">menu</span>
        </button>
    </div>
</header>

<!-- Mobile Navigation Overlay -->
<div id="mobile-menu" class="hidden fixed inset-x-0 top-[64px] z-40 bg-white flex flex-col p-6 gap-6 border-b border-outline-variant md:hidden shadow-lg transition-all duration-300">
    <nav class="flex flex-col gap-4">
        <a class="font-medium text-base {{ request()->routeIs('home') ? 'text-primary' : 'text-outline hover:text-primary' }} transition-colors" href="{{ route('home') }}">Beranda</a>
        <a class="font-medium text-base {{ request()->routeIs('about') ? 'text-primary' : 'text-outline hover:text-primary' }} transition-colors" href="{{ route('about') }}">Tentang Kami</a>
        <a class="font-medium text-base {{ request()->routeIs('services') ? 'text-primary' : 'text-outline hover:text-primary' }} transition-colors" href="{{ route('services') }}">Layanan</a>
        <a class="font-medium text-base {{ request()->routeIs('portfolio') ? 'text-primary' : 'text-outline hover:text-primary' }} transition-colors" href="{{ route('portfolio') }}">Portofolio</a>
    </nav>
    <hr class="border-outline-variant">
    <div class="flex flex-col gap-4">
        @auth
            @if(auth()->user()->role === 'admin')
                <a class="font-medium text-base text-outline hover:text-primary transition-colors py-2 text-center" href="{{ route('admin.dashboard') }}">
                    Dasbor Admin
                </a>
            @else
                <a class="font-medium text-base text-outline hover:text-primary transition-colors py-2 text-center" href="{{ route('portfolio') }}">
                    Status Proyek
                </a>
            @endif
            <form action="{{ route('logout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="w-full text-center bg-error text-white font-medium text-base py-3 rounded-lg hover:bg-error/90 transition-colors">
                    Keluar
                </button>
            </form>
        @else
            <a class="font-medium text-base text-outline hover:text-primary transition-colors py-2 text-center" href="{{ route('login') }}">
                Masuk Akun
            </a>
            <a class="w-full text-center bg-primary text-white font-medium text-base py-3 rounded-lg hover:bg-primary-hover transition-colors shadow-md shadow-primary/10" href="{{ route('order.create') }}">
                Mulai Kolaborasi
            </a>
        @endauth
    </div>
</div>

<!-- Main Content Area -->
<main class="min-h-[calc(100vh-16rem)]">
    @if(session('success'))
        <div class="max-w-6xl mx-auto mt-6 px-6">
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl flex items-center gap-3 text-sm font-semibold shadow-sm">
                <span class="material-symbols-outlined text-emerald-600">check_circle</span>
                <div class="flex-1">{{ session('success') }}</div>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="max-w-6xl mx-auto mt-6 px-6">
            <div class="p-4 bg-red-50 border border-red-200 text-red-800 rounded-2xl flex items-center gap-3 text-sm font-semibold shadow-sm">
                <span class="material-symbols-outlined text-red-600">error</span>
                <div class="flex-1">{{ session('error') }}</div>
            </div>
        </div>
    @endif

    @yield('content')
</main>

<!-- Footer -->
<footer class="bg-surface-container-low pt-16 pb-8 border-t border-outline-variant px-6 flex justify-center">
    <div class="w-full max-w-6xl">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center gap-1 mb-6">
                    <div class="overflow-hidden flex items-center justify-center h-16 w-16 -ml-4 shrink-0">
                        <img src="{{ asset('images/admin/logoarcline.png') }}" alt="Arcline Studio Logo" class="scale-[1.6] object-contain">
                    </div>
                    <span class="font-display text-xl font-bold tracking-tight text-on-surface">Arcline Studio</span>
                </div>
                <p class="font-medium text-sm text-outline max-w-sm mb-6 leading-relaxed">
                    Studio desain UI/UX premium untuk brand modern yang mengutamakan visual estetik, kejelasan fungsi, dan kepuasan pengguna.
                </p>
            </div>
            <div>
                <h4 class="font-display text-sm font-bold text-on-surface mb-4">Layanan</h4>
                <ul class="space-y-3 text-sm">
                    <li><a class="text-outline hover:text-primary transition-colors" href="{{ route('services') }}">Desain UI/UX Premium</a></li>
                    <li><a class="text-outline hover:text-primary transition-colors" href="{{ route('services') }}">Web & App Development</a></li>
                    <li><a class="text-outline hover:text-primary transition-colors" href="{{ route('services') }}">Optimasi SEO & Strategi</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-display text-sm font-bold text-on-surface mb-4">Perusahaan</h4>
                <ul class="space-y-3 text-sm">
                    <li><a class="text-outline hover:text-primary transition-colors" href="{{ route('about') }}">Tentang Kami</a></li>
                    <li><a class="text-outline hover:text-primary transition-colors" href="{{ route('portfolio') }}">Portofolio Proyek</a></li>
                    <li><a class="text-outline hover:text-primary transition-colors" href="{{ route('order.create') }}">Mulai Diskusi / Order</a></li>
                </ul>
            </div>
        </div>
        <div class="pt-8 border-t border-outline-variant flex flex-col md:flex-row items-center justify-between gap-4">
            <p class="text-xs text-outline">
                © {{ date('Y') }} Arcline Studio. Solusi desain digital premium yang fokus pada pengalaman pengguna.
            </p>
            <div class="flex gap-4">
                <a class="text-outline hover:text-primary transition-colors" href="#">
                    <span class="material-symbols-outlined text-xl">language</span>
                </a>
            </div>
        </div>
    </div>
</footer>

<script>
    // Responsive Mobile Menu Toggle
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuIcon = document.getElementById('menu-icon');

    if (mobileMenuToggle && mobileMenu && menuIcon) {
        mobileMenuToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            if (mobileMenu.classList.contains('hidden')) {
                menuIcon.textContent = 'menu';
            } else {
                menuIcon.textContent = 'close';
            }
        });
    }
</script>

</body>
</html>

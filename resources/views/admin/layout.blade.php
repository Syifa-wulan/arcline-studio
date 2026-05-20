<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Panel Admin Arcline | Pusat Kontrol</title>
    
    <!-- Tailwind CSS & Plugins -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>

    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    "colors": {
                        "on-surface": "#111c2d",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-high": "#e7eeff",
                        "surface-container-low": "#f0f3ff",
                        "outline": "#777587",
                        "background": "#f9f9ff",
                        "primary": "#3525cd",
                        "primary-container": "#4f46e5",
                        "on-primary": "#ffffff",
                        "on-background": "#111c2d",
                        "outline-variant": "#c7c4d8",
                        "error": "#ba1a1a",
                        "error-container": "#ffdad6",
                    },
                    "fontFamily": {
                        "display-lg": ["Space Grotesk"],
                        "body-md": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-sm": ["Space Grotesk"],
                        "headline-md": ["Space Grotesk"],
                        "headline-lg": ["Space Grotesk"]
                    }
                }
            }
        }
    </script>

    <style>
        aside {
            transition: width 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar-link {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar-text {
            transition: opacity 0.2s ease;
        }
        aside.collapsed {
            width: 88px !important;
        }
        aside.collapsed .sidebar-text {
            opacity: 0;
            display: none !important;
        }
        aside.collapsed .brand-text {
            display: none !important;
        }
        aside.collapsed .p-6 {
            padding: 1.5rem 0.75rem !important;
        }
        aside.collapsed .px-4 {
            padding-left: 0.75rem !important;
            padding-right: 0.75rem !important;
        }
        aside.collapsed .justify-start {
            justify-content: center !important;
        }
        aside.collapsed .sidebar-link {
            justify-content: center !important;
            padding: 0.75rem !important;
        }
        aside.collapsed .sidebar-link span:first-child {
            margin-right: 0 !important;
        }
        aside.collapsed #sidebar-toggle span {
            transform: rotate(180deg);
        }
        
        /* Toast notification styling */
        #toast-admin {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</head>
<body class="bg-background text-on-background font-body-md min-h-screen flex flex-col md:flex-row relative">

    <!-- ==========================================
    1. SIDEBAR NAVIGATION
    ========================================== -->
    <aside id="admin-sidebar" class="w-full md:w-64 bg-surface-container-lowest border-r border-outline-variant flex flex-col justify-between shrink-0 md:h-screen sticky top-0 z-30 shadow-sm relative">
        
        <!-- Toggle button on sidebar edge -->
        <button id="sidebar-toggle" class="absolute -right-3 top-7 bg-primary text-on-primary w-6 h-6 rounded-full hidden md:flex items-center justify-center shadow-md hover:scale-105 active:scale-95 transition-all z-40 border border-primary-container/20">
            <span class="material-symbols-outlined text-xs pointer-events-none transition-transform duration-300">chevron_left</span>
        </button>

        <div class="p-6">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-1 mb-8 hover:opacity-90 transition-opacity justify-start px-0 -ml-2 shrink-0">
                <div class="overflow-hidden flex items-center justify-center h-16 w-16 shrink-0">
                    <img src="{{ asset('images/admin/logoarcline.png') }}" alt="Arcline Studio Logo" class="scale-[1.6] object-contain">
                </div>
                <span class="brand-text font-display text-lg font-bold tracking-tight text-on-surface">Arcline</span>
            </a>

            <!-- Navigation Links -->
            <nav class="space-y-1.5">
                <a href="/admin" class="sidebar-link {{ request()->is('admin') ? 'bg-surface-container-high text-primary font-bold shadow-sm' : 'text-outline hover:bg-surface-container-low hover:text-on-surface' }} flex items-center gap-3 px-4 py-3 rounded-xl transition-all active:scale-98">
                    <span class="material-symbols-outlined shrink-0" style="font-variation-settings: 'FILL' {{ request()->is('admin') ? '1' : '0' }};">dashboard</span>
                    <span class="sidebar-text font-label-md text-sm">Dashboard</span>
                </a>
                <a href="/admin/products" class="sidebar-link {{ request()->is('admin/products*') ? 'bg-surface-container-high text-primary font-bold shadow-sm' : 'text-outline hover:bg-surface-container-low hover:text-on-surface' }} flex items-center gap-3 px-4 py-3 rounded-xl transition-all active:scale-98">
                    <span class="material-symbols-outlined shrink-0" style="font-variation-settings: 'FILL' {{ request()->is('admin/products*') ? '1' : '0' }};">shopping_bag</span>
                    <span class="sidebar-text font-label-md text-sm">Layanan &amp; Produk</span>
                </a>
                <a href="/admin/orders" class="sidebar-link {{ request()->is('admin/orders*') ? 'bg-surface-container-high text-primary font-bold shadow-sm' : 'text-outline hover:bg-surface-container-low hover:text-on-surface' }} flex items-center gap-3 px-4 py-3 rounded-xl transition-all active:scale-98">
                    <span class="material-symbols-outlined shrink-0" style="font-variation-settings: 'FILL' {{ request()->is('admin/orders*') ? '1' : '0' }};">receipt_long</span>
                    <span class="sidebar-text font-label-md text-sm">Pesanan Layanan</span>
                </a>
                <a href="/admin/customers" class="sidebar-link {{ request()->is('admin/customers*') ? 'bg-surface-container-high text-primary font-bold shadow-sm' : 'text-outline hover:bg-surface-container-low hover:text-on-surface' }} flex items-center gap-3 px-4 py-3 rounded-xl transition-all active:scale-98">
                    <span class="material-symbols-outlined shrink-0" style="font-variation-settings: 'FILL' {{ request()->is('admin/customers*') ? '1' : '0' }};">group</span>
                    <span class="sidebar-text font-label-md text-sm">Pelanggan</span>
                </a>
                <a href="/admin/portfolios" class="sidebar-link {{ request()->is('admin/portfolios*') ? 'bg-surface-container-high text-primary font-bold shadow-sm' : 'text-outline hover:bg-surface-container-low hover:text-on-surface' }} flex items-center gap-3 px-4 py-3 rounded-xl transition-all active:scale-98">
                    <span class="material-symbols-outlined shrink-0" style="font-variation-settings: 'FILL' {{ request()->is('admin/portfolios*') ? '1' : '0' }};">folder_open</span>
                    <span class="sidebar-text font-label-md text-sm">Portofolio Dokumen</span>
                </a>
                <a href="/admin/profile" class="sidebar-link {{ request()->is('admin/profile*') ? 'bg-surface-container-high text-primary font-bold shadow-sm' : 'text-outline hover:bg-surface-container-low hover:text-on-surface' }} flex items-center gap-3 px-4 py-3 rounded-xl transition-all active:scale-98">
                    <span class="material-symbols-outlined shrink-0" style="font-variation-settings: 'FILL' {{ request()->is('admin/profile*') ? '1' : '0' }};">manage_accounts</span>
                    <span class="sidebar-text font-label-md text-sm">Pengaturan Profil</span>
                </a>
            </nav>
        </div>

        <!-- Sidebar Footer Spacer -->
        <div class="p-6 border-t border-outline-variant text-center">
            <span class="text-[10px] text-outline font-semibold uppercase tracking-wider">Arcline Admin v1.0</span>
        </div>
    </aside>

    <!-- ==========================================
    2. MAIN CONTENT AREA
    ========================================== -->
    <main class="flex-1 flex flex-col md:h-screen md:overflow-y-auto">
        <!-- Top App Bar -->
        <header class="min-h-16 shrink-0 border-b border-outline-variant bg-surface-container-lowest px-6 py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between sticky top-0 z-20 gap-4">
            <div>
                <h1 class="font-headline-sm text-lg font-bold text-on-surface">Panel Administrator</h1>
                <p class="font-body-sm text-[11px] text-outline">Kelola produk layanan, pesanan, portofolio cetak biru, dan data pelanggan</p>
            </div>

            <!-- Header Widgets & Profile -->
            <div class="flex flex-wrap items-center gap-4 w-full sm:w-auto justify-end">
                <!-- Mini Stats Box: Active Projects -->
                <div class="bg-surface-container-low border border-outline-variant rounded-xl px-4 py-2 text-right hidden sm:block">
                    <span class="block text-[10px] text-outline uppercase font-bold tracking-wider">Pesanan Aktif</span>
                    <strong class="text-sm font-bold text-primary font-headline-sm">
                        {{ $pending ?? 0 }} Antrean
                    </strong>
                </div>

                <!-- Mini Stats Box: Revenue -->
                <div class="bg-surface-container-low border border-outline-variant rounded-xl px-4 py-2 text-right hidden md:block">
                    <span class="block text-[10px] text-outline uppercase font-bold tracking-wider">Total Pendapatan</span>
                    <strong class="text-sm font-bold text-emerald-600 font-headline-sm">
                        Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}
                    </strong>
                </div>

                <!-- Profile Widget with Dropdown -->
                <div class="relative shrink-0" id="admin-profile-dropdown-container">
                    <button id="admin-profile-trigger" class="flex items-center gap-2.5 px-3 py-1.5 rounded-xl border border-outline-variant hover:bg-surface-container-low transition-colors duration-200 focus:outline-none">
                        <div class="w-8 h-8 rounded-full border border-primary overflow-hidden shadow-sm">
                            <img alt="Admin Avatar" class="w-full h-full object-cover" src="https://i.pinimg.com/736x/90/54/e2/9054e24460e723e72787a4d7274e12d3.jpg"/>
                        </div>
                        <div class="text-left hidden sm:block">
                            <span class="block text-xs font-bold text-on-surface leading-none">{{ Auth::user()->name ?? 'Administrator' }}</span>
                            <span class="text-[9px] text-outline font-semibold uppercase tracking-wider mt-0.5 block">Admin Panel</span>
                        </div>
                        <span class="material-symbols-outlined text-outline text-sm transition-transform duration-300 pointer-events-none" id="dropdown-arrow">expand_more</span>
                    </button>

                    <!-- Dropdown Content (Glassmorphism / Floating) -->
                    <div id="admin-profile-dropdown" class="absolute right-0 mt-2 w-48 bg-white border border-outline-variant rounded-2xl shadow-xl py-2 z-50 hidden opacity-0 scale-95 origin-top-right transition-all duration-200">
                        <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs text-on-surface hover:bg-surface-container-low transition-colors font-medium">
                            <span class="material-symbols-outlined text-base text-primary">manage_accounts</span>
                            Edit Profil
                        </a>
                        <hr class="border-outline-variant my-1">
                        <form action="{{ route('logout') }}" method="POST" class="block w-full">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center gap-2.5 px-4 py-2.5 text-xs text-error hover:bg-error/10 transition-colors font-semibold">
                                <span class="material-symbols-outlined text-base">logout</span>
                                Keluar Panel
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Workspace -->
        <div class="p-6 md:p-8 space-y-6 flex-1">
            @if(session('success'))
                <div id="success-alert" class="font-medium text-sm text-emerald-600 bg-emerald-50 border border-emerald-200 p-4 rounded-xl flex items-center gap-3 shadow-sm transition-all duration-300">
                    <span class="material-symbols-outlined text-emerald-600">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
                <script>
                    setTimeout(() => {
                        const alert = document.getElementById('success-alert');
                        if (alert) {
                            alert.style.opacity = '0';
                            alert.style.transform = 'translateY(-10px)';
                            setTimeout(() => alert.remove(), 300);
                        }
                    }, 4000);
                </script>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Global Toast Admin -->
    <div id="toast-admin" class="fixed bottom-6 right-6 bg-surface-container-lowest border border-outline-variant p-4 rounded-xl shadow-xl flex items-center gap-3 z-50 translate-y-20 opacity-0 pointer-events-none">
        <span class="material-symbols-outlined text-primary text-xl">info</span>
        <span id="toast-admin-message" class="font-body-sm text-xs text-on-surface font-semibold">Tindakan berhasil!</span>
    </div>

    <!-- Collapsible Sidebar & Premium Interactions -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('admin-sidebar');
            const toggleBtn = document.getElementById('sidebar-toggle');

            // Load saved collapsed state
            if (localStorage.getItem('admin-sidebar-collapsed') === 'true') {
                sidebar.classList.add('collapsed');
            }

            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', () => {
                    sidebar.classList.toggle('collapsed');
                    const isCollapsed = sidebar.classList.contains('collapsed');
                    localStorage.setItem('admin-sidebar-collapsed', isCollapsed);
                    
                    // Trigger dynamic sidebar scale micro-animation on links
                    document.querySelectorAll('.sidebar-link').forEach(link => {
                        link.style.transform = 'scale(0.97)';
                        setTimeout(() => link.style.transform = 'scale(1)', 150);
                    });
                });
            }

            // --- ADMIN HEADER DROPDOWN ---
            const profileTrigger = document.getElementById('admin-profile-trigger');
            const profileDropdown = document.getElementById('admin-profile-dropdown');
            const dropdownArrow = document.getElementById('dropdown-arrow');

            if (profileTrigger && profileDropdown) {
                profileTrigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isHidden = profileDropdown.classList.contains('hidden');
                    
                    if (isHidden) {
                        profileDropdown.classList.remove('hidden');
                        setTimeout(() => {
                            profileDropdown.classList.remove('opacity-0', 'scale-95');
                        }, 50);
                        if (dropdownArrow) dropdownArrow.style.transform = 'rotate(180deg)';
                    } else {
                        closeDropdown();
                    }
                });

                function closeDropdown() {
                    profileDropdown.classList.add('opacity-0', 'scale-95');
                    if (dropdownArrow) dropdownArrow.style.transform = 'rotate(0deg)';
                    setTimeout(() => {
                        profileDropdown.classList.add('hidden');
                    }, 200);
                }

                document.addEventListener('click', (e) => {
                    if (!profileDropdown.contains(e.target) && e.target !== profileTrigger) {
                        closeDropdown();
                    }
                });
            }
        });

        // Global admin toast notification handler
        window.showAdminToast = function(msg) {
            const toast = document.getElementById('toast-admin');
            const toastMsg = document.getElementById('toast-admin-message');
            if (toast && toastMsg) {
                toastMsg.textContent = msg;
                toast.classList.remove('translate-y-20', 'opacity-0', 'pointer-events-none');
                setTimeout(() => {
                    toast.classList.add('translate-y-20', 'opacity-0', 'pointer-events-none');
                }, 3500);
            }
        };
    </script>
</body>
</html>
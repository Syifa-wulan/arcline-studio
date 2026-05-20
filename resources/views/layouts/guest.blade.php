<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Arcline Studio | Client Portal</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Space+Grotesk:wght@500;600;700&amp;display=swap" rel="stylesheet"/>
    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <!-- Tailwind Config -->
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    "colors": {
                        "on-surface": "#111c2d",
                        "surface-container-lowest": "#ffffff",
                        "surface-container": "#e7eeff",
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
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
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
</head>
<body class="bg-background text-on-background font-body-md antialiased min-h-screen flex items-center justify-center p-4 relative overflow-x-hidden">
    <!-- Geometric Background Elements -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none opacity-25">
        <div class="absolute -top-[20%] -left-[10%] w-[50%] h-[50%] rounded-full bg-gradient-to-tr from-primary to-primary-container blur-[120px]"></div>
        <div class="absolute -bottom-[20%] -right-[10%] w-[50%] h-[50%] rounded-full bg-gradient-to-br from-primary to-primary-container blur-[120px]"></div>
    </div>

    <!-- Main Container -->
    <div class="w-full max-w-[950px] bg-surface-container-lowest border border-outline-variant rounded-[24px] shadow-2xl overflow-hidden grid md:grid-cols-12 z-10 relative">
        <!-- Banner column (Left side) -->
        <div class="hidden md:flex md:col-span-5 bg-gradient-to-br from-primary to-primary-container text-white p-10 flex-col justify-between relative overflow-hidden">
            <div class="absolute inset-0 bg-cover bg-center opacity-25 mix-blend-overlay" style="background-image: url('{{ asset('images/portfolio/uiux.jpg') }}')"></div>
            
            <div class="z-10">
                <a href="{{ route('home') }}" class="flex items-center gap-1 hover:opacity-90 transition-opacity -ml-4">
                    <div class="overflow-hidden flex items-center justify-center h-16 w-16 shrink-0">
                        <img src="{{ asset('images/admin/logoarcline.png') }}" alt="Arcline Studio Logo" class="scale-[1.6] object-contain brightness-0 invert">
                    </div>
                    <span class="font-display text-xl font-bold tracking-tight text-white">Arcline</span>
                </a>
            </div>

            <div class="z-10 space-y-4">
                <h3 class="font-display text-2xl font-bold leading-tight">Masuk untuk Klien</h3>
                <p class="text-white/80 leading-relaxed text-sm font-medium">
                    Masuk untuk melihat status pesanan, membuat pesanan baru, dan memantau perkembangan proyek Anda secara terpusat.
                </p>
            </div>

            <div class="z-10 text-white/50 text-xs">
                &copy; {{ date('Y') }} Arcline Studio.
            </div>
        </div>

        <!-- Form column (Right side) -->
        <div class="col-span-12 md:col-span-7 p-8 sm:p-12 flex flex-col justify-center bg-surface-container-lowest">
            <!-- Brand header visible only on mobile -->
            <div class="flex md:hidden items-center gap-1 mb-8">
                <div class="overflow-hidden flex items-center justify-center h-16 w-16 -ml-4 shrink-0">
                    <img src="{{ asset('images/admin/logoarcline.png') }}" alt="Arcline Studio Logo" class="scale-[1.6] object-contain">
                </div>
                <span class="font-display text-xl font-bold tracking-tight text-on-surface">Arcline Studio</span>
            </div>

            <div class="w-full max-w-[380px] mx-auto">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>

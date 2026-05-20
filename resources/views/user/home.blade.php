@extends('user.layout')

@section('content')

<!-- ==========================================
1. HERO SECTION
========================================== -->
<section class="relative pt-12 pb-24 lg:pt-20 lg:pb-32 overflow-hidden px-6 flex justify-center bg-gradient-to-b from-indigo-50/40 via-white to-white">
    <!-- Premium Interactive Background Blobs -->
    <div class="absolute inset-0 pointer-events-none z-0 opacity-40">
        <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] rounded-full bg-gradient-to-tr from-primary to-secondary blur-[100px] animate-pulse"></div>
        <div class="absolute top-[40%] -right-[10%] w-[35%] h-[35%] rounded-full bg-gradient-to-br from-secondary to-pink-300 blur-[100px]"></div>
    </div>

    <div class="w-full max-w-6xl grid lg:grid-cols-12 gap-12 items-center relative z-10">
        <!-- Text Hero -->
        <div class="lg:col-span-7 max-w-2xl space-y-6">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-primary/10 border border-primary/20 text-primary font-semibold text-xs tracking-wide">
                <span class="w-2 h-2 rounded-full bg-primary animate-ping"></span>
                <span>Studio Desain UI/UX Unggulan untuk Brand Profesional</span>
            </div>
            <h1 class="font-display text-4xl lg:text-6xl font-bold text-on-surface leading-tight">
                Solusi Desain UI/UX <br/>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-secondary">Premium dan Profesional</span>
            </h1>
            <p class="font-medium text-base lg:text-lg text-outline leading-relaxed max-w-xl">
                Studio desain UI/UX yang menggabungkan estetika visual premium dan struktur yang presisi. Kami siap mewujudkan aplikasi dan website impian brand Anda agar lebih mudah digunakan, estetis, dan disukai pengguna.
            </p>
            <div class="flex flex-wrap items-center gap-4 pt-2">
                <a class="bg-primary text-white font-semibold text-sm px-8 py-4 rounded-xl hover:bg-primary-hover transition-all duration-300 hover:shadow-lg hover:shadow-primary/20 active:scale-95 flex items-center gap-2" href="#layanan-unggulan">
                    Lihat Layanan
                    <span class="material-symbols-outlined text-lg">arrow_downward</span>
                </a>
                <a class="bg-white text-on-surface border border-outline-variant font-semibold text-sm px-8 py-4 rounded-xl hover:bg-surface-container-low transition-colors duration-300 active:scale-95" href="{{ route('portfolio') }}">
                    Lihat Portofolio
                </a>
            </div>

            <!-- Client Trust / Stats Mini widget -->
            <div class="pt-8 grid grid-cols-3 gap-6 border-t border-outline-variant/60 max-w-md">
                <div>
                    <h4 class="font-display text-2xl font-bold text-primary">50+</h4>
                    <p class="text-xs text-outline font-medium mt-0.5">Brand Berkolaborasi</p>
                </div>
                <div>
                    <h4 class="font-display text-2xl font-bold text-primary">100+</h4>
                    <p class="text-xs text-outline font-medium mt-0.5">Desain Aplikasi Sukses</p>
                </div>
                <div>
                    <h4 class="font-display text-2xl font-bold text-primary">4.9/5</h4>
                    <p class="text-xs text-outline font-medium mt-0.5">Kepuasan Client</p>
                </div>
            </div>
        </div>

        <!-- Interactive Hero Showcase -->
        <!-- Interactive Hero Showcase -->
        <div class="lg:col-span-5 relative h-[380px] lg:h-[500px] rounded-3xl overflow-hidden shadow-2xl border border-outline-variant hover:scale-[1.01] transition-transform duration-500 group">
            <img alt="Premium UI/UX Design Mockup Showcase" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="https://images.unsplash.com/photo-1618788372246-79faff0c3742?auto=format&fit=crop&w=800&q=80" />
            <!-- Glassmorphism Floating Widget -->
            <div class="absolute bottom-6 left-6 right-6 p-5 bg-white/75 backdrop-blur-md border border-white/20 rounded-2xl shadow-xl flex items-center gap-4 animate-bounce" style="animation-duration: 3s;">
                <div class="w-12 h-12 rounded-xl bg-primary text-white flex items-center justify-center shadow-md">
                    <span class="material-symbols-outlined text-2xl">rocket_launch</span>
                </div>
                <div>
                    <strong class="block text-sm font-bold text-on-surface">Modern &amp; Responsive</strong>
                    <span class="text-xs text-outline font-medium">Meningkatkan kualitas aplikasi Anda dengan desain yang terukur.</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================
2. LAYANAN UNGGULAN SECTION (BENTO GRID STYLE)
========================================== -->
<section id="layanan-unggulan" class="py-24 bg-white border-y border-outline-variant flex justify-center px-6">
    <div class="w-full max-w-6xl space-y-16">
        <div class="text-center max-w-2xl mx-auto space-y-4">
            <span class="text-primary font-bold text-xs uppercase tracking-wider bg-primary/5 px-3 py-1 rounded-full">Layanan Terbaik Kami</span>
            <h2 class="font-display text-3xl lg:text-4xl font-bold text-on-surface">Bukan Sekadar Desain, Tapi Solusi Nyata!</h2>
            <p class="font-medium text-sm lg:text-base text-outline leading-relaxed">
                Kami merancang produk digital dengan struktur yang matang. Setiap antarmuka, tata letak, dan interaksi yang kami buat sudah dipikirkan secara seksama agar lebih fungsional dan memberikan pengalaman pengguna yang optimal.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Bento Card 1: UI/UX (Highlighted) -->
            <a href="{{ route('services') }}" class="block bg-surface-container-low border border-outline-variant p-8 rounded-2xl hover-lift group relative overflow-hidden">
                <div class="absolute -right-12 -bottom-12 w-24 h-24 rounded-full bg-primary/5 group-hover:scale-[3] transition-transform duration-500"></div>
                <div class="w-12 h-12 rounded-xl bg-primary text-white flex items-center justify-center mb-8 group-hover:scale-110 transition-transform shadow-md shadow-primary/20">
                    <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">design_services</span>
                </div>
                <h3 class="font-display text-xl font-bold text-on-surface mb-3 group-hover:text-primary transition-colors">Desain UI/UX Premium</h3>
                <p class="text-sm text-outline leading-relaxed mb-6">
                    Meningkatkan tampilan aplikasi atau website Anda menjadi modern, responsif, dan mudah digunakan melalui riset pengalaman pengguna yang mendalam.
                </p>
                <div class="flex items-center gap-1.5 text-primary font-semibold text-xs">
                    <span>Lihat Detail Layanan</span>
                    <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </a>

            <!-- Bento Card 2: Development -->
            <a href="{{ route('services') }}" class="block bg-surface-container-low border border-outline-variant p-8 rounded-2xl hover-lift group relative overflow-hidden">
                <div class="absolute -right-12 -bottom-12 w-24 h-24 rounded-full bg-secondary/5 group-hover:scale-[3] transition-transform duration-500"></div>
                <div class="w-12 h-12 rounded-xl bg-secondary text-white flex items-center justify-center mb-8 group-hover:scale-110 transition-transform shadow-md shadow-secondary/20">
                    <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">code_blocks</span>
                </div>
                <h3 class="font-display text-xl font-bold text-on-surface mb-3 group-hover:text-secondary transition-colors">Web &amp; App Development</h3>
                <p class="text-sm text-outline leading-relaxed mb-6">
                    Menerjemahkan blueprint desain visual menjadi website yang cepat, responsif pada perangkat mobile maupun desktop, dan bebas bug.
                </p>
                <div class="flex items-center gap-1.5 text-secondary font-semibold text-xs">
                    <span>Lihat Detail Layanan</span>
                    <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </a>

            <!-- Bento Card 3: SEO Strategy -->
            <a href="{{ route('services') }}" class="block bg-surface-container-low border border-outline-variant p-8 rounded-2xl hover-lift group relative overflow-hidden">
                <div class="absolute -right-12 -bottom-12 w-24 h-24 rounded-full bg-pink-100/30 group-hover:scale-[3] transition-transform duration-500"></div>
                <div class="w-12 h-12 rounded-xl bg-pink-500 text-white flex items-center justify-center mb-8 group-hover:scale-110 transition-transform shadow-md shadow-pink-500/20">
                    <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">troubleshoot</span>
                </div>
                <h3 class="font-display text-xl font-bold text-on-surface mb-3 group-hover:text-pink-500 transition-colors">Optimasi SEO &amp; Strategi</h3>
                <p class="text-sm text-outline leading-relaxed mb-6">
                    Menjamin digital presence brand Anda berada di halaman pertama pencarian Google agar calon pelanggan lebih mudah menemukan dan mempercayai Anda.
                </p>
                <div class="flex items-center gap-1.5 text-pink-500 font-semibold text-xs">
                    <span>Lihat Detail Layanan</span>
                    <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- ==========================================
3. INTERACTIVE PROCESS SHOWCASE (HOW WE WORK)
========================================== -->
<section class="py-24 bg-gradient-to-b from-white to-indigo-50/30 flex justify-center px-6">
    <div class="w-full max-w-6xl space-y-16">
        <div class="text-center max-w-2xl mx-auto space-y-4">
            <span class="text-primary font-bold text-xs uppercase tracking-wider bg-primary/5 px-3 py-1 rounded-full">Alur Kerja Cepat</span>
            <h2 class="font-display text-3xl lg:text-4xl font-bold text-on-surface">Proses Desain Cepat &amp; Hasil Maksimal</h2>
            <p class="font-medium text-sm lg:text-base text-outline leading-relaxed">
                Tanpa prosedur bertele-tele, alur kerja kolaborasi di Arcline Studio dirancang transparan dan interaktif untuk menghasilkan produk digital terbaik.
            </p>
        </div>

        <div class="grid md:grid-cols-4 gap-8 relative">
            <!-- Step 1 -->
            <div class="bg-white border border-outline-variant p-6 rounded-2xl shadow-sm relative group hover:shadow-md transition-shadow">
                <div class="absolute -top-5 left-6 w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-display font-bold shadow-md">1</div>
                <h4 class="font-display text-lg font-bold text-on-surface mt-4 mb-2">Konsultasi Profesional</h4>
                <p class="text-xs text-outline leading-relaxed">Mendiskusikan visi bisnis, target pasar, dan tujuan desain aplikasi atau website Anda bersama tim desainer kami.</p>
            </div>
            <!-- Step 2 -->
            <div class="bg-white border border-outline-variant p-6 rounded-2xl shadow-sm relative group hover:shadow-md transition-shadow">
                <div class="absolute -top-5 left-6 w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-display font-bold shadow-md">2</div>
                <h4 class="font-display text-lg font-bold text-on-surface mt-4 mb-2">Riset &amp; Wireframe</h4>
                <p class="text-xs text-outline leading-relaxed">Menyusun rancangan kasar tata letak (UX structure) agar alur aplikasi menjadi mudah dipahami.</p>
            </div>
            <!-- Step 3 -->
            <div class="bg-white border border-outline-variant p-6 rounded-2xl shadow-sm relative group hover:shadow-md transition-shadow">
                <div class="absolute -top-5 left-6 w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-display font-bold shadow-md">3</div>
                <h4 class="font-display text-lg font-bold text-on-surface mt-4 mb-2">High-Fidelity UI</h4>
                <p class="text-xs text-outline leading-relaxed">Desain visual premium dengan pewarnaan estetis, tipografi halus, dan keselarasan branding yang memukau.</p>
            </div>
            <!-- Step 4 -->
            <div class="bg-white border border-outline-variant p-6 rounded-2xl shadow-sm relative group hover:shadow-md transition-shadow">
                <div class="absolute -top-5 left-6 w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-display font-bold shadow-md">4</div>
                <h4 class="font-display text-lg font-bold text-on-surface mt-4 mb-2">Deliver &amp; Support</h4>
                <p class="text-xs text-outline leading-relaxed">Kami menyerahkan berkas Figma rapi, prototipe interaktif, beserta aset pendukung yang siap dikembangkan.</p>
            </div>
        </div>
    </div>
</section>

@endsection
@extends('user.layout')

@section('content')

<!-- Header Section -->
<section class="pt-20 pb-16 bg-surface-container-low border-b border-outline-variant flex justify-center px-6">
    <div class="w-full max-w-6xl text-center max-w-3xl mx-auto space-y-4">
        <span class="text-primary font-bold text-xs uppercase tracking-wider bg-primary/5 px-3 py-1 rounded-full">Profil Studio</span>
        <h1 class="font-display text-4xl lg:text-5xl font-bold text-on-surface leading-tight">Tentang Arcline Studio</h1>
        <p class="font-medium text-base lg:text-lg text-outline max-w-2xl mx-auto leading-relaxed">
            Studio desain dan pengalaman digital yang menggabungkan riset mendalam, estetika visual tinggi, dan struktur interaksi yang jelas untuk produk digital profesional.
        </p>
    </div>
</section>

<!-- Konten Visi & Misi -->
<section class="py-20 flex justify-center px-6">
    <div class="w-full max-w-6xl space-y-16">
        <!-- Deskripsi Utama -->
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <h2 class="font-display text-3xl font-bold text-on-surface leading-tight">Membangun Struktur Desain Terbaik Untuk Masa Depan Digital</h2>
                <p class="text-sm lg:text-base text-outline leading-relaxed">
                    Kami percaya setiap piksel dan tata letak digital pada website atau aplikasi memiliki peran penting. Tidak hanya sekadar estetika, tetapi juga harus nyaman digunakan oleh pengguna untuk pengalaman yang mulus.
                </p>
                <p class="text-sm lg:text-base text-outline leading-relaxed">
                    Dengan memadukan visual minimalis yang premium serta alur UX yang teruji, Arcline Studio siap membantu menghasilkan karya digital terukur yang dapat meningkatkan performa konversi bisnis Anda.
                </p>
            </div>
            <div class="relative h-[320px] rounded-3xl overflow-hidden border border-outline-variant shadow-lg group hover:scale-[1.01] transition-transform duration-500">
                <img alt="Kolaborasi Tim Desainer Arcline Studio" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=1200&auto=format&fit=crop" />
            </div>
        </div>

        <hr class="border-outline-variant">

        <!-- Grid Visi Misi Nilai -->
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Visi -->
            <div class="bg-white border border-outline-variant p-8 rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined font-bold">visibility</span>
                </div>
                <h3 class="font-display text-lg font-bold text-on-surface mb-3">Visi Kami</h3>
                <p class="text-xs text-outline leading-relaxed">
                    Menjadi pionir studio desain UI/UX terdepan yang mendefinisikan ulang standar produk digital lewat keindahan visual premium dan efektivitas interaksi tinggi.
                </p>
            </div>

            <!-- Misi -->
            <div class="bg-white border border-outline-variant p-8 rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined font-bold">task_alt</span>
                </div>
                <h3 class="font-display text-lg font-bold text-on-surface mb-3">Misi Kami</h3>
                <ul class="space-y-3 text-xs text-outline">
                    <li class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-primary text-base mt-0.5">check_circle</span>
                        <span>Menyajikan tata letak antarmuka (UI) yang rapi, responsif, dan adaptif.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-primary text-base mt-0.5">check_circle</span>
                        <span>Menghadirkan riset user-experience (UX) berbasis data riil.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-primary text-base mt-0.5">check_circle</span>
                        <span>Membangun identitas visual yang khas untuk memperkuat nilai brand.</span>
                    </li>
                </ul>
            </div>

            <!-- Nilai Utama -->
            <div class="bg-white border border-outline-variant p-8 rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined font-bold">hub</span>
                </div>
                <h3 class="font-display text-lg font-bold text-on-surface mb-3">Nilai Kami</h3>
                <p class="text-xs text-outline leading-relaxed">
                    <strong>Kreativitas Modern:</strong> Berinovasi tanpa mengorbankan struktur yang rapi.<br><br>
                    <strong>Kejelasan Struktur:</strong> Mengutamakan kerapian hierarki visual &amp; keterbacaan.<br><br>
                    <strong>Kolaborasi Terbuka:</strong> Berjalan beriringan bersama mitra kerja secara transparan.
                </p>
            </div>
        </div>
    </div>
</section>

@endsection
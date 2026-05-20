@extends('user.layout')

@section('content')

<!-- ==========================================
1. HEADER SECTION
========================================== -->
<section class="pt-20 pb-16 bg-surface-container-low border-b border-outline-variant flex justify-center px-6">
    <div class="w-full max-w-6xl text-center max-w-3xl mx-auto space-y-4">
        <span class="text-primary font-bold text-xs uppercase tracking-wider bg-primary/5 px-3 py-1 rounded-full">Showcase Karya</span>
        <h1 class="font-display text-4xl lg:text-5xl font-bold text-on-surface leading-tight">Portofolio Desain &amp; Aset</h1>
        <p class="font-medium text-base lg:text-lg text-outline max-w-2xl mx-auto leading-relaxed">
            Telusuri portofolio karya nyata Arcline Studio, termasuk rancangan UI/UX, dokumentasi proyek, dan presentasi desain profesional.
        </p>
    </div>
</section>

<section class="py-10 bg-surface-container-low border-b border-outline-variant px-6">
    <div class="w-full max-w-6xl mx-auto grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white border border-outline-variant rounded-3xl p-5 shadow-sm">
                <p class="text-[11px] uppercase tracking-wider font-bold text-outline">Pending</p>
                <h3 class="mt-4 text-3xl font-bold text-on-surface">{{ auth()->check() ? ($statusSummary['pending'] ?? 0) : '-' }}</h3>
                <p class="text-xs text-outline mt-3">Proyek menunggu konfirmasi atau review awal.</p>
            </div>
            <div class="bg-white border border-outline-variant rounded-3xl p-5 shadow-sm">
                <p class="text-[11px] uppercase tracking-wider font-bold text-outline">Proses</p>
                <h3 class="mt-4 text-3xl font-bold text-on-surface">{{ auth()->check() ? ($statusSummary['process'] ?? 0) : '-' }}</h3>
                <p class="text-xs text-outline mt-3">Proyek yang sedang dikerjakan tim kreatif.</p>
            </div>
            <div class="bg-white border border-outline-variant rounded-3xl p-5 shadow-sm">
                <p class="text-[11px] uppercase tracking-wider font-bold text-outline">Selesai</p>
                <h3 class="mt-4 text-3xl font-bold text-on-surface">{{ auth()->check() ? ($statusSummary['completed'] ?? 0) : '-' }}</h3>
                <p class="text-xs text-outline mt-3">Proyek yang sudah final &amp; siap serah terima.</p>
            </div>
        </div>

        <div class="bg-white border border-outline-variant rounded-3xl p-6 shadow-sm">
            @auth
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-[11px] uppercase tracking-wider font-bold text-outline">Rekap Status Project Akun</p>
                        <h2 class="mt-3 font-display text-xl font-bold text-on-surface">{{ auth()->user()->name }}</h2>
                    </div>
                    <span class="text-[10px] uppercase tracking-wide px-3 py-1.5 rounded-full bg-primary/10 text-primary font-semibold">Akun Terverifikasi</span>
                </div>

                <div class="mt-6 space-y-4">
                    @if(isset($statusSummary['total']) && $statusSummary['total'] > 0)
                        <div class="grid grid-cols-1 gap-3">
                            @foreach($recentOrders as $order)
                                <div class="rounded-3xl border border-outline-variant p-4 bg-surface-container-low shadow-sm flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-xs text-outline uppercase tracking-wide">Order #{{ $order->id }}</p>
                                        <h3 class="mt-2 font-semibold text-on-surface">{{ $order->notes }}</h3>
                                    </div>
                                    <span class="inline-flex items-center rounded-full px-3 py-1.5 text-[11px] font-semibold {{ $order->status == 'pending' ? 'bg-amber-50 text-amber-700 border border-amber-200' : ($order->status == 'process' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200') }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                        <p class="text-xs text-outline mt-3">Menampilkan 3 pesanan terbaru. Buka halaman Order untuk membuat permintaan baru.</p>
                    @else
                        <div class="rounded-3xl border border-outline-variant p-6 bg-surface-container-low text-center">
                            <p class="font-semibold text-on-surface">Belum ada proyek aktif.</p>
                            <p class="text-xs text-outline mt-2">Mulai pemesanan sekarang untuk melihat status pending, process, dan selesai dalam akun Anda.</p>
                            <a href="{{ route('order.create') }}" class="inline-flex mt-4 items-center justify-center rounded-full bg-primary text-white text-xs font-semibold px-4 py-2 hover:bg-primary-hover transition-colors">Mulai Pemesanan</a>
                        </div>
                    @endif
                </div>
            @else
                <div class="rounded-3xl border border-outline-variant p-6 bg-surface-container-low text-center">
                    <p class="font-semibold text-on-surface">Akses ringkasan status proyek Anda dengan masuk terlebih dahulu.</p>
                    <p class="text-xs text-outline mt-2">Masuk untuk melihat status pending, process, dan completed, serta rincian order terakhir Anda.</p>
                    <a href="{{ route('login') }}" class="inline-flex mt-4 items-center justify-center rounded-full bg-primary text-white text-xs font-semibold px-4 py-2 hover:bg-primary-hover transition-colors">Masuk Akun</a>
                </div>
            @endauth
        </div>
    </div>
</section>

<!-- ==========================================
2. MAIN CATALOG ROOM
========================================== -->
<section class="py-16 flex justify-center px-6">
    <div class="w-full max-w-6xl space-y-8">
        
        <!-- Filter Actions Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 bg-white border border-outline-variant rounded-2xl p-6 shadow-sm">
            <!-- Filter Pills -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0">
                <button class="filter-pill bg-primary text-white font-semibold text-xs px-5 py-3 rounded-full shadow-sm transition-all active:scale-95 shrink-0" data-filter="all">Semua Kategori</button>
                <button class="filter-pill bg-surface-container-low border border-outline-variant text-outline hover:text-on-surface font-semibold text-xs px-5 py-3 rounded-full transition-all active:scale-95 shrink-0" data-filter="desain">Desain &amp; 3D</button>
                <button class="filter-pill bg-surface-container-low border border-outline-variant text-outline hover:text-on-surface font-semibold text-xs px-5 py-3 rounded-full transition-all active:scale-95 shrink-0" data-filter="kontrak">Kontrak Kerja</button>
                <button class="filter-pill bg-surface-container-low border border-outline-variant text-outline hover:text-on-surface font-semibold text-xs px-5 py-3 rounded-full transition-all active:scale-95 shrink-0" data-filter="laporan">Laporan RAB</button>
            </div>

            <!-- Search -->
            <div class="relative w-full md:w-64">
                <span class="material-symbols-outlined absolute left-3 top-2.5 text-outline text-lg pointer-events-none">search</span>
                <input id="search-input" 
                       type="text" 
                       class="w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl pl-10 pr-4 py-2.5 font-medium text-xs text-on-surface focus:outline-none transition-colors"
                       placeholder="Cari cetak biru / dokumen..." />
            </div>
        </div>

        <!-- Document Bento Grid -->
        @php
            $sampleImages = [
                'desain' => 'https://images.unsplash.com/photo-1484417894907-623942c8ee29?auto=format&fit=crop&w=1200&q=80',
                'kontrak' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1200&q=80',
                'laporan' => 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1200&q=80',
            ];
        @endphp

        <div id="document-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 relative">
            
            @forelse($portfolios as $porto)
                @php
                    $previewImage = $porto->image_url ?: ($sampleImages[$porto->category] ?? $sampleImages['desain']);
                @endphp

                <!-- Dynamic Card from Database -->
                <div class="file-card bg-white border border-outline-variant rounded-[32px] overflow-hidden shadow-sm group cursor-pointer hover:shadow-xl transition-all duration-300" 
                     data-category="{{ $porto->category }}" 
                     data-name="{{ strtolower($porto->title) }}" 
                     data-project="{{ strtolower($porto->project_name) }}" 
                     data-id="{{ $porto->id }}"
                     onclick="openDetailModal('{{ $porto->title }}', '{{ $porto->project_name }}', '{{ $porto->category }}', '{{ $porto->file_type }}', '{{ $porto->file_size }}', '{{ $previewImage }}', '{{ $porto->created_at ? $porto->created_at->diffForHumans() : 'baru saja' }}')">
                    <div class="relative overflow-hidden h-64 bg-surface-container-low">
                        <img alt="Pratinjau {{ $porto->title }}" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105" src="{{ $previewImage }}" />
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                        <div class="absolute left-5 bottom-5 right-5 flex flex-col gap-2">
                            <span class="text-[10px] uppercase tracking-[0.25em] text-white/90">{{ $porto->project_name }}</span>
                            <h3 class="text-lg font-semibold text-white leading-tight truncate">{{ $porto->title }}</h3>
                        </div>
                    </div>
                    <div class="p-6 space-y-4">
                        <p class="text-sm text-outline leading-relaxed">{{ $porto->category == 'desain' ? 'Karya desain antarmuka & aset visual' : ($porto->category == 'kontrak' ? 'Dokumen kontrak & perjanjian proyek' : 'Laporan RAB dan anggaran proyek') }} yang sesuai dengan kebutuhan brand dan produk Anda.</p>

                        <div class="grid grid-cols-2 gap-3 text-[11px] text-outline">
                            <div class="rounded-2xl bg-surface-container-low border border-outline-variant px-3 py-2">
                                <span class="block font-semibold text-on-surface">{{ $porto->file_type }}</span>
                                <span>Format file</span>
                            </div>
                            <div class="rounded-2xl bg-surface-container-low border border-outline-variant px-3 py-2">
                                <span class="block font-semibold text-on-surface">{{ $porto->file_size }}</span>
                                <span>Ukuran</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-[10px] text-outline uppercase tracking-wider">
                            <span class="inline-flex items-center gap-2">
                                <span class="material-symbols-outlined text-base">schedule</span>
                                {{ $porto->created_at ? $porto->created_at->diffForHumans() : 'baru saja' }}
                            </span>
                            <span class="px-3 py-1 rounded-full font-semibold {{ $porto->category == 'desain' ? 'bg-orange-50 text-orange-700 border border-orange-200' : ($porto->category == 'kontrak' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200') }}">
                                {{ $porto->category == 'desain' ? 'Desain' : ($porto->category == 'kontrak' ? 'Kontrak' : 'Laporan') }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-surface-container-low border border-outline-variant rounded-2xl">
                    <span class="material-symbols-outlined text-outline text-4xl mb-2 block">folder_off</span>
                    Belum ada dokumen portofolio terunggah di basis data.
                </div>
            @endforelse

        </div>
    </div>
</section>

<!-- ==========================================
3. SHOWCASE DETAIL MODAL (GLASSMORPHISM)
========================================== -->
<div id="detail-modal" class="fixed inset-0 bg-on-surface/40 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden opacity-0 transition-opacity duration-300">
    <div class="bg-white border border-outline-variant rounded-3xl p-6 sm:p-8 w-full max-w-[500px] shadow-2xl scale-95 transition-transform duration-300 space-y-6 relative overflow-hidden">
        <!-- Close button -->
        <button id="close-detail-btn" class="absolute right-6 top-6 text-outline hover:text-on-surface p-1.5 rounded-full hover:bg-surface-container-low transition-colors">
            <span class="material-symbols-outlined text-xl">close</span>
        </button>

        <div class="space-y-4">
            <!-- Image / Category Mockup Preview -->
            <div id="modal-preview-box" class="w-full h-[200px] rounded-2xl border border-outline-variant overflow-hidden bg-surface-container-low flex items-center justify-center relative shadow-inner">
                <img id="modal-preview-img" src="" alt="Pratinjau Aset" class="w-full h-full object-cover hidden">
                <div id="modal-preview-fallback" class="flex flex-col items-center justify-center text-primary space-y-3">
                    <span id="modal-fallback-icon" class="material-symbols-outlined text-5xl font-bold">palette</span>
                    <span class="text-[10px] font-bold text-outline uppercase tracking-wider">Aset Kreatif Arcline Studio</span>
                </div>
            </div>

            <!-- Details -->
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <span id="modal-project" class="text-[10px] uppercase font-bold text-primary tracking-wider px-2.5 py-1 rounded-full bg-primary/10">NAMA PROYEK</span>
                    <span id="modal-category" class="text-[10px] px-2.5 py-1 font-semibold rounded-full">KATEGORI</span>
                </div>
                <h3 id="modal-title" class="font-display text-xl font-bold text-on-surface truncate">nama_file.fig</h3>
                
                <div class="grid grid-cols-2 gap-4 pt-3 border-t border-outline-variant text-xs text-outline font-medium">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-base text-primary">draft</span>
                        <span id="modal-type">Figma Design</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-base text-primary">file_present</span>
                        <span id="modal-size">12.4 MB</span>
                    </div>
                    <div class="flex items-center gap-2 col-span-2">
                        <span class="material-symbols-outlined text-base text-primary">schedule</span>
                        <span>Diperbarui <span id="modal-updated">baru saja</span></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Button -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-outline-variant">
            <button id="close-modal-footer" class="border border-outline-variant text-on-surface hover:bg-surface-container-low font-semibold text-xs px-5 py-2.5 rounded-xl transition-all">Tutup</button>
            <a id="modal-download-link" href="#" onclick="alert('Aset berhasil diunduh secara instan! 🚀'); return false;" class="bg-primary text-white font-semibold text-xs px-6 py-2.5 rounded-xl hover:bg-primary-hover transition-all flex items-center gap-2 shadow-md shadow-primary/10">
                <span class="material-symbols-outlined text-sm">download</span>
                Unduh Aset
            </a>
        </div>
    </div>
</div>

<style>
    .file-card {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .file-card.hidden-card {
        opacity: 0;
        transform: scale(0.9) translateY(10px);
        pointer-events: none;
        position: absolute;
        width: 0;
        height: 0;
        overflow: hidden;
        padding: 0;
        margin: 0;
        border: none;
    }
</style>

<!-- ==========================================
4. INTERACTION JAVASCRIPT
========================================== -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Elements
        const searchInput = document.getElementById('search-input');
        const filterPills = document.querySelectorAll('.filter-pill');
        const detailModal = document.getElementById('detail-modal');
        const closeDetailBtn = document.getElementById('close-detail-btn');
        const closeModalFooter = document.getElementById('close-modal-footer');

        // --- FILTERS LOGIC ---
        filterPills.forEach(pill => {
            pill.addEventListener('click', () => {
                // Update active styling
                filterPills.forEach(p => {
                    p.className = "filter-pill bg-surface-container-low border border-outline-variant text-outline hover:text-on-surface font-semibold text-xs px-5 py-3 rounded-full transition-all active:scale-95 shrink-0";
                });
                pill.className = "filter-pill bg-primary text-white font-semibold text-xs px-5 py-3 rounded-full shadow-sm transition-all active:scale-95 shrink-0";

                const filter = pill.dataset.filter;
                const cards = document.querySelectorAll('.file-card');

                cards.forEach(card => {
                    if (filter === 'all' || card.dataset.category === filter) {
                        card.classList.remove('hidden-card');
                    } else {
                        card.classList.add('hidden-card');
                    }
                });
            });
        });

        // --- SEARCH LOGIC ---
        searchInput.addEventListener('keyup', () => {
            const query = searchInput.value.toLowerCase().trim();
            const cards = document.querySelectorAll('.file-card');

            cards.forEach(card => {
                const name = card.dataset.name.toLowerCase();
                const project = card.dataset.project.toLowerCase();

                if (name.includes(query) || project.includes(query)) {
                    card.classList.remove('hidden-card');
                } else {
                    card.classList.add('hidden-card');
                }
            });
        });

        // --- MODAL UTILS ---
        window.openDetailModal = function(title, project, category, type, size, imageUrl, updated) {
            document.getElementById('modal-title').textContent = title;
            document.getElementById('modal-project').textContent = project;
            document.getElementById('modal-type').textContent = type;
            document.getElementById('modal-size').textContent = size;
            document.getElementById('modal-updated').textContent = updated;

            // Category tag style mapping
            const catTag = document.getElementById('modal-category');
            catTag.textContent = category.charAt(0).toUpperCase() + category.slice(1);
            if (category === 'desain') {
                catTag.className = "text-[10px] px-2.5 py-1 font-semibold rounded-full bg-orange-50 border border-orange-200 text-orange-700";
                document.getElementById('modal-fallback-icon').textContent = "palette";
            } else if (category === 'kontrak') {
                catTag.className = "text-[10px] px-2.5 py-1 font-semibold rounded-full bg-red-50 border border-red-200 text-red-700";
                document.getElementById('modal-fallback-icon').textContent = "description";
            } else {
                catTag.className = "text-[10px] px-2.5 py-1 font-semibold rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700";
                document.getElementById('modal-fallback-icon').textContent = "analytics";
            }

            // Image preview configuration
            const modalImg = document.getElementById('modal-preview-img');
            const modalFallback = document.getElementById('modal-preview-fallback');

            if (imageUrl && imageUrl.trim() !== '') {
                modalImg.src = imageUrl;
                modalImg.classList.remove('hidden');
                modalFallback.classList.add('hidden');
            } else {
                modalImg.classList.add('hidden');
                modalFallback.classList.remove('hidden');
            }

            // Show Modal animations
            detailModal.classList.remove('hidden');
            setTimeout(() => {
                detailModal.classList.remove('opacity-0');
                detailModal.querySelector('div').classList.remove('scale-95');
            }, 50);
        }

        function closeDetailModal() {
            detailModal.querySelector('div').classList.add('scale-95');
            detailModal.classList.add('opacity-0');
            setTimeout(() => {
                detailModal.classList.add('hidden');
            }, 300);
        }

        closeDetailBtn.addEventListener('click', closeDetailModal);
        closeModalFooter.addEventListener('click', closeDetailModal);

        // Click outside modal to close
        detailModal.addEventListener('click', (e) => {
            if (e.target === detailModal) {
                closeDetailModal();
            }
        });
    });
</script>

@endsection
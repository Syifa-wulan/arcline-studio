@extends('admin.layout')

@section('content')

<!-- Header Section -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h2 class="font-display-lg text-2xl font-bold text-on-surface">Pusat Dokumen &amp; Portofolio</h2>
        <p class="font-body-sm text-xs text-outline mt-1">Pantau dan kelola aset rancangan, kontrak, dan laporan cetak biru yang tampil di katalog publik.</p>
    </div>
    
    <div class="bg-primary-container/10 border border-primary-container/20 rounded-xl px-4 py-2 flex items-center gap-2.5">
        <span class="material-symbols-outlined text-primary text-xl">folder</span>
        <div>
            <span class="block text-[10px] text-outline uppercase font-bold tracking-wider">Total Berkas</span>
            <strong class="text-sm font-bold text-primary font-headline-sm">{{ $portfolios->count() }} Berkas Aktif</strong>
        </div>
    </div>
</div>

<!-- Table / Card List of Documents -->
@php
    $sampleImages = [
        'desain' => asset('images/portfolio-sample-1.svg'),
        'kontrak' => asset('images/portfolio-sample-2.svg'),
        'laporan' => asset('images/portfolio-sample-3.svg'),
    ];
@endphp

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    @forelse($portfolios as $porto)
        @php
            $previewImage = $porto->image_url ?: ($sampleImages[$porto->category] ?? $sampleImages['desain']);
        @endphp

        <div class="bg-white border border-outline-variant rounded-3xl overflow-hidden shadow-sm group">
            <div class="relative h-52 overflow-hidden bg-surface-container-low">
                <img src="{{ $previewImage }}" alt="{{ $porto->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/60 to-transparent px-5 py-4">
                    <p class="text-[10px] uppercase tracking-wider text-white/80">{{ $porto->project_name }}</p>
                    <h3 class="mt-2 text-lg font-semibold text-white truncate">{{ $porto->title }}</h3>
                </div>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-[10px] uppercase tracking-wide font-bold {{ $porto->category == 'desain' ? 'bg-orange-50 text-orange-700 border-orange-200' : ($porto->category == 'kontrak' ? 'bg-red-50 text-red-700 border-red-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200') }} border px-3 py-1 rounded-full">
                        {{ $porto->category == 'desain' ? 'Desain & 3D' : ($porto->category == 'kontrak' ? 'Kontrak Kerja' : 'Laporan RAB') }}
                    </span>
                    <span class="text-[10px] text-outline">{{ $porto->created_at ? $porto->created_at->translatedFormat('d M Y') : 'Sistem' }}</span>
                </div>

                <p class="text-sm text-outline leading-relaxed">{{ $porto->file_type }} • {{ $porto->file_size }}</p>

                <div class="flex flex-wrap gap-2 items-center justify-between">
                    <span class="text-xs text-outline">ID: {{ $porto->id }}</span>
                    <form action="{{ route('admin.portfolios.destroy', $porto->id) }}" method="POST" class="inline delete-form-admin">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="delete-btn-admin inline-flex items-center gap-2 rounded-full border border-error/20 bg-error/5 text-error text-xs font-semibold px-3 py-2 transition hover:bg-error/10 active:scale-95">
                            <span class="material-symbols-outlined text-base">delete</span>
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white border border-outline-variant rounded-3xl p-10 text-center text-outline shadow-sm">
            <span class="material-symbols-outlined text-5xl mb-4 block">folder_off</span>
            <p class="font-semibold text-on-surface">Belum ada dokumen portofolio terunggah di sistem database.</p>
            <p class="text-xs mt-2">Silakan tambahkan aset portofolio melalui panel admin.</p>
        </div>
    @endforelse
</div>

<!-- Simulated Delete Confirmation Modal -->
<div id="delete-modal" class="fixed inset-0 bg-on-surface/50 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden opacity-0 transition-opacity duration-300">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 sm:p-8 w-full max-w-[400px] shadow-2xl scale-95 transition-transform duration-300 text-center">
        <span class="material-symbols-outlined text-error text-5xl mb-4 animate-bounce">warning</span>
        <h3 class="font-headline-sm text-lg font-bold text-on-surface">Hapus Berkas Ini?</h3>
        <p class="font-body-sm text-xs text-outline mt-2 leading-relaxed">Tindakan ini bersifat permanen dan berkas tidak akan tampil lagi di katalog publik.</p>
        
        <div class="flex items-center justify-center gap-3 mt-6">
            <button type="button" id="btn-cancel-delete" class="border border-outline-variant text-outline hover:text-on-surface font-label-md text-xs px-5 py-2.5 rounded-xl transition-all font-semibold">Batal</button>
            <button type="button" id="btn-confirm-delete" class="bg-error text-on-error font-label-md text-xs px-5 py-2.5 rounded-xl hover:bg-error/95 transition-all font-semibold shadow-sm">Ya, Hapus</button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const deleteButtons = document.querySelectorAll('.delete-btn-admin');
        const deleteModal = document.getElementById('delete-modal');
        const btnCancel = document.getElementById('btn-cancel-delete');
        const btnConfirm = document.getElementById('btn-confirm-delete');
        let formToSubmit = null;

        deleteButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                formToSubmit = btn.closest('form');
                // Open confirmation modal
                deleteModal.classList.remove('hidden');
                setTimeout(() => {
                    deleteModal.classList.remove('opacity-0');
                    deleteModal.querySelector('div').classList.remove('scale-95');
                }, 50);
            });
        });

        const closeModal = () => {
            deleteModal.querySelector('div').classList.add('scale-95');
            deleteModal.classList.add('opacity-0');
            setTimeout(() => {
                deleteModal.classList.add('hidden');
                formToSubmit = null;
            }, 300);
        };

        if(btnCancel) btnCancel.addEventListener('click', closeModal);
        
        if(btnConfirm) {
            btnConfirm.addEventListener('click', () => {
                if(formToSubmit) {
                    closeModal();
                    formToSubmit.submit();
                }
            });
        }
    });
</script>

@endsection

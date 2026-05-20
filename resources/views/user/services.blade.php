@extends('user.layout')

@section('content')

<!-- Header Section -->
<section class="pt-20 pb-16 bg-surface-container-low border-b border-outline-variant flex justify-center px-6">
    <div class="w-full max-w-6xl text-center max-w-3xl mx-auto space-y-4">
        <span class="text-primary font-bold text-xs uppercase tracking-wider bg-primary/5 px-3 py-1 rounded-full">Katalog Paket</span>
        <h1 class="font-display text-4xl lg:text-5xl font-bold text-on-surface leading-tight">Layanan Kreatif &amp; Desain</h1>
        <p class="font-medium text-base lg:text-lg text-outline max-w-2xl mx-auto leading-relaxed">
            Temukan pilihan paket layanan profesional kami yang dirancang secara matang, interaktif, dan optimal. Temukan solusi yang paling sesuai dengan kebutuhan bisnis Anda.
        </p>
    </div>
</section>

<!-- Services Grid -->
<section class="py-20 flex justify-center px-6">
    <div class="w-full max-w-6xl">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($products as $p)
                <!-- Dynamic Card -->
                <div class="bg-white border border-outline-variant p-8 rounded-2xl hover:shadow-[0_12px_40px_rgb(0,0,0,0.03)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between h-full group relative overflow-hidden">
                    <div>
                        <!-- Icon mapping fallback -->
                        <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center mb-6 group-hover:scale-110 transition-all shadow-md shadow-primary/5">
                            @if(Str::contains(Str::lower($p->name), ['design', 'ui', 'ux', 'logo', 'desain']))
                                <span class="material-symbols-outlined text-2xl font-bold" style="font-variation-settings: 'FILL' 1;">design_services</span>
                            @elseif(Str::contains(Str::lower($p->name), ['seo', 'maintenance', 'optimize', 'kelola']))
                                <span class="material-symbols-outlined text-2xl font-bold" style="font-variation-settings: 'FILL' 1;">troubleshoot</span>
                            @else
                                <span class="material-symbols-outlined text-2xl font-bold" style="font-variation-settings: 'FILL' 1;">code_blocks</span>
                            @endif
                        </div>
                        
                        <h3 class="font-display text-xl font-bold text-on-surface mb-3 group-hover:text-primary transition-colors">{{ $p->name }}</h3>
                        <p class="text-xs text-outline leading-relaxed mb-6">{{ $p->description }}</p>
                    </div>

                    <div class="pt-6 border-t border-outline-variant flex items-center justify-between mt-auto">
                        <div class="flex flex-col">
                            <span class="text-[10px] text-outline uppercase font-bold tracking-wider">Investasi Mulai</span>
                            <span class="font-display text-lg font-bold text-primary">Rp {{ number_format($p->price, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('order.create') }}" class="bg-primary text-white font-semibold text-xs px-5 py-3 rounded-xl hover:bg-primary-hover transition-colors active:scale-95 shadow-md shadow-primary/10">
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-surface-container-low border border-outline-variant rounded-2xl">
                    <span class="material-symbols-outlined text-outline text-4xl mb-3 block">inventory_2</span>
                    <p class="font-medium text-sm text-outline">Belum ada paket layanan kreatif yang tersedia di katalog saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection
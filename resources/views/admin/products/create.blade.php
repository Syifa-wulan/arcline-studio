@extends('admin.layout')

@section('content')

<div class="max-w-2xl bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 md:p-8 shadow-sm">
    <div class="mb-6">
        <h2 class="font-headline-sm text-lg font-bold text-on-surface">Tambah Produk Baru</h2>
        <p class="font-body-sm text-[11px] text-outline">Simulasikan penambahan produk layanan digital baru ke database</p>
    </div>

    <form method="POST" action="/admin/products" class="space-y-5">
        @csrf

        <!-- PRODUCT NAME -->
        <div class="space-y-1.5">
            <label class="block text-xs font-semibold text-on-surface">Nama Produk</label>
            <input name="name" type="text" class="w-full bg-surface-container-low border border-outline-variant rounded-xl px-4 py-3 text-xs text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" placeholder="e.g. Premium UI/UX Design System" required>
        </div>

        <!-- DESCRIPTION -->
        <div class="space-y-1.5">
            <label class="block text-xs font-semibold text-on-surface">Deskripsi Produk</label>
            <textarea name="description" rows="4" class="w-full bg-surface-container-low border border-outline-variant rounded-xl px-4 py-3 text-xs text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all resize-none" placeholder="Deskripsikan fitur-fitur utama dan penawaran dari produk ini..."></textarea>
        </div>

        <!-- PRICE -->
        <div class="space-y-1.5">
            <label class="block text-xs font-semibold text-on-surface">Harga Layanan (Rp)</label>
            <div class="relative">
                <span class="absolute left-4 top-3.5 text-xs text-outline font-semibold select-none">Rp</span>
                <input type="text" id="price_display" class="w-full bg-surface-container-low border border-outline-variant rounded-xl pl-10 pr-4 py-3 text-xs text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all font-semibold" placeholder="e.g. 5.000.000" required>
            </div>
            <!-- REAL HIDDEN VALUE SENT TO DATABASE -->
            <input type="hidden" name="price" id="price">
        </div>

        <!-- BUTTON ACTIONS -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-outline-variant/60">
            <a href="/admin/products" class="bg-surface-container-low text-on-surface hover:bg-surface-container-high font-label-md text-xs px-5 py-2.5 rounded-xl transition-all font-bold">
                Batal
            </a>
            <button type="submit" class="bg-primary text-on-primary hover:bg-primary/90 font-label-md text-xs px-6 py-2.5 rounded-xl transition-all shadow-sm font-semibold flex items-center gap-1.5">
                <span class="material-symbols-outlined text-sm">save</span>
                Simpan Produk
            </button>
        </div>
    </form>
</div>

<!-- SCRIPT AUTO RUPIAH -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const display = document.getElementById('price_display');
        const real = document.getElementById('price');

        if (display && real) {
            display.addEventListener('input', function() {
                let value = this.value.replace(/[^0-9]/g, '');
                
                real.value = value;

                if (value) {
                    this.value = parseInt(value).toLocaleString('id-ID');
                } else {
                    this.value = '';
                }
            });
        }
    });
</script>

@endsection
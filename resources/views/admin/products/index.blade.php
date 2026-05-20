@extends('admin.layout')

@section('content')

<div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="font-headline-sm text-lg font-bold text-on-surface">Products Catalog</h2>
            <p class="font-body-sm text-[11px] text-outline">Manage digital service products and specifications</p>
        </div>

        <a href="/admin/products/create" class="bg-primary text-on-primary font-label-md text-xs px-5 py-2.5 rounded-xl hover:bg-primary/90 transition-colors shadow-sm font-semibold flex items-center justify-center gap-1.5 self-start sm:self-auto">
            <span class="material-symbols-outlined text-base">add</span>
            Add Product
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-outline-variant">
                    <th class="pb-3 text-xs uppercase font-bold text-outline">Name</th>
                    <th class="pb-3 text-xs uppercase font-bold text-outline">Description</th>
                    <th class="pb-3 text-xs uppercase font-bold text-outline">Price</th>
                    <th class="pb-3 text-xs uppercase font-bold text-outline text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/40">
                @foreach($products as $product)
                    <tr class="hover:bg-surface-container-low/30 transition-colors">
                        <!-- NAME -->
                        <td class="py-4 font-semibold text-xs text-on-surface">
                            {{ $product->name }}
                        </td>

                        <!-- DESCRIPTION -->
                        <td class="py-4 text-[11px] text-outline max-w-[300px] truncate" title="{{ $product->description }}">
                            {{ $product->description }}
                        </td>

                        <!-- PRICE -->
                        <td class="py-4 text-xs font-bold text-on-surface">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </td>

                        <!-- ACTION -->
                        <td class="py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="/admin/products/{{ $product->id }}/edit" class="border border-amber-300 text-amber-700 hover:bg-amber-50 font-label-md text-[10px] px-3.5 py-1.5 rounded-lg transition-colors font-bold flex items-center gap-1">
                                    <span class="material-symbols-outlined text-xs">edit</span> Edit
                                </a>

                                <form method="POST" action="/admin/products/{{ $product->id }}" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="border border-error text-error hover:bg-error-container/20 font-label-md text-[10px] px-3.5 py-1.5 rounded-lg transition-colors font-bold flex items-center gap-1">
                                        <span class="material-symbols-outlined text-xs">delete</span> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
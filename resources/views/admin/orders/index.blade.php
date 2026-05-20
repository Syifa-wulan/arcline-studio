@extends('admin.layout')

@section('content')

<div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 shadow-sm">
    <div class="mb-6">
        <h2 class="font-headline-sm text-lg font-bold text-on-surface">Manage Orders</h2>
        <p class="font-body-sm text-[11px] text-outline">Perbarui status pengerjaan proyek pesanan atau hapus invoice pelanggan</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-outline-variant">
                    <th class="pb-3 text-xs uppercase font-bold text-outline">Customer</th>
                    <th class="pb-3 text-xs uppercase font-bold text-outline">Service</th>
                    <th class="pb-3 text-xs uppercase font-bold text-outline">Qty</th>
                    <th class="pb-3 text-xs uppercase font-bold text-outline">Total</th>
                    <th class="pb-3 text-xs uppercase font-bold text-outline">Status Pengerjaan</th>
                    <th class="pb-3 text-xs uppercase font-bold text-outline">Notes</th>
                    <th class="pb-3 text-xs uppercase font-bold text-outline text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/40">
                @foreach($orders as $order)
                    <tr class="hover:bg-surface-container-low/30 transition-colors">
                        <!-- CUSTOMER -->
                        <td class="py-4 font-semibold text-xs text-on-surface">
                            {{ $order->customer->name ?? '-' }}
                        </td>

                        <!-- SERVICE -->
                        <td class="py-4 text-xs text-on-surface">
                            @foreach($order->details as $detail)
                                <div class="font-semibold text-primary mb-0.5">
                                    {{ $detail->product->name ?? '-' }}
                                </div>
                            @endforeach
                        </td>

                        <!-- QTY -->
                        <td class="py-4 text-xs text-on-surface font-semibold">
                            @foreach($order->details as $detail)
                                <div>{{ $detail->qty }} unit(s)</div>
                            @endforeach
                        </td>

                        <!-- TOTAL -->
                        <td class="py-4 text-xs text-on-surface font-bold">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </td>

                        <!-- STATUS (INLINE UPDATE) -->
                        <td class="py-4">
                            <form method="POST" action="/admin/orders/{{ $order->id }}" class="inline-block">
                                @csrf
                                @method('PUT')

                                <select name="status" onchange="this.form.submit()" class="bg-surface-container-low border border-outline-variant rounded-xl text-xs px-3 py-1.5 font-bold outline-none cursor-pointer focus:border-primary focus:ring-1 focus:ring-primary transition-all
                                    @if($order->status == 'pending') text-amber-600 border-amber-300
                                    @elseif($order->status == 'completed' || $order->status == 'done') text-emerald-600 border-emerald-300
                                    @elseif($order->status == 'process') text-blue-600 border-blue-300
                                    @else text-outline border-outline-variant @endif">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="process" {{ $order->status == 'process' ? 'selected' : '' }}>Process</option>
                                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </form>
                        </td>

                        <!-- NOTES -->
                        <td class="py-4 text-[11px] text-outline max-w-[200px] truncate" title="{{ $order->notes }}">
                            {{ $order->notes ?? '-' }}
                        </td>

                        <!-- ACTION -->
                        <td class="py-4 text-right">
                            <form method="POST" action="/admin/orders/{{ $order->id }}" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data order ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="border border-error text-error hover:bg-error-container/20 font-label-md text-[10px] px-3.5 py-1.5 rounded-lg transition-colors font-bold flex items-center gap-1 ml-auto">
                                    <span class="material-symbols-outlined text-xs">delete</span>
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
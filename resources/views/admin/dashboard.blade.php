@extends('admin.layout')

@section('content')

<!-- ==========================================
1. BENTO STATS CARDS
========================================== -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

    <!-- TOTAL ORDER -->
    <div class="bg-gradient-to-br from-indigo-500 to-indigo-700 rounded-2xl p-6 text-white shadow-sm hover:-translate-y-1 transition-transform duration-300">
        <div class="flex justify-between items-start">
            <span class="text-xs uppercase tracking-wider font-bold opacity-80">Total Orders</span>
            <span class="material-symbols-outlined text-2xl opacity-80">receipt_long</span>
        </div>
        <h2 class="font-headline-lg text-4xl font-bold mt-4">{{ $totalOrder }}</h2>
        <p class="font-body-sm text-xs mt-2 opacity-80">Total order customer</p>
    </div>

    <!-- PRODUCTS -->
    <div class="bg-gradient-to-br from-sky-400 to-indigo-600 rounded-2xl p-6 text-white shadow-sm hover:-translate-y-1 transition-transform duration-300">
        <div class="flex justify-between items-start">
            <span class="text-xs uppercase tracking-wider font-bold opacity-80">Products</span>
            <span class="material-symbols-outlined text-2xl opacity-80">shopping_bag</span>
        </div>
        <h2 class="font-headline-lg text-4xl font-bold mt-4">{{ $totalProduct }}</h2>
        <p class="font-body-sm text-xs mt-2 opacity-80">Available services</p>
    </div>

    <!-- CUSTOMERS -->
    <div class="bg-gradient-to-br from-amber-400 to-orange-600 rounded-2xl p-6 text-white shadow-sm hover:-translate-y-1 transition-transform duration-300">
        <div class="flex justify-between items-start">
            <span class="text-xs uppercase tracking-wider font-bold opacity-80">Customers</span>
            <span class="material-symbols-outlined text-2xl opacity-80">group</span>
        </div>
        <h2 class="font-headline-lg text-4xl font-bold mt-4">{{ $totalCustomer }}</h2>
        <p class="font-body-sm text-xs mt-2 opacity-80">Registered customer</p>
    </div>

    <!-- COMPLETED -->
    <div class="bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-2xl p-6 text-white shadow-sm hover:-translate-y-1 transition-transform duration-300">
        <div class="flex justify-between items-start">
            <span class="text-xs uppercase tracking-wider font-bold opacity-80">Completed</span>
            <span class="material-symbols-outlined text-2xl opacity-80">check_circle</span>
        </div>
        <h2 class="font-headline-lg text-4xl font-bold mt-4">{{ $completed }}</h2>
        <p class="font-body-sm text-xs mt-2 opacity-80">Finished projects</p>
    </div>

</div>

<!-- ==========================================
2. SECOND ROW STATS (REVENUE & PENDING)
========================================== -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">

    <!-- REVENUE -->
    <div class="bg-gradient-to-br from-slate-800 to-slate-950 rounded-2xl p-6 text-white shadow-sm hover:-translate-y-1 transition-transform duration-300">
        <div class="flex justify-between items-start">
            <span class="text-xs uppercase tracking-wider font-bold opacity-80">Total Revenue</span>
            <span class="material-symbols-outlined text-2xl text-emerald-400">payments</span>
        </div>
        <h2 class="font-headline-lg text-3xl sm:text-4xl font-bold mt-4 text-emerald-400">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
        <p class="font-body-sm text-xs mt-2 opacity-80">Total omset seluruh transaksi</p>
    </div>

    <!-- PENDING -->
    <div class="bg-gradient-to-br from-purple-500 to-indigo-800 rounded-2xl p-6 text-white shadow-sm hover:-translate-y-1 transition-transform duration-300">
        <div class="flex justify-between items-start">
            <span class="text-xs uppercase tracking-wider font-bold opacity-80">Pending Orders</span>
            <span class="material-symbols-outlined text-2xl text-amber-300">pending_actions</span>
        </div>
        <h2 class="font-headline-lg text-4xl font-bold mt-4 text-amber-300">{{ $pending }}</h2>
        <p class="font-body-sm text-xs mt-2 opacity-80">Orders waiting process</p>
    </div>

</div>

<!-- ==========================================
3. RECENT ORDERS TABLE
========================================== -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 shadow-sm mt-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="font-headline-sm text-lg font-bold text-on-surface">Recent Orders</h2>
        <a href="/admin/orders" class="bg-primary text-on-primary font-label-md text-xs px-4 py-2 rounded-xl hover:bg-primary/90 transition-colors shadow-sm font-semibold flex items-center gap-1.5">
            View All
            <span class="material-symbols-outlined text-sm">arrow_forward</span>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-outline-variant">
                    <th class="pb-3 text-xs uppercase font-bold text-outline">Customer</th>
                    <th class="pb-3 text-xs uppercase font-bold text-outline">Service</th>
                    <th class="pb-3 text-xs uppercase font-bold text-outline">Qty</th>
                    <th class="pb-3 text-xs uppercase font-bold text-outline">Total</th>
                    <th class="pb-3 text-xs uppercase font-bold text-outline">Status</th>
                    <th class="pb-3 text-xs uppercase font-bold text-outline">Notes</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/40">
                @forelse($orders as $order)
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
                                <div>{{ $detail->qty }} units</div>
                            @endforeach
                        </td>

                        <!-- TOTAL -->
                        <td class="py-4 text-xs text-on-surface font-bold">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </td>

                        <!-- STATUS -->
                        <td class="py-4">
                            @if($order->status == 'pending')
                                <span class="text-[10px] px-2 py-0.5 bg-amber-50 border border-amber-200 text-amber-700 font-semibold rounded-full">
                                    Pending
                                </span>
                            @elseif($order->status == 'completed' || $order->status == 'done')
                                <span class="text-[10px] px-2 py-0.5 bg-emerald-50 border border-emerald-200 text-emerald-700 font-semibold rounded-full">
                                    Completed
                                </span>
                            @elseif($order->status == 'process')
                                <span class="text-[10px] px-2 py-0.5 bg-blue-50 border border-blue-200 text-blue-700 font-semibold rounded-full">
                                    Process
                                </span>
                            @else
                                <span class="text-[10px] px-2 py-0.5 bg-outline-variant/20 border border-outline text-outline font-semibold rounded-full">
                                    {{ ucfirst($order->status) }}
                                </span>
                            @endif
                        </td>

                        <!-- NOTES -->
                        <td class="py-4 text-[11px] text-outline max-w-[200px] truncate" title="{{ $order->notes ?? '-' }}">
                            {{ $order->notes ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-outline text-xs">
                            No orders yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
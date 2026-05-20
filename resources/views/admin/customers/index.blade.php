@extends('admin.layout')

@section('content')

<div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 shadow-sm">
    <div class="mb-6">
        <h2 class="font-headline-sm text-lg font-bold text-on-surface">Registered Customers</h2>
        <p class="font-body-sm text-[11px] text-outline">Daftar kontak pelanggan aktif yang terdaftar di sistem Arcline Studio</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-outline-variant">
                    <th class="pb-3 text-xs uppercase font-bold text-outline">Name</th>
                    <th class="pb-3 text-xs uppercase font-bold text-outline">Email</th>
                    <th class="pb-3 text-xs uppercase font-bold text-outline">Phone</th>
                    <th class="pb-3 text-xs uppercase font-bold text-outline">Address</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/40">
                @foreach($customers as $customer)
                    <tr class="hover:bg-surface-container-low/30 transition-colors">
                        <!-- NAME -->
                        <td class="py-4 font-semibold text-xs text-on-surface">
                            {{ $customer->name }}
                        </td>

                        <!-- EMAIL -->
                        <td class="py-4 text-xs text-on-surface font-semibold">
                            {{ $customer->email }}
                        </td>

                        <!-- PHONE -->
                        <td class="py-4 text-xs text-outline font-semibold">
                            {{ $customer->phone }}
                        </td>

                        <!-- ADDRESS -->
                        <td class="py-4 text-xs text-outline max-w-[250px] truncate" title="{{ $customer->address }}">
                            {{ $customer->address }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
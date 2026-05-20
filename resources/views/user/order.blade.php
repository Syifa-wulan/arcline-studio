@extends('user.layout')

@section('content')

<!-- Header Section -->
<section class="pt-20 pb-16 bg-surface-container-low border-b border-outline-variant flex justify-center px-6">
    <div class="w-full max-w-6xl text-center max-w-3xl mx-auto space-y-4">
        <span class="text-primary font-bold text-xs uppercase tracking-wider bg-primary/5 px-3 py-1 rounded-full">Formulir Pesanan</span>
        <h1 class="font-display text-4xl lg:text-5xl font-bold text-on-surface leading-tight">Mulai Proyek Desain Anda</h1>
        <p class="font-medium text-base lg:text-lg text-outline max-w-2xl mx-auto leading-relaxed">
            Pilih paket desain UI/UX premium secara instan. Tim kami akan membantu mewujudkan produk digital brand Anda dengan proses yang jelas dan profesional.
        </p>
    </div>
</section>

<!-- Main Container -->
<section class="py-16 flex justify-center px-6">
    <div class="w-full max-w-xl">
        <!-- Notification Alert -->
        @if(session('success'))
            <div class="mb-8 font-semibold text-sm text-emerald-600 bg-emerald-50 border border-emerald-200 p-5 rounded-2xl flex items-start gap-3.5 shadow-sm animate-fade-in">
                <span class="material-symbols-outlined text-emerald-600 shrink-0 mt-0.5">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(isset($user))
            <div class="mb-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-3xl border border-outline-variant bg-surface-container-low p-5">
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-outline">Akun Anda</p>
                    <h3 class="mt-3 text-lg font-semibold text-on-surface">{{ $user->name }}</h3>
                    <p class="text-xs text-outline mt-2">{{ $user->email }}</p>
                </div>

                <div class="rounded-3xl border border-outline-variant bg-surface-container-low p-5">
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-outline">Ringkasan Order Terbaru</p>
                    @if($customerOrders->count())
                        <div class="mt-4 space-y-3">
                            @foreach($customerOrders as $order)
                                <div class="rounded-3xl border border-outline-variant p-3 bg-white">
                                    <p class="text-[11px] uppercase tracking-wider text-outline">Order #{{ $order->id }}</p>
                                    <p class="mt-1 text-sm font-semibold text-on-surface">{{ \Illuminate\Support\Str::limit($order->notes, 40) }}</p>
                                    <span class="inline-flex items-center mt-2 rounded-full px-3 py-1 text-[11px] font-semibold {{ $order->status == 'pending' ? 'bg-amber-50 text-amber-700 border border-amber-200' : ($order->status == 'process' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200') }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-4 text-xs text-outline">Belum ada pesanan. Isi form di bawah untuk memulai proyekmu.</p>
                    @endif
                </div>
            </div>
        @endif

        <div class="bg-white border border-outline-variant rounded-3xl p-8 shadow-sm">
            <form method="POST" action="{{ route('order.store') }}" class="space-y-6">
                @csrf
                <div class="mb-6 space-y-2">
                    <h2 class="font-display text-xl font-bold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-2xl font-bold">rocket_launch</span>
                        Formulir Pemesanan Cepat
                    </h2>
                <p class="text-xs text-outline">Silakan isi data singkat Anda di bawah ini. Tim desainer kami akan menghubungi Anda melalui WhatsApp atau melalui alamat Email.</p>
                <!-- Client Name -->
                <div>
                    <label for="name" class="block text-xs text-on-surface mb-2 font-bold uppercase tracking-wider">Nama Lengkap</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-4 text-outline text-lg pointer-events-none">person</span>
                        <input id="name" 
                               type="text" 
                               name="name" 
                               required 
                               value="{{ old('name', $user->name ?? '') }}"
                               class="pl-11 pr-4 py-3 w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl font-medium text-sm text-on-surface focus:outline-none transition-colors shadow-sm"
                               placeholder="Contoh: Budi Santoso" />
                    </div>
                </div>

                <!-- Client Phone -->
                <div>
                    <label for="phone" class="block text-xs text-on-surface mb-2 font-bold uppercase tracking-wider">Nomor WhatsApp (Aktif)</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-4 text-outline text-lg pointer-events-none">phone</span>
                        <input id="phone" 
                               type="text" 
                               name="phone" 
                               value="{{ old('phone') }}"
                               required 
                               class="pl-11 pr-4 py-3 w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl font-medium text-sm text-on-surface focus:outline-none transition-colors shadow-sm"
                               placeholder="Contoh: 081234567890" />
                    </div>
                    <span class="text-[10px] text-outline mt-1 block">Konfirmasi desain dan detail proyek akan dikirim ke nomor WhatsApp ini.</span>
                </div>

                <!-- Client Email (Optional) -->
                <div>
                    <label for="email" class="block text-xs text-on-surface mb-2 font-bold uppercase tracking-wider">Alamat Email (Opsional)</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-4 text-outline text-lg pointer-events-none">mail</span>
                        <input id="email" 
                               type="email" 
                               name="email" 
                               value="{{ old('email', $user->email ?? '') }}"
                               {{ isset($user) ? 'disabled' : '' }}
                               class="pl-11 pr-4 py-3 w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl font-medium text-sm text-on-surface focus:outline-none transition-colors shadow-sm"
                               placeholder="nama@email.com (jika ada)" />
                    </div>
                </div>

                <!-- Select Service -->
                <div>
                    <label for="product_id" class="block text-xs text-on-surface mb-2 font-bold uppercase tracking-wider">Pilih Paket Layanan</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-4 text-outline text-lg pointer-events-none">design_services</span>
                        <select id="product_id" 
                                name="product_id" 
                                required 
                                class="pl-11 pr-10 py-3 w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl font-medium text-sm text-on-surface focus:outline-none transition-colors shadow-sm cursor-pointer appearance-none">
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} (Mulai Rp {{ number_format($product->price, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        <span class="material-symbols-outlined absolute right-4 text-outline pointer-events-none">expand_more</span>
                    </div>
                </div>

                <!-- Request Notes -->
                <div>
                    <label for="notes" class="block text-xs text-on-surface mb-2 font-bold uppercase tracking-wider">Detail / Catatan Kebutuhan Desain</label>
                    <div class="relative flex items-start">
                        <span class="material-symbols-outlined absolute left-4 top-3.5 text-outline text-lg pointer-events-none">description</span>
                        <textarea id="notes" 
                                  name="notes" 
                                  rows="4" 
                                  required 
                                  class="pl-11 pr-4 py-3 w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl font-medium text-sm text-on-surface focus:outline-none transition-colors shadow-sm"
                                  placeholder="Jelaskan secara singkat apa yang ingin Anda buat (misal: Redesign aplikasi kasir, landing page branding e-commerce, dll)...">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <!-- Payment Info Alert -->
                <div class="bg-indigo-50 border border-indigo-100 p-4 rounded-2xl flex items-start gap-3">
                    <span class="material-symbols-outlined text-primary text-xl font-bold mt-0.5">info</span>
                    <p class="text-[11px] text-outline leading-relaxed">
                        <strong>Metode Pembayaran:</strong> Anda tidak perlu membayar saat ini. Isi formulir di atas, lalu kami akan mengirimkan rincian invoice dan instruksi pembayaran via transfer bank (DP 50% setelah kesepakatan proyek).
                    </p>
                </div>

                <!-- Submit Button -->
                <div class="pt-3">
                    <button type="submit" class="w-full bg-primary text-white font-semibold text-sm py-4 px-6 rounded-xl hover:bg-primary-hover transition-all duration-300 active:scale-95 shadow-md shadow-primary/10 flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-lg">arrow_forward</span>
                        Kirim Pemesanan ⚡
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection
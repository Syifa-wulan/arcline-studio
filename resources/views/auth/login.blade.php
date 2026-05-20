<x-guest-layout>
    <div class="mb-8 space-y-1">
        <h2 class="font-display text-2xl font-bold text-on-surface">Masuk Akun Pelanggan</h2>
        <p class="text-xs text-outline">Gunakan alamat email dan kata sandi Anda untuk melihat status pesanan dan membuat permintaan layanan.</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-4 font-semibold text-xs text-emerald-600 bg-emerald-50 border border-emerald-200 p-3.5 rounded-xl">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Login (Email / Name) -->
        <div class="space-y-1.5">
            <label for="login" class="block text-xs font-bold uppercase tracking-wider text-on-surface">Alamat Email atau Nama Lengkap</label>
            <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-3 text-outline text-lg pointer-events-none">person</span>
                <input id="login" 
                       type="text" 
                       name="login" 
                       value="{{ old('login') }}" 
                       required 
                       autofocus 
                       class="pl-10 pr-4 py-2.5 w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl font-medium text-xs text-on-surface focus:outline-none transition-colors shadow-sm"
                       placeholder="nama@email.com atau Nama Lengkap" />
            </div>
            @if ($errors->has('login'))
                <p class="text-error text-xs mt-1.5 font-semibold flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">error</span>
                    {{ $errors->first('login') }}
                </p>
            @endif
        </div>

        <!-- Password -->
        <div class="space-y-1.5">
            <div class="flex justify-between items-center">
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-on-surface">Kata Sandi</label>
            </div>
            <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-3 text-outline text-lg pointer-events-none">lock</span>
                <input id="password" 
                       type="password" 
                       name="password" 
                       required 
                       autocomplete="current-password" 
                       class="pl-10 pr-4 py-2.5 w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl font-medium text-xs text-on-surface focus:outline-none transition-colors shadow-sm"
                       placeholder="••••••••" />
            </div>
            @if ($errors->has('password'))
                <p class="text-error text-xs mt-1.5 font-semibold flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">error</span>
                    {{ $errors->first('password') }}
                </p>
            @endif
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" 
                   type="checkbox" 
                   name="remember" 
                   class="rounded border-outline-variant text-primary focus:ring-primary h-4 w-4 bg-surface-container-low cursor-pointer" />
            <label for="remember_me" class="ml-2 text-xs text-outline cursor-pointer select-none font-medium">
                Ingat sesi masuk saya
            </label>
        </div>

        <!-- Action Button -->
        <div class="pt-2">
            <button type="submit" class="w-full bg-primary text-white font-semibold text-xs py-3.5 px-6 rounded-xl hover:bg-primary-hover transition-colors active:scale-95 shadow-md shadow-primary/10">
                Masuk Sekarang
            </button>
        </div>

        <!-- Additional Link -->
        @if (Route::has('register'))
            <div class="text-center font-body-sm text-xs text-outline pt-2">
                Belum memiliki akun? 
                <a href="{{ route('register') }}" class="text-primary hover:underline font-semibold">Daftar sekarang</a>
            </div>
        @endif
    </form>
</x-guest-layout>

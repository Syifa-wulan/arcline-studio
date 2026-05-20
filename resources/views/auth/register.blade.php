<x-guest-layout>
    <div class="mb-8 space-y-1">
        <h2 class="font-display text-2xl font-bold text-on-surface">Daftar Akun Pelanggan</h2>
        <p class="text-xs text-outline">Lengkapi data akun Anda untuk membuat pesanan dan memantau progres proyek secara terpusat.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div class="space-y-1.5">
            <label for="name" class="block text-xs font-bold uppercase tracking-wider text-on-surface">Nama Lengkap</label>
            <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-3 text-outline text-lg pointer-events-none">person</span>
                <input id="name"
                       type="text"
                       name="name"
                       value="{{ old('name') }}"
                       required
                       autofocus
                       class="pl-10 pr-4 py-2.5 w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl font-medium text-xs text-on-surface focus:outline-none transition-colors shadow-sm"
                       placeholder="Contoh: Nama Anda" />
            </div>
            @if ($errors->has('name'))
                <p class="text-error text-xs mt-1.5 font-semibold flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">error</span>
                    {{ $errors->first('name') }}
                </p>
            @endif
        </div>

        <!-- Email Address or Username -->
        <div class="space-y-1.5">
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-on-surface">Email atau Nama Pengguna</label>
            <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-3 text-outline text-lg pointer-events-none">mail</span>
                <input id="email"
                       type="text"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       class="pl-10 pr-4 py-2.5 w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl font-medium text-xs text-on-surface focus:outline-none transition-colors shadow-sm"
                       placeholder="nama@email.com atau username_bebas" />
            </div>
            @if ($errors->has('email'))
                <p class="text-error text-xs mt-1.5 font-semibold flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">error</span>
                    {{ $errors->first('email') }}
                </p>
            @endif
        </div>

        <!-- Password -->
        <div class="space-y-1.5">
            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-on-surface">Kata Sandi</label>
            <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-3 text-outline text-lg pointer-events-none">lock</span>
                <input id="password"
                       type="password"
                       name="password"
                       required
                       autocomplete="new-password"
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

        <div class="pt-2">
            <button type="submit" class="w-full bg-primary text-white font-semibold text-xs py-3.5 px-6 rounded-xl hover:bg-primary-hover transition-colors active:scale-95 shadow-md shadow-primary/10">
                Buat Akun Sekarang
            </button>
        </div>

        <div class="text-center font-body-sm text-xs text-outline pt-2">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="text-primary hover:underline font-semibold">Masuk di sini</a>
        </div>
    </form>
</x-guest-layout>

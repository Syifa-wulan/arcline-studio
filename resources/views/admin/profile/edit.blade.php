@extends('admin.layout')

@section('content')

<div class="max-w-xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center shadow-sm">
            <span class="material-symbols-outlined text-2xl font-bold">manage_accounts</span>
        </div>
        <div>
            <h2 class="font-headline-md text-xl font-bold text-on-surface">Edit Profil Administrator</h2>
            <p class="font-body-sm text-[11px] text-outline">Perbarui informasi nama, email, dan kata sandi masuk panel admin Anda.</p>
        </div>
    </div>

    <!-- Edit Card -->
    <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 sm:p-8 shadow-sm">
        <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div class="space-y-1.5">
                <label for="name" class="block font-label-md text-xs text-on-surface font-semibold uppercase tracking-wider">Nama Lengkap</label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3 text-outline text-lg pointer-events-none">person</span>
                    <input id="name" 
                           type="text" 
                           name="name" 
                           value="{{ old('name', $user->name) }}"
                           required 
                           class="pl-10 pr-4 py-2.5 w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl font-body-sm text-xs text-on-surface focus:outline-none transition-colors shadow-sm"
                           placeholder="Nama Administrator" />
                </div>
                @error('name')
                    <span class="text-xs text-error font-medium">{{ $message }}</span>
                @enderror
            </div>

            <!-- Email -->
            <div class="space-y-1.5">
                <label for="email" class="block font-label-md text-xs text-on-surface font-semibold uppercase tracking-wider">Alamat Email</label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3 text-outline text-lg pointer-events-none">mail</span>
                    <input id="email" 
                           type="email" 
                           name="email" 
                           value="{{ old('email', $user->email) }}"
                           required 
                           class="pl-10 pr-4 py-2.5 w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl font-body-sm text-xs text-on-surface focus:outline-none transition-colors shadow-sm"
                           placeholder="admin@arcline.com" />
                </div>
                @error('email')
                    <span class="text-xs text-error font-medium">{{ $message }}</span>
                @enderror
            </div>

            <hr class="border-outline-variant my-6">
            
            <div class="bg-primary/5 p-4 rounded-xl mb-4">
                <p class="text-[10px] text-primary font-bold uppercase tracking-wider flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-xs">shield</span>
                    Ubah Kata Sandi (Opsional)
                </p>
                <p class="text-[10px] text-outline mt-1">Kosongkan kolom di bawah jika Anda tidak ingin mengubah kata sandi masuk saat ini.</p>
            </div>

            <!-- New Password -->
            <div class="space-y-1.5">
                <label for="password" class="block font-label-md text-xs text-on-surface font-semibold uppercase tracking-wider">Kata Sandi Baru</label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3 text-outline text-lg pointer-events-none">lock</span>
                    <input id="password" 
                           type="password" 
                           name="password" 
                           class="pl-10 pr-4 py-2.5 w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl font-body-sm text-xs text-on-surface focus:outline-none transition-colors shadow-sm"
                           placeholder="Minimal 8 karakter" />
                </div>
                @error('password')
                    <span class="text-xs text-error font-medium">{{ $message }}</span>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="space-y-1.5">
                <label for="password_confirmation" class="block font-label-md text-xs text-on-surface font-semibold uppercase tracking-wider">Konfirmasi Kata Sandi Baru</label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3 text-outline text-lg pointer-events-none">lock_reset</span>
                    <input id="password_confirmation" 
                           type="password" 
                           name="password_confirmation" 
                           class="pl-10 pr-4 py-2.5 w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl font-body-sm text-xs text-on-surface focus:outline-none transition-colors shadow-sm"
                           placeholder="Ulangi kata sandi baru" />
                </div>
            </div>

            <!-- Actions -->
            <div class="pt-4 flex items-center justify-end gap-3">
                <a href="{{ route('admin.dashboard') }}" class="border border-outline-variant text-on-surface hover:bg-surface-container-low font-semibold text-xs px-5 py-2.5 rounded-xl transition-all">Batal</a>
                <button type="submit" class="bg-primary text-on-primary font-semibold text-xs px-6 py-2.5 rounded-xl hover:bg-primary-container transition-all shadow-sm flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-sm">save</span>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

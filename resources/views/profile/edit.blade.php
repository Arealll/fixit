@extends('layouts.site')

@section('title', 'Profil Saya — FixIT')

@section('content')
@include('partials.topbar')
<div class="min-h-screen py-16 px-6">
  <div class="max-w-lg mx-auto space-y-6">
    <h1 class="font-display font-700 text-2xl mb-2">Profil Saya</h1>

    {{-- ===== UPDATE PROFIL ===== --}}
    <div class="bg-surface border border-hair rounded-2xl p-6">
      <h2 class="font-display font-600 mb-1">Informasi Akun</h2>
      <p class="text-sm text-mist mb-5">Perbarui nama, email, dan nomor telepon kamu.</p>

      @if (session('status') === 'profile-updated')
        <div class="mb-4 text-sm text-cyan bg-cyan/10 border border-cyan/30 rounded-xl px-4 py-3">
          Profil berhasil diperbarui.
        </div>
      @endif

      <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf
        @method('PATCH')

        <div>
          <label class="text-xs text-mist font-mono mb-1.5 block">NAMA LENGKAP</label>
          <input type="text" name="name" value="{{ old('name', $user->name) }}"
            class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 text-sm text-cloud">
          @error('name') <p class="text-amber text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="text-xs text-mist font-mono mb-1.5 block">EMAIL</label>
          <input type="email" name="email" value="{{ old('email', $user->email) }}"
            class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 text-sm text-cloud">
          @error('email') <p class="text-amber text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="text-xs text-mist font-mono mb-1.5 block">NOMOR TELEPON</label>
          <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08xx-xxxx-xxxx"
            class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 text-sm text-cloud">
          @error('phone') <p class="text-amber text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="bg-amber text-ink font-medium px-5 py-2.5 rounded-full text-sm hover:brightness-110 transition">
          Simpan Perubahan
        </button>
      </form>
    </div>

    {{-- ===== UBAH PASSWORD ===== --}}
    <div class="bg-surface border border-hair rounded-2xl p-6">
      <h2 class="font-display font-600 mb-1">Ubah Kata Sandi</h2>
      <p class="text-sm text-mist mb-5">Pastikan pakai kata sandi yang kuat dan belum pernah dipakai di tempat lain.</p>

      @if (session('status') === 'password-updated')
        <div class="mb-4 text-sm text-cyan bg-cyan/10 border border-cyan/30 rounded-xl px-4 py-3">
          Kata sandi berhasil diperbarui.
        </div>
      @endif

      <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
          <label class="text-xs text-mist font-mono mb-1.5 block">KATA SANDI SAAT INI</label>
          <div class="relative">
            <input id="current_password" type="password" name="current_password"
              class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 pr-11 text-sm text-cloud">
            <button type="button" onclick="togglePassword('current_password', this)"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-mist hover:text-cyan transition-colors focus-ring">
              <svg class="eye-open w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
              <svg class="eye-closed w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.6a3 3 0 0 0 4.24 4.24M9.4 5.3A9.6 9.6 0 0 1 12 5c6 0 9.5 7 9.5 7a13.3 13.3 0 0 1-3.1 3.9M6.2 6.2C4 7.8 2.5 10 2.5 10a13.3 13.3 0 0 0 4.3 5"/>
              </svg>
            </button>
          </div>
          @error('current_password', 'updatePassword') <p class="text-amber text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="text-xs text-mist font-mono mb-1.5 block">KATA SANDI BARU</label>
          <div class="relative">
            <input id="new_password" type="password" name="password"
              class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 pr-11 text-sm text-cloud">
            <button type="button" onclick="togglePassword('new_password', this)"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-mist hover:text-cyan transition-colors focus-ring">
              <svg class="eye-open w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
              <svg class="eye-closed w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.6a3 3 0 0 0 4.24 4.24M9.4 5.3A9.6 9.6 0 0 1 12 5c6 0 9.5 7 9.5 7a13.3 13.3 0 0 1-3.1 3.9M6.2 6.2C4 7.8 2.5 10 2.5 10a13.3 13.3 0 0 0 4.3 5"/>
              </svg>
            </button>
          </div>
          @error('password', 'updatePassword') <p class="text-amber text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="text-xs text-mist font-mono mb-1.5 block">ULANGI KATA SANDI BARU</label>
          <div class="relative">
            <input id="new_password_confirmation" type="password" name="password_confirmation"
              class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 pr-11 text-sm text-cloud">
            <button type="button" onclick="togglePassword('new_password_confirmation', this)"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-mist hover:text-cyan transition-colors focus-ring">
              <svg class="eye-open w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
              <svg class="eye-closed w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.6a3 3 0 0 0 4.24 4.24M9.4 5.3A9.6 9.6 0 0 1 12 5c6 0 9.5 7 9.5 7a13.3 13.3 0 0 1-3.1 3.9M6.2 6.2C4 7.8 2.5 10 2.5 10a13.3 13.3 0 0 0 4.3 5"/>
              </svg>
            </button>
          </div>
        </div>

        <button type="submit" class="bg-amber text-ink font-medium px-5 py-2.5 rounded-full text-sm hover:brightness-110 transition">
          Perbarui Kata Sandi
        </button>
      </form>
    </div>

    {{-- ===== HAPUS AKUN ===== --}}
    <div class="bg-surface border border-amber/30 rounded-2xl p-6">
      <h2 class="font-display font-600 mb-1 text-amber">Hapus Akun</h2>
      <p class="text-sm text-mist mb-5">Setelah akun dihapus, semua data terkait akan hilang permanen. Aksi ini tidak bisa dibatalkan.</p>

      <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-4" onsubmit="return confirm('Yakin ingin menghapus akun kamu secara permanen?')">
        @csrf
        @method('DELETE')

        <div>
          <label class="text-xs text-mist font-mono mb-1.5 block">KONFIRMASI KATA SANDI</label>
          <div class="relative">
            <input id="delete_password" type="password" name="password"
              class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 pr-11 text-sm text-cloud">
            <button type="button" onclick="togglePassword('delete_password', this)"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-mist hover:text-cyan transition-colors focus-ring">
              <svg class="eye-open w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
              <svg class="eye-closed w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.6a3 3 0 0 0 4.24 4.24M9.4 5.3A9.6 9.6 0 0 1 12 5c6 0 9.5 7 9.5 7a13.3 13.3 0 0 1-3.1 3.9M6.2 6.2C4 7.8 2.5 10 2.5 10a13.3 13.3 0 0 0 4.3 5"/>
              </svg>
            </button>
          </div>
          @error('password', 'userDeletion') <p class="text-amber text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="bg-transparent border border-amber text-amber font-medium px-5 py-2.5 rounded-full text-sm hover:bg-amber/10 transition">
          Hapus Akun Saya
        </button>
      </form>
    </div>
  </div>
</div>

<script>
  function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    btn.querySelector('.eye-open').classList.toggle('hidden', isHidden);
    btn.querySelector('.eye-closed').classList.toggle('hidden', !isHidden);
  }
</script>

@endsection

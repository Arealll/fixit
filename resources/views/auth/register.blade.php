@extends('layouts.site')

@section('title', 'Daftar Akun — FixIT')

@section('content')

<div class="min-h-screen grid lg:grid-cols-2">

  <!-- LEFT: BRAND PANEL -->
  <div class="hidden lg:flex flex-col justify-between p-12 relative overflow-hidden border-r border-hair">
    <div class="absolute -top-24 -left-24 w-96 h-96 bg-amber/10 blur-3xl rounded-full"></div>
    <div class="absolute bottom-0 right-0 w-72 h-72 bg-cyan/10 blur-3xl rounded-full"></div>

    <a href="{{ url('/') }}" class="flex items-center gap-2 font-display font-700 text-xl relative">
      <span class="w-2.5 h-2.5 rounded-full bg-amber inline-block"></span>
      FixIT<span class="text-cyan">.</span>
    </a>

    <div class="relative">
      <p class="eyebrow font-mono text-xs text-cyan mb-4">STATUS SERVIS REAL-TIME</p>
      <h1 class="font-display font-700 text-3xl leading-tight mb-8 max-w-sm">Daftar sekali, pantau semua servis laptopmu dari satu akun.</h1>

      <div class="ticket rounded-2xl p-6 max-w-sm">
        <div class="flex items-start justify-between">
          <div>
            <p class="font-mono text-[11px] text-mist eyebrow">TIKET SERVIS</p>
            <p class="font-mono text-base text-cyan mt-0.5">#FX-1042</p>
          </div>
          <span class="font-mono text-[10px] px-2 py-1 rounded-full bg-cyan/10 text-cyan border border-cyan/30">DIKERJAKAN</span>
        </div>
        <div class="perforation my-4"></div>
        <div class="flex items-center justify-between relative">
          <div class="absolute top-2 left-2 right-2 h-px bg-hair"></div>
          <span class="relative z-10 w-3.5 h-3.5 rounded-full bg-cyan"></span>
          <span class="relative z-10 w-3.5 h-3.5 rounded-full bg-cyan"></span>
          <span class="relative z-10 w-3.5 h-3.5 rounded-full bg-cyan glow"></span>
          <span class="relative z-10 w-3.5 h-3.5 rounded-full bg-surface2 border border-hair"></span>
          <span class="relative z-10 w-3.5 h-3.5 rounded-full bg-surface2 border border-hair"></span>
        </div>
      </div>
    </div>

    <p class="text-xs text-mist relative">© {{ date('Y') }} FixIT. Bengkel servis laptop dengan garansi dan biaya transparan.</p>
  </div>

  <!-- RIGHT: FORM -->
  <div class="flex items-center justify-center p-6 sm:p-12">
    <div class="w-full max-w-sm">

      <a href="{{ url('/') }}" class="lg:hidden flex items-center gap-2 font-display font-700 text-xl mb-10">
        <span class="w-2.5 h-2.5 rounded-full bg-amber inline-block"></span>
        FixIT<span class="text-cyan">.</span>
      </a>

      <div class="flex gap-6 border-b border-hair mb-8">
        <a href="{{ route('login') }}" class="tab-inactive pb-3 text-sm font-medium hover:text-cloud focus-ring">Masuk</a>
        <span class="tab-active pb-3 text-sm font-medium">Daftar Akun</span>
      </div>

      <h2 class="font-display font-600 text-2xl mb-1">Buat akun baru</h2>
      <p class="text-sm text-mist mb-8">Daftar untuk mulai mengajukan servis laptopmu.</p>

      <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
          <label for="name" class="text-xs text-mist font-mono mb-1.5 block">NAMA LENGKAP</label>
          <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
            placeholder="Nama kamu"
            class="field w-full bg-surface border border-hair rounded-xl px-4 py-3 text-sm text-cloud placeholder:text-mist/60">
          @error('name')
            <p class="text-amber text-xs mt-1.5">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="email" class="text-xs text-mist font-mono mb-1.5 block">EMAIL</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
            placeholder="kamu@email.com"
            class="field w-full bg-surface border border-hair rounded-xl px-4 py-3 text-sm text-cloud placeholder:text-mist/60">
          @error('email')
            <p class="text-amber text-xs mt-1.5">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="phone" class="text-xs text-mist font-mono mb-1.5 block">NOMOR TELEPON</label>
          <input id="phone" type="tel" name="phone" value="{{ old('phone') }}"
            placeholder="08xx-xxxx-xxxx"
            class="field w-full bg-surface border border-hair rounded-xl px-4 py-3 text-sm text-cloud placeholder:text-mist/60">
          @error('phone')
            <p class="text-amber text-xs mt-1.5">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="password" class="text-xs text-mist font-mono mb-1.5 block">KATA SANDI</label>
          <div class="relative">
            <input id="password" type="password" name="password" required autocomplete="new-password"
              placeholder="Minimal 8 karakter"
              class="field w-full bg-surface border border-hair rounded-xl px-4 py-3 pr-11 text-sm text-cloud placeholder:text-mist/60">
            <button type="button" onclick="togglePassword('password', this)"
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
          @error('password')
            <p class="text-amber text-xs mt-1.5">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="password_confirmation" class="text-xs text-mist font-mono mb-1.5 block">ULANGI KATA SANDI</label>
          <div class="relative">
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
              placeholder="Ulangi kata sandi"
              class="field w-full bg-surface border border-hair rounded-xl px-4 py-3 pr-11 text-sm text-cloud placeholder:text-mist/60">
            <button type="button" onclick="togglePassword('password_confirmation', this)"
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
          @error('password_confirmation')
            <p class="text-amber text-xs mt-1.5">{{ $message }}</p>
          @enderror
        </div>

        <button type="submit" class="w-full bg-amber text-ink font-medium py-3 rounded-xl hover:brightness-110 transition focus-ring">
          Daftar Sekarang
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

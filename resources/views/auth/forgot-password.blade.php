@extends('layouts.site')

@section('title', 'Lupa Kata Sandi — FixIT')

@section('content')
<div class="min-h-screen grid lg:grid-cols-2">
  <div class="hidden lg:flex flex-col justify-between p-12 relative overflow-hidden border-r border-hair">
    <div class="absolute -top-24 -left-24 w-96 h-96 bg-amber/10 blur-3xl rounded-full"></div>
    <a href="{{ url('/') }}" class="flex items-center gap-2 font-display font-700 text-xl relative">
      <span class="w-2.5 h-2.5 rounded-full bg-amber inline-block"></span>
      FixIT<span class="text-cyan">.</span>
    </a>
    <div class="relative">
      <p class="eyebrow font-mono text-xs text-cyan mb-4">RESET AKSES AKUN</p>
      <h1 class="font-display font-700 text-3xl leading-tight max-w-sm">Lupa kata sandi bisa terjadi pada siapa saja — kami bantu masuk lagi.</h1>
    </div>
    <p class="text-xs text-mist relative">© {{ date('Y') }} FixIT.</p>
  </div>

  <div class="flex items-center justify-center p-6 sm:p-12">
    <div class="w-full max-w-sm">
      <a href="{{ url('/') }}" class="lg:hidden flex items-center gap-2 font-display font-700 text-xl mb-10">
        <span class="w-2.5 h-2.5 rounded-full bg-amber inline-block"></span>
        FixIT<span class="text-cyan">.</span>
      </a>

      <h2 class="font-display font-600 text-2xl mb-1">Lupa kata sandi?</h2>
      <p class="text-sm text-mist mb-8">Masukkan email akun kamu, kami kirimkan link untuk reset kata sandi.</p>

      @if (session('status'))
        <div class="mb-4 text-sm text-cyan bg-cyan/10 border border-cyan/30 rounded-xl px-4 py-3">
          {{ session('status') }}
        </div>
      @endif

      <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <div>
          <label for="email" class="text-xs text-mist font-mono mb-1.5 block">EMAIL</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
            placeholder="kamu@email.com"
            class="field w-full bg-surface border border-hair rounded-xl px-4 py-3 text-sm text-cloud placeholder:text-mist/60">
          @error('email') <p class="text-amber text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="w-full bg-amber text-ink font-medium py-3 rounded-xl hover:brightness-110 transition">
          Kirim Link Reset
        </button>
      </form>

      <p class="text-xs text-mist mt-8 text-center">
        <a href="{{ route('login') }}" class="text-cyan hover:underline">← Kembali ke halaman Masuk</a>
      </p>
    </div>
  </div>
</div>
@endsection

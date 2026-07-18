@extends('layouts.site')

@section('title', 'Reset Kata Sandi — FixIT')

@section('content')
<div class="min-h-screen grid lg:grid-cols-2">
  <div class="hidden lg:flex flex-col justify-between p-12 relative overflow-hidden border-r border-hair">
    <div class="absolute -top-24 -left-24 w-96 h-96 bg-cyan/10 blur-3xl rounded-full"></div>
    <a href="{{ url('/') }}" class="flex items-center gap-2 font-display font-700 text-xl relative">
      <span class="w-2.5 h-2.5 rounded-full bg-amber inline-block"></span>
      FixIT<span class="text-cyan">.</span>
    </a>
    <div class="relative">
      <p class="eyebrow font-mono text-xs text-cyan mb-4">HAMPIR SELESAI</p>
      <h1 class="font-display font-700 text-3xl leading-tight max-w-sm">Buat kata sandi baru yang kuat dan mudah kamu ingat.</h1>
    </div>
    <p class="text-xs text-mist relative">© {{ date('Y') }} FixIT.</p>
  </div>

  <div class="flex items-center justify-center p-6 sm:p-12">
    <div class="w-full max-w-sm">
      <a href="{{ url('/') }}" class="lg:hidden flex items-center gap-2 font-display font-700 text-xl mb-10">
        <span class="w-2.5 h-2.5 rounded-full bg-amber inline-block"></span>
        FixIT<span class="text-cyan">.</span>
      </a>

      <h2 class="font-display font-600 text-2xl mb-1">Kata sandi baru</h2>
      <p class="text-sm text-mist mb-8">Masukkan kata sandi baru untuk akun kamu.</p>

      <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
          <label for="email" class="text-xs text-mist font-mono mb-1.5 block">EMAIL</label>
          <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus
            class="field w-full bg-surface border border-hair rounded-xl px-4 py-3 text-sm text-cloud">
          @error('email') <p class="text-amber text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
          <label for="password" class="text-xs text-mist font-mono mb-1.5 block">KATA SANDI BARU</label>
          <input id="password" type="password" name="password" required
            class="field w-full bg-surface border border-hair rounded-xl px-4 py-3 text-sm text-cloud">
          @error('password') <p class="text-amber text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
          <label for="password_confirmation" class="text-xs text-mist font-mono mb-1.5 block">ULANGI KATA SANDI BARU</label>
          <input id="password_confirmation" type="password" name="password_confirmation" required
            class="field w-full bg-surface border border-hair rounded-xl px-4 py-3 text-sm text-cloud">
        </div>

        <button type="submit" class="w-full bg-amber text-ink font-medium py-3 rounded-xl hover:brightness-110 transition">
          Reset Kata Sandi
        </button>
      </form>
    </div>
  </div>
</div>
@endsection

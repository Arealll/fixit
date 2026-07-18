@extends('layouts.site')

@section('title', 'Konfirmasi Kata Sandi — FixIT')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6">
  <div class="w-full max-w-sm">
    <a href="{{ url('/') }}" class="flex items-center gap-2 font-display font-700 text-xl mb-10 justify-center">
      <span class="w-2.5 h-2.5 rounded-full bg-amber inline-block"></span>
      FixIT<span class="text-cyan">.</span>
    </a>

    <div class="bg-surface border border-hair rounded-2xl p-7">
      <h2 class="font-display font-600 text-xl mb-1">Konfirmasi kata sandi</h2>
      <p class="text-sm text-mist mb-6">Ini area sensitif — masukkan kata sandi kamu dulu untuk melanjutkan.</p>

      <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf
        <div>
          <label for="password" class="text-xs text-mist font-mono mb-1.5 block">KATA SANDI</label>
          <input id="password" type="password" name="password" required autofocus
            class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 text-sm text-cloud">
          @error('password') <p class="text-amber text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="w-full bg-amber text-ink font-medium py-3 rounded-xl hover:brightness-110 transition">
          Konfirmasi
        </button>
      </form>
    </div>
  </div>
</div>
@endsection

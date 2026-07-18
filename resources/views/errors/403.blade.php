@extends('layouts.site')

@section('title', 'Akses Ditolak — FixIT')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6 text-center">
  <div>
    <p class="font-mono text-cyan text-sm mb-4 eyebrow">ERROR 403</p>
    <h1 class="font-display font-700 text-4xl mb-4">Akses Ditolak</h1>
    <p class="text-mist max-w-sm mx-auto mb-8">Kamu tidak punya izin untuk membuka halaman ini. Kalau menurutmu ini keliru, hubungi admin FixIT.</p>
    <a href="{{ url('/') }}" class="inline-block bg-amber text-ink font-medium px-6 py-3 rounded-full hover:brightness-110 transition">
      Kembali ke Beranda
    </a>
  </div>
</div>
@endsection

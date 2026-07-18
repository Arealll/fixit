@extends('layouts.site')

@section('title', 'Tambah Sparepart — FixIT')

@section('content')
@include('partials.topbar')
<div class="min-h-screen py-16 px-6">
  <div class="max-w-md mx-auto">
    <a href="{{ route('spareparts.index') }}" class="text-sm text-cyan hover:underline mb-6 inline-flex items-center gap-1">
      ← Kembali ke Daftar Sparepart
    </a>
    <h1 class="font-display font-700 text-2xl mb-8">Tambah Sparepart</h1>
    <form method="POST" action="{{ route('spareparts.store') }}" class="space-y-4 bg-surface border border-hair rounded-2xl p-6">
      @csrf
      <div>
        <label class="text-xs text-mist font-mono mb-1.5 block">NAMA SPAREPART</label>
        <input type="text" name="name" value="{{ old('name') }}" class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 text-sm text-cloud">
        @error('name') <p class="text-amber text-xs mt-1.5">{{ $message }}</p> @enderror
      </div>
      <div>
        <label class="text-xs text-mist font-mono mb-1.5 block">STOK</label>
        <input type="number" name="stock" value="{{ old('stock', 0) }}" class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 text-sm text-cloud">
        @error('stock') <p class="text-amber text-xs mt-1.5">{{ $message }}</p> @enderror
      </div>
      <div>
        <label class="text-xs text-mist font-mono mb-1.5 block">HARGA (RP)</label>
        <input type="number" name="price" value="{{ old('price') }}" class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 text-sm text-cloud">
        @error('price') <p class="text-amber text-xs mt-1.5">{{ $message }}</p> @enderror
      </div>
      <button type="submit" class="w-full bg-amber text-ink font-medium py-3 rounded-xl hover:brightness-110 transition">Simpan</button>
    </form>
  </div>
</div>
@endsection

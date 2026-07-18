@extends('layouts.site')

@section('title', 'Ajukan Servis — FixIT')

@section('content')
@include('partials.topbar')
<div class="min-h-screen py-16 px-6">
  <div class="max-w-lg mx-auto">
    <a href="{{ route('service-orders.index') }}" class="text-sm text-cyan hover:underline mb-6 inline-flex items-center gap-1">
      ← Kembali ke Daftar Order
    </a>

    <h1 class="font-display font-700 text-2xl mb-8">Ajukan Servis Baru</h1>

    <form method="POST" action="{{ route('service-orders.store') }}" class="space-y-4 bg-surface border border-hair rounded-2xl p-6">
      @csrf

      <div>
        <label class="text-xs text-mist font-mono mb-1.5 block">JENIS PERANGKAT</label>
        <input type="text" name="device_type" value="{{ old('device_type') }}" placeholder="Contoh: Laptop, Netbook"
          class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 text-sm text-cloud">
        @error('device_type') <p class="text-amber text-xs mt-1.5">{{ $message }}</p> @enderror
      </div>

      <div>
        <label class="text-xs text-mist font-mono mb-1.5 block">MERK & TIPE</label>
        <input type="text" name="brand_model" value="{{ old('brand_model') }}" placeholder="Contoh: ASUS ROG Strix G15"
          class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 text-sm text-cloud">
        @error('brand_model') <p class="text-amber text-xs mt-1.5">{{ $message }}</p> @enderror
      </div>

      <div>
        <label class="text-xs text-mist font-mono mb-1.5 block">KELUHAN</label>
        <textarea name="complaint" rows="4" placeholder="Jelaskan kerusakan yang dialami..."
          class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 text-sm text-cloud">{{ old('complaint') }}</textarea>
        @error('complaint') <p class="text-amber text-xs mt-1.5">{{ $message }}</p> @enderror
      </div>

      <button type="submit" class="w-full bg-amber text-ink font-medium py-3 rounded-xl hover:brightness-110 transition">
        Ajukan Servis
      </button>
    </form>
  </div>
</div>
@endsection

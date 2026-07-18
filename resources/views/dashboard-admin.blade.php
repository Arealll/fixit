@extends('layouts.site')

@section('title', 'Dashboard Admin — FixIT')

@section('content')
@include('partials.topbar')
<div class="min-h-screen py-16 px-6">
  <div class="max-w-5xl mx-auto">
    <h1 class="font-display font-700 text-2xl mb-8">Ringkasan Operasional</h1>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-surface border border-hair rounded-2xl p-5">
        <p class="text-xs text-mist font-mono eyebrow mb-2">TOTAL ORDER</p>
        <p class="font-display font-700 text-2xl">{{ $stats['total'] }}</p>
      </div>
      <div class="bg-surface border border-hair rounded-2xl p-5">
        <p class="text-xs text-mist font-mono eyebrow mb-2">MENUNGGU</p>
        <p class="font-display font-700 text-2xl text-amber">{{ $stats['menunggu'] }}</p>
      </div>
      <div class="bg-surface border border-hair rounded-2xl p-5">
        <p class="text-xs text-mist font-mono eyebrow mb-2">DIKERJAKAN</p>
        <p class="font-display font-700 text-2xl text-cyan">{{ $stats['dikerjakan'] }}</p>
      </div>
      <div class="bg-surface border border-hair rounded-2xl p-5">
        <p class="text-xs text-mist font-mono eyebrow mb-2">PENDAPATAN</p>
        <p class="font-display font-700 text-2xl">Rp {{ number_format($stats['pendapatan'], 0, ',', '.') }}</p>
      </div>
    </div>

    <div class="flex gap-4 mt-8">
      <a href="{{ route('service-orders.index') }}" class="text-cyan hover:underline text-sm">Lihat semua order servis →</a>
      <a href="{{ route('spareparts.index') }}" class="text-cyan hover:underline text-sm">Kelola sparepart →</a>
    </div>
  </div>
</div>
@endsection

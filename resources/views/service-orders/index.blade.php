@extends('layouts.site')

@section('title', 'Order Servis — FixIT')

@section('content')
@include('partials.topbar')
<div class="min-h-screen py-16 px-6">
  <div class="max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-8">
      <h1 class="font-display font-700 text-2xl">Order Servis</h1>
      @if(auth()->user()->isCustomer())
        <a href="{{ route('service-orders.create') }}" class="bg-amber text-ink font-medium px-4 py-2 rounded-full text-sm hover:brightness-110 transition">
          + Ajukan Servis Baru
        </a>
      @endif
    </div>

    @if (session('success'))
      <div class="mb-6 text-sm text-cyan bg-cyan/10 border border-cyan/30 rounded-xl px-4 py-3">
        {{ session('success') }}
      </div>
    @endif

    <div class="bg-surface border border-hair rounded-2xl overflow-hidden overflow-x-auto">
      <table class="w-full text-sm min-w-[700px]">
        <thead class="bg-surface2 text-mist text-xs eyebrow font-mono">
          <tr>
            <th class="text-left px-5 py-3.5 font-medium">Tiket</th>
            <th class="text-left px-5 py-3.5 font-medium">Perangkat</th>
            <th class="text-left px-5 py-3.5 font-medium">Keluhan</th>
            <th class="text-left px-5 py-3.5 font-medium">Status</th>
            <th class="text-left px-5 py-3.5 font-medium"></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-hair">
          @forelse ($orders as $order)
          <tr class="hover:bg-surface2/50 transition-colors">
            <td class="px-5 py-4 font-mono text-cyan">#FX-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
            <td class="px-5 py-4">{{ $order->brand_model }}</td>
            <td class="px-5 py-4 text-mist">{{ Str::limit($order->complaint, 40) }}</td>
            <td class="px-5 py-4">
              <span class="font-mono text-[10px] px-2.5 py-1 rounded-full bg-cyan/10 text-cyan border border-cyan/30">
                {{ strtoupper($order->status) }}
              </span>
            </td>
            <td class="px-5 py-4">
              <a href="{{ route('service-orders.show', $order) }}" class="text-cyan hover:underline">Detail →</a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="px-5 py-8 text-center text-mist">Belum ada order servis.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

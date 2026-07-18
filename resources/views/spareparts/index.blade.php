@extends('layouts.site')

@section('title', 'Sparepart — FixIT')

@section('content')
@include('partials.topbar')
<div class="min-h-screen py-16 px-6">
  <div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-8">
      <h1 class="font-display font-700 text-2xl">Manajemen Sparepart</h1>
      <a href="{{ route('spareparts.create') }}" class="bg-amber text-ink font-medium px-4 py-2 rounded-full text-sm hover:brightness-110 transition">
        + Tambah Sparepart
      </a>
    </div>

    @if (session('success'))
      <div class="mb-6 text-sm text-cyan bg-cyan/10 border border-cyan/30 rounded-xl px-4 py-3">{{ session('success') }}</div>
    @endif

    <div class="bg-surface border border-hair rounded-2xl overflow-hidden">
      <table class="w-full text-sm">
        <thead class="bg-surface2 text-mist text-xs eyebrow font-mono">
          <tr>
            <th class="text-left px-5 py-3.5 font-medium">Nama</th>
            <th class="text-left px-5 py-3.5 font-medium">Stok</th>
            <th class="text-left px-5 py-3.5 font-medium">Harga</th>
            <th class="text-left px-5 py-3.5 font-medium"></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-hair">
          @forelse ($spareparts as $part)
          <tr>
            <td class="px-5 py-4">{{ $part->name }}</td>
            <td class="px-5 py-4">{{ $part->stock }}</td>
            <td class="px-5 py-4">Rp {{ number_format($part->price, 0, ',', '.') }}</td>
            <td class="px-5 py-4 flex gap-3">
              <a href="{{ route('spareparts.edit', $part) }}" class="text-cyan hover:underline">Edit</a>
              <form method="POST" action="{{ route('spareparts.destroy', $part) }}" onsubmit="return confirm('Yakin hapus sparepart ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-amber hover:underline">Hapus</button>
              </form>
            </td>
          </tr>
          @empty
          <tr><td colspan="4" class="px-5 py-8 text-center text-mist">Belum ada sparepart.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

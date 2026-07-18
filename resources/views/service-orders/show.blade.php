@extends('layouts.site')

@section('title', 'Detail Servis — FixIT')

@section('content')
@include('partials.topbar')
<div class="min-h-screen py-16 px-6">
  <div class="max-w-2xl mx-auto">
    <a href="{{ route('service-orders.index') }}" class="text-sm text-cyan hover:underline mb-6 inline-flex items-center gap-1">
      ← Kembali ke Daftar Order
    </a>

    @if (session('success'))
      <div class="mb-6 text-sm text-cyan bg-cyan/10 border border-cyan/30 rounded-xl px-4 py-3">
        {{ session('success') }}
      </div>
    @endif
    @if (session('error'))
      <div class="mb-6 text-sm text-amber bg-amber/10 border border-amber/30 rounded-xl px-4 py-3">
        {{ session('error') }}
      </div>
    @endif

    <div class="ticket rounded-2xl p-7">
      <div class="flex items-start justify-between">
        <div>
          <p class="font-mono text-[11px] text-mist eyebrow">TIKET SERVIS</p>
          <p class="font-mono text-lg text-cyan mt-0.5">#FX-{{ str_pad($serviceOrder->id, 4, '0', STR_PAD_LEFT) }}</p>
        </div>
        <span class="font-mono text-[11px] px-2.5 py-1 rounded-full bg-cyan/10 text-cyan border border-cyan/30">
          {{ strtoupper($serviceOrder->status) }}
        </span>
      </div>

      <div class="perforation my-5"></div>

      <div class="space-y-3 text-sm">
        <div class="flex justify-between"><span class="text-mist">Perangkat</span><span class="text-cloud">{{ $serviceOrder->brand_model }} ({{ $serviceOrder->device_type }})</span></div>
        <div class="flex justify-between"><span class="text-mist">Keluhan</span><span class="text-cloud text-right max-w-[60%]">{{ $serviceOrder->complaint }}</span></div>
        <div class="flex justify-between"><span class="text-mist">Diagnosa</span><span class="text-cloud text-right max-w-[60%]">{{ $serviceOrder->diagnosis ?? '—' }}</span></div>
        <div class="flex justify-between"><span class="text-mist">Teknisi</span><span class="text-cloud">{{ $serviceOrder->technician->name ?? 'Belum ditugaskan' }}</span></div>
        <div class="flex justify-between"><span class="text-mist">Estimasi biaya</span><span class="text-cloud">{{ $serviceOrder->estimated_cost ? 'Rp '.number_format($serviceOrder->estimated_cost, 0, ',', '.') : '—' }}</span></div>
        <div class="flex justify-between"><span class="text-mist">Biaya akhir</span><span class="text-cloud">{{ $serviceOrder->final_cost ? 'Rp '.number_format($serviceOrder->final_cost, 0, ',', '.') : '—' }}</span></div>
      </div>
    </div>

    {{-- ===== SPAREPART DIGUNAKAN ===== --}}
    <div class="bg-surface border border-hair rounded-2xl p-6 mt-6">
      <h3 class="font-display font-600 mb-4">Sparepart Digunakan</h3>

      @if($serviceOrder->parts->count())
        <div class="space-y-2 mb-4">
          @foreach($serviceOrder->parts as $part)
            <div class="flex items-center justify-between text-sm border-b border-hair pb-2">
              <div>
                <span class="text-cloud">{{ $part->sparepart->name ?? 'Sparepart telah dihapus' }}</span>
                <span class="text-mist"> × {{ $part->qty }}</span>
              </div>
              <div class="flex items-center gap-3">
                <span class="text-cloud">Rp {{ number_format($part->price_at_time * $part->qty, 0, ',', '.') }}</span>
                @if(auth()->user()->isAdmin() || auth()->user()->isTechnician())
                  <form method="POST" action="{{ route('service-orders.parts.destroy', [$serviceOrder, $part]) }}" onsubmit="return confirm('Hapus sparepart ini dari order? Stok akan dikembalikan.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-amber hover:underline text-xs">Hapus</button>
                  </form>
                @endif
              </div>
            </div>
          @endforeach
          <div class="flex items-center justify-between text-sm font-medium pt-2">
            <span class="text-mist">Subtotal Sparepart</span>
            <span class="text-cloud">Rp {{ number_format($serviceOrder->parts->sum(fn($p) => $p->price_at_time * $p->qty), 0, ',', '.') }}</span>
          </div>
        </div>
      @else
        <p class="text-sm text-mist mb-4">Belum ada sparepart yang dipakai di order ini.</p>
      @endif

      @if(auth()->user()->isAdmin() || auth()->user()->isTechnician())
        <form method="POST" action="{{ route('service-orders.parts.store', $serviceOrder) }}" class="flex flex-wrap gap-3 items-end pt-4 border-t border-hair">
          @csrf
          <div class="flex-1 min-w-[200px]">
            <label class="text-xs text-mist font-mono mb-1.5 block">PILIH SPAREPART</label>
            <select name="sparepart_id" class="field w-full bg-surface2 border border-hair rounded-xl px-3 py-2.5 text-sm text-cloud">
              @forelse($spareparts as $sp)
                <option value="{{ $sp->id }}">{{ $sp->name }} — Rp {{ number_format($sp->price, 0, ',', '.') }} (stok: {{ $sp->stock }})</option>
              @empty
                <option disabled>Belum ada data sparepart, tambahkan dulu di menu Sparepart</option>
              @endforelse
            </select>
          </div>
          <div class="w-24">
            <label class="text-xs text-mist font-mono mb-1.5 block">QTY</label>
            <input type="number" name="qty" value="1" min="1" class="field w-full bg-surface2 border border-hair rounded-xl px-3 py-2.5 text-sm text-cloud">
          </div>
          <button type="submit" class="bg-cyan/10 text-cyan border border-cyan/30 font-medium px-4 py-2.5 rounded-xl text-sm hover:bg-cyan/20 transition">
            + Tambah
          </button>
        </form>
      @endif
    </div>

    {{-- ===== BAGIAN INVOICE & PEMBAYARAN ===== --}}
    <div class="bg-surface border border-hair rounded-2xl p-6 mt-6">
      <h3 class="font-display font-600 mb-4">Invoice & Pembayaran</h3>

      @if ($serviceOrder->status !== 'selesai' && $serviceOrder->status !== 'diambil')
        <p class="text-sm text-mist">Invoice baru bisa dibuat setelah status order menjadi <span class="text-cyan">"Selesai"</span>.</p>

      @elseif (!$serviceOrder->invoice)
        @if(auth()->user()->isAdmin())
          <p class="text-sm text-mist mb-4">Order sudah selesai dikerjakan. Buat invoice untuk ditagihkan ke customer.</p>
          <form method="POST" action="{{ route('service-orders.invoice', $serviceOrder) }}">
            @csrf
            <button type="submit" class="bg-amber text-ink font-medium px-5 py-2.5 rounded-full text-sm hover:brightness-110 transition">
              Buat Invoice
            </button>
          </form>
        @else
          <p class="text-sm text-mist">Order sudah selesai. Menunggu admin menerbitkan invoice.</p>
        @endif

      @elseif (!$serviceOrder->invoice->paid_at)
        <div class="flex items-center justify-between mb-4">
          <span class="text-sm text-mist">Total Tagihan</span>
          <span class="font-display font-700 text-xl">Rp {{ number_format($serviceOrder->invoice->total, 0, ',', '.') }}</span>
        </div>
        @if(auth()->user()->isCustomer())
          <form method="POST" action="{{ route('service-orders.pay', $serviceOrder) }}">
            @csrf
            <button type="submit" class="w-full bg-amber text-ink font-medium py-3 rounded-xl hover:brightness-110 transition">
              Saya Sudah Bayar
            </button>
          </form>
        @else
          <p class="text-sm text-mist">Menunggu customer melakukan pembayaran.</p>
        @endif

      @else
        <div class="flex items-center justify-between">
          <span class="text-sm text-mist">Status Pembayaran</span>
          <span class="font-mono text-xs px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">
            LUNAS — {{ $serviceOrder->invoice->paid_at->translatedFormat('d M Y, H:i') }}
          </span>
        </div>
      @endif
    </div>

    {{-- ===== ULASAN CUSTOMER ===== --}}
    @if(auth()->user()->isCustomer() && $serviceOrder->status === 'diambil')
      <div class="bg-surface border border-hair rounded-2xl p-6 mt-6">
        <h3 class="font-display font-600 mb-4">Ulasan Kamu</h3>

        @if($serviceOrder->review)
          <div class="text-amber mb-2">{{ str_repeat('★', $serviceOrder->review->rating) }}{{ str_repeat('☆', 5 - $serviceOrder->review->rating) }}</div>
          <p class="text-sm text-mist">{{ $serviceOrder->review->comment ?: 'Tidak ada komentar tambahan.' }}</p>
          <p class="text-xs text-mist mt-3">Terima kasih sudah memberi ulasan!</p>
        @else
          <form method="POST" action="{{ route('service-orders.review.store', $serviceOrder) }}" class="space-y-4">
            @csrf
            <div>
              <label class="text-xs text-mist font-mono mb-1.5 block">RATING</label>
              <select name="rating" class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 text-sm text-cloud">
                <option value="5">★★★★★ — Sangat puas</option>
                <option value="4">★★★★☆ — Puas</option>
                <option value="3">★★★☆☆ — Cukup</option>
                <option value="2">★★☆☆☆ — Kurang puas</option>
                <option value="1">★☆☆☆☆ — Tidak puas</option>
              </select>
            </div>
            <div>
              <label class="text-xs text-mist font-mono mb-1.5 block">ULASAN (OPSIONAL)</label>
              <textarea name="comment" rows="3" placeholder="Ceritakan pengalaman servis kamu di FixIT..."
                class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 text-sm text-cloud"></textarea>
            </div>
            <button type="submit" class="bg-amber text-ink font-medium px-5 py-2.5 rounded-full text-sm hover:brightness-110 transition">
              Kirim Ulasan
            </button>
          </form>
        @endif
      </div>
    @endif

    {{-- ===== FORM UPDATE UNTUK ADMIN/TEKNISI ===== --}}
    @if(auth()->user()->isAdmin() || auth()->user()->isTechnician())
    <form method="POST" action="{{ route('service-orders.update', $serviceOrder) }}" class="space-y-4 bg-surface border border-hair rounded-2xl p-6 mt-6">
      @csrf
      @method('PUT')

      <h3 class="font-display font-600">Kelola Order (Admin/Teknisi)</h3>

      <div>
        <label class="text-xs text-mist font-mono mb-1.5 block">TUGASKAN TEKNISI</label>
        <select name="technician_id" class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 text-sm text-cloud">
          <option value="">— Belum ditugaskan —</option>
          @foreach($technicians as $tech)
            <option value="{{ $tech->id }}" @selected($serviceOrder->technician_id === $tech->id)>{{ $tech->name }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="text-xs text-mist font-mono mb-1.5 block">DIAGNOSA</label>
        <textarea name="diagnosis" rows="3" class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 text-sm text-cloud">{{ old('diagnosis', $serviceOrder->diagnosis) }}</textarea>
      </div>

      <div>
        <label class="text-xs text-mist font-mono mb-1.5 block">STATUS</label>
        <select name="status" class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 text-sm text-cloud">
          @foreach(['menunggu','diagnosa','dikerjakan','selesai','diambil'] as $status)
            <option value="{{ $status }}" @selected($serviceOrder->status === $status)>{{ ucfirst($status) }}</option>
          @endforeach
        </select>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="text-xs text-mist font-mono mb-1.5 block">ESTIMASI BIAYA (RP)</label>
          <input type="number" name="estimated_cost" value="{{ old('estimated_cost', $serviceOrder->estimated_cost) }}"
            class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 text-sm text-cloud">
        </div>
        <div>
          <label class="text-xs text-mist font-mono mb-1.5 block">BIAYA JASA/SERVIS (RP)</label>
          <input type="number" name="final_cost" value="{{ old('final_cost', $serviceOrder->final_cost) }}"
            class="field w-full bg-surface2 border border-hair rounded-xl px-4 py-3 text-sm text-cloud">
          <p class="text-xs text-mist mt-1.5">*Belum termasuk sparepart. Total invoice = Biaya Jasa + Sparepart yang dipakai.</p>
        </div>
      </div>

      <button type="submit" class="w-full bg-amber text-ink font-medium py-3 rounded-xl hover:brightness-110 transition">
        Simpan Perubahan
      </button>
    </form>
    @endif
  </div>
</div>
@endsection

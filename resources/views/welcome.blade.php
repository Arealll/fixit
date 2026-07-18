@extends('layouts.site')

@section('title', 'FixIT — Bengkel Servis Laptop Terpercaya')

@section('content')

<!-- NAVBAR -->
<header class="fixed top-0 inset-x-0 z-50 backdrop-blur-md bg-ink/80 border-b border-hair">
  <div class="max-w-7xl mx-auto px-6 lg:px-10 h-16 flex items-center justify-between">
    <a href="{{ url('/') }}" class="flex items-center gap-2 font-display font-700 text-xl tracking-tight focus-ring">
      <span class="w-2.5 h-2.5 rounded-full bg-amber inline-block"></span>
      FixIT<span class="text-cyan">.</span>
    </a>
    <nav class="hidden md:flex items-center gap-8 text-sm text-mist">
      <a href="#layanan" class="hover:text-cloud transition-colors focus-ring">Layanan</a>
      <a href="#proses" class="hover:text-cloud transition-colors focus-ring">Proses</a>
      <a href="#testimoni" class="hover:text-cloud transition-colors focus-ring">Testimoni</a>
      <a href="#kontak" class="hover:text-cloud transition-colors focus-ring">Kontak</a>
    </nav>
    <div class="flex items-center gap-3">
      @auth
      <a href="{{ url('/dashboard') }}" class="text-sm bg-amber text-ink font-medium px-4 py-2 rounded-full hover:brightness-110 transition focus-ring">Dashboard</a>
      @else
      <a href="{{ route('login') }}" class="hidden sm:inline text-sm text-mist hover:text-cloud transition-colors focus-ring">Masuk</a>
      <a href="{{ route('register') }}" class="text-sm font-medium bg-amber text-ink px-4 py-2 rounded-full hover:brightness-110 transition focus-ring">Ajukan Servis</a>
      @endauth
    </div>
  </div>
</header>

<!-- HERO -->
<section class="relative pt-40 pb-24 px-6 lg:px-10 overflow-hidden">
  <div class="absolute -top-24 -right-24 w-96 h-96 bg-amber/10 blur-3xl rounded-full"></div>
  <div class="absolute top-40 -left-24 w-72 h-72 bg-cyan/10 blur-3xl rounded-full"></div>

  <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-16 items-center relative">
    <div>
      <p class="eyebrow font-mono text-xs text-cyan mb-5">BENGKEL SERVIS LAPTOP TERPERCAYA</p>
      <h1 class="font-display font-700 text-4xl sm:text-5xl lg:text-6xl leading-[1.08] tracking-tight">
        Laptop rewel?<br>
        Kami bereskan, <span class="text-amber">cepat</span> dan <span class="text-cyan">bergaransi</span>.
      </h1>
      <p class="mt-6 text-lg text-mist max-w-lg leading-relaxed">
        FixIT menangani diagnosa, perbaikan, dan upgrade laptop dengan teknisi bersertifikat.
        Biaya transparan sebelum pengerjaan dimulai — tanpa kejutan di nota akhir.
      </p>
      <div class="mt-9 flex flex-wrap items-center gap-4">
        <a href="{{ auth()->check() ? url('/dashboard') : route('register') }}" class="bg-amber text-ink font-medium px-6 py-3.5 rounded-full hover:brightness-110 transition focus-ring">
          Ajukan Servis Sekarang
        </a>
        <a href="{{ auth()->check() ? url('/dashboard') : route('login') }}" class="text-cloud font-medium px-2 py-3.5 hover:text-cyan transition-colors focus-ring">
          Lacak Status Servis →
        </a>
      </div>

      <dl class="mt-14 grid grid-cols-2 sm:grid-cols-4 gap-6 max-w-lg">
        <div>
          <dt class="font-display font-700 text-2xl text-cloud">2.400+</dt>
          <dd class="text-xs text-mist mt-1">Laptop diperbaiki</dd>
        </div>
        <div>
          <dt class="font-display font-700 text-2xl text-cloud">4.9<span class="text-mist text-base">/5</span></dt>
          <dd class="text-xs text-mist mt-1">Rating pelanggan</dd>
        </div>
        <div>
          <dt class="font-display font-700 text-2xl text-cloud">±24 jam</dt>
          <dd class="text-xs text-mist mt-1">Waktu diagnosa</dd>
        </div>
        <div>
          <dt class="font-display font-700 text-2xl text-cloud">30 hari</dt>
          <dd class="text-xs text-mist mt-1">Garansi servis</dd>
        </div>
      </dl>
    </div>

    <!-- SIGNATURE: TIKET SERVIS CARD -->
    <div class="relative">
      <div class="ticket rounded-2xl p-7 shadow-2xl max-w-md mx-auto">
        <div class="flex items-start justify-between">
          <div>
            <p class="font-mono text-[11px] text-mist eyebrow">TIKET SERVIS</p>
            <p class="font-mono text-lg text-cyan mt-0.5">#FX-1042</p>
          </div>
          <span class="font-mono text-[11px] px-2.5 py-1 rounded-full bg-cyan/10 text-cyan border border-cyan/30">DIKERJAKAN</span>
        </div>

        <div class="perforation my-5"></div>

        <div class="space-y-3 text-sm">
          <div class="flex justify-between">
            <span class="text-mist">Perangkat</span>
            <span class="text-cloud">ASUS ROG Strix G15</span>
          </div>
          <div class="flex justify-between">
            <span class="text-mist">Keluhan</span>
            <span class="text-cloud text-right max-w-[60%]">Tidak mau menyala, indikator baterai berkedip</span>
          </div>
          <div class="flex justify-between">
            <span class="text-mist">Teknisi</span>
            <span class="text-cloud">Budi S.</span>
          </div>
          <div class="flex justify-between">
            <span class="text-mist">Estimasi selesai</span>
            <span class="text-cloud">Besok, 14:00</span>
          </div>
        </div>

        <div class="perforation my-5"></div>

        <div class="flex items-center justify-between relative">
          <div class="absolute top-2 left-2 right-2 h-px bg-hair"></div>
          <div class="relative z-10 flex flex-col items-center gap-2">
            <span class="step-dot w-4 h-4 rounded-full bg-cyan"></span>
            <span class="font-mono text-[10px] text-mist">Diterima</span>
          </div>
          <div class="relative z-10 flex flex-col items-center gap-2">
            <span class="step-dot w-4 h-4 rounded-full bg-cyan"></span>
            <span class="font-mono text-[10px] text-mist">Diagnosa</span>
          </div>
          <div class="relative z-10 flex flex-col items-center gap-2">
            <span class="step-dot w-4 h-4 rounded-full bg-cyan glow"></span>
            <span class="font-mono text-[10px] text-cyan">Dikerjakan</span>
          </div>
          <div class="relative z-10 flex flex-col items-center gap-2">
            <span class="step-dot w-4 h-4 rounded-full bg-surface2 border border-hair"></span>
            <span class="font-mono text-[10px] text-mist">Selesai</span>
          </div>
          <div class="relative z-10 flex flex-col items-center gap-2">
            <span class="step-dot w-4 h-4 rounded-full bg-surface2 border border-hair"></span>
            <span class="font-mono text-[10px] text-mist">Diambil</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- LAYANAN -->
<section id="layanan" class="py-24 px-6 lg:px-10 border-t border-hair">
  <div class="max-w-7xl mx-auto">
    <div class="max-w-xl mb-14">
      <p class="eyebrow font-mono text-xs text-cyan mb-3">LAYANAN KAMI</p>
      <h2 class="font-display font-700 text-3xl sm:text-4xl tracking-tight">Satu bengkel, semua kebutuhan laptop kamu.</h2>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">

      <div class="card-hover bg-surface border border-hair rounded-2xl p-7">
        <svg class="w-9 h-9 text-amber mb-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M13 2 3 14h7l-1 8 10-12h-7l1-8z" />
        </svg>
        <h3 class="font-display font-600 text-lg mb-2">Diagnosa Ekspres</h3>
        <p class="text-sm text-mist leading-relaxed">Deteksi akar masalah hardware & software dalam hitungan jam, bukan hari — hasil diagnosa dikirim sebelum kami mulai kerja.</p>
      </div>

      <div class="card-hover bg-surface border border-hair rounded-2xl p-7">
        <svg class="w-9 h-9 text-amber mb-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M20.24 12.24a6 6 0 0 0-8.49-8.49L5 10.5V19h8.5l6.74-6.76Z" />
          <path stroke-linecap="round" stroke-linejoin="round" d="m16 8 2 2" />
        </svg>
        <h3 class="font-display font-600 text-lg mb-2">Sparepart Original</h3>
        <p class="text-sm text-mist leading-relaxed">Penggantian komponen memakai sparepart bergaransi resmi — bukan KW — dengan harga yang kami tunjukkan sebelum dipasang.</p>
      </div>

      <div class="card-hover bg-surface border border-hair rounded-2xl p-7">
        <svg class="w-9 h-9 text-amber mb-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4.5 8-11V5l-8-3-8 3v6c0 6.5 8 11 8 11Z" />
          <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4" />
        </svg>
        <h3 class="font-display font-600 text-lg mb-2">Bebas Virus & Optimasi</h3>
        <p class="text-sm text-mist leading-relaxed">Instal ulang sistem, bersihkan malware, dan percepat performa laptop yang mulai lemot tanpa sebab jelas.</p>
      </div>

      <div class="card-hover bg-surface border border-hair rounded-2xl p-7">
        <svg class="w-9 h-9 text-amber mb-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
          <rect x="4" y="9" width="16" height="7" rx="1.5" stroke-linejoin="round" />
          <path stroke-linecap="round" d="M8 9V6.5A1.5 1.5 0 0 1 9.5 5h5A1.5 1.5 0 0 1 16 6.5V9M8 20h8" />
        </svg>
        <h3 class="font-display font-600 text-lg mb-2">Upgrade RAM & SSD</h3>
        <p class="text-sm text-mist leading-relaxed">Tingkatkan kecepatan laptop lama tanpa harus beli baru — konsultasi kapasitas yang paling sesuai kebutuhanmu.</p>
      </div>

      <div class="card-hover bg-surface border border-hair rounded-2xl p-7">
        <svg class="w-9 h-9 text-amber mb-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.1-9.5-9.6C.8 8 2.7 4.5 6 4.1c2-.2 3.5.9 4.5 2.4C11.5 5 13 3.9 15 4.1c3.3.4 5.2 3.9 3.5 7.3C16 16.9 12 21 12 21Z" />
        </svg>
        <h3 class="font-display font-600 text-lg mb-2">Servis Panggil</h3>
        <p class="text-sm text-mist leading-relaxed">Teknisi datang ke rumah atau kantor untuk laptop yang sulit dibawa — dijadwalkan lewat aplikasi.</p>
      </div>

      <div class="card-hover bg-surface border border-hair rounded-2xl p-7">
        <svg class="w-9 h-9 text-amber mb-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 2 4 5v6c0 5 3.4 9 8 11 4.6-2 8-6 8-11V5l-8-3Z" />
        </svg>
        <h3 class="font-display font-600 text-lg mb-2">Garansi 30 Hari</h3>
        <p class="text-sm text-mist leading-relaxed">Setiap pengerjaan dijamin — servis ulang gratis jika keluhan yang sama muncul kembali dalam 30 hari.</p>
      </div>

    </div>
  </div>
</section>

<!-- PROSES -->
<section id="proses" class="py-24 px-6 lg:px-10 border-t border-hair bg-surface/40">
  <div class="max-w-7xl mx-auto">
    <div class="max-w-xl mb-16">
      <p class="eyebrow font-mono text-xs text-cyan mb-3">BAGAIMANA FIXIT BEKERJA</p>
      <h2 class="font-display font-700 text-3xl sm:text-4xl tracking-tight">Lima langkah, dari keluhan sampai garansi.</h2>
    </div>

    <div class="grid md:grid-cols-5 gap-8 md:gap-5">
      <div class="relative">
        <p class="font-mono text-4xl text-hair font-600">01</p>
        <h3 class="font-display font-600 mt-3 mb-2">Ajukan Servis Online</h3>
        <p class="text-sm text-mist leading-relaxed">Isi jenis laptop dan keluhan lewat aplikasi, tanpa perlu datang dulu ke toko.</p>
      </div>
      <div class="relative">
        <p class="font-mono text-4xl text-hair font-600">02</p>
        <h3 class="font-display font-600 mt-3 mb-2">Diagnosa Teknisi</h3>
        <p class="text-sm text-mist leading-relaxed">Teknisi bersertifikat memeriksa dan menentukan akar masalah sebenarnya.</p>
      </div>
      <div class="relative">
        <p class="font-mono text-4xl text-hair font-600">03</p>
        <h3 class="font-display font-600 mt-3 mb-2">Konfirmasi Biaya</h3>
        <p class="text-sm text-mist leading-relaxed">Kamu terima estimasi biaya sebelum pengerjaan dimulai — tanpa biaya siluman.</p>
      </div>
      <div class="relative">
        <p class="font-mono text-4xl text-cyan font-600">04</p>
        <h3 class="font-display font-600 mt-3 mb-2">Pengerjaan</h3>
        <p class="text-sm text-mist leading-relaxed">Kami perbaiki dengan sparepart yang tepat, status bisa kamu pantau real-time.</p>
      </div>
      <div class="relative">
        <p class="font-mono text-4xl text-amber font-600">05</p>
        <h3 class="font-display font-600 mt-3 mb-2">Ambil & Bergaransi</h3>
        <p class="text-sm text-mist leading-relaxed">Ambil laptop yang sudah normal kembali, dilindungi garansi 30 hari.</p>
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONI -->
<section id="testimoni" class="py-24 px-6 lg:px-10 border-t border-hair">
  <div class="max-w-7xl mx-auto">
    <div class="max-w-xl mb-14">
      <p class="eyebrow font-mono text-xs text-cyan mb-3">TESTIMONI</p>
      <h2 class="font-display font-700 text-3xl sm:text-4xl tracking-tight">Dipercaya pelanggan yang butuh laptopnya balik normal.</h2>
    </div>

    <div class="grid md:grid-cols-3 gap-5">
      @forelse ($reviews as $review)
      <div class="bg-surface border border-hair rounded-2xl p-7">
        <div class="flex gap-1 text-amber mb-4">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</div>
        <p class="text-sm text-cloud leading-relaxed mb-6">"{{ $review->comment ?: 'Servis cepat dan memuaskan!' }}"</p>
        <p class="font-display font-600 text-sm">{{ $review->serviceOrder->customer->name ?? 'Pelanggan FixIT' }}</p>
        <p class="text-xs text-mist">{{ $review->serviceOrder->brand_model ?? '' }}</p>
      </div>
      @empty
      <div class="bg-surface border border-hair rounded-2xl p-7">
        <div class="flex gap-1 text-amber mb-4">★★★★★</div>
        <p class="text-sm text-cloud leading-relaxed mb-6">"Laptop saya mati total, ternyata cuma masalah motherboard kena air. FixIT jujur soal biaya dan selesai dalam 2 hari."</p>
        <p class="font-display font-600 text-sm">Rina A.</p>
        <p class="text-xs text-mist">Mahasiswa</p>
      </div>
      <div class="bg-surface border border-hair rounded-2xl p-7">
        <div class="flex gap-1 text-amber mb-4">★★★★★</div>
        <p class="text-sm text-cloud leading-relaxed mb-6">"Servis panggilnya menyelamatkan saya — laptop kerja nggak perlu dibawa keluar rumah sama sekali."</p>
        <p class="font-display font-600 text-sm">Denny K.</p>
        <p class="text-xs text-mist">Pemilik Toko Online</p>
      </div>
      <div class="bg-surface border border-hair rounded-2xl p-7">
        <div class="flex gap-1 text-amber mb-4">★★★★★</div>
        <p class="text-sm text-cloud leading-relaxed mb-6">"Upgrade SSD bikin laptop 5 tahun saya berasa baru lagi. Worth it banget."</p>
        <p class="font-display font-600 text-sm">Made S.</p>
        <p class="text-xs text-mist">Freelancer Desain</p>
      </div>
      @endforelse
    </div>
  </div>
</section>

<!-- CTA -->
<section id="ajukan" class="py-24 px-6 lg:px-10 border-t border-hair">
  <div class="max-w-5xl mx-auto rounded-3xl bg-gradient-to-br from-surface to-surface2 border border-hair p-12 sm:p-16 text-center relative overflow-hidden">
    <div class="absolute -top-16 -right-16 w-64 h-64 bg-amber/10 blur-3xl rounded-full"></div>
    <p class="eyebrow font-mono text-xs text-cyan mb-4">MULAI SEKARANG</p>
    <h2 class="font-display font-700 text-3xl sm:text-4xl tracking-tight max-w-2xl mx-auto">Laptop kamu mendadak ngadat?</h2>
    <p class="text-mist mt-4 max-w-lg mx-auto">Ajukan servis sekarang, teknisi kami siap mendiagnosa dalam 24 jam pertama.</p>
    <a href="{{ auth()->check() ? url('/dashboard') : route('register') }}" class="inline-block mt-8 bg-amber text-ink font-medium px-7 py-3.5 rounded-full hover:brightness-110 transition focus-ring">
      Ajukan Servis Sekarang
    </a>
  </div>
</section>

<!-- FOOTER -->
<footer id="kontak" class="border-t border-hair py-14 px-6 lg:px-10">
  <div class="max-w-7xl mx-auto grid sm:grid-cols-2 lg:grid-cols-4 gap-10">
    <div>
      <a href="{{ url('/') }}" class="flex items-center gap-2 font-display font-700 text-xl mb-3">
        <span class="w-2.5 h-2.5 rounded-full bg-amber inline-block"></span>
        FixIT<span class="text-cyan">.</span>
      </a>
      <p class="text-sm text-mist leading-relaxed max-w-xs">Bengkel servis laptop dengan diagnosa transparan, sparepart original, dan garansi di setiap pengerjaan.</p>
    </div>
    <div>
      <p class="font-mono text-xs text-mist eyebrow mb-4">NAVIGASI</p>
      <ul class="space-y-2.5 text-sm text-mist">
        <li><a href="#layanan" class="hover:text-cloud transition-colors focus-ring">Layanan</a></li>
        <li><a href="#proses" class="hover:text-cloud transition-colors focus-ring">Proses</a></li>
        <li><a href="#testimoni" class="hover:text-cloud transition-colors focus-ring">Testimoni</a></li>
        <li><a href="{{ route('login') }}" class="hover:text-cloud transition-colors focus-ring">Lacak Servis</a></li>
      </ul>
    </div>
    <div>
      <p class="font-mono text-xs text-mist eyebrow mb-4">KONTAK</p>
      <ul class="space-y-2.5 text-sm text-mist">
        <li>Jl. Ahmad Yani No. 88, Palangkaraya</li>
        <li>halo@fixit.id</li>
        <li>0812-3456-7890</li>
        <li>Senin–Sabtu, 09.00–18.00</li>
      </ul>
    </div>
    <div>
      <p class="font-mono text-xs text-mist eyebrow mb-4">IKUTI KAMI</p>
      <div class="flex gap-3">
        <a href="#" class="w-9 h-9 rounded-full border border-hair flex items-center justify-center hover:border-amber hover:text-amber transition-colors focus-ring text-mist text-sm">IG</a>
        <a href="#" class="w-9 h-9 rounded-full border border-hair flex items-center justify-center hover:border-amber hover:text-amber transition-colors focus-ring text-mist text-sm">TT</a>
        <a href="#" class="w-9 h-9 rounded-full border border-hair flex items-center justify-center hover:border-amber hover:text-amber transition-colors focus-ring text-mist text-sm">WA</a>
      </div>
    </div>
  </div>
  <div class="max-w-7xl mx-auto mt-12 pt-6 border-t border-hair flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-mist">
    <p>© {{ date('Y') }} FixIT. Semua hak dilindungi.</p>
  </div>
</footer>

@endsection
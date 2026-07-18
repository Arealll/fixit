<header class="border-b border-hair px-6 lg:px-10 h-16 flex items-center justify-between mb-8 -mx-6 lg:-mx-10">
  <a href="{{ url('/') }}" class="flex items-center gap-2 font-display font-700 text-lg hover:opacity-75 transition-opacity" title="Kembali ke Beranda">
    <span class="w-2.5 h-2.5 rounded-full bg-amber inline-block"></span>
    FixIT<span class="text-cyan">.</span>
    <span class="hidden md:inline text-xs text-mist font-body font-normal ml-1">— Beranda</span>
  </a>
  <div class="flex items-center gap-5 text-sm">
    <span class="text-mist hidden sm:inline">
      {{ auth()->user()->name }}
      <span class="text-xs">({{ auth()->user()->role }})</span>
    </span>

    @if(auth()->user()->isAdmin())
      <a href="{{ route('dashboard.admin') }}" class="text-cyan hover:underline">Dashboard</a>
    @endif

    <a href="{{ route('service-orders.index') }}" class="text-cyan hover:underline">Order Servis</a>
    <a href="{{ route('profile.edit') }}" class="text-cyan hover:underline">Profil</a>

    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="text-amber hover:underline">Keluar</button>
    </form>
  </div>
</header>

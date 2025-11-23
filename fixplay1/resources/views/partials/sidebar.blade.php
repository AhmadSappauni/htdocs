<div class="brand mb-3">
  <span class="fw-bold fs-4 text-white">FIXPLAY</span>
</div>

<nav class="menu">

  <a href="{{ route('dashboard') }}"
     class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
    <i class="bi bi-house"></i> <span>Beranda</span>
  </a>

  <a href="{{ url('/rental') }}" class="{{ request()->is('rental*') ? 'active' : '' }}">
    <i class="bi bi-controller"></i> <span>Rental</span>
  </a>

  <a href="{{ url('/ps-units') }}" class="{{ request()->is('ps-units*') ? 'active' : '' }}">
    <i class="bi bi-laptop"></i> <span>Unit PS</span>
  </a>

  <a href="#" class="{{ request()->is('products*') ? 'active' : '' }}">
    <i class="bi bi-cup-straw"></i> <span>Makanan</span>
  </a>

  <a href="{{ url('/stock') }}" class="{{ request()->is('stock*') ? 'active' : '' }}">
    <i class="bi bi-box"></i> <span>Stok</span>
  </a>

  <a href="{{ url('/purchases') }}" class="{{ request()->is('purchases*') ? 'active' : '' }}">
    <i class="bi bi-bag-plus"></i> <span>Beli Stock</span>
  </a>

  <a href="{{ url('/reports') }}" class="{{ request()->is('reports*') ? 'active' : '' }}">
    <i class="bi bi-graph-up-arrow"></i> <span>Laporan</span>
  </a>

  {{-- ============================= --}}
  {{-- MENU KHUSUS BOS (Manajemen Karyawan) --}}
  {{-- ============================= --}}
  @auth
      @if(Auth::user()->role === 'bos')
          <a href="{{ route('karyawan.index') }}"
             class="{{ request()->is('karyawan*') ? 'active' : '' }}">
              <i class="bi bi-people"></i>
              <span>Manajemen Karyawan</span>
          </a>
      @endif
  @endauth
  {{-- ============================= --}}

  <form method="POST" action="{{ route('logout') }}" class="mt-4 px-3">
    @csrf
    <button type="submit" class="nav-link text-white d-flex align-items-center gap-2"
            style="background:none;border:none;">
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </button>
</form>

</nav>

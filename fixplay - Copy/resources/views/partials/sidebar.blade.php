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

  <a href="{{ route('products.index') }}" class="{{ request()->is('products*') ? 'active' : '' }}">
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

  {{-- ===========================
       MENU KHUSUS BOS SAJA
       hanya muncul jika role = boss
     ============================ --}}
  @if(auth()->check() && auth()->user()->role === 'boss')
    <a href="{{ route('employees.index') }}" 
       class="{{ request()->is('employees*') ? 'active' : '' }}">
      <i class="bi bi-people"></i> <span>Manajemen Karyawan</span>
    </a>
  @endif

  {{-- ===========================
       LOGOUT (SEMUA USER LOGIN)
     ============================ --}}
  @if(auth()->check())
    <form action="{{ route('logout') }}" method="POST" class="mt-3">
      @csrf
      <button type="submit"
              style="background:none;border:none;width:100%;text-align:left;padding:0.75rem 1rem;color:#fff;">
        <i class="bi bi-box-arrow-right"></i> <span>Logout</span>
      </button>
    </form>
  @endif
</nav>

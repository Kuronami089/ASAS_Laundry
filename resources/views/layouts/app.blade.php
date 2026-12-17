@php
    $user      = auth()->user();
    $roleLabel = $user && $user->isAdmin() ? 'Admin' : 'Kasir';

    $navItems = [
        [
            'route' => 'dashboard',
            'label' => 'Dashboard',
            'short' => 'Beranda',
            'icon'  => '<rect x="3" y="3" width="7" height="7" rx="1.6"/><rect x="14" y="3" width="7" height="7" rx="1.6"/><rect x="3" y="14" width="7" height="7" rx="1.6"/><rect x="14" y="14" width="7" height="7" rx="1.6"/>',
            'admin' => false,
        ],
        [
            'route' => 'layanan.index',
            'label' => 'Data Layanan',
            'short' => 'Layanan',
            'icon'  => '<path d="M8 3 2 6l2 5 3-1v11h10V10l3 1 2-5-6-3a4 4 0 0 1-8 0Z"/>',
            'admin' => true,
        ],
        [
            'route' => 'transaksi.index',
            'label' => 'Transaksi',
            'short' => 'Transaksi',
            'icon'  => '<path d="M5 3h14v18l-3.5-2-3.5 2-3.5-2L5 21zM9 11h6m-3-3v6"/>',
            'admin' => false,
        ],
        [
            'route' => 'rekap.index',
            'label' => 'Rekap Transaksi',
            'short' => 'Rekap',
            'icon'  => '<path d="M3 3v18h18M8 16v-5m5 5V5m5 11V8"/>',
            'admin' => false,
        ],
    ];

    $visibleMenus = collect($navItems)->filter(
        fn (array $item) => !$item['admin'] || ($user && $user->isAdmin())
    );
@endphp
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'ASAS Laundry') | ASAS Laundry</title>
  <meta name="description" content="@yield('description', 'Sistem Informasi Manajemen Laundry berbasis Laravel untuk Admin dan Kasir.')">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Instrument+Sans:wght@400;500;600;700&family=Lora:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body>
  <a class="skip-link" href="#main-content">Lewati ke konten utama</a>

  <div class="app-shell">
    <!-- Navigasi desktop dan seluler -->
    <aside class="sidebar" aria-label="Navigasi utama">
      <a class="brand-mark" href="{{ route('dashboard') }}" aria-label="Beranda ASAS Laundry">
        <span class="brand-mark__seal" aria-hidden="true">
          <img class="brand-mark__logo" src="{{ asset('assets/img/logo-asas-mark.svg') }}" width="284" height="202" alt="">
        </span>
        <span class="brand-mark__text">
          <span class="brand-mark__name">ASAS Laundry</span>
          <span class="brand-mark__sub">Manajemen Operasional</span>
        </span>
      </a>

      <nav aria-label="Menu aplikasi">
        <ul class="nav-list">
          @foreach ($visibleMenus as $item)
            <li>
              <a class="nav-link" href="{{ route($item['route']) }}" @if (request()->routeIs($item['route'])) aria-current="page" @endif>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $item['icon'] !!}</svg>
                <span class="nav-full">{{ $item['label'] }}</span>
                <span class="nav-short">{{ $item['short'] }}</span>
              </a>
            </li>
          @endforeach
        </ul>
      </nav>

      <div class="sidebar__footer">
        <span class="user-avatar" aria-hidden="true">{{ str($user->nama_lengkap)->substr(0, 1)->upper() }}</span>
        <div class="user-meta">
          <span class="user-meta__name">{{ $user?->nama_lengkap }}</span>
          <span class="user-meta__role">{{ $roleLabel }}</span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="logout" aria-label="Keluar" title="Keluar"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 4H4v16h5M9 12h12m-4-4 4 4-4 4"/></svg></button>
        </form>
      </div>
    </aside>

    <!-- Konten utama -->
    <div class="app-main">
      <header class="mobile-topbar">
          <a class="brand-mark" href="{{ route('dashboard') }}">
            <img class="brand-mark__logo" src="{{ asset('assets/img/logo-asas-mark.svg') }}" width="44" height="32" alt="">
            <span class="brand-mark__name">ASAS Laundry</span>
          </a>
          <div class="row-actions">
            <span class="user-meta__role">{{ $roleLabel }}</span>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="logout" aria-label="Keluar" title="Keluar"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 4H4v16h5M9 12h12m-4-4 4 4-4 4"/></svg></button>
            </form>
          </div>
      </header>

      <main class="page-content" id="main-content" tabindex="-1">
        @if (session('flash_message'))
          @php
            $flashType  = session('flash_type', 'success');
            $alertClass = match ($flashType) {
                'success' => 'alert--success',
                'warning' => 'alert--warning',
                default   => 'alert--error',
            };
          @endphp
          <div class="alert {{ $alertClass }}" role="status" aria-live="polite">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              @if ($flashType === 'success')
                <circle cx="12" cy="12" r="10"/>
                <polyline points="9 12 11.5 14.5 16 9.5"/>
              @else
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
              @endif
            </svg>
            <span>{{ session('flash_message') }}</span>
          </div>
        @endif

        @yield('content')
      </main>
    </div>
  </div>

  <script src="{{ asset('assets/js/app.js') }}" defer></script>
  @if (request()->routeIs('dashboard'))
    <script src="{{ asset('assets/js/dashboard.js') }}" defer></script>
  @endif
</body>
</html>

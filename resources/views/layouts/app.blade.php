<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'SIBATA - Modernisasi & Keberlanjutan Tata Lahan Sawah Jawa Barat')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  @stack('styles')
</head>

<body>
  <header class="site-header">
    <a href="{{ route('dashboard') }}" class="logo" aria-label="Beranda SIBATA">
      <svg class="logo-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M11 20A7 7 0 0 1 4 13a7 7 0 0 1 7-7c1.5 0 2.9.5 4 1.3L12 10l6 1-1.3 4C17.5 17.1 18 18.5 18 20"></path>
        <path d="M12 10l9-7"></path>
      </svg>
      <span>SIBATA</span>
    </a>

    <button type="button" class="mobile-nav-toggle" id="btn-mobile-menu" aria-label="Buka navigasi menu"
      aria-expanded="false" aria-controls="main-nav-menu">
      <svg class="icon-menu" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <line x1="3" y1="12" x2="21" y2="12"></line>
        <line x1="3" y1="6" x2="21" y2="6"></line>
        <line x1="3" y1="18" x2="21" y2="18"></line>
      </svg>
      <svg class="icon-close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display: none;">
        <line x1="18" y1="6" x2="6" y2="18"></line>
        <line x1="6" y1="6" x2="18" y2="18"></line>
      </svg>
    </button>

    <nav class="site-nav" id="main-nav-menu" aria-label="Navigasi Utama">
      <ul class="nav-links-wrapper">
        <li><a href="{{ route('dashboard') }}#beranda" class="nav-item-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}">Beranda</a></li>
        <li><a href="{{ route('dashboard') }}#latar-belakang" class="nav-item-link">Latar Belakang</a></li>
        <li><a href="{{ route('dashboard') }}#analisis-lahan" class="nav-item-link">Katalog</a></li>

        @auth
          @if(auth()->user()->hasRole(['admin', 'manager']))
            <li><a href="{{ route('admin.index') }}" class="nav-item-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">Panel Admin</a></li>
            <li><a href="{{ route('account_manager.index') }}" class="nav-item-link {{ request()->routeIs('account_manager.*') ? 'active' : '' }}">Manajemen Akun</a></li>
          @endif
          <li><a href="{{ route('user_account.show') }}" class="nav-item-link {{ request()->routeIs('user_account.*') ? 'active' : '' }}">{{ auth()->user()->display_name ?? auth()->user()->username }}</a></li>
          <li>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
              @csrf
              <button type="submit" class="btn-primary btn-nav-login" style="cursor: pointer; border: none;">Keluar</button>
            </form>
          </li>
        @else
          <li>
            <a href="{{ route('login') }}" class="btn-primary btn-nav-login">Login Admin</a>
          </li>
        @endauth
      </ul>
    </nav>
  </header>

  @yield('content')

  <footer class="site-footer">
    <div class="footer-inner">
      <div class="footer-brand">
        <h4>SIBATA JAWA BARAT</h4>
        <p>Luas dan Jumlah sawah di Jawa Barat yang tersedia untuk Dijadikan Data Center AI.</p>
      </div>
      <nav class="footer-nav" aria-label="Navigasi Footer">
        <a href="{{ route('dashboard') }}#beranda">Beranda</a>
        <a href="{{ route('dashboard') }}#latar-belakang">Latar Belakang</a>
        <a href="{{ route('dashboard') }}#analisis-lahan">Katalog</a>
        @auth
          <a href="{{ route('user_account.show') }}">Akun Saya</a>
        @else
          <a href="{{ route('login') }}">Login Admin</a>
        @endauth
      </nav>
    </div>
    <div class="footer-bottom">
      <span>SIBATA &mdash; Laravel {{ app()->version() }}</span>
    </div>
  </footer>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const toggle = document.getElementById('btn-mobile-menu');
      const nav = document.getElementById('main-nav-menu');
      if (toggle && nav) {
        toggle.addEventListener('click', () => {
          const expanded = toggle.getAttribute('aria-expanded') === 'true';
          toggle.setAttribute('aria-expanded', String(!expanded));
          nav.classList.toggle('open');
        });
      }
    });
  </script>
  @stack('scripts')
</body>

</html>

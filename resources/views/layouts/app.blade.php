<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'AGRIDATA - Modernisasi & Keberlanjutan Tata Lahan Sawah Jawa Barat')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
  @stack('styles')
</head>

<body>
  <header class="site-header">
    <a href="{{ route('dashboard') }}" class="logo" aria-label="Beranda AGRIDATA">
      <svg class="logo-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M11 20A7 7 0 0 1 4 13a7 7 0 0 1 7-7c1.5 0 2.9.5 4 1.3L12 10l6 1-1.3 4C17.5 17.1 18 18.5 18 20"></path>
        <path d="M12 10l9-7"></path>
      </svg>
      <span>AGRIDATA</span>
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
        <h4>AGRIDATA JAWA BARAT</h4>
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
      <span>AGRIDATA &mdash; Laravel {{ app()->version() }}</span>
    </div>
  </footer>

  <!-- Global AGRIDATA Alert & Confirm Modal -->
  <div id="agridata-dialog-modal" class="modal-backdrop agridata-dialog-backdrop" role="dialog" aria-modal="true" aria-labelledby="agridata-dialog-title">
    <div class="modal-card confirm-modal-card">
      <button type="button" id="agridata-dialog-close" class="modal-close confirm-modal-close" aria-label="Tutup dialog">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <line x1="18" y1="6" x2="6" y2="18"></line>
          <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
      </button>

      <div id="agridata-dialog-icon" class="confirm-modal-icon" aria-hidden="true"></div>
      <h2 id="agridata-dialog-title" class="confirm-modal-title">Informasi</h2>
      <p id="agridata-dialog-message" class="confirm-modal-message" style="white-space: pre-line;"></p>

      <div id="agridata-dialog-actions" class="confirm-modal-actions">
        <button type="button" id="agridata-dialog-cancel" class="btn-confirm-cancel">Batal</button>
        <button type="button" id="agridata-dialog-confirm" class="btn-primary-solid">OK</button>
      </div>
    </div>
  </div>

  <script>
    (() => {
      const ICONS = {
        success: '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>',
        error: '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>',
        warning: '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>',
        danger: '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>',
        info: '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>'
      };

      function inferVariant(message) {
        const text = String(message || '').toLowerCase();
        if (text.startsWith('berhasil') || text.includes('berhasil ')) return 'success';
        if (text.startsWith('gagal') || text.includes('kesalahan') || text.includes('tidak valid') || text.includes('kedaluwarsa') || text.includes('duplikasi')) return 'error';
        if (text.includes('harap ') || text.includes('tidak ada ') || text.includes('tidak ditemukan') || text.includes('peringatan')) return 'warning';
        return 'info';
      }

      function inferTitle(variant, isConfirm) {
        if (isConfirm) return 'Konfirmasi Tindakan';
        if (variant === 'success') return 'Berhasil';
        if (variant === 'error') return 'Terjadi Kesalahan';
        if (variant === 'warning') return 'Perhatian';
        return 'Informasi';
      }

      let activeResolver = null;

      function openDialog({ isConfirm, message, htmlMessage, title, confirmText, cancelText, variant }) {
        const modal = document.getElementById('agridata-dialog-modal');
        const iconEl = document.getElementById('agridata-dialog-icon');
        const titleEl = document.getElementById('agridata-dialog-title');
        const msgEl = document.getElementById('agridata-dialog-message');
        const actionsEl = document.getElementById('agridata-dialog-actions');
        const btnCancel = document.getElementById('agridata-dialog-cancel');
        const btnConfirm = document.getElementById('agridata-dialog-confirm');
        const btnClose = document.getElementById('agridata-dialog-close');

        if (!modal) {
          return Promise.resolve(isConfirm ? window.confirm(message) : (window.alert(message), true));
        }

        const resolvedVariant = variant || (isConfirm ? 'danger' : inferVariant(message));
        iconEl.className = 'confirm-modal-icon' + (resolvedVariant !== 'danger' && resolvedVariant !== 'error' ? ` variant-${resolvedVariant}` : '');
        iconEl.innerHTML = ICONS[resolvedVariant] || ICONS.info;

        titleEl.textContent = title || inferTitle(resolvedVariant, isConfirm);
        if (htmlMessage !== undefined) {
          msgEl.innerHTML = htmlMessage;
        } else {
          msgEl.textContent = String(message || '');
        }

        if (isConfirm) {
          actionsEl.classList.remove('single-action');
          btnCancel.style.display = 'inline-flex';
          btnCancel.textContent = cancelText || 'Batal';
          btnConfirm.textContent = confirmText || 'Ya, Lanjutkan';
          btnConfirm.className = (resolvedVariant === 'danger' || resolvedVariant === 'error') ? 'btn-danger-solid' : 'btn-primary-solid';
        } else {
          actionsEl.classList.add('single-action');
          btnCancel.style.display = 'none';
          btnConfirm.textContent = confirmText || 'Mengerti';
          btnConfirm.className = (resolvedVariant === 'danger' || resolvedVariant === 'error') ? 'btn-danger-solid' : 'btn-primary-solid';
        }

        if (activeResolver) {
          activeResolver(false);
          activeResolver = null;
        }

        modal.classList.add('active');

        return new Promise((resolve) => {
          activeResolver = resolve;

          const finish = (result) => {
            modal.classList.remove('active');
            const resolver = activeResolver;
            activeResolver = null;
            btnConfirm.onclick = null;
            btnCancel.onclick = null;
            btnClose.onclick = null;
            modal.onclick = null;
            document.removeEventListener('keydown', onKey);
            if (resolver) resolver(result);
          };

          const onKey = (e) => {
            if (e.key === 'Escape') finish(false);
          };

          btnConfirm.onclick = () => finish(true);
          btnCancel.onclick = () => finish(false);
          btnClose.onclick = () => finish(false);
          modal.onclick = (e) => {
            if (e.target === modal) finish(false);
          };
          document.addEventListener('keydown', onKey);
        });
      }

      window.agridataAlert = (message, options = {}) => openDialog({ ...options, isConfirm: false, message });
      window.agridataConfirm = (message, options = {}) => openDialog({ ...options, isConfirm: true, message });
    })();
  </script>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const toggle = document.getElementById('btn-mobile-menu');
      const nav = document.getElementById('main-nav-menu');
      if (!toggle || !nav || toggle.dataset.mobileToggleReady === 'true') return;

      toggle.dataset.mobileToggleReady = 'true';
      const iconMenu = toggle.querySelector('.icon-menu');
      const iconClose = toggle.querySelector('.icon-close');

      const setMenuState = (isOpen) => {
        nav.classList.toggle('open', isOpen);
        toggle.setAttribute('aria-expanded', String(isOpen));
        toggle.setAttribute('aria-label', isOpen ? 'Tutup navigasi menu' : 'Buka navigasi menu');
        if (iconMenu && iconClose) {
          iconMenu.style.display = isOpen ? 'none' : 'block';
          iconClose.style.display = isOpen ? 'block' : 'none';
        }
      };

      toggle.addEventListener('click', () => {
        setMenuState(!nav.classList.contains('open'));
      });

      nav.querySelectorAll('a.nav-item-link, a.btn-nav-login').forEach((link) => {
        link.addEventListener('click', () => setMenuState(false));
      });

      document.addEventListener('click', (event) => {
        if (nav.classList.contains('open') && !event.target.closest('.site-header')) {
          setMenuState(false);
        }
      });

      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && nav.classList.contains('open')) {
          setMenuState(false);
        }
      });
    });
  </script>
  @stack('scripts')
</body>

</html>

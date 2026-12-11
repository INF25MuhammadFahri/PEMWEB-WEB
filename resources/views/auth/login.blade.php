@extends('layouts.app')

@section('title', 'AGRIDATA - Masuk Panel Admin')

@section('content')
  <main class="login-page-main">
    <div class="login-wrapper">
      <div class="login-card">
        <div class="login-card-header">
          <div class="login-icon-badge" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
            </svg>
          </div>
          <h1>Masuk Panel Admin</h1>
          <p>Otorisasi petugas administrator untuk akses penambahan dan modifikasi data petak sawah Jawa Barat.</p>
        </div>

        @if($errors->any())
          <div class="login-alert" style="display: block; color: #b91c1c; background: #fee2e2; padding: 12px; border-radius: 8px; margin-bottom: 16px;">
            {{ $errors->first() }}
          </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST" class="login-form">
          @csrf
          <div class="form-group">
            <label for="login-username">Nama Pengguna / Username <span class="required">*</span></label>
            <input type="text" id="login-username" name="username" value="{{ old('username') }}" placeholder="Masukkan username (mis. admin)" required autocomplete="username">
          </div>

          <div class="form-group">
            <div class="label-with-action">
              <label for="login-password">Kata Sandi / Password <span class="required">*</span></label>
              <button type="button" id="btn-toggle-password" class="btn-link">Lihat</button>
            </div>
            <input type="password" id="login-password" name="password" placeholder="Masukkan password" required
              autocomplete="current-password">
          </div>

          <button type="submit" class="btn-primary full-width" style="margin-top: 8px;">
            Masuk ke Panel Admin
          </button>
        </form>

        <div class="login-card-footer">
          <a href="{{ route('dashboard') }}" class="login-back-link">&larr; Kembali ke Beranda Publik</a>
        </div>
      </div>
    </div>
  </main>
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const btn = document.getElementById('btn-toggle-password');
      const input = document.getElementById('login-password');
      if (btn && input) {
        btn.addEventListener('click', () => {
          const isPassword = input.type === 'password';
          input.type = isPassword ? 'text' : 'password';
          btn.textContent = isPassword ? 'Sembunyikan' : 'Lihat';
        });
      }
    });
  </script>
@endpush

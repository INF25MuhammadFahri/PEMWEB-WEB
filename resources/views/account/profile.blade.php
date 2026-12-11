@extends('layouts.app')

@section('title', 'AGRIDATA - Profil Akun Saya')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/user_account.css') }}">
@endpush

@section('content')
  <main class="site-main admin-main-container">
    <div style="max-width: 1280px; margin: 0 auto;">
      <div class="section-head">
        <span class="section-tag">Data Akun</span>
        <h1 class="section-title">Profil Akun Anda</h1>
        <p style="color: var(--text-muted); font-size: 0.9375rem; margin-top: 6px;">
          Informasi akun dan sesi login Laravel yang sedang aktif.
        </p>
      </div>

      @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px;">
          {{ session('success') }}
        </div>
      @endif

      @if($errors->any())
        <div style="background: #fee2e2; color: #b91c1c; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px;">
          {{ $errors->first() }}
        </div>
      @endif

      <div class="admin-grid account-grid">
        <section class="admin-card" aria-labelledby="account-card-title">
          <div class="account-profile">
            <div class="account-avatar" aria-hidden="true">{{ strtoupper(substr($user->display_name ?? $user->username, 0, 1)) }}</div>
            <div class="account-identity">
              <h2 id="account-card-title">{{ $user->display_name ?? $user->name }}</h2>
              <p>@{{ $user->username }}</p>
            </div>
          </div>

          <dl class="account-details">
            <div class="account-row">
              <dt>Nama pengguna</dt>
              <dd>{{ $user->username }}</dd>
            </div>
            <div class="account-row">
              <dt>Email</dt>
              <dd>{{ $user->email }}</dd>
            </div>
            <div class="account-row">
              <dt>Peran</dt>
              <dd class="account-roles">{{ implode(', ', $user->roles ?? ['viewer']) }}</dd>
            </div>
          </dl>

          <div class="account-actions">
            @if($user->hasRole(['admin', 'manager']))
              <a href="{{ route('admin.index') }}" class="btn-pill-small btn-pill-primary">Buka Panel Admin</a>
            @endif
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
              @csrf
              <button type="submit" class="btn-pill-small btn-pill-danger">Keluar</button>
            </form>
          </div>
        </section>

        <section class="admin-card">
          <div class="admin-card-header">
            <h2>Perbarui Profil &amp; Kata Sandi</h2>
            <p>Kosongkan kata sandi jika tidak ingin mengubahnya.</p>
          </div>

          <form action="{{ route('user_account.update') }}" method="POST" style="display: grid; gap: 14px; margin-top: 16px;">
            @csrf
            @method('PUT')
            <div class="form-group">
              <label for="display_name">Nama Tampilan</label>
              <input type="text" id="display_name" name="display_name" value="{{ old('display_name', $user->display_name ?? $user->name) }}" required>
            </div>

            <div class="form-group">
              <label for="password">Kata Sandi Baru</label>
              <input type="password" id="password" name="password" placeholder="Minimal 4 karakter">
            </div>

            <div class="form-group">
              <label for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
              <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi baru">
            </div>

            <div>
              <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </div>
          </form>
        </section>
      </div>
    </div>
  </main>
@endsection

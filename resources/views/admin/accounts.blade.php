@extends('layouts.app')

@section('title', 'AGRIDATA - Manajemen Akun')

@section('content')
  <main class="site-main admin-main-container">
    <div style="max-width: 1280px; margin: 0 auto;">
      <div class="section-head">
        <span class="section-tag">Keamanan &amp; Akses</span>
        <h1 class="section-title">Manajemen Akun Pengguna</h1>
        <p style="color: var(--text-muted); font-size: 0.9375rem; margin-top: 6px;">
          Kelola akun petugas dan hak akses peran (<code>admin</code>, <code>manager</code>, <code>viewer</code>).
        </p>
      </div>

      @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px;">
          {{ session('success') }}
        </div>
      @endif

      @if($errors->any())
        <div style="background: #fee2e2; color: #b91c1c; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px;">
          <ul style="margin: 0; padding-left: 18px;">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="admin-grid accounts-grid" style="display: grid; gap: 24px;">
        <section class="admin-card">
          <div class="admin-card-header">
            <h2>Buat Akun Baru</h2>
          </div>

          <form action="{{ route('account_manager.store') }}" method="POST" class="account-create-form">
            @csrf
            <div class="form-group">
              <label for="username">Username <span class="required">*</span></label>
              <input type="text" id="username" name="username" value="{{ old('username') }}" required>
            </div>

            <div class="form-group">
              <label for="display_name">Nama Tampilan <span class="required">*</span></label>
              <input type="text" id="display_name" name="display_name" value="{{ old('display_name') }}" required>
            </div>

            <div class="form-group">
              <label for="email">Email (Opsional)</label>
              <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="opsional@agridata.local">
            </div>

            <div class="form-group">
              <label for="password">Kata Sandi <span class="required">*</span></label>
              <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
              <label>Peran (Roles) <span class="required">*</span></label>
              <div style="display: flex; gap: 16px; flex-wrap: wrap; margin-top: 6px;">
                @foreach(['admin', 'manager', 'viewer'] as $role)
                  <label style="display: inline-flex; align-items: center; gap: 6px; font-weight: 500;">
                    <input type="checkbox" name="roles[]" value="{{ $role }}" @checked(in_array($role, old('roles', ['viewer'])))>
                    {{ ucfirst($role) }}
                  </label>
                @endforeach
              </div>
            </div>

            <div style="grid-column: 1 / -1;">
              <button type="submit" class="btn-primary">Tambah Akun</button>
            </div>
          </form>
        </section>

        <section class="admin-card">
          <div class="admin-card-header">
            <h2>Daftar Akun ({{ $users->count() }})</h2>
          </div>

          <div class="table-responsive accounts-table-wrapper" style="margin-top: 16px;">
            <table class="data-table accounts-table">
              <thead>
                <tr>
                  <th>Username</th>
                  <th>Nama Tampilan</th>
                  <th>Email</th>
                  <th>Peran</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach($users as $u)
                  <tr>
                    <td data-label="Username"><strong>{{ $u->username }}</strong></td>
                    <td data-label="Nama Tampilan">{{ $u->display_name ?? $u->name }}</td>
                    <td data-label="Email">{{ $u->email ?: '-' }}</td>
                    <td data-label="Peran">{{ implode(', ', $u->roles ?? []) ?: '-' }}</td>
                    <td data-label="Aksi">
                      @if(auth()->id() !== $u->id)
                        <form action="{{ route('account_manager.destroy', $u) }}" method="POST" class="delete-account-form" data-username="{{ $u->username }}">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn-pill-small btn-pill-danger">Hapus</button>
                        </form>
                      @else
                        <small style="color: var(--text-muted);">Akun aktif</small>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </section>
      </div>
    </div>
  </main>
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      document.querySelectorAll('.delete-account-form').forEach((form) => {
        form.addEventListener('submit', async (e) => {
          e.preventDefault();
          const username = form.dataset.username || '';
          const escaped = username.replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
          const ok = await window.agridataConfirm('', {
            title: 'Hapus Akun Pengguna?',
            htmlMessage: `Akun <span class="confirm-username-pill">${escaped}</span> akan dihapus secara permanen dan tidak dapat dipulihkan.`,
            confirmText: 'Ya, Hapus',
            cancelText: 'Batal',
            variant: 'danger'
          });
          if (ok) {
            form.submit();
          }
        });
      });
    });
  </script>
@endpush

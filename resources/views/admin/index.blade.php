@extends('layouts.app')

@section('title', 'SIBATA - Panel Admin (Manajemen Lahan Sawah)')

@section('content')
  <main class="site-main admin-main-container">
    <div style="max-width: 1280px; margin: 0 auto;">
      <div class="section-head">
        <span class="section-tag">Administrasi</span>
        <h1 class="section-title">Pusat Pendaftaran &amp; Manajemen Petak Sawah</h1>
        <p style="color: var(--text-muted); font-size: 0.9375rem; margin-top: 6px;">
          Kelola relasi <code>data_sawah</code> menggunakan Laravel Eloquent ORM &amp; Blade.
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

      <div class="admin-grid" style="display: grid; gap: 24px;">
        <section class="admin-card">
          <div class="admin-card-header">
            <h2>Tambah Petak Sawah Baru</h2>
            <p>ID petak (mis. <code>SW-009</code>) otomatis dibuat jika dikosongkan.</p>
          </div>

          <form action="{{ route('admin.sawah.store') }}" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-top: 16px;">
            @csrf
            <div class="form-group">
              <label for="id">ID Sawah (Opsional)</label>
              <input type="text" id="id" name="id" value="{{ old('id') }}" placeholder="Contoh: SW-009">
            </div>

            <div class="form-group">
              <label for="nomor_persil">Nomor Persil <span class="required">*</span></label>
              <input type="text" id="nomor_persil" name="nomor_persil" value="{{ old('nomor_persil') }}" placeholder="Contoh: PRS-6001" required>
            </div>

            <div class="form-group">
              <label for="pemilik_id">Pemilik Lahan <span class="required">*</span></label>
              <select id="pemilik_id" name="pemilik_id" required>
                <option value="">-- Pilih Pemilik --</option>
                @foreach($pemilikList as $pmk)
                  <option value="{{ $pmk->id }}" @selected(old('pemilik_id') === $pmk->id)>{{ $pmk->id }} - {{ $pmk->nama }}</option>
                @endforeach
              </select>
            </div>

            <div class="form-group">
              <label for="wilayah_id">Wilayah <span class="required">*</span></label>
              <select id="wilayah_id" name="wilayah_id" required>
                <option value="">-- Pilih Wilayah --</option>
                @foreach($wilayahList as $wil)
                  <option value="{{ $wil->id }}" @selected(old('wilayah_id') === $wil->id)>
                    {{ $wil->desa }}, {{ $wil->kecamatan }} ({{ $wil->kabupatenKota?->nama }})
                  </option>
                @endforeach
              </select>
            </div>

            <div class="form-group">
              <label for="status_lahan_id">Status Hukum Lahan <span class="required">*</span></label>
              <select id="status_lahan_id" name="status_lahan_id" required>
                <option value="">-- Pilih Status --</option>
                @foreach($statusList as $st)
                  <option value="{{ $st->id }}" @selected(old('status_lahan_id') === $st->id)>
                    {{ $st->kategori }} ({{ $st->boleh_alih_fungsi ? 'Boleh Alih Fungsi' : 'Dilindungi' }})
                  </option>
                @endforeach
              </select>
            </div>

            <div class="form-group">
              <label for="luas_hektar">Luas (Hektar) <span class="required">*</span></label>
              <input type="number" step="0.01" min="0.01" id="luas_hektar" name="luas_hektar" value="{{ old('luas_hektar') }}" placeholder="10.50" required>
            </div>

            <div class="form-group">
              <label for="jenis_sawah">Jenis Pengairan Sawah <span class="required">*</span></label>
              <select id="jenis_sawah" name="jenis_sawah" required>
                @foreach(['Tadah Hujan', 'Setengah Teknis', 'Irigasi Teknis'] as $jenis)
                  <option value="{{ $jenis }}" @selected(old('jenis_sawah') === $jenis)>{{ $jenis }}</option>
                @endforeach
              </select>
            </div>

            <div class="form-group">
              <label for="latitude">Latitude <span class="required">*</span></label>
              <input type="number" step="0.00000001" id="latitude" name="latitude" value="{{ old('latitude', '-6.35000000') }}" required>
            </div>

            <div class="form-group">
              <label for="longitude">Longitude <span class="required">*</span></label>
              <input type="number" step="0.00000001" id="longitude" name="longitude" value="{{ old('longitude', '107.31000000') }}" required>
            </div>

            <div style="grid-column: 1 / -1; margin-top: 6px;">
              <button type="submit" class="btn-primary">Simpan Data Sawah</button>
            </div>
          </form>
        </section>

        <section class="admin-card">
          <div class="admin-card-header">
            <h2>Daftar Petak Sawah Terdaftar ({{ $sawahList->count() }})</h2>
            <p>Menampilkan data langsung dari MySQL melalui relasi Eloquent.</p>
          </div>

          <div class="table-responsive" style="margin-top: 16px;">
            <table class="data-table">
              <thead>
                <tr>
                  <th>ID / Persil</th>
                  <th>Pemilik</th>
                  <th>Wilayah</th>
                  <th>Luas &amp; Jenis</th>
                  <th>Status Hukum</th>
                  <th>Penilaian DC</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse($sawahList as $sawah)
                  <tr>
                    <td>
                      <strong>{{ $sawah->id }}</strong><br>
                      <small>{{ $sawah->nomor_persil }}</small>
                    </td>
                    <td>{{ $sawah->pemilik?->nama ?? '-' }}</td>
                    <td>
                      {{ $sawah->wilayah?->desa }}, {{ $sawah->wilayah?->kecamatan }}<br>
                      <small>{{ $sawah->wilayah?->kabupatenKota?->nama }}</small>
                    </td>
                    <td>
                      {{ number_format($sawah->luas_hektar, 2) }} Ha<br>
                      <small>{{ $sawah->jenis_sawah }}</small>
                    </td>
                    <td>
                      @if($sawah->statusLahan?->boleh_alih_fungsi)
                        <span class="badge badge-success">{{ $sawah->statusLahan->kategori }}</span>
                      @else
                        <span class="badge badge-danger">{{ $sawah->statusLahan?->kategori ?? 'Dilindungi' }}</span>
                      @endif
                    </td>
                    <td>
                      @if($sawah->kandidatLokasi)
                        <strong>{{ $sawah->kandidatLokasi->status_penilaian }}</strong>
                        ({{ $sawah->kandidatLokasi->skor_kelayakan }})
                      @else
                        <span>Belum Dinilai</span>
                      @endif
                    </td>
                    <td>
                      <form action="{{ route('admin.sawah.destroy', $sawah) }}" method="POST" onsubmit="return confirm('Hapus petak sawah {{ $sawah->id }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-pill-small btn-pill-danger">Hapus</button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7" style="text-align: center;">Belum ada data petak sawah.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>
      </div>
    </div>
  </main>
@endsection

@extends('layouts.app')

@section('title', 'AGRIDATA - Modernisasi & Keberlanjutan Tata Lahan Sawah Jawa Barat')

@push('styles')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
@endpush

@section('content')
  <main class="site-main">
    <section id="beranda" class="hero" aria-label="Hero Banner Utama">
      <div class="hero-content">
        <h1>Luas dan Jumlah sawah di Jawa Barat yang tersedia untuk <span class="gold-highlight">Dijadikan Data Center
            AI</span></h1>
        <p>Pemetaan cerdas lahan sawah yang memenuhi kualifikasi teknis data center AI di Jawa Barat, tanpa mengorbankan
          ketahanan pangan dan kawasan sawah abadi.</p>
        <div class="cta-group">
          <a href="#analisis-lahan" class="btn-primary btn-gold">Jelajahi Data Lahan</a>
          <a href="#latar-belakang" class="btn-secondary">Pelajari Selengkapnya</a>
        </div>
      </div>
    </section>

    <section class="features-section" aria-label="Pilar Pendukung Utama">
      <div class="features">
        <div class="card">
          <div class="card-icon-frame" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round">
              <polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"></polygon>
              <line x1="8" y1="2" x2="8" y2="18"></line>
              <line x1="16" y1="6" x2="16" y2="22"></line>
            </svg>
          </div>
          <div>
            <h3>Teknologi Spasial & Sensor</h3>
            <p>Pemantauan kondisi kontur tanah, jenis pengairan sawah, dan risiko genangan air secara real-time berbasis
              GIS.</p>
          </div>
        </div>

        <div class="card">
          <div class="card-icon-frame" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            </svg>
          </div>
          <div>
            <h3>Kepatuhan Regulasi LP2B</h3>
            <p>Perlindungan ketat sawah produktif dari alih fungsi terlarang sesuai amanat Undang-Undang No. 41 Tahun
              2009.</p>
          </div>
        </div>

        <div class="card">
          <div class="card-icon-frame" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round">
              <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
            </svg>
          </div>
          <div>
            <h3>Kesiapan Infrastruktur AI</h3>
            <p>Evaluasi kedekatan jarak ke gardu induk tegangan tinggi PLN serta ketersediaan tulang punggung serat
              optik.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="metrics-section" aria-label="Statistik Wilayah">
      <div class="section-head">
        <span class="section-tag">Indikator Kunci</span>
        <h2 class="section-title">Ringkasan Wilayah Pertanian Terdata</h2>
      </div>
      <div class="metrics-grid">
        <div class="metric-card">
          <span class="metric-label">Total Luas Lahan Terdata</span>
          <strong class="metric-value" id="metric-total-luas">{{ number_format($metrics['totalLuas'], 2) }} Ha</strong>
          <span class="metric-sub" id="metric-total-petak">{{ $metrics['totalPetak'] }} Petak Sawah</span>
        </div>

        <div class="metric-card metric-card-success">
          <span class="metric-label">Layak Data Center AI</span>
          <strong class="metric-value" id="metric-layak-dc">{{ $metrics['layakDc'] }} Petak</strong>
          <span class="metric-sub">Lolos izin alih fungsi & dekat gardu</span>
        </div>

        <div class="metric-card metric-card-danger">
          <span class="metric-label">Dilindungi Hukum (LP2B)</span>
          <strong class="metric-value" id="metric-lp2b">{{ $metrics['lp2b'] }} Petak</strong>
          <span class="metric-sub">Dilarang dialihfungsikan (UU 41/2009)</span>
        </div>

        <div class="metric-card metric-card-warning">
          <span class="metric-label">Perlu Dipertimbangkan</span>
          <strong class="metric-value" id="metric-dipertimbangkan">{{ $metrics['dipertimbangkan'] }} Petak</strong>
          <span class="metric-sub">Memerlukan mitigasi kebencanaan</span>
        </div>
      </div>
    </section>

    <section id="latar-belakang" class="about-section" aria-label="Latar Belakang">
      <div class="about-grid">
        <div class="about-text">
          <span class="section-tag">Latar Belakang</span>
          <h2 class="section-title" style="margin-bottom: 18px;">Kenapa ini Penting?</h2>
          <p>
            Dirancang khusus untuk memetakan luas, jumlah, dan sebaran petak sawah yang potensial dialihfungsikan
            menjadi kawasan Data Center AI. Sistem ini menjembatani percepatan infrastruktur komputasi kecerdasan buatan
            di koridor industri Jawa Barat dengan kepatuhan mutlak terhadap perlindungan kawasan sawah abadi (LP2B).
          </p>
          <p>
            Memanfaatkan arsitektur basis data relasional spasial, sistem menyajikan analisis menyeluruh mulai dari
            identifikasi nomor persil, kepemilikan lahan, legalitas alih fungsi, profil risiko bencana alam (banjir,
            gempa, longsor), hingga perhitungan jarak ke infrastruktur kritis seperti gardu induk PLN dan tulang
            punggung serat optik.
          </p>
          <a href="#analisis-lahan" class="btn-primary" style="margin-top: 10px;">Buka Katalog Sawah</a>
        </div>

        <div class="media-frame-about" aria-label="Visualisasi Tata Lahan Sawah">
          <h4>Kesiapan Lahan Komputasi AI Masa Depan</h4>
          <p>Pemetaan terpadu petak sawah siap alih fungsi di Kabupaten Karawang, Subang, Bekasi, dan sekitarnya.</p>
        </div>
      </div>
    </section>

    <section id="analisis-lahan" class="catalog-section" aria-label="Katalog Petak Sawah">
      <div class="section-head">
        <span class="section-tag">Katalog</span>
        <h2 class="section-title">Katalog Sawah</h2>
      </div>

      <section class="filter-panel" aria-label="Penyaringan Data">
        <div class="filter-group">
          <label for="search-input">Pencarian Petak</label>
          <input type="text" id="search-input" placeholder="Cari nomor persil, pemilik, atau desa..."
            autocomplete="off">
        </div>

        <div class="filter-group">
          <label for="filter-wilayah">Wilayah Administratif</label>
          <select id="filter-wilayah">
            <option value="">Semua Wilayah</option>
          </select>
        </div>

        <div class="filter-group">
          <label for="filter-hukum">Status Hukum Alih Fungsi</label>
          <select id="filter-hukum">
            <option value="">Semua Status</option>
            <option value="boleh">Boleh Dialihfungsikan</option>
            <option value="dilarang">Dilarang Alih Fungsi</option>
            <option value="lp2b">Khusus LP2B</option>
          </select>
        </div>

        <div class="filter-group">
          <label for="filter-dc">Kelayakan Data Center</label>
          <select id="filter-dc">
            <option value="">Semua Penilaian</option>
            <option value="Layak">Layak</option>
            <option value="Dipertimbangkan">Dipertimbangkan</option>
            <option value="Tidak Layak">Tidak Layak</option>
          </select>
        </div>

        <div class="filter-actions">
          <button type="button" id="btn-reset-filter" class="btn-secondary" style="height: 44px;">Reset Filter</button>
        </div>
      </section>

      <div class="data-controls-bar">
        <span id="table-count" class="data-count-text">Memuat data sawah...</span>
        <div class="view-toggle" role="group" aria-label="Format Tampilan">
          <button type="button" id="btn-view-table" class="view-btn active">Tabel Lengkap</button>
          <button type="button" id="btn-view-grid" class="view-btn">Grid Kartu</button>
        </div>
      </div>

      <div id="wrapper-table-view" class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th>ID / Persil</th>
              <th>Pemilik / Pengelola</th>
              <th>Lokasi Wilayah</th>
              <th>Luas & Jenis</th>
              <th>Status Hukum</th>
              <th>Penilaian Data Center</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="table-body">
          </tbody>
        </table>
      </div>

      <div id="wrapper-grid-view" class="cards-grid-container" style="display: none;">
      </div>

      <div class="admin-table-footer">
        <span id="catalog-page-info" class="cell-sub" style="font-weight: 600;"></span>
        <nav id="catalog-pagination" class="admin-pagination" aria-label="Navigasi halaman katalog sawah"></nav>
      </div>
    </section>
  </main>

  <div id="detail-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div class="modal-card">
      <div class="modal-card-header">
        <div>
          <h2 id="modal-title">Laporan Analisis Kelayakan Lahan</h2>
          <span class="modal-card-sub">Evaluasi keterpenuhan infrastruktur teknis dan status hukum tata ruang</span>
        </div>
        <button type="button" id="modal-close-btn" class="modal-close" aria-label="Tutup modal detail">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
            stroke-linejoin="round" aria-hidden="true">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
          </svg>
        </button>
      </div>
      <div id="modal-content-body" class="modal-card-body">
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
  <script type="module" src="{{ asset('js/dashboard.js') }}?v={{ filemtime(public_path('js/dashboard.js')) }}"></script>
@endpush

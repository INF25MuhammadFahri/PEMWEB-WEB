<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kabupaten_kota', function (Blueprint $table) {
            $table->string('id', 10)->primary();
            $table->string('nama', 100);
            $table->enum('jenis', ['Kabupaten', 'Kota'])->default('Kabupaten');
        });

        Schema::create('wilayah', function (Blueprint $table) {
            $table->string('id', 10)->primary();
            $table->string('kabupaten_kota_id', 10);
            $table->string('kecamatan', 100);
            $table->string('desa', 100);
            $table->decimal('total_lahan_baku_ha', 10, 2)->default(0.00);
            $table->enum('risiko_banjir', ['Rendah', 'Sedang', 'Tinggi'])->default('Rendah');
            $table->enum('risiko_gempa', ['Rendah', 'Sedang', 'Tinggi'])->default('Rendah');
            $table->enum('risiko_longsor', ['Rendah', 'Sedang', 'Tinggi'])->default('Rendah');

            $table->foreign('kabupaten_kota_id', 'fk_wilayah_kabupaten')
                ->references('id')
                ->on('kabupaten_kota')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });

        Schema::create('pemilik', function (Blueprint $table) {
            $table->string('id', 10)->primary();
            $table->string('nama', 150);
            $table->enum('jenis', ['Perorangan', 'Kelompok Tani'])->default('Perorangan');
            $table->string('kontak', 30)->nullable();
        });

        Schema::create('status_lahan', function (Blueprint $table) {
            $table->string('id', 10)->primary();
            $table->string('kategori', 100);
            $table->boolean('boleh_alih_fungsi')->default(false);
            $table->text('dasar_hukum')->nullable();
        });

        Schema::create('data_sawah', function (Blueprint $table) {
            $table->string('id', 10)->primary();
            $table->string('nomor_persil', 50)->unique('uq_nomor_persil');
            $table->string('pemilik_id', 10);
            $table->string('wilayah_id', 10);
            $table->string('status_lahan_id', 10);
            $table->decimal('luas_hektar', 8, 2);
            $table->enum('jenis_sawah', ['Tadah Hujan', 'Setengah Teknis', 'Irigasi Teknis'])->default('Tadah Hujan');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);

            $table->foreign('pemilik_id', 'fk_sawah_pemilik')
                ->references('id')
                ->on('pemilik')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('wilayah_id', 'fk_sawah_wilayah')
                ->references('id')
                ->on('wilayah')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('status_lahan_id', 'fk_sawah_status')
                ->references('id')
                ->on('status_lahan')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });

        Schema::create('infrastruktur', function (Blueprint $table) {
            $table->string('id', 10)->primary();
            $table->string('nama', 150);
            $table->enum('jenis', ['Listrik', 'Fiber Optik', 'Jalan Tol', 'Sumber Air', 'Irigasi', 'Akses Jalan']);
            $table->enum('kondisi', ['Baik', 'Rusak Ringan', 'Butuh Perbaikan'])->default('Baik');
            $table->decimal('kapasitas', 10, 2)->nullable();
            $table->string('satuan_kapasitas', 30)->nullable();
            $table->string('wilayah_id', 10);
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);

            $table->foreign('wilayah_id', 'fk_infrastruktur_wilayah')
                ->references('id')
                ->on('wilayah')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });

        Schema::create('sawah_infrastruktur', function (Blueprint $table) {
            $table->string('sawah_id', 10);
            $table->string('infrastruktur_id', 10);
            $table->unsignedInteger('jarak_meter');

            $table->primary(['sawah_id', 'infrastruktur_id']);

            $table->foreign('sawah_id', 'fk_si_sawah')
                ->references('id')
                ->on('data_sawah')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('infrastruktur_id', 'fk_si_infra')
                ->references('id')
                ->on('infrastruktur')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        Schema::create('kandidat_lokasi', function (Blueprint $table) {
            $table->string('id', 10)->primary();
            $table->string('sawah_id', 10)->unique('uq_kandidat_sawah');
            $table->string('nama_blok', 150);
            $table->unsignedTinyInteger('skor_kelayakan')->default(0);
            $table->enum('status_penilaian', ['Layak', 'Dipertimbangkan', 'Tidak Layak'])->default('Dipertimbangkan');
            $table->text('catatan')->nullable();
            $table->date('tanggal_penilaian');

            $table->foreign('sawah_id', 'fk_kandidat_sawah')
                ->references('id')
                ->on('data_sawah')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kandidat_lokasi');
        Schema::dropIfExists('sawah_infrastruktur');
        Schema::dropIfExists('infrastruktur');
        Schema::dropIfExists('data_sawah');
        Schema::dropIfExists('status_lahan');
        Schema::dropIfExists('pemilik');
        Schema::dropIfExists('wilayah');
        Schema::dropIfExists('kabupaten_kota');
    }
};

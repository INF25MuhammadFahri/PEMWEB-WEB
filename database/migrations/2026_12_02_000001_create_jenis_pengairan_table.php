<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('jenis_pengairan')) {
            Schema::create('jenis_pengairan', function (Blueprint $table) {
                $table->string('id', 10)->primary();
                $table->string('nama', 100);
                $table->text('deskripsi')->nullable();
            });

            DB::table('jenis_pengairan')->insert([
                [
                    'id' => 'JP-01',
                    'nama' => 'Tadah Hujan',
                    'deskripsi' => 'Mengandalkan curah hujan musiman',
                ],
                [
                    'id' => 'JP-02',
                    'nama' => 'Setengah Teknis',
                    'deskripsi' => 'Saluran irigasi semi-permanen',
                ],
                [
                    'id' => 'JP-03',
                    'nama' => 'Irigasi Teknis',
                    'deskripsi' => 'Jaringan irigasi permanen teratur',
                ],
            ]);
        }

        Schema::table('data_sawah', function (Blueprint $table) {
            $table->string('jenis_sawah', 100)->default('Tadah Hujan')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_pengairan');
    }
};

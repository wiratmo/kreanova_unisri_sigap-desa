<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('warga', function (Blueprint $table): void {
            $table->string('pendidikan', 40)->nullable();
            $table->string('status_perkawinan', 30)->nullable();
            $table->string('status_keluarga', 40)->default('kepala_keluarga')->change();
            $table->string('status_kependudukan', 30)->default('aktif')->change();
            $table->string('golongan_darah', 20)->nullable();
            $table->string('kewarganegaraan', 10)->default('WNI');
            $table->string('no_akta_lahir', 64)->nullable();
            $table->string('no_akta_nikah', 64)->nullable();
            $table->string('foto_ktp')->nullable();
            $table->string('disabilitas', 60)->nullable();
            $table->softDeletes();
        });

        Schema::table('keluarga', function (Blueprint $table): void {
            $table->foreignId('kepala_warga_id')
                ->nullable()
                ->constrained('warga')
                ->nullOnDelete();
            $table->date('tanggal_terbit_kk')->nullable();
            $table->string('status_kk', 25)->default('aktif');
            $table->string('kode_klasifikasi', 40)->nullable();
            $table->softDeletes();
        });

        Schema::table('wilayah', function (Blueprint $table): void {
            $table->foreignId('dusun_id')
                ->nullable()
                ->constrained('wilayah')
                ->nullOnDelete();
            $table->foreignId('kepala_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('nama_ketua', 120)->nullable();
            $table->decimal('luas_ha', 10, 4)->nullable();
            $table->text('keterangan')->nullable();
        });

        Schema::table('fasilitas_desa', function (Blueprint $table): void {
            $table->string('kategori', 64)->default('umum')->change();
            $table->foreignId('rt_id')
                ->nullable()
                ->constrained('wilayah')
                ->nullOnDelete();
            $table->json('foto_galeri')->nullable();
            $table->string('kondisi', 30)->default('baik');
            $table->string('status_kepemilikan', 30)->default('milik_desa');
            $table->unsignedSmallInteger('tahun_dibangun')->nullable();
            $table->string('penanggung_jawab', 120)->nullable();
            $table->string('kontak', 40)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('fasilitas_desa', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('rt_id');
            $table->dropColumn([
                'foto_galeri',
                'kondisi',
                'status_kepemilikan',
                'tahun_dibangun',
                'penanggung_jawab',
                'kontak',
            ]);
        });

        Schema::table('wilayah', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('kepala_user_id');
            $table->dropConstrainedForeignId('dusun_id');
            $table->dropColumn(['nama_ketua', 'luas_ha', 'keterangan']);
        });

        Schema::table('keluarga', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('kepala_warga_id');
            $table->dropColumn(['tanggal_terbit_kk', 'status_kk', 'kode_klasifikasi', 'deleted_at']);
        });

        Schema::table('warga', function (Blueprint $table): void {
            $table->dropColumn([
                'pendidikan',
                'status_perkawinan',
                'golongan_darah',
                'kewarganegaraan',
                'no_akta_lahir',
                'no_akta_nikah',
                'foto_ktp',
                'disabilitas',
                'deleted_at',
            ]);
        });
    }
};

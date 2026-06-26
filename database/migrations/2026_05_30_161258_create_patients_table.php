<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('no_rm', 20)->unique();
            $table->string('nik', 16)->unique()->nullable();
            $table->string('nama');
            $table->string('nama_suami')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tgl_lahir');
            $table->enum('jenis_kelamin', ['P', 'L'])->default('P');
            $table->text('alamat')->nullable();
            $table->string('phone', 20)->nullable();
            $table->enum('gol_darah', ['A', 'B', 'AB', 'O', '-'])->nullable();
            $table->string('no_bpjs', 20)->nullable();
            $table->boolean('is_bpjs')->default(false);
            $table->text('riwayat_alergi')->nullable();
            $table->text('riwayat_penyakit')->nullable();
            $table->string('kontak_darurat_nama')->nullable();
            $table->string('kontak_darurat_phone', 20)->nullable();
            $table->string('foto')->nullable();
            $table->string('qr_code')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['no_rm', 'nik', 'nama']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};

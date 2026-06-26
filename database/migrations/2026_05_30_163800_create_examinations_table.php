<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('examinations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('pregnancy_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
            $table->date('tgl_periksa');
            $table->integer('usia_kehamilan')->nullable(); // dalam minggu
            $table->decimal('berat_badan', 5, 2)->nullable();
            $table->string('tekanan_darah', 20)->nullable(); // "120/80"
            $table->integer('djj')->nullable(); // detak jantung janin
            $table->decimal('tinggi_fundus', 5, 2)->nullable();
            $table->text('keluhan')->nullable();
            // SOAP
            $table->text('subjektif')->nullable();
            $table->text('objektif')->nullable();
            $table->text('assessment')->nullable();
            $table->text('plan')->nullable();
            $table->text('tindakan')->nullable();
            $table->text('obat_diberikan')->nullable();
            $table->date('jadwal_kontrol')->nullable();
            $table->string('lampiran')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['patient_id', 'tgl_periksa']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('examinations');
    }
};

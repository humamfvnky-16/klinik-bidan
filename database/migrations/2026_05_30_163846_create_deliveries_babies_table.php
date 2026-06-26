<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('pregnancy_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admin_id')->constrained('users');
            $table->dateTime('tgl_persalinan');
            $table->enum('jenis', ['normal', 'sc', 'vakum', 'forcep'])->default('normal');
            $table->enum('kondisi_ibu', ['baik', 'sedang', 'kritis'])->default('baik');
            $table->text('komplikasi')->nullable();
            $table->text('tindakan')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('babies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('delivery_id')->constrained()->cascadeOnDelete();
            $table->string('nama')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->decimal('berat_lahir', 5, 2); // kg
            $table->decimal('panjang_lahir', 5, 2); // cm
            $table->decimal('lingkar_kepala', 5, 2)->nullable();
            $table->integer('apgar_1')->nullable();
            $table->integer('apgar_5')->nullable();
            $table->enum('kondisi', ['baik', 'sedang', 'kritis'])->default('baik');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('babies');
        Schema::dropIfExists('deliveries');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('immunizations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('baby_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admin_id')->constrained('users');
            $table->string('jenis_vaksin');
            $table->integer('dosis_ke')->default(1);
            $table->date('tgl_imunisasi');
            $table->date('jadwal_berikutnya')->nullable();
            $table->string('no_batch')->nullable();
            $table->text('catatan')->nullable();
            $table->boolean('reminder_sent')->default(false);
            $table->timestamps();
        });

        Schema::create('growth_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('baby_id')->constrained()->cascadeOnDelete();
            $table->date('tgl_ukur');
            $table->decimal('berat_badan', 5, 2)->nullable();
            $table->decimal('tinggi_badan', 5, 2)->nullable();
            $table->decimal('lingkar_kepala', 5, 2)->nullable();
            $table->enum('status_gizi', ['baik', 'kurang', 'buruk', 'lebih'])->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('growth_records');
        Schema::dropIfExists('immunizations');
    }
};

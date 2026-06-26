<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pregnancies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained()->cascadeOnDelete();
            $table->date('hpht');
            $table->date('hpl');
            $table->string('gpa', 10)->nullable(); // G2P1A0
            $table->enum('risiko', ['rendah', 'sedang', 'tinggi'])->default('rendah');
            $table->enum('status', ['aktif', 'selesai', 'keguguran'])->default('aktif');
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['patient_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pregnancies');
    }
};
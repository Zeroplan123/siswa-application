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
        Schema::create('table_student', function (Blueprint $table) {
            $table->id();
            $table->string('nis', 6);
            $table->string('nama');
            $table->string('kelas');
            $table->Enum('jenis_kelamin', ["Laki-laki", "Perempuan"]);
            $table->Enum('status', ['aktif', 'tidak_aktif'])->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_student');
    }
};

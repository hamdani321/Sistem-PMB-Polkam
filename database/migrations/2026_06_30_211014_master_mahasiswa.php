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
        Schema::create('master_mahasiswa', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->integer('master_program_studi_id');
            $table->integer('master_semester_id');
            $table->integer('master_kelas_id');
            $table->string("nama");
            $table->string("email");
            $table->string("nim");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_mahasiswa');
    }
};

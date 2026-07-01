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
        Schema::create('master_program_studi', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->integer('master_dosen_id')->comment("Kaprodinya");
            $table->string("kode_prodi");
            $table->string("nama");
            $table->string("singkatan");
            $table->enum('jenjang', ["DII", "DIII", "DIV"]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_program_studi');
    }
};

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
        Schema::create('antrians', function (Blueprint $table) {
        $table->id();
        $table->string('nomor_antrian');
        $table->enum('status', ['waiting', 'serving', 'done'])->default('waiting');
        $table->integer('estimasi')->default(5);
        $table->timestamp('waktu_mulai')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antrians');
    }
};

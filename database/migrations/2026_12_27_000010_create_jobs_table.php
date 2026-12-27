<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel "jobs" dipakai untuk lowongan kerja (model JobVacancy).
     * Tabel antrean Laravel memakai nama "queue_jobs".
     */
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('perusahaan');
            $table->string('lokasi');
            $table->string('jenis')->index();
            $table->longText('deskripsi');
            $table->date('batas_lamaran')->index();
            $table->string('tautan_lamar')->nullable();
            $table->string('logo')->nullable();
            $table->boolean('status_aktif')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};

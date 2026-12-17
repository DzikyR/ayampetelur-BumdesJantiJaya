<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan', function (Blueprint $t) {
            $t->string('kunci')->primary();
            $t->text('nilai')->nullable();
            $t->timestamps();
        });

        Schema::create('kandang', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->unsignedInteger('populasi')->default(0);
            $t->string('status')->default('');
            $t->string('kolam')->nullable();
            $t->string('catatan')->nullable();
            $t->unsignedSmallInteger('urutan')->default(0);
            $t->timestamps();
        });

        Schema::create('tahapan', function (Blueprint $t) {
            $t->id();
            $t->string('grup');
            $t->string('judul');
            $t->string('label')->nullable();
            $t->text('isi');
            $t->unsignedSmallInteger('urutan')->default(0);
            $t->timestamps();
        });

        Schema::create('faq', function (Blueprint $t) {
            $t->id();
            $t->string('kategori')->default('umum');
            $t->string('pertanyaan');
            $t->text('jawaban');
            $t->boolean('aktif')->default(true);
            $t->unsignedSmallInteger('urutan')->default(0);
            $t->timestamps();
        });

        Schema::create('foto', function (Blueprint $t) {
            $t->id();
            $t->string('bagian');
            $t->string('file');
            $t->string('keterangan')->nullable();
            $t->unsignedInteger('lebar')->default(800);
            $t->unsignedInteger('tinggi')->default(600);
            $t->unsignedInteger('ukuran_kb')->default(0);
            $t->unsignedSmallInteger('urutan')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['foto', 'faq', 'tahapan', 'kandang', 'pengaturan'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};

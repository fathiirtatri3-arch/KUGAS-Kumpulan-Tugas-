<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->string('mata_pelajaran')->after('nama_tugas')->nullable();
            $table->text('deskripsi')->after('mata_pelajaran')->nullable();
            $table->enum('prioritas', ['rendah', 'sedang', 'tinggi'])->after('deskripsi')->default('sedang');
            $table->string('kategori')->after('prioritas')->nullable();
            $table->string('lampiran')->after('kategori')->nullable(); // untuk menyimpan path file
        });
    }

    public function down()
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['mata_pelajaran', 'deskripsi', 'prioritas', 'kategori', 'lampiran']);
        });
    }
};
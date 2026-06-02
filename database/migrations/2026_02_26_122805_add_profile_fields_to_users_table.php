<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('photo')->nullable()->after('email');
            $table->text('bio')->nullable()->after('photo');
            $table->string('phone')->nullable()->after('bio');
            $table->string('nim')->nullable()->after('phone');
            $table->string('jurusan')->nullable()->after('nim');
            $table->string('angkatan')->nullable()->after('jurusan');
            $table->date('tanggal_lahir')->nullable()->after('angkatan');
            $table->text('alamat')->nullable()->after('tanggal_lahir');
            $table->string('social_instagram')->nullable()->after('alamat');
            $table->string('social_github')->nullable()->after('social_instagram');
            $table->string('social_linkedin')->nullable()->after('social_github');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'photo',
                'bio',
                'phone',
                'nim',
                'jurusan',
                'angkatan',
                'tanggal_lahir',
                'alamat',
                'social_instagram',
                'social_github',
                'social_linkedin'
            ]);
        });
    }
};
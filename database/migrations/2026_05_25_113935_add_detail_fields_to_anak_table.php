<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anak', function (Blueprint $table) {
            $table->string('nik_anak')->nullable()->after('user_id');
            $table->string('nama_ibu')->nullable()->after('jenis_kelamin');
            $table->string('wilayah')->nullable()->after('alamat');
        });
    }

    public function down(): void
    {
        Schema::table('anak', function (Blueprint $table) {
            $table->dropColumn(['nik_anak', 'nama_ibu', 'wilayah']);
        });
    }
};
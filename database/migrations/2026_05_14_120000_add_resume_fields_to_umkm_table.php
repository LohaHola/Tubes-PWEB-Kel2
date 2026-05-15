<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('umkm', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('id');
            $table->string('tagline')->nullable()->after('nama');
            $table->text('visi')->nullable()->after('deskripsi');
            $table->text('misi')->nullable()->after('visi');
            $table->text('layanan')->nullable()->after('misi');
            $table->text('pencapaian')->nullable()->after('layanan');
        });
    }

    public function down(): void
    {
        Schema::table('umkm', function (Blueprint $table) {
            $table->dropColumn(['slug', 'tagline', 'visi', 'misi', 'layanan', 'pencapaian']);
        });
    }
};

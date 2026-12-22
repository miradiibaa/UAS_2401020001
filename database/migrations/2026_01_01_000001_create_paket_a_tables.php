<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('pemohon');
        });

        Schema::create('ruangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();
            $table->string('nama');
            $table->timestamps();
        });

        Schema::create('permintaans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('ruang_id')->constrained('ruangs');
            $table->string('catatan', 200);
            $table->string('status', 20)->default('menunggu');
            $table->string('catatan_admin', 200)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaans');
        Schema::dropIfExists('ruangs');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('role'));
    }
};

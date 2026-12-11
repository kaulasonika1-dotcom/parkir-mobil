<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parkirs', function (Blueprint $table) {
            $table->id();
            $table->string('plat', 15)->index();
            $table->string('jenis', 10);
            $table->string('pemilik', 60);
            $table->boolean('member')->default(false);
            $table->string('slot', 4);
            $table->dateTime('masuk_at');
            $table->dateTime('keluar_at')->nullable();
            $table->unsignedInteger('durasi_jam')->default(0);
            $table->unsignedInteger('biaya')->default(0);
            $table->unsignedInteger('diskon')->default(0);
            $table->unsignedInteger('denda')->default(0);
            $table->unsignedInteger('total')->default(0);
            $table->string('status', 10)->default('parkir'); // parkir | selesai
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parkirs');
    }
};

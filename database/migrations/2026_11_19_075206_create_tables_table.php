<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cafe_id')->constrained()->cascadeOnDelete();
            $table->string('nomor_meja');
            $table->string('qr_token', 64)->unique();
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->unique(['cafe_id', 'nomor_meja']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tables');
    }
};
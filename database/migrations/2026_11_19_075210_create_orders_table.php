<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cafe_id')->constrained()->cascadeOnDelete();
            $table->foreignId('table_id')->nullable()->constrained()->nullOnDelete();
            $table->string('kode_order')->unique();
            $table->string('nama_customer');
            $table->string('status')->default('pending');
            $table->unsignedInteger('subtotal')->default(0);
            $table->unsignedInteger('pajak')->default(0);
            $table->unsignedInteger('service')->default(0);
            $table->unsignedInteger('total')->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['cafe_id', 'status']);
            $table->index(['cafe_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('concert_id')->constrained('concerts')->cascadeOnDelete();
            $table->string('name'); // Reguler, VIP, VVIP
            $table->unsignedBigInteger('price');
            $table->unsignedInteger('total_quota');
            $table->unsignedInteger('available_quota');
            $table->timestamps();

            $table->unique(['concert_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_categories');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained(); // Ini harus ada
        $table->foreignId('item_id')->constrained(); // Ini harus ada
        $table->enum('type', ['borrow', 'return']);  // Pastikan pilihannya sesuai
        $table->integer('quantity');
        $table->date('transaction_date')->nullable();          // Pastikan kolom ini ada
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

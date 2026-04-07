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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('variant_id')
                ->constrained('variants')
                ->cascadeOnDelete();
            $table->enum('from', ['stock_in', 'main_branch', 'lbb', 'elsal']);
            $table->enum('to', ['sold', 'main_branch', 'lbb', 'elsal']);
            $table->enum('movement_type', ['sale', 'transfer', 'adjustment']);
            $table->integer('quantity');
            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
}; 

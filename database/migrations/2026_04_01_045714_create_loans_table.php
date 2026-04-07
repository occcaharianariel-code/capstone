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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();
                
            $table->decimal('amount', 10, 2);
            $table->enum('loan_type', ['sss', 'pag-ibig']);
            $table->decimal('monthly_payment', 10, 2);
            $table->decimal('term', 10, 2);
            $table->decimal('remaining_term', 10, 2);
            $table->decimal('balance', 10, 2);          
            $table->enum('status', ['unpaid', 'paid'])->default('unpaid');
            $table->foreignId('user_id')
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
        Schema::dropIfExists('loans');
    }
};

<?php

// database/migrations/YYYY_MM_DD_HHMMSS_create_transactions_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            // Link transaction to a user and a specific budget
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('budget_id')->constrained()->onDelete('cascade');

            // Use an ENUM to define the type of transaction
            $table->enum('type', ['deposit', 'withdraw']);
            $table->integer('amount'); // Always a positive value, in cents
            $table->string('description')->nullable();
            $table->timestamp('transaction_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

<?php

// database/migrations/YYYY_MM_DD_HHMMSS_create_budgets_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            // This links the budget to a user.
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Corresponds to "Budgeting Name"
            $table->integer('saving_goal'); // In cents to avoid float issues
            $table->integer('monthly_deposit'); // In cents
            $table->date('duration'); // Or maybe 'end_date' is a better name
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budgets');
    }
};

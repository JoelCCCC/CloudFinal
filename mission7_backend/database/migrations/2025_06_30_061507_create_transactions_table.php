<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('budget_id')->nullable()->constrained()->onDelete('set null');
        $table->enum('type', ['deposit', 'withdrawal']);
        $table->decimal('amount', 10, 2);
        $table->text('description')->nullable();
        $table->timestamp('transaction_date');
        $table->timestamps();
    });
}
};

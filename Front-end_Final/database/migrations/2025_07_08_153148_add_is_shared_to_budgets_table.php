<?php

// in database/migrations/..._add_is_shared_to_budgets_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('budgets', function (Blueprint $table) {
            // This column will be true (1) if shared, false (0) if not.
            $table->boolean('is_shared')->default(false)->after('monthly_deposit');
        });
    }

    public function down(): void
    {
        Schema::table('budgets', function (Blueprint $table) {
            $table->dropColumn('is_shared');
        });
    }
};

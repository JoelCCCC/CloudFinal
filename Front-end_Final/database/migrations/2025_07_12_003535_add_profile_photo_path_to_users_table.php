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
        Schema::table('users', function (Blueprint $table) {
            // Add the new column to store the file path of the photo.
            // It's nullable because not every user will have a profile photo.
            // The path can be long, so 2048 characters is a safe limit.
            $table->string('profile_photo_path', 2048)->nullable()->after('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // This makes the migration reversible, which is good practice.
            $table->dropColumn('profile_photo_path');
        });
    }
};
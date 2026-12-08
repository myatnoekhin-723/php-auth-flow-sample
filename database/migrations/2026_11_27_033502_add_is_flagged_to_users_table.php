<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Runs on "php artisan migrate": adds is_flagged, existing and new users start as false.
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_flagged')->default(false)->after('role');
        });
    }

    // Runs on "php artisan migrate:rollback": undoes up().
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_flagged');
        });
    }
};

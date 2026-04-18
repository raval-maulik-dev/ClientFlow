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
        Schema::table('plans', function (Blueprint $table) {
            $table->unsignedInteger('max_users')->nullable()->default(null)->change();
            $table->unsignedInteger('max_customers')->nullable()->after('max_users');
        });
    }

    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn('max_customers');
            $table->unsignedInteger('max_users')->nullable(false)->default(1)->change();
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table): void {
            if (! Schema::hasColumn('tenants', 'business_type')) {
                $table->string('business_type')->nullable()->after('email');
            }
            if (! Schema::hasColumn('tenants', 'business_phone')) {
                $table->string('business_phone')->nullable()->after('business_type');
            }
            if (! Schema::hasColumn('tenants', 'business_address')) {
                $table->text('business_address')->nullable()->after('business_phone');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table): void {
            $table->dropColumn(['business_type', 'business_phone', 'business_address']);
        });
    }
};

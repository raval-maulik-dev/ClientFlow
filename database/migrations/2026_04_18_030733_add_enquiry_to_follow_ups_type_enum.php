<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE follow_ups MODIFY COLUMN type ENUM('call','email','whatsapp','meeting','other','enquiry') NOT NULL DEFAULT 'call'");
        }
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE follow_ups MODIFY COLUMN type ENUM('call','email','whatsapp','meeting','other') NOT NULL DEFAULT 'call'");
        }
    }
};

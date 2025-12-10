<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add project_expense to the type ENUM
        DB::statement("
            ALTER TABLE payments 
            MODIFY type ENUM('received', 'outstanding', 'project_expense') 
            NOT NULL
        ");
    }

    public function down(): void
    {
        // Revert back to original ENUM
        DB::statement("
            ALTER TABLE payments 
            MODIFY type ENUM('received', 'outstanding') 
            NOT NULL
        ");
    }
};

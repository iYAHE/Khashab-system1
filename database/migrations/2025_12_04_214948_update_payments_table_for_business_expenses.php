<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {

            // Allow null project_id (for business expenses)
            $table->foreignId('project_id')->nullable()->change();

            // Add general payment type
            $table->enum('category', ['project_payment', 'business_expense'])
                ->default('project_payment')
                ->after('project_id');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->enum('category', ['project_payment'])->default('project_payment')->change();
        });
    }
};

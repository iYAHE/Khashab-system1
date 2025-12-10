<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->after('id');
            $table->string('name')->nullable()->after('customer_id');
            $table->string('status')->default('lead')->after('name');
            $table->date('expected_delivery_date')->nullable()->after('status');
            $table->string('channel')->nullable()->after('expected_delivery_date');
            $table->decimal('estimated_budget', 12, 2)->nullable()->after('channel');
            $table->text('requirements')->nullable()->after('estimated_budget');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'customer_id',
                'name',
                'status',
                'expected_delivery_date',
                'channel',
                'estimated_budget',
                'requirements'
            ]);
        });
    }
};

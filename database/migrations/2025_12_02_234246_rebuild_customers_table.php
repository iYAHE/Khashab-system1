<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {

            if (!Schema::hasColumn('customers', 'name')) {
                $table->string('name')->nullable()->after('id');
            }

            if (!Schema::hasColumn('customers', 'phone')) {
                $table->string('phone')->nullable()->after('name');
            }

            if (!Schema::hasColumn('customers', 'phone_alt')) {
                $table->string('phone_alt')->nullable()->after('phone');
            }

            if (!Schema::hasColumn('customers', 'email')) {
                $table->string('email')->nullable()->after('phone_alt');
            }

            if (!Schema::hasColumn('customers', 'city')) {
                $table->string('city')->nullable()->after('email');
            }

            if (!Schema::hasColumn('customers', 'area')) {
                $table->string('area')->nullable()->after('city');
            }

            if (!Schema::hasColumn('customers', 'address')) {
                $table->string('address')->nullable()->after('area');
            }

            if (!Schema::hasColumn('customers', 'source')) {
                $table->string('source')->nullable()->after('address');
            }

            if (!Schema::hasColumn('customers', 'notes')) {
                $table->text('notes')->nullable()->after('source');
            }
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn([
                'name',
                'phone',
                'phone_alt',
                'email',
                'city',
                'area',
                'address',
                'source',
                'notes'
            ]);
        });
    }
};

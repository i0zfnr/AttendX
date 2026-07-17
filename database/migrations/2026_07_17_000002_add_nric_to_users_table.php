<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'nric')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('nric', 50)->nullable()->unique()->after('email');
                $table->index('nric');
            });
        }

        DB::table('users')
            ->where('email', 'hafizul@admin.attendx.local')
            ->whereNull('nric')
            ->update(['nric' => '900305015555']);
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'nric')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->dropIndex(['nric']);
                $table->dropUnique(['nric']);
                $table->dropColumn('nric');
            });
        }
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('jobs') && !Schema::hasColumn('jobs', 'deleted_at')) {
            Schema::table('jobs', function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        if (Schema::hasTable('applications') && !Schema::hasColumn('applications', 'deleted_at')) {
            Schema::table('applications', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('jobs') && Schema::hasColumn('jobs', 'deleted_at')) {
            Schema::table('jobs', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }

        if (Schema::hasTable('applications') && Schema::hasColumn('applications', 'deleted_at')) {
            Schema::table('applications', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations: remove is_verified columns if they exist.
     */
    public function up(): void
    {
        if (Schema::hasTable('clubs')) {
            Schema::table('clubs', function (Blueprint $table) {
                if (Schema::hasColumn('clubs', 'is_verified')) {
                    $table->dropColumn('is_verified');
                }
            });
        }

        if (Schema::hasTable('institutions')) {
            Schema::table('institutions', function (Blueprint $table) {
                if (Schema::hasColumn('institutions', 'is_verified')) {
                    $table->dropColumn('is_verified');
                }
            });
        }
    }

    /**
     * Reverse the migrations: add back is_verified columns.
     */
    public function down(): void
    {
        if (Schema::hasTable('clubs')) {
            Schema::table('clubs', function (Blueprint $table) {
                if (!Schema::hasColumn('clubs', 'is_verified')) {
                    $table->boolean('is_verified')->default(false)->after('password');
                }
            });
        }

        if (Schema::hasTable('institutions')) {
            Schema::table('institutions', function (Blueprint $table) {
                if (!Schema::hasColumn('institutions', 'is_verified')) {
                    $table->boolean('is_verified')->default(false)->after('password');
                }
            });
        }
    }
};

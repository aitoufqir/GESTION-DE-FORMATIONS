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
        // This migration is intended for the framework's session table.
        // If the "sessions" table is used for domain data (training sessions),
        // it will not have the expected columns, so we safely no-op.
        if (!Schema::hasColumn('sessions', 'user_agent')) {
            return;
        }

        Schema::table('sessions', function (Blueprint $table) {
            if (!Schema::hasColumn('sessions', 'payload')) {
                $table->longText('payload')->after('user_agent');
            }
            if (!Schema::hasColumn('sessions', 'last_activity')) {
                $table->integer('last_activity')->index()->after('payload');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasColumn('sessions', 'user_agent')) {
            return;
        }

        Schema::table('sessions', function (Blueprint $table) {
            if (Schema::hasColumn('sessions', 'payload')) {
                $table->dropColumn('payload');
            }
            if (Schema::hasColumn('sessions', 'last_activity')) {
                $table->dropColumn('last_activity');
            }
        });
    }
};

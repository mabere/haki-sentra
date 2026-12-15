<?php

/**
 * @copyright Copyright (c) 2026 Ramli (ramli.baharuddin@gmail.com)
 * @license   All Rights Reserved
 */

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
        Schema::table('publications', function (Blueprint $table) {
            $table->index(['user_id', 'verification_status'], 'publications_user_status_idx');
        });

        Schema::table('intellectual_properties', function (Blueprint $table) {
            $table->index('grant_date', 'ipr_grant_date_idx');
            $table->index(['user_id', 'verification_status', 'djki_status'], 'ipr_user_status_djki_idx');
        });

        Schema::table('incentive_requests', function (Blueprint $table) {
            $table->index(['lecturer_id', 'status'], 'incentive_lecturer_status_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('publications', function (Blueprint $table) {
            $table->dropIndex('publications_user_status_idx');
        });

        Schema::table('intellectual_properties', function (Blueprint $table) {
            $table->dropIndex('ipr_grant_date_idx');
            $table->dropIndex('ipr_user_status_djki_idx');
        });

        Schema::table('incentive_requests', function (Blueprint $table) {
            $table->dropIndex('incentive_lecturer_status_idx');
        });
    }
};

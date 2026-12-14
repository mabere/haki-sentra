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
        Schema::table('information', function (Blueprint $table) {
            $table->index(['category', 'is_active', 'order'], 'information_cat_active_order_idx');
        });

        Schema::table('publications', function (Blueprint $table) {
            $table->index(['verification_status', 'publication_year'], 'publications_status_year_idx');
            $table->index(['verification_status', 'indexation'], 'publications_status_indexation_idx');
        });

        Schema::table('intellectual_properties', function (Blueprint $table) {
            $table->index(['verification_status', 'djki_status'], 'ipr_status_djki_idx');
            $table->index('application_date', 'ipr_application_date_idx');
        });

        Schema::table('verification_logs', function (Blueprint $table) {
            $table->index('created_at', 'verification_logs_created_at_idx');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('is_active', 'users_is_active_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('information', function (Blueprint $table) {
            $table->dropIndex('information_cat_active_order_idx');
        });

        Schema::table('publications', function (Blueprint $table) {
            $table->dropIndex('publications_status_year_idx');
            $table->dropIndex('publications_status_indexation_idx');
        });

        Schema::table('intellectual_properties', function (Blueprint $table) {
            $table->dropIndex('ipr_status_djki_idx');
            $table->dropIndex('ipr_application_date_idx');
        });

        Schema::table('verification_logs', function (Blueprint $table) {
            $table->dropIndex('verification_logs_created_at_idx');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_is_active_idx');
        });
    }
};

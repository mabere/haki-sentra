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
        Schema::create('community_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 1000);
            $table->string('scheme', 60)->default('mandiri');
            $table->unsignedSmallInteger('year');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('partner_name', 255)->nullable();
            $table->string('location', 255)->nullable();
            $table->string('funding_source', 150)->nullable();
            $table->unsignedBigInteger('funding_amount')->nullable();
            $table->text('summary')->nullable();
            $table->string('output_url', 500)->nullable();
            $table->string('sk_file', 500)->nullable();
            $table->string('report_file', 500)->nullable();
            $table->string('verification_status', 30)->default('pending');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('verification_note')->nullable();
            $table->timestamps();

            $table->index(['verification_status', 'year']);
            $table->index('scheme');
        });

        Schema::create('community_service_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('community_service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lecturer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('member_name', 255);
            $table->string('member_type', 30)->default('internal_lecturer');
            $table->string('role', 30)->default('anggota');
            $table->unsignedTinyInteger('member_order')->default(1);
            $table->string('affiliation', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('community_service_members');
        Schema::dropIfExists('community_services');
    }
};

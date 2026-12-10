<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 50)->unique();
            $table->string('name', 100);
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('role_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'role_id']);
        });

        $now = now();

        DB::table('roles')->insert([
            [
                'slug' => 'admin_lppm',
                'name' => 'Admin Sentra KI',
                'description' => 'Mengelola seluruh sistem, master data, pengguna, role, dan pengaturan aplikasi.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'pimpinan',
                'name' => 'Pimpinan / Kepala LPPM',
                'description' => 'Memantau capaian IKU, laporan rekapitulasi, dan kinerja publikasi serta HKI.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'verifikator',
                'name' => 'Verifikator LPPM',
                'description' => 'Memeriksa dan memvalidasi usulan publikasi ilmiah serta kekayaan intelektual.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'dosen',
                'name' => 'Dosen / Peneliti',
                'description' => 'Mengajukan publikasi ilmiah, kekayaan intelektual (HKI), dan klaim insentif.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // Backfill pivot table from existing users.role column
        $roleIdsBySlug = DB::table('roles')->pluck('id', 'slug');
        $users = DB::table('users')->select('id', 'role')->get();

        $pivotRows = [];
        foreach ($users as $user) {
            $roleId = $roleIdsBySlug[$user->role] ?? null;
            if ($roleId) {
                $pivotRows[] = [
                    'user_id' => $user->id,
                    'role_id' => $roleId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        if (!empty($pivotRows)) {
            DB::table('role_user')->insert($pivotRows);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_user');
        Schema::dropIfExists('roles');
    }
};

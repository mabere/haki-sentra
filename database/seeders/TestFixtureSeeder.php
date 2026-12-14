<?php

/**
 * @copyright Copyright (c) 2026 Ramli (ramli.baharuddin@gmail.com)
 * @license   All Rights Reserved
 */

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Faculty;
use App\Models\IncentiveScheme;
use App\Models\IntellectualProperty;
use App\Models\IprInventor;
use App\Models\Lecturer;
use App\Models\Publication;
use App\Models\PublicationAuthor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Isolated test-only fixture seeder. Never invoked by production DatabaseSeeder.
 */
class TestFixtureSeeder extends Seeder
{
    public function run(): void
    {
        $faculty = Faculty::firstOrCreate(
            ['code' => 'FT'],
            ['name' => 'Fakultas Teknik']
        );

        $department = Department::firstOrCreate(
            ['code' => 'TI'],
            [
                'faculty_id' => $faculty->id,
                'name' => 'Teknik Informatika',
            ]
        );

        $admin = User::firstOrCreate(
            ['email' => 'admin@kampus.ac.id'],
            [
                'name' => 'Admin LPPM',
                'password' => Hash::make('password'),
                'role' => 'admin_lppm',
                'is_active' => true,
            ]
        );
        $admin->syncRoles(['admin_lppm']);

        $verifikator = User::firstOrCreate(
            ['email' => 'verifikator@kampus.ac.id'],
            [
                'name' => 'Verifikator LPPM',
                'password' => Hash::make('password'),
                'role' => 'verifikator',
                'is_active' => true,
            ]
        );
        $verifikator->syncRoles(['verifikator']);

        $pimpinan = User::firstOrCreate(
            ['email' => 'pimpinan@kampus.ac.id'],
            [
                'name' => 'Kepala LPPM',
                'password' => Hash::make('password'),
                'role' => 'pimpinan',
                'is_active' => true,
            ]
        );
        $pimpinan->syncRoles(['pimpinan']);

        $dosenUser = User::firstOrCreate(
            ['email' => 'dosen@kampus.ac.id'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'dosen',
                'phone' => '081234567890',
                'is_active' => true,
            ]
        );
        $dosenUser->syncRoles(['dosen']);

        $dosenLecturer = Lecturer::firstOrCreate(
            ['user_id' => $dosenUser->id],
            [
                'department_id' => $department->id,
                'nidn' => '0012058501',
                'nip' => '198505122015041001',
                'front_title' => 'Dr.',
                'back_title' => 'M.Kom.',
                'academic_rank' => 'Lektor',
                'phone' => '081234567890',
            ]
        );

        $otherDosen = User::firstOrCreate(
            ['email' => 'dosen2@kampus.ac.id'],
            [
                'name' => 'Siti Rahmawati',
                'password' => Hash::make('password'),
                'role' => 'dosen',
                'is_active' => true,
            ]
        );
        $otherDosen->syncRoles(['dosen']);

        Lecturer::firstOrCreate(
            ['user_id' => $otherDosen->id],
            [
                'department_id' => $department->id,
                'nidn' => '0012058502',
                'academic_rank' => 'Asisten Ahli',
            ]
        );

        $pub1 = Publication::firstOrCreate(
            ['doi' => '10.1234/test.2026.001'],
            [
                'user_id' => $dosenUser->id,
                'title' => 'Implementasi Sistem Informasi Akademik Berbasis Web',
                'publication_type' => 'jurnal_nasional_sinta',
                'journal_name' => 'Jurnal Teknologi Informasi',
                'publication_year' => 2026,
                'indexation' => 'sinta',
                'sinta_grade' => 'S2',
                'citation_count' => 15,
                'verification_status' => 'pending',
            ]
        );

        PublicationAuthor::firstOrCreate(
            ['publication_id' => $pub1->id, 'author_order' => 1],
            [
                'lecturer_id' => $dosenLecturer->id,
                'author_name' => $dosenLecturer->full_name,
                'author_type' => 'internal_lecturer',
                'author_role' => 'first_author',
                'affiliation' => 'Universitas Panca Sakti Bekasi',
            ]
        );

        $ipr = IntellectualProperty::firstOrCreate(
            ['application_number' => 'EC00202600001'],
            [
                'user_id' => $dosenUser->id,
                'title' => 'Aplikasi Manajemen Sentra KI Universitas',
                'ipr_type' => 'hak_cipta',
                'sub_type' => 'Program Komputer',
                'application_date' => '2026-03-01',
                'registration_number' => '000492100',
                'djki_status' => 'diajukan',
                'rights_holder' => 'Universitas Panca Sakti Bekasi',
                'verification_status' => 'pending',
            ]
        );

        IprInventor::firstOrCreate(
            ['intellectual_property_id' => $ipr->id, 'inventor_order' => 1],
            [
                'lecturer_id' => $dosenLecturer->id,
                'inventor_name' => $dosenLecturer->full_name,
                'inventor_type' => 'internal_lecturer',
                'role' => 'inventor_utama',
                'contribution_percentage' => 100.00,
                'affiliation' => 'Universitas Panca Sakti Bekasi',
            ]
        );

        IncentiveScheme::firstOrCreate(
            ['name' => 'Insentif Jurnal SINTA 2'],
            [
                'category' => 'publication',
                'tier' => 'S2',
                'amount' => 2500000,
                'fiscal_year' => 2026,
                'is_active' => true,
            ]
        );

        $this->call(InformationSeeder::class);
    }
}

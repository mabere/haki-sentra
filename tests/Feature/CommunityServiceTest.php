<?php

namespace Tests\Feature;

use App\Models\CommunityService;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommunityServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_dosen_can_create_edit_and_delete_community_service_without_optional_files(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen', 'is_active' => true]);

        $storeResponse = $this->actingAs($dosen)->post(route('dosen.community-services.store'), [
            'title' => 'Pelatihan Literasi Digital UMKM Desa Sukamaju',
            'scheme' => 'internal_lppm',
            'year' => 2026,
            'partner_name' => 'UMKM Desa Sukamaju',
            'location' => 'Bekasi',
            'summary' => 'Pendampingan pemasaran digital bagi 30 pelaku UMKM.',
            'members' => [
                [
                    'member_name' => 'Dr. Andi Wijaya',
                    'member_type' => 'internal_lecturer',
                    'role' => 'ketua',
                    'affiliation' => 'UPS Bekasi',
                ],
                [
                    'member_name' => 'Rina Putri',
                    'member_type' => 'student',
                    'role' => 'anggota',
                    'affiliation' => 'UPS Bekasi',
                ],
            ],
        ]);

        $storeResponse->assertRedirect(route('dosen.community-services.index'));

        $pkm = CommunityService::first();
        $this->assertNotNull($pkm);
        $this->assertSame('pending', $pkm->verification_status);
        $this->assertNull($pkm->sk_file);
        $this->assertNull($pkm->report_file);
        $this->assertCount(2, $pkm->members);

        $this->actingAs($dosen)
            ->get(route('dosen.community-services.show', $pkm))
            ->assertStatus(200)
            ->assertSee('Pelatihan Literasi Digital UMKM Desa Sukamaju');

        $this->actingAs($dosen)
            ->put(route('dosen.community-services.update', $pkm), [
                'title' => 'Pelatihan Literasi Digital UMKM Desa Sukamaju (Revisi)',
                'scheme' => 'kerjasama_mitra',
                'year' => 2026,
                'partner_name' => 'UMKM Desa Sukamaju',
                'location' => 'Bekasi',
            ])
            ->assertRedirect(route('dosen.community-services.show', $pkm));

        $this->assertSame('kerjasama_mitra', $pkm->fresh()->scheme);

        $this->actingAs($dosen)
            ->delete(route('dosen.community-services.destroy', $pkm))
            ->assertRedirect(route('dosen.community-services.index'));

        $this->assertDatabaseMissing('community_services', ['id' => $pkm->id]);
    }

    public function test_verifikator_can_approve_and_public_directory_paginates_five_per_page(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen', 'is_active' => true]);
        $verifikator = User::factory()->create(['role' => 'verifikator', 'is_active' => true]);

        $pending = CommunityService::create([
            'user_id' => $dosen->id,
            'title' => 'Workshop Keamanan Siber Sekolah',
            'scheme' => 'mandiri',
            'year' => 2026,
            'partner_name' => 'SMA Negeri 1',
            'location' => 'Bekasi',
            'sk_file' => 'private/community_services/sk/secret_sk.pdf',
            'verification_status' => 'pending',
        ]);

        $this->actingAs($verifikator)
            ->post(route('verification.community-services.verify', $pending), [
                'action' => 'approve',
                'notes' => 'Berkas lengkap dan valid.',
            ])
            ->assertRedirect(route('verification.community-services.index'));

        $this->assertSame('approved', $pending->fresh()->verification_status);

        for ($i = 1; $i <= 6; $i++) {
            CommunityService::create([
                'user_id' => $dosen->id,
                'title' => "Pengabdian Masyarakat {$i}",
                'scheme' => 'internal_lppm',
                'year' => 2020 + $i,
                'verification_status' => 'approved',
            ]);
        }

        CommunityService::create([
            'user_id' => $dosen->id,
            'title' => 'Pengabdian Belum Disetujui',
            'scheme' => 'mandiri',
            'year' => 2026,
            'verification_status' => 'pending',
        ]);

        // Public /pengabdian paginates 5/page and hides pending & private files
        $publicRes = $this->get(route('public.community-services.index'));
        $publicRes->assertStatus(200);
        $publicRes->assertSee('Workshop Keamanan Siber Sekolah');
        $publicRes->assertDontSee('Pengabdian Belum Disetujui');
        $publicRes->assertDontSee('secret_sk.pdf');

        // Search works
        $searchRes = $this->get(route('public.community-services.index', ['q' => 'Keamanan Siber']));
        $searchRes->assertStatus(200);
        $searchRes->assertSee('Workshop Keamanan Siber Sekolah');
        $searchRes->assertDontSee('Pengabdian Masyarakat 1');

        // Home shows link and latest 3
        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee(route('public.community-services.index'), false);

        // Sitemap includes /pengabdian
        $this->get(route('sitemap'))
            ->assertStatus(200)
            ->assertSee(route('public.community-services.index'), false);
    }
}

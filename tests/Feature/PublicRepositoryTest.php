<?php

namespace Tests\Feature;

use App\Models\IntellectualProperty;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicRepositoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_displays_only_three_latest_approved_publications_and_iprs_with_links(): void
    {
        $user = User::factory()->create(['role' => 'dosen', 'is_active' => true]);

        for ($i = 1; $i <= 5; $i++) {
            Publication::create([
                'user_id' => $user->id,
                'title' => "Publikasi Approved {$i}",
                'publication_type' => 'journal_international',
                'journal_name' => 'Jurnal Uji',
                'publication_year' => 2020 + $i,
                'indexation' => 'scopus',
                'verification_status' => 'approved',
            ]);

            IntellectualProperty::create([
                'user_id' => $user->id,
                'title' => "Karya KI Approved {$i}",
                'ipr_type' => 'hak_cipta',
                'djki_status' => 'granted',
                'grant_date' => sprintf('%04d-06-01', 2020 + $i),
                'verification_status' => 'approved',
            ]);
        }

        Publication::create([
            'user_id' => $user->id,
            'title' => 'Publikasi Pending Rahasia',
            'publication_type' => 'journal_national',
            'journal_name' => 'Jurnal Uji',
            'publication_year' => 2026,
            'verification_status' => 'pending',
        ]);

        IntellectualProperty::create([
            'user_id' => $user->id,
            'title' => 'Karya KI Pending Rahasia',
            'ipr_type' => 'paten',
            'djki_status' => 'draft',
            'verification_status' => 'pending',
        ]);

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee(route('public.publications.index'), false);
        $response->assertSee(route('public.ipr.index'), false);

        // Latest 3 (years 2025, 2024, 2023) visible; older ones and pending hidden
        $response->assertSee('Publikasi Approved 5');
        $response->assertSee('Publikasi Approved 4');
        $response->assertSee('Publikasi Approved 3');
        $response->assertDontSee('Publikasi Approved 1');
        $response->assertDontSee('Publikasi Pending Rahasia');

        $response->assertSee('Karya KI Approved 5');
        $response->assertSee('Karya KI Approved 4');
        $response->assertSee('Karya KI Approved 3');
        $response->assertDontSee('Karya KI Approved 1');
        $response->assertDontSee('Karya KI Pending Rahasia');
    }

    public function test_public_publications_page_paginates_five_per_page_and_supports_search_and_filters(): void
    {
        $user = User::factory()->create(['role' => 'dosen', 'is_active' => true]);

        for ($i = 1; $i <= 7; $i++) {
            Publication::create([
                'user_id' => $user->id,
                'title' => "Artikel Riset {$i}",
                'publication_type' => 'journal_international',
                'journal_name' => $i === 2 ? 'IEEE Quantum Journal' : 'Jurnal Umum',
                'publication_year' => 2020 + $i,
                'indexation' => $i === 2 ? 'scopus' : 'sinta',
                'file_path' => 'private/secret_article_' . $i . '.pdf',
                'verification_status' => 'approved',
            ]);
        }

        Publication::create([
            'user_id' => $user->id,
            'title' => 'Artikel Belum Disetujui',
            'publication_type' => 'journal_national',
            'journal_name' => 'Jurnal Uji',
            'publication_year' => 2026,
            'verification_status' => 'pending',
        ]);

        // Page 1 shows 5 items, hides page 2 items, hides pending, hides private file path
        $page1 = $this->get(route('public.publications.index'));
        $page1->assertStatus(200);
        $page1->assertSee('Artikel Riset 7');
        $page1->assertSee('Artikel Riset 3');
        $page1->assertDontSee('Artikel Riset 2');
        $page1->assertDontSee('Artikel Belum Disetujui');
        $page1->assertDontSee('secret_article_7.pdf');

        // Page 2 shows remaining 2 items
        $page2 = $this->get(route('public.publications.index', ['page' => 2]));
        $page2->assertStatus(200);
        $page2->assertSee('Artikel Riset 2');
        $page2->assertSee('Artikel Riset 1');

        // Search & filter
        $filtered = $this->get(route('public.publications.index', [
            'q' => 'Quantum',
            'indexation' => 'scopus',
        ]));
        $filtered->assertStatus(200);
        $filtered->assertSee('Artikel Riset 2');
        $filtered->assertDontSee('Artikel Riset 7');
    }

    public function test_public_ipr_page_paginates_five_per_page_and_supports_search_and_filters(): void
    {
        $user = User::factory()->create(['role' => 'dosen', 'is_active' => true]);

        for ($i = 1; $i <= 6; $i++) {
            IntellectualProperty::create([
                'user_id' => $user->id,
                'title' => $i === 1 ? 'Sistem Sensor IoT Cerdas' : "Inovasi Kampus {$i}",
                'ipr_type' => $i === 1 ? 'paten' : 'hak_cipta',
                'registration_number' => "REG-000{$i}",
                'djki_status' => $i === 1 ? 'granted' : 'pemeriksaan',
                'grant_date' => sprintf('%04d-05-01', 2020 + $i),
                'certificate_file' => 'private/secret_cert_' . $i . '.pdf',
                'verification_status' => 'approved',
            ]);
        }

        IntellectualProperty::create([
            'user_id' => $user->id,
            'title' => 'KI Ditolak Internal',
            'ipr_type' => 'merek',
            'djki_status' => 'ditolak',
            'verification_status' => 'rejected',
        ]);

        // Page 1 shows 5 items
        $page1 = $this->get(route('public.ipr.index'));
        $page1->assertStatus(200);
        $page1->assertSee('Inovasi Kampus 6');
        $page1->assertSee('Inovasi Kampus 2');
        $page1->assertDontSee('Sistem Sensor IoT Cerdas');
        $page1->assertDontSee('KI Ditolak Internal');
        $page1->assertDontSee('secret_cert_6.pdf');

        // Search & filter by type and status
        $filtered = $this->get(route('public.ipr.index', [
            'q' => 'Sensor IoT',
            'type' => 'paten',
            'djki_status' => 'granted',
        ]));
        $filtered->assertStatus(200);
        $filtered->assertSee('Sistem Sensor IoT Cerdas');
        $filtered->assertDontSee('Inovasi Kampus 6');
    }

    public function test_sitemap_includes_public_publications_and_ipr_directories(): void
    {
        $response = $this->get(route('sitemap'));

        $response->assertStatus(200);
        $response->assertSee(route('public.publications.index'), false);
        $response->assertSee(route('public.ipr.index'), false);
    }
}

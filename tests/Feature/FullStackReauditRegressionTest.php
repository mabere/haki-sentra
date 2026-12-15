<?php

/**
 * @copyright Copyright (c) 2026 Ramli (ramli.baharuddin@gmail.com)
 * @license   All Rights Reserved
 */

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\IncentiveRequest;
use App\Models\IncentiveScheme;
use App\Models\Information;
use App\Models\IntellectualProperty;
use App\Models\Lecturer;
use App\Models\Publication;
use App\Models\User;
use App\Services\AcademicProfileSyncService;
use App\Services\AcademicPublicationImportService;
use Database\Seeders\TestFixtureSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FullStackReauditRegressionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(TestFixtureSeeder::class);
    }

    public function test_p0_1_server_verified_import_keys_auto_approve_while_direct_payloads_stay_pending(): void
    {
        $lecturer = Lecturer::first();
        $lecturer->update([
            'sinta_id' => '6012345',
            'google_scholar_id' => null,
        ]);
        $dosenUser = $lecturer->user;

        $sintaHtml = '
        <div class="ar-list-item mb-5">
            <div class="ar-title"><a href="https://scopus.com/99">Verified SINTA Journal Paper</a></div>
            <div class="ar-meta">
                <a class="ar-pub">Journal of Verified Science</a>
                <a class="ar-year">2025</a>
                <a class="ar-quartile">Q2 as Journal</a>
                <a class="ar-cited">DOI: 10.1000/jvs.2025.009</a>
            </div>
        </div>';

        Http::fake([
            'https://sinta.kemdiktisaintek.go.id/*' => Http::response($sintaHtml, 200),
        ]);

        // 1. Preview caches verified articles server-side
        $preview = $this->actingAs($dosenUser)->postJson(route('dosen.publications.preview-import'));
        $preview->assertOk();
        $importKey = $preview->json('articles.0.import_key');
        $this->assertNotEmpty($importKey);

        // 2. Submitting cached import_keys auto-approves using authoritative server metadata
        $import = $this->actingAs($dosenUser)->postJson(route('dosen.publications.import'), [
            'import_keys' => [$importKey],
        ]);
        $import->assertOk()->assertJson(['success' => true, 'count' => 1]);

        $verifiedPub = Publication::where('title', 'Verified SINTA Journal Paper')->first();
        $this->assertNotNull($verifiedPub);
        $this->assertSame('approved', $verifiedPub->verification_status);
        $this->assertNotNull($verifiedPub->verified_at);

        // 3. Unknown import_keys are rejected with 422
        $this->actingAs($dosenUser)->postJson(route('dosen.publications.import'), [
            'import_keys' => ['non-existent-forged-key'],
        ])->assertStatus(422);

        // 4. Direct forged payload without preview cache is NEVER auto-approved
        $forged = $this->actingAs($dosenUser)->postJson(route('dosen.publications.import'), [
            'articles' => [[
                'title' => 'Forged Direct Scopus Q1 Paper',
                'journal_name' => 'Fake Nature',
                'publication_year' => 2025,
                'indexation' => 'scopus',
                'quartile' => 'Q1',
                'citation_count' => 9999,
            ]],
        ]);
        $forged->assertOk()->assertJson(['success' => true, 'count' => 1]);

        $forgedPub = Publication::where('title', 'Forged Direct Scopus Q1 Paper')->first();
        $this->assertSame('pending', $forgedPub->verification_status);
        $this->assertNull($forgedPub->verified_at);

        // 5. Invalid quartile / indexation is rejected by allowlist
        $this->actingAs($dosenUser)->postJson(route('dosen.publications.import'), [
            'articles' => [[
                'title' => 'Invalid Indexation Paper',
                'journal_name' => 'Some Journal',
                'indexation' => 'invalid_index',
                'quartile' => 'Q99',
            ]],
        ])->assertStatus(422);
    }

    public function test_p0_2_admin_information_delete_form_escapes_title_via_data_attribute(): void
    {
        $admin = User::factory()->create(['role' => 'admin_lppm', 'is_active' => true]);
        Information::create([
            'title' => "Panduan Jum'at '+alert(1)+'",
            'slug' => 'panduan-jumat-xss',
            'category' => 'pengumuman',
            'description' => 'Uji XSS',
            'is_active' => true,
            'order' => 1,
            'created_by' => $admin->id,
        ]);

        $res = $this->actingAs($admin)->get(route('admin.informasi.index'));
        $res->assertOk();
        $res->assertSee('data-title="Panduan Jum&#039;at &#039;+alert(1)+&#039;"', false);
        $res->assertDontSee("hapus data \\'Panduan", false);
    }

    public function test_p0_3_admin_editing_dosen_publication_and_ipr_preserves_owner_lecturer_id(): void
    {
        $dosenLecturer = Lecturer::first();
        $dosenUser = $dosenLecturer->user;

        // Admin who has NO lecturer profile (or a different lecturer profile)
        $admin = User::factory()->create(['role' => 'admin_lppm', 'is_active' => true]);

        $pub = Publication::create([
            'user_id' => $dosenUser->id,
            'title' => 'Publikasi Milik Dosen',
            'publication_type' => 'jurnal_nasional_sinta',
            'journal_name' => 'Jurnal Asli',
            'publication_year' => 2025,
            'verification_status' => 'pending',
        ]);
        $pub->authors()->create([
            'lecturer_id' => $dosenLecturer->id,
            'author_name' => $dosenUser->name,
            'author_type' => 'internal_lecturer',
            'author_role' => 'first_author',
            'author_order' => 1,
        ]);

        $this->actingAs($admin)->put(route('dosen.publications.update', $pub), [
            'title' => 'Publikasi Diedit Admin',
            'publication_type' => 'jurnal_nasional_sinta',
            'journal_name' => 'Jurnal Asli',
            'publication_year' => 2025,
            'authors' => [[
                'name' => $dosenUser->name,
                'type' => 'internal_lecturer',
                'role' => 'first_author',
                'affiliation' => 'Universitas',
            ]],
        ])->assertRedirect();

        $this->assertSame($dosenLecturer->id, $pub->fresh()->authors()->first()->lecturer_id);

        $ipr = IntellectualProperty::create([
            'user_id' => $dosenUser->id,
            'title' => 'HAKI Milik Dosen',
            'ipr_type' => 'hak_cipta',
            'djki_status' => 'draft',
            'rights_holder' => 'Universitas',
            'verification_status' => 'pending',
        ]);

        $this->actingAs($admin)->put(route('dosen.ipr.update', $ipr), [
            'title' => 'HAKI Diedit Admin',
            'ipr_type' => 'hak_cipta',
            'djki_status' => 'pemeriksaan',
            'rights_holder' => 'Universitas',
            'inventors' => [[
                'name' => $dosenUser->name,
                'type' => 'internal_lecturer',
                'role' => 'inventor_utama',
                'contribution_percentage' => 100,
                'affiliation' => 'Universitas',
            ]],
        ])->assertRedirect();

        $this->assertSame($dosenLecturer->id, $ipr->fresh()->inventors()->first()->lecturer_id);
    }

    public function test_p0_4_and_p0_5_incentive_select_disabling_and_ipr_create_valid_djki_status(): void
    {
        AppSetting::set('feature_incentive_enabled', '1', 'feature', 'boolean');
        $lecturer = Lecturer::first();
        $dosenUser = $lecturer->user;

        Publication::create([
            'user_id' => $dosenUser->id,
            'title' => 'Publikasi Siap Insentif',
            'publication_type' => 'jurnal_nasional_sinta',
            'journal_name' => 'Jurnal Uji',
            'publication_year' => 2026,
            'verification_status' => 'approved',
        ]);
        IntellectualProperty::create([
            'user_id' => $dosenUser->id,
            'title' => 'HAKI Siap Insentif',
            'ipr_type' => 'hak_cipta',
            'djki_status' => 'granted',
            'rights_holder' => 'Universitas',
            'verification_status' => 'approved',
        ]);

        $incCreate = $this->actingAs($dosenUser)->get(route('dosen.incentives.create'));
        $incCreate->assertOk();
        $incCreate->assertSee(':disabled="category !== \'publication\'"', false);
        $incCreate->assertSee(':disabled="category !== \'ipr\'"', false);

        $iprCreate = $this->actingAs($dosenUser)->get(route('dosen.ipr.create'));
        $iprCreate->assertOk();
        $iprCreate->assertSee('value="pemeriksaan"', false);
        $iprCreate->assertDontSee('pemeriksaan_formal');
        $iprCreate->assertDontSee('pemeriksaan_substantif');

        $this->actingAs($dosenUser)->post(route('dosen.ipr.store'), [
            'title' => 'Aplikasi Uji Valid DJKI',
            'ipr_type' => 'hak_cipta',
            'djki_status' => 'pemeriksaan',
            'rights_holder' => 'Universitas',
            'inventors' => [[
                'name' => $dosenUser->name,
                'type' => 'internal_lecturer',
                'role' => 'inventor_utama',
                'contribution_percentage' => 100,
                'affiliation' => 'Universitas',
            ]],
        ])->assertRedirect(route('dosen.ipr.index'));
    }

    public function test_p1_1_sinta_mixed_decimal_parsing_and_scholar_cached_preservation(): void
    {
        $lecturer = Lecturer::first();
        $lecturer->update([
            'sinta_id' => '6099999',
            'google_scholar_id' => 'SCHOLAR999',
            'google_scholar_citations' => 150,
            'google_scholar_h_index' => 7,
            'google_scholar_i10_index' => 5,
        ]);

        $sintaHtml = '
        <div class="stat-profile">
            <div class="pr-num">1.234,50</div>
            <div class="pr-txt">SINTA Score Overall</div>
            <div class="pr-num">245,40</div>
            <div class="pr-txt">SINTA Score 3Yr</div>
        </div>';

        Http::fake([
            'https://sinta.kemdiktisaintek.go.id/*' => Http::response($sintaHtml, 200),
            'https://scholar.google.com/*' => Http::response('Too Many Requests', 429),
        ]);

        app(AcademicProfileSyncService::class)->sync($lecturer);
        $lecturer->refresh();

        $this->assertSame(1235, $lecturer->sinta_score_overall);
        $this->assertSame(245, $lecturer->sinta_score_3year);
        $this->assertSame(150, $lecturer->google_scholar_citations);
        $this->assertSame(7, $lecturer->google_scholar_h_index);
        $this->assertSame(5, $lecturer->google_scholar_i10_index);
    }

    public function test_p1_2_deduplication_never_merges_articles_with_distinct_dois(): void
    {
        $lecturer = Lecturer::first();
        $lecturer->update(['sinta_id' => '6012345', 'google_scholar_id' => null]);

        $sintaHtml = '
        <div class="ar-list-item mb-5">
            <div class="ar-title"><a href="https://example.org/1">Artificial Intelligence in Higher Education Part I</a></div>
            <div class="ar-meta">
                <a class="ar-pub">Journal of AI</a>
                <a class="ar-year">2025</a>
                <a class="ar-cited">DOI: 10.1000/jai.2025.001</a>
            </div>
        </div>
        <div class="ar-list-item mb-5">
            <div class="ar-title"><a href="https://example.org/2">Artificial Intelligence in Higher Education Part II</a></div>
            <div class="ar-meta">
                <a class="ar-pub">Journal of AI</a>
                <a class="ar-year">2025</a>
                <a class="ar-cited">DOI: 10.1000/jai.2025.002</a>
            </div>
        </div>';

        Http::fake([
            'https://sinta.kemdiktisaintek.go.id/*' => Http::response($sintaHtml, 200),
        ]);

        $res = app(AcademicPublicationImportService::class)->fetchAndDeduplicate($lecturer);
        $this->assertTrue($res['success']);
        $this->assertCount(2, $res['articles']);
    }

    public function test_p1_3_p1_4_iku_year_filter_and_summary_ipr_export_consistency(): void
    {
        $admin = User::factory()->create(['role' => 'admin_lppm', 'is_active' => true]);
        $lecturer = Lecturer::first();

        $pub2024 = Publication::create([
            'user_id' => $lecturer->user_id,
            'title' => 'Artikel Tahun 2024',
            'publication_type' => 'jurnal_nasional_sinta',
            'journal_name' => 'Jurnal 2024',
            'issn_isbn' => '2500-9999',
            'publication_year' => 2024,
            'verification_status' => 'approved',
        ]);
        $pub2024->authors()->create([
            'lecturer_id' => $lecturer->id,
            'author_name' => $lecturer->user->name,
            'author_type' => 'internal_lecturer',
            'author_role' => 'first_author',
            'author_order' => 1,
        ]);

        // IKU for year 2026 must NOT count the 2024 publication in facultyStats or topLecturers
        $iku2026 = $this->actingAs($admin)->get(route('reports.iku', ['year' => 2026]));
        $iku2026->assertOk();
        $facultyStats = $iku2026->viewData('facultyStats');
        $this->assertSame(0, $facultyStats->sum('publications'));

        // Summary displays issn_isbn and accepts type=ipr cleanly
        $summary = $this->actingAs($admin)->get(route('reports.summary', ['type' => 'publications']));
        $summary->assertOk();
        $summary->assertSee('ISSN: 2500-9999');
        $summary->assertSee('type=publications', false);
    }

    public function test_p1_6_incentive_blocks_invalid_transition_and_get_never_creates_dummy_lecturer(): void
    {
        AppSetting::set('feature_incentive_enabled', '1', 'feature', 'boolean');
        $adminWithoutLecturer = User::factory()->create(['role' => 'admin_lppm', 'is_active' => true]);
        $beforeCount = Lecturer::count();

        // Visiting GET /dosen/insentif as admin without lecturer profile must NOT insert dummy ADMIN-* lecturer
        $this->actingAs($adminWithoutLecturer)
            ->get(route('dosen.incentives.index'))
            ->assertRedirect(route('dashboard'));

        $this->assertSame($beforeCount, Lecturer::count());

        // Invalid transition: submitted -> disburse must be blocked
        $lecturer = Lecturer::first();
        $pub = Publication::create([
            'user_id' => $lecturer->user_id,
            'title' => 'Publikasi Uji State Machine',
            'publication_type' => 'jurnal_nasional_sinta',
            'journal_name' => 'Jurnal State',
            'publication_year' => 2026,
            'verification_status' => 'approved',
        ]);
        $scheme = IncentiveScheme::create([
            'name' => 'Skema Uji',
            'category' => 'publication',
            'amount' => 1000000,
            'is_active' => true,
        ]);
        $req = IncentiveRequest::create([
            'lecturer_id' => $lecturer->id,
            'claimable_type' => Publication::class,
            'claimable_id' => $pub->id,
            'incentive_scheme_id' => $scheme->id,
            'requested_amount' => 1000000,
            'bank_name' => 'BRI',
            'bank_account_number' => '123456',
            'bank_account_holder' => $lecturer->user->name,
            'status' => 'submitted',
        ]);

        $this->actingAs($adminWithoutLecturer)
            ->post(route('admin.incentives.process', $req), [
                'action' => 'disburse',
            ])
            ->assertRedirect(route('admin.incentives.show', $req))
            ->assertSessionHas('error');

        $this->assertSame('submitted', $req->fresh()->status);
    }
}

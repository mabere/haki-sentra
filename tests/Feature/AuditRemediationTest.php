<?php

/**
 * @copyright Copyright (c) 2026 Ramli (ramli.baharuddin@gmail.com)
 * @license   All Rights Reserved
 */

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\CommunityService;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\IncentiveRequest;
use App\Models\IncentiveScheme;
use App\Models\IntellectualProperty;
use App\Models\Lecturer;
use App\Models\Publication;
use App\Models\RevisionComment;
use App\Models\User;
use App\Services\AcademicProfileSyncService;
use App\Services\AcademicPublicationImportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuditRemediationTest extends TestCase
{
    use RefreshDatabase;

    private function createDosenWithLecturer(string $email = 'dosen1@panca-sakti.ac.id', string $nidn = '0011223344'): array
    {
        $faculty = Faculty::firstOrCreate(['code' => 'FT'], ['name' => 'Fakultas Teknik']);
        $department = Department::firstOrCreate(
            ['code' => 'TI'],
            ['faculty_id' => $faculty->id, 'name' => 'Teknik Informatika']
        );

        $user = User::factory()->create([
            'email' => $email,
            'role' => 'dosen',
            'is_active' => true,
        ]);

        $lecturer = Lecturer::create([
            'user_id' => $user->id,
            'department_id' => $department->id,
            'nidn' => $nidn,
            'academic_rank' => 'Lektor',
            'sinta_id' => '6012345',
            'google_scholar_id' => 'abc123XYZ',
        ]);

        return [$user, $lecturer];
    }

    public function test_verifikasi_pengabdian_routes_to_verification_queue_and_blocks_crud_mutations(): void
    {
        [$dosen] = $this->createDosenWithLecturer();
        $verifikator = User::factory()->create(['role' => 'verifikator', 'is_active' => true]);

        $pkm = CommunityService::create([
            'user_id' => $dosen->id,
            'title' => 'Pelatihan Digitalisasi UMKM',
            'scheme' => 'mandiri',
            'year' => 2026,
            'verification_status' => 'pending',
        ]);

        // Verifikator gets verification queue (with counts), not Dosen's own list
        $response = $this->actingAs($verifikator)->get(route('verification.community-services.index'));
        $response->assertStatus(200);
        $response->assertViewIs('verification.community_services_index');
        $response->assertSee('Pelatihan Digitalisasi UMKM');

        // Duplicate CRUD routes under /verifikasi/pengabdian must no longer exist
        $this->actingAs($verifikator)->delete("/verifikasi/pengabdian/{$pkm->id}")->assertStatus(404);
        $this->assertDatabaseHas('community_services', ['id' => $pkm->id]);
    }

    public function test_revision_comment_enforces_state_machine_financial_boundary_and_streamed_download(): void
    {
        Storage::fake('private');

        [$dosen, $lecturer] = $this->createDosenWithLecturer();
        [$otherDosen] = $this->createDosenWithLecturer('dosen2@panca-sakti.ac.id', '0099887766');
        $verifikator = User::factory()->create(['role' => 'verifikator', 'is_active' => true]);

        $approvedPub = Publication::create([
            'user_id' => $dosen->id,
            'title' => 'Approved Research Paper',
            'publication_type' => 'jurnal_nasional_sinta',
            'journal_name' => 'Jurnal Uji',
            'publication_year' => 2026,
            'verification_status' => 'approved',
        ]);

        // Owner MUST NOT bypass approved status lock via mark_as_resubmitted
        $this->actingAs($dosen)->post(route('revisi.komentar.store'), [
            'verifiable_type' => 'publication',
            'verifiable_id' => $approvedPub->id,
            'comment' => 'Mencoba reset status',
            'mark_as_resubmitted' => '1',
        ])->assertSessionHasErrors('comment');

        $this->assertEquals('approved', $approvedPub->fresh()->verification_status);

        // Verifikator MUST NOT push approved record back to revision
        $this->actingAs($verifikator)->post(route('revisi.komentar.store'), [
            'verifiable_type' => 'publication',
            'verifiable_id' => $approvedPub->id,
            'comment' => 'Coba revisi paksa',
            'mark_as_revision_request' => '1',
        ])->assertSessionHasErrors('comment');

        // Owner CAN resubmit when status is revision + upload attachment + download without TypeError
        $revisionPub = Publication::create([
            'user_id' => $dosen->id,
            'title' => 'Paper Needs Revision',
            'publication_type' => 'jurnal_nasional_sinta',
            'journal_name' => 'Jurnal Uji',
            'publication_year' => 2026,
            'verification_status' => 'revision',
        ]);

        $this->actingAs($dosen)->post(route('revisi.komentar.store'), [
            'verifiable_type' => 'publication',
            'verifiable_id' => $revisionPub->id,
            'comment' => 'Sudah diperbaiki',
            'attachment' => UploadedFile::fake()->create('perbaikan.pdf', 50, 'application/pdf'),
            'mark_as_resubmitted' => '1',
        ])->assertSessionHasNoErrors();

        $this->assertEquals('pending', $revisionPub->fresh()->verification_status);

        $comment = RevisionComment::latest('id')->firstOrFail();
        $this->assertTrue($comment->hasAttachment());

        // Download works as StreamedResponse (no BinaryFileResponse TypeError) and blocks unrelated dosen
        $this->actingAs($verifikator)->get(route('revisi.lampiran', $comment))->assertStatus(200);
        $this->actingAs($otherDosen)->get(route('revisi.lampiran', $comment))->assertStatus(403);

        // Verifikator MUST NOT comment on financial IncentiveRequest even when module is enabled
        AppSetting::set('feature_incentive_enabled', '1', 'feature', 'boolean');
        $scheme = IncentiveScheme::create([
            'name' => 'Insentif SINTA 2',
            'category' => 'publication',
            'amount' => 1500000,
            'is_active' => true,
        ]);
        $incentive = IncentiveRequest::create([
            'lecturer_id' => $lecturer->id,
            'incentive_scheme_id' => $scheme->id,
            'claimable_type' => Publication::class,
            'claimable_id' => $approvedPub->id,
            'requested_amount' => 1500000,
            'bank_name' => 'BRI',
            'bank_account_number' => '1234567890',
            'bank_account_holder' => 'Dosen Uji',
            'status' => 'submitted',
        ]);

        $this->actingAs($verifikator)->post(route('revisi.komentar.store'), [
            'verifiable_type' => 'incentive',
            'verifiable_id' => $incentive->id,
            'comment' => 'Verifikator tidak boleh ubah insentif',
            'mark_as_revision_request' => '1',
        ])->assertStatus(403);
    }

    public function test_multi_role_dosen_verifikator_can_download_verification_files_and_inactive_user_is_blocked(): void
    {
        Storage::fake('private');
        Storage::disk('private')->put('publications/manuscripts/sample.pdf', '%PDF-1.4 sample');

        [$owner] = $this->createDosenWithLecturer();
        $dualRole = User::factory()->create(['role' => 'dosen', 'is_active' => true]);
        $dualRole->syncRoles(['dosen', 'verifikator']);

        $pub = Publication::create([
            'user_id' => $owner->id,
            'title' => 'Private Manuscript Test',
            'publication_type' => 'jurnal_nasional_sinta',
            'journal_name' => 'Jurnal Uji',
            'publication_year' => 2026,
            'file_path' => 'publications/manuscripts/sample.pdf',
            'verification_status' => 'pending',
        ]);

        $downloadRes = $this->actingAs($dualRole)->get(route('verification.publications.file', [$pub, 'manuscript']));
        $downloadRes->assertStatus(200);
        $downloadRes->assertHeader('X-Content-Type-Options', 'nosniff');

        // Deactivated user must be blocked even on auth-only routes like /dashboard and /profile
        $inactive = User::factory()->create(['role' => 'dosen', 'is_active' => false]);
        $this->actingAs($inactive)->get(route('dashboard'))->assertRedirect(route('login'));
        $this->actingAs($inactive)->get(route('profile.edit'))->assertRedirect(route('login'));
    }

    public function test_academic_services_never_fabricate_fake_data_when_remote_portals_fail(): void
    {
        Http::fake(['*' => Http::response('Service Unavailable', 503)]);

        [, $lecturer] = $this->createDosenWithLecturer();

        $importResult = app(AcademicPublicationImportService::class)->fetchAndDeduplicate($lecturer);
        $this->assertFalse($importResult['success']);
        $this->assertEmpty($importResult['articles']);

        $syncResult = app(AcademicProfileSyncService::class)->sync($lecturer);
        $lecturer->refresh();
        $this->assertEquals(0, $lecturer->google_scholar_citations);
        $this->assertEquals(0, $lecturer->google_scholar_h_index);
        $this->assertEquals(0, $lecturer->google_scholar_i10_index);
        $this->assertTrue($syncResult['scholar']);
    }

    public function test_publication_import_rejects_javascript_urls_and_incentive_blocks_invalid_schemes(): void
    {
        [$dosen] = $this->createDosenWithLecturer();

        // Stored XSS prevention on executeImport
        $this->actingAs($dosen)->postJson(route('dosen.publications.import'), [
            'articles' => [[
                'title' => 'Artikel Uji XSS',
                'journal_name' => 'Jurnal Keamanan',
                'url' => 'javascript:alert(1)',
            ]],
        ])->assertStatus(422);

        // Incentive scheme validation: reject inactive and cross-category schemes
        AppSetting::set('feature_incentive_enabled', '1', 'feature', 'boolean');
        $pub = Publication::create([
            'user_id' => $dosen->id,
            'title' => 'Approved Paper',
            'publication_type' => 'jurnal_nasional_sinta',
            'journal_name' => 'Jurnal Uji',
            'publication_year' => 2026,
            'verification_status' => 'approved',
        ]);
        $iprScheme = IncentiveScheme::create([
            'name' => 'Skema Paten',
            'category' => 'ipr',
            'amount' => 5000000,
            'is_active' => true,
        ]);

        $this->actingAs($dosen)->post(route('dosen.incentives.store'), [
            'claimable_type' => Publication::class,
            'claimable_id' => $pub->id,
            'incentive_scheme_id' => $iprScheme->id,
            'bank_name' => 'BRI',
            'bank_account_number' => '99887766',
            'bank_account_holder' => 'Dosen Uji',
        ])->assertSessionHasErrors('incentive_scheme_id');
    }

    public function test_dashboard_ipr_categories_and_iku_year_filter_and_csv_formula_escaping(): void
    {
        $admin = User::factory()->create(['role' => 'admin_lppm', 'is_active' => true]);

        IntellectualProperty::create([
            'user_id' => $admin->id,
            'title' => '=HYPERLINK("http://evil.test","Click")',
            'ipr_type' => 'hak_cipta',
            'djki_status' => 'granted',
            'grant_date' => '2026-05-10',
            'application_date' => '2026-04-01',
            'rights_holder' => 'Universitas',
            'verification_status' => 'approved',
        ]);

        Publication::create([
            'user_id' => $admin->id,
            'title' => 'Artikel Tahun 2025',
            'publication_type' => 'jurnal_internasional',
            'journal_name' => 'Intl Journal',
            'issn_isbn' => '2089-1234',
            'publication_year' => 2025,
            'indexation' => 'scopus',
            'verification_status' => 'approved',
        ]);

        // Dashboard IPR category chart must count Indonesian slug `hak_cipta`
        $dash = $this->actingAs($admin)->get(route('dashboard'));
        $dash->assertStatus(200);
        $analytics = $dash->viewData('analytics');
        $this->assertEquals(1, $analytics['ipr_categories']['Hak Cipta']);

        // ReportController::iku must actually filter by year
        $iku2026 = $this->actingAs($admin)->get(route('reports.iku', ['year' => 2026]));
        $iku2026->assertStatus(200);
        $this->assertEquals(0, $iku2026->viewData('totalPubs'));
        $this->assertEquals(1, $iku2026->viewData('grantedIpr'));

        // CSV export neutralizes formula injection and exports issn_isbn
        $export = $this->actingAs($admin)->get(route('reports.export'));
        $export->assertStatus(200);
        $csv = $export->streamedContent();
        $this->assertStringContainsString("'=HYPERLINK(", $csv);
        $this->assertStringContainsString('2089-1234', $csv);
    }

    public function test_security_headers_current_password_and_private_signature_protection(): void
    {
        Storage::fake('private');

        // Security headers present on public responses
        $home = $this->get(route('home'));
        $home->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $home->assertHeader('X-Content-Type-Options', 'nosniff');
        $home->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Private LPPM signature is blocked for guests before authentication
        $admin = User::factory()->create(['role' => 'admin_lppm', 'is_active' => true]);
        Storage::disk('private')->put('settings/signatures/sig.png', 'fake-png-bytes');
        AppSetting::set('head_lppm_signature', 'settings/signatures/sig.png', 'leader', 'image');

        $this->get(route('verification.lppm-signature'))->assertRedirect(route('login'));

        // Profile password change requires valid current_password
        [$dosen] = $this->createDosenWithLecturer();
        $this->actingAs($dosen)->put(route('profile.update'), [
            'name' => $dosen->name,
            'email' => $dosen->email,
            'password' => 'NewStrongPass!2026',
            'password_confirmation' => 'NewStrongPass!2026',
        ])->assertSessionHasErrors('current_password');

        // Private LPPM signature is blocked for dosen, accessible to admin_lppm
        $this->actingAs($dosen)->get(route('verification.lppm-signature'))->assertStatus(403);
        $this->actingAs($admin)->get(route('verification.lppm-signature'))->assertStatus(200);
    }

    public function test_publication_and_ipr_edit_views_render_without_blade_json_parse_error(): void
    {
        [$dosen] = $this->createDosenWithLecturer();

        $publication = Publication::create([
            'user_id' => $dosen->id,
            'title' => 'Artikel Uji Edit Blade',
            'publication_type' => 'jurnal_nasional_sinta',
            'journal_name' => 'Jurnal Uji',
            'publication_year' => 2026,
            'verification_status' => 'pending',
        ]);
        $publication->authors()->create([
            'author_name' => 'Dr. Penulis Utama',
            'author_type' => 'internal_lecturer',
            'author_role' => 'first_author',
            'affiliation' => 'UPS Bekasi',
        ]);

        $ipr = IntellectualProperty::create([
            'user_id' => $dosen->id,
            'title' => 'Karya Cipta Uji Edit Blade',
            'ipr_type' => 'hak_cipta',
            'djki_status' => 'submitted',
            'rights_holder' => 'Universitas',
            'verification_status' => 'pending',
        ]);
        $ipr->inventors()->create([
            'inventor_name' => 'Dr. Inventor Utama',
            'inventor_type' => 'internal_lecturer',
            'role' => 'inventor_utama',
            'contribution_percentage' => 100,
            'affiliation' => 'UPS Bekasi',
        ]);

        $this->actingAs($dosen)
            ->get(route('dosen.publications.edit', $publication))
            ->assertOk()
            ->assertSee('Dr. Penulis Utama');

        $this->actingAs($dosen)
            ->get(route('dosen.ipr.edit', $ipr))
            ->assertOk()
            ->assertSee('Dr. Inventor Utama');
    }
}

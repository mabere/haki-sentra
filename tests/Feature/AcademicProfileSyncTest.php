<?php

namespace Tests\Feature;

use App\Models\Lecturer;
use App\Models\User;
use App\Services\AcademicProfileSyncService;
use Database\Seeders\TestFixtureSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AcademicProfileSyncTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(TestFixtureSeeder::class);
    }

    public function test_lecturer_profile_urls_accessors(): void
    {
        $lecturer = Lecturer::first();
        $lecturer->update([
            'sinta_id' => '6012345',
            'google_scholar_id' => 'ABCDE12345',
            'scopus_id' => '57211234567',
        ]);

        $this->assertEquals('https://sinta.kemdiktisaintek.go.id/authors/profile/6012345', $lecturer->sinta_url);
        $this->assertEquals('https://scholar.google.com/citations?user=ABCDE12345', $lecturer->scholar_url);
        $this->assertEquals('https://www.scopus.com/authid/detail.uri?authorId=57211234567', $lecturer->scopus_url);
    }

    public function test_sync_service_calculates_and_persists_academic_metrics(): void
    {
        Http::fake([
            'https://sinta.kemdiktisaintek.go.id/*' => Http::response('Overall SINTA Score 120 3 Yr SINTA Score 45', 200),
            'https://scholar.google.com/*' => Http::response('<td class="gsc_rsb_std">85</td><td class="gsc_rsb_std">40</td><td class="gsc_rsb_std">5</td><td class="gsc_rsb_std">4</td><td class="gsc_rsb_std">3</td><td class="gsc_rsb_std">2</td>', 200),
        ]);

        $lecturer = Lecturer::first();
        $lecturer->update([
            'sinta_id' => '6012345',
            'google_scholar_id' => 'ABCDE12345',
            'sinta_score_overall' => 0,
            'sinta_score_3year' => 0,
            'google_scholar_citations' => 0,
            'last_synced_at' => null,
        ]);

        $service = app(AcademicProfileSyncService::class);
        $result = $service->sync($lecturer);

        $this->assertTrue($result['sinta']);
        $this->assertTrue($result['scholar']);

        $lecturer->refresh();
        $this->assertNotNull($lecturer->last_synced_at);
        $this->assertSame(120, $lecturer->sinta_score_overall);
        $this->assertSame(85, $lecturer->google_scholar_citations);
    }

    public function test_dosen_can_trigger_academic_sync_from_profile_page(): void
    {
        Http::fake(['*' => Http::response('', 503)]);
        $lecturer = Lecturer::first();
        $lecturer->update([
            'sinta_id' => '6012345',
            'google_scholar_id' => 'ABCDE12345',
        ]);

        $dosenUser = $lecturer->user;

        $response = $this->actingAs($dosenUser)->post(route('profile.sync-academic'));

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHas('success');

        $lecturer->refresh();
        $this->assertNotNull($lecturer->last_synced_at);
    }

    public function test_admin_lppm_can_sync_individual_and_bulk_lecturers(): void
    {
        Http::fake(['*' => Http::response('', 503)]);
        $admin = User::where('role', 'admin_lppm')->first();
        $lecturer = Lecturer::first();
        $lecturer->update([
            'sinta_id' => '6012345',
            'google_scholar_id' => 'ABCDE12345',
        ]);

        // Test individual sync
        $response = $this->actingAs($admin)->post(route('admin.lecturers.sync-academic', $lecturer));
        $response->assertRedirect(route('admin.lecturers.index'));
        $response->assertSessionHas('success');

        // Test bulk sync
        $bulkResponse = $this->actingAs($admin)->post(route('admin.lecturers.sync-all'));
        $bulkResponse->assertRedirect(route('admin.lecturers.index'));
        $bulkResponse->assertSessionHas('success');
    }

    public function test_sync_service_parses_sinta_v3_pr_num_pr_txt_html_and_preserves_score_on_outage(): void
    {
        $sintaV3Html = '
        <div class="stat-profile">
            <div class="row">
                <div class="col-4">
                    <div class="pr-num">1.248</div>
                    <div class="pr-txt">SINTA Score Overall</div>
                </div>
                <div class="col-4">
                    <div class="pr-num">385</div>
                    <div class="pr-txt">SINTA Score 3Yr</div>
                </div>
            </div>
        </div>';

        Http::fake([
            'https://sinta.kemdiktisaintek.go.id/*' => Http::sequence()
                ->push($sintaV3Html, 200)
                ->push('', 503)
                ->push('', 503),
            'https://scholar.google.com/*' => Http::response('', 503),
        ]);

        $lecturer = Lecturer::first();
        $lecturer->update([
            'sinta_id' => '6012345',
            'google_scholar_id' => null,
            'sinta_score_overall' => 0,
            'sinta_score_3year' => 0,
        ]);

        $service = app(AcademicProfileSyncService::class);
        $result = $service->sync($lecturer);

        $this->assertTrue($result['sinta']);
        $this->assertEquals('sinta_portal', $result['metrics']['sinta']['source']);
        $this->assertStringContainsString('1,248', $result['message']);
        $this->assertStringContainsString('385', $result['message']);

        $lecturer->refresh();
        $this->assertSame(1248, $lecturer->sinta_score_overall);
        $this->assertSame(385, $lecturer->sinta_score_3year);

        // If SINTA portal later returns 503, preserve existing scores instead of resetting to 0
        $fallbackResult = $service->sync($lecturer);

        $this->assertEquals('cached', $fallbackResult['metrics']['sinta']['source']);
        $lecturer->refresh();
        $this->assertSame(1248, $lecturer->sinta_score_overall);
        $this->assertSame(385, $lecturer->sinta_score_3year);
    }
}

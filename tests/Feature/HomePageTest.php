<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\Information;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_seo_metadata_register_link_and_contact_info(): void
    {
        AppSetting::updateOrCreate(
            ['key' => 'institution_phone'],
            [
                'value' => '(021) 84978888',
                'type' => 'text',
                'group' => 'contact',
            ]
        );

        Cache::flush();

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('<meta name="description"', false);
        $response->assertSee('<link rel="canonical"', false);
        $response->assertSee('<meta property="og:title"', false);
        $response->assertSee('<meta name="twitter:card"', false);
        $response->assertSee(route('register'), false);
        $response->assertSee('Kontak: (021) 84978888');
        $response->assertSee('aria-label="Navigasi Utama"', false);
        $response->assertDontSee('https://cdn.tailwindcss.com', false);
        $response->assertDontSee('https://unpkg.com/lucide@latest', false);
    }

    public function test_public_information_page_uses_unified_navbar_and_vite_assets(): void
    {
        $response = $this->get(route('informasi.index'));

        $response->assertStatus(200);
        $response->assertSee('aria-label="Navigasi Utama"', false);
        $response->assertSee(route('public.publications.index'), false);
        $response->assertSee(route('public.ipr.index'), false);
        $response->assertSee(route('public.community-services.index'), false);
        $response->assertDontSee('https://cdn.tailwindcss.com', false);
        $response->assertDontSee('https://unpkg.com/lucide@latest', false);
    }

    public function test_home_page_renders_active_announcements_section(): void
    {
        Information::create([
            'category' => 'pengumuman',
            'title' => 'Pembukaan Hibah Insentif KI 2026',
            'slug' => 'pembukaan-hibah-insentif-hki-2026',
            'description' => 'Segera ajukan usulan KI Anda sebelum batas waktu.',
            'is_active' => true,
            'order' => 1,
        ]);

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Pengumuman Sentra KI');
        $response->assertSee('Pembukaan Hibah Insentif KI 2026');
    }

    public function test_authenticated_verifikator_does_not_get_dosen_create_link_on_home(): void
    {
        $verifikator = User::factory()->create([
            'role' => 'verifikator',
            'is_active' => true,
        ]);

        $response = $this->actingAs($verifikator)->get(route('home'));

        $response->assertStatus(200);
        $response->assertDontSee(route('dosen.ipr.create'), false);
        $response->assertSee('Buka Dashboard');
    }

    public function test_sitemap_xml_returns_valid_xml_with_home_and_active_information(): void
    {
        Information::create([
            'category' => 'alur_syarat',
            'title' => 'Alur Pengajuan',
            'slug' => 'alur-pengajuan-test',
            'is_active' => true,
            'order' => 1,
        ]);

        $response = $this->get(route('sitemap'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('<urlset', false);
        $response->assertSee(route('home'), false);
        $response->assertSee(route('informasi.show', 'alur-pengajuan-test'), false);
    }
}

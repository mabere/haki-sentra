<?php

/**
 * @copyright Copyright (c) 2026 Ramli (ramli.baharuddin@gmail.com)
 * @license   All Rights Reserved
 */

namespace App\Http\Controllers;

use App\Models\CommunityService;
use App\Models\Information;
use App\Models\IntellectualProperty;
use App\Models\Publication;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    /**
     * Display the public SENTRAKI landing page.
     */
    public function index()
    {
        $stats = Cache::remember('home_ipr_stats', 300, function () {
            return [
                'copyright_count' => IntellectualProperty::approved()->whereIn('ipr_type', ['hak_cipta', 'copyright'])->count(),
                'patent_count' => IntellectualProperty::approved()->whereIn('ipr_type', ['paten', 'paten_sederhana', 'patent', 'simple_patent'])->count(),
                'brand_count' => IntellectualProperty::approved()->whereIn('ipr_type', ['merek', 'desain_industri', 'trademark', 'industrial_design'])->count(),
            ];
        });

        $informations = Information::where('is_active', true)
            ->whereIn('category', ['alur_syarat', 'template_dokumen', 'faq', 'pengumuman'])
            ->orderBy('order')
            ->get()
            ->groupBy('category');

        $alurs = $informations->get('alur_syarat', collect());
        $templates = $informations->get('template_dokumen', collect());
        $faqs = $informations->get('faq', collect());
        $announcements = $informations->get('pengumuman', collect());

        $whatsappNumber = $this->normalizeWhatsappNumber(
            app_setting('institution_whatsapp', app_setting('institution_phone', '1234567890'))
        );

        $recentPublications = Publication::approved()
            ->with('authors')
            ->orderByDesc('publication_year')
            ->latest()
            ->take(3)
            ->get();

        $recentIprs = IntellectualProperty::approved()
            ->with('inventors')
            ->orderByDesc('grant_date')
            ->orderByDesc('application_date')
            ->latest()
            ->take(3)
            ->get();

        $recentCommunityServices = CommunityService::approved()
            ->with('members')
            ->orderByDesc('year')
            ->latest()
            ->take(3)
            ->get();

        return view('landing', compact(
            'stats',
            'alurs',
            'templates',
            'faqs',
            'announcements',
            'whatsappNumber',
            'recentPublications',
            'recentIprs',
            'recentCommunityServices'
        ));
    }

    /**
     * Serve dynamic XML sitemap for public pages.
     */
    public function sitemap(): Response
    {
        $items = Information::where('is_active', true)
            ->orderByDesc('updated_at')
            ->get(['slug', 'updated_at']);

        $urls = [
            ['loc' => route('home'), 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => route('public.publications.index'), 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => route('public.ipr.index'), 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => route('public.community-services.index'), 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => route('informasi.index'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('login'), 'changefreq' => 'monthly', 'priority' => '0.5'],
            ['loc' => route('register'), 'changefreq' => 'monthly', 'priority' => '0.5'],
        ];

        foreach ($items as $item) {
            $urls[] = [
                'loc' => route('informasi.show', $item->slug),
                'lastmod' => $item->updated_at?->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ];
        }

        $xml = view('sitemap', compact('urls'))->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    /**
     * Normalize Indonesian phone/WhatsApp number to international E.164 digits (62...).
     */
    private function normalizeWhatsappNumber(?string $raw): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $raw);

        if ($digits === '') {
            return '6281234567890';
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '62')) {
            return $digits;
        }

        return '62' . $digits;
    }
}

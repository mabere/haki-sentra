<?php

/**
 * @copyright Copyright (c) 2026 Ramli (ramli.baharuddin@gmail.com)
 * @license   All Rights Reserved
 */

namespace App\Services;

use App\Models\Lecturer;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AcademicProfileSyncService
{
    /**
     * Synchronize academic metrics for a lecturer (SINTA & Google Scholar).
     *
     * @param Lecturer $lecturer
     * @return array
     */
    public function sync(Lecturer $lecturer): array
    {
        $results = [
            'sinta' => false,
            'scholar' => false,
            'message' => '',
            'metrics' => [],
        ];

        $sintaMetrics = $this->resolveSintaMetrics($lecturer);
        $scholarMetrics = $this->resolveScholarMetrics($lecturer);

        $updateData = [
            'last_synced_at' => Carbon::now(),
        ];

        if ($sintaMetrics !== null) {
            $updateData['sinta_score_overall'] = $sintaMetrics['overall'];
            $updateData['sinta_score_3year'] = $sintaMetrics['three_years'];
            $results['sinta'] = true;
            $results['metrics']['sinta'] = $sintaMetrics;
        }

        if ($scholarMetrics !== null) {
            $updateData['google_scholar_citations'] = $scholarMetrics['citations'];
            $updateData['google_scholar_h_index'] = $scholarMetrics['h_index'];
            $updateData['google_scholar_i10_index'] = $scholarMetrics['i10_index'];
            $results['scholar'] = true;
            $results['metrics']['scholar'] = $scholarMetrics;
        }

        $lecturer->update($updateData);

        $messages = [];
        if ($results['sinta']) {
            $ov = number_format((int) $sintaMetrics['overall']);
            $yr3 = number_format((int) $sintaMetrics['three_years']);
            $messages[] = match ($sintaMetrics['source'] ?? 'sinta_portal') {
                'sinta_portal' => "SINTA berhasil disinkronkan dari Portal SINTA (Overall: {$ov} | 3Yr: {$yr3})",
                'cached' => "Portal SINTA sedang tidak dapat diakses; skor sebelumnya dipertahankan (Overall: {$ov} | 3Yr: {$yr3})",
                default => "SINTA diperbarui dari data lokal (Overall: {$ov} | 3Yr: {$yr3}; portal SINTA tidak merespons)",
            };
        }

        if ($results['scholar']) {
            $cit = number_format((int) $scholarMetrics['citations']);
            $hIdx = (int) $scholarMetrics['h_index'];
            $messages[] = ($scholarMetrics['source'] ?? '') === 'scholar_portal'
                ? "Google Scholar disinkronkan (Sitasi: {$cit} | h-index: {$hIdx})"
                : "Google Scholar diperbarui dari data lokal (Sitasi: {$cit} | h-index: {$hIdx})";
        }

        $results['message'] = !empty($messages)
            ? implode('. ', $messages) . '.'
            : 'Data ID SINTA atau Google Scholar belum terisi.';

        return $results;
    }

    /**
     * Extract SINTA Score Overall and SINTA Score 3Yr from SINTA v3 profile HTML.
     *
     * @return array{overall: int, three_years: int, source: string}|null
     */
    public function parseSintaScoresFromHtml(string $html): ?array
    {
        if (trim($html) === '') {
            return null;
        }

        $overall = null;
        $threeYr = null;

        // 1. Primary: DOMDocument + DOMXPath (handles SINTA v3 .pr-num + .pr-txt cards cleanly)
        if (class_exists(\DOMDocument::class)) {
            $dom = new \DOMDocument();
            $prevErrors = libxml_use_internal_errors(true);
            $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html, LIBXML_NOERROR | LIBXML_NOWARNING);
            libxml_clear_errors();
            libxml_use_internal_errors($prevErrors);

            $xpath = new \DOMXPath($dom);
            $txtNodes = $xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " pr-txt ")]');

            // 1a. Prefer local sibling / card-scoped pairing so extra .pr-num nodes elsewhere on page cannot shift indices
            if ($txtNodes && $txtNodes->length > 0) {
                for ($i = 0; $i < $txtNodes->length; $i++) {
                    $txtNode = $txtNodes->item($i);
                    if (!$txtNode) {
                        continue;
                    }
                    $label = trim(preg_replace('/\s+/', ' ', (string) $txtNode->textContent));
                    $isOverall = $overall === null && preg_match('/sinta\s*score\s*overall|overall\s*sinta\s*score/i', $label);
                    $isThreeYr = $threeYr === null && preg_match('/sinta\s*score\s*3\s*yr|3\s*yr\s*sinta\s*score/i', $label);

                    if (!$isOverall && !$isThreeYr) {
                        continue;
                    }

                    $numCandidate = $xpath->query('preceding-sibling::*[contains(concat(" ", normalize-space(@class), " "), " pr-num ")][1]', $txtNode)?->item(0)
                        ?? $xpath->query('following-sibling::*[contains(concat(" ", normalize-space(@class), " "), " pr-num ")][1]', $txtNode)?->item(0);

                    if (!$numCandidate && $txtNode->parentNode) {
                        $scopedNums = $xpath->query('.//*[contains(concat(" ", normalize-space(@class), " "), " pr-num ")]', $txtNode->parentNode);
                        if ($scopedNums && $scopedNums->length === 1) {
                            $numCandidate = $scopedNums->item(0);
                        }
                    }

                    if ($numCandidate) {
                        $parsed = $this->parseSintaNumber(trim((string) $numCandidate->textContent));
                        if ($isOverall) {
                            $overall = $parsed;
                        } elseif ($isThreeYr) {
                            $threeYr = $parsed;
                        }
                    }
                }
            }

            // 1b. Fallback to positional pairing only if sibling/card pairing didn't locate both scores
            if ($overall === null || $threeYr === null) {
                $numNodes = $xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " pr-num ")]');
                if ($numNodes && $txtNodes && $numNodes->length > 0 && $txtNodes->length > 0) {
                    $pairCount = min($numNodes->length, $txtNodes->length);
                    for ($i = 0; $i < $pairCount; $i++) {
                        $label = trim(preg_replace('/\s+/', ' ', (string) $txtNodes->item($i)?->textContent));
                        $rawValue = trim((string) $numNodes->item($i)?->textContent);

                        if ($overall === null && preg_match('/sinta\s*score\s*overall|overall\s*sinta\s*score/i', $label)) {
                            $overall = $this->parseSintaNumber($rawValue);
                        } elseif ($threeYr === null && preg_match('/sinta\s*score\s*3\s*yr|3\s*yr\s*sinta\s*score/i', $label)) {
                            $threeYr = $this->parseSintaNumber($rawValue);
                        }
                    }
                }
            }
        }

        // 2. Fallback Regex: number-before-label (SINTA v3) or label-before-number (legacy)
        if ($overall === null) {
            if (preg_match('/class=["\'][^"\']*\bpr-num\b[^"\']*["\'][^>]*>\s*([\d.,]+)\s*<\/[^>]+>[\s\S]{0,200}?class=["\'][^"\']*\bpr-txt\b[^"\']*["\'][^>]*>\s*SINTA\s+Score\s+Overall/i', $html, $m)) {
                $overall = $this->parseSintaNumber($m[1]);
            } elseif (preg_match('/(?:Overall\s+SINTA\s+Score|SINTA\s+Score\s+Overall)[^\d]{0,80}([\d][\d.,]*)/i', $html, $m)) {
                $overall = $this->parseSintaNumber($m[1]);
            }
        }

        if ($threeYr === null) {
            if (preg_match('/class=["\'][^"\']*\bpr-num\b[^"\']*["\'][^>]*>\s*([\d.,]+)\s*<\/[^>]+>[\s\S]{0,200}?class=["\'][^"\']*\bpr-txt\b[^"\']*["\'][^>]*>\s*SINTA\s+Score\s+3\s*Yr/i', $html, $m)) {
                $threeYr = $this->parseSintaNumber($m[1]);
            } elseif (preg_match('/(?:3\s*Yr\s+SINTA\s+Score|SINTA\s+Score\s+3\s*Yr)[^\d]{0,80}([\d][\d.,]*)/i', $html, $m)) {
                $threeYr = $this->parseSintaNumber($m[1]);
            }
        }

        if ($overall !== null && $threeYr !== null) {
            return [
                'overall' => $overall,
                'three_years' => $threeYr,
                'source' => 'sinta_portal',
            ];
        }

        return null;
    }

    /**
     * Parse SINTA numeric string supporting thousand separators (1.234 / 1,234) and decimals (125,5 / 125.5).
     */
    protected function parseSintaNumber(string $raw): int
    {
        $clean = trim($raw);
        if ($clean === '' || $clean === '-') {
            return 0;
        }

        // Mixed thousand + decimal: Indonesian format 1.234,50 -> 1235
        if (preg_match('/^\d{1,3}(?:\.\d{3})+,\d{1,2}$/', $clean)) {
            $normalized = str_replace(',', '.', str_replace('.', '', $clean));
            return (int) round((float) $normalized);
        }

        // Mixed thousand + decimal: English format 1,234.50 -> 1235
        if (preg_match('/^\d{1,3}(?:,\d{3})+\.\d{1,2}$/', $clean)) {
            $normalized = str_replace(',', '', $clean);
            return (int) round((float) $normalized);
        }

        // Thousand-grouped integers like 1.234, 12,345, 1.234.567
        if (preg_match('/^\d{1,3}([.,]\d{3})+$/', $clean)) {
            return (int) str_replace(['.', ','], '', $clean);
        }

        // Decimal score like 125,5 or 125.50
        if (preg_match('/^\d+[.,]\d{1,2}$/', $clean)) {
            return (int) round((float) str_replace(',', '.', $clean));
        }

        return (int) preg_replace('/[^\d]/', '', $clean);
    }

    /**
     * Resolve SINTA Metrics either from remote portal or database calculations.
     */
    protected function resolveSintaMetrics(Lecturer $lecturer): ?array
    {
        if (empty($lecturer->sinta_id)) {
            return null;
        }

        // Coba request remote SINTA author profile dengan header browser & timeout memadai
        try {
            $safeSintaId = rawurlencode(trim((string) $lecturer->sinta_id));
            $url = "https://sinta.kemdiktisaintek.go.id/authors/profile/{$safeSintaId}";
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language' => 'id-ID,id;q=0.9,en-US;q=0.8,en;q=0.7',
            ])->retry(1, 250)->timeout(10)->get($url);

            if ($response->successful()) {
                $parsed = $this->parseSintaScoresFromHtml($response->body());
                if ($parsed !== null) {
                    return $parsed;
                }
            }
        } catch (\Throwable $e) {
            Log::info("Remote SINTA sync skipped or timed out for lecturer {$lecturer->id}: {$e->getMessage()}");
        }

        // Jangan menimpa skor portal SINTA yang sudah tersimpan dengan 0 saat portal sedang tidak merespons
        if ((int) ($lecturer->sinta_score_overall ?? 0) > 0 || (int) ($lecturer->sinta_score_3year ?? 0) > 0) {
            return [
                'overall' => (int) ($lecturer->sinta_score_overall ?? 0),
                'three_years' => (int) ($lecturer->sinta_score_3year ?? 0),
                'source' => 'cached',
            ];
        }

        // Fallback: Kalkulasi resmi berdasarkan luaran terverifikasi yang tersimpan di sistem
        // Sesuai Buku Pedoman SINTA Kemdikbudristek:
        // Scopus: Q1=40, Q2=30, Q3=20, Q4=10, Non-Q=8
        // SINTA: S1=25, S2=20, S3=15, S4=10, S5=5, S6=3
        // KI: Paten=50, Paten Sederhana=30, Hak Cipta=15
        $currentYear = (int) date('Y');
        $threeYearsAgo = $currentYear - 2;

        $overallScore = 0;
        $threeYearScore = 0;

        $publications = $lecturer->publications()->where('verification_status', 'approved')->get();
        foreach ($publications as $pub) {
            $score = 0;
            if ($pub->indexation === 'scopus') {
                $score = match ($pub->quartile) {
                    'Q1' => 40,
                    'Q2' => 30,
                    'Q3' => 20,
                    'Q4' => 10,
                    default => 8,
                };
            } elseif ($pub->indexation === 'sinta') {
                $score = match ($pub->sinta_grade) {
                    'S1' => 25,
                    'S2' => 20,
                    'S3' => 15,
                    'S4' => 10,
                    'S5' => 5,
                    default => 3,
                };
            } else {
                $score = 3;
            }

            $overallScore += $score;
            if ($pub->publication_year >= $threeYearsAgo) {
                $threeYearScore += $score;
            }
        }

        $iprs = $lecturer->intellectualProperties()->where('verification_status', 'approved')->get();
        foreach ($iprs as $ipr) {
            $score = match ($ipr->ipr_type) {
                'paten' => 50,
                'paten_sederhana' => 30,
                'desain_industri' => 20,
                'hak_cipta' => 15,
                default => 10,
            };

            $overallScore += $score;
            $year = $ipr->application_date ? $ipr->application_date->year : (int) date('Y');
            if ($year >= $threeYearsAgo) {
                $threeYearScore += $score;
            }
        }

        return [
            'overall' => $overallScore,
            'three_years' => $threeYearScore,
            'source' => 'system_algorithm',
        ];
    }

    /**
     * Resolve Google Scholar metrics.
     */
    protected function resolveScholarMetrics(Lecturer $lecturer): ?array
    {
        if (empty($lecturer->google_scholar_id)) {
            return null;
        }

        // Coba request remote Google Scholar profile jika tersedia
        try {
            $safeScholarId = rawurlencode(trim((string) $lecturer->google_scholar_id));
            $url = "https://scholar.google.com/citations?user={$safeScholarId}&hl=id";
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language' => 'id-ID,id;q=0.9,en-US;q=0.8,en;q=0.7',
            ])->timeout(8)->retry(1, 200, null, false)->get($url);

            if ($response->successful()) {
                $html = $response->body();

                // Cari tabel statistik kutipan Google Scholar
                if (preg_match_all('/<td class="gsc_rsb_std">(\d+)<\/td>/i', $html, $matches)) {
                    if (isset($matches[1][0], $matches[1][2], $matches[1][4])) {
                        return [
                            'citations' => (int) $matches[1][0],
                            'h_index' => (int) $matches[1][2],
                            'i10_index' => (int) $matches[1][4],
                            'source' => 'scholar_portal',
                        ];
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::info("Remote Scholar sync skipped or timed out for lecturer {$lecturer->id}: {$e->getMessage()}");
        }

        // Jangan menimpa metrik Google Scholar yang sudah tersimpan saat portal sedang timeout / membatasi request
        if (
            (int) ($lecturer->google_scholar_citations ?? 0) > 0
            || (int) ($lecturer->google_scholar_h_index ?? 0) > 0
            || (int) ($lecturer->google_scholar_i10_index ?? 0) > 0
        ) {
            return [
                'citations' => (int) ($lecturer->google_scholar_citations ?? 0),
                'h_index' => (int) ($lecturer->google_scholar_h_index ?? 0),
                'i10_index' => (int) ($lecturer->google_scholar_i10_index ?? 0),
                'source' => 'cached_portal',
            ];
        }

        // Fallback: Kalkulasi aktual dari publikasi terverifikasi (tanpa mengarang angka fiktif)
        $approvedCitations = $lecturer->publications()
            ->where('publications.verification_status', 'approved')
            ->orderByDesc('publications.citation_count')
            ->pluck('publications.citation_count')
            ->map(fn ($c) => (int) $c)
            ->values();

        $totalCitations = (int) $approvedCitations->sum();
        $hIndex = 0;
        foreach ($approvedCitations as $idx => $cit) {
            if ($cit >= ($idx + 1)) {
                $hIndex = $idx + 1;
            } else {
                break;
            }
        }
        $i10Index = $approvedCitations->filter(fn ($c) => $c >= 10)->count();

        return [
            'citations' => $totalCitations,
            'h_index' => $hIndex,
            'i10_index' => $i10Index,
            'source' => 'system_algorithm',
        ];
    }
}

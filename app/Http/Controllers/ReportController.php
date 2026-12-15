<?php

/**
 * @copyright Copyright (c) 2026 Ramli (ramli.baharuddin@gmail.com)
 * @license   All Rights Reserved
 */

namespace App\Http\Controllers;

use App\Models\CommunityService;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\IntellectualProperty;
use App\Models\Lecturer;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Display IKU 3 & IKU 5 Executive Achievement Dashboard.
     */
    public function iku(Request $request)
    {
        $year = $request->input('year', date('Y'));
        $filterYear = ($year !== 'all' && is_numeric($year)) ? (int) $year : null;

        // 1. Publikasi Internasional & Nasional Terakreditasi (IKU 5 & IKU 3)
        $pubBase = Publication::where('verification_status', 'approved')
            ->when($filterYear, fn ($q) => $q->where('publication_year', $filterYear));

        $totalPubs = (clone $pubBase)->count();
        $scopusPubs = (clone $pubBase)->whereIn('indexation', ['scopus', 'wos'])->count();
        $sintaPubs = (clone $pubBase)->where('indexation', 'sinta')->count();

        // 2. Hak Kekayaan Intelektual Granted (IKU 5)
        $iprBase = IntellectualProperty::where('verification_status', 'approved')
            ->when($filterYear, function ($q) use ($filterYear) {
                $q->where(function ($sub) use ($filterYear) {
                    $sub->whereYear('grant_date', $filterYear)
                        ->orWhere(function ($fallback) use ($filterYear) {
                            $fallback->whereNull('grant_date')
                                ->whereYear('application_date', $filterYear);
                        });
                });
            });

        $totalIpr = (clone $iprBase)->count();
        $grantedIpr = (clone $iprBase)->where('djki_status', 'granted')->count();
        $patentGranted = (clone $iprBase)
            ->where('djki_status', 'granted')
            ->whereIn('ipr_type', ['paten', 'paten_sederhana', 'patent', 'simple_patent'])
            ->count();
        $copyrightGranted = (clone $iprBase)
            ->where('djki_status', 'granted')
            ->whereIn('ipr_type', ['hak_cipta', 'copyright'])
            ->count();

        // 3. Target IKU 5 (Target tahunan kampus misal 50 luaran bereputasi)
        $targetIku5 = 50;
        $realisasiIku5 = $scopusPubs + $grantedIpr;
        $persenIku5 = $targetIku5 > 0 ? min(100, round(($realisasiIku5 / $targetIku5) * 100, 1)) : 0;

        // 4. Distribusi Luaran per Fakultas (SQL aggregate distinct, menghormati filter tahun & status approved)
        $pubFacultyCounts = DB::table('publications')
            ->join('publication_authors', 'publications.id', '=', 'publication_authors.publication_id')
            ->join('lecturers', 'publication_authors.lecturer_id', '=', 'lecturers.id')
            ->join('departments', 'lecturers.department_id', '=', 'departments.id')
            ->where('publications.verification_status', 'approved')
            ->when($filterYear, fn ($q) => $q->where('publications.publication_year', $filterYear))
            ->groupBy('departments.faculty_id')
            ->selectRaw('departments.faculty_id, COUNT(DISTINCT publications.id) as total')
            ->pluck('total', 'faculty_id');

        $iprFacultyCounts = DB::table('intellectual_properties')
            ->join('ipr_inventors', 'intellectual_properties.id', '=', 'ipr_inventors.intellectual_property_id')
            ->join('lecturers', 'ipr_inventors.lecturer_id', '=', 'lecturers.id')
            ->join('departments', 'lecturers.department_id', '=', 'departments.id')
            ->where('intellectual_properties.verification_status', 'approved')
            ->when($filterYear, function ($q) use ($filterYear) {
                $q->where(function ($sub) use ($filterYear) {
                    $sub->whereYear('intellectual_properties.grant_date', $filterYear)
                        ->orWhere(function ($fallback) use ($filterYear) {
                            $fallback->whereNull('intellectual_properties.grant_date')
                                ->whereYear('intellectual_properties.application_date', $filterYear);
                        });
                });
            })
            ->groupBy('departments.faculty_id')
            ->selectRaw('departments.faculty_id, COUNT(DISTINCT intellectual_properties.id) as total')
            ->pluck('total', 'faculty_id');

        $facultyStats = Faculty::orderBy('name')->get(['id', 'name', 'code'])->map(function ($fac) use ($pubFacultyCounts, $iprFacultyCounts) {
            $pubCount = (int) ($pubFacultyCounts[$fac->id] ?? 0);
            $iprCount = (int) ($iprFacultyCounts[$fac->id] ?? 0);

            return [
                'faculty' => $fac->name,
                'code' => $fac->code,
                'publications' => $pubCount,
                'iprs' => $iprCount,
                'total' => $pubCount + $iprCount,
            ];
        });

        // 5. Top Dosen Kontributor (menghormati filter tahun)
        $topLecturers = Lecturer::with(['user', 'department.faculty'])
            ->withCount([
                'publications' => function ($q) use ($filterYear) {
                    $q->where('verification_status', 'approved')
                        ->when($filterYear, fn ($sub) => $sub->where('publication_year', $filterYear));
                },
            ])
            ->orderByDesc('publications_count')
            ->take(5)
            ->get();

        return view('reports.iku', compact(
            'year',
            'totalPubs',
            'scopusPubs',
            'sintaPubs',
            'totalIpr',
            'grantedIpr',
            'patentGranted',
            'copyrightGranted',
            'targetIku5',
            'realisasiIku5',
            'persenIku5',
            'facultyStats',
            'topLecturers'
        ));
    }

    /**
     * Display Summary for BKD & Accreditation.
     */
    public function summary(Request $request)
    {
        $type = $request->input('type', 'all');
        if ($type === 'iprs') {
            $type = 'ipr';
        }
        $deptId = $request->input('department_id', 'all');

        $publications = collect();
        if (in_array($type, ['all', 'publications'], true)) {
            $publicationsQuery = Publication::with(['authors.lecturer.department', 'user.lecturer'])
                ->where('verification_status', 'approved');
            if ($deptId !== 'all') {
                $publicationsQuery->whereHas('authors.lecturer', fn ($q) => $q->where('department_id', $deptId));
            }
            $publications = $publicationsQuery->latest()->get();
        }

        $iprs = collect();
        if (in_array($type, ['all', 'ipr'], true)) {
            $iprQuery = IntellectualProperty::with(['inventors.lecturer.department', 'user.lecturer'])
                ->where('verification_status', 'approved');
            if ($deptId !== 'all') {
                $iprQuery->whereHas('inventors.lecturer', fn ($q) => $q->where('department_id', $deptId));
            }
            $iprs = $iprQuery->latest()->get();
        }

        $communityServices = collect();
        if (in_array($type, ['all', 'community_services'], true)) {
            $communityServicesQuery = CommunityService::with(['members.lecturer.department', 'user.lecturer'])
                ->where('verification_status', 'approved');
            if ($deptId !== 'all') {
                $communityServicesQuery->where(function ($q) use ($deptId) {
                    $q->whereHas('members.lecturer', fn ($mq) => $mq->where('department_id', $deptId))
                        ->orWhereHas('user.lecturer', fn ($uq) => $uq->where('department_id', $deptId));
                });
            }
            $communityServices = $communityServicesQuery->orderByDesc('year')->latest()->get();
        }

        $departments = Department::with('faculty')->orderBy('name')->get();

        return view('reports.summary', compact('publications', 'iprs', 'communityServices', 'departments', 'type', 'deptId'));
    }

    /**
     * Neutralize spreadsheet formula prefixes to prevent CSV formula injection (CWE-1236).
     */
    private function safeCsvCell(mixed $value): string
    {
        $text = (string) ($value ?? '');
        if ($text !== '' && preg_match('/^[\s]*[=+\-@\t\r]/', $text)) {
            return "'" . $text;
        }

        return $text;
    }

    /**
     * Export BKD & Accreditation data to CSV / Excel compatible file.
     */
    public function export(Request $request): StreamedResponse
    {
        $fileName = 'rekap_luaran_hki_publikasi_' . date('Ymd_His') . '.csv';
        $type = $request->input('type', 'all');
        $deptId = $request->input('department_id', 'all');

        $publicationsQuery = Publication::with(['authors', 'user'])->where('verification_status', 'approved');
        $iprQuery = IntellectualProperty::with(['inventors', 'user'])->where('verification_status', 'approved');
        $communityServicesQuery = CommunityService::with(['members', 'user'])->where('verification_status', 'approved');

        if ($deptId !== 'all') {
            $publicationsQuery->whereHas('authors.lecturer', fn ($q) => $q->where('department_id', $deptId));
            $iprQuery->whereHas('inventors.lecturer', fn ($q) => $q->where('department_id', $deptId));
            $communityServicesQuery->where(function ($q) use ($deptId) {
                $q->whereHas('members.lecturer', fn ($mq) => $mq->where('department_id', $deptId))
                    ->orWhereHas('user.lecturer', fn ($uq) => $uq->where('department_id', $deptId));
            });
        }

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($publicationsQuery, $iprQuery, $communityServicesQuery, $type) {
            $handle = fopen('php://output', 'w');
            // Write UTF-8 BOM for MS Excel compatibility
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header Row
            fputcsv($handle, [
                'No',
                'Jenis Luaran',
                'Judul Karya / Artikel',
                'Penulis / Inventor',
                'Kategori / Indeksasi',
                'Nomor Registrasi / DOI / ISSN',
                'Penerbit / Jurnal / Pemegang Hak',
                'Tanggal Terbit / Granted',
                'Status DJKI / Akreditasi',
            ], ';');

            $no = 1;
            if (in_array($type, ['all', 'publications'], true)) {
                foreach ($publicationsQuery->lazy(500) as $pub) {
                    $authors = $pub->authors->pluck('author_name')->join(', ');
                    fputcsv($handle, [
                        $no++,
                        'Publikasi Ilmiah',
                        $this->safeCsvCell($pub->title),
                        $this->safeCsvCell($authors ?: ($pub->user->name ?? '-')),
                        $this->safeCsvCell(strtoupper($pub->indexation ?? 'Lainnya') . ($pub->quartile ? " ({$pub->quartile})" : '')),
                        $this->safeCsvCell($pub->doi ?? ($pub->issn_isbn ?? '-')),
                        $this->safeCsvCell($pub->journal_name),
                        $pub->publication_date ? $pub->publication_date->format('d/m/Y') : '-',
                        'Terverifikasi LPPM',
                    ], ';');
                }
            }

            if (in_array($type, ['all', 'ipr', 'iprs'], true)) {
                foreach ($iprQuery->lazy(500) as $ipr) {
                    $inventors = $ipr->inventors->pluck('inventor_name')->join(', ');
                    fputcsv($handle, [
                        $no++,
                        'Hak Kekayaan Intelektual',
                        $this->safeCsvCell($ipr->title),
                        $this->safeCsvCell($inventors ?: ($ipr->user->name ?? '-')),
                        $this->safeCsvCell(strtoupper(str_replace('_', ' ', (string) $ipr->ipr_type))),
                        $this->safeCsvCell($ipr->registration_number ?? ($ipr->application_number ?? '-')),
                        $this->safeCsvCell($ipr->rights_holder),
                        $ipr->grant_date ? $ipr->grant_date->format('d/m/Y') : '-',
                        $this->safeCsvCell(strtoupper((string) $ipr->djki_status)),
                    ], ';');
                }
            }

            if (in_array($type, ['all', 'community_services'], true)) {
                foreach ($communityServicesQuery->lazy(500) as $pkm) {
                    $members = $pkm->members->pluck('member_name')->join(', ');
                    fputcsv($handle, [
                        $no++,
                        'Pengabdian Masyarakat',
                        $this->safeCsvCell($pkm->title),
                        $this->safeCsvCell($members ?: ($pkm->user->name ?? '-')),
                        $this->safeCsvCell($pkm->scheme_label),
                        $this->safeCsvCell($pkm->location ?? '-'),
                        $this->safeCsvCell($pkm->partner_name ?? '-'),
                        (string) $pkm->year,
                        'Terverifikasi LPPM',
                    ], ';');
                }
            }

            fclose($handle);
        }, 200, $headers);
    }
}

<?php

/**
 * @copyright Copyright (c) 2026 Ramli (ramli.baharuddin@gmail.com)
 * @license   All Rights Reserved
 */

namespace App\Http\Controllers;

use App\Models\IncentiveRequest;
use App\Models\IntellectualProperty;
use App\Models\Lecturer;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display multi-role dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        $role = $user->primaryRole();
        $dashboardRole = $role;

        $stats = [];
        $recentPublications = [];
        $recentIpr = [];
        $recentIncentives = [];

        if ($role === 'dosen') {
            $lecturer = $user->lecturer;

            $myPublicationsCount = Publication::where('user_id', $user->id)->count();
            $myPublicationsApproved = Publication::where('user_id', $user->id)->where('verification_status', 'approved')->count();

            $myIprCount = IntellectualProperty::where('user_id', $user->id)->count();
            $myIprApproved = IntellectualProperty::where('user_id', $user->id)->where('verification_status', 'approved')->count();

            $incentivesTotal = 0;
            $totalIncentiveDisbursed = 0.0;
            if (incentive_enabled() && $lecturer) {
                $incSummary = IncentiveRequest::where('lecturer_id', $lecturer->id)
                    ->selectRaw("COUNT(*) as total_count, COALESCE(SUM(CASE WHEN status = 'disbursed' THEN approved_amount ELSE 0 END), 0) as disbursed_sum")
                    ->first();
                $incentivesTotal = (int) ($incSummary->total_count ?? 0);
                $totalIncentiveDisbursed = (float) ($incSummary->disbursed_sum ?? 0);
            }

            $stats = [
                'publications_total' => $myPublicationsCount,
                'publications_approved' => $myPublicationsApproved,
                'ipr_total' => $myIprCount,
                'ipr_approved' => $myIprApproved,
                'incentives_total' => $incentivesTotal,
                'incentives_disbursed' => $totalIncentiveDisbursed,
            ];

            $recentPublications = Publication::where('user_id', $user->id)
                ->with(['authors'])
                ->latest()
                ->take(5)
                ->get();

            $recentIpr = IntellectualProperty::where('user_id', $user->id)
                ->with(['inventors'])
                ->latest()
                ->take(5)
                ->get();

            $recentIncentives = incentive_enabled() && $lecturer ? IncentiveRequest::where('lecturer_id', $lecturer->id)
                ->with(['scheme', 'claimable'])
                ->latest()
                ->take(5)
                ->get() : collect();

        } elseif ($role === 'verifikator') {
            $pendingPublications = Publication::where('verification_status', 'pending')->count();
            $pendingIpr = IntellectualProperty::where('verification_status', 'pending')->count();
            $approvedByMe = Publication::where('verified_by', $user->id)->count() + IntellectualProperty::where('verified_by', $user->id)->count();

            $stats = [
                'pending_publications' => $pendingPublications,
                'pending_ipr' => $pendingIpr,
                'total_pending' => $pendingPublications + $pendingIpr,
                'verified_by_me' => $approvedByMe,
            ];

            $recentPublications = Publication::where('verification_status', 'pending')
                ->with(['user', 'authors'])
                ->latest()
                ->take(5)
                ->get();

            $recentIpr = IntellectualProperty::where('verification_status', 'pending')
                ->with(['user', 'inventors'])
                ->latest()
                ->take(5)
                ->get();

        } else {
            // admin_lppm & pimpinan
            $totalPub = Publication::count();
            $approvedPub = Publication::where('verification_status', 'approved')->count();
            $totalIpr = IntellectualProperty::count();
            $grantedIpr = IntellectualProperty::where('djki_status', 'granted')->count();
            $totalLecturers = Lecturer::count();
            $disbursedIncentives = incentive_enabled() ? IncentiveRequest::where('status', 'disbursed')->sum('approved_amount') : 0;
            $pendingIncentives = incentive_enabled() ? IncentiveRequest::whereIn('status', ['submitted', 'verified'])->count() : 0;

            $stats = [
                'total_publications' => $totalPub,
                'approved_publications' => $approvedPub,
                'total_ipr' => $totalIpr,
                'granted_ipr' => $grantedIpr,
                'total_lecturers' => $totalLecturers,
                'disbursed_incentives' => $disbursedIncentives,
                'pending_incentives' => $pendingIncentives,
                'scopus_count' => Publication::where('indexation', 'scopus')->where('verification_status', 'approved')->count(),
                'sinta_count' => Publication::where('indexation', 'sinta')->where('verification_status', 'approved')->count(),
            ];

            $recentPublications = Publication::with(['user', 'authors'])
                ->latest()
                ->take(5)
                ->get();

            $recentIpr = IntellectualProperty::with(['user', 'inventors'])
                ->latest()
                ->take(5)
                ->get();

            $recentIncentives = incentive_enabled() ? IncentiveRequest::with(['lecturer.user', 'scheme', 'claimable'])
                ->latest()
                ->take(5)
                ->get() : collect();
        }

        // Executive Charts & Trend Visualizations (Untuk Pimpinan, Admin LPPM & Verifikator)
        $analytics = [];

        if ($role !== 'dosen') {
            $currentYear = (int) date('Y');
            $startYear = $currentYear - 4;
            $years = range($startYear, $currentYear);

            $pubByYear = Publication::query()
                ->where('verification_status', 'approved')
                ->whereBetween('publication_year', [$startYear, $currentYear])
                ->selectRaw('publication_year, COUNT(*) as total')
                ->groupBy('publication_year')
                ->pluck('total', 'publication_year');

            $iprByYear = IntellectualProperty::query()
                ->whereNotNull('application_date')
                ->whereDate('application_date', '>=', "{$startYear}-01-01")
                ->whereDate('application_date', '<=', "{$currentYear}-12-31")
                ->get(['application_date'])
                ->groupBy(fn ($item) => (int) $item->application_date->year)
                ->map->count();

            $trendPublications = [];
            $trendIpr = [];
            foreach ($years as $yr) {
                $trendPublications[] = (int) ($pubByYear[$yr] ?? 0);
                $trendIpr[] = (int) ($iprByYear[$yr] ?? 0);
            }

            // Proporsi Kategori KI (agregasi 1 query, mendukung slug Indonesia & legacy Inggris)
            $iprTypeCounts = IntellectualProperty::query()
                ->selectRaw('ipr_type, COUNT(*) as total')
                ->groupBy('ipr_type')
                ->pluck('total', 'ipr_type');

            $iprCategories = [
                'Hak Cipta' => (int) ($iprTypeCounts['hak_cipta'] ?? 0) + (int) ($iprTypeCounts['copyright'] ?? 0),
                'Paten Biasa' => (int) ($iprTypeCounts['paten'] ?? 0) + (int) ($iprTypeCounts['patent'] ?? 0),
                'Paten Sederhana' => (int) ($iprTypeCounts['paten_sederhana'] ?? 0) + (int) ($iprTypeCounts['simple_patent'] ?? 0),
                'Desain Industri' => (int) ($iprTypeCounts['desain_industri'] ?? 0) + (int) ($iprTypeCounts['industrial_design'] ?? 0),
                'Merek Dagang' => (int) ($iprTypeCounts['merek'] ?? 0) + (int) ($iprTypeCounts['trademark'] ?? 0),
            ];

            // Sebaran Capaian Terverifikasi per Fakultas (2 query SQL agregasi, tanpa loop 2×N)
            $pubFacultyCounts = DB::table('publications')
                ->join('publication_authors', 'publications.id', '=', 'publication_authors.publication_id')
                ->join('lecturers', 'publication_authors.lecturer_id', '=', 'lecturers.id')
                ->join('departments', 'lecturers.department_id', '=', 'departments.id')
                ->where('publications.verification_status', 'approved')
                ->groupBy('departments.faculty_id')
                ->selectRaw('departments.faculty_id, COUNT(DISTINCT publications.id) as total')
                ->pluck('total', 'faculty_id');

            $iprFacultyCounts = DB::table('intellectual_properties')
                ->join('ipr_inventors', 'intellectual_properties.id', '=', 'ipr_inventors.intellectual_property_id')
                ->join('lecturers', 'ipr_inventors.lecturer_id', '=', 'lecturers.id')
                ->join('departments', 'lecturers.department_id', '=', 'departments.id')
                ->where('intellectual_properties.verification_status', 'approved')
                ->groupBy('departments.faculty_id')
                ->selectRaw('departments.faculty_id, COUNT(DISTINCT intellectual_properties.id) as total')
                ->pluck('total', 'faculty_id');

            $faculties = \App\Models\Faculty::orderBy('name')->get(['id', 'code', 'name']);
            $facultyLabels = [];
            $facultyPublications = [];
            $facultyIpr = [];

            foreach ($faculties as $faculty) {
                $facultyLabels[] = $faculty->code ?? $faculty->name;
                $facultyPublications[] = (int) ($pubFacultyCounts[$faculty->id] ?? 0);
                $facultyIpr[] = (int) ($iprFacultyCounts[$faculty->id] ?? 0);
            }

            // Realisasi Anggaran Insentif (hanya query jika modul insentif aktif)
            $incentiveBudget = [
                'disbursed' => 0.0,
                'pending' => 0.0,
                'rejected' => 0.0,
            ];
            if (incentive_enabled()) {
                $budgetRows = IncentiveRequest::query()
                    ->selectRaw('status, SUM(approved_amount) as sum_approved, SUM(requested_amount) as sum_requested')
                    ->groupBy('status')
                    ->get()
                    ->keyBy('status');

                $incentiveBudget = [
                    'disbursed' => (float) ($budgetRows['disbursed']->sum_approved ?? 0),
                    'pending' => (float) ($budgetRows['submitted']->sum_requested ?? 0) + (float) ($budgetRows['verified']->sum_requested ?? 0),
                    'rejected' => (float) ($budgetRows['rejected']->sum_requested ?? 0),
                ];
            }

            // Top 5 Dosen Kontributor (hanya luaran terverifikasi / approved)
            $topLecturers = Lecturer::with(['user', 'department.faculty'])
                ->withCount([
                    'publications' => fn ($q) => $q->where('verification_status', 'approved'),
                    'intellectualProperties' => fn ($q) => $q->where('verification_status', 'approved'),
                ])
                ->orderByRaw('(publications_count + intellectual_properties_count) DESC')
                ->take(5)
                ->get()
                ->map(function ($lec) {
                    $lec->total_output = $lec->publications_count + $lec->intellectual_properties_count;

                    return $lec;
                });

            $analytics = [
                'years' => $years,
                'trend_publications' => $trendPublications,
                'trend_ipr' => $trendIpr,
                'ipr_categories' => $iprCategories,
                'faculty_labels' => $facultyLabels,
                'faculty_publications' => $facultyPublications,
                'faculty_ipr' => $facultyIpr,
                'incentive_budget' => $incentiveBudget,
                'top_lecturers' => $topLecturers,
            ];
        }

        return view('dashboard.index', compact('stats', 'recentPublications', 'recentIpr', 'recentIncentives', 'analytics', 'dashboardRole'));
    }
}


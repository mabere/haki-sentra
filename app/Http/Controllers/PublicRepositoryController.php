<?php

/**
 * @copyright Copyright (c) 2026 Ramli (ramli.baharuddin@gmail.com)
 * @license   All Rights Reserved
 */

namespace App\Http\Controllers;

use App\Models\CommunityService;
use App\Models\Faculty;
use App\Models\IntellectualProperty;
use App\Models\Publication;
use Illuminate\Http\Request;

class PublicRepositoryController extends Controller
{
    /**
     * Display public directory of approved lecturer publications (5 per page).
     */
    public function publications(Request $request)
    {
        $query = Publication::approved()
            ->with(['authors', 'user.lecturer.department.faculty']);

        if ($request->filled('q')) {
            $search = trim($request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('journal_name', 'like', "%{$search}%")
                    ->orWhere('doi', 'like', "%{$search}%")
                    ->orWhere('issn_isbn', 'like', "%{$search}%")
                    ->orWhereHas('authors', fn ($aq) => $aq->where('author_name', 'like', "%{$search}%"))
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('indexation') && $request->input('indexation') !== 'all') {
            $query->where('indexation', $request->input('indexation'));
        }

        if ($request->filled('year') && $request->input('year') !== 'all') {
            $query->where('publication_year', (int) $request->input('year'));
        }

        if ($request->filled('faculty_id') && $request->input('faculty_id') !== 'all') {
            $facultyId = (int) $request->input('faculty_id');
            $query->whereHas('user.lecturer.department', fn ($dq) => $dq->where('faculty_id', $facultyId));
        }

        $publications = $query
            ->orderByDesc('publication_year')
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $years = Publication::approved()
            ->whereNotNull('publication_year')
            ->distinct()
            ->orderByDesc('publication_year')
            ->pluck('publication_year');

        $faculties = Faculty::orderBy('name')->get(['id', 'name']);
        $totalPublications = Publication::approved()->count();
        $totalIprs = IntellectualProperty::approved()->count();
        $totalCommunityServices = CommunityService::approved()->count();

        return view('public.publications_index', compact(
            'publications',
            'years',
            'faculties',
            'totalPublications',
            'totalIprs',
            'totalCommunityServices'
        ));
    }

    /**
     * Display public directory of approved lecturer intellectual properties (5 per page).
     */
    public function ipr(Request $request)
    {
        $query = IntellectualProperty::approved()
            ->with(['inventors', 'user.lecturer.department.faculty']);

        if ($request->filled('q')) {
            $search = trim($request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('sub_type', 'like', "%{$search}%")
                    ->orWhere('application_number', 'like', "%{$search}%")
                    ->orWhere('registration_number', 'like', "%{$search}%")
                    ->orWhere('rights_holder', 'like', "%{$search}%")
                    ->orWhereHas('inventors', fn ($iq) => $iq->where('inventor_name', 'like', "%{$search}%"))
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('type') && $request->input('type') !== 'all') {
            $type = $request->input('type');
            $aliases = match ($type) {
                'hak_cipta' => ['hak_cipta', 'copyright'],
                'paten' => ['paten', 'patent'],
                'paten_sederhana' => ['paten_sederhana', 'simple_patent'],
                'merek' => ['merek', 'trademark'],
                'desain_industri' => ['desain_industri', 'industrial_design'],
                default => [$type],
            };
            $query->whereIn('ipr_type', $aliases);
        }

        if ($request->filled('djki_status') && $request->input('djki_status') !== 'all') {
            $query->where('djki_status', $request->input('djki_status'));
        }

        if ($request->filled('year') && $request->input('year') !== 'all') {
            $year = (int) $request->input('year');
            $query->where(function ($q) use ($year) {
                $q->whereYear('grant_date', $year)
                    ->orWhere(function ($q2) use ($year) {
                        $q2->whereNull('grant_date')->whereYear('application_date', $year);
                    });
            });
        }

        if ($request->filled('faculty_id') && $request->input('faculty_id') !== 'all') {
            $facultyId = (int) $request->input('faculty_id');
            $query->whereHas('user.lecturer.department', fn ($dq) => $dq->where('faculty_id', $facultyId));
        }

        $iprs = $query
            ->orderByDesc('grant_date')
            ->orderByDesc('application_date')
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $years = IntellectualProperty::approved()
            ->get(['grant_date', 'application_date'])
            ->map(fn ($item) => $item->grant_date?->year ?? $item->application_date?->year)
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        $faculties = Faculty::orderBy('name')->get(['id', 'name']);
        $totalPublications = Publication::approved()->count();
        $totalIprs = IntellectualProperty::approved()->count();
        $totalCommunityServices = CommunityService::approved()->count();

        return view('public.ipr_index', compact(
            'iprs',
            'years',
            'faculties',
            'totalPublications',
            'totalIprs',
            'totalCommunityServices'
        ));
    }

    /**
     * Display public directory of approved lecturer community services (5 per page).
     */
    public function communityServices(Request $request)
    {
        $query = CommunityService::approved()
            ->with(['members', 'user.lecturer.department.faculty']);

        if ($request->filled('q')) {
            $search = trim($request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('partner_name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%")
                    ->orWhereHas('members', fn ($mq) => $mq->where('member_name', 'like', "%{$search}%"))
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('scheme') && $request->input('scheme') !== 'all') {
            $query->where('scheme', $request->input('scheme'));
        }

        if ($request->filled('year') && $request->input('year') !== 'all') {
            $query->where('year', (int) $request->input('year'));
        }

        if ($request->filled('faculty_id') && $request->input('faculty_id') !== 'all') {
            $facultyId = (int) $request->input('faculty_id');
            $query->whereHas('user.lecturer.department', fn ($dq) => $dq->where('faculty_id', $facultyId));
        }

        $communityServices = $query
            ->orderByDesc('year')
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $years = CommunityService::approved()
            ->whereNotNull('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $faculties = Faculty::orderBy('name')->get(['id', 'name']);
        $totalPublications = Publication::approved()->count();
        $totalIprs = IntellectualProperty::approved()->count();
        $totalCommunityServices = CommunityService::approved()->count();

        return view('public.community_services_index', compact(
            'communityServices',
            'years',
            'faculties',
            'totalPublications',
            'totalIprs',
            'totalCommunityServices'
        ));
    }
}

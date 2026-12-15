<?php

/**
 * @copyright Copyright (c) 2026 Ramli (ramli.baharuddin@gmail.com)
 * @license   All Rights Reserved
 */

namespace App\Http\Controllers;

use App\Models\CommunityService;
use App\Models\CommunityServiceMember;
use App\Models\Lecturer;
use App\Models\VerificationLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CommunityServiceController extends Controller
{
    /**
     * Display a listing of community services.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = CommunityService::with(['members', 'user']);

        if ($user->isDosen() && !$user->isAdminLppm()) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('q')) {
            $search = trim($request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('partner_name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhereHas('members', fn ($mq) => $mq->where('member_name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('scheme') && $request->input('scheme') !== 'all') {
            $query->where('scheme', $request->input('scheme'));
        }

        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('verification_status', $request->input('status'));
        }

        $communityServices = $query->orderByDesc('year')->latest()->paginate(10)->withQueryString();

        return view('community_services.index', compact('communityServices'));
    }

    /**
     * Show the form for creating a new community service.
     */
    public function create()
    {
        return view('community_services.create');
    }

    /**
     * Store a newly created community service.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:1000'],
            'scheme' => ['required', 'string', 'in:' . implode(',', array_keys(CommunityService::SCHEME_LABELS))],
            'year' => ['required', 'integer', 'min:2000', 'max:' . ((int) date('Y') + 1)],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'partner_name' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'funding_source' => ['nullable', 'string', 'max:150'],
            'funding_amount' => ['nullable', 'integer', 'min:0'],
            'summary' => ['nullable', 'string', 'max:5000'],
            'output_url' => ['nullable', 'url:http,https', 'max:500'],
            'sk_file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'report_file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'members' => ['nullable', 'array'],
            'members.*.member_name' => ['required_with:members', 'string', 'max:255'],
            'members.*.member_type' => ['nullable', 'string', 'in:internal_lecturer,student,external'],
            'members.*.role' => ['nullable', 'string', 'in:ketua,anggota'],
            'members.*.lecturer_id' => ['nullable', 'integer', 'exists:lecturers,id'],
            'members.*.affiliation' => ['nullable', 'string', 'max:255'],
        ], [
            'title.required' => 'Judul kegiatan pengabdian wajib diisi.',
            'scheme.required' => 'Skema pengabdian wajib dipilih.',
            'year.required' => 'Tahun pelaksanaan wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'sk_file.mimes' => 'File SK / Surat Tugas harus berformat PDF.',
            'report_file.mimes' => 'File Laporan Akhir harus berformat PDF.',
        ]);

        $user = Auth::user();
        $skPath = $request->hasFile('sk_file')
            ? $request->file('sk_file')->store('private/community_services/sk', 'local')
            : null;
        $reportPath = $request->hasFile('report_file')
            ? $request->file('report_file')->store('private/community_services/reports', 'local')
            : null;

        DB::transaction(function () use ($validated, $user, $skPath, $reportPath) {
            $service = CommunityService::create([
                'user_id' => $user->id,
                'title' => trim($validated['title']),
                'scheme' => $validated['scheme'],
                'year' => (int) $validated['year'],
                'start_date' => $validated['start_date'] ?? null,
                'end_date' => $validated['end_date'] ?? null,
                'partner_name' => $validated['partner_name'] ?? null,
                'location' => $validated['location'] ?? null,
                'funding_source' => $validated['funding_source'] ?? null,
                'funding_amount' => isset($validated['funding_amount']) && $validated['funding_amount'] !== '' ? (int) $validated['funding_amount'] : null,
                'summary' => $validated['summary'] ?? null,
                'output_url' => $validated['output_url'] ?? null,
                'sk_file' => $skPath,
                'report_file' => $reportPath,
                'verification_status' => 'pending',
            ]);

            $this->syncMembers($service, $validated['members'] ?? [], $user);

            VerificationLog::create([
                'verifiable_type' => CommunityService::class,
                'verifiable_id' => $service->id,
                'user_id' => $user->id,
                'status_before' => 'draft',
                'status_after' => 'pending',
                'notes' => 'Kegiatan pengabdian baru didaftarkan oleh dosen pengusul.',
            ]);
        });

        return redirect()->route('dosen.community-services.index')
            ->with('success', 'Data pengabdian kepada masyarakat berhasil disimpan dan diajukan untuk verifikasi.');
    }

    /**
     * Display the specified community service.
     */
    public function show(CommunityService $communityService)
    {
        $user = Auth::user();

        if ($communityService->user_id !== $user->id && !$user->hasAnyRole(['verifikator', 'admin_lppm'])) {
            abort(403, 'Anda tidak memiliki hak untuk melihat data pengabdian ini.');
        }

        $communityService->load(['members.lecturer.department', 'verifier', 'verificationLogs.reviewer', 'revisionComments.user']);

        return view('community_services.show', compact('communityService'));
    }

    /**
     * Show the form for editing the specified community service.
     */
    public function edit(CommunityService $communityService)
    {
        $user = Auth::user();

        if (!$user->isAdminLppm() && $communityService->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki hak untuk mengedit data pengabdian ini.');
        }

        if ($communityService->verification_status === 'approved' && !$user->isAdminLppm()) {
            return redirect()->route('dosen.community-services.show', $communityService)
                ->with('info', 'Data pengabdian yang sudah disetujui tidak dapat diubah kembali.');
        }

        $communityService->load('members');

        return view('community_services.edit', compact('communityService'));
    }

    /**
     * Update the specified community service.
     */
    public function update(Request $request, CommunityService $communityService)
    {
        $user = Auth::user();

        if ($communityService->verification_status === 'approved' && !$user->isAdminLppm()) {
            abort(403, 'Data pengabdian yang sudah disetujui tidak dapat diubah.');
        }

        if (!$user->isAdminLppm() && $communityService->user_id !== $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:1000'],
            'scheme' => ['required', 'string', 'in:' . implode(',', array_keys(CommunityService::SCHEME_LABELS))],
            'year' => ['required', 'integer', 'min:2000', 'max:' . ((int) date('Y') + 1)],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'partner_name' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'funding_source' => ['nullable', 'string', 'max:150'],
            'funding_amount' => ['nullable', 'integer', 'min:0'],
            'summary' => ['nullable', 'string', 'max:5000'],
            'output_url' => ['nullable', 'url:http,https', 'max:500'],
            'sk_file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'report_file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'members' => ['nullable', 'array'],
            'members.*.member_name' => ['required_with:members', 'string', 'max:255'],
            'members.*.member_type' => ['nullable', 'string', 'in:internal_lecturer,student,external'],
            'members.*.role' => ['nullable', 'string', 'in:ketua,anggota'],
            'members.*.lecturer_id' => ['nullable', 'integer', 'exists:lecturers,id'],
            'members.*.affiliation' => ['nullable', 'string', 'max:255'],
        ]);

        $oldSkPath = null;
        $skPath = $communityService->sk_file;
        if ($request->hasFile('sk_file')) {
            $oldSkPath = $communityService->sk_file;
            $skPath = $request->file('sk_file')->store('private/community_services/sk', 'local');
        }

        $oldReportPath = null;
        $reportPath = $communityService->report_file;
        if ($request->hasFile('report_file')) {
            $oldReportPath = $communityService->report_file;
            $reportPath = $request->file('report_file')->store('private/community_services/reports', 'local');
        }

        $statusBefore = $communityService->verification_status;

        DB::transaction(function () use ($communityService, $validated, $user, $skPath, $reportPath, $statusBefore) {
            $newStatus = $statusBefore === 'revision'
                ? 'pending'
                : $statusBefore;

            $communityService->update([
                'title' => trim($validated['title']),
                'scheme' => $validated['scheme'],
                'year' => (int) $validated['year'],
                'start_date' => $validated['start_date'] ?? null,
                'end_date' => $validated['end_date'] ?? null,
                'partner_name' => $validated['partner_name'] ?? null,
                'location' => $validated['location'] ?? null,
                'funding_source' => $validated['funding_source'] ?? null,
                'funding_amount' => isset($validated['funding_amount']) && $validated['funding_amount'] !== '' ? (int) $validated['funding_amount'] : null,
                'summary' => $validated['summary'] ?? null,
                'output_url' => $validated['output_url'] ?? null,
                'sk_file' => $skPath,
                'report_file' => $reportPath,
                'verification_status' => $newStatus,
            ]);

            $communityService->members()->delete();
            $owner = $communityService->user()->with('lecturer')->first() ?? $user;
            $this->syncMembers($communityService, $validated['members'] ?? [], $owner);

            if ($statusBefore === 'revision') {
                VerificationLog::create([
                    'verifiable_type' => CommunityService::class,
                    'verifiable_id' => $communityService->id,
                    'user_id' => $user->id,
                    'status_before' => 'revision',
                    'status_after' => 'pending',
                    'notes' => 'Perbaikan data pengabdian telah dikirimkan kembali oleh dosen.',
                ]);
            }
        });

        if ($oldSkPath && Storage::disk('local')->exists($oldSkPath)) {
            Storage::disk('local')->delete($oldSkPath);
        }
        if ($oldReportPath && Storage::disk('local')->exists($oldReportPath)) {
            Storage::disk('local')->delete($oldReportPath);
        }

        return redirect()->route('dosen.community-services.show', $communityService)
            ->with('success', 'Data pengabdian kepada masyarakat berhasil diperbarui.');
    }

    /**
     * Remove the specified community service.
     */
    public function destroy(CommunityService $communityService)
    {
        $user = Auth::user();

        if (!$user->isAdminLppm() && $communityService->user_id !== $user->id) {
            abort(403);
        }

        if ($communityService->verification_status === 'approved' && !$user->isAdminLppm()) {
            return back()->with('error', 'Data pengabdian yang sudah disetujui tidak dapat dihapus.');
        }

        $localFilesToDelete = array_values(array_filter([
            $communityService->sk_file,
            $communityService->report_file,
        ]));
        $privateAttachmentsToDelete = [];

        DB::transaction(function () use ($communityService, $localFilesToDelete, &$privateAttachmentsToDelete) {
            foreach ($communityService->revisionComments as $comment) {
                if ($comment->attachment_path) {
                    $privateAttachmentsToDelete[] = $comment->attachment_path;
                }
            }
            $communityService->revisionComments()->delete();
            $communityService->members()->delete();
            $communityService->delete();

            DB::afterCommit(function () use ($localFilesToDelete, $privateAttachmentsToDelete) {
                foreach ($localFilesToDelete as $path) {
                    if ($path && Storage::disk('local')->exists($path)) {
                        Storage::disk('local')->delete($path);
                    }
                }
                foreach ($privateAttachmentsToDelete as $path) {
                    if ($path && Storage::disk('private')->exists($path)) {
                        Storage::disk('private')->delete($path);
                    }
                }
            });
        });

        return redirect()->route('dosen.community-services.index')
            ->with('success', 'Data pengabdian berhasil dihapus.');
    }

    /**
     * Securely download private SK or Report PDF.
     */
    public function downloadFile(CommunityService $communityService, string $type)
    {
        $user = Auth::user();

        if (
            $communityService->user_id !== $user->id
            && !$user->hasAnyRole(['verifikator', 'admin_lppm', 'pimpinan'])
        ) {
            abort(403, 'Anda tidak memiliki hak untuk mengakses berkas ini.');
        }

        $path = match ($type) {
            'sk' => $communityService->sk_file,
            'report' => $communityService->report_file,
            default => null,
        };

        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404, 'Berkas tidak ditemukan.');
        }

        return Storage::disk('local')->download($path, basename($path), [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Persist community service team members (fallback to submitting user if empty).
     */
    private function syncMembers(CommunityService $service, array $members, $user): void
    {
        $filtered = array_values(array_filter($members, fn ($m) => !empty(trim($m['member_name'] ?? ''))));

        if (empty($filtered)) {
            CommunityServiceMember::create([
                'community_service_id' => $service->id,
                'lecturer_id' => $user->lecturer?->id,
                'member_name' => $user->lecturer ? $user->lecturer->full_name : $user->name,
                'member_type' => 'internal_lecturer',
                'role' => 'ketua',
                'member_order' => 1,
                'affiliation' => app_setting('institution_short_name', 'Universitas'),
            ]);

            return;
        }

        foreach ($filtered as $idx => $member) {
            CommunityServiceMember::create([
                'community_service_id' => $service->id,
                'lecturer_id' => !empty($member['lecturer_id']) ? (int) $member['lecturer_id'] : null,
                'member_name' => trim($member['member_name']),
                'member_type' => $member['member_type'] ?? 'internal_lecturer',
                'role' => $member['role'] ?? ($idx === 0 ? 'ketua' : 'anggota'),
                'member_order' => $idx + 1,
                'affiliation' => !empty($member['affiliation']) ? trim($member['affiliation']) : null,
            ]);
        }
    }
}

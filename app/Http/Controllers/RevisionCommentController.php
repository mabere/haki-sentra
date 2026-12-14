<?php

/**
 * @copyright Copyright (c) 2026 Ramli (ramli.baharuddin@gmail.com)
 * @license   All Rights Reserved
 */

namespace App\Http\Controllers;

use App\Models\CommunityService;
use App\Models\IncentiveRequest;
use App\Models\IntellectualProperty;
use App\Models\Publication;
use App\Models\RevisionComment;
use App\Models\VerificationLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RevisionCommentController extends Controller
{
    /**
     * Store a new revision comment or response in the interactive thread.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'verifiable_type' => ['required', 'string', 'in:ipr,publication,incentive,community_service'],
            'verifiable_id' => ['required', 'integer'],
            'comment' => ['required', 'string', 'max:3000'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip,png,jpg,jpeg', 'max:10240'],
            'mark_as_resubmitted' => ['nullable'],
            'mark_as_revision_request' => ['nullable'],
        ]);

        if ($validated['verifiable_type'] === 'incentive' && !incentive_enabled()) {
            abort(404);
        }

        $user = Auth::user();
        $target = match ($validated['verifiable_type']) {
            'ipr' => IntellectualProperty::findOrFail($validated['verifiable_id']),
            'publication' => Publication::findOrFail($validated['verifiable_id']),
            'incentive' => IncentiveRequest::findOrFail($validated['verifiable_id']),
            'community_service' => CommunityService::findOrFail($validated['verifiable_id']),
        };

        // Authorization check (financial incentives are strictly restricted to owner & Admin LPPM)
        $isIncentive = $validated['verifiable_type'] === 'incentive';
        $isOwner = $isIncentive
            ? ($user->lecturer && (int) $target->lecturer_id === (int) $user->lecturer->id)
            : ((int) $target->user_id === (int) $user->id);

        $canManage = $isIncentive
            ? $user->isAdminLppm()
            : ($user->isVerifikator() || $user->isAdminLppm());

        if (!$isOwner && !$canManage) {
            abort(403, 'Anda tidak memiliki hak untuk berpartisipasi pada catatan usulan ini.');
        }

        $statusBefore = (string) ($isIncentive ? $target->status : $target->verification_status);
        $wantsResubmit = $request->boolean('mark_as_resubmitted') && $isOwner;
        $wantsRevision = $request->boolean('mark_as_revision_request') && $canManage;

        if ($wantsResubmit && $statusBefore !== 'revision') {
            return back()->withErrors(['comment' => 'Pengajuan ulang hanya dapat dilakukan pada usulan berstatus Revisi.']);
        }

        if ($wantsRevision && in_array($statusBefore, ['approved', 'rejected', 'disbursed'], true)) {
            return back()->withErrors(['comment' => 'Usulan dengan status final tidak dapat dialihkan kembali ke Revisi.']);
        }

        // Upload attachment if provided
        $attachmentPath = null;
        $attachmentName = null;
        $attachmentType = null;
        $attachmentSize = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $rawName = basename($file->getClientOriginalName());
            $attachmentName = preg_replace('/[^A-Za-z0-9._ -]/', '_', $rawName) ?: 'lampiran';
            $attachmentType = strtoupper($file->getClientOriginalExtension());
            $sizeInBytes = $file->getSize();
            $attachmentSize = $sizeInBytes >= 1048576
                ? number_format($sizeInBytes / 1048576, 1) . ' MB'
                : number_format($sizeInBytes / 1024, 0) . ' KB';

            $attachmentPath = $file->store('revision_attachments', 'private');
        }

        $flashMessage = 'Catatan tanggapan berhasil dikirimkan ke dalam thread riwayat usulan.';

        DB::transaction(function () use (
            $target,
            $user,
            $validated,
            $attachmentPath,
            $attachmentName,
            $attachmentType,
            $attachmentSize,
            $isIncentive,
            $statusBefore,
            $wantsResubmit,
            $wantsRevision,
            &$flashMessage
        ) {
            RevisionComment::create([
                'verifiable_type' => get_class($target),
                'verifiable_id' => $target->id,
                'user_id' => $user->id,
                'comment' => $validated['comment'],
                'attachment_path' => $attachmentPath,
                'attachment_name' => $attachmentName,
                'attachment_type' => $attachmentType,
                'attachment_size' => $attachmentSize,
            ]);

            if ($wantsResubmit) {
                $statusAfter = $isIncentive ? 'submitted' : 'pending';

                if ($isIncentive) {
                    $target->update(['status' => $statusAfter]);
                } else {
                    $target->update(['verification_status' => $statusAfter]);
                }

                VerificationLog::create([
                    'verifiable_type' => get_class($target),
                    'verifiable_id' => $target->id,
                    'user_id' => $user->id,
                    'status_before' => $statusBefore,
                    'status_after' => $statusAfter,
                    'notes' => 'Dosen telah menindaklanjuti catatan revisi dan mengajukan ulang berkas perbaikan.',
                ]);

                $flashMessage = 'Tanggapan dan berkas revisi berhasil dikirim. Status usulan telah diajukan ulang ke Verifikator.';
            } elseif ($wantsRevision) {
                if ($isIncentive) {
                    $target->update(['status' => 'revision', 'notes' => $validated['comment']]);
                } else {
                    $target->update(['verification_status' => 'revision', 'verification_note' => $validated['comment']]);
                }

                VerificationLog::create([
                    'verifiable_type' => get_class($target),
                    'verifiable_id' => $target->id,
                    'user_id' => $user->id,
                    'status_before' => $statusBefore,
                    'status_after' => 'revision',
                    'notes' => 'Verifikator meminta perbaikan berkas: ' . $validated['comment'],
                ]);

                $flashMessage = 'Catatan revisi berhasil ditambahkan dan status usulan telah dialihkan ke Revisi.';
            }
        });

        return back()->with('success', $flashMessage);
    }

    /**
     * Download attachment file securely.
     */
    public function downloadAttachment(RevisionComment $comment): StreamedResponse
    {
        $user = Auth::user();
        $target = $comment->verifiable;

        if (!$target) {
            abort(404, 'Data usulan tidak ditemukan.');
        }

        $isIncentive = $comment->verifiable_type === IncentiveRequest::class;
        if ($isIncentive && !incentive_enabled()) {
            abort(404);
        }

        $isOwner = $isIncentive
            ? ($user->lecturer && (int) $target->lecturer_id === (int) $user->lecturer->id)
            : ((int) $target->user_id === (int) $user->id);

        $canManage = $isIncentive
            ? $user->isAdminLppm()
            : ($user->isVerifikator() || $user->isAdminLppm());

        if (!$isOwner && !$canManage) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunduh lampiran revisi ini.');
        }

        if (!$comment->attachment_path || !Storage::disk('private')->exists($comment->attachment_path)) {
            abort(404, 'Berkas lampiran tidak ditemukan di server penyimpanan.');
        }

        $rawName = basename($comment->attachment_name ?: $comment->attachment_path);
        $fileName = preg_replace('/[^A-Za-z0-9._-]/', '_', $rawName) ?: 'lampiran';

        return Storage::disk('private')->download($comment->attachment_path, $fileName, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}

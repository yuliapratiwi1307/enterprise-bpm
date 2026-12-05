<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/** SJR V5.6: isolated, atomic full-project handoff. No PROD-02..09 mutations. */
class SjrMultiItemHandoffController extends Controller
{
    public const PRODUCTION_ROLES = ['PRODUCTION', 'PRODUCTION_ADMIN', 'PRODUCTION_MANAGER', 'ADMIN_PRODUKSI', 'MANAGER_PRODUKSI', 'ASST_MANAGER_PRODUKSI', 'ASSISTANT_MANAGER_PRODUKSI', 'PRODUKSI'];

    private function environment(): void
    {
        abort_unless(\App\Services\OperationalDatabaseGuard::allows(), 403, 'Koneksi database SJR tidak diizinkan.');
        abort_unless(Schema::hasTable('sjr_multi_item_handoffs') && Schema::hasTable('sjr_job_items') && Schema::hasTable('sjr_item_design_submissions'), 503, 'Migrasi SJR V5.6 belum dijalankan.');
    }

    private function marketing(Request $request): void
    {
        $this->environment();
        abort_unless($request->user() && $request->user()->roles()->where('code', 'MARKETING')->exists(), 403);
    }

    private function production(Request $request): void
    {
        $this->environment();
        abort_unless($request->user() && $request->user()->roles()->whereIn('code', self::PRODUCTION_ROLES)->exists(), 403);
    }

    public function send(Request $request, int $job)
    {
        $this->marketing($request);
        $result = DB::transaction(function () use ($request, $job) {
            $record = DB::table('sjr_jobs')->where('id', $job)->lockForUpdate()->first();
            abort_unless($record && (int) $record->marketing_user_id === (int) $request->user()->id, 404);
            $handoff = DB::table('sjr_multi_item_handoffs')->where('sjr_job_id', $record->id)->lockForUpdate()->first();
            $review = $handoff ? DB::table('sjr_multi_item_brief_reviews')->where('handoff_id', $handoff->id)->first() : null;
            if ($handoff && $review?->decision !== 'CLARIFICATION') {
                throw ValidationException::withMessages(['job' => 'Project ini sudah pernah dikirim ke Produksi.']);
            }
            $answer = trim((string)($request->validate(['clarification_answer' => 'nullable|string|max:3000'])['clarification_answer'] ?? ''));
            if ($handoff && $answer === '') throw ValidationException::withMessages(['clarification_answer' => 'Jawaban klarifikasi wajib diisi.']);

            if ($record->status !== 'MULTI_ITEM_PENDING') {
                throw ValidationException::withMessages(['job' => 'Status Project tidak dapat dikirim. Muat ulang halaman.']);
            }
            $items = DB::table('sjr_job_items')->where('sjr_job_id', $record->id)->orderBy('item_index')->lockForUpdate()->get();
            if ($items->isEmpty()) {
                throw ValidationException::withMessages(['items' => 'Project tidak memiliki item.']);
            }
            $payload = [];
            foreach ($items as $item) {
                $submission = null;
                if ($item->requires_designer) {
                    if ($item->design_state !== 'APPROVED') {
                        throw ValidationException::withMessages(['items' => 'Semua desain item harus disetujui Marketing terlebih dahulu.']);
                    }
                    $submission = DB::table('sjr_item_design_submissions')
                        ->where('sjr_job_item_id', $item->id)->where('state', 'IN_REVIEW')
                        ->orderByDesc('version')->first();
                    // Review evidence is mandatory, and ties the latest submitted version to the approval.
                    if (!$submission || !DB::table('sjr_item_design_reviews')->where('submission_id', $submission->id)->where('decision', 'APPROVED')->exists()) {
                        throw ValidationException::withMessages(['items' => 'Persetujuan desain item tidak memiliki bukti review versi terbaru.']);
                    }
                }
                $payload[] = [
                    'item_id' => $item->id,
                    'index' => $item->item_index,
                    'name' => $item->item_name,
                    'dimensions' => $item->dimensions,
                    'dimension_unit' => $item->dimension_unit,
                    'quantity' => $item->quantity,
                    'requires_designer' => (bool) $item->requires_designer,
                    'approved_submission_id' => $submission?->id,
                    'approved_version' => $submission?->version
                ];
            }
            $now = now();
            $snapshot = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            $notificationKey = 'handoff';
            if ($handoff) {
                $revision = 1 + DB::table('sjr_clarification_revisions')->where('handoff_id', $handoff->id)->count();
                DB::table('sjr_clarification_revisions')->insert([
                    'handoff_id' => $handoff->id,
                    'revision' => $revision,
                    'question' => $review->note,
                    'answer' => $answer,
                    'before_json' => $handoff->item_snapshot_json,
                    'after_json' => $snapshot,
                    'sent_by' => $request->user()->id,
                    'created_at' => $now,
                ]);
                DB::table('sjr_multi_item_handoffs')->where('id', $handoff->id)->update(['item_snapshot_json' => $snapshot, 'sent_by' => $request->user()->id, 'sent_at' => $now, 'updated_at' => $now]);
                DB::table('sjr_multi_item_brief_reviews')->where('handoff_id', $handoff->id)->delete();
                $notificationKey = 'revision-' . $revision;
            } else {
                DB::table('sjr_multi_item_handoffs')->insert([
                    'sjr_job_id' => $record->id,
                    'sent_by' => $request->user()->id,
                    'item_snapshot_json' => $snapshot,
                    'sent_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
            DB::table('sjr_jobs')->where('id', $record->id)->update(['status' => 'MULTI_ITEM_SENT', 'updated_at' => $now]);

            \App\Services\SjrNotificationService::emit('HANDOFF', $handoff ? 'Jawaban klarifikasi diterima; periksa ulang brief.' : 'Project baru diserahkan ke Production.', $notificationKey, (int)$record->id, 'production');
            \App\Services\SjrNotificationService::emit('HANDOFF', $handoff ? 'Klarifikasi berhasil dikirim ulang.' : 'Project berhasil diserahkan ke Production.', $notificationKey, (int)$record->id, 'marketing');
            return ['job_number' => $record->job_number, 'items' => count($payload), 'status' => 'MULTI_ITEM_SENT'];
        }, 3);

        return response()->json(['message' => 'Seluruh Project berhasil dikirim ke Production Inbox Multi-Item.', 'result' => $result])->header('Cache-Control', 'private, no-store');
    }

    public function download(Request $request, string $jobNumber, int $file)
    {
        $this->production($request);
        $record = DB::table('sjr_multi_item_handoffs as h')->join('sjr_jobs as j', 'j.id', '=', 'h.sjr_job_id')
            ->where('j.job_number', $jobNumber)->select('j.id')->first();
        abort_unless($record, 404);
        $attachment = DB::table('sjr_attachments')->where('sjr_job_id', $record->id)->where('id', $file)->first();
        abort_unless($attachment && Storage::disk('local')->exists($attachment->storage_path), 404);

        return Storage::disk('local')->download($attachment->storage_path, $attachment->original_name, ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }

    public function preview(Request $request, string $jobNumber, int $preview)
    {
        $this->production($request);
        $found = DB::table('sjr_item_previews as p')->join('sjr_job_items as i', 'i.id', '=', 'p.sjr_job_item_id')
            ->join('sjr_jobs as j', 'j.id', '=', 'i.sjr_job_id')
            ->join('sjr_multi_item_handoffs as h', 'h.sjr_job_id', '=', 'j.id')
            ->where('j.job_number', $jobNumber)->where('p.id', $preview)
            ->select('p.storage_path', 'p.mime_type')->first();
        abort_unless($found && Storage::disk('local')->exists($found->storage_path), 404);

        return response()->file(
            Storage::disk('local')->path($found->storage_path),
            ['Content-Type' => $found->mime_type, 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']
        );
    }

    public function designFile(Request $request, string $jobNumber, int $file)
    {
        $this->production($request);
        $record = DB::table('sjr_multi_item_handoffs as h')->join('sjr_jobs as j', 'j.id', '=', 'h.sjr_job_id')
            ->where('j.job_number', $jobNumber)->select('h.item_snapshot_json')->first();
        abort_unless($record, 404);
        $approvedIds = collect(json_decode($record->item_snapshot_json, true, 512, JSON_THROW_ON_ERROR))
            ->pluck('approved_submission_id')->filter()->values()->all();
        $attachment = DB::table('sjr_item_design_files')->whereIn('submission_id', $approvedIds)->where('id', $file)->first();
        abort_unless($attachment && Storage::disk('local')->exists($attachment->storage_path), 404);

        return Storage::disk('local')->download($attachment->storage_path, $attachment->original_name, ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }

    public function inbox(Request $request)
    {
        $this->production($request);
        // SJR_UNIFIED_PRODUCTION_V3: legacy URL resolves to the main workspace.
        if ($request->routeIs('sjr.production.multi.inbox')) {
            $request->session()->reflash();
            return redirect()->route('dashboard', ['workspace' => 'production']);
        }
        $jobs = DB::table('sjr_multi_item_handoffs as h')->join('sjr_jobs as j', 'j.id', '=', 'h.sjr_job_id')
            ->select('j.job_number', 'j.job_title', 'j.client_name', 'j.target_date', 'j.id', 'h.sent_at', 'h.id as handoff_id')
            ->orderByDesc('h.sent_at')->get();
        $briefReviews = DB::table('sjr_multi_item_brief_reviews')->get()->keyBy('handoff_id');

        $technicalFinalizations = DB::table('sjr_multi_item_technical_finalizations')->whereIn('handoff_id', $jobs->pluck('handoff_id'))->get()->keyBy('handoff_id');
        return view('sjr.multi-item-production-inbox', compact('jobs', 'briefReviews', 'technicalFinalizations'));
    }

    public function decideAlternative(Request $request, int $proposal)
    {
        abort_unless(\App\Services\OperationalDatabaseGuard::allows(), 403, 'Koneksi database SJR tidak diizinkan.');
        abort_unless(Schema::hasTable('sjr_alternative_material_proposals'), 503, 'Migration alternatif material belum dijalankan.');
        abort_unless($request->user() && $request->user()->roles()->whereIn('code', self::PRODUCTION_ROLES)->exists(), 403);

        $data = $request->validate([
            'decision' => ['required', 'in:APPROVED,REJECTED'],
            'decision_reason' => ['nullable', 'required_if:decision,REJECTED', 'string', 'max:3000'],
        ]);

        $jobNumber = DB::transaction(function () use ($request, $proposal, $data) {
            $proposalRow = DB::table('sjr_alternative_material_proposals')->where('id', $proposal)->lockForUpdate()->first();
            abort_unless($proposalRow, 404);
            if ($proposalRow->status !== 'PENDING') {
                throw ValidationException::withMessages(['decision' => 'Usulan material ini sudah diputuskan.']);
            }

            $finalization = DB::table('sjr_multi_item_technical_finalizations')->where('id', $proposalRow->finalization_id)->lockForUpdate()->first();
            abort_unless($finalization && in_array($finalization->state, ['PENDING_PROCUREMENT', 'PRODUCTION_REVIEW'], true), 404);

            $now = now();
            DB::table('sjr_alternative_material_proposals')->where('id', $proposal)->update([
                'status' => $data['decision'],
                'decided_by' => $request->user()->id,
                'decided_at' => $now,
                'decision_reason' => trim((string) ($data['decision_reason'] ?? '')) ?: null,
                'updated_at' => $now,
            ]);

            if ($data['decision'] === 'REJECTED' && Schema::hasTable(\App\Services\SjrProcurementItemReview::TABLE)) {
                $snapshot = json_decode($finalization->technical_snapshot_json, true, 512, JSON_THROW_ON_ERROR);
                $row = (int) $proposalRow->row_number;
                foreach ($snapshot as $item) {
                    $count = count($item['materials'] ?? []);
                    if ($row > $count) {
                        $row -= $count;
                        continue;
                    }
                    $returned = DB::table(\App\Services\SjrProcurementItemReview::TABLE)
                        ->where('finalization_id', $finalization->id)->where('item_id', $item['item_id'])
                        ->whereNull('returned_at')->update(['returned_at' => $now]);
                    if ($returned) {
                        DB::table('sjr_multi_item_technical_finalizations')->where('id', $finalization->id)
                            ->update(['state' => 'PENDING_PROCUREMENT', 'updated_at' => $now]);
                    }
                    break;
                }
            }

            return DB::table('sjr_multi_item_handoffs as h')
                ->join('sjr_jobs as j', 'j.id', '=', 'h.sjr_job_id')
                ->where('h.id', $finalization->handoff_id)->value('j.job_number');
        }, 3);

        return redirect()->route('dashboard', ['production_job' => $jobNumber])
            ->with('sjr_alternative_success', 'Keputusan usulan material alternatif berhasil disimpan.');
    }

    public function show(Request $request, string $jobNumber)
    {
        $this->production($request);
        $record = DB::table('sjr_multi_item_handoffs as h')->join('sjr_jobs as j', 'j.id', '=', 'h.sjr_job_id')
            ->where('j.job_number', $jobNumber)->select('j.*', 'h.item_snapshot_json', 'h.sent_at', 'h.id as handoff_id')->first();
        abort_unless($record, 404);
        if ($request->routeIs('sjr.production.multi.show')) {
            // Preserve review/save success and validation errors across legacy redirects.
            $request->session()->reflash();
            return redirect()->route('dashboard', ['production_job' => $jobNumber]);
        }
        $items = json_decode($record->item_snapshot_json, true, 512, JSON_THROW_ON_ERROR);
        $approvedIds = collect($items)->pluck('approved_submission_id')->filter()->values()->all();
        $designFiles = DB::table('sjr_item_design_files')->whereIn('submission_id', $approvedIds)->orderBy('id')->get()->groupBy('submission_id');
        $attachments = DB::table('sjr_attachments')->where('sjr_job_id', $record->id)->orderBy('id')->get();
        $previews = DB::table('sjr_item_previews as p')->join('sjr_job_items as i', 'i.id', '=', 'p.sjr_job_item_id')
            ->where('i.sjr_job_id', $record->id)->select('p.id', 'p.sjr_job_item_id', 'p.original_name')->get()->groupBy('sjr_job_item_id');
        $briefReview = DB::table('sjr_multi_item_brief_reviews')->where('handoff_id', $record->handoff_id)->first();
        $briefHistory = DB::table('sjr_multi_item_brief_review_events as e')
            ->leftJoin('users as u', 'u.id', '=', 'e.reviewed_by')
            ->where('e.handoff_id', $record->handoff_id)
            ->orderByDesc('e.id')->select('e.*', 'u.name as reviewer_name')->get();
        $canBriefReview = $request->user()->roles()->whereIn('code', ['ASST_MANAGER_PRODUKSI', 'ASSISTANT_MANAGER_PRODUKSI'])->exists();
        abort_unless(Schema::hasTable('sjr_multi_item_technical_drafts'), 503, 'Migrasi SJR V5.7.2 belum dijalankan.');
        $technicalDrafts = DB::table('sjr_multi_item_technical_drafts')->where('handoff_id', $record->handoff_id)->get()->keyBy('sjr_job_item_id');
        abort_unless(Schema::hasTable('sjr_multi_item_technical_finalizations'), 503, 'Migrasi V5.8.2 belum dijalankan.');
        $technicalFinalization = DB::table('sjr_multi_item_technical_finalizations')->where('handoff_id', $record->handoff_id)->first();
        $alternativeProposals = collect();
        $alternativeRows = [];

// SJR_ALTERNATIVE_GLOBAL_ROW_MAPPING_V1
// Samakan nomor baris Production dengan row_number Procurement.
if ($technicalFinalization) {
    $frozenItems = json_decode(
        $technicalFinalization->technical_snapshot_json ?? '[]',
        true,
        512,
        JSON_THROW_ON_ERROR
    ) ?: [];

    $globalMaterialRow = 0;

    foreach ($frozenItems as $frozenItem) {
        $frozenItemId = (string) ($frozenItem['item_id'] ?? '');

        foreach ($frozenItem['materials'] ?? [] as $materialIndex => $material) {
            $globalMaterialRow++;

            if ($frozenItemId !== '') {
                $alternativeRows[$frozenItemId][$materialIndex]
                    = $globalMaterialRow;
            }
        }
    }
}

$alternativeHistory = collect();
        if ($technicalFinalization && Schema::hasTable('sjr_alternative_material_proposals')) {
            $rows = DB::table('sjr_alternative_material_proposals as p')
                ->leftJoin('users as proposed_user', 'proposed_user.id', '=', 'p.proposed_by')
                ->leftJoin('users as decided_user', 'decided_user.id', '=', 'p.decided_by')
                ->where('p.finalization_id', $technicalFinalization->id)
                ->select('p.*', 'proposed_user.name as proposed_name', 'decided_user.name as decided_name')
                ->orderBy('p.id')
                ->get();
            $alternativeHistory = $rows->groupBy('row_number');
            $alternativeProposals = $rows->keyBy('row_number');
        }
        $procurementSubmissions = $technicalFinalization
            ? \App\Services\SjrProcurementItemReview::sent($technicalFinalization->id)
            : collect();
        $phSender = $technicalFinalization ? DB::table('users')->where('id', $technicalFinalization->finalized_by)->value('name') : null;
        $technicalReady = $briefReview && $briefReview->decision === 'CLEAR';
        $canEditTechnical = $technicalReady && $canBriefReview && !$technicalFinalization;

        $latestClarificationRevision = DB::table('sjr_clarification_revisions')->where('handoff_id', $record->handoff_id)->orderByDesc('revision')->first();
        $projectActivity = \App\Services\SjrProjectActivityTimeline::forAuthorizedHandoff((int)$record->handoff_id);
        $mm05Options = app(\App\Services\MmSjrMaterialCatalog::class)->options();
        return view($request->routeIs('sjr.production.multi.tabler-preview') ? 'sjr.multi-item-production-detail-tabler' : 'sjr.multi-item-production-detail', compact('record', 'items', 'attachments', 'previews', 'designFiles', 'briefReview', 'briefHistory', 'canBriefReview', 'technicalDrafts', 'technicalReady', 'canEditTechnical', 'technicalFinalization', 'mm05Options', 'phSender', 'projectActivity', 'latestClarificationRevision', 'alternativeProposals', 'alternativeRows', 'alternativeHistory', 'procurementSubmissions'));
    }
}

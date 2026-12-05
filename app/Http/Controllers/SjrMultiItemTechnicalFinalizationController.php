<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

/** V5.8.2: atomic, project-wide technical finalization, WITHOUT launching HPP. */
class SjrMultiItemTechnicalFinalizationController extends Controller
{
    public function store(Request $request, string $jobNumber)
    {
        abort_unless(\App\Services\OperationalDatabaseGuard::allows(), 403, 'Koneksi database SJR tidak diizinkan.');
        abort_unless(Schema::hasTable('sjr_multi_item_technical_finalizations'), 503, 'Jalankan migration V5.8.2 yang terisolasi.');
        abort_unless($request->user() && $request->user()->roles()->whereIn('code', ['ASST_MANAGER_PRODUKSI', 'ASSISTANT_MANAGER_PRODUKSI'])->exists(), 403);
        $request->validate(['confirm' => ['required', 'accepted'], 'draft_revision'=>['required','string','size:64']]);
        abort_unless(Schema::hasColumn('sjr_multi_item_technical_finalizations','project_leadtime_days'),503,'Migration handover belum dijalankan.');

        DB::transaction(function()use($request, $jobNumber) {
            $job = DB::table('sjr_jobs')->where('job_number', $jobNumber)->first();
            abort_unless($job, 404);
            // Same handoff row lock as technical draft saves: serializes save and finalization.
            $handoff = DB::table('sjr_multi_item_handoffs')->where('sjr_job_id', $job->id)->lockForUpdate()->first();
            abort_unless($handoff, 404);
            if (DB::table('sjr_multi_item_technical_finalizations')->where('handoff_id', $handoff->id)->exists()) {
                throw ValidationException::withMessages(['finalize' => 'Persiapan teknis sudah difinalisasi dan terkunci.']);
            }
            $review = DB::table('sjr_multi_item_brief_reviews')->where('handoff_id', $handoff->id)->first();
            if (!$review || $review->decision !== 'CLEAR') {
                throw ValidationException::withMessages(['finalize' => 'Brief belum dinyatakan cukup jelas.']);
            }
            $snapshot = json_decode($handoff->item_snapshot_json, true, 512, JSON_THROW_ON_ERROR);
            if (! is_array($snapshot) || count($snapshot) < 1) {
                throw ValidationException::withMessages(['finalize' => 'Snapshot item proyek kosong.']);
            }
            $itemIds = array_map(fn($item) => $item['item_id'] ?? null, $snapshot);
            if (in_array(null, $itemIds, true) || count(array_unique($itemIds)) !== count($itemIds)) {
                throw ValidationException::withMessages(['finalize' => 'Snapshot item proyek tidak valid.']);
            }
            $actualIds = DB::table('sjr_job_items')->where('sjr_job_id', $job->id)->orderBy('id')->pluck('id')->map(fn($id) => (int) $id)->all();
            $expectedIds = array_map('intval', $itemIds);
            sort($actualIds);
            sort($expectedIds);
            if ($actualIds !== $expectedIds) {
                throw ValidationException::withMessages(['finalize' => 'Daftar item berubah sejak handoff. Finalisasi ditolak.']);
            }
            $drafts = DB::table('sjr_multi_item_technical_drafts')->where('handoff_id', $handoff->id)->orderBy('sjr_job_item_id')->lockForUpdate()->get()->keyBy('sjr_job_item_id');
            if ($drafts->count() !== count($snapshot)) {
                throw ValidationException::withMessages(['finalize' => 'Semua item wajib memiliki draft persiapan teknis tersimpan.']);
            }
            if (!hash_equals(\App\Services\SjrTechnicalReadiness::revision($drafts),(string)$request->input('draft_revision'))) throw ValidationException::withMessages(['finalize'=>'Draft berubah sejak halaman dibuka. Muat ulang dan periksa kembali.']);
            $catalog = collect(app(\App\Services\MmSjrMaterialCatalog::class)->options())->keyBy('id')->all();
            $captured = [];
            foreach ($snapshot as $item) {
                $id = (int) $item['item_id'];
                $draft = $drafts->get($id);
                if (!$draft) {
                    throw ValidationException::withMessages(['finalize' => 'Draft item belum lengkap.']);
                }
                $materials = json_decode($draft->materials_json, true, 512, JSON_THROW_ON_ERROR);
                $processes = json_decode($draft->processes_json, true, 512, JSON_THROW_ON_ERROR);
                $checks = \App\Services\SjrTechnicalReadiness::checks($item,$draft);
                if (!\App\Services\SjrTechnicalReadiness::ready($checks)) {
                    throw ValidationException::withMessages(['finalize'=>array_values(array_filter($checks))]);
                }
                // Price references are server-sourced; missing prices remain null.
                foreach ($materials as &$material) {
                    $reference = $catalog[(int)($material['material_variant_id'] ?? 0)] ?? null;
                    $material['procurement_reference'] = \App\Services\SjrProjectEstimate::material($material,$reference);
                }
                unset($material);
                $captured[] = ['item_id' => $id, 'item_index' => $item['index'], 'item_name'=>$item['name']??$item['item_name']??('Item '.$item['index']), 'item_quantity'=>$item['quantity']??null, 'draft_id' => $draft->id, 'materials' => $materials, 'processes' => $processes, 'no_process_required' => \App\Services\SjrTechnicalReadiness::noProcess($draft), 'notes' => $draft->instructions, 'notes_html' => $draft->instructions_html ?? null, 'notes_attachments' => json_decode($draft->notes_attachments_json ?? '[]', true) ?: [], 'leadtime_days' => (int) $draft->leadtime_days, 'leadtime_note' => $draft->leadtime_note, 'saved_at' => $draft->saved_at];
            }
            $now = now();
            DB::table('sjr_multi_item_technical_finalizations')->insert([
                'handoff_id' => $handoff->id, 'state' => 'PENDING_PROCUREMENT', 'project_leadtime_days'=>null, 'item_count' => count($captured),
                'technical_snapshot_json' => json_encode($captured, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                'finalized_by' => $request->user()->id, 'finalized_at' => $now, 'created_at' => $now, 'updated_at' => $now,
            ]);

            // Permintaan material baru diterbitkan atomik setelah snapshot teknis terkunci.
            if (Schema::hasTable('sjr_material_requests')) {
                foreach ($captured as $capturedItem) {
                    foreach (($capturedItem['materials'] ?? []) as $materialIndex => $material) {
                        if (($material['source_type'] ?? null) !== 'new_material_request') continue;
                        $exists = DB::table('sjr_material_requests')->where('handoff_id', $handoff->id)->where('sjr_job_item_id', $capturedItem['item_id'])->where('material_index', $materialIndex)->exists();
                        if ($exists) continue;
                        $requestId = DB::table('sjr_material_requests')->insertGetId([
                            'handoff_id' => $handoff->id, 'sjr_job_id' => $job->id, 'sjr_job_item_id' => $capturedItem['item_id'],
                            'technical_draft_id' => $capturedItem['draft_id'], 'material_index' => $materialIndex, 'material_name' => $material['name'],
                            'material_payload_json' => json_encode($material, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), 'status' => 'SUBMITTED',
                            'submitted_by' => $request->user()->id, 'submitted_at' => $now, 'created_at' => $now, 'updated_at' => $now,
                        ]);
                        DB::table('sjr_material_requests')->where('id', $requestId)->update(['request_no' => 'MR-SJR-'.$now->format('Ymd').'-'.str_pad((string)$requestId, 6, '0', STR_PAD_LEFT)]);
                        \App\Services\SjrNotificationService::emit('MATERIAL_REQUEST_CREATED', 'Permintaan material baru diterbitkan.', (string)$requestId, (int)$job->id, 'production', (int)$capturedItem['item_id']);
                    }
                }
            }
            \App\Services\SjrNotificationService::emit('PENDING_PROCUREMENT', 'Project diterima untuk verifikasi harga dan ketersediaan material.', 'handover', $jobNumber, 'procurement');
            \App\Services\SjrNotificationService::emit('PENDING_PROCUREMENT', 'Persiapan teknis telah dikirim ke Procurement.', 'handover', $jobNumber, 'marketing');
            \App\Services\SjrNotificationService::emit('PENDING_PROCUREMENT', 'Persiapan teknis telah dikirim ke Procurement.', 'handover', $jobNumber, 'production');
        }, 3);

        return redirect()->route('sjr.production.multi.show', $jobNumber)->with('sjr_technical_success', 'Seluruh item berhasil dikunci dan dikirim ke Procurement. Harga belum terverifikasi; HPP belum dijalankan.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Support\SjrBriefHtml;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** SJR V5.2 multi-item API. Does not change the legacy SJR store/workflow. */
class SjrMultiItemController extends Controller
{
    private function guard(Request $request): void
    {
        abort_unless(\App\Services\OperationalDatabaseGuard::allows(), 403, 'Koneksi database SJR tidak diizinkan.');
        abort_unless($request->user() && $request->user()->roles()->where('code', 'MARKETING')->exists(), 403);
        abort_unless(Schema::hasColumn('sjr_jobs', 'brief_details_html'), 503, 'Migrasi Rich Text V5.4.2 belum tersedia.');
        abort_unless(Schema::hasTable('sjr_jobs') && Schema::hasTable('sjr_job_items') && Schema::hasTable('sjr_item_previews') && Schema::hasTable('sjr_attachments'), 503, 'Migrasi V5.2 belum tersedia.');
    }

    public function store(Request $request)
    {
        $this->guard($request);
        $input = $request->validate([
            'client' => 'required|string|max:200', 'title' => 'required|string|max:250',
            'pic' => 'nullable|string|max:200', 'deadline' => 'required|date|after_or_equal:today',
            'details' => 'required|string|max:10000', 'details_html' => 'nullable|string|max:50000', 'details_html_b64' => 'nullable|string|max:120000', 'notes' => 'nullable|string|max:2000',
            'items' => 'required|array|min:1|max:100',
            'items.*.name' => 'required|string|max:250',
            'items.*.dimensions' => 'required|string|max:150',
            'items.*.unit' => ['required', 'string', 'max:20'],
            'items.*.quantity' => 'required|integer|min:1|max:1000000',
            'items.*.designer' => 'required|in:yes,no',
            'items.*.designer_brief' => 'nullable|string|max:10000',
            'items.*.designer_deadline' => 'nullable|date',
            'items.*.previews' => 'nullable|array|max:10',
            'items.*.previews.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:10240',
            'attachments' => 'nullable|array|max:5',
            'attachments.*' => 'file|max:204800|mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,zip,ai,psd,eps',
            'attachment_notes' => 'nullable|array|max:5',
            'attachment_notes.*' => 'nullable|string|max:1000',
        ]);
        foreach ($input['items'] as $index => $item) {
            if ($item['designer'] === 'yes' && (trim($item['designer_brief'] ?? '') === '' || empty($item['designer_deadline']))) {
                throw ValidationException::withMessages(["items.$index.designer_brief" => 'Brief dan deadline Designer wajib untuk item yang memerlukan Designer.']);
            }
        }
        // Capture the actual editor HTML before the transaction, not the legacy plaintext field.
        // The base64 companion preserves UTF-8 and helps detect stale/mismatched browser payloads.
        $rawHtml = $input['details_html'] ?? null;
        if (filled($input['details_html_b64'] ?? null)) {
            $decoded = base64_decode($input['details_html_b64'], true);
            if ($decoded === false || ! mb_check_encoding($decoded, 'UTF-8') || strlen($decoded) > 50000) {
                throw ValidationException::withMessages(['details_html' => 'Format HTML tidak valid.']);
            }
            $rawHtml = $decoded;
        }
        $hasHtml = is_string($rawHtml) && trim($rawHtml) !== '';
        $sourceBriefHtml = $hasHtml ? $rawHtml : '<p>'.str_replace("\n", '<br>', e($input['details'])).'</p>';
        $cleanBriefHtml = SjrBriefHtml::clean($sourceBriefHtml);
        // Fail visibly rather than silently claiming rich formatting survived if it was removed.
        $expectedTags = ['b|strong', 'em|i', 'u', 'ul|ol|li', 'a', 'font|span'];
        foreach ($expectedTags as $tags) {
            if (preg_match('~<('.$tags.')\b~i', $sourceBriefHtml) && ! preg_match('~<('.($tags === 'font|span' ? 'span' : $tags).')\b~i', $cleanBriefHtml)) {
                throw ValidationException::withMessages(['details_html' => 'Format Rich Text berubah saat sanitasi.']);
            }
        }
        if (trim(strip_tags($cleanBriefHtml)) === '') {
            throw ValidationException::withMessages(['details_html' => 'HTML brief kosong.']);
        }
        $written = [];
        try {
            $job = DB::transaction(function()use($input, $request, &$written, $cleanBriefHtml) {
                $anyDesigner = collect($input['items'])->contains(fn($i) => $i['designer'] === 'yes');
                $totalQty = array_sum(array_map(fn($i) => (int) $i['quantity'], $input['items']));
                $id = DB::table('sjr_jobs')->insertGetId([
                    'job_number' => (string) Str::uuid(), 'marketing_user_id' => $request->user()->id,
                    'client_name' => $input['client'], 'job_title' => $input['title'],
                    'client_pic' => $input['pic'] ?? null, 'target_date' => $input['deadline'],
                    'brief_details' => $input['details'], 'brief_details_html' => $cleanBriefHtml, 'quantity' => (string) $totalQty,
                    'notes' => $input['notes'] ?? null, 'requires_designer' => $anyDesigner,
                    'designer_brief' => null, 'designer_deadline' => null,
                    // Intentionally NOT forwarded into the legacy Designer/Production flow.
                    'status' => 'MULTI_ITEM_PENDING', 'created_at' => now(), 'updated_at' => now(),
                ]);
                $code = 'SJR-'.now()->format('Y').'-'.str_pad((string) $id, 5, '0', STR_PAD_LEFT);
                DB::table('sjr_jobs')->where('id', $id)->update(['job_number' => $code]);
                foreach ($input['items'] as $idx => $item) {
                    $needsDesign = $item['designer'] === 'yes';
                    $itemId = DB::table('sjr_job_items')->insertGetId([
                        'sjr_job_id' => $id, 'item_index' => $idx + 1, 'item_name' => $item['name'],
                        'dimensions' => $item['dimensions'], 'dimension_unit' => $item['unit'],
                        'quantity' => $item['quantity'], 'requires_designer' => $needsDesign,
                        'designer_brief' => $needsDesign ? $item['designer_brief'] : null,
                        'designer_deadline' => $needsDesign ? $item['designer_deadline'] : null,
                        'design_state' => $needsDesign ? 'PENDING' : 'NOT_REQUIRED',
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                    foreach ($request->file("items.$idx.previews", []) as $sort => $file) {
                        $path = $file->storeAs("sjr/item-previews/$id/$itemId", Str::uuid().'.'.strtolower($file->extension()), 'local');
                        if (!$path) {
                            throw new \RuntimeException('Gagal menyimpan preview item.');
                        }
                        $written[] = $path;
                        DB::table('sjr_item_previews')->insert([
                            'sjr_job_item_id' => $itemId, 'original_name' => mb_substr(basename($file->getClientOriginalName()), 0, 250),
                            'storage_path' => $path, 'mime_type' => $file->getMimeType() ?: 'image/jpeg',
                            'byte_size' => $file->getSize(), 'sort_order' => $sort, 'created_at' => now(), 'updated_at' => now(),
                        ]);
                    }
                }
                foreach ($request->file('attachments', []) as $index => $file) {
                    $path = $file->storeAs("sjr/attachments/$id", Str::uuid().'.'.strtolower($file->getClientOriginalExtension()), 'local');
                    if (!$path) {
                        throw new \RuntimeException('Gagal menyimpan lampiran.');
                    }
                    $written[] = $path;
                    DB::table('sjr_attachments')->insert([
                        'sjr_job_id' => $id, 'original_name' => mb_substr(basename($file->getClientOriginalName()), 0, 250),
                        'storage_path' => $path, 'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
                        'byte_size' => $file->getSize(), 'attachment_note' => $input['attachment_notes'][$index] ?? null,
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }

                \App\Services\SjrNotificationService::emit('JOB_CREATED', 'Project berhasil dibuat.', 'created', (int)$id, 'marketing');
                foreach (DB::table('sjr_job_items')->where('sjr_job_id',$id)->where('requires_designer',true)->pluck('id') as $designItem) {
                    \App\Services\SjrNotificationService::item('DESIGN_AVAILABLE', 'Item desain baru tersedia di Inbox Designer.', 'created', (int)$designItem, 'designer');
                }
                return ['id' => $id, 'code' => $code];
            });
        } catch (\Throwable $e) {
            foreach ($written as $path) {
                Storage::disk('local')->delete($path);
            }
            throw $e;
        }

        return response()->json(['message' => 'Project multi-item tersimpan; belum dikirim ke Designer/Produksi.', 'job' => $job, 'state' => 'MULTI_ITEM_PENDING'], 201);
    }

    public function show(Request $request, int $job)
    {
        $this->guard($request);
        $record = DB::table('sjr_jobs')->where('id', $job)->where('marketing_user_id', $request->user()->id)->first();
        abort_unless($record, 404);
        if ($request->boolean('workflow_activity')) {
            $handoffId = DB::table('sjr_multi_item_handoffs')->where('sjr_job_id', $record->id)->value('id');
            $events = $handoffId ? \App\Services\SjrProjectActivityTimeline::forAuthorizedHandoff((int) $handoffId) : [];
            $activity = array_values(array_filter($events, static fn ($event) =>
                $event['key'] !== 'project'
                && !str_starts_with($event['key'], 'brief:')
                && !str_starts_with($event['key'], 'design:')
                && !str_starts_with($event['key'], 'review:')
            ));

            return response()->json(['activity' => $activity]);
        }

        $items = DB::table('sjr_job_items')->where('sjr_job_id', $record->id)->orderBy('item_index')->get();
        $ids = $items->pluck('id')->all();
        $previews = DB::table('sjr_item_previews')->whereIn('sjr_job_item_id', $ids)->orderBy('sort_order')->get(['id', 'sjr_job_item_id', 'original_name', 'byte_size']);

        $clarification = DB::table('sjr_multi_item_brief_reviews as r')->join('sjr_multi_item_handoffs as h','h.id','=','r.handoff_id')->where('h.sjr_job_id',$job)->where('r.decision','CLARIFICATION')->first(['r.id', 'r.handoff_id', 'r.note', 'r.reviewed_at', 'r.marketing_answer_draft']);
        if ($clarification) {
            $clarification->revision = 1 + DB::table('sjr_clarification_revisions')->where('handoff_id', $clarification->handoff_id)->count();
        }
        return response()->json(['clarification'=>$clarification, 'job' => $record, 'items' => $items->map(fn($i) => array_merge((array) $i, ['previews' => $previews->where('sjr_job_item_id', $i->id)->values()])), 'attachments' => DB::table('sjr_attachments')->where('sjr_job_id', $job)->get(['id', 'original_name', 'byte_size', 'attachment_note'])]);
    }

    public function saveClarificationDraft(Request $request, int $job)
    {
        $this->guard($request);
        $data = $request->validate(['review_id'=>'required|integer|min:1', 'answer'=>'nullable|string|max:3000']);
        DB::transaction(function () use ($request, $job, $data) {
            $record = DB::table('sjr_jobs')->where('id', $job)->lockForUpdate()->first();
            abort_unless($record && (int) $record->marketing_user_id === (int) $request->user()->id, 404);
            abort_unless($record->status === 'MULTI_ITEM_PENDING', 409, 'Klarifikasi tidak aktif.');
            $handoff = DB::table('sjr_multi_item_handoffs')->where('sjr_job_id', $job)->lockForUpdate()->first();
            abort_unless($handoff, 409, 'Klarifikasi tidak aktif.');
            $review = DB::table('sjr_multi_item_brief_reviews')->where('handoff_id', $handoff->id)->lockForUpdate()->first();
            abort_unless($review && $review->decision === 'CLARIFICATION' && (int) $review->id === (int) $data['review_id'], 409, 'Siklus klarifikasi berubah. Muat ulang halaman.');
            DB::table('sjr_multi_item_brief_reviews')->where('id', $review->id)->update(['marketing_answer_draft' => $data['answer'] ?? null]);
        }, 3);
        return response()->json(['message' => 'Draft jawaban tersimpan.']);
    }

    public function reviseQuantity(Request $request, int $job)
    {
        $this->guard($request);
        $data=$request->validate(['item_id'=>'required|integer|min:1','quantity'=>'required|integer|min:1|max:1000000','design_revision'=>'required|boolean','designer_brief'=>'nullable|string|max:10000','item_name'=>'sometimes|required|string|max:250','dimensions'=>'sometimes|required|string|max:150','dimension_unit'=>'sometimes|required|string|max:20','designer_deadline'=>'nullable|date_format:Y-m-d']);
        DB::transaction(function() use ($request,$job,$data) {
            $record=DB::table('sjr_jobs')->where('id',$job)->lockForUpdate()->first();
            abort_unless($record && (int)$record->marketing_user_id === (int)$request->user()->id,404);
            $handoff=DB::table('sjr_multi_item_handoffs')->where('sjr_job_id',$job)->lockForUpdate()->first();
            abort_unless($handoff && DB::table('sjr_multi_item_brief_reviews')->where('handoff_id',$handoff->id)->where('decision','CLARIFICATION')->exists(),409,'Klarifikasi tidak aktif.');
            $item=DB::table('sjr_job_items')->where('sjr_job_id',$job)->where('id',$data['item_id'])->lockForUpdate()->first();
            abort_unless($item,404);
            $update=['quantity'=>$data['quantity'],'updated_at'=>now()];
            $visualChanged = false;
            foreach (['item_name','dimensions','dimension_unit'] as $field) {
                if (array_key_exists($field,$data)) {
                    $update[$field]=$data[$field];
                    $visualChanged = $visualChanged || (string)$item->$field !== (string)$data[$field];
                }
            }
            if ($visualChanged && $item->requires_designer && (!$data['design_revision'] || $item->design_state !== 'APPROVED')) {
                throw ValidationException::withMessages(['design_revision'=>'Perubahan nama atau dimensi item desain wajib melalui revisi desain setelah approval.']);
            }
            if ($data['design_revision']) {
                $brief=trim((string)($data['designer_brief']??''));
                if (!$item->requires_designer || $item->design_state !== 'APPROVED' || $brief === '') throw ValidationException::withMessages(['designer_brief'=>'Revisi hanya untuk desain yang disetujui; catatan wajib.']);
                $update['design_state']='REVISION_REQUESTED';
                $deadline=$data['designer_deadline']??null;
                if (!$deadline || $deadline < now()->toDateString()) throw ValidationException::withMessages(['designer_deadline'=>'Deadline revisi wajib diisi dan tidak boleh lewat.']);
                $event=DB::table('sjr_multi_item_brief_review_events')->where('handoff_id',$handoff->id)->where('decision','CLARIFICATION')->orderByDesc('id')->first();
                abort_unless($event,409,'Riwayat klarifikasi tidak ditemukan.');
                $update['designer_deadline']=$deadline;
                $fields=['item_name','dimensions','dimension_unit','quantity'];
                $before=array_intersect_key((array)$item,array_flip($fields));
                $after=array_replace($before,array_intersect_key($update,array_flip($fields)));
                DB::table('sjr_clarification_design_requests')->insert([
                    'item_id'=>$item->id,'handoff_id'=>$handoff->id,'event_id'=>$event->id,
                    'production_note'=>$event->note,'marketing_note'=>$brief,'original_brief'=>$item->designer_brief,
                    'designer_deadline'=>$deadline,'before_json'=>json_encode($before,JSON_THROW_ON_ERROR),'after_json'=>json_encode($after,JSON_THROW_ON_ERROR),'created_at'=>now(),
                ]);
            }
            DB::table('sjr_job_items')->where('id',$item->id)->update($update);
            DB::table('sjr_jobs')->where('id',$job)->update(['quantity'=>(string)DB::table('sjr_job_items')->where('sjr_job_id',$job)->sum('quantity'),'status'=>'MULTI_ITEM_PENDING','updated_at'=>now()]);
            if ($data['design_revision']) \App\Services\SjrNotificationService::item('DESIGN_REVISION_REQUESTED','Revisi desain akibat klarifikasi Produksi.',(string)\Illuminate\Support\Str::uuid(),(int)$item->id,'designer');
        },3);
        return response()->json(['message'=>'Revisi tersimpan.']);
    }

    public function preview(Request $request, int $job, int $preview)
    {
        $this->guard($request);
        $record = DB::table('sjr_item_previews as p')
            ->join('sjr_job_items as i', 'i.id', '=', 'p.sjr_job_item_id')
            ->join('sjr_jobs as j', 'j.id', '=', 'i.sjr_job_id')
            ->where('j.id', $job)->where('j.marketing_user_id', $request->user()->id)
            ->where('p.id', $preview)->select('p.*')->first();
        abort_unless($record && Storage::disk('local')->exists($record->storage_path), 404);

        return response()->file(Storage::disk('local')->path($record->storage_path), ['Content-Type' => $record->mime_type, 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }
}

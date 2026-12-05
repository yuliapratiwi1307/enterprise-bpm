<?php

namespace Tests\Feature;

use App\Models\BpmRole;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class SjrMultiItemTechnicalFinalizationTest extends TestCase
{
    use DatabaseTransactions;

    private function userWithRole(string $code): User
    {
        $user = User::query()->create([
            'name' => 'SJR Finalization Test',
            'email' => Str::uuid().'@sjr-finalization.test',
            'password' => 'test-password',
        ]);
        $role = BpmRole::query()->firstOrCreate(['code' => $code], ['name' => str_replace('_', ' ', $code)]);
        $user->roles()->attach($role);
        return $user;
    }

    /** @return array{job_number:string,handoff_id:int,item_ids:array<int,int>} */
    private function fixture(int $count = 2, bool $clear = true): array
    {
        $now = now();
        $jobNumber = 'SJR-TEST-'.Str::upper(Str::random(16));
        $userId = $this->userWithRole('MARKETING')->id;
        $jobId = DB::table('sjr_jobs')->insertGetId([
            'job_number' => $jobNumber, 'marketing_user_id' => $userId,
            'client_name' => 'Client Pengujian', 'job_title' => 'Finalisasi Multi Item',
            'target_date' => today()->addDays(30)->toDateString(),
            'brief_details' => 'Brief uji otomatis', 'quantity' => '2',
            'requires_designer' => false, 'status' => 'IN_PRODUCTION',
            'created_at' => $now, 'updated_at' => $now,
        ]);
        $ids = []; $snapshot = [];
        for ($i = 1; $i <= $count; $i++) {
            $id = DB::table('sjr_job_items')->insertGetId([
                'sjr_job_id' => $jobId, 'item_index' => $i,
                'item_name' => 'Item '.$i, 'dimensions' => '100 x 50',
                'dimension_unit' => 'cm', 'quantity' => 1,
                'requires_designer' => false, 'design_state' => 'NOT_REQUIRED',
                'created_at' => $now, 'updated_at' => $now,
            ]);
            $ids[] = $id;
            $snapshot[] = ['item_id' => $id, 'index' => $i, 'name' => 'Item '.$i, 'quantity'=>1, 'dimensions'=>'100 x 50', 'dimension_unit'=>'cm', 'requires_designer'=>false, 'approved_submission_id'=>null, 'approved_version'=>null];
        }
        $handoffId = DB::table('sjr_multi_item_handoffs')->insertGetId([
            'sjr_job_id' => $jobId, 'sent_by' => $userId,
            'item_snapshot_json' => json_encode($snapshot, JSON_THROW_ON_ERROR),
            'sent_at' => $now, 'created_at' => $now, 'updated_at' => $now,
        ]);
        DB::table('sjr_multi_item_brief_reviews')->insert([
            'handoff_id' => $handoffId, 'decision' => $clear ? 'CLEAR' : 'NEED_CLARIFICATION',
            'reviewed_by' => $userId, 'reviewed_at' => $now,
            'created_at' => $now, 'updated_at' => $now,
        ]);
        foreach ($ids as $id) {
            DB::table('sjr_multi_item_technical_drafts')->insert([
                'handoff_id' => $handoffId, 'sjr_job_item_id' => $id,
                'materials_json' => json_encode([[
                    'name' => 'Material uji', 'spec' => 'Spesifikasi lengkap',
                    'quantity' => 2, 'unit' => 'lembar',
                ]], JSON_THROW_ON_ERROR),
                'processes_json' => json_encode([[
                    'name' => 'Potong', 'unit' => 'pcs', 'quantity' => 2, 'unit_price' => 5000,
                ]], JSON_THROW_ON_ERROR),
                'instructions' => 'Instruksi produksi lengkap',
                'leadtime_days' => 5, 'leadtime_note' => 'Lima hari kerja',
                'saved_by' => $userId, 'saved_at' => $now,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }
        return ['job_number' => $jobNumber, 'handoff_id' => $handoffId, 'item_ids' => $ids];
    }

    private function finalizeUrl(string $jobNumber): string
    {
        return route('sjr.production.multi.technical.finalize', ['jobNumber' => $jobNumber]);
    }

    private function handoverPayload(array $f): array
    {
        return ['confirm'=>'1','draft_revision'=>\App\Services\SjrTechnicalReadiness::revision(DB::table('sjr_multi_item_technical_drafts')->where('handoff_id',$f['handoff_id'])->get())];
    }

    public function test_complete_multi_item_project_finalizes_with_full_snapshot_without_starting_hpp(): void
    {
        $f = $this->fixture();
        DB::table('sjr_multi_item_technical_drafts')->where('sjr_job_item_id',$f['item_ids'][1])->update(['leadtime_days'=>3,'leadtime_note'=>'Tiga hari kerja']);
        $this->actingAs($this->userWithRole('ASST_MANAGER_PRODUKSI'))
            ->post($this->finalizeUrl($f['job_number']), $this->handoverPayload($f))
            ->assertRedirect()->assertSessionHasNoErrors();
        $row = DB::table('sjr_multi_item_technical_finalizations')->where('handoff_id', $f['handoff_id'])->first();
        $this->assertNotNull($row);
        $this->assertSame('PENDING_PROCUREMENT', $row->state);
        $this->assertNull($row->project_leadtime_days);
        $this->assertSame(2, (int) $row->item_count);
        $items = json_decode($row->technical_snapshot_json, true, 512, JSON_THROW_ON_ERROR);
        $this->assertCount(2, $items);
        $this->assertSame($f['item_ids'], array_column($items, 'item_id'));
        $this->assertSame(5, $items[0]['leadtime_days']);
        $this->assertSame('Lima hari kerja', $items[0]['leadtime_note']);
        $this->assertSame(3, $items[1]['leadtime_days']);
        $this->assertSame('Tiga hari kerja', $items[1]['leadtime_note']);
        $this->actingAs($this->userWithRole('PROCUREMENT'))
            ->get(route('dashboard',['workspace'=>'procurement','procurement_job'=>$f['job_number']]))
            ->assertOk()->assertSee('5 hari kerja')->assertSee('3 hari kerja')
            ->assertSee('Lima hari kerja')->assertSee('Tiga hari kerja');
    }

    public function test_sjr_notification_deduplicates_and_is_private(): void
    {
        $f = $this->fixture();
        $job = DB::table('sjr_jobs')->where('job_number', $f['job_number'])->first();
        $owner = User::findOrFail($job->marketing_user_id);
        $other = $this->userWithRole('MARKETING');
        foreach ([1, 2] as $attempt) {
            \App\Services\SjrNotificationService::emit('TEST_EVENT', 'Uji notifikasi', 'same-key', (int)$job->id, 'marketing');
        }
        $this->assertCount(1, $owner->notifications()->get());
        $this->assertCount(0, $other->notifications()->get());
        $notification = $owner->notifications()->firstOrFail();
        $this->assertSame('SJR_TEST_EVENT', $notification->data['event']);
        $this->actingAs($other)->post(route('prod03.notifications.read', $notification->id))->assertNotFound();
        // SJR_SINGLE_WORKSPACE_V1
        $this->actingAs($owner)->from(route('dashboard'))->post(route('prod03.notifications.read', $notification->id))->assertRedirect(route('dashboard'));
        $this->actingAs($owner)->post(route('prod03.notifications.read', $notification->id), ['open_job'=>1])->assertRedirect(route('dashboard', ['job_id'=>$job->id]));
        $this->actingAs($other)->post(route('prod03.notifications.read', $notification->id), ['open_job'=>1])->assertNotFound();
        $this->actingAs($owner)->get(route('sjr.preview', ['job_id'=>$job->id]))->assertRedirect(route('dashboard', ['job_id'=>$job->id]));
        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_incomplete_item_rejects_finalization_atomically(): void
    {
        $f = $this->fixture();
        DB::table('sjr_multi_item_technical_drafts')
            ->where('sjr_job_item_id', $f['item_ids'][1])->update(['leadtime_days' => null]);
        $this->actingAs($this->userWithRole('ASST_MANAGER_PRODUKSI'))
            ->from('/sjr/production/multi-item/'.$f['job_number'])
            ->post($this->finalizeUrl($f['job_number']), $this->handoverPayload($f))
            ->assertSessionHasErrors('finalize');
        $this->assertSame(0, DB::table('sjr_multi_item_technical_finalizations')
            ->where('handoff_id', $f['handoff_id'])->count());
    }

    public function test_optional_notes_and_explicit_no_process_allow_handover(): void
    {
        $f = $this->fixture();
        DB::table('sjr_multi_item_technical_drafts')->where('sjr_job_item_id',$f['item_ids'][0])->update(['processes_json'=>'[]','no_process_required'=>true,'instructions'=>'']);
        $this->actingAs($this->userWithRole('ASST_MANAGER_PRODUKSI'))->post($this->finalizeUrl($f['job_number']),$this->handoverPayload($f))->assertRedirect()->assertSessionHasNoErrors();
        $row=DB::table('sjr_multi_item_technical_finalizations')->where('handoff_id',$f['handoff_id'])->first();
        $this->assertNotNull($row);
        $this->assertSame('PENDING_PROCUREMENT',$row->state);
        $this->assertTrue(json_decode($row->technical_snapshot_json,true)[0]['no_process_required']);
    }
    public function test_empty_process_requires_explicit_confirmation(): void
    {
        $f=$this->fixture();
        DB::table('sjr_multi_item_technical_drafts')->where('sjr_job_item_id',$f['item_ids'][0])->update(['processes_json'=>'[]','no_process_required'=>false]);
        $this->actingAs($this->userWithRole('ASST_MANAGER_PRODUKSI'))->post($this->finalizeUrl($f['job_number']),$this->handoverPayload($f))->assertSessionHasErrors('finalize');
        $this->assertSame(0,DB::table('sjr_multi_item_technical_finalizations')->where('handoff_id',$f['handoff_id'])->count());
    }
    public function test_repeat_finalization_is_rejected(): void
    {
        $f = $this->fixture();
        $this->actingAs($this->userWithRole('ASST_MANAGER_PRODUKSI'));
        $this->post($this->finalizeUrl($f['job_number']), $this->handoverPayload($f))->assertRedirect();
        $this->post($this->finalizeUrl($f['job_number']), $this->handoverPayload($f))->assertSessionHasErrors('finalize');
        $this->assertSame(1, DB::table('sjr_multi_item_technical_finalizations')
            ->where('handoff_id', $f['handoff_id'])->count());
    }

    public function test_saved_draft_cannot_be_changed_after_finalization(): void
    {
        $f = $this->fixture();
        $this->actingAs($this->userWithRole('ASST_MANAGER_PRODUKSI'));
        $this->post($this->finalizeUrl($f['job_number']), $this->handoverPayload($f))->assertRedirect();
        $before = DB::table('sjr_multi_item_technical_drafts')
            ->where('sjr_job_item_id', $f['item_ids'][0])->first();
        $this->post(route('sjr.production.multi.technical.save', [
            'jobNumber' => $f['job_number'], 'itemId' => $f['item_ids'][0],
        ]), [
            'materials' => [], 'processes' => [], 'instructions' => 'Tidak boleh berubah',
        ])->assertSessionHasErrors('materials');
        $after = DB::table('sjr_multi_item_technical_drafts')
            ->where('sjr_job_item_id', $f['item_ids'][0])->first();
        $this->assertSame($before->materials_json, $after->materials_json);
        $this->assertSame($before->processes_json, $after->processes_json);
        $this->assertSame($before->instructions, $after->instructions);
        $this->assertSame($before->saved_at, $after->saved_at);
    }

    public function test_unauthorized_user_cannot_finalize(): void
    {
        $f = $this->fixture();
        $this->actingAs($this->userWithRole('MARKETING'))
            ->post($this->finalizeUrl($f['job_number']), $this->handoverPayload($f))
            ->assertForbidden();
        $this->assertSame(0, DB::table('sjr_multi_item_technical_finalizations')
            ->where('handoff_id', $f['handoff_id'])->count());
    }


    public function test_new_material_request_is_created_after_technical_finalization(): void
    {
        $f = $this->fixture();

        $material = [
            'name' => 'Plat Aluminium 2 mm',
            'spec' => 'Aluminium, tebal 2 mm, ukuran 120 x 240 cm',
            'quantity' => 5,
            'unit' => 'lembar',
            'source_type' => 'new_material_request',
            'request_reason' => 'Material belum tersedia di MM-05.',
        ];

        DB::table('sjr_multi_item_technical_drafts')
            ->where('handoff_id', $f['handoff_id'])
            ->where('sjr_job_item_id', $f['item_ids'][0])
            ->update([
                'materials_json' => json_encode([$material], JSON_THROW_ON_ERROR),
            ]);

        $this->actingAs($this->userWithRole('ASST_MANAGER_PRODUKSI'))
            ->post($this->finalizeUrl($f['job_number']), $this->handoverPayload($f))
            ->assertRedirect();

        $requests = DB::table('sjr_material_requests')
            ->where('handoff_id', $f['handoff_id'])
            ->get();

        $this->assertCount(1, $requests);

        $request = $requests->first();

        $this->assertSame($f['item_ids'][0], (int) $request->sjr_job_item_id);
        $this->assertSame('Plat Aluminium 2 mm', $request->material_name);
        $this->assertSame('SUBMITTED', $request->status);
        $this->assertNotEmpty($request->request_no);

        $payload = json_decode(
            $request->material_payload_json,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $this->assertSame('new_material_request', $payload['source_type']);
        $this->assertSame(
            'Material belum tersedia di MM-05.',
            $payload['request_reason']
        );
        $this->assertEquals(5, $payload['quantity']);
    }

    public function test_procurement_receives_single_item_and_notification(): void
    {
        $f=$this->fixture(1);
        $proc=$this->userWithRole('PROCUREMENT');
        $this->actingAs($proc)->get(route('dashboard',['workspace'=>'procurement','procurement_job'=>$f['job_number']]))->assertNotFound();
        $this->actingAs($this->userWithRole('ASST_MANAGER_PRODUKSI'))->post($this->finalizeUrl($f['job_number']),$this->handoverPayload($f))->assertRedirect()->assertSessionHasNoErrors();
        $n=$proc->notifications()->get()->first(fn($n)=>($n->data['event']??'')==='SJR_PENDING_PROCUREMENT' && ($n->data['details']['job_number']??'')===$f['job_number']);
        $this->assertNotNull($n);
        $url=route('dashboard',['workspace'=>'procurement','procurement_job'=>$f['job_number']]);
        $this->actingAs($proc)->post(route('prod03.notifications.read',$n->id),['open_job'=>1])->assertRedirect($url);
        $this->get($url)->assertOk()->assertSee($f['job_number'])->assertSee('Material uji');
        $this->actingAs($this->userWithRole('MARKETING'))->get($url)->assertForbidden();
    }
    public function test_stale_saved_draft_rejects_handover(): void
    {
        $f=$this->fixture(2);$payload=$this->handoverPayload($f);
        DB::table('sjr_multi_item_technical_drafts')->where('sjr_job_item_id',$f['item_ids'][0])->update(['instructions'=>'Perubahan dari tab lain']);
        $this->actingAs($this->userWithRole('ASST_MANAGER_PRODUKSI'))->post($this->finalizeUrl($f['job_number']),$payload)->assertSessionHasErrors('finalize');
        $this->assertSame(0,DB::table('sjr_multi_item_technical_finalizations')->where('handoff_id',$f['handoff_id'])->count());
    }
}

<?php

namespace Tests\Feature;

use App\Models\BpmRole;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class SjrAlternativeMaterialTest extends TestCase
{
    use DatabaseTransactions;

    private function userWithRole(string $code): User
    {
        $user = User::query()->create([
            'name' => 'SJR Alternative Test',
            'email' => Str::uuid() . '@sjr-alternative.test',
            'password' => 'test-password',
        ]);
        $role = BpmRole::query()->firstOrCreate(['code' => $code], ['name' => str_replace('_', ' ', $code)]);
        $user->roles()->attach($role);
        return $user;
    }

    /** @return array{finalization_id:int,handoff_id:int,row_number:int,job_number:string,proposal_id:int|null,original_snapshot:string} */
    private function fixture(): array
    {
        $now = now();
        $jobNumber = 'SJR-ALT-' . Str::upper(Str::random(12));
        $marketing = $this->userWithRole('MARKETING');
        $jobId = DB::table('sjr_jobs')->insertGetId([
            'job_number' => $jobNumber,
            'marketing_user_id' => $marketing->id,
            'client_name' => 'Klien Alternatif',
            'job_title' => 'Pengujian Alternatif Material',
            'target_date' => today()->addMonth()->toDateString(),
            'brief_details' => 'Brief uji alternatif',
            'quantity' => '1',
            'requires_designer' => false,
            'status' => 'IN_PRODUCTION',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $itemId = DB::table('sjr_job_items')->insertGetId([
            'sjr_job_id' => $jobId,
            'item_index' => 1,
            'item_name' => 'Item Alternatif',
            'dimensions' => '100 x 50',
            'dimension_unit' => 'cm',
            'quantity' => 1,
            'requires_designer' => false,
            'design_state' => 'NOT_REQUIRED',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $handoffId = DB::table('sjr_multi_item_handoffs')->insertGetId([
            'sjr_job_id' => $jobId,
            'sent_by' => $marketing->id,
            'item_snapshot_json' => json_encode([['item_id' => $itemId, 'index' => 1, 'name' => 'Item Alternatif', 'quantity' => 1]], JSON_THROW_ON_ERROR),
            'sent_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $snapshot = [['item_id' => $itemId, 'item_index' => 1, 'item_name' => 'Item Alternatif', 'materials' => [[
            'name' => 'Material Asli',
            'spec' => 'Spesifikasi material asli',
            'unit' => 'lembar',
            'quantity' => 2,
        ]], 'processes' => [], 'no_process_required' => true, 'leadtime_days' => 5, 'leadtime_note' => 'Lima hari kerja']];
        $originalSnapshot = json_encode($snapshot, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $finalizationId = DB::table('sjr_multi_item_technical_finalizations')->insertGetId([
            'handoff_id' => $handoffId,
            'state' => 'PENDING_PROCUREMENT',
            'item_count' => 1,
            'technical_snapshot_json' => $originalSnapshot,
            'finalized_by' => $marketing->id,
            'finalized_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return ['finalization_id' => $finalizationId, 'handoff_id' => $handoffId, 'row_number' => 1, 'job_number' => $jobNumber, 'proposal_id' => null, 'original_snapshot' => $originalSnapshot];
    }

    private function proposalPayload(): array
    {
        return [
            'alternative_name' => 'Plat Alternatif',
            'alternative_spec' => 'Bahan pengganti setara',
            'alternative_supplier_name_manual' => 'Supplier Alternatif Test',
            'alternative_unit' => 'lembar',
            'alternative_quantity' => 2,
            'alternative_unit_price' => 275000,
            'alternative_availability' => 'available',
            'alternative_leadtime_days' => 7,
            'reason' => 'Material asli tidak tersedia.',
        ];
    }

    public function test_procurement_can_propose_alternative_and_edit_before_decision(): void
    {
        $f = $this->fixture();
        $procurement = $this->userWithRole('PROCUREMENT');
        $url = route('sjr.procurement.alternative.propose', ['finalization' => $f['finalization_id'], 'row' => 1]);

        $this->actingAs($procurement)->post($url, $this->proposalPayload())->assertRedirect()->assertSessionHasNoErrors();
        $proposal = DB::table('sjr_alternative_material_proposals')->where('finalization_id', $f['finalization_id'])->where('row_number', 1)->first();
        $this->assertNotNull($proposal);
        $this->assertSame('PENDING', $proposal->status);
        $this->assertSame($procurement->id, (int) $proposal->proposed_by);
        $this->assertSame('Supplier Alternatif Test', $proposal->alternative_supplier_name);
        $this->assertEquals(275000, (float) $proposal->alternative_unit_price);
        $this->assertSame('available', $proposal->alternative_availability);
        $this->assertSame(7, (int) $proposal->alternative_leadtime_days);

        $payload = $this->proposalPayload();
        $payload['alternative_name'] = 'Plat Alternatif Revisi';
        $this->actingAs($procurement)->post($url, $payload)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame('Plat Alternatif Revisi', DB::table('sjr_alternative_material_proposals')->where('id', $proposal->id)->value('alternative_name'));
    }

    public function test_production_can_approve_alternative_per_material(): void
    {
        $f = $this->fixture();
        $procurement = $this->userWithRole('PROCUREMENT');
        $this->actingAs($procurement)->post(route('sjr.procurement.alternative.propose', ['finalization' => $f['finalization_id'], 'row' => 1]), $this->proposalPayload());
        $proposal = DB::table('sjr_alternative_material_proposals')->first();
        $production = $this->userWithRole('ASST_MANAGER_PRODUKSI');

        $this->actingAs($production)->post(route('sjr.production.alternative.decision', ['proposal' => $proposal->id]), ['decision' => 'APPROVED'])->assertRedirect()->assertSessionHasNoErrors();
        $fresh = DB::table('sjr_alternative_material_proposals')->where('id', $proposal->id)->first();
        $this->assertSame('APPROVED', $fresh->status);
        $this->assertSame($production->id, (int) $fresh->decided_by);
        $this->assertNotNull($fresh->decided_at);
    }

    public function test_production_can_reject_alternative_per_material(): void
    {
        $f = $this->fixture();
        $this->actingAs($this->userWithRole('PROCUREMENT'))->post(route('sjr.procurement.alternative.propose', ['finalization' => $f['finalization_id'], 'row' => 1]), $this->proposalPayload());
        $proposal = DB::table('sjr_alternative_material_proposals')->first();

        $this->actingAs($this->userWithRole('MANAGER_PRODUKSI'))->post(route('sjr.production.alternative.decision', ['proposal' => $proposal->id]), ['decision' => 'REJECTED', 'decision_reason' => 'Tidak memenuhi spesifikasi teknis'])->assertRedirect()->assertSessionHasNoErrors();
        $fresh = DB::table('sjr_alternative_material_proposals')->where('id', $proposal->id)->first();
        $this->assertSame('REJECTED', $fresh->status);
        $this->assertSame('Tidak memenuhi spesifikasi teknis', $fresh->decision_reason);
    }

    public function test_procurement_cannot_decide_alternative(): void
    {
        $f = $this->fixture();
        $this->actingAs($this->userWithRole('PROCUREMENT'))->post(route('sjr.procurement.alternative.propose', ['finalization' => $f['finalization_id'], 'row' => 1]), $this->proposalPayload());
        $proposal = DB::table('sjr_alternative_material_proposals')->first();

        $this->actingAs($this->userWithRole('PROCUREMENT'))->post(route('sjr.production.alternative.decision', ['proposal' => $proposal->id]), ['decision' => 'APPROVED'])->assertForbidden();
        $this->assertSame('PENDING', DB::table('sjr_alternative_material_proposals')->where('id', $proposal->id)->value('status'));
    }

    public function test_original_production_material_snapshot_is_never_changed(): void
    {
        $f = $this->fixture();
        $this->actingAs($this->userWithRole('PROCUREMENT'))->post(route('sjr.procurement.alternative.propose', ['finalization' => $f['finalization_id'], 'row' => 1]), $this->proposalPayload());
        $proposal = DB::table('sjr_alternative_material_proposals')->first();
        $this->actingAs($this->userWithRole('ASST_MANAGER_PRODUKSI'))->post(route('sjr.production.alternative.decision', ['proposal' => $proposal->id]), ['decision' => 'APPROVED']);

        $snapshot = DB::table('sjr_multi_item_technical_finalizations')->where('id', $f['finalization_id'])->value('technical_snapshot_json');
        $decoded = json_decode($snapshot, true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame('Material Asli', $decoded[0]['materials'][0]['name']);
        $this->assertSame('Spesifikasi material asli', $decoded[0]['materials'][0]['spec']);
        $this->assertStringNotContainsString('Plat Alternatif', $snapshot);
    }

    public function test_users_without_access_get_forbidden(): void
    {
        $f = $this->fixture();
        $marketing = $this->userWithRole('MARKETING');

        $this->actingAs($marketing)->post(route('sjr.procurement.alternative.propose', ['finalization' => $f['finalization_id'], 'row' => 1]), $this->proposalPayload())->assertForbidden();

        $procurement = $this->userWithRole('PROCUREMENT');
        $this->actingAs($procurement)->post(route('sjr.procurement.alternative.propose', ['finalization' => $f['finalization_id'], 'row' => 1]), $this->proposalPayload());
        $proposal = DB::table('sjr_alternative_material_proposals')->first();
        $this->actingAs($marketing)->post(route('sjr.production.alternative.decision', ['proposal' => $proposal->id]), ['decision' => 'APPROVED'])->assertForbidden();
    }

    public function test_procurement_can_submit_new_alternative_after_rejection(): void
    {
        $f = $this->fixture();
        $procurement = $this->userWithRole('PROCUREMENT');
        $url = route('sjr.procurement.alternative.propose', ['finalization' => $f['finalization_id'], 'row' => 1]);

        $this->actingAs($procurement)->post($url, $this->proposalPayload())->assertRedirect()->assertSessionHasNoErrors();
        $proposal = DB::table('sjr_alternative_material_proposals')->first();

        $this->actingAs($this->userWithRole('MANAGER_PRODUKSI'))
            ->post(route('sjr.production.alternative.decision', ['proposal' => $proposal->id]), [
                'decision' => 'REJECTED',
                'decision_reason' => 'Spesifikasi alternatif belum sesuai.',
            ])
            ->assertRedirect()->assertSessionHasNoErrors();

        $replacement = $this->proposalPayload();
        $replacement['alternative_name'] = 'Plat Alternatif Pengganti Baru';
        $replacement['alternative_unit_price'] = 285000;
        $replacement['alternative_leadtime_days'] = 5;

        $this->actingAs($procurement)->post($url, $replacement)->assertRedirect()->assertSessionHasNoErrors();

        $rows = DB::table('sjr_alternative_material_proposals')
            ->where('finalization_id', $f['finalization_id'])
            ->where('row_number', 1)
            ->orderBy('id')
            ->get();

        $this->assertCount(2, $rows);
        $this->assertSame('REJECTED', $rows[0]->status);
        $this->assertSame('Spesifikasi alternatif belum sesuai.', $rows[0]->decision_reason);
        $this->assertSame('PENDING', $rows[1]->status);
        $this->assertSame('Plat Alternatif Pengganti Baru', $rows[1]->alternative_name);
        $this->assertEquals(285000, (float) $rows[1]->alternative_unit_price);
        $this->assertSame(5, (int) $rows[1]->alternative_leadtime_days);
        $this->assertSame(1, DB::table('sjr_alternative_material_proposals')
            ->where('finalization_id', $f['finalization_id'])
            ->where('row_number', 1)
            ->where('status', 'PENDING')
            ->count());
    }
}

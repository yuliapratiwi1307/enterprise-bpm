<?php

namespace App\Http\Controllers;

use App\Services\OperationalDatabaseGuard;
use App\Services\SjrNotificationService;
use App\Services\SjrProcurementItemReview;
use App\Services\SjrProjectEstimate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

final class SjrFinalCostController extends Controller
{
    public function store(Request $request, string $jobNumber)
    {
        abort_unless(OperationalDatabaseGuard::allows(), 403);
        abort_unless($request->user()->roles()
            ->whereIn('code', ['ASST_MANAGER_PRODUKSI', 'ASSISTANT_MANAGER_PRODUKSI'])->exists(), 403);
        abort_unless(Schema::hasTable('sjr_final_costs'), 503);

        DB::transaction(function () use ($request, $jobNumber) {
            $job = DB::table('sjr_jobs')->where('job_number', $jobNumber)->first();
            abort_unless($job, 404);
            $handoff = DB::table('sjr_multi_item_handoffs')->where('sjr_job_id', $job->id)->first();
            abort_unless($handoff, 404);
            $finalization = DB::table('sjr_multi_item_technical_finalizations')
                ->where('handoff_id', $handoff->id)->lockForUpdate()->first();
            abort_unless($finalization, 404);
            if (DB::table('sjr_final_costs')->where('finalization_id', $finalization->id)->exists()) {
                return;
            }

            if ($finalization->state !== 'PRODUCTION_REVIEW') {
                throw ValidationException::withMessages(['hpp' => 'Semua item harus selesai dikirim oleh Procurement.']);
            }
            $items = json_decode($finalization->technical_snapshot_json, true, 512, JSON_THROW_ON_ERROR);
            $submissions = SjrProcurementItemReview::sent($finalization->id);
            $proposals = Schema::hasTable('sjr_alternative_material_proposals')
                ? DB::table('sjr_alternative_material_proposals')->where('finalization_id', $finalization->id)
                    ->orderBy('id')->get()->keyBy('row_number')
                : collect();
            $materialRow = 0;
            $costs = [];
            $missing = [];
            foreach ($items as $index => $item) {
                $name = $item['item_name'] ?? 'Item '.($index + 1);
                $itemProposals = [];
                foreach ($item['materials'] ?? [] as $material) {
                    $itemProposals[] = $proposals->get(++$materialRow);
                }
                $submission = $submissions->get($item['item_id']);
                if (!$submission) {
                    $missing[] = $name.' · belum dikirim Procurement';
                    continue;
                }
                $review = json_decode($submission->verification_snapshot, true, 512, JSON_THROW_ON_ERROR);
                $cost = SjrProjectEstimate::verifiedItemPreview($item, $review, $itemProposals);
                foreach ($cost['missing'] as $reason) {
                    $missing[] = $name.' · '.$reason;
                }
                $costs[] = [
                    'item_id' => $item['item_id'], 'name' => $name,
                    'quantity' => $item['item_quantity'] ?? null,
                    'material' => round($cost['material']), 'services' => round($cost['services']),
                    'total' => round($cost['material']) + round($cost['services']),
                    'materials' => $cost['materialRows'], 'processes' => $cost['serviceRows'],
                    'assumptions' => $cost['assumedUnits'],
                ];
            }

            if ($missing || !$costs || !$job->marketing_user_id) {
                throw ValidationException::withMessages([
                    'hpp' => $missing ?: ['Rincian HPP atau penanggung jawab Marketing belum tersedia.'],
                ]);
            }
            $now = now();
            DB::table('sjr_final_costs')->insert([
                'finalization_id' => $finalization->id,
                'cost_snapshot' => json_encode(['items' => $costs, 'total' => array_sum(array_column($costs, 'total'))], JSON_THROW_ON_ERROR),
                'approved_by' => $request->user()->id, 'approved_at' => $now,
            ]);
            DB::table('sjr_multi_item_technical_finalizations')->where('id', $finalization->id)
                ->update(['state' => 'HPP_SENT_TO_MARKETING', 'updated_at' => $now]);

            SjrNotificationService::emit('HPP_SENT_TO_MARKETING', 'HPP final tersedia untuk penyusunan Penawaran Harga.',
                (string) $finalization->id, (int) $job->id, 'marketing');
        }, 3);

        return redirect()->route('dashboard', ['production_job' => $jobNumber])
            ->with('sjr_technical_success', 'HPP final disetujui dan dikirim ke Marketing.');
    }

    public function show(Request $request, string $jobNumber)
    {
        $record = $this->marketingCost($request, $jobNumber);
        $cost = json_decode($record->cost_snapshot, true, 512, JSON_THROW_ON_ERROR);
        $draftAvailable = Schema::hasTable('sjr_quotation_drafts');
        $hasDraft = $draftAvailable && DB::table('sjr_quotation_drafts')
            ->where('final_cost_id', $record->final_cost_id)->exists();

        return view('sjr.marketing-final-cost', compact('record', 'cost', 'draftAvailable', 'hasDraft'));
    }

    public function draft(Request $request, string $jobNumber)
    {
        $record = $this->marketingCost($request, $jobNumber);
        $items = $this->quotationItems($record);
        $draft = $this->savedDraft($record);

        return view('sjr.marketing-quotation-draft', compact('record', 'items', 'draft'));
    }

    public function saveDraft(Request $request, string $jobNumber)
    {
        $record = $this->marketingCost($request, $jobNumber);
        $items = $this->quotationItems($record);
        abort_unless(Schema::hasTable('sjr_quotation_drafts'), 503);

        $rules = ['items' => ['required', 'array:'.implode(',', array_keys($items))]];
        $marginRules = ['numeric', 'decimal:0,2', 'min:0', 'max:99.99'];
        foreach ($items as $id => $item) {
            $details = $item['pricing_components'];
            $rules["items.$id"] = ['required', 'array:mode,value,detail_margins,detail_prices'];
            $rules["items.$id.mode"] = ['required', Rule::in($details ? ['margin', 'detail', 'detail_price', 'price'] : ['margin', 'price'])];
            $mode = $request->input("items.$id.mode");
            if ($mode === 'detail' && $details) {
                $rules["items.$id.detail_margins"] = ['sometimes', 'array:'.implode(',', array_keys($details))];
                $rules["items.$id.detail_margins.*"] = ['nullable', ...$marginRules];
            } elseif ($mode === 'detail_price' && $details) {
                $rules["items.$id.detail_prices"] = ['sometimes', 'array:'.implode(',', array_keys($details))];
                $rules["items.$id.detail_prices.*"] = ['nullable', 'integer', 'min:0', 'max:1000000000'];
            } else {
                $rules["items.$id.value"] = $mode === 'margin'
                    ? ['required', ...$marginRules]
                    : ['required', 'integer', 'min:1', 'max:1000000000'];
            }
        }
        $input = $request->validate($rules, [
            'items.*.value.decimal' => 'Margin harus berupa angka dengan maksimal dua desimal.',
            'items.*.value.max' => 'Gunakan margin maksimal 99,99% atau harga jual maksimal Rp 1.000.000.000 per unit.',
            'items.*.value.integer' => 'Harga jual per unit harus berupa rupiah bulat.',
        ]);

        $lines = [];
        foreach ($items as $id => $item) {
            $line = $input['items'][$id];
            $pricedTotal = (float) $item['total'];
            $pricing = ['mode' => $line['mode']];
            if ($line['mode'] === 'detail') {
                $margins = $line['detail_margins'] ?? [];
                foreach ($item['pricing_components'] as $key => $component) {
                    $margin = (int) round((float) ($margins[$key] ?? 0) * 100);
                    $pricedTotal += $component['cost'] * $margin / (10000 - $margin);
                }
                $pricing['detail_margins'] = $margins;
            } elseif ($line['mode'] === 'detail_price') {
                $prices = $line['detail_prices'] ?? [];
                foreach ($item['pricing_components'] as $key => $component) {
                    if (isset($prices[$key]) && $prices[$key] !== '') {
                        $pricedTotal += (int) $prices[$key] - $component['cost'];
                    }
                }
                $pricing['detail_prices'] = $prices;
            } else {
                $pricing['value'] = $line['value'];
                if ($line['mode'] === 'margin') {
                    $margin = (int) round($line['value'] * 100);
                    $pricedTotal = $pricedTotal * 10000 / (10000 - $margin);
                }
            }
            $unitPrice = $line['mode'] === 'price'
                ? (int) $line['value']
                : max(1, (int) ceil($pricedTotal / $item['quantity']));
            if ($unitPrice > 1000000000) {
                throw ValidationException::withMessages(["items.$id.value" => 'Harga jual yang dihasilkan melebihi Rp 1.000.000.000 per unit.']);
            }
            $lines[$id] = [...$pricing, 'unit_price' => $unitPrice];
        }

        $now = now();
        DB::table('sjr_quotation_drafts')->upsert([[
            'final_cost_id' => $record->final_cost_id,
            'pricing' => json_encode($lines, JSON_THROW_ON_ERROR),
            'updated_by' => $request->user()->id,
            'created_at' => $now,
            'updated_at' => $now,
        ]], ['final_cost_id'], ['pricing', 'updated_by', 'updated_at']);

        $route = $request->input('action') === 'preview' ? 'sjr.marketing.ph.preview' : 'sjr.marketing.ph.draft';

        return redirect()->route($route, $jobNumber)->with('ph_success', 'Draft PH tersimpan.');
    }

    public function previewDraft(Request $request, string $jobNumber)
    {
        $record = $this->marketingCost($request, $jobNumber);
        $draft = $this->savedDraft($record);
        if (!$draft) {
            return redirect()->route('sjr.marketing.ph.draft', $jobNumber);
        }

        $lines = [];
        foreach ($this->quotationItems($record) as $id => $item) {
            $price = $draft[$id]['unit_price'];
            $lines[] = [
                'name' => $item['name'],
                'quantity' => $item['quantity'],
                'unit_price' => $price,
                'subtotal' => $price * $item['quantity'],
            ];
        }

        $subtotal = array_sum(array_column($lines, 'subtotal'));
        $total = max(1000, (int) round($subtotal, -3));

        return view('sjr.marketing-quotation-preview', [
            'jobNumber' => $record->job_number,
            'title' => $record->job_title,
            'client' => $record->client_name,
            'lines' => $lines,
            'rounding' => $total - $subtotal,
            'total' => $total,
        ]);
    }

    private function savedDraft(object $record): array
    {
        abort_unless(Schema::hasTable('sjr_quotation_drafts'), 503);
        $pricing = DB::table('sjr_quotation_drafts')->where('final_cost_id', $record->final_cost_id)->value('pricing');

        return $pricing ? json_decode($pricing, true, 512, JSON_THROW_ON_ERROR) : [];
    }

    private function quotationItems(object $record): array
    {
        $snapshot = json_decode($record->cost_snapshot, true, 512, JSON_THROW_ON_ERROR);
        $items = array_column($snapshot['items'], null, 'item_id');
        $missingQuantities = array_filter($items, static fn ($item) => (int) ($item['quantity'] ?? 0) <= 0);
        if ($missingQuantities) {
            $quantities = DB::table('sjr_job_items')->where('sjr_job_id', $record->job_id)
                ->whereIn('id', array_keys($missingQuantities))->pluck('quantity', 'id');

            foreach ($missingQuantities as $id => $item) {
                $items[$id]['quantity'] = $quantities->get($id);
            }
        }

        foreach ($items as &$item) {
            $item['quantity'] = (int) ($item['quantity'] ?? 0);
            abort_unless($item['quantity'] > 0, 409, 'Kuantitas item HPP belum tersedia.');
            $item['pricing_components'] = [];
            foreach (['materials', 'processes'] as $group) {
                foreach (array_values($item[$group] ?? []) as $index => $component) {
                    $cost = $component['cost'] ?? null;
                    if (!is_numeric($cost) || $cost <= 0) {
                        continue;
                    }
                    $item['pricing_components'][$group.'_'.$index] = [
                        'group' => $group,
                        'label' => $component['name'],
                        'cost' => (float) $cost,
                    ];
                }
            }
        }
        unset($item);

        return $items;
    }

    private function marketingCost(Request $request, string $jobNumber): object
    {
        abort_unless(OperationalDatabaseGuard::allows(), 403);
        abort_unless($request->user()->roles()->where('code', 'MARKETING')->exists(), 403);
        abort_unless(Schema::hasTable('sjr_final_costs'), 404);

        $record = DB::table('sjr_jobs as j')
            ->join('sjr_multi_item_handoffs as h', 'h.sjr_job_id', '=', 'j.id')
            ->join('sjr_multi_item_technical_finalizations as f', 'f.handoff_id', '=', 'h.id')
            ->join('sjr_final_costs as c', 'c.finalization_id', '=', 'f.id')
            ->leftJoin('users as u', 'u.id', '=', 'c.approved_by')
            ->where('j.job_number', $jobNumber)->where('j.marketing_user_id', $request->user()->id)
            ->first(['j.id as job_id', 'j.job_number', 'j.job_title', 'j.client_name', 'c.id as final_cost_id',
                'c.cost_snapshot', 'c.approved_at', 'u.name as approver']);
        abort_unless($record, 404);

        return $record;
    }
}

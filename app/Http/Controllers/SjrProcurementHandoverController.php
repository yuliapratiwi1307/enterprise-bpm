<?php

namespace App\Http\Controllers;

use App\Services\SjrProcurementItemReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

final class SjrProcurementHandoverController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(\App\Services\OperationalDatabaseGuard::allows(), 403);
        abort_unless($request->user()->roles()->where('code', 'PROCUREMENT')->exists(), 403);
        $query = DB::table('sjr_multi_item_technical_finalizations as f')->join('sjr_multi_item_handoffs as h', 'h.id', '=', 'f.handoff_id')->join('sjr_jobs as j', 'j.id', '=', 'h.sjr_job_id')->whereIn('f.state', ['PENDING_PROCUREMENT', 'PRODUCTION_REVIEW'])->select('f.*', 'j.job_number', 'j.job_title', 'j.client_name');
        $record = null;
        $items = [];
        $jobs = collect();
        if ($request->has('procurement_job')) {
            $number = $request->query('procurement_job');
            abort_unless(is_string($number) && strlen($number) <= 100, 404);
            $record = (clone $query)->where('j.job_number', $number)->first();
            abort_unless($record, 404);
            $items = json_decode($record->technical_snapshot_json, true, 512, JSON_THROW_ON_ERROR);
        } else $jobs = $query->where('f.state', 'PENDING_PROCUREMENT')->orderByDesc('f.finalized_at')->paginate(25);
        $projectActivity = $record ? \App\Services\SjrProjectActivityTimeline::forAuthorizedHandoff((int)$record->handoff_id) : [];
        $verifications = $record ? DB::table('sjr_procurement_material_verifications')->where('finalization_id', $record->id)->get()->keyBy('row_number') : collect();
        // SJR_MM05_ALTERNATIVE_SUPPLIERS_V1
        // Hanya supplier lain yang mempunyai harga referensi valid
        // untuk varian material asli Production.
        $alternativeSupplierOptionsByRow = [];
        $livePricesByRow = [];
        if ($record) {
            $variantIds = [];
            foreach ($items as $item) {
                foreach ($item['materials'] ?? [] as $material) {
                    $id = $material['mm05_snapshot']['id']
                        ?? $material['material_variant_id']
                        ?? null;
                    if ($id) $variantIds[] = (int) $id;
                }
            }

            $pricesByVariant = app(\App\Services\MmReferencePriceSelector::class)
                ->latestEligiblePricesForVariants(
                    array_values(array_unique($variantIds)),
                    now()->toDateString(),
                    perSupplier: true
                );

            $globalRow = 0;
            foreach ($items as $item) {
                foreach ($item['materials'] ?? [] as $material) {
                    $globalRow++;

                    $variantId = (int) (
                        $material['mm05_snapshot']['id']
                        ?? $material['material_variant_id']
                        ?? 0
                    );

                    $productionSupplier = mb_strtolower(trim(
                        (string) ($material['procurement_reference']['supplier'] ?? '')
                    ));

                    $options = collect();

                    if ($variantId > 0) {
                        $prices = $pricesByVariant->get($variantId, collect())->flatten(1)
                            ->where('currency', 'IDR')
                            ->sortBy([['effective_from', 'desc'], ['id', 'desc']]);
                        $referenceUnit = $material['procurement_reference']['unit'] ?? null;
                        if (!$verifications->has($globalRow) && $productionSupplier !== '' && $referenceUnit) {
                            $livePricesByRow[$globalRow] = $prices->first(fn ($price) =>
                                $price->price_unit_id === $price->variant?->base_unit_id
                                && $this->matchesPurchaseUnit($price->priceUnit, $referenceUnit)
                                && mb_strtolower(trim($price->supplier?->name ?? '')) === $productionSupplier
                            );
                        }

                        $options = $prices->map(function ($price) {
                                $supplier = $price->supplier
                                    ?? $price->sourceQuote?->supplier;

                                if (!$supplier || !$supplier->is_active) return null;

                                return (object) [
                                    'id' => (int) $supplier->id,
                                    'name' => $supplier->name,
                                    'phone' => $supplier->phone,
                                    'reference_price' => (float) $price->amount,
                                    'currency' => $price->currency,
                                    'price_unit' => $price->priceUnit?->name,
                                ];
                            })
                            ->filter()
                            ->filter(fn ($supplier) =>
                                mb_strtolower(trim($supplier->name)) !== $productionSupplier
                            )
                            ->unique('id')
                            ->values();
                    }

                    $alternativeSupplierOptionsByRow[$globalRow] = $options;
                }
            }
        }
        $alternativeProposals = $record && Schema::hasTable('sjr_alternative_material_proposals')
            ? DB::table('sjr_alternative_material_proposals')->where('finalization_id', $record->id)->orderBy('id')->get()->keyBy('row_number')
            : collect();
        $alternativeHistory = collect();
        if ($record && Schema::hasTable('sjr_alternative_material_proposals')) {
            $alternativeHistory = DB::table('sjr_alternative_material_proposals')
                ->where('finalization_id', $record->id)
                ->orderBy('row_number')->orderBy('id')
                ->get()->groupBy('row_number');
        }
        // Supplier aktif untuk lookup kontak referensi pada tabel Procurement.
        // Dropdown supplier alternatif tetap menggunakan filter MM-05 per material.
        $suppliers = $record
            ? DB::table('mm_suppliers')
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'phone'])
            : collect();

        $processVerificationEnabled = $record && Schema::hasTable('sjr_procurement_process_verifications');
        $processHistory = $processVerificationEnabled
            ? DB::table('sjr_procurement_process_verifications')
                ->where('finalization_id', $record->id)->orderByDesc('id')->get()
                ->groupBy(fn ($revision) => $revision->item_id.':'.$revision->process_index)
            : collect();

        $itemSubmissionsEnabled = Schema::hasTable(SjrProcurementItemReview::TABLE);
        $sentItems = $record ? SjrProcurementItemReview::sent($record->id) : collect();
        $itemReviews = SjrProcurementItemReview::items($items, $verifications, $alternativeProposals, $processHistory);

        return view('sjr.procurement-handover', compact(
            'itemSubmissionsEnabled', 'sentItems', 'itemReviews',
            'processVerificationEnabled',
            'processHistory',
            'record',
            'items',
            'jobs',
            'projectActivity',
            'verifications',
            'suppliers',
            'alternativeSupplierOptionsByRow',
            'livePricesByRow',
            'alternativeProposals',
            'alternativeHistory'
        ));
    }
    public function save(Request $request, int $finalization, int $row)
    {
        abort_unless(\App\Services\OperationalDatabaseGuard::allows(), 403);
        abort_unless($request->user()->roles()->where('code', 'PROCUREMENT')->exists(), 403);
        $data = $request->validate([
            'supplier_id' => ['required', 'integer', \Illuminate\Validation\Rule::exists('mm_suppliers', 'id')->where('is_active', true)],
            'unit_price' => ['required', 'numeric', 'min:0.0001', 'max:999999999999', 'decimal:0,4'],
            'availability' => ['required', \Illuminate\Validation\Rule::in(['available', 'order', 'unavailable'])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
        $jobNumber = DB::transaction(function () use ($request, $finalization, $row, $data) {
            $record = DB::table('sjr_multi_item_technical_finalizations')->where('id', $finalization)->lockForUpdate()->first();
            abort_unless($record && $record->state === 'PENDING_PROCUREMENT', 404);
            $items = json_decode($record->technical_snapshot_json, true, 512, JSON_THROW_ON_ERROR);
            $flat = [];
            foreach ($items as $item) {
                foreach ($item['materials'] ?? [] as $material) {
                    $flat[] = $material + ['procurement_item_id' => $item['item_id']];
                }
            }
            abort_unless($row >= 1 && isset($flat[$row - 1]), 404);
            SjrProcurementItemReview::requireEditable($finalization, $flat[$row - 1]['procurement_item_id']);
            $material = $flat[$row - 1];
            $ref = $material['procurement_reference'] ?? [];
            if (!is_numeric($ref['purchase_quantity'] ?? null) || $ref['purchase_quantity'] <= 0 || empty($ref['unit'])) {
                throw ValidationException::withMessages(['material' => 'Kebutuhan pembelian dan satuan belum lengkap. Perlu penyelesaian data material terlebih dahulu.']);
            }
            $supplier = DB::table('mm_suppliers')->where('id', $data['supplier_id'])->where('is_active', true)->first();
            abort_unless($supplier, 422);
            $now = now();
            if ($request->input('verification_action') === 'update_price') {
                $variantId = (int) ($material['mm05_snapshot']['id'] ?? $material['material_variant_id'] ?? 0);
                $variant = \App\Models\MmMaterialVariant::with('baseUnit')->find($variantId);
                if (!$variant || !$this->matchesPurchaseUnit($variant->baseUnit, $ref['unit'])) {
                    throw ValidationException::withMessages([
                        'unit_price' => 'Satuan pembelian belum cocok dengan satuan dasar varian di Master Material.',
                    ]);
                }

                app(\App\Services\MmMaterialPriceService::class)->updateSupplierPrice([
                    'supplier_id' => $supplier->id,
                    'price_unit_id' => $variant->base_unit_id,
                    'amount' => $data['unit_price'],
                    'currency' => 'IDR',
                    'effective_from' => $now->toDateString(),
                    'change_reason' => 'Pembaruan harga dari verifikasi Procurement',
                ], $variantId, $request->user()->id, allowSameDay: true);
            }
            DB::table('sjr_procurement_material_verifications')->upsert([[
                'finalization_id' => $finalization,
                'row_number' => $row,
                'supplier_id' => $supplier->id,
                'supplier_name' => $supplier->name,
                'unit_price' => $data['unit_price'],
                'purchase_quantity' => $ref['purchase_quantity'],
                'purchase_unit' => $ref['unit'],
                'availability' => $data['availability'],
                'notes' => $data['notes'] ?? null,
                'verified_by' => $request->user()->id,
                'created_at' => $now,
                'updated_at' => $now,
            ]], ['finalization_id', 'row_number'], ['supplier_id', 'supplier_name', 'unit_price', 'purchase_quantity', 'purchase_unit', 'availability', 'notes', 'verified_by', 'updated_at']);
            return DB::table('sjr_multi_item_handoffs as h')->join('sjr_jobs as j', 'j.id', '=', 'h.sjr_job_id')->where('h.id', $record->handoff_id)->value('j.job_number');
        });
        $params = ['workspace' => 'procurement', 'procurement_job' => $jobNumber];
        if ($request->input('verification_action') === 'approve') {
            return redirect()->route('dashboard', $params)
                ->with('pw_success', 'Persetujuan material berhasil disimpan.')
                ->with('pw_approved_row', $row);
        }

        return redirect()->route('dashboard', $params + ['material_row' => $row])
            ->with('pw_success', $request->input('verification_action') === 'update_price'
                ? 'Verifikasi dan harga supplier di Master Material disimpan.'
                : 'Verifikasi material disimpan.');
    }

    private function matchesPurchaseUnit(?\App\Models\MmUnit $unit, string $purchaseUnit): bool
    {
        $purchaseUnit = mb_strtolower(trim($purchaseUnit));

        return $unit && $purchaseUnit !== '' && in_array($purchaseUnit, [
            mb_strtolower(trim((string) $unit->name)),
            mb_strtolower(trim((string) $unit->code)),
        ], true);
    }

    public function sendItem(Request $request, int $finalization, int $item)
    {
        abort_unless(\App\Services\OperationalDatabaseGuard::allows(), 403);
        abort_unless($request->user()->roles()->where('code', 'PROCUREMENT')->exists(), 403);
        abort_unless(Schema::hasTable(SjrProcurementItemReview::TABLE), 503);

        $jobNumber = DB::transaction(function () use ($request, $finalization, $item) {
            $record = DB::table('sjr_multi_item_technical_finalizations')
                ->where('id', $finalization)->lockForUpdate()->first();
            abort_unless($record && in_array($record->state, ['PENDING_PROCUREMENT', 'PRODUCTION_REVIEW'], true), 404);
            $jobNumber = DB::table('sjr_multi_item_handoffs as h')->join('sjr_jobs as j', 'j.id', '=', 'h.sjr_job_id')
                ->where('h.id', $record->handoff_id)->value('j.job_number');
            $sent = SjrProcurementItemReview::sent($finalization);
            if ($sent->has($item)) {
                return $jobNumber;
            }
            abort_unless($record->state === 'PENDING_PROCUREMENT', 404);

            $items = json_decode($record->technical_snapshot_json, true, 512, JSON_THROW_ON_ERROR);
            $materials = DB::table('sjr_procurement_material_verifications')
                ->where('finalization_id', $finalization)->get()->keyBy('row_number');
            $proposals = Schema::hasTable('sjr_alternative_material_proposals')
                ? DB::table('sjr_alternative_material_proposals')->where('finalization_id', $finalization)->orderBy('id')->get()->keyBy('row_number')
                : collect();
            $processes = Schema::hasTable('sjr_procurement_process_verifications')
                ? DB::table('sjr_procurement_process_verifications')->where('finalization_id', $finalization)
                    ->orderByDesc('id')->get()->groupBy(fn ($r) => $r->item_id.':'.$r->process_index)
                : collect();
            $reviews = SjrProcurementItemReview::items($items, $materials, $proposals, $processes);
            abort_unless(isset($reviews[$item]), 404);
            if ($reviews[$item]['pending'] > 0) {
                throw ValidationException::withMessages(['procurement' => 'Lengkapi verifikasi Material dan Proses / Jasa sebelum mengirim item.']);
            }

            $now = now();
            $submissionId = DB::table(SjrProcurementItemReview::TABLE)->insertGetId([
                'finalization_id' => $finalization, 'item_id' => $item,
                'verification_snapshot' => json_encode($reviews[$item], JSON_THROW_ON_ERROR),
                'sent_by' => $request->user()->id, 'sent_at' => $now,
            ]);
            if ($sent->count() + 1 === count($reviews)) {
                DB::table('sjr_multi_item_technical_finalizations')->where('id', $finalization)
                    ->update(['state' => 'PRODUCTION_REVIEW', 'updated_at' => $now]);
            }
            \App\Services\SjrNotificationService::emit(
                'PROCUREMENT_ITEM_SENT', 'Hasil verifikasi item tersedia untuk ditinjau.',
                (string) $submissionId, $jobNumber, 'production', $item, (int) $record->finalized_by
            );
            return $jobNumber;
        }, 3);

        return redirect()->route('dashboard', ['workspace' => 'procurement', 'procurement_job' => $jobNumber])
            ->with('pw_process_item', $item)->with('pw_success', 'Hasil verifikasi dikirim ke Production.');
    }

    public function saveProcess(Request $request, int $finalization, int $item, int $process)
    {
        abort_unless(\App\Services\OperationalDatabaseGuard::allows(), 403);
        abort_unless($request->user()->roles()->where('code', 'PROCUREMENT')->exists(), 403);
        abort_unless(Schema::hasTable('sjr_procurement_process_verifications'), 503);

        $data = $request->validate([
            'work_type' => ['required', 'in:internal,external'],
            'contractor_name' => ['required', 'string', 'max:180'],
            'unit_price' => ['required', 'numeric', 'min:0', 'max:999999999999', 'decimal:0,4'],
            'confirmed_on' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $jobNumber = DB::transaction(function () use ($request, $finalization, $item, $process, $data) {
            $record = DB::table('sjr_multi_item_technical_finalizations')
                ->where('id', $finalization)->lockForUpdate()->first();
            abort_unless($record && $record->state === 'PENDING_PROCUREMENT', 404);
            $items = collect(json_decode($record->technical_snapshot_json, true, 512, JSON_THROW_ON_ERROR));
            SjrProcurementItemReview::requireEditable($finalization, $item);
            $snapshot = $items->firstWhere('item_id', $item);
            $row = $snapshot['processes'][$process] ?? null;
            abort_unless(is_array($row), 404);
            if (empty($row['unit']) || !is_numeric($row['quantity'] ?? null) || $row['quantity'] <= 0) {
                throw ValidationException::withMessages([
                    'process' => 'Satuan dan jumlah dari Production harus lengkap sebelum tarif dapat dikonfirmasi.',
                ]);
            }

            DB::table('sjr_procurement_process_verifications')->insert($data + [
                'finalization_id' => $finalization,
                'item_id' => $item,
                'process_index' => $process,
                'verified_by' => $request->user()->id,
                'created_at' => now(),
            ]);

            return DB::table('sjr_multi_item_handoffs as h')->join('sjr_jobs as j', 'j.id', '=', 'h.sjr_job_id')
                ->where('h.id', $record->handoff_id)->value('j.job_number');
        }, 3);

        return redirect()->route('dashboard', ['workspace' => 'procurement', 'procurement_job' => $jobNumber])
            ->withFragment('pw-process-verification-'.$item)
            ->with('pw_process_item', $item)
            ->with('pw_process_success', 'Konfirmasi tarif Proses / Jasa tersimpan dalam riwayat.');
    }

    public function propose(Request $request, int $finalization, int $row)
    {
        abort_unless(\App\Services\OperationalDatabaseGuard::allows(), 403);
        abort_unless(Schema::hasTable('sjr_alternative_material_proposals'), 503, 'Migration alternatif material belum dijalankan.');
        abort_unless(Schema::hasColumns('sjr_alternative_material_proposals', [
            'alternative_supplier_id',
            'alternative_supplier_name',
            'alternative_unit_price',
            'alternative_availability',
            'alternative_leadtime_days',
        ]), 503, 'Migration pembaruan data alternatif material belum dijalankan.');
        abort_unless($request->user()->roles()->where('code', 'PROCUREMENT')->exists(), 403);
        $data = $request->validate([
            'alternative_name' => ['required', 'string', 'max:180'],
            'alternative_spec' => ['required', 'string', 'max:5000'],
            'alternative_supplier_id' => ['nullable', 'integer', \Illuminate\Validation\Rule::exists('mm_suppliers', 'id')->where('is_active', true)],
            'alternative_source' => ['nullable', 'in:master,manual'],
            'alternative_supplier_address' => ['nullable', 'string', 'max:1000'],
            'alternative_supplier_contact' => ['nullable', 'string', 'max:255'],
            'alternative_supplier_name_manual' => ['nullable', 'string', 'max:255'],
            'alternative_unit' => ['nullable', 'string', 'max:50'],
            'alternative_quantity' => ['nullable', 'numeric', 'gt:0', 'max:999999999999'],
            'alternative_unit_price' => ['nullable', 'numeric', 'gt:0', 'max:999999999999', 'decimal:0,4'],
            'alternative_availability' => ['nullable', \Illuminate\Validation\Rule::in(['available', 'order', 'unavailable'])],
            'alternative_leadtime_days' => ['nullable', 'integer', 'min:0', 'max:3650'],
            'reason' => ['nullable', 'string', 'max:3000'],
        ]);
        $jobNumber = DB::transaction(function () use ($request, $finalization, $row, $data) {
            $record = DB::table('sjr_multi_item_technical_finalizations')->where('id', $finalization)->lockForUpdate()->first();
            abort_unless($record && $record->state === 'PENDING_PROCUREMENT', 404);
            $items = json_decode($record->technical_snapshot_json, true, 512, JSON_THROW_ON_ERROR);
            $flat = [];
            foreach ($items as $item) {
                foreach ($item['materials'] ?? [] as $material) {
                    $flat[] = $material + ['procurement_item_id' => $item['item_id']];
                }
            }
            abort_unless($row >= 1 && isset($flat[$row - 1]), 404);
            SjrProcurementItemReview::requireEditable($finalization, $flat[$row - 1]['procurement_item_id']);

            $note = trim((string) ($data['reason'] ?? ''));
            if (($flat[$row - 1]['source_type'] ?? null) !== 'new_material_request' && $note === '') {
                throw ValidationException::withMessages(['reason' => 'Alasan penggantian material wajib diisi.']);
            }

            $supplier = null;
            $manualSupplierName = trim(
                (string) ($data['alternative_supplier_name_manual'] ?? '')
            ) ?: null;

            $source = $data['alternative_source'] ?? null;
            $address = trim((string) ($data['alternative_supplier_address'] ?? '')) ?: null;
            $contact = trim((string) ($data['alternative_supplier_contact'] ?? '')) ?: null;
            if ($source === 'master' && ($manualSupplierName || empty($data['alternative_supplier_id']))) {
                throw ValidationException::withMessages(['alternative' => 'Pilih satu penawaran dari tabel Master Material.']);
            }
            if ($source === 'manual' && (!$manualSupplierName || !empty($data['alternative_supplier_id']))) {
                throw ValidationException::withMessages(['alternative' => 'Isi nama supplier manual dan kosongkan pilihan supplier Master Material.']);
            }
            if (($address || $contact) && !$manualSupplierName) {
                throw ValidationException::withMessages(['alternative' => 'Alamat dan kontak manual memerlukan nama supplier manual.']);
            }
            $supplierDetailsAvailable = Schema::hasColumns('sjr_alternative_material_proposals', [
                'alternative_supplier_address', 'alternative_supplier_contact',
            ]);
            if (($address || $contact) && !$supplierDetailsAvailable) {
                throw ValidationException::withMessages(['alternative' => 'Penyimpanan alamat dan kontak belum tersedia. Migration detail supplier perlu diterapkan.']);
            }

            // Supplier manual digunakan jika Procurement memasukkan nama sendiri.
            if (!$manualSupplierName && !empty($data['alternative_supplier_id'])) {
                $supplier = DB::table('mm_suppliers')
                    ->where('id', $data['alternative_supplier_id'])
                    ->where('is_active', true)
                    ->first();

                abort_unless($supplier, 422);

                $originalMaterial = $flat[$row - 1];
                $variantId = (int) (
                    $originalMaterial['mm05_snapshot']['id']
                    ?? $originalMaterial['material_variant_id']
                    ?? 0
                );

                abort_if($variantId <= 0, 422,
                    'Material Production belum terhubung dengan varian MM-05.'
                );

                $productionSupplier = mb_strtolower(trim(
                    (string) ($originalMaterial['procurement_reference']['supplier'] ?? '')
                ));

                $eligiblePrices = app(\App\Services\MmReferencePriceSelector::class)
                    ->latestEligiblePricesForVariants(
                        [$variantId],
                        now()->toDateString()
                    )
                    ->get($variantId, collect())
                    ->flatten(1)
                    ->filter(fn ($price) => $price->currency === 'IDR');

                $eligibleSupplierIds = $eligiblePrices
                    ->map(fn ($price) =>
                        $price->supplier?->id
                        ?? $price->sourceQuote?->supplier?->id
                    )
                    ->filter()
                    ->map(fn ($id) => (int) $id)
                    ->unique();

                $sameAsProduction = mb_strtolower(trim($supplier->name))
                    === $productionSupplier;

                abort_unless(
                    $eligibleSupplierIds->contains((int) $supplier->id)
                    && !$sameAsProduction,
                    422,
                    'Supplier tidak memiliki harga referensi valid untuk material ini atau merupakan supplier Production.'
                );
            }

            if ($source === 'master') {
                $data['alternative_name'] = $originalMaterial['name'] ?? $data['alternative_name'];
                $data['alternative_spec'] = $originalMaterial['spec'] ?? $data['alternative_spec'];
            }

            $now = now();
            $pending = DB::table('sjr_alternative_material_proposals')
                ->where('finalization_id', $finalization)
                ->where('row_number', $row)
                ->where('status', 'PENDING')
                ->lockForUpdate()
                ->first();

            $payload = [
                'alternative_name' => trim($data['alternative_name']),
                'alternative_spec' => trim($data['alternative_spec']),
                'alternative_unit' => isset($data['alternative_unit']) ? (trim($data['alternative_unit']) ?: null) : null,
                'alternative_quantity' => $data['alternative_quantity'] ?? null,
                'alternative_supplier_id' => $supplier?->id,
                'alternative_supplier_name' => $manualSupplierName ?: $supplier?->name,
                'alternative_unit_price' => $data['alternative_unit_price'] ?? null,
                'alternative_availability' => $data['alternative_availability'] ?? null,
                'alternative_leadtime_days' => $data['alternative_leadtime_days'] ?? null,
                'reason' => $note,
                'status' => 'PENDING',
                'proposed_by' => $request->user()->id,
                'proposed_at' => $now,
                'decided_by' => null,
                'decided_at' => null,
                'decision_reason' => null,
                'updated_at' => $now,
            ];

            if ($supplierDetailsAvailable) {
                $payload['alternative_supplier_address'] = $address;
                $payload['alternative_supplier_contact'] = $contact;
            }

            if ($pending) {
                DB::table('sjr_alternative_material_proposals')->where('id', $pending->id)->update($payload);
            } else {
                DB::table('sjr_alternative_material_proposals')->insert(array_merge($payload, [
                    'finalization_id' => $finalization,
                    'row_number' => $row,
                    'created_at' => $now,
                ]));
            }

            return DB::table('sjr_multi_item_handoffs as h')->join('sjr_jobs as j', 'j.id', '=', 'h.sjr_job_id')->where('h.id', $record->handoff_id)->value('j.job_number');
        });
        return redirect()->route('dashboard', ['workspace' => 'procurement', 'procurement_job' => $jobNumber, 'material_row' => $row])->with('pw_success', 'Usulan material alternatif disimpan dan menunggu keputusan Production.');
    }
}

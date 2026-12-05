<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

final class SjrProcurementItemReview
{
    public const TABLE = 'sjr_procurement_item_submissions';

    public static function materialStatus(array $material, ?object $verification, ?object $proposal, bool $missing): array
    {
        $isNew = ($material['source_type'] ?? null) === 'new_material_request';
        $hasProposal = in_array($proposal?->status, ['PENDING', 'APPROVED'], true);
        $hasOffer = $hasProposal && (float) ($proposal->alternative_unit_price ?? 0) > 0
            && trim((string) ($proposal->alternative_supplier_name ?? '')) !== '';

        if ($verification?->availability === 'unavailable' && !$hasOffer) {
            return ['Tidak tersedia', false];
        }
        if ($isNew && $hasOffer) {
            return ['Terverifikasi Material Baru', true];
        }
        if (!$isNew && $hasOffer && ($verification || $proposal->status === 'APPROVED')) {
            return ['Terverifikasi dengan Usulan', true];
        }
        if ($verification && $verification->availability !== 'unavailable') {
            return ['Terverifikasi', true];
        }
        if ($proposal?->status === 'REJECTED') {
            return ['Usulan ditolak Production', false];
        }
        if ($hasProposal) {
            return [$isNew ? 'Penawaran diajukan' : 'Usulan diajukan', false];
        }

        return [$missing ? 'Referensi belum lengkap' : 'Belum diverifikasi', false];
    }

    public static function sent(int $finalization)
    {
        return Schema::hasTable(self::TABLE)
            ? DB::table(self::TABLE)->where('finalization_id', $finalization)->whereNull('returned_at')->get()->keyBy('item_id')
            : collect();
    }

    public static function requireEditable(int $finalization, int $item): void
    {
        if (self::sent($finalization)->has($item)) {
            throw ValidationException::withMessages(['procurement' => 'Hasil verifikasi item ini sudah dikirim ke Production.']);
        }
    }

    public static function items(array $items, $materials, $proposals, $processes): array
    {
        $results = [];
        $row = 0;
        foreach ($items as $item) {
            $result = ['materials' => [], 'processes' => [], 'pending' => 0];
            foreach ($item['materials'] ?? [] as $material) {
                $row++;
                $verification = $materials->get($row);
                $proposal = $proposals->get($row);
                [$status, $verified] = self::materialStatus($material, $verification, $proposal, false);
                $result['pending'] += (int) !$verified;
                $result['materials'][] = [
                    'name' => $material['name'], 'spec' => $material['spec'] ?? null,
                    'status' => $status, 'verification' => $verification, 'proposal' => $proposal,
                ];
            }
            foreach ($item['processes'] ?? [] as $index => $process) {
                $revision = $processes->get($item['item_id'].':'.$index)?->first();
                $result['pending'] += (int) !$revision;
                $result['processes'][] = [
                    'name' => $process['name'], 'quantity' => $process['quantity'] ?? null,
                    'unit' => $process['unit'] ?? null, 'verification' => $revision,
                ];
            }
            if (empty($result['processes']) && empty($item['no_process_required'])) {
                $result['pending']++;
            }
            $results[$item['item_id']] = $result;
        }
        return $results;
    }
}

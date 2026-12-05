<?php
$sjrM = $sjrFrozenItem['materials'][$proposalMaterialIndex];
$sjrCost = $sjrM['procurement_reference'] ?? [];
$sjrCuts = $sjrM['cut_sizes'] ?? [];
$sjrQty = $sjrCuts ? array_sum(array_column($sjrCuts, 'quantity')) : ($sjrM['quantity'] ?? null);
$sjrUnit = $sjrM['mm05_snapshot']['unit_label'] ?? $sjrCost['unit'] ?? $sjrM['unit'] ?? null;
$sjrQtyUnit = $sjrCuts ? 'potongan' : ($sjrUnit ?? 'satuan belum tersedia');
$sjrMoney = static fn ($value) => is_numeric($value) ? 'Rp '.number_format((float) $value, 0, ',', '.') : 'Belum tersedia';
$sjrValue = static fn ($value) => is_scalar($value) && trim((string) $value) !== '' ? (string) $value : '—';
$sjrAltRow = $alternativeRows[$item['item_id']][$proposalMaterialIndex] ?? null;
$sjrAlt = $sjrAltRow
    ? $alternativeProposals->get($sjrAltRow)
    : null;
$sjrOriginalLeadtime = $sjrFrozenItem['leadtime_days'] ?? null;
?>
<section data-alt-material-row="{{ $sjrAltRow }}" class="sjr-compact-group" style="margin-top:10px">
<h3>{{ ($sjrM['source_type'] ?? null) === 'new_material_request' ? 'Penawaran Material Baru' : 'Usulan Material Alternatif Procurement' }}</h3>
@if($sjrAlt)
<?php
$sjrAlternativeConsumed = \App\Services\SjrProjectEstimate::alternativeConsumedCost($sjrM, $sjrAlt);
$sjrDifference = $sjrAlternativeConsumed !== null && is_numeric($sjrCost['consumed'] ?? null)
    ? round($sjrAlternativeConsumed) - round((float) $sjrCost['consumed']) : null;
$sjrChanged = static function ($original, $proposal): bool {
    $original = mb_strtolower(trim((string) $original));
    $proposal = mb_strtolower(trim((string) $proposal));
    return $original !== '' && $proposal !== '' && $original !== $proposal;
};
?>
@once
<style>
.sjr-proposal-comparison { min-width:560px; }
.sjr-proposal-comparison.mini-table th:nth-child(2) { background:#eaf2ff; color:#163e78; }
.sjr-proposal-comparison.mini-table th:nth-child(3) { background:#ffedc8; color:#693d06; }
.sjr-proposal-comparison.mini-table td:nth-child(3) { background:#fffbf1; border-left:2px solid #f0d8a1; }
.sjr-proposal-comparison.mini-table td.sjr-proposal-changed { background:#fff2d5; }
.sjr-proposal-comparison .sjr-proposal-marker { display:block; margin-top:4px; color:#73470f; font-weight:650; }
.sjr-proposal-comparison .sjr-proposal-delta { display:block; margin:4px 0; font-weight:700; color:#a12621; }
.sjr-proposal-comparison .sjr-proposal-delta.is-lower { color:#17633b; }
</style>
@endonce
<div class="table-scroll"><table class="mini-table sjr-proposal-comparison"><thead><tr><th scope="col">Perbandingan</th><th scope="col">Pilihan Production</th><th scope="col">Usulan Procurement</th></tr></thead><tbody>
<tr><td><b>Nama</b></td><td>{{ $sjrM['name']??'—' }}</td><td @class(['sjr-proposal-changed' => $sjrChanged($sjrM['name'] ?? null, $sjrAlt->alternative_name)])>{{ $sjrAlt->alternative_name }}
@if($sjrChanged($sjrM['name'] ?? null, $sjrAlt->alternative_name))<small class="sjr-proposal-marker">Nama berbeda</small>@endif</td></tr>
<tr><td><b>Spesifikasi</b></td><td>{{ $sjrM['spec']??'—' }}</td><td @class(['sjr-proposal-changed' => $sjrChanged($sjrM['spec'] ?? null, $sjrAlt->alternative_spec)])>{{ $sjrAlt->alternative_spec ?: '—' }}
@if($sjrChanged($sjrM['spec'] ?? null, $sjrAlt->alternative_spec))<small class="sjr-proposal-marker">Spesifikasi berbeda</small>@endif</td></tr>
<tr><td><b>Supplier</b></td><td>{{ $sjrCost['supplier']??'Belum diverifikasi' }}</td><td @class(['sjr-proposal-changed' => $sjrChanged($sjrCost['supplier'] ?? null, $sjrAlt->alternative_supplier_name)])>{{ $sjrAlt->alternative_supplier_name ?: 'Tidak ditentukan' }}
@if($sjrChanged($sjrCost['supplier'] ?? null, $sjrAlt->alternative_supplier_name))<small class="sjr-proposal-marker">Supplier berbeda</small>@endif
@if(!empty($sjrAlt->alternative_supplier_address))
<div>Alamat: {{ $sjrAlt->alternative_supplier_address }}</div>
@endif
@if(!empty($sjrAlt->alternative_supplier_contact))
<div>Kontak: {{ $sjrAlt->alternative_supplier_contact }}</div>
@endif
</td></tr>
<tr><td><b>Harga satuan</b></td><td>{{ isset($sjrCost['unit_price']) ? 'Rp '.number_format((float)$sjrCost['unit_price'],0,',','.') : 'Belum tersedia' }}</td><td>{{ isset($sjrAlt->alternative_unit_price) ? 'Rp '.number_format((float)$sjrAlt->alternative_unit_price,0,',','.') : 'Belum tersedia' }}</td></tr>
<tr><td><b>Satuan / Kuantitas</b></td><td>{{ $sjrValue($sjrQty) }} {{ $sjrQtyUnit }}</td><td>{{ $sjrAlt->alternative_quantity ?: '—' }} {{ $sjrAlt->alternative_unit ?: '' }}</td></tr>
<tr style="background:#edf4fc;">
    <td><b>Biaya Kebutuhan Production</b><br><small>Dasar HPP material</small></td>
    <td><strong>{{ $sjrMoney($sjrCost['consumed'] ?? null) }}</strong><br><small>Nilai material terpakai dari Production</small></td>
    <td>
        @if($sjrAlternativeConsumed !== null)
            <strong>{{ $sjrMoney($sjrAlternativeConsumed) }}</strong><br>
            @if($sjrDifference !== null && $sjrDifference != 0)
                <span @class(['sjr-proposal-delta', 'is-lower' => $sjrDifference < 0])>
                    {{ $sjrDifference < 0 ? '↓ Lebih rendah' : '↑ Lebih tinggi' }} {{ $sjrMoney(abs($sjrDifference)) }} dari acuan Production
                </span>
            @endif
            <small>Estimasi dari kebutuhan Production dengan tarif usulan
                @if(trim((string) ($sjrAlt->alternative_unit ?? '')) === '')
                    · Asumsi tarif per {{ $sjrCost['unit'] }}
                @endif
            </small>
        @else
            <strong>Belum dapat dihitung</strong><br><small>Periksa harga, satuan, dan kesesuaian spesifikasi dengan kebutuhan Production.</small>
        @endif
    </td>
</tr>
<tr><td><b>Ketersediaan</b></td><td>Belum tercatat sebagai keputusan alternatif</td><td>{{ $sjrAlt->alternative_availability==='available'?'Tersedia':($sjrAlt->alternative_availability==='order'?'Perlu pemesanan':($sjrAlt->alternative_availability==='unavailable'?'Tidak tersedia':'—')) }}</td></tr>
<tr><td><b>Lead time</b></td><td>{{ $sjrOriginalLeadtime ? $sjrOriginalLeadtime.' hari kerja' : 'Belum tercatat' }}</td><td>{{ isset($sjrAlt->alternative_leadtime_days) ? $sjrAlt->alternative_leadtime_days.' hari kerja' : '—' }}</td></tr>
</tbody></table></div>
<p class="muted">Usulan oleh {{ $sjrAlt->proposed_name ?: 'Pengguna #' . $sjrAlt->proposed_by }} pada {{ \Illuminate\Support\Carbon::parse($sjrAlt->proposed_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
<p><b>Alasan penggantian:</b> {{ $sjrAlt->reason }}</p>
@if($sjrAlt->status==='PENDING')
<form method="POST" action="{{ route('sjr.production.alternative.decision',['proposal'=>$sjrAlt->id]) }}">
@csrf
<label>Alasan keputusan (opsional untuk persetujuan, wajib untuk penolakan)<textarea name="decision_reason" maxlength="3000" rows="2" class="tech-field"></textarea></label>
<div style="display:flex;gap:8px;margin-top:8px"><button type="submit" name="decision" value="APPROVED" class="review-button">Setujui</button><button type="submit" name="decision" value="REJECTED" class="btn" style="color:#b42318">Tolak</button></div>
</form>
@else
<p><b>Status:</b> {{ $sjrAlt->status==='APPROVED'?'Disetujui':'Ditolak' }}</p>
<p class="muted">Diputuskan oleh {{ $sjrAlt->decided_name ?: 'Pengguna #' . $sjrAlt->decided_by }} pada {{ $sjrAlt->decided_at ? \Illuminate\Support\Carbon::parse($sjrAlt->decided_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i').' WIB':'—' }}</p>
<p><b>Alasan keputusan:</b> {{ $sjrAlt->decision_reason ?: '—' }}</p>
@endif
@if($alternativeHistory->get($sjrAltRow)?->count()>1)
<div class="muted"><b>Riwayat usulan:</b>@foreach($alternativeHistory->get($sjrAltRow)->sortByDesc('id') as $history)<div>{{ $history->status }} — {{ $history->alternative_name }} — {{ $history->proposed_at ? \Illuminate\Support\Carbon::parse($history->proposed_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') : '-' }} WIB{{ $history->decided_at ? ' · diputuskan oleh Pengguna #'.$history->decided_by : '' }}</div>@endforeach</div>
@endif
@else
<p class="muted">Belum ada usulan alternatif untuk material ini.</p>
@endif
</section>

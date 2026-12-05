@php
    $before = collect(json_decode($revisionRecord->before_json, true) ?: [])->keyBy('item_id');
    $after = collect(json_decode($revisionRecord->after_json, true) ?: [])->keyBy('item_id');
    $fields = ['name'=>'Nama item','dimensions'=>'Dimensi','dimension_unit'=>'Satuan','quantity'=>'Kuantitas','requires_designer'=>'Memerlukan Designer','approved_version'=>'Versi desain'];
    $formatValue = static function ($value, $field) {
        if ($field === 'requires_designer' && $value !== null) return $value ? 'Ya' : 'Tidak';
        if ($value === null || $value === '') return '—';
        return $field === 'approved_version' ? 'Versi '.$value : (string) $value;
    };
@endphp
<div style="background:#fff;border:1px solid #e5d6bd;border-radius:9px;padding:12px;margin:12px 0;overflow-wrap:anywhere;font-size:12px;line-height:1.5">
    <div style="font-weight:750;color:#87591f">Hasil Klarifikasi — Revisi {{ $revisionRecord->revision }}</div>
    <div style="color:#657895;font-size:11px;margin:4px 0 12px">{{ \Illuminate\Support\Carbon::parse($revisionRecord->created_at, config('app.timezone','UTC'))->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</div>
    <div style="font-weight:700;color:#87591f">Permintaan Produksi sebelumnya</div>
    <div style="white-space:pre-wrap;margin:4px 0 12px">{{ $revisionRecord->question ?: 'Tidak tercatat' }}</div>
    <div style="background:#edf4ff;padding:10px;border-radius:7px;color:#244675">
        <strong>Jawaban Klarifikasi Marketing</strong>
        <div style="white-space:pre-wrap;margin-top:4px">{{ $revisionRecord->answer }}</div>
    </div>
    <div style="font-weight:700;margin:14px 0 6px">Ringkasan Perubahan Item</div>
    @php $hasChanges = false; @endphp
    @foreach ($before->keys()->merge($after->keys())->unique() as $itemId)
        @php
            $previous = $before->get($itemId);
            $current = $after->get($itemId);
            $changes = [];
            if ($previous && $current) {
                foreach ($fields as $field => $label) {
                    $from = $formatValue($previous[$field] ?? null, $field);
                    $to = $formatValue($current[$field] ?? null, $field);
                    if ($from !== $to) $changes[] = [$label, $from, $to];
                }
            }
        @endphp
        @if (!$previous || !$current || count($changes))
            @php $hasChanges = true; @endphp
            <div style="border-top:1px solid #e5eaf3;padding:8px 0">
                <strong>{{ $current['name'] ?? $previous['name'] ?? 'Item' }}</strong>
                @if (!$previous)<div>Item ditambahkan</div>
                @elseif (!$current)<div>Item tidak lagi tercantum dalam pengiriman terbaru</div>
                @else
                    @foreach ($changes as [$label, $from, $to])
                        <div style="margin-top:5px"><span style="color:#657895">{{ $label }}:</span> {{ $from }} → <strong>{{ $to }}</strong></div>
                    @endforeach
                @endif
            </div>
        @endif
    @endforeach
    @if (!$hasChanges)<div style="color:#657895">Tidak ada perubahan pada data item yang tercatat dalam snapshot.</div>@endif
    <div style="font-size:11px;color:#657895;margin-top:8px">Ringkasan berdasarkan snapshot pengiriman item; perubahan brief dan lampiran tidak tercakup.</div>
</div>

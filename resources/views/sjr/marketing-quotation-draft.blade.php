@extends('layouts.app')
@section('title', 'Draft Penawaran Harga')
@section('page-title', 'Draft Penawaran Harga')
@section('content')
<style>
    .page-content:has(.ph-card) { padding-top:clamp(16px, 2vw, 28px); }
    .ph-card { background:#fff; border:1px solid #dbe5f4; border-radius:12px; padding:18px; font-size:13px; line-height:1.45; }
    .ph-project { margin-bottom:14px; }
    .ph-project a { font-size:12px; font-weight:600; }
    .ph-project h2 { margin:8px 0 2px; font-size:20px; line-height:1.3; }
    .ph-project p { margin:0; color:#526783; }
    #ph-draft [hidden] { display:none; }
    .ph-items { display:grid; gap:8px; }
    .ph-item { border:1px solid #dbe5f4; border-radius:10px; }
    .ph-item > summary { display:grid; grid-template-columns:minmax(0,1fr) repeat(2,minmax(110px,auto)) 16px; align-items:center; gap:12px; padding:10px 12px; cursor:pointer; background:#f3f7fc; border-radius:9px; }
    .ph-item > summary::-webkit-details-marker { display:none; }
    .ph-item[open] > summary { border-bottom:1px solid #dbe5f4; border-radius:9px 9px 0 0; }
    .ph-item[open] > summary { grid-template-columns:minmax(0,1fr) minmax(110px,auto) 16px; }
    .ph-item[open] > summary .ph-summary-subtotal { display:none; }
    .ph-item > summary::after { content:''; width:7px; height:7px; border-right:2px solid #2455ad; border-bottom:2px solid #2455ad; transform:rotate(-45deg); justify-self:center; }
    .ph-item[open] > summary::after { transform:rotate(45deg); }
    .ph-item small { display:block; color:#526783; font-size:12px; }
    .ph-item-body { padding:12px; }
    .ph-methods { min-width:0; margin:0 0 10px; border:0; padding:0; }
    .ph-methods legend { margin-bottom:8px; font-weight:700; }
    .ph-options { display:flex; flex-wrap:wrap; gap:4px 22px; }
    .ph-option { display:inline-flex; align-items:center; gap:7px; min-height:28px; cursor:pointer; }
    .ph-option:has(:checked) { color:#17448b; font-weight:600; }
    .ph-option input { accent-color:#2455ad; margin:0; }
    .ph-results { display:grid; grid-template-columns:repeat(auto-fit,minmax(135px,1fr)); gap:12px; margin-top:12px; padding:8px 10px; border-radius:8px; background:#eef4fc; }
    .ph-results strong { color:#173e79; }
    .ph-results [data-unit-price-result] small,
    .ph-results [data-unit-price-result] strong { color:#176397; }
    .ph-price-status { margin:12px 0 0; color:#526783; }
    .ph-field { max-width:290px; }
    .ph-field { display:grid; gap:5px; font-size:13px; }
    .ph-field input,.ph-table input { box-sizing:border-box; width:100%; min-height:34px; border:1px solid #bacbe3; border-radius:6px; background:#fff; padding:5px 8px; font:inherit; }
    .ph-detail-margins,.ph-cost { margin-top:10px; }
    .ph-detail-margins > p { margin:0 0 8px; }
    .ph-table-scroll { overflow-x:auto; border:1px solid #dbe5f4; border-radius:8px; }
    .ph-table { width:100%; border-collapse:collapse; text-align:left; font-size:13px; }
    .ph-table th,.ph-table td { padding:6px 10px; border-bottom:1px solid #dbe5f4; }
    .ph-table tbody:last-child tr:last-child > * { border-bottom:0; }
    .ph-table thead { background:#eef4fc; }
    .ph-table .ph-component-group { background:#f7f9fc; color:#405575; font-size:12px; }
    .ph-table tr[data-component-cost] { font-size:11.5px; }
    .ph-table tr[data-component-cost] th { font-weight:500; }
    .ph-table input { max-width:150px; min-width:85px; }
    .ph-money { white-space:nowrap; font-variant-numeric:tabular-nums; }
    .ph-cost summary { color:#2455ad; cursor:pointer; font-size:13px; }
    .ph-footer { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; margin-top:12px; padding-top:12px; border-top:1px solid #dbe5f4; }
    .ph-footer strong { display:block; font-size:16px; }
    .ph-footer #ph-total-label,
    .ph-footer #ph-total { color:#176344; }
    .ph-footer small { color:#526783; font-size:12px; }
    @media(max-width:640px) {
        .ph-item > summary { grid-template-columns:repeat(2,minmax(0,1fr)) 16px; }
        .ph-item[open] > summary { grid-template-columns:repeat(2,minmax(0,1fr)) 16px; }
        .ph-item-name { grid-column:1 / 3; }
        .ph-item > summary::after { grid-row:1; grid-column:3; }
    }
    .ph-actions { display:flex; flex-wrap:wrap; gap:8px; }
    .ph-actions button { min-height:42px; border:1px solid #dbe5f4; border-radius:10px; padding:8px 16px; color:#2455ad; background:#fff; cursor:pointer; font:inherit; font-weight:700; }
    .ph-actions button:hover { background:#f3f7fc; }
    .ph-actions button:last-child { border-color:#246fe3; background:#246fe3; color:#fff; }
    .ph-actions button:last-child:hover { background:#1d5fc7; }
</style>
<section class="ph-card">
    <header class="ph-project">
        <a href="{{ route('sjr.marketing.hpp.show', $record->job_number) }}">Kembali ke HPP Final</a>
        <h2>{{ $record->job_title }}</h2>
        <p>{{ $record->job_number }} · {{ $record->client_name }}</p>
    </header>
    @if(session('ph_success')) <p role="status">{{ session('ph_success') }}</p> @endif
    @if($errors->any())
        <ul role="alert">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    @endif
    @php($money = static fn ($amount) => 'Rp '.number_format($amount, 0, ',', '.'))
    <form method="post" action="{{ route('sjr.marketing.ph.save', $record->job_number) }}" id="ph-draft">
        @csrf
        @php($firstInvalidItem = collect($errors->keys())->map(fn ($key) => explode('.', $key))->first(fn ($parts) => $parts[0] === 'items' && isset($parts[1]) && array_key_exists($parts[1], $items)))
        <div class="ph-items">
            @foreach($items as $id => $item)
                @php($line = $draft[$id] ?? [])
                @php($mode = old("items.$id.mode", $line['mode'] ?? 'margin'))
                @php($detailMode = in_array($mode, ['detail', 'detail_price'], true))
                <details class="ph-item" name="ph-pricing-item" data-cost="{{ $item['total'] }}" data-quantity="{{ $item['quantity'] }}"
                    @if($firstInvalidItem ? (string) $id === $firstInvalidItem[1] : $loop->first) open @endif>
                    <summary>
                        <span class="ph-item-name"><strong>{{ $item['name'] }}</strong><small>{{ $item['quantity'] }} unit</small></span>
                        <span><small>HPP total item</small><strong class="ph-money">{{ $money($item['total']) }}</strong></span>
                        <span class="ph-summary-subtotal"><small>Subtotal item</small><strong class="ph-money" data-subtotal>Belum diisi</strong></span>
                    </summary>
                    <div class="ph-item-body">
                        <fieldset class="ph-methods">
                            <legend>Cara hitung harga</legend>
                            <div class="ph-options">
                                @foreach(['margin' => 'Margin per item', 'price' => 'Harga jual per unit', 'detail' => 'Margin per rincian', 'detail_price' => 'Harga jual per rincian'] as $option => $label)
                                    @if($item['pricing_components'] || in_array($option, ['margin', 'price'], true))
                                        <label class="ph-option">
                                            <input type="radio" name="items[{{ $id }}][mode]" value="{{ $option }}" data-pricing-mode
                                                @checked($mode === $option)>
                                            {{ $label }}
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        </fieldset>
                            <label class="ph-field" data-item-value-field @if($detailMode) hidden @endif>
                                <span data-item-value-label>{{ $mode === 'price' ? 'Harga jual per unit (Rp)' : 'Target margin (%)' }}</span>
                                <input name="items[{{ $id }}][value]" type="number" min="{{ $mode === 'price' ? 1 : 0 }}"
                                    max="{{ $mode === 'price' ? 1000000000 : 99.99 }}" step="{{ $mode === 'price' ? 1 : 0.01 }}"
                                    data-item-value @if($detailMode) disabled @else required @endif
                                    aria-label="Nilai harga jual {{ $item['name'] }}" value="{{ old("items.$id.value", $line['value'] ?? '') }}">
                            </label>
                        @if($item['pricing_components'])
                            <div class="ph-detail-margins" data-detail-margins @if(!$detailMode) hidden @endif>
                                <p><small data-detail-hint>{{ $mode === 'detail_price' ? 'Kolom kosong memakai biaya HPP.' : 'Kolom kosong memakai margin 0%.' }}</small></p>
                                <div class="ph-table-scroll">
                                    <table class="ph-table">
                                        <thead><tr><th scope="col">Material / Jasa</th><th scope="col">Biaya HPP</th><th scope="col" data-detail-margin-cell @if($mode === 'detail_price') hidden @endif>Margin (%)</th><th scope="col">Harga jual rincian</th></tr></thead>
                                        @foreach(collect($item['pricing_components'])->groupBy('group', preserveKeys: true) as $group => $components)
                                            @php($groupLabel = $group === 'materials' ? 'Material' : 'Proses / Jasa')
                                            <tbody>
                                                <tr>
                                                    <th class="ph-component-group" scope="rowgroup" data-component-group
                                                        colspan="{{ $mode === 'detail_price' ? 3 : 4 }}">{{ $groupLabel }}</th>
                                                </tr>
                                                @foreach($components as $key => $component)
                                                    <tr data-component-cost="{{ $component['cost'] }}">
                                                        <th scope="row">{{ $component['label'] }}</th>
                                                        <td class="ph-money">{{ $money($component['cost']) }}</td>
                                                        <td data-detail-margin-cell @if($mode === 'detail_price') hidden @endif><input type="number" name="items[{{ $id }}][detail_margins][{{ $key }}]"
                                                            min="0" max="99.99" step="0.01" placeholder="0%"
                                                            aria-label="Margin {{ $component['label'] }} untuk {{ $item['name'] }}"
                                                            data-component-margin @disabled($mode !== 'detail')
                                                            value="{{ old("items.$id.detail_margins.$key", $line['detail_margins'][$key] ?? '') }}"></td>
                                                        <td class="ph-money">
                                                            <span data-component-result @if($mode === 'detail_price') hidden @endif>—</span>
                                                            <input type="number" name="items[{{ $id }}][detail_prices][{{ $key }}]"
                                                                min="0" max="1000000000" step="1"
                                                                aria-label="Harga jual {{ $component['label'] }} untuk {{ $item['name'] }}"
                                                                data-component-price @if($mode !== 'detail_price') hidden disabled @endif
                                                                value="{{ old("items.$id.detail_prices.$key", $line['detail_prices'][$key] ?? '') }}">
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        @endforeach
                                    </table>
                                </div>
                            </div>
                        @endif
                        <details class="ph-cost" data-cost-details @if($detailMode) hidden @endif>
                            <summary>Rincian HPP internal</summary>
                            <small>Rata-rata per unit {{ $money($item['total'] / $item['quantity']) }}</small>
                        @foreach(['materials' => ['Material terpakai', 'material'], 'processes' => ['Proses / Jasa', 'services']] as $key => [$label, $subtotalKey])
                            <small><strong>{{ $label }}</strong> · {{ isset($item[$subtotalKey]) ? $money($item[$subtotalKey]) : '—' }}</small>
                            @if(!empty($item[$key]))
                                <ul>
                                    @foreach($item[$key] as $component)
                                        <li>{{ $component['name'] }} · {{ isset($component['cost']) ? $money($component['cost']) : '—' }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        @endforeach
                        </details>
                        <p class="ph-price-status" data-price-status hidden></p>
                        <div class="ph-results" data-price-results hidden>
                            <span data-unit-price-result @if($mode === 'price') hidden @endif><small>Harga jual per unit</small><strong class="ph-money" data-price>—</strong></span>
                            <span><small>Margin aktual</small><strong data-margin>—</strong></span>
                            <span><small>Subtotal item</small><strong class="ph-money" data-item-subtotal>Belum diisi</strong></span>
                        </div>
                    </div>
                </details>
            @endforeach
        </div>
        <div class="ph-footer">
            <div>
                <span id="ph-total-label">Subtotal sementara</span>
                <strong class="ph-money" id="ph-total">—</strong>
                <small id="ph-rounding-note" hidden></small>
                <small id="ph-progress">0 dari {{ count($items) }} item sudah dihitung</small>
            </div>
            <div class="ph-actions">
                <button type="submit" name="action" value="save">Simpan Draft</button>
                <button type="submit" name="action" value="preview">Simpan &amp; Pratinjau PH</button>
            </div>
        </div>
    </form>
</section>
<script>
    (() => {
    const form = document.getElementById('ph-draft');
    const rows = form.querySelectorAll('[data-cost]');
    const roundingNote = document.getElementById('ph-rounding-note');
    const number = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 });
    const rupiah = value => 'Rp ' + number.format(value);

    function updatePricing() {
        let total = 0;
        let pricedItems = 0;
        for (const row of rows) {
            const mode = (row.querySelector('[data-pricing-mode]:checked') ?? row.querySelector('[data-pricing-mode]')).value;
            const input = row.querySelector('[data-item-value]');
            const details = row.querySelector('[data-detail-margins]');
            const detailPriceMode = mode === 'detail_price';
            const detailMode = mode === 'detail' || detailPriceMode;
            input.disabled = detailMode;
            row.querySelector('[data-item-value-field]').hidden = detailMode;
            row.querySelector('[data-item-value-label]').textContent = mode === 'price' ? 'Harga jual per unit (Rp)' : 'Target margin (%)';
            row.querySelector('[data-cost-details]').hidden = detailMode;
            input.required = !detailMode;
            input.min = mode === 'price' ? '1' : '0';
            input.max = mode === 'price' ? '1000000000' : '99.99';
            input.step = mode === 'price' ? '1' : '0.01';
            if (details) {
                details.hidden = !detailMode;
                details.querySelector('[data-detail-hint]').textContent = detailPriceMode
                    ? 'Kolom kosong memakai biaya HPP.'
                    : 'Kolom kosong memakai margin 0%.';
                for (const heading of details.querySelectorAll('[data-component-group]')) {
                    heading.colSpan = detailPriceMode ? 3 : 4;
                }
                for (const cell of details.querySelectorAll('[data-detail-margin-cell]')) cell.hidden = detailPriceMode;
            }
            const quantity = Number(row.dataset.quantity);
            const cost = Number(row.dataset.cost);
            let pricedTotal = cost;
            let valid = detailMode || input.validity.valid;
            for (const component of row.querySelectorAll('[data-component-cost]')) {
                const marginInput = component.querySelector('[data-component-margin]');
                const priceInput = component.querySelector('[data-component-price]');
                const result = component.querySelector('[data-component-result]');
                marginInput.disabled = mode !== 'detail';
                priceInput.hidden = priceInput.disabled = !detailPriceMode;
                result.hidden = detailPriceMode;
                if (!detailMode) continue;

                const componentCost = Number(component.dataset.componentCost);
                if (detailPriceMode) {
                    valid = valid && priceInput.validity.valid;
                    if (priceInput.value !== '') pricedTotal += priceInput.valueAsNumber - componentCost;
                } else {
                    valid = valid && marginInput.validity.valid;
                    const margin = Math.round((marginInput.valueAsNumber || 0) * 100);
                    const uplift = componentCost * margin / (10000 - margin);
                    pricedTotal += uplift;
                    result.textContent = marginInput.validity.valid ? rupiah(componentCost + uplift) : '—';
                }
            }
            if (mode === 'margin') {
                pricedTotal = cost * 10000 / (10000 - Math.round(input.valueAsNumber * 100));
            }
            const price = mode === 'price' ? input.valueAsNumber : Math.max(1, Math.ceil(pricedTotal / quantity));
            valid = valid && Number.isFinite(price) && price <= 1000000000;
            const subtotal = price * quantity;
            row.querySelector('[data-unit-price-result]').hidden = mode === 'price';
            row.querySelector('[data-price]').textContent = valid ? rupiah(price) : '—';
            const subtotalText = valid ? rupiah(subtotal)
                : (!detailMode && input.value === '' && !input.validity.badInput ? 'Belum diisi' : 'Periksa harga');
            const status = row.querySelector('[data-price-status]');
            status.hidden = valid;
            status.textContent = subtotalText === 'Belum diisi' ? 'Harga belum diisi' : 'Periksa harga';
            row.querySelector('[data-price-results]').hidden = !valid;
            row.querySelector('[data-subtotal]').textContent = subtotalText;
            row.querySelector('[data-item-subtotal]').textContent = subtotalText;
            row.querySelector('[data-margin]').textContent = valid ? number.format((subtotal - cost) / subtotal * 100) + '%' : '—';
            if (valid) {
                total += subtotal;
                pricedItems++;
            }
        }
        const complete = pricedItems === rows.length && rows.length > 0;
        const adjustedTotal = Math.max(1000, Math.round(total / 1000) * 1000);
        const adjustment = adjustedTotal - total;
        roundingNote.hidden = pricedItems === 0 || adjustment === 0;
        roundingNote.textContent = 'Pembulatan otomatis: ' + (adjustment < 0 ? '−' : '+') + rupiah(Math.abs(adjustment));
        document.getElementById('ph-total-label').textContent = complete ? 'Total penawaran' : 'Subtotal sementara';
        document.getElementById('ph-total').textContent = pricedItems > 0 ? rupiah(adjustedTotal) : '—';
        document.getElementById('ph-progress').textContent = `${pricedItems} dari ${rows.length} item sudah dihitung`;
    }

    let openingInvalidPanel = false;
    form.addEventListener('invalid', event => {
        if (openingInvalidPanel) return;
        const panel = event.target.closest('.ph-item');
        if (!panel) return;
        panel.open = true;
        openingInvalidPanel = true;
        queueMicrotask(() => { openingInvalidPanel = false; });
    }, true);

    form.addEventListener('input', updatePricing);
    form.addEventListener('change', updatePricing);
    updatePricing();
    })();
</script>
@endsection

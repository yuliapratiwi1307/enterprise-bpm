@once
    <style>
        .sjr-pw .pw-services { border-top:1px solid #dce5f0; background:#f8fafd; }
        .sjr-pw .pw-service { margin:12px; padding:14px; border:1px solid #dce5f0; border-radius:10px; background:#fff; }
        .sjr-pw .pw-service-intro { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:flex-start; gap:6px 12px; }
        .sjr-pw .pw-service-intro h4 { margin:0; font-size:1rem; color:#183357; }
        .sjr-pw .pw-service-intro p { margin:4px 0 0; color:#526782; overflow-wrap:anywhere; }
        .sjr-pw .pw-service-summary { display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%,150px),1fr)); gap:8px; margin:12px 0; }
        .sjr-pw .pw-service-summary > div { min-width:0; padding:10px 12px; border-radius:8px; background:#f1f5fb; }
        .sjr-pw .pw-service-summary dt, .sjr-pw .pw-service small { display:block; color:#4d627e; font-size:.78rem; }
        .sjr-pw .pw-service-summary dd { margin:2px 0; color:#183357; font-weight:700; overflow-wrap:anywhere; }
        .sjr-pw .pw-service-summary .pw-service-total { background:#eaf4ff; }
        .sjr-pw .pw-service-total dd { font-size:1.15rem; font-variant-numeric:tabular-nums; }
        .sjr-pw .pw-service-details { margin-top:8px; border:1px solid #dce5f0; border-radius:8px; }
        .sjr-pw .pw-service-details > summary { padding:9px 12px; cursor:pointer; color:#225293; font-weight:600; }
        .sjr-pw .pw-service-details[open] > summary { border-bottom:1px solid #dce5f0; }
        .sjr-pw .pw-service .pw-service-form { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px 14px; margin:0; padding:12px; }
        .sjr-pw .pw-service-wide { grid-column:1/-1; }
        .sjr-pw .pw-service-submit { display:flex; justify-content:flex-end; }
        .sjr-pw .pw-service-history ul { list-style:none; margin:0; padding:0 12px; }
        .sjr-pw .pw-service-history li { display:grid; grid-template-columns:minmax(0,1fr) auto; gap:4px 12px; padding:10px 0; overflow-wrap:anywhere; }
        .sjr-pw .pw-service-history li + li { border-top:1px solid #e3ebf5; }
        .sjr-pw .pw-service-history li p { grid-column:1/-1; margin:0; color:#4d627e; }
        @media (max-width:600px) {
            .sjr-pw .pw-service .pw-service-form, .sjr-pw .pw-service-history li { grid-template-columns:1fr; }
        }
    </style>
@endonce

<section id="pw-process-verification-{{ $item['item_id'] }}" class="pw-services" aria-labelledby="pw-process-title-{{ $item['item_id'] }}">
    <div class="pw-item-heading">
        <h3 id="pw-process-title-{{ $item['item_id'] }}">Verifikasi Proses / Jasa</h3>
    </div>
    @if((int) session('pw_process_item') === (int) $item['item_id'] && session('pw_process_success'))
        <p class="pw-good" role="status">{{ session('pw_process_success') }}</p>
    @endif
    @unless($processVerificationEnabled)
        <p class="pw-note">Penyimpanan konfirmasi tarif belum tersedia sampai migration Proses / Jasa diterapkan.</p>
    @endunless
    @forelse($item['processes'] ?? [] as $index => $process)
        @php
            $key = $item['item_id'].':'.$index;
            $history = $processHistory->get($key, collect());
            $latest = $history->first();
            $money = static fn ($amount) => 'Rp '.rtrim(rtrim(number_format((float) $amount, 4, ',', '.'), '0'), ',');
            $workType = $latest->work_type ?? $process['work_type'] ?? '';
            $formId = 'pw-process-'.str_replace(':', '-', $key);
            $canConfirm = $processVerificationEnabled && !$sentItems->has($item['item_id']) && !empty($process['unit'])
                && is_numeric($process['quantity'] ?? null) && $process['quantity'] > 0;
        @endphp
        <article class="pw-service">
            <div class="pw-service-intro">
                <div>
                    <h4>{{ $process['name'] }}</h4>
                    @if(!empty($process['spec']))
                        <p>{{ $process['spec'] }}</p>
                    @endif
                </div>
                <span class="pw-table-status {{ $latest ? 'is-verified' : 'is-pending' }}">{{ $latest ? 'Terverifikasi' : 'Belum diverifikasi' }}</span>
            </div>
            <dl class="pw-service-summary">
                <div>
                    <dt>Kebutuhan</dt>
                    <dd>{{ $process['quantity'] ?? '—' }} {{ $process['unit'] ?? '' }}</dd>
                    <small>Acuan Production {{ isset($process['unit_price']) ? $money($process['unit_price']) : 'belum tersedia' }}</small>
                </div>
                @if($latest)
                    <div>
                        <dt>Kontraktor</dt>
                        <dd>{{ $latest->contractor_name }}</dd>
                        <small>{{ $latest->work_type === 'internal' ? 'Internal' : 'Eksternal' }} · {{ \Illuminate\Support\Carbon::parse($latest->confirmed_on)->format('d/m/Y') }}</small>
                    </div>
                    <div class="pw-service-total">
                        <dt>Total terverifikasi</dt>
                        <dd>{{ $money($latest->unit_price * $process['quantity']) }}</dd>
                        <small>{{ $money($latest->unit_price) }} / {{ $process['unit'] }}</small>
                    </div>
                @endif
            </dl>
            @if($canConfirm)
                <details class="pw-service-details">
                    <summary>{{ $latest ? 'Revisi tarif' : 'Konfirmasi tarif' }}</summary>
                    <form class="pw-form pw-service-form" method="POST" action="{{ route('sjr.procurement.process.save', [$record->id, $item['item_id'], $index]) }}">
                        @csrf
                        <div>
                            <label for="{{ $formId }}-type">Jenis kontraktor</label>
                            <select id="{{ $formId }}-type" name="work_type" required>
                                <option value="">Pilih jenis kontraktor</option>
                                <option value="internal" @selected($workType === 'internal')>Internal</option>
                                <option value="external" @selected($workType === 'external')>Eksternal</option>
                            </select>
                        </div>
                        <div>
                            <label for="{{ $formId }}-contractor">Nama kontraktor</label>
                            <input id="{{ $formId }}-contractor" name="contractor_name" value="{{ $latest->contractor_name ?? '' }}" maxlength="180" required>
                        </div>
                        <div>
                            <label for="{{ $formId }}-price">Tarif per {{ $process['unit'] }} (Rp)</label>
                            <input id="{{ $formId }}-price" name="unit_price" type="number" min="0" max="999999999999" step="0.0001" value="{{ $latest->unit_price ?? '' }}" required>
                        </div>
                        <div>
                            <label for="{{ $formId }}-date">Tanggal konfirmasi</label>
                            <input id="{{ $formId }}-date" name="confirmed_on" type="date" max="{{ now()->toDateString() }}" value="{{ now()->toDateString() }}" required>
                        </div>
                        <div class="pw-service-wide">
                            <label for="{{ $formId }}-notes">Catatan</label>
                            <textarea id="{{ $formId }}-notes" name="notes" maxlength="2000">{{ $latest->notes ?? '' }}</textarea>
                        </div>
                        <div class="pw-service-wide pw-service-submit"><button class="btn btn-primary" type="submit">Simpan konfirmasi</button></div>
                    </form>
                </details>
            @elseif($processVerificationEnabled && !$sentItems->has($item['item_id']))
                <p class="pw-note">Jumlah atau satuan dari Production belum lengkap.</p>
            @endif
            @if($history->isNotEmpty())
                <details class="pw-service-details pw-service-history">
                    <summary>Riwayat konfirmasi ({{ $history->count() }})</summary>
                    <ul>
                        @foreach($history as $revision)
                            <li>
                                <div>
                                    <strong>{{ $revision->contractor_name }}</strong>
                                    <small>{{ $revision->work_type === 'internal' ? 'Internal' : 'Eksternal' }} · {{ \Illuminate\Support\Carbon::parse($revision->confirmed_on)->format('d/m/Y') }}</small>
                                </div>
                                <strong>{{ $money($revision->unit_price) }} / {{ $process['unit'] }}</strong>
                                @if($revision->notes)<p>{{ $revision->notes }}</p>@endif
                            </li>
                        @endforeach
                    </ul>
                </details>
            @endif
        </article>
    @empty
        <p class="pw-note">{{ !empty($item['no_process_required']) ? 'Tanpa Proses / Jasa.' : 'Belum ada Proses / Jasa pada serah terima item ini.' }}</p>
    @endforelse
</section>

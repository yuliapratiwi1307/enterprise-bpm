@extends('layouts.app')
@section('title', 'HPP Final')
@section('page-title', 'HPP Final')
@section('content')
<section style="background:#fff;border:1px solid #dbe5f4;border-radius:12px;padding:20px;max-width:960px;">
    <a href="{{ route('dashboard') }}">Kembali ke Job Workspace</a>
    <h2 style="margin:12px 0 4px;">{{ $record->job_title }}</h2>
    <p>{{ $record->job_number }} · Disetujui {{ $record->approver ?? 'Production' }}
        · {{ \Illuminate\Support\Carbon::parse($record->approved_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
    <?php $money = static fn ($amount) => 'Rp '.number_format($amount, 0, ',', '.'); ?>
    <div style="overflow-x:auto;">
    <table style="width:100%;border-collapse:collapse;text-align:left;">
        <thead style="background:#eef4fc;"><tr><th>Item</th><th>Material terpakai</th><th>Proses / Jasa</th><th>HPP item</th></tr></thead>
        <tbody>
            @foreach($cost['items'] as $item)
                <tr style="border-bottom:1px solid #dbe5f4;">
                    <th scope="row" style="padding:8px;">{{ $item['name'] }}</th>
                    <td>{{ $money($item['material']) }}</td>
                    <td>{{ $money($item['services']) }}</td>
                    <td><strong>{{ $money($item['total']) }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    <p><strong>Total HPP proyek {{ $money($cost['total']) }}</strong></p>
    @if($draftAvailable)
        <a href="{{ route('sjr.marketing.ph.draft', $record->job_number) }}"
            style="display:inline-block;background:#2455ad;color:#fff;padding:9px 14px;border-radius:8px;text-decoration:none;font-weight:600;">
            {{ $hasDraft ? 'Lanjutkan Draft PH' : 'Buat Draft PH' }}
        </a>
    @endif
</section>
@endsection

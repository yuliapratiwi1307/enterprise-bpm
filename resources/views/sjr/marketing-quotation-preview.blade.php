<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Penawaran Harga — {{ $jobNumber }}</title>
    <style>
        :root { color:#172b3b; font:14px/1.5 Arial,sans-serif; background:#eef3f8; }
        * { box-sizing:border-box; }
        body { margin:0; }
        .toolbar { max-width:210mm; margin:16px auto; padding:0 12px; display:flex; align-items:center; justify-content:space-between; gap:12px; }
        .toolbar a { color:#175781; }
        .toolbar button { background:#125a84; color:white; border:0; border-radius:6px; padding:9px 15px; font:inherit; cursor:pointer; }
        .sheet { max-width:210mm; min-height:297mm; margin:0 auto 24px; position:relative; background:linear-gradient(to right,#125a84 29%,white 29%); box-shadow:0 4px 20px #102a4322; }
        .recipient { position:absolute; top:0; left:0; width:29%; padding:14mm 6mm; color:white; overflow-wrap:anywhere; }
        .recipient p { margin:0 0 5mm; }
        .recipient .brand { font-size:18px; font-weight:bold; margin-bottom:15mm; }
        .recipient .label { display:block; font-size:10px; letter-spacing:.1em; text-transform:uppercase; color:#daefff; }
        .content { margin-left:29%; padding:15mm 9mm 12mm; }
        .heading { margin:0 0 3mm; text-align:right; color:#125a84; font-size:30px; line-height:1.05; }
        .reference { text-align:right; color:#465d70; margin:0 0 10mm; }
        .project { font-size:17px; margin:0 0 5mm; overflow-wrap:anywhere; }
        table { width:100%; border-collapse:collapse; text-align:left; font-size:12px; }
        th,td { padding:8px 5px; vertical-align:top; }
        thead { border-top:2px solid #125a84; border-bottom:1px solid #afc2cf; }
        tbody tr { border-bottom:1px solid #dce5ec; }
        tbody th { overflow-wrap:anywhere; }
        .numeric { text-align:right; white-space:nowrap; font-variant-numeric:tabular-nums; }
        .totals { margin:7mm 0 0 auto; width:max-content; max-width:100%; break-inside:avoid; }
        .totals div { display:flex; justify-content:space-between; gap:10px; padding:4px 9px; }
        .totals .grand { background:#125a84; color:white; font-weight:bold; margin-top:6px; padding:8px 9px; }
        @media screen and (max-width:640px) {
            .sheet { min-height:0; background:white; }
            .recipient { position:static; width:auto; background:#125a84; padding:16px; }
            .recipient p,.recipient .brand { margin-bottom:8px; }
            .content { margin:0; padding:20px 12px; }
            .heading { font-size:24px; }
        }
        @page { size:A4; margin:10mm; }
        @media print {
            :root { background:white; print-color-adjust:exact; -webkit-print-color-adjust:exact; }
            .toolbar { display:none; }
            .sheet { min-height:276mm; margin:0; box-shadow:none; }
            thead { display:table-header-group; }
            tr { break-inside:avoid; }
        }
    </style>
</head>
<body>
    @php($money = static fn ($amount) => 'Rp '.number_format($amount, 0, ',', '.'))
    <nav class="toolbar" aria-label="Aksi pratinjau">
        <a href="{{ route('sjr.marketing.ph.draft', $jobNumber) }}">Kembali ke Draft PH</a>
        <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
    </nav>
    <article class="sheet">
        <aside class="recipient">
            <p class="brand">{{ config('app.name') }}</p>
            <p><span class="label">Kepada</span><strong>{{ $client }}</strong></p>
            <p><span class="label">Status</span>Draft · Belum diterbitkan</p>
        </aside>
        <main class="content">
            <h1 class="heading">PENAWARAN HARGA</h1>
            <p class="reference">Referensi {{ $jobNumber }}</p>
            <h2 class="project">{{ $title }}</h2>
            <table aria-label="Rincian penawaran harga">
                <thead>
                    <tr>
                        <th scope="col" class="numeric">Qty</th>
                        <th scope="col">Deskripsi</th>
                        <th scope="col" class="numeric">Harga / unit</th>
                        <th scope="col" class="numeric">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lines as $line)
                        <tr>
                            <td class="numeric">{{ $line['quantity'] }}</td>
                            <th scope="row">{{ $line['name'] }}</th>
                            <td class="numeric">{{ $money($line['unit_price']) }}</td>
                            <td class="numeric">{{ $money($line['subtotal']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="totals">
                @if($rounding !== 0)
                    <div><span>Subtotal</span><span class="numeric">{{ $money($total - $rounding) }}</span></div>
                    <div><span>Pembulatan</span><span class="numeric">{{ $rounding < 0 ? '−' : '+' }}{{ $money(abs($rounding)) }}</span></div>
                @endif
                <div class="grand"><span>Total sebelum pajak</span><span class="numeric">{{ $money($total) }}</span></div>
            </div>
        </main>
    </article>
</body>
</html>

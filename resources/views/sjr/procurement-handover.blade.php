@extends('layouts.app')
@section('title','Job Workspace — Procurement')
@section('eyebrow','Workspace')
@section('page-title','Job Workspace')
@section('page-description','Verifikasi harga dan ketersediaan material Project.')
@section('content')
{{-- SJR_PROCUREMENT_VERIFICATION_V3 --}}
<style>
.pw-alt-layout{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:16px;
    margin-top:8px;
}

.pw-alt-column{
    display:grid;
    gap:14px;
    align-content:start;
}

.pw-alt-full{
    grid-column:1 / -1;
}

.pw-alt-supplier-box{
    padding:14px;
    border:1px solid #dce3eb;
    border-radius:12px;
    background:#f8fafc;
}

.pw-alt-or{
    text-align:center;
    font-size:12px;
    font-weight:700;
    color:#64748b;
    margin:6px 0;
    text-transform:uppercase;
    letter-spacing:.04em;
}

@media (max-width: 900px){
    .pw-alt-layout{
        grid-template-columns:1fr;
    }

    .pw-alt-full{
        grid-column:auto;
    }
}
.sjr-pw{color:#19375c;font-size:13px;max-width:none;margin:0}.sjr-pw *{box-sizing:border-box}.sjr-pw h2{font-size:15px;margin:0 0 14px}.sjr-pw h1{font-size:24px;margin:6px 0}.sjr-pw p{margin:6px 0}.sjr-pw small,.sjr-pw .muted{color:#64748b}.sjr-pw .pw-card{background:white;border:1px solid #dce5f2;border-radius:12px;padding:16px;margin-bottom:12px;min-width:0}.sjr-pw .pw-layout{display:grid;grid-template-columns:minmax(0,1.85fr) minmax(0,1fr);gap:12px;align-items:start}.sjr-pw .pw-top,.sjr-pw .pw-row{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}.sjr-pw .pw-top{margin-bottom:18px}.sjr-pw .pw-state{color:#93651e;background:#f8f2e7;border-radius:6px;padding:5px 9px;display:inline-block}.sjr-pw a{color:#245eaa}.sjr-pw .pw-back,.sjr-pw button{font:inherit;color:#2866b5;border:1px solid #cbdcf1;background:white;border-radius:7px;padding:8px 12px;cursor:pointer}.sjr-pw button:disabled{opacity:.4;cursor:default}.sjr-pw .pw-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;margin:12px 0}.sjr-pw .pw-stat{padding:12px;background:#eff4fa;border:1px solid #dce5f2;border-radius:7px}.sjr-pw .pw-stat strong{display:block;font-size:21px;margin-top:4px}.sjr-pw .pw-nav{display:flex;align-items:center;gap:6px;margin:8px 0 12px}.sjr-pw .pw-track{display:flex;gap:6px;overflow-x:auto;scroll-behavior:smooth;flex:1;min-width:0;padding:2px}.sjr-pw .pw-tab{flex:0 0 calc((100% - 12px)/3);min-width:130px;text-align:left;position:relative;background:#f1f4f8;border-color:#dce5f2;padding:10px 9px 14px;color:#40536d;overflow-wrap:anywhere}.sjr-pw .pw-tab[aria-selected=true]{background:#e5edfb;color:#215fba;border-color:#adc8f3}.sjr-pw .pw-tab[aria-selected=true]::after{content:"";position:absolute;bottom:0;left:9px;right:9px;height:3px;background:#3479d6;border-radius:3px}.sjr-pw .pw-num{display:inline-block;background:#dce4ed;border-radius:5px;padding:3px 8px;margin-bottom:6px}.sjr-pw .pw-tab[aria-selected=true] .pw-num{background:#3479d6;color:white}.sjr-pw .pw-tab small{display:block;margin-top:5px}.sjr-pw [hidden]{display:none!important}.sjr-pw .pw-detail{border:1px solid #dce5f2;border-radius:8px;margin-top:8px;overflow:hidden}.sjr-pw .pw-detail summary{cursor:pointer;background:#f2f5fa;padding:12px;list-style:none;display:flex;align-items:center;gap:10px}.sjr-pw .pw-detail summary::-webkit-details-marker{display:none}.sjr-pw .pw-detail summary::after{content:'⌄';margin-left:auto;font-size:17px;transition:transform 280ms}.sjr-pw .pw-detail[open] summary::after{transform:rotate(180deg)}.sjr-pw .pw-detail summary small{display:block;margin-top:3px}.sjr-pw .pw-body{padding:12px}.sjr-pw .pw-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.sjr-pw .pw-fields strong{display:block;margin-top:4px;overflow-wrap:anywhere}.sjr-pw .pw-warning{color:#93651e}.sjr-pw .pw-scroll{overflow:auto}.sjr-pw table{width:100%;border-collapse:collapse;font-size:12px}.sjr-pw th,.sjr-pw td{text-align:left;padding:10px;border-bottom:1px solid #e2e9f3;vertical-align:top}.sjr-pw th{background:#edf3fb}.sjr-pw .pw-step{display:flex;gap:8px;margin:12px 0}.sjr-pw .pw-step i{color:#397653}.sjr-pw .pw-note{background:#f2f5fa;border-radius:7px;padding:10px;color:#526984}.sjr-pw .pw-step.current i{color:#3479d6}.sjr-pw .pw-step.pending i{color:#94a3b8}@media(max-width:1000px){.sjr-pw .pw-layout{grid-template-columns:1fr}}@media(max-width:550px){.sjr-pw .pw-tab{flex-basis:70%}.sjr-pw .pw-fields{grid-template-columns:1fr}.sjr-pw .pw-stats{gap:4px}.sjr-pw .pw-stat{padding:8px}}@media(prefers-reduced-motion:reduce){.sjr-pw .pw-track{scroll-behavior:auto}}

.sjr-pw .pw-material-table{min-width:660px}.sjr-pw .pw-material-table tr[data-active=true] td{background:#e8f0fd}.sjr-pw .pw-material-table tbody tr:hover td{background:#f1f5fb}.sjr-pw .pw-search{font:inherit;padding:9px 12px;border:1px solid #cbdcf1;border-radius:7px;min-width:160px;flex:1}.sjr-pw .pw-filter[aria-pressed=true]{background:#e5edfb;border-color:#adc8f3;font-weight:600}.sjr-pw .pw-material-table button{padding:5px 9px}.sjr-pw .pw-selected{margin-top:16px;border-top:1px solid #dce5f2;padding-top:14px}.sjr-pw .pw-selected h2{margin-bottom:6px}.sjr-pw .pw-toolbar{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px}.sjr-pw .pw-layout{grid-template-columns:minmax(0,2.6fr) minmax(0,1fr)}@media(max-width:1100px){.sjr-pw .pw-layout{grid-template-columns:1fr}}

.sjr-pw .pw-inline td{padding:0;background:#f8fafd}.sjr-pw .pw-inline-body{overflow:hidden}.sjr-pw .pw-inline-content{padding:16px;width:100%}.sjr-pw .pw-form{border-top:1px solid #dce5f2;margin-top:16px;padding-top:14px}.sjr-pw .pw-form label{display:block;font-weight:600;margin-bottom:5px}.sjr-pw .pw-form input,.sjr-pw .pw-form select,.sjr-pw .pw-form textarea{width:100%;font:inherit;border:1px solid #cbdcf1;border-radius:6px;padding:9px;background:white}.sjr-pw .pw-form .pw-save{background:#2863d9;color:white;margin-top:12px}.sjr-pw .pw-good{color:#397653}.sjr-pw .pw-error{color:#a22b31}.sjr-pw .pw-inline[hidden]{display:none!important}

/* SJR_PROCUREMENT_FULL_WIDTH_V31 */
.page-content:has([data-pw-root]) {
    width: 100% !important;
    max-width: none !important;
    min-width: 0;
    margin-inline: 0 !important;
    padding-inline: 24px !important;
    box-sizing: border-box;
}
.sjr-pw[data-pw-root] {
    width: 100%;
    max-width: none !important;
    margin: 0;
    min-width: 0;
}
.sjr-pw[data-pw-root] .pw-layout {
    grid-template-columns: minmax(0, 3fr) minmax(0, 1fr);
    gap: 16px;
}
.sjr-pw[data-pw-root] .pw-layout > main,
.sjr-pw[data-pw-root] .pw-layout > aside {
    width: 100%;
    max-width: none;
    min-width: 0;
    margin: 0;
    padding: 0;
}
.sjr-pw[data-pw-root] .pw-scroll {
    max-width: 100%;
    overflow-x: auto;
}
@media (max-width: 1250px) {
    .sjr-pw[data-pw-root] .pw-layout {
        grid-template-columns: minmax(0, 1fr);
    }
}
@media (max-width: 680px) {
    .page-content:has([data-pw-root]) {
        padding-inline: 12px !important;
    }
}

/* SJR_PROCUREMENT_HEADER_ALIGNMENT_V32 */
.page-content:has([data-pw-root]) {
    padding: 34px 46px 32px !important;
    box-sizing: border-box;
}
@media (max-width: 900px) {
    .page-content:has([data-pw-root]) {
        padding: 26px 24px 28px !important;
    }
}
@media (max-width: 680px) {
    .page-content:has([data-pw-root]) {
        padding: 20px 12px 24px !important;
    }
}


/* SJR_PROCUREMENT_ITEM_TABLES_V33 */

/* SJR_PROCUREMENT_TABS_V34 */
.sjr-pw .pw-tabs {
    display:flex;
    align-items:flex-end;
    gap:0;
    overflow-x:auto;
    overflow-y:hidden;
    padding:5px 5px 0;
    margin:5px 0 0;
    border-bottom:1px solid #dce5f2;
    scrollbar-width:thin;
}
.sjr-pw .pw-tab {
    position:relative;
    display:flex;
    align-items:center;
    gap:10px;
    flex:0 0 clamp(220px,28vw,290px);
    width:clamp(220px,28vw,290px);
    height:52px;
    min-width:0;
    padding:0 18px;
    margin:0 -5px 0 0;
    border:1px solid #dce5f2;
    border-bottom:0;
    border-radius:13px 13px 0 0;
    background:#f0f3f9;
    color:#718096;
    cursor:pointer;
    overflow:hidden;
    z-index:1;
    text-align:left;
    font:inherit;
}
.sjr-pw .pw-tab.is-active {
    background:#fff;
    color:#19375c;
    border-color:#dce5f2;
    z-index:3;
}
.sjr-pw .pw-tab-title {
    flex:1;
    min-width:0;
    overflow:hidden;
    white-space:nowrap;
    font-size:13px;
    font-weight:600;
}
.sjr-pw .pw-tab-title span {
    display:inline-block;
    width:max-content;
    animation:pw-tab-marquee 16s linear infinite;
}
.sjr-pw .pw-tab:hover .pw-tab-title span {
    animation-play-state:paused;
}
.sjr-pw .pw-tab-count {
    flex:none;
    padding:4px 9px;
    border-radius:20px;
    background:#e2e9f5;
    color:#65758e;
    font-size:11px;
    font-weight:700;
    white-space:nowrap;
}
.sjr-pw .pw-tab.is-active .pw-tab-count {
    background:#254bc5;
    color:#fff;
}
@keyframes pw-tab-marquee {
    from { transform:translateX(0); }
    to { transform:translateX(-50%); }
}
.sjr-pw .pw-item-group[hidden] {
    display:none !important;
}
.sjr-pw .pw-item-group {
    margin-top:0;
    border-top-left-radius:0;
    border-top-right-radius:0;
}
@media(prefers-reduced-motion:reduce) {
    .sjr-pw .pw-tab-title span {
        animation:none;
    }
}
@media(max-width:680px) {
    .sjr-pw .pw-tab {
        flex-basis:235px;
        width:235px;
    }
}
/* END SJR_PROCUREMENT_TABS_V34 */

/* SJR_PROCUREMENT_TABS_V35 */
.sjr-pw .pw-tab {
    transition: background-color .25s ease, color .25s ease, transform .25s ease, box-shadow .25s ease;
}
.sjr-pw .pw-tab:hover {
    transform: translateY(-1px);
}
.sjr-pw .pw-tab.is-active {
    box-shadow: 0 0 0 1px rgba(37,75,197,.10), 0 -1px 0 rgba(37,75,197,.08);
}
.sjr-pw .pw-tab-count {
    min-width: 28px;
    text-align: center;
    padding: 4px 8px;
}
.sjr-pw .pw-tab-title {
    position: relative;
}
.sjr-pw .pw-tab-title span {
    animation: pw-tab-marquee 12s linear infinite;
    will-change: transform;
}
.sjr-pw .pw-item-group {
    opacity: 1;
    transform: translateY(0);
    transition: opacity .28s ease, transform .28s ease;
}
.sjr-pw .pw-item-group.is-entering {
    animation: pw-panel-in .30s ease;
}
@keyframes pw-panel-in {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
}
/* END SJR_PROCUREMENT_TABS_V35 */

/* SJR_PROCUREMENT_TABS_V36_COMPACT */
.sjr-pw .pw-tab {
    flex-basis: clamp(190px, 23vw, 240px);
    width: clamp(190px, 23vw, 240px);
    height: 44px;
    padding: 0 12px;
    gap: 8px;
}
.sjr-pw .pw-tab-title {
    font-size: 13px;
}
.sjr-pw .pw-tab-count {
    font-size: 11px;
}
/* END SJR_PROCUREMENT_TABS_V36_COMPACT */

/* SJR_PROCUREMENT_SMART_MARQUEE_V37 */
.sjr-pw .pw-tab:not(.is-overflowing) .pw-tab-title span {
    animation: none !important;
    transform: none;
}
.sjr-pw .pw-tab.is-overflowing .pw-tab-title span {
    animation: pw-tab-marquee 12s linear infinite;
    will-change: transform;
}
.sjr-pw .pw-tab.is-overflowing:hover .pw-tab-title span {
    animation-play-state: paused;
}
/* END SJR_PROCUREMENT_SMART_MARQUEE_V37 */




.sjr-pw .pw-item-group{border:1px solid #dce5f2;border-radius:10px;overflow:hidden;margin:14px 0;background:#fff}
.sjr-pw .pw-item-heading{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:13px 15px;background:#f3f6fb;border-bottom:1px solid #dce5f2}
.sjr-pw .pw-item-heading h3{font-size:14px;margin:4px 0;color:#19375c}
.sjr-pw .pw-item-kicker{font-size:10px;font-weight:700;letter-spacing:.06em;color:#64748b}
.sjr-pw .pw-item-count{flex-shrink:0;padding:5px 9px;border-radius:6px;background:#e5edfb;color:#245eaa;font-size:11px;font-weight:600}

.sjr-pw .pw-item-group .pw-material-table{min-width:600px}
.sjr-pw .pw-item-send {
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:12px;
    padding:12px 15px;
    border-top:1px solid #dce5f2;
    background:#f3f6fb;
}
.sjr-pw .pw-item-send-status {
    display:inline-flex;
    align-items:center;
    gap:8px;
    color:#4b607c;
    font-weight:600;
}
.sjr-pw .pw-item-send-status.is-complete { color:#17633b; }
.sjr-pw .pw-item-send-button {
    display:inline-flex;
    justify-content:center;
    align-items:center;
    gap:8px;
    min-height:44px;
    padding:0 16px;
    border:1px solid #2458bd;
    border-radius:9px;
    background:#2458bd;
    color:#fff;
    font:inherit;
    font-weight:700;
    cursor:pointer;
}
.sjr-pw .pw-item-send-button:hover { background:#1c4597; border-color:#1c4597; }
.sjr-pw .pw-item-send-button:focus-visible { outline:2px solid #2458bd; outline-offset:3px; }
@media (max-width:480px) {
    .sjr-pw .pw-item-send form, .sjr-pw .pw-item-send-button { width:100%; }
}

@media(max-width:680px){.sjr-pw .pw-item-heading{align-items:flex-start}}


/* SJR_PROCUREMENT_TABS_V37_INTRINSIC_WIDTH_MARQUEE_FIX */
/* Tab mengikuti panjang judul, dengan batas maksimum ukuran tab saat ini. */
.sjr-pw .pw-tab {
    flex: 0 1 auto;
    width: max-content;
    max-width: 240px;
    min-width: 0;
    height: 44px;
    padding: 0 12px;
    gap: 8px;
}

.sjr-pw .pw-tab-title {
    flex: 0 1 auto;
    width: max-content;
    max-width: 178px;
    min-width: 0;
    overflow: hidden;
    white-space: nowrap;
    font-size: 13px;
}

.sjr-pw .pw-tab-title > span {
    display: inline-block;
    width: max-content;
    white-space: nowrap;
    animation: none !important;
    transform: none;
}

.sjr-pw .pw-tab.is-overflowing .pw-tab-title > span {
    animation: pw-tab-marquee-seamless 12s linear infinite !important;
    will-change: transform;
}

.sjr-pw .pw-tab.is-overflowing .pw-tab-title > span::after {
    content: attr(data-marquee);
    display: inline-block;
    padding-left: 32px;
}

.sjr-pw .pw-tab.is-overflowing:hover .pw-tab-title > span {
    animation-play-state: paused !important;
}

@keyframes pw-tab-marquee-seamless {
    from { transform: translateX(0); }
    to { transform: translateX(calc(-50% - 16px)); }
}

@media (max-width: 680px) {
    .sjr-pw .pw-tab {
        max-width: 235px;
    }
    .sjr-pw .pw-tab-title {
        max-width: 173px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .sjr-pw .pw-tab.is-overflowing .pw-tab-title > span {
        animation: none !important;
    }
}
/* END SJR_PROCUREMENT_TABS_V37_INTRINSIC_WIDTH_MARQUEE_FIX */


/* SJR_PROCUREMENT_TABLE_CONTACTS_V1 */
.sjr-pw .pw-row-toggle { width:34px;height:32px;display:inline-flex;align-items:center;justify-content:center;border:1px solid #d7e1ee;border-radius:8px;background:#fff;color:#365477;cursor:pointer; }
.sjr-pw [data-pw-row][data-active="true"] .pw-row-toggle i { transform:rotate(180deg); }
.sjr-pw .pw-row-toggle i { transition:transform .2s ease; }
.sjr-pw .pw-supplier-contact { display:none!important; }
.sjr-pw .pw-supplier-contact a,.sjr-pw .pw-contact-missing { display:inline-flex;align-items:center;gap:6px;font-size:13px;text-decoration:none;padding:7px 10px;border:1px solid #dce5ef;border-radius:8px;background:#fff; }
.sjr-pw .pw-supplier-contact a:first-child { color:#16864a; }
.sjr-pw .pw-supplier-contact a:nth-child(2) { color:#2563a6; }
.sjr-pw .pw-contact-missing { color:#8a96a5;background:#f7f9fc; }
/* END SJR_PROCUREMENT_TABLE_CONTACTS_V1 */

.sjr-pw .pw-supplier-inline { display:flex;align-items:center;gap:6px;margin-top:8px; }
.sjr-pw .pw-icon-action { width:30px;height:30px;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;border:0;border-radius:50%;background:transparent;color:#2863a8;transition:background .18s ease,color .18s ease,transform .18s ease; }
.sjr-pw .pw-icon-action i { font-size:16px; }
.sjr-pw .pw-icon-action:hover:not(.is-disabled) { background:#edf4fd;color:#174f91;transform:translateY(-1px); }
.sjr-pw .pw-icon-action.is-disabled { color:#9aa7b7;cursor:not-allowed;opacity:.72;pointer-events:none; }
.sjr-pw .pw-price-change { margin-top:7px;font-size:12px;color:#52677f;min-height:18px; }
.sjr-pw .pw-price-change i { margin:0 3px; }
.sjr-pw .pw-price-change.up { color:#b42318; }
.sjr-pw .pw-price-change.down { color:#16794a; }
.sjr-pw .pw-alt-toggle { width:100%;display:flex;align-items:center;justify-content:space-between;gap:10px;border:0!important;border-radius:8px!important;padding:11px 12px!important;background:#f3f6fb!important;color:#19375c!important;text-align:left;font-weight:700!important; }
.sjr-pw .pw-alt-toggle i { transition:transform .25s ease; }
.sjr-pw .pw-alt-toggle[aria-expanded=true] i { transform:rotate(180deg); }
.sjr-pw .pw-alt-body { display:grid;grid-template-rows:0fr;opacity:0;transition:grid-template-rows .28s ease,opacity .20s ease; }
.sjr-pw .pw-alt-body.is-open { grid-template-rows:1fr;opacity:1; }
.sjr-pw .pw-alt-inner { overflow:hidden; }
.sjr-pw .pw-alt-inner-content { padding-top:12px; }
.sjr-pw .pw-alt-section { margin-top:14px; }
.sjr-pw .pw-cut-size-table { border-collapse:separate;border-spacing:0;width:100%;border:1px solid #dde7f3;border-radius:9px;overflow:hidden; }
.sjr-pw .pw-cut-size-table th { background:#eef4fb;color:#405875;font-weight:700;padding:10px 12px;border-bottom:1px solid #dde7f3; }
.sjr-pw .pw-cut-size-table td { padding:9px 12px;border-bottom:1px solid #edf1f6; }
.sjr-pw .pw-cut-size-table tbody tr:nth-child(even) td { background:#fbfcfe; }
.sjr-pw .pw-cut-size-table tbody tr:hover td { background:#f3f7fc; }
.sjr-pw .pw-cut-size-table tbody tr:last-child td { border-bottom:0; }
.sjr-pw .pw-cut-size-table td:last-child,.sjr-pw .pw-cut-size-table th:last-child { text-align:right; }

.sjr-pw .pw-alt-details { margin-top:14px;border:1px solid #dce5f2;border-radius:9px;background:#fff; }
.sjr-pw .pw-alt-details summary { list-style:none;display:flex;align-items:center;justify-content:space-between;gap:10px;padding:11px 12px;cursor:pointer;font-weight:700;color:#19375c;background:#f3f6fb;border-radius:9px; }
.sjr-pw .pw-alt-details summary::-webkit-details-marker { display:none; }
.sjr-pw .pw-alt-details summary i { transition:transform .25s ease; }
.sjr-pw .pw-alt-details[open] summary i { transform:rotate(180deg); }
.sjr-pw .pw-alt-details-body { padding:12px;border-top:1px solid #e5ebf4; }

.sjr-pw .pw-price-line { display:flex; align-items:baseline; flex-wrap:nowrap; gap:7px; white-space:nowrap; min-height:24px; }
.sjr-pw .pw-price-original { font-weight:800; color:#19375c; }
.sjr-pw .pw-price-indicator { display:inline-flex; align-items:baseline; gap:5px; font-weight:800; white-space:nowrap; }
.sjr-pw .pw-price-indicator i { flex:none; margin:0; }
.sjr-pw .pw-price-indicator.up { color:#b42318; }
.sjr-pw .pw-price-indicator.down { color:#16794a; }
.sjr-pw .pw-alt-toggle { width:100%;display:flex;align-items:center;justify-content:space-between;gap:10px;border:0!important;border-radius:8px!important;padding:11px 12px!important;background:#f3f6fb!important;color:#19375c!important;text-align:left;font-weight:700!important; }
.sjr-pw .pw-alt-toggle i { transition:transform .25s ease; }
.sjr-pw .pw-alt-toggle[aria-expanded=true] i { transform:rotate(180deg); }
.sjr-pw .pw-alt-body { display:grid;grid-template-rows:0fr;opacity:0;transition:grid-template-rows .28s ease,opacity .20s ease; }
.sjr-pw .pw-alt-body.is-open { grid-template-rows:1fr;opacity:1; }
.sjr-pw .pw-alt-inner { overflow:hidden; }
.sjr-pw .pw-alt-inner-content { padding-top:12px; }
.sjr-pw .pw-alt-section { margin-top:14px; }
.sjr-pw .pw-cut-size-table { border-collapse:separate;border-spacing:0;width:100%;border:1px solid #dde7f3;border-radius:9px;overflow:hidden; }
.sjr-pw .pw-cut-size-table th { background:#eef4fb;color:#405875;font-weight:700;padding:10px 12px;border-bottom:1px solid #dde7f3; }
.sjr-pw .pw-cut-size-table td { padding:9px 12px;border-bottom:1px solid #edf1f6; }
.sjr-pw .pw-cut-size-table tbody tr:nth-child(even) td { background:#fbfcfe; }
.sjr-pw .pw-cut-size-table tbody tr:hover td { background:#f3f7fc; }
.sjr-pw .pw-cut-size-table tbody tr:last-child td { border-bottom:0; }
.sjr-pw .pw-cut-size-table td:last-child,.sjr-pw .pw-cut-size-table th:last-child { text-align:right; }

.sjr-pw .pw-verification-full,
.sjr-pw .pw-alt-details { display:block; width:100%; }
.sjr-pw .pw-verification-full { margin-top:18px; }
.sjr-pw .pw-verification-full .pw-fields,
.sjr-pw .pw-alt-details .pw-fields { grid-template-columns:repeat(2,minmax(0,1fr)); }
.sjr-pw .pw-verification-full .pw-save { display:block; width:auto; }
.sjr-pw .pw-alt-details:not([open]) { min-height:0; }
.sjr-pw .pw-alt-details:not([open]) .pw-alt-details-body { display:none; padding:0; border-top:0; }
.sjr-pw .pw-alt-details[open] .pw-alt-details-body { display:block; }
@media(max-width:900px){
  .sjr-pw .pw-verification-full .pw-fields,
  .sjr-pw .pw-alt-details .pw-fields { grid-template-columns:1fr; }
}

/* SJR_PROCUREMENT_DETAIL_STRUCTURE_FINAL */
.sjr-pw .pw-detail-layout {
  display:flex;
  flex-direction:column;
  width:100%;
  min-width:0;
  gap:14px;
}
.sjr-pw .pw-detail-layout > section,
.sjr-pw .pw-detail-layout > .pw-cut-size-section,
.sjr-pw .pw-detail-layout > .pw-verification-section,
.sjr-pw .pw-detail-layout > .pw-alternative-section {
  display:block;
  width:100%;
  max-width:none;
  min-width:0;
}
.sjr-pw .pw-detail-layout .pw-fields {
  display:grid;
  grid-template-columns:repeat(2,minmax(0,1fr));
  gap:10px 14px;
}
.sjr-pw .pw-cut-size-section,
.sjr-pw .pw-verification-section,
.sjr-pw .pw-alternative-section {
  width:100%;
}
.sjr-pw .pw-cut-size-title,
.sjr-pw .pw-cut-size-wrap {
  display:block;
  width:100%;
}
.sjr-pw .pw-verification-section .pw-fields,
.sjr-pw .pw-alternative-section .pw-fields {
  grid-template-columns:repeat(2,minmax(0,1fr));
}
.sjr-pw .pw-verification-section .pw-save { display:block; }
.sjr-pw .pw-alternative-section .pw-alt-details { width:100%; }
.sjr-pw .pw-alternative-section .pw-alt-details:not([open]) { min-height:0; }
.sjr-pw .pw-alternative-section .pw-alt-details:not([open]) .pw-alt-details-body { display:none; padding:0; border:0; }
@media(max-width:900px){
  .sjr-pw .pw-detail-layout .pw-fields,
  .sjr-pw .pw-verification-section .pw-fields,
  .sjr-pw .pw-alternative-section .pw-fields { grid-template-columns:1fr; }
}

/* SJR PROCUREMENT ALTERNATIVE FORM FINAL */
.sjr-pw .pw-alt-layout {
    display:grid !important;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:16px;
    align-items:start;
}
.sjr-pw .pw-alt-column {
    min-width:0;
}
.sjr-pw .pw-alt-full {
    min-width:0;
}
.sjr-pw .pw-alt-column h4 {
    margin:0 0 12px;
    font-size:14px;
    font-weight:700;
}
.sjr-pw .pw-alt-column .pw-fields {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:12px;
}
.sjr-pw .pw-alt-extra {
    width:100%;
}
.sjr-pw .pw-alt-extra summary {
    cursor:pointer;
    font-weight:600;
}
@media(max-width:760px) {
    .sjr-pw .pw-alt-layout {
        grid-template-columns:1fr !important;
    }
    .sjr-pw .pw-alt-column .pw-fields {
        grid-template-columns:1fr;
    }
}
/* END SJR PROCUREMENT ALTERNATIVE FORM FINAL */

/* SJR PROCUREMENT ALTERNATIVE ALWAYS VISIBLE */
.sjr-pw .pw-alt-details {
    display:block;
    width:100%;
    margin-top:14px;
    border:1px solid #dce5f2;
    border-radius:11px;
    background:#fff;
    overflow:hidden;
}

.sjr-pw .pw-alt-heading {
    display:flex;
    flex-direction:column;
    gap:5px;
    padding:13px 15px;
    background:#f3f6fb;
    border-bottom:1px solid #e5ebf4;
    color:#19375c;
}

.sjr-pw .pw-alt-heading small {
    color:#64748b;
    font-size:12px;
}

.sjr-pw .pw-alt-details-body {
    display:block !important;
    padding:15px;
    border-top:0;
}
/* END SJR PROCUREMENT ALTERNATIVE ALWAYS VISIBLE */


/* END SJR_PROCUREMENT_DETAIL_STRUCTURE_FINAL */

/* SJR_PROCUREMENT_LAYOUT_FINAL_V36 */

.sjr-pw[data-pw-root] {
    display: block;
    width: 100%;
    max-width: none;
    min-width: 0;
}

.sjr-pw[data-pw-root] .pw-layout {
    display: grid !important;
    grid-template-columns: minmax(0, 2.25fr) minmax(280px, 0.85fr) !important;
    gap: 16px !important;
    align-items: start !important;
    width: 100%;
}

.sjr-pw[data-pw-root] .pw-layout > main,
.sjr-pw[data-pw-root] .pw-layout > aside {
    display: block;
    width: 100%;
    min-width: 0;
    max-width: none;
    margin: 0;
    padding: 0;
}

.sjr-pw[data-pw-root] .pw-card {
    display: block;
    width: 100%;
    min-width: 0;
    box-sizing: border-box;
    background: #fff;
    border: 1px solid #dce5f2;
    border-radius: 12px;
    padding: 16px;
    margin: 0 0 12px;
}

.sjr-pw[data-pw-root] .pw-card h2 {
    font-size: 15px;
    line-height: 1.45;
    margin: 0 0 14px;
}

.sjr-pw[data-pw-root] .pw-stat {
    display: block;
    box-sizing: border-box;
    width: 100%;
    min-width: 0;
    padding: 12px;
    background: #eff4fa;
    border: 1px solid #dce5f2;
    border-radius: 8px;
}

.sjr-pw[data-pw-root] .pw-step {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    margin: 12px 0;
    line-height: 1.5;
}

.sjr-pw[data-pw-root] .pw-step span {
    min-width: 0;
    overflow-wrap: anywhere;
}

.sjr-pw[data-pw-root] .pw-scroll {
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
}

@media (max-width: 1100px) {
    .sjr-pw[data-pw-root] .pw-layout {
        grid-template-columns: minmax(0, 1fr) !important;
    }
}

@media (max-width: 550px) {
    .sjr-pw[data-pw-root] .pw-layout {
        gap: 10px !important;
    }

    .sjr-pw[data-pw-root] .pw-card {
        padding: 12px;
    }
}


/* SJR_ALT_FORM_LAYOUT_V1 */

.sjr-pw .pw-alt-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
    gap: 16px;
    align-items: start;
    width: 100%;
}

.sjr-pw .pw-alt-column {
    display: grid;
    gap: 14px;
    min-width: 0;
}

.sjr-pw .pw-alt-column > div,
.sjr-pw .pw-alt-full {
    min-width: 0;
}

.sjr-pw .pw-alt-full {
    grid-column: 1 / -1;
}

.sjr-pw .pw-alt-supplier-box {
    padding: 16px;
    border: 1px solid #dce5f2;
    border-radius: 10px;
    background: #f8fafc;
}

.sjr-pw .pw-alt-supplier-box select,
.sjr-pw .pw-alt-supplier-box input {
    width: 100%;
    box-sizing: border-box;
}

.sjr-pw .pw-alt-or {
    text-align: center;
    margin: 10px 0;
    color: #718096;
    font-size: 12px;
    font-weight: 700;
}

.sjr-pw .pw-alt-layout input,
.sjr-pw .pw-alt-layout textarea,
.sjr-pw .pw-alt-layout select {
    box-sizing: border-box;
    max-width: 100%;
}

@media (max-width: 760px) {
    .sjr-pw .pw-alt-layout {
        grid-template-columns: minmax(0, 1fr);
    }

    .sjr-pw .pw-alt-full {
        grid-column: auto;
    }
}


/* SJR_PROCUREMENT_ICON_ONLY_V1 */
.sjr-pw button.pw-row-toggle {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 32px !important;
    min-width: 32px !important;
    height: 32px !important;
    padding: 0 !important;
    margin: 0 auto !important;
    border: 0 !important;
    border-radius: 0 !important;
    background: transparent !important;
    box-shadow: none !important;
    color: #2863a8 !important;
    font-size: 0 !important;
    line-height: 1 !important;
    appearance: none !important;
    cursor: pointer;
}

.sjr-pw button.pw-row-toggle::before,
.sjr-pw button.pw-row-toggle::after {
    content: none !important;
    display: none !important;
}

.sjr-pw button.pw-row-toggle span {
    display: none !important;
}

.sjr-pw button.pw-row-toggle i {
    display: inline-block !important;
    font-size: 17px !important;
    line-height: 1 !important;
    transform: none !important;
    transition: color .18s ease, transform .18s ease;
}

.sjr-pw button.pw-row-toggle:hover {
    border: 0 !important;
    background: transparent !important;
    color: #174b88 !important;
}

.sjr-pw button.pw-row-toggle:hover i {
    transform: scale(1.12) !important;
}

.sjr-pw button.pw-row-toggle:focus-visible {
    outline: 2px solid #93baf0 !important;
    outline-offset: 3px;
}
/* END SJR_PROCUREMENT_ICON_ONLY_V1 */



/* SJR_PROCUREMENT_MODAL_REFERENCE_EXACT_V3 */

/* Modal utama */
.sjr-pw .pw-material-modal {
    width: min(1016px, calc(100vw - 36px));
    max-width: 1016px;
    max-height: calc(100vh - 24px);
    margin: auto;
    padding: 0;
    overflow: hidden;
    border: 1px solid #dce5ef;
    border-radius: 18px;
    background: #f5f8fc;
    box-shadow: 0 24px 80px rgba(15, 23, 42, .25);
}

.sjr-pw .pw-modal-shell {
    width: 100%;
    height: min(890px, calc(100vh - 24px));
    max-height: calc(100vh - 24px);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.sjr-pw .pw-modal-header {
    flex: 0 0 auto;
    min-height: 86px;
    padding: 15px 26px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #fff;
    border-bottom: 1px solid #e3eaf2;
}

.sjr-pw .pw-modal-header small {
    display: block;
    margin-bottom: 4px;
    color: #64748b;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.3px;
}

.sjr-pw .pw-modal-header h2 {
    margin: 0;
    font-size: 20px;
    font-weight: 800;
    color: #172f50;
}

.sjr-pw .pw-modal-header p {
    margin: 3px 0 0;
    font-size: 12px;
    color: #64748b;
}

.sjr-pw .pw-modal-content {
    flex: 1 1 auto;
    min-height: 0;
    overflow-y: auto;
    padding: 14px 25px 20px;
    background: #f3f7fb;
    scrollbar-gutter: stable;
}

.sjr-pw .pw-modal-content > [data-pw-material] {
    width: 100%;
}

/* Susunan utama */
.sjr-pw .pw-detail-layout {
    display: grid;
    grid-template-columns: minmax(0, .95fr) minmax(0, 1.05fr);
    gap: 12px;
    align-items: start;
}

.sjr-pw .pw-detail-layout > section {
    min-width: 0;
    padding: 13px;
    border: 1px solid #e2e9f1;
    border-radius: 13px;
    background: #fff;
    box-shadow: 0 2px 7px rgba(15, 23, 42, .025);
}

/* Ringkasan material: dua baris horizontal */
.sjr-pw .pw-detail-layout > .pw-material-info-section {
    grid-column: 1 / -1;
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 9px;
    align-items: stretch;
    padding: 12px;
    background: #f4f8fd;
    border-color: #dce7f3;
}

.sjr-pw .pw-material-info-section > h2 {
    grid-column: 1;
    grid-row: 1;
    align-self: center;
    margin: 0;
    color: #152e4e;
    font-size: 17px;
    font-weight: 800;
}

.sjr-pw .pw-material-info-section > .muted {
    grid-column: 2;
    grid-row: 1;
    align-self: center;
    margin: 0;
    font-size: 11px;
    color: #64748b;
}

.sjr-pw .pw-material-info-section > .pw-fields {
    display: contents;
}

.sjr-pw .pw-material-info-section > .pw-fields > div:nth-child(1) {
    grid-column: 3;
    grid-row: 1;
}

.sjr-pw .pw-material-info-section > .pw-fields > div:nth-child(2) {
    grid-column: 4;
    grid-row: 1;
}

.sjr-pw .pw-material-info-section > div[style*="margin:14px 0;padding:14px;background:#f8fafc"] {
    grid-column: 1 / 3;
    grid-row: 2;
    align-self: stretch;
    margin: 0 !important;
    padding: 9px 12px !important;
    border-radius: 9px !important;
    background: #fff !important;
}

.sjr-pw .pw-material-info-section > div[style*="margin:14px 0;padding:14px;background:#f8fafc"] strong {
    font-size: 11px;
}

.sjr-pw .pw-material-info-section > div[style*="margin:14px 0;padding:14px;background:#f8fafc"] p {
    margin: 4px 0 0 !important;
    font-size: 11px;
}

.sjr-pw .pw-material-info-section > .pw-fields > div:nth-child(3) {
    grid-column: 3;
    grid-row: 2;
}

.sjr-pw .pw-material-info-section > .pw-fields > div:nth-child(4) {
    grid-column: 4;
    grid-row: 2;
}

.sjr-pw .pw-material-info-section .pw-fields > div {
    min-width: 0;
    padding: 9px 11px;
    border: 1px solid #e1e8f0;
    border-radius: 9px;
    background: #fff;
}

.sjr-pw .pw-material-info-section .pw-fields small {
    font-size: 10px;
    color: #64748b;
}

.sjr-pw .pw-material-info-section .pw-fields strong {
    font-size: 12px;
    color: #183454;
    overflow-wrap: anywhere;
}

/* Dua panel sejajar */
.sjr-pw .pw-detail-layout > .pw-cut-size-section {
    grid-column: 1;
    grid-row: 2;
}

.sjr-pw .pw-detail-layout > .pw-verification-section {
    grid-column: 2;
    grid-row: 2;
}

.sjr-pw .pw-cut-size-title,
.sjr-pw .pw-verification-section h2 {
    margin: 0 0 10px;
    color: #183454;
    font-size: 14px;
    font-weight: 800;
}

.sjr-pw .pw-cut-size-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    overflow: hidden;
    border: 1px solid #dfe7f0;
    border-radius: 8px;
}

.sjr-pw .pw-cut-size-table th {
    background: #eaf2ff;
    color: #334155;
}

.sjr-pw .pw-cut-size-table td,
.sjr-pw .pw-cut-size-table th {
    padding: 8px 10px;
    font-size: 11px;
}

/* Form verifikasi */
.sjr-pw .pw-verification-section .pw-form {
    margin: 0;
    padding: 0;
    border: 0;
}

.sjr-pw .pw-verification-section .pw-fields {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 9px;
}

.sjr-pw .pw-detail-layout label {
    display: block;
    margin-bottom: 5px;
    color: #334155;
    font-size: 11px;
    font-weight: 700;
}

.sjr-pw .pw-detail-layout input,
.sjr-pw .pw-detail-layout select,
.sjr-pw .pw-detail-layout textarea {
    box-sizing: border-box;
    width: 100%;
    min-width: 0;
    min-height: 35px;
    padding: 7px 10px;
    border: 1px solid #d9e2ec;
    border-radius: 8px;
    background: #fff;
    color: #26384c;
    font-size: 11px;
}

.sjr-pw .pw-detail-layout textarea {
    min-height: 52px;
}

.sjr-pw .pw-verification-section .pw-save {
    display: block;
    margin: 9px 0 0 auto;
    min-height: 36px;
    padding: 8px 14px;
    border: 0;
    border-radius: 8px;
    background: #2864db;
    color: #fff;
    font-size: 11px;
    font-weight: 750;
}

/* Usulan alternatif full width */
.sjr-pw .pw-detail-layout > .pw-alternative-section {
    grid-column: 1 / -1;
    grid-row: 3;
    padding: 0;
    overflow: hidden;
}

.sjr-pw .pw-alt-details {
    margin: 0;
    border: 0;
    border-radius: 0;
}

.sjr-pw .pw-alt-heading {
    padding: 11px 15px;
    border-bottom: 1px solid #e0e9f4;
    background: #eff6ff;
}

.sjr-pw .pw-alt-heading strong {
    display: block;
    color: #17365c;
    font-size: 14px;
    font-weight: 800;
}

.sjr-pw .pw-alt-heading small {
    display: block;
    margin-top: 3px;
    color: #64748b;
    font-size: 11px;
}

.sjr-pw .pw-alt-details-body {
    padding: 12px 14px;
}

.sjr-pw .pw-alt-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.25fr) minmax(0, .95fr);
    gap: 12px;
    align-items: start;
}

.sjr-pw .pw-alt-column {
    min-width: 0;
    padding: 11px;
    border: 1px solid #e2e9f1;
    border-radius: 11px;
    background: #fff;
}

.sjr-pw .pw-alt-column h4 {
    margin: 0 0 9px;
    color: #17365c;
    font-size: 12px;
    font-weight: 800;
}

.sjr-pw .pw-alt-column .pw-fields {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px 10px;
}

.sjr-pw .pw-alt-column .pw-fields > div {
    min-width: 0;
}

.sjr-pw .pw-alt-column input,
.sjr-pw .pw-alt-column textarea,
.sjr-pw .pw-alt-column select {
    min-height: 35px;
    font-size: 11px;
}

.sjr-pw .pw-alt-column textarea {
    min-height: 52px;
}

.sjr-pw .pw-alt-column small {
    display: block;
    margin-top: 4px;
    color: #64748b;
    font-size: 9px;
    line-height: 1.4;
}

.sjr-pw .pw-alt-full {
    grid-column: 1 / -1;
    min-width: 0;
}

.sjr-pw .pw-alt-full > textarea {
    min-height: 54px;
}

/* Supplier info */
.sjr-pw .pw-alt-column .pw-note {
    padding: 10px;
    border: 1px solid #d8e7fa;
    border-radius: 9px;
    background: #edf5ff;
    color: #334155;
    font-size: 10px;
    line-height: 1.5;
}

/* Informasi tambahan selalu terbuka */
.sjr-pw .pw-alt-extra {
    margin: 0;
    padding: 9px 11px;
    border: 1px solid #dce7f5;
    border-radius: 9px;
    background: #eff6ff;
}

.sjr-pw .pw-alt-extra-heading {
    margin-bottom: 8px;
    color: #17365c;
    font-size: 12px;
    font-weight: 800;
}

.sjr-pw .pw-alt-extra .pw-fields {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}

/* Tombol footer */
.sjr-pw .pw-modal-footer {
    position: relative;
    flex: 0 0 auto;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 9px;
    padding: 10px 25px;
    border-top: 1px solid #e2e8f0;
    background: #fff;
}

.sjr-pw .pw-modal-footer button {
    min-height: 36px;
    padding: 8px 15px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background: #fff;
    color: #24364d;
    font-size: 11px;
    font-weight: 750;
}

.sjr-pw .pw-modal-footer .pw-modal-submit {
    border-color: #2864db;
    background: #2864db;
    color: #fff;
}

.sjr-pw .pw-modal-footer [hidden] {
    display: none !important;
}

/* Tampilan layar kecil */
@media (max-width: 760px) {
    .sjr-pw .pw-material-modal {
        width: calc(100vw - 16px);
        max-height: calc(100vh - 16px);
    }

    .sjr-pw .pw-modal-shell {
        height: calc(100vh - 16px);
    }

    .sjr-pw .pw-modal-content {
        padding: 10px;
    }

    .sjr-pw .pw-detail-layout {
        grid-template-columns: minmax(0, 1fr);
    }

    .sjr-pw .pw-detail-layout > .pw-material-info-section,
    .sjr-pw .pw-detail-layout > .pw-cut-size-section,
    .sjr-pw .pw-detail-layout > .pw-verification-section,
    .sjr-pw .pw-detail-layout > .pw-alternative-section {
        grid-column: 1;
        grid-row: auto;
    }

    .sjr-pw .pw-material-info-section {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .sjr-pw .pw-material-info-section > h2,
    .sjr-pw .pw-material-info-section > .muted,
    .sjr-pw .pw-material-info-section > .pw-fields > div,
    .sjr-pw .pw-material-info-section > div[style*="margin:14px 0;padding:14px;background:#f8fafc"] {
        grid-column: auto;
        grid-row: auto;
    }

    .sjr-pw .pw-alt-layout {
        grid-template-columns: minmax(0, 1fr);
    }

    .sjr-pw .pw-alt-full {
        grid-column: 1;
    }
}

@media (max-width: 430px) {
    .sjr-pw .pw-material-info-section,
    .sjr-pw .pw-alt-column .pw-fields,
    .sjr-pw .pw-verification-section .pw-fields {
        grid-template-columns: minmax(0, 1fr);
    }
}

/* END SJR_PROCUREMENT_MODAL_REFERENCE_EXACT_V3 */

/* SJR_PROCUREMENT_ALTERNATIVE_MODAL_REDESIGN_V1 */
.sjr-pw .pw-material-hero-top:not(.is-new-request) {
    grid-template-columns: minmax(210px, 1fr) minmax(220px, .8fr);
}
.sjr-pw .pw-material-supplier-name[hidden] { display:none !important; }

/* Alternative proposal is a separate native modal layered above Detail Material. */
.sjr-pw dialog.pw-alternative-modal {
    width: min(900px, calc(100vw - 32px));
    max-width: 900px;
    max-height: min(860px, calc(100vh - 32px));
    margin: auto;
    padding: 0;
    overflow: hidden;
    border: 1px solid #dce5ef;
    border-radius: 18px;
    background: #f5f8fc;
    color: #19375c;
    box-shadow: 0 24px 80px rgba(15,23,42,.30);
    opacity: 1;
    transform: none;
}
.sjr-pw .pw-alt-modal-shell {
    display:flex;
    flex-direction:column;
    width:100%;
    max-height:min(860px, calc(100vh - 32px));
    overflow:hidden;
}
.sjr-pw .pw-alt-modal-header {
    flex:0 0 auto;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:16px;
    padding:17px 22px;
    background:#fff;
    border-bottom:1px solid #e2e8f0;
}
.sjr-pw .pw-alt-modal-header small {
    display:block;
    margin-bottom:4px;
    color:#64748b;
    font-size:10px;
    font-weight:800;
    letter-spacing:1px;
}
.sjr-pw .pw-alt-modal-header h2 {
    margin:0;
    color:#172f50;
    font-size:18px;
    font-weight:800;
}
.sjr-pw .pw-alt-modal-header p {
    margin:4px 0 0;
    color:#64748b;
    font-size:12px;
}
.sjr-pw .pw-alt-modal-content {
    flex:1 1 auto;
    min-height:0;
    overflow-y:auto;
    padding:16px 20px;
    background:#f3f7fb;
}
.sjr-pw .pw-alt-modal-content .pw-alt-details {
    margin:0;
    border:0;
    background:transparent;
}
.sjr-pw .pw-alt-modal-content .pw-alt-heading {
    display:none;
}
.sjr-pw .pw-alt-modal-content .pw-alt-details-body {
    padding:0;
}
.sjr-pw .pw-alt-modal-content .pw-alt-column {
    padding:14px;
    border-radius:12px;
}
.sjr-pw .pw-alt-modal-footer {
    flex:0 0 auto;
    display:flex;
    justify-content:flex-end;
    align-items:center;
    gap:9px;
    padding:12px 20px;
    border-top:1px solid #e2e8f0;
    background:#fff;
}
.sjr-pw .pw-alt-modal-footer button {
    min-height:38px;
    padding:8px 15px;
    border:1px solid #cbd5e1;
    border-radius:8px;
    background:#fff;
    color:#334155;
    font:inherit;
    font-size:12px;
    font-weight:700;
    cursor:pointer;
}
.sjr-pw .pw-alt-modal-footer .pw-alt-modal-submit {
    border-color:#2864db;
    background:#2864db;
    color:#fff;
}
.sjr-pw .pw-alt-modal-footer .pw-alt-modal-submit:disabled {
    opacity:.45;
    cursor:not-allowed;
}
.sjr-pw dialog.pw-material-modal[open] {
    animation:pw-detail-modal-in .24s cubic-bezier(.2,.75,.25,1) both;
}
.sjr-pw dialog.pw-alternative-modal[open] {
    animation:pw-alt-modal-in .25s cubic-bezier(.2,.75,.25,1) both;
}
.sjr-pw .pw-verification-section.pw-price-edit-open {
    animation:pw-price-modal-in .22s cubic-bezier(.2,.75,.25,1) both;
}
.sjr-pw dialog.pw-material-modal[open].is-closing,
.sjr-pw dialog.pw-alternative-modal[open].is-closing {
    animation:pw-modal-out .10s linear both;
}
.sjr-pw dialog.pw-material-modal::backdrop,
.sjr-pw dialog.pw-alternative-modal::backdrop {
    background:rgba(15,23,42,.58);
    animation:pw-backdrop-in .22s ease both;
}
.sjr-pw dialog.pw-material-modal.is-closing::backdrop,
.sjr-pw dialog.pw-alternative-modal.is-closing::backdrop {
    animation:pw-backdrop-out .10s linear both;
}
@keyframes pw-detail-modal-in {
    from { opacity:0; transform:translateY(12px) scale(.985); }
    to { opacity:1; transform:translateY(0) scale(1); }
}
@keyframes pw-alt-modal-in {
    from { opacity:0; transform:translateY(16px) scale(.98); }
    to { opacity:1; transform:translateY(0) scale(1); }
}
@keyframes pw-price-modal-in {
    from { opacity:0; transform:scale(.985); }
    to { opacity:1; transform:scale(1); }
}
@keyframes pw-modal-out {
    from { opacity:1; transform:translateY(0) scale(1); }
    to { opacity:0; transform:translateY(8px) scale(.985); }
}
@keyframes pw-backdrop-in {
    from { background:rgba(15,23,42,0); }
    to { background:rgba(15,23,42,.58); }
}
@keyframes pw-backdrop-out {
    from { opacity:1; }
    to { opacity:0; }
}
@media(max-width:760px) {
    .sjr-pw dialog.pw-alternative-modal {
        width:calc(100vw - 16px);
        max-height:calc(100vh - 16px);
    }
    .sjr-pw .pw-alt-modal-shell { max-height:calc(100vh - 16px); }
    .sjr-pw .pw-alt-modal-header { padding:14px; }
    .sjr-pw .pw-alt-modal-content { padding:12px; }
    .sjr-pw .pw-alt-modal-footer { padding:10px 12px; }
}
@media(prefers-reduced-motion:reduce) {
    .sjr-pw dialog.pw-material-modal[open],
    .sjr-pw dialog.pw-alternative-modal[open],
    .sjr-pw dialog.pw-material-modal.is-closing,
    .sjr-pw dialog.pw-alternative-modal.is-closing,
    .sjr-pw .pw-verification-section.pw-price-edit-open,
    .sjr-pw dialog.pw-material-modal::backdrop,
    .sjr-pw dialog.pw-alternative-modal::backdrop {
        animation:none !important;
    }
}
/* END SJR_PROCUREMENT_ALTERNATIVE_MODAL_REDESIGN_V1 */




/* SJR_PROCUREMENT_CARD1_REFERENCE_SCREENSHOT3 */
.sjr-pw .pw-material-info-section {
    display: block !important;
    grid-column: 1 / -1;
    width: 100%;
    padding: 12px !important;
    border: 1px solid #dce7f3 !important;
    border-radius: 14px !important;
    background: #f7faff !important;
    box-shadow: 0 3px 12px rgba(30, 64, 110, .045);
}
.sjr-pw .pw-material-hero-top {
    display: grid;
    grid-template-columns: minmax(210px, 1.35fr) repeat(3, minmax(145px, 1fr));
    align-items: stretch;
    gap: 0;
    padding: 2px 0 12px;
    border-bottom: 1px solid #e1e9f3;
}
.sjr-pw .pw-material-identity {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
    padding: 7px 16px 7px 5px;
}
.sjr-pw .pw-material-icon {
    display: inline-flex;
    flex: 0 0 54px;
    width: 54px;
    height: 54px;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    background: #e8f0ff;
    color: #1761d1;
    font-size: 27px;
}
.sjr-pw .pw-material-identity-copy { min-width: 0; }
.sjr-pw .pw-material-identity h2 {
    margin: 0;
    color: #111d32;
    font-size: 21px;
    line-height: 1.2;
    font-weight: 800;
    overflow-wrap: anywhere;
}
.sjr-pw .pw-material-code {
    display: inline-block;
    margin-top: 6px;
    padding: 4px 10px;
    border-radius: 7px;
    background: #e4edff;
    color: #245fc4;
    font-size: 11px;
    line-height: 1.2;
    font-weight: 800;
}
.sjr-pw .pw-material-metric {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
    padding: 7px 13px;
    border-left: 1px solid #e0e7f0;
}
.sjr-pw .pw-material-metric-icon {
    display: inline-flex;
    flex: 0 0 31px;
    align-items: center;
    justify-content: center;
    color: #53657e;
    font-size: 22px;
}
.sjr-pw .pw-material-metric > div { min-width: 0; }
.sjr-pw .pw-material-metric small,
.sjr-pw .pw-material-panel-label {
    display: block;
    margin: 0 0 5px;
    color: #64748b;
    font-size: 10px;
    line-height: 1.35;
    font-weight: 600;
}
.sjr-pw .pw-material-metric strong {
    display: block;
    color: #14243b;
    font-size: 16px;
    line-height: 1.3;
    font-weight: 800;
    overflow-wrap: anywhere;
}
.sjr-pw .pw-material-hero-bottom {
    display: grid;
    grid-template-columns: minmax(0, 1.45fr) minmax(190px, .95fr) minmax(230px, 1.15fr);
    gap: 10px;
    padding-top: 12px;
}
.sjr-pw .pw-material-hero-bottom.is-new-request {
    grid-template-columns: minmax(0, 1fr);
}
.sjr-pw .pw-material-info-panel {
    min-width: 0;
    min-height: 95px;
    padding: 11px 13px;
    border: 1px solid #e0e7f0;
    border-radius: 10px;
    background: #fff;
}
.sjr-pw .pw-material-spec-panel { background: #fff; }
.sjr-pw .pw-material-spec-title {
    display: block;
    margin: 1px 0 5px;
    color: #19375c;
    font-size: 13px;
    font-weight: 800;
}
.sjr-pw .pw-material-spec-text {
    margin: 5px 0 0 !important;
    color: #34445a;
    font-size: 11px;
    line-height: 1.55;
    white-space: pre-line;
    overflow-wrap: anywhere;
}
.sjr-pw .pw-material-panel-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 8px;
}
.sjr-pw .pw-material-panel-heading strong {
    color: #19375c;
    font-size: 12px;
}
.sjr-pw .pw-material-request-badge {
    padding: 4px 7px;
    border-radius: 20px;
    background: #fff1cf;
    color: #8a5a13;
    font-size: 9px;
    font-weight: 750;
}
.sjr-pw .pw-material-reference-links,
.sjr-pw .pw-material-attachments {
    display: grid;
    gap: 5px;
    margin-top: 8px;
}
.sjr-pw .pw-material-reference-links a,
.sjr-pw .pw-material-attachments a {
    display: flex;
    align-items: center;
    gap: 7px;
    min-width: 0;
    color: #245eaa;
    font-size: 10px;
    text-decoration: none;
    overflow-wrap: anywhere;
}
.sjr-pw .pw-material-attachments {
    padding-top: 7px;
    border-top: 1px solid #e7edf5;
}
.sjr-pw .pw-material-attachments > small {
    color: #64748b;
    font-size: 10px;
    font-weight: 700;
}
.sjr-pw .pw-material-attachments a span {
    margin-left: auto;
    flex: none;
    color: #64748b;
}
.sjr-pw .pw-material-supplier-name {
    display: block;
    margin: 2px 0 7px;
    color: #172f50;
    font-size: 13px;
    line-height: 1.4;
    font-weight: 800;
    overflow-wrap: anywhere;
}
.sjr-pw .pw-material-supplier-panel .pw-supplier-inline {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 2px;
}
.sjr-pw .pw-material-supplier-panel .pw-icon-action {
    width: 30px;
    height: 30px;
    border: 1px solid #e1e8f0;
    border-radius: 8px;
    background: #fff;
}
.sjr-pw .pw-material-price-panel .pw-price-line {
    display: flex;
    align-items: baseline;
    flex-wrap: wrap;
    gap: 8px;
    min-height: 25px;
    white-space: normal;
}
.sjr-pw .pw-material-price-panel .pw-price-original {
    color: #19375c;
    font-size: 14px;
    font-weight: 850;
}
.sjr-pw .pw-material-price-panel .pw-price-indicator {
    display: inline-flex;
    align-items: baseline;
    flex-wrap: wrap;
    gap: 5px;
    font-size: 13px;
}
.sjr-pw .pw-material-price-panel .pw-price-indicator strong {
    font-size: 14px;
}
.sjr-pw .pw-material-price-date {
    display: block;
    margin-top: 3px;
    color: #718096;
    font-size: 9px;
}
@media (max-width: 1050px) {
    .sjr-pw .pw-material-hero-top {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        row-gap: 8px;
    }
    .sjr-pw .pw-material-metric:nth-child(2n) { border-left: 0; }
    .sjr-pw .pw-material-hero-bottom {
        grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr);
    }
    .sjr-pw .pw-material-price-panel { grid-column: 1 / -1; }
}
@media (max-width: 620px) {
    .sjr-pw .pw-material-hero-top,
    .sjr-pw .pw-material-hero-bottom {
        grid-template-columns: minmax(0, 1fr);
    }
    .sjr-pw .pw-material-identity,
    .sjr-pw .pw-material-metric {
        padding: 8px 4px;
        border-left: 0;
    }
    .sjr-pw .pw-material-metric {
        border-top: 1px solid #e7edf5;
    }
    .sjr-pw .pw-material-price-panel { grid-column: auto; }
    .sjr-pw .pw-material-info-panel { min-height: 0; }
}
/* END SJR_PROCUREMENT_CARD1_REFERENCE_SCREENSHOT3 */


/* SJR_PROCUREMENT_CARD1_LAYOUT_REVISION_V5
   Baris kedua mengikuti pola kolom horizontal baris pertama:
   tanpa card individual, dengan divider vertikal antar-kolom. */
.sjr-pw .pw-material-hero-bottom {
    display: grid !important;
    grid-template-columns: minmax(0, 1.35fr) minmax(0, 1.35fr) minmax(0, 1.25fr);
    gap: 0 !important;
    margin-top: 0 !important;
    padding: 12px 0 2px !important;
    border-top: 0 !important;
    align-items: center;
}
.sjr-pw .pw-material-hero-bottom.is-new-request {
    grid-template-columns: minmax(0, 1fr);
}
.sjr-pw .pw-material-hero-bottom > .pw-material-info-panel {
    display: block;
    min-width: 0;
    min-height: 0 !important;
    padding: 5px 20px !important;
    margin: 0 !important;
    border: 0 !important;
    border-radius: 0 !important;
    background: transparent !important;
    box-shadow: none !important;
}
.sjr-pw .pw-material-hero-bottom > .pw-material-info-panel + .pw-material-info-panel {
    border-left: 1px solid #e0e7f0 !important;
}
.sjr-pw .pw-material-hero-bottom > .pw-material-spec-panel {
    padding-left: 5px !important;
}
.sjr-pw .pw-material-panel-label {
    display: flex;
    align-items: center;
    gap: 9px;
    margin: 0 0 7px !important;
    color: #64748b;
    font-size: 11px;
    line-height: 1.35;
    font-weight: 650;
}
.sjr-pw .pw-material-panel-label i {
    flex: 0 0 auto;
    color: #53657e;
    font-size: 19px;
}
.sjr-pw .pw-material-spec-title,
.sjr-pw .pw-material-supplier-name {
    margin: 0 0 4px !important;
    color: #172f50;
    font-size: 15px;
    line-height: 1.35;
    font-weight: 800;
}
.sjr-pw .pw-material-spec-text {
    margin: 4px 0 0 !important;
    color: #26364c;
    font-size: 12px;
    line-height: 1.5;
}
.sjr-pw .pw-material-supplier-panel {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) auto;
    grid-template-rows: auto auto;
    column-gap: 12px;
    align-items: center;
}
.sjr-pw .pw-material-supplier-panel > .pw-material-panel-label {
    grid-column: 1 / -1;
}
.sjr-pw .pw-material-supplier-panel .pw-material-supplier-name {
    grid-column: 1;
    grid-row: 2;
    margin: 0 !important;
}
.sjr-pw .pw-material-supplier-panel .pw-supplier-inline {
    grid-column: 2;
    grid-row: 2;
    display: flex;
    align-items: center;
    gap: 5px;
    margin: 0 !important;
}
.sjr-pw .pw-material-supplier-panel .pw-icon-action {
    width: 34px;
    height: 34px;
    border: 1px solid #dce5ef;
    border-radius: 8px;
    background: #fff;
}
.sjr-pw .pw-material-price-panel .pw-price-line {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    min-height: 0;
    white-space: normal;
}
.sjr-pw .pw-material-price-panel .pw-price-original {
    color: #172f50;
    font-size: 15px;
    font-weight: 850;
}
.sjr-pw .pw-material-price-panel .pw-price-indicator {
    display: inline-flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 5px;
    font-size: 14px;
    font-weight: 800;
}
.sjr-pw .pw-material-price-panel .pw-price-indicator strong {
    font-size: 15px;
}
.sjr-pw .pw-material-price-date {
    display: block;
    margin-top: 4px;
    color: #718096;
    font-size: 9px;
}
@media (max-width: 1050px) {
    .sjr-pw .pw-material-hero-bottom {
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    }
    .sjr-pw .pw-material-hero-bottom > .pw-material-price-panel {
        grid-column: 1 / -1;
        border-left: 0 !important;
        border-top: 1px solid #e0e7f0 !important;
        margin-top: 8px !important;
        padding: 12px 5px 5px !important;
    }
}
@media (max-width: 620px) {
    .sjr-pw .pw-material-hero-bottom,
    .sjr-pw .pw-material-hero-bottom.is-new-request {
        grid-template-columns: minmax(0, 1fr);
    }
    .sjr-pw .pw-material-hero-bottom > .pw-material-info-panel,
    .sjr-pw .pw-material-hero-bottom > .pw-material-spec-panel {
        padding: 10px 5px !important;
    }
    .sjr-pw .pw-material-hero-bottom > .pw-material-info-panel + .pw-material-info-panel {
        border-left: 0 !important;
        border-top: 1px solid #e0e7f0 !important;
    }
    .sjr-pw .pw-material-hero-bottom > .pw-material-price-panel {
        grid-column: auto;
        margin-top: 0 !important;
    }
}
/* END SJR_PROCUREMENT_CARD1_LAYOUT_REVISION_V5 */


/* SJR_PROCUREMENT_CARD1_LAYOUT_REVISION_V5 */
.sjr-pw .pw-material-hero-top {
    display:grid !important;
    grid-template-columns:minmax(220px,1.05fr) minmax(230px,1.15fr) minmax(250px,1.15fr) !important;
    align-items:stretch;
    gap:0 !important;
    padding:2px 0 12px !important;
    border-bottom:1px solid #e1e9f3 !important;
}
.sjr-pw .pw-material-hero-top.is-new-request {
    grid-template-columns:minmax(0,1fr) !important;
}
.sjr-pw .pw-material-hero-top > .pw-material-info-panel {
    display:flex;
    flex-direction:column;
    justify-content:center;
    min-height:76px;
    margin:0 !important;
    padding:8px 16px !important;
    border:0 !important;
    border-left:1px solid #e0e7f0 !important;
    border-radius:0 !important;
    background:transparent !important;
    box-shadow:none !important;
}
.sjr-pw .pw-material-hero-top > .pw-material-supplier-panel {
    position:relative;
}
.sjr-pw .pw-material-hero-top > .pw-material-price-panel {
    grid-column:auto !important;
}
.sjr-pw .pw-material-hero-top .pw-supplier-inline {
    margin-top:8px;
}
.sjr-pw .pw-material-hero-bottom {
    display:grid !important;
    grid-template-columns:minmax(0,1.45fr) minmax(190px,.95fr) minmax(220px,1.05fr) !important;
    align-items:stretch;
    gap:0 !important;
    margin:0 !important;
    padding:10px 0 12px !important;
    border-top:0 !important;
    border-bottom:1px solid #dce5f0 !important;
}
.sjr-pw .pw-material-hero-bottom.is-new-request {
    grid-template-columns:minmax(0,1fr) !important;
}
.sjr-pw .pw-material-hero-bottom > .pw-material-info-panel {
    min-height:78px;
    margin:0 !important;
    padding:8px 14px 8px 5px !important;
    border:0 !important;
    border-radius:0 !important;
    background:transparent !important;
    box-shadow:none !important;
}
.sjr-pw .pw-material-hero-bottom > .pw-material-metric {
    min-height:78px;
    padding:8px 14px !important;
    border-left:1px solid #e0e7f0 !important;
}
.sjr-pw .pw-material-cut-row {
    width:100%;
    padding:12px 4px 2px;
}
.sjr-pw .pw-material-cut-row .pw-cut-size-title {
    margin:0 0 8px;
    color:#19375c;
    font-size:13px;
    font-weight:750;
}
.sjr-pw .pw-material-cut-row .pw-cut-size-wrap {
    width:100%;
}
@media(max-width:900px) {
    .sjr-pw .pw-material-hero-top {
        grid-template-columns:minmax(0,1fr) !important;
    }
    .sjr-pw .pw-material-hero-top > .pw-material-info-panel {
        border-left:0 !important;
        border-top:1px solid #e0e7f0 !important;
        padding:10px 5px !important;
    }
    .sjr-pw .pw-material-hero-bottom {
        grid-template-columns:minmax(0,1fr) !important;
    }
    .sjr-pw .pw-material-hero-bottom > .pw-material-metric {
        border-left:0 !important;
        border-top:1px solid #e0e7f0 !important;
        padding:10px 5px !important;
    }
    .sjr-pw .pw-material-hero-bottom > .pw-material-info-panel {
        padding:10px 5px !important;
    }
}
/* END SJR_PROCUREMENT_CARD1_LAYOUT_REVISION_V5 */

/* SJR_PROCUREMENT_CUT_TABLE_FLAT_V6
   Tabel ukuran menjadi tabel datar: tanpa card/border luar dan tanpa garis vertikal.
   Card utama Material tetap dipertahankan. */
.sjr-pw .pw-material-cut-row {
    margin:0 !important;
    padding:12px 4px 2px !important;
    border:0 !important;
    border-radius:0 !important;
    background:transparent !important;
    box-shadow:none !important;
}
.sjr-pw .pw-material-cut-row .pw-cut-size-wrap {
    margin:0 !important;
    padding:0 !important;
    border:0 !important;
    border-radius:0 !important;
    background:transparent !important;
    box-shadow:none !important;
}
.sjr-pw .pw-material-cut-row .pw-cut-size-table {
    width:100% !important;
    border:0 !important;
    border-radius:0 !important;
    border-collapse:collapse !important;
    border-spacing:0 !important;
    overflow:visible !important;
    background:transparent !important;
}
.sjr-pw .pw-material-cut-row .pw-cut-size-table thead th {
    padding:9px 10px !important;
    border:0 !important;
    border-bottom:1px solid #dfe7f0 !important;
    border-radius:0 !important;
    background:transparent !important;
    color:#64748b !important;
    font-size:11px !important;
    font-weight:750 !important;
}
.sjr-pw .pw-material-cut-row .pw-cut-size-table tbody td {
    padding:9px 10px !important;
    border:0 !important;
    border-bottom:1px solid #edf1f6 !important;
    background:transparent !important;
    color:#26364b !important;
    font-size:12px !important;
}
.sjr-pw .pw-material-cut-row .pw-cut-size-table tbody tr:last-child td {
    border-bottom:0 !important;
}
.sjr-pw .pw-material-cut-row .pw-cut-size-table tbody tr:hover td {
    background:transparent !important;
}
.sjr-pw .pw-material-cut-row .pw-cut-size-table th:last-child,
.sjr-pw .pw-material-cut-row .pw-cut-size-table td:last-child {
    text-align:right !important;
}
/* END SJR_PROCUREMENT_CUT_TABLE_FLAT_V6 */

/* SJR_PROCUREMENT_CUT_TABLE_PRICE_V2 */
.sjr-pw .pw-material-cut-row .pw-cut-size-table th:nth-child(n+3),
.sjr-pw .pw-material-cut-row .pw-cut-size-table td:nth-child(n+3) { text-align:right !important; }
.sjr-pw .pw-material-cut-row .pw-cut-size-table .pw-cut-size-total td {
    border-top:1px solid #dfe7f0 !important;
    border-bottom:0 !important;
    background:transparent !important;
}
.sjr-pw .pw-material-cut-row .pw-cut-size-note {
    display:block; margin-top:6px; color:#64748b; font-size:10px;
}
/* END SJR_PROCUREMENT_CUT_TABLE_PRICE_V2 */

/* SJR_PROCUREMENT_CUT_TABLE_TWO_COLUMN_WIDTH_V1
   Lebar tabel ukuran mengikuti dua kolom pertama pada baris informasi:
   Spesifikasi Material + Total Kebutuhan Production.
   Kolom kanan disisakan untuk field Update Harga Material berikutnya. */
.sjr-pw .pw-material-cut-row {
    width:100% !important;
}
.sjr-pw .pw-material-cut-row .pw-cut-size-title,
.sjr-pw .pw-material-cut-row .pw-cut-size-wrap {
    width:69.6% !important;
    max-width:69.6% !important;
}
.sjr-pw .pw-material-cut-row .pw-cut-size-table {
    width:100% !important;
}
@media (max-width:900px) {
    .sjr-pw .pw-material-cut-row .pw-cut-size-title,
    .sjr-pw .pw-material-cut-row .pw-cut-size-wrap {
        width:100% !important;
        max-width:100% !important;
    }
}
/* END SJR_PROCUREMENT_CUT_TABLE_TWO_COLUMN_WIDTH_V1 */



/* SJR_PROCUREMENT_DETAIL_CARD_AND_FOOTER_HARD_FIX_V1
   Hard guarantee: the production table is presented as a card and decision
   controls remain visible in the modal footer regardless of older overrides. */
.sjr-pw dialog#pw-material-modal[data-pw-modal][open]{
  display:flex!important;
  flex-direction:column!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] > .pw-modal-shell{
  display:flex!important;
  flex-direction:column!important;
  width:100%!important;
  height:min(890px,calc(100vh - 24px))!important;
  max-height:calc(100vh - 24px)!important;
  min-height:0!important;
  overflow:hidden!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-content{
  display:block!important;
  flex:1 1 auto!important;
  min-height:0!important;
  overflow-y:auto!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] footer.pw-modal-footer{
  display:flex!important;
  flex:0 0 auto!important;
  position:relative!important;
  inset:auto!important;
  width:100%!important;
  min-height:76px!important;
  box-sizing:border-box!important;
  visibility:visible!important;
  opacity:1!important;
  z-index:30!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions button,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-close-group,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-close-group button{
  display:inline-flex!important;
  visibility:visible!important;
  opacity:1!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions{
  display:flex!important;
  flex:1 1 auto!important;
  align-items:center!important;
  gap:10px!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-cut-size-section{
  display:block!important;
  width:100%!important;
  min-width:0!important;
  box-sizing:border-box!important;
  padding:16px!important;
  border:1px solid #e2e8f0!important;
  border-radius:15px!important;
  background:#fff!important;
  box-shadow:0 8px 24px rgba(15,23,42,.055)!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-cut-size-section .pw-material-cut-row{
  width:100%!important;
  margin:0!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-cut-size-section .pw-cut-size-title{
  margin:0 0 12px!important;
  color:#203650!important;
  font-size:14px!important;
  font-weight:800!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-cut-size-wrap{
  width:100%!important;
  overflow-x:auto!important;
  border:1px solid #e5e9f0!important;
  border-radius:12px!important;
  background:#fff!important;
  box-shadow:none!important;
}
@media(max-width:680px){
  .sjr-pw dialog#pw-material-modal[data-pw-modal][open] footer.pw-modal-footer{
    flex-wrap:wrap!important;
    padding:12px 14px!important;
  }
  .sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions{
    width:100%!important;
    flex-wrap:wrap!important;
  }
  .sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions button{
    flex:1 1 0!important;
  }
}
/* END SJR_PROCUREMENT_DETAIL_CARD_AND_FOOTER_HARD_FIX_V1 */



/* SJR_PROCUREMENT_FINAL_USER_REVISIONS_20261203 */
.sjr-pw dialog#pw-material-modal[data-pw-modal][open]{
    height:auto!important;
    max-height:92vh!important;
    min-height:0!important;
    overflow:hidden!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] > .pw-modal-shell{
    display:flex!important;
    flex-direction:column!important;
    height:auto!important;
    max-height:92vh!important;
    min-height:0!important;
    overflow:hidden!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-content{
    flex:0 1 auto!important;
    min-height:0!important;
    max-height:calc(92vh - 150px)!important;
    overflow-y:auto!important;
    padding:14px 20px 18px!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-header{
    flex:0 0 auto!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] footer[data-pw-modal-footer]{
    flex:0 0 auto!important;
    min-height:68px!important;
    justify-content:flex-start!important;
    padding:12px 20px!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions{
    display:flex!important;
    flex:0 1 auto!important;
    width:auto!important;
    gap:12px!important;
    flex-wrap:nowrap!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions > button[data-pw-footer-approve],
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions > button[data-pw-footer-alternative]{
    display:inline-flex!important;
    flex:0 0 210px!important;
    width:210px!important;
    min-width:210px!important;
    min-height:44px!important;
    padding:0 16px!important;
    align-items:center!important;
    justify-content:center!important;
    box-sizing:border-box!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-close-group{
    display:none!important;
}

/* In Detail Material, only the production size table is shown.
   Price and availability are exclusively shown in Update Harga. */
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section:not(.pw-price-edit-open):not(.pw-approval-open){
    display:none!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section:not(.pw-price-edit-open) .pw-verification-visible-fields,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section:not(.pw-price-edit-open) .pw-save{
    display:none!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-detail-layout{
    display:block!important;
    width:100%!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-detail-layout > .pw-material-info-section,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-detail-layout > .pw-cut-size-section{
    display:block!important;
    width:100%!important;
    max-width:none!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-cut-size-section{
    margin:0!important;
    padding:0!important;
}

/* Update Harga: compact, aligned, readable standalone dialog surface. */
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open{
    position:fixed!important;
    inset:0!important;
    z-index:2147483000!important;
    display:flex!important;
    align-items:center!important;
    justify-content:center!important;
    width:100vw!important;
    height:100vh!important;
    max-width:none!important;
    margin:0!important;
    padding:20px!important;
    overflow:auto!important;
    background:rgba(15,23,42,.58)!important;
    box-sizing:border-box!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full{
    display:flex!important;
    flex-direction:column!important;
    gap:14px!important;
    width:min(100%,500px)!important;
    max-width:500px!important;
    max-height:calc(100vh - 40px)!important;
    overflow:auto!important;
    margin:auto!important;
    padding:24px!important;
    border:1px solid #dbe3ed!important;
    border-radius:16px!important;
    background:#fff!important;
    box-shadow:0 24px 70px rgba(15,23,42,.24)!important;
    box-sizing:border-box!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full::before{
    content:attr(data-pw-editor-title)!important;
    display:block!important;
    margin:0!important;
    color:#172b45!important;
    font-size:18px!important;
    font-weight:800!important;
    line-height:1.3!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full::after{
    content:"Perbarui harga dan status ketersediaan dari supplier referensi."!important;
    display:block!important;
    order:5!important;
    margin:0!important;
    color:#64748b!important;
    font-size:11px!important;
    line-height:1.5!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-verification-visible-fields{
    display:grid!important;
    grid-template-columns:minmax(0,1fr)!important;
    gap:14px!important;
    width:100%!important;
    margin:0!important;
    order:2!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-verification-visible-fields > div{
    display:block!important;
    width:100%!important;
    min-width:0!important;
    margin:0!important;
    padding:12px!important;
    border:1px solid #e2e8f0!important;
    border-radius:10px!important;
    background:#fbfcfe!important;
    box-sizing:border-box!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-verification-visible-fields label{
    display:block!important;
    margin:0 0 7px!important;
    color:#344256!important;
    font-size:11px!important;
    font-weight:750!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-verification-visible-fields input,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-verification-visible-fields select{
    display:block!important;
    width:100%!important;
    max-width:100%!important;
    min-height:42px!important;
    padding:9px 12px!important;
    border:1px solid #d5deea!important;
    border-radius:9px!important;
    background:#fff!important;
    color:#24364b!important;
    font-size:13px!important;
    box-sizing:border-box!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-price-modal-cancel{
    order:3!important;
    display:inline-flex!important;
    align-self:flex-end!important;
    align-items:center!important;
    justify-content:center!important;
    min-width:100px!important;
    min-height:40px!important;
    margin:0 126px 0 0!important;
    padding:0 16px!important;
    border:1px solid #d5deea!important;
    border-radius:9px!important;
    background:#fff!important;
    color:#475569!important;
    font-size:12px!important;
    font-weight:750!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-save{
    order:4!important;
    display:inline-flex!important;
    align-self:flex-end!important;
    align-items:center!important;
    justify-content:center!important;
    min-width:160px!important;
    min-height:40px!important;
    margin:-54px 0 0!important;
    padding:0 16px!important;
    border:1px solid #2864db!important;
    border-radius:9px!important;
    background:#2864db!important;
    color:#fff!important;
    font-size:12px!important;
    font-weight:800!important;
}

/* Approval is a separate confirmation overlay, not part of the detail content. */
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-approval-open{
    display:block!important;
    position:static!important;
    width:0!important;
    height:0!important;
    margin:0!important;
    padding:0!important;
    overflow:visible!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-approval-open > form.pw-verification-full{
    display:block!important;
    position:static!important;
    width:0!important;
    height:0!important;
    margin:0!important;
    padding:0!important;
    overflow:visible!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-approval-open [data-pw-approval-confirm]:not([hidden]){
    position:fixed!important;
    top:50%!important;
    left:50%!important;
    z-index:2147483600!important;
    transform:translate(-50%,-50%)!important;
    width:min(460px,calc(100vw - 32px))!important;
    max-width:460px!important;
    margin:0!important;
    padding:22px!important;
    border:1px solid #cbdcf2!important;
    border-radius:16px!important;
    background:#fff!important;
    box-shadow:0 0 0 100vmax rgba(15,23,42,.60),0 24px 70px rgba(15,23,42,.28)!important;
    box-sizing:border-box!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-approval-confirm > strong{
    color:#172f50!important;
    font-size:16px!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-approval-confirm > p{
    margin:6px 0 14px!important;
    font-size:12px!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-approval-confirm-actions{
    display:flex!important;
    justify-content:flex-end!important;
    gap:9px!important;
    margin-top:16px!important;
}
@media(max-width:680px){
    .sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-content{
        max-height:calc(92vh - 142px)!important;
        padding:10px!important;
    }
    .sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions{
        width:100%!important;
        flex:1 1 100%!important;
        gap:8px!important;
    }
    .sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions > button[data-pw-footer-approve],
    .sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions > button[data-pw-footer-alternative]{
        flex:1 1 0!important;
        width:50%!important;
        min-width:0!important;
        padding:0 8px!important;
    }
    .sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full{
        padding:18px!important;
    }
    .sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-price-modal-cancel{
        margin-right:112px!important;
    }
}
/* END SJR_PROCUREMENT_FINAL_USER_REVISIONS_20261203 */

</style>
<div class="sjr-pw" data-pw-root data-approved-row="{{ (int) session('pw_approved_row', 0) }}" data-initial-row="{{ (int) old('material_row',request()->query('material_row',0)) }}">
@if($record)
@php
$pwItems=array_values($items); $pwCount=0; $pwMissing=0; $pwPurchase=0; $pwUnknown=0;
foreach($pwItems as $pi){foreach($pi['materials']??[] as $pm){$pwCount++;$pr=$pm['procurement_reference']??[];if(!isset($pr['unit_price'],$pr['purchase_quantity'])||empty($pr['supplier']))$pwMissing++;if(isset($pr['purchase'])&&is_numeric($pr['purchase']))$pwPurchase+=$pr['purchase'];else $pwUnknown++;}}
@endphp
<div class="pw-top"><div><small>PROCUREMENT / DETAIL PROJECT / {{ $record->job_number }}</small><h1>{{ $record->job_title }}</h1><p>{{ $record->client_name }}</p><span class="pw-state"> {{ $record->state === 'PRODUCTION_REVIEW' ? 'Review Production' : 'Menunggu Verifikasi Procurement' }}</span></div><a class="pw-back" href="{{ route('dashboard',['workspace'=>'procurement']) }}">← Job Workspace</a></div>
<div class="pw-layout"><main>
<section class="pw-card"><h2><i class="bi bi-list-check"></i> Ringkasan Kebutuhan Material</h2><div class="pw-stats"><div class="pw-stat"><small>Total Item</small><strong>{{ count($pwItems) }}</strong></div><div class="pw-stat"><small>Baris Material</small><strong>{{ $pwCount }}</strong></div><div class="pw-stat" style="background:#f8f4eb"><small>Referensi belum lengkap</small><strong>{{ $pwMissing }}</strong></div></div><div class="pw-note">Data serah terima Production terkunci. {{ $verifications->count() }} dari {{ $pwCount }} baris telah diperiksa.</div></section>
<section class="pw-card"><h2><i class="bi bi-card-list"></i> Verifikasi Kebutuhan Material</h2>
@if(session('pw_success'))<p class="pw-good" role="status">{{ session('pw_success') }}</p>@endif
@if(old('verification_action') === 'update_price' && $errors->any())
    <ul role="alert" style="color:#991b1b;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif
@if($errors->any())<div class="pw-error" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<div class="pw-toolbar"><input class="pw-search" type="search" data-pw-search placeholder="Cari material, item atau supplier…" aria-label="Cari material"><button type="button" class="pw-filter" data-pw-filter="all" aria-pressed="true">Semua ({{ $pwCount }})</button><button type="button" class="pw-filter" data-pw-filter="missing" aria-pressed="false">Belum lengkap ({{ $pwMissing }})</button></div>

{{-- SJR_PROCUREMENT_TABS_V34 --}}
<div class="pw-tabs" role="tablist" aria-label="Project Procurement">
@foreach($pwItems as $tabItem)
    <button type="button"
        class="pw-tab {{ $loop->first ? 'is-active' : '' }}"
        data-pw-tab="{{ $loop->index }}"
        role="tab"
        aria-selected="{{ $loop->first ? 'true' : 'false' }}"
        aria-label="{{ $tabItem['item_name']??('Item '.$tabItem['item_index']) }}">
        <span class="pw-tab-title">
            <span aria-hidden="true">{{ $tabItem['item_name']??('Item '.$tabItem['item_index']) }}</span>
        </span>
        <span class="pw-tab-count">{{ count($tabItem['materials']??[]) }}</span>
    </button>
@endforeach
</div>

{{-- SJR_PROCUREMENT_ITEM_TABLES_V33 --}}
@php
$pwRow = 0;
$materialStatus = \App\Services\SjrProcurementItemReview::materialStatus(...);
@endphp
@foreach($pwItems as $pi)
<div class="pw-item-group" data-pw-item-group data-pw-group="{{ $loop->index }}" data-pw-item-id="{{ $pi['item_id'] }}">
  <div class="pw-item-heading">
    <div>
      <h3>{{ $pi['item_name']??('Item '.$pi['item_index']) }}</h3>
      <small>Lead Time: {{ $pi['leadtime_days']??'—' }} hari kerja</small>
      @if(!empty(trim((string) ($pi['leadtime_note'] ?? ''))))
        <small class="pw-leadtime-note">
          Keterangan: {{ $pi['leadtime_note'] }}
        </small>
      @endif
    </div>
    <span class="pw-item-count">{{ count($pi['materials']??[]) }} material</span>
  </div>
  <div class="pw-scroll">
    <table class="pw-material-table">
      <thead>
<tr>
  <th>Material dan Spesifikasi</th>
  <th>Jumlah</th>
  <th>Harga</th>
  <th>Supplier</th>
  <th>Status</th>
  <th>Aksi</th>
</tr>
</thead>
      <tbody>
      @foreach($pi['materials']??[] as $m)
        @php
          $r=$m['procurement_reference']??[];
          $missing=!isset($r['unit_price'],$r['purchase_quantity'])||empty($r['supplier']);
          $pwRow++;
          $pv=$verifications->get($pwRow);
          $livePrice = ($livePricesByRow ?? [])[$pwRow] ?? null;
          [$statusLabel, $isVerified] = $materialStatus($m, $pv, $alternativeProposals->get($pwRow), $missing);
        @endphp
        <tr data-pw-row="{{ $pwRow }}" data-missing="{{ $missing?'1':'0' }}" data-search="{{ $m['name'].' '.($m['spec']??'').' '.($pi['item_name']??'').' '.($r['supplier']??'') }}">
          <td>
            <div class="pw-table-material">
              <strong>{{ $m['name'] }}</strong>
              @if(!empty($m['spec']))
                <small>{{ $m['spec'] }}</small>
              @endif
            </div>
          </td>
          <td>
            <strong>{{ $r['purchase_quantity']??'—' }}</strong>
            <small>{{ $r['unit']??'' }}</small>
          </td>
          <td>
            <strong>{{ isset($pv->unit_price) ? 'Rp '.number_format($pv->unit_price,0,',','.') : ($livePrice ? 'Rp '.number_format($livePrice->amount,0,',','.') : (isset($r['unit_price']) ? 'Rp '.number_format($r['unit_price'],0,',','.') : '—')) }}</strong>
          </td>
          <td>{{ $pv->supplier_name ?? ($r['supplier']??'—') }}</td>
          <td>
            <span class="pw-table-status {{ $isVerified ? 'is-verified' : 'is-pending' }}">
              {{ $statusLabel }}
            </span>
          </td>
          <td>
            <button class="pw-row-toggle" type="button"
              data-pw-select="{{ $pwRow }}"
              aria-label="Lihat detail {{ $m['name'] }}"
              aria-controls="pw-material-modal"
              aria-expanded="false">
              <i class="bi bi-eye" aria-hidden="true"></i>
              
            </button>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
  <p class="pw-note" data-pw-empty hidden>Tidak ada material yang sesuai.</p>
  @include('sjr.procurement-process-verification', ['item' => $pi])
  @if($itemSubmissionsEnabled)
  <footer class="pw-item-send">
      @if($sentItems->has($pi['item_id']))
          <span class="pw-item-send-status is-complete"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Dikirim ke Production</span>
      @elseif(($itemReviews[$pi['item_id']]['pending'] ?? 1) === 0)
          <span class="pw-item-send-status is-complete"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Siap dikirim ke Production</span>
          <form method="POST" action="{{ route('sjr.procurement.item.send', [$record->id, $pi['item_id']]) }}">
              @csrf
              <button class="pw-item-send-button" type="submit">
                  <i class="bi bi-send" aria-hidden="true"></i> Kirim Hasil Verifikasi
              </button>
          </form>
      @else
          <span class="pw-item-send-status"><i class="bi bi-clock" aria-hidden="true"></i> Lengkapi verifikasi item sebelum dikirim</span>
      @endif
  </footer>
  @endif
</div>
@endforeach


<style>
.pw-material-modal {
  width: min(1080px, calc(100vw - 32px));
  max-width: 1080px;
  max-height: 90vh;
  padding: 0;
  border: 0;
  border-radius: 18px;
  overflow: hidden;
  background: #fff;
  color: #172033;
  box-shadow: 0 24px 80px rgba(15,23,42,.25);
}

.pw-material-modal::backdrop {
  background: rgba(15,23,42,.58);
  backdrop-filter: blur(4px);
}

.pw-modal-shell {
  display: flex;
  flex-direction: column;
  max-height: 90vh;
}

.pw-modal-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  padding: 22px 26px;
  border-bottom: 1px solid #e8edf3;
  background: #fff;
}

.pw-modal-header small {
  color: #64748b;
  font-size: 10px;
  font-weight: 800;
  letter-spacing: 1.2px;
}

.pw-modal-header h2 {
  margin: 5px 0;
  font-size: 21px;
  font-weight: 750;
}

.pw-modal-header p {
  margin: 0;
  color: #64748b;
  font-size: 12px;
}

.pw-modal-close {
  display: grid;
  place-items: center;
  flex: 0 0 38px;
  width: 38px;
  height: 38px;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  background: #fff;
  color: #475569;
  cursor: pointer;
}

.pw-modal-close:hover {
  background: #f1f5f9;
}

.pw-modal-content {
  overflow-y: auto;
  padding: 24px 26px;
  overscroll-behavior: contain;
}

.pw-modal-content [data-pw-material] {
  display: block;
}

.pw-modal-content [data-pw-material][hidden] {
  display: none !important;
}

.pw-table-material {
  display: flex;
  flex-direction: column;
  gap: 4px;
  min-width: 160px;
}

.pw-table-material small {
  color: #64748b;
  line-height: 1.5;
}

.pw-table-status {
  display: inline-flex;
  padding: 5px 9px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 700;
  white-space: nowrap;
  background: #f1f5f9;
  color: #475569;
}

.pw-table-status.is-verified {
  background: #dcfce7;
  color: #166534;
}

.pw-table-status.is-pending {
  background: #fff7ed;
  color: #9a3412;
}

.pw-row-toggle {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 7px;
  padding: 8px 12px;
  border: 1px solid #dbe3ed;
  border-radius: 9px;
  background: #fff;
  color: #334155;
  font-size: 12px;
  font-weight: 700;
  cursor: pointer;
}

.pw-row-toggle:hover {
  background: #f1f5f9;
  border-color: #94a3b8;
}

@media(max-width:700px) {
  .pw-material-modal {
    width: calc(100vw - 16px);
    max-height: 94vh;
    border-radius: 14px;
  }

  .pw-modal-shell {
    max-height: 94vh;
  }

  .pw-modal-header,
  .pw-modal-content {
    padding: 17px;
  }

  .pw-modal-header h2 {
    font-size: 18px;
  }
}


/* SJR_PROCUREMENT_TABLE_REDESIGN_V2 */

/* TABLE CONTAINER */
.sjr-pw .pw-scroll {
    width: 100%;
    overflow-x: auto;
}

/* TABLE */
.sjr-pw .pw-material-table {
    width: 100%;
    min-width: 900px;
    table-layout: fixed;
    border-collapse: separate;
    border-spacing: 0;
    background: #fff;
    font-size: 12px;
}

/* COLUMN WIDTHS */
.sjr-pw .pw-material-table th:nth-child(1),
.sjr-pw .pw-material-table td:nth-child(1) { width: 34%; }

.sjr-pw .pw-material-table th:nth-child(2),
.sjr-pw .pw-material-table td:nth-child(2) { width: 11%; }

.sjr-pw .pw-material-table th:nth-child(3),
.sjr-pw .pw-material-table td:nth-child(3) { width: 13%; }

.sjr-pw .pw-material-table th:nth-child(4),
.sjr-pw .pw-material-table td:nth-child(4) { width: 17%; }

.sjr-pw .pw-material-table th:nth-child(5),
.sjr-pw .pw-material-table td:nth-child(5) { width: 15%; }

.sjr-pw .pw-material-table th:nth-child(6),
.sjr-pw .pw-material-table td:nth-child(6) {
    width: 10%;
    text-align: center;
}

/* HEADER */
.sjr-pw .pw-material-table thead th {
    padding: 14px 12px;
    background: #f4f7fb;
    color: #64748b;
    font-size: 10px;
    font-weight: 750;
    letter-spacing: .045em;
    text-transform: uppercase;
    white-space: nowrap;
    border-bottom: 1px solid #e2e8f0;
}

/* TABLE BODY */
.sjr-pw .pw-material-table tbody td {
    padding: 16px 12px;
    vertical-align: middle;
    color: #334155;
    line-height: 1.55;
    border-bottom: 1px solid #edf1f6;
    overflow-wrap: anywhere;
    transition: background .15s ease;
}

.sjr-pw .pw-material-table tbody tr:last-child td {
    border-bottom: 0;
}

.sjr-pw .pw-material-table tbody tr:hover td {
    background: #f7faff;
}

.sjr-pw .pw-material-table tbody tr[data-active="true"] td {
    background: #edf4ff;
}

/* MATERIAL NAME */
.sjr-pw .pw-material-table td:first-child b {
    display: block;
    margin-bottom: 5px;
    color: #19375c;
    font-size: 13px;
    font-weight: 750;
    line-height: 1.45;
}

.sjr-pw .pw-material-table td:first-child small {
    display: block;
    color: #718096;
    font-size: 11px;
    line-height: 1.6;
}

/* STATUS */
.sjr-pw .pw-material-table .pw-table-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 9px;
    border-radius: 7px;
    font-size: 10px;
    font-weight: 700;
    line-height: 1.4;
    white-space: normal;
}

.sjr-pw .pw-material-table .pw-warning {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 9px;
    border-radius: 7px;
    font-size: 10px;
    font-weight: 700;
    line-height: 1.4;
    white-space: normal;
}

/* DETAIL BUTTON */
.sjr-pw .pw-material-table .pw-row-toggle {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-width: 76px;
    height: 34px;
    padding: 0 11px;
    border: 1px solid #c8d8ed;
    border-radius: 7px;
    background: #fff;
    color: #2862a5;
    font-size: 11px;
    font-weight: 750;
    white-space: nowrap;
    cursor: pointer;
    transition: all .18s ease;
}

.sjr-pw .pw-material-table .pw-row-toggle::after {
    content: "Detail";
}

.sjr-pw .pw-material-table .pw-row-toggle:hover {
    background: #edf4ff;
    border-color: #8eafd9;
    color: #174b88;
}

.sjr-pw .pw-material-table .pw-row-toggle:focus-visible {
    outline: 3px solid rgba(59,130,246,.2);
    outline-offset: 2px;
}

.sjr-pw .pw-material-table .pw-row-toggle i {
    font-size: 13px;
}


/* SJR_PROCUREMENT_MODAL_FINAL_POLISH_V2 */
.sjr-pw .pw-material-modal{
    display:none;
    width:min(1280px, calc(100vw - 48px));
    max-width:1280px;
    max-height:92vh;
    padding:0;
    border:1px solid #d8e2ef;
    border-radius:24px;
    overflow:hidden;
    background:#f4f7fb;
    box-shadow:0 28px 90px rgba(15,23,42,.26);
}
.sjr-pw .pw-material-modal[open]{
    display:flex;
    flex-direction:column;
}
.sjr-pw .pw-material-modal::backdrop{
    background:rgba(15,23,42,.56);
    backdrop-filter:blur(4px);
}
.sjr-pw .pw-modal-shell{
    display:flex;
    flex-direction:column;
    min-height:0;
    max-height:92vh;
}
.sjr-pw .pw-modal-header{
    position:sticky;
    top:0;
    z-index:20;
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:16px;
    padding:18px 22px;
    border-bottom:1px solid #e5edf6;
    background:rgba(255,255,255,.96);
    backdrop-filter:blur(8px);
}
.sjr-pw .pw-modal-header small{
    display:block;
    margin-bottom:4px;
    color:#6b7a90;
    font-size:11px;
    font-weight:800;
    letter-spacing:.12em;
}
.sjr-pw .pw-modal-header h2{
    margin:0 0 4px;
    color:#183153;
    font-size:18px;
    line-height:1.2;
    font-weight:800;
}
.sjr-pw .pw-modal-header p{
    margin:0;
    color:#64748b;
    font-size:13px;
}
.sjr-pw .pw-modal-close{
    display:grid;
    place-items:center;
    width:40px;
    height:40px;
    border:1px solid #cdd9e7;
    border-radius:12px;
    background:#fff;
    color:#4b5563;
    cursor:pointer;
    box-shadow:0 0 0 3px rgba(59,130,246,.10);
}
.sjr-pw .pw-modal-close:hover{
    background:#f8fbff;
    border-color:#8fb2e1;
    color:#1d4f91;
}
.sjr-pw .pw-modal-content{
    flex:1 1 auto;
    min-height:0;
    overflow-y:auto;
    padding:16px 22px 22px;
    background:#f4f7fb;
}
.sjr-pw .pw-note[data-pw-prompt]{
    margin:0 0 14px;
    padding:11px 14px;
    border:1px solid #e7edf6;
    border-radius:12px;
    background:#f8fbff;
    color:#64748b;
    font-size:13px;
}

.sjr-pw .pw-detail-layout{
    display:grid;
    grid-template-columns:minmax(0,1fr) minmax(0,1fr);
    gap:16px;
    align-items:start;
}
.sjr-pw .pw-detail-layout > section{
    min-width:0;
    padding:16px;
    border:1px solid #dce5f0;
    border-radius:18px;
    background:#fff;
    box-shadow:0 2px 8px rgba(15,23,42,.03);
}
.sjr-pw .pw-material-info-section{
    grid-column:1 / -1;
}
.sjr-pw .pw-cut-size-section{
    grid-column:1 / 2;
}
.sjr-pw .pw-verification-section{
    grid-column:2 / 3;
}
.sjr-pw .pw-alternative-section{
    grid-column:1 / -1;
    padding:0 !important;
    border:none !important;
    background:transparent !important;
    box-shadow:none !important;
}

.sjr-pw .pw-material-info-section h2{
    margin:0;
    color:#183153;
    font-size:18px;
    font-weight:800;
}
.sjr-pw .pw-material-info-section .muted{
    margin:8px 0 14px;
    color:#64748b;
    font-size:13px;
}
.sjr-pw .pw-material-info-section > div[style*="Informasi Spesifikasi Material MM-05"]{
    all:unset;
}
.sjr-pw .pw-material-info-section > div[style*="margin:14px 0;padding:14px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px"]{
    display:block;
    margin:0 0 14px !important;
    padding:16px !important;
    border:1px solid #e3ebf4 !important;
    border-radius:14px !important;
    background:#f8fbff !important;
}
.sjr-pw .pw-material-info-section > div[style*="margin:14px 0;padding:14px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px"] strong{
    display:block;
    margin-bottom:8px;
    color:#183153;
    font-size:14px;
    font-weight:800;
}
.sjr-pw .pw-material-info-section > div[style*="margin:14px 0;padding:14px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px"] p{
    margin:0;
    color:#334155;
    line-height:1.6;
}

.sjr-pw .pw-fields{
    display:grid;
    grid-template-columns:repeat(2, minmax(0,1fr));
    gap:12px;
}
.sjr-pw .pw-material-info-section .pw-fields{
    grid-template-columns:repeat(4, minmax(0,1fr));
}
.sjr-pw .pw-fields > div{
    min-width:0;
    padding:14px 14px 12px;
    border:1px solid #e5ecf4;
    border-radius:14px;
    background:#fff;
}
.sjr-pw .pw-fields small{
    display:block;
    margin-bottom:6px;
    color:#6b7280;
    font-size:11px;
    line-height:1.4;
}
.sjr-pw .pw-fields strong{
    display:block;
    color:#183153;
    font-size:15px;
    font-weight:800;
    line-height:1.35;
    overflow-wrap:anywhere;
}
.sjr-pw .pw-supplier-inline{
    display:flex;
    align-items:center;
    gap:8px;
    margin-top:10px;
}
.sjr-pw .pw-icon-action{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:32px;
    height:32px;
    border:1px solid #d8e3ef;
    border-radius:10px;
    background:#fff;
    color:#2563eb;
    text-decoration:none;
}
.sjr-pw .pw-icon-action.is-disabled{
    color:#94a3b8;
    background:#f8fafc;
    pointer-events:none;
}
.sjr-pw .pw-price-line{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
    align-items:center;
}
.sjr-pw .pw-price-original{
    margin:0;
}
.sjr-pw .pw-price-indicator{
    display:inline-flex;
    align-items:center;
    gap:6px;
    font-size:14px;
    font-weight:800;
}
.sjr-pw .pw-price-indicator.up{
    color:#dc2626;
}
.sjr-pw .pw-price-indicator.down{
    color:#16a34a;
}

.sjr-pw .pw-cut-size-title,
.sjr-pw .pw-verification-section h2{
    margin:0 0 14px;
    color:#183153;
    font-size:15px;
    font-weight:800;
}
.sjr-pw .pw-cut-size-wrap{
    margin-top:0;
    overflow:auto;
}
.sjr-pw .pw-cut-size-table{
    width:100%;
    border-collapse:separate;
    border-spacing:0;
}
.sjr-pw .pw-cut-size-table thead th{
    padding:11px 12px;
    border-top:1px solid #e5ecf4;
    border-bottom:1px solid #e5ecf4;
    background:#edf4ff;
    color:#334155;
    font-size:12px;
    font-weight:800;
    text-align:left;
}
.sjr-pw .pw-cut-size-table thead th:first-child{
    border-left:1px solid #e5ecf4;
    border-top-left-radius:12px;
}
.sjr-pw .pw-cut-size-table thead th:last-child{
    border-right:1px solid #e5ecf4;
    border-top-right-radius:12px;
    text-align:right;
}
.sjr-pw .pw-cut-size-table tbody td{
    padding:11px 12px;
    border-left:1px solid #e5ecf4;
    border-right:1px solid #e5ecf4;
    border-bottom:1px solid #e5ecf4;
    background:#fff;
    font-size:13px;
}
.sjr-pw .pw-cut-size-table tbody td:last-child{
    text-align:right;
    white-space:nowrap;
}
.sjr-pw .pw-cut-size-table tbody tr:last-child td:first-child{
    border-bottom-left-radius:12px;
}
.sjr-pw .pw-cut-size-table tbody tr:last-child td:last-child{
    border-bottom-right-radius:12px;
}

.sjr-pw .pw-verification-section .pw-form{
    margin:0;
    padding:0;
    border:0;
}
.sjr-pw .pw-verification-fields{
    display:grid;
    grid-template-columns:repeat(2, minmax(0,1fr));
    gap:12px;
}
.sjr-pw .pw-verification-fields > div{
    padding:12px;
    border:1px solid #e5ecf4;
    border-radius:14px;
    background:#fff;
}
.sjr-pw .pw-detail-layout label{
    display:block;
    margin-bottom:7px;
    color:#334155;
    font-size:12px;
    font-weight:700;
}
.sjr-pw .pw-detail-layout input,
.sjr-pw .pw-detail-layout select,
.sjr-pw .pw-detail-layout textarea{
    width:100%;
    min-height:42px;
    border:1px solid #d7e2ef;
    border-radius:10px;
    background:#fff;
    color:#111827;
    font-size:13px;
    padding:10px 12px;
}
.sjr-pw .pw-detail-layout textarea{
    min-height:76px;
    resize:vertical;
}
.sjr-pw .pw-detail-layout input:focus,
.sjr-pw .pw-detail-layout select:focus,
.sjr-pw .pw-detail-layout textarea:focus{
    outline:none;
    border-color:#76a9ea;
    box-shadow:0 0 0 3px rgba(59,130,246,.14);
}
.sjr-pw .pw-verification-section .pw-save,
.sjr-pw .pw-alternative-section .pw-save{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:42px;
    padding:0 18px;
    border:1px solid #2563eb;
    border-radius:10px;
    background:#2563eb;
    color:#fff;
    font-weight:800;
    box-shadow:0 8px 18px rgba(37,99,235,.18);
}
.sjr-pw .pw-verification-section .pw-save:hover,
.sjr-pw .pw-alternative-section .pw-save:hover{
    background:#1d4ed8;
    border-color:#1d4ed8;
}
.sjr-pw .pw-verification-section .pw-save{
    margin-top:14px;
}

.sjr-pw .pw-alt-details{
    margin:0;
    border:1px solid #dce5f0;
    border-radius:18px;
    overflow:hidden;
    background:#fff;
}
.sjr-pw .pw-alt-heading{
    padding:16px 18px;
    border-bottom:1px solid #e6edf5;
    background:#f2f7ff;
}
.sjr-pw .pw-alt-heading strong{
    display:block;
    color:#183153;
    font-size:15px;
    font-weight:800;
}
.sjr-pw .pw-alt-heading small{
    display:block;
    margin-top:4px;
    color:#64748b;
    font-size:13px;
}
.sjr-pw .pw-alt-details-body{
    padding:16px;
}
.sjr-pw .pw-alt-layout{
    display:grid;
    grid-template-columns:minmax(0,1.15fr) minmax(0,.85fr);
    gap:16px;
}
.sjr-pw .pw-alt-column{
    padding:14px;
    border:1px solid #e5ecf4;
    border-radius:16px;
    background:#fbfdff;
}
.sjr-pw .pw-alt-column h4{
    margin:0 0 12px;
    color:#183153;
    font-size:15px;
    font-weight:800;
}
.sjr-pw .pw-alt-column .pw-fields{
    grid-template-columns:repeat(2, minmax(0,1fr));
}
.sjr-pw .pw-alt-column .pw-fields > div{
    padding:0;
    border:none;
    background:transparent;
}
.sjr-pw .pw-alt-column .pw-note{
    margin:0 0 12px;
    padding:12px;
    border:1px solid #dce8f8;
    border-radius:12px;
    background:#eef5ff;
    color:#334155;
}
.sjr-pw .pw-alt-full{
    grid-column:1 / -1;
}
.sjr-pw .pw-alt-full label{
    display:block;
    margin:0 0 8px;
}
.sjr-pw .pw-alt-extra{
    border:1px solid #e5ecf4;
    border-radius:14px;
    background:#f8fbff;
    overflow:hidden;
}
.sjr-pw .pw-alt-extra summary{
    list-style:none;
    cursor:pointer;
    padding:14px 16px;
    color:#183153;
    font-size:14px;
    font-weight:800;
}
.sjr-pw .pw-alt-extra summary::-webkit-details-marker{
    display:none;
}
.sjr-pw .pw-alt-extra[open] summary{
    border-bottom:1px solid #e5ecf4;
}
.sjr-pw .pw-alt-extra .pw-fields{
    padding:12px 14px 14px;
}
.sjr-pw .pw-alt-full .pw-save{
    margin-top:12px;
}
.sjr-pw .pw-modal-footer{
    position:sticky;
    bottom:0;
    z-index:10;
    display:flex;
    justify-content:flex-end;
    gap:10px;
    padding:12px 22px 16px;
    border-top:1px solid #e5edf6;
    background:rgba(255,255,255,.96);
    backdrop-filter:blur(8px);
}
.sjr-pw .pw-modal-footer button{
    min-height:40px;
    padding:0 16px;
    border:1px solid #d2dbe8;
    border-radius:10px;
    background:#fff;
    color:#334155;
    font-weight:700;
}
.sjr-pw .pw-modal-footer button:hover{
    background:#f8fafc;
}

@media (max-width: 1100px){
    .sjr-pw .pw-material-info-section .pw-fields{
        grid-template-columns:repeat(2, minmax(0,1fr));
    }
    .sjr-pw .pw-alt-layout{
        grid-template-columns:1fr;
    }
}
@media (max-width: 820px){
    .sjr-pw .pw-detail-layout{
        grid-template-columns:1fr;
    }
    .sjr-pw .pw-cut-size-section,
    .sjr-pw .pw-verification-section{
        grid-column:1 / -1;
    }
    .sjr-pw .pw-verification-fields,
    .sjr-pw .pw-material-info-section .pw-fields,
    .sjr-pw .pw-fields,
    .sjr-pw .pw-alt-column .pw-fields{
        grid-template-columns:1fr;
    }
}
@media (max-width: 700px){
    .sjr-pw .pw-material-modal{
        width:calc(100vw - 16px);
        max-height:95vh;
        border-radius:18px;
    }
    .sjr-pw .pw-modal-header{
        padding:14px 16px;
    }
    .sjr-pw .pw-modal-content{
        padding:12px 14px 16px;
    }
    .sjr-pw .pw-detail-layout > section,
    .sjr-pw .pw-alt-details-body{
        padding:12px;
    }
    .sjr-pw .pw-modal-footer{
        padding:12px 14px 14px;
    }
}
/* END SJR_PROCUREMENT_MODAL_FINAL_POLISH_V2 */




/* SJR_PROCUREMENT_MODAL_GRID_REFACTOR_V3_START */
/* SJR_PROCUREMENT_PRICE_AVAILABILITY_LAYOUT_V6_START */
.sjr-pw .pw-detail-layout {
    display: grid !important;
    grid-template-columns: minmax(0, 69.6fr) minmax(250px, 30.4fr) !important;
    gap: 16px !important; align-items: start !important; width: 100% !important; min-width: 0 !important;
}
.sjr-pw .pw-detail-layout > .pw-material-info-section,
.sjr-pw .pw-detail-layout > .pw-alternative-section { grid-column: 1 / -1 !important; min-width: 0 !important; }
.sjr-pw .pw-detail-layout > .pw-cut-size-section {
    grid-column: 1 !important; min-width: 0 !important; width: 100% !important;
    box-sizing: border-box !important; padding-right: 16px !important;
    border-right: 1px solid #dfe7f0 !important;
}
.sjr-pw .pw-detail-layout > .pw-verification-section { grid-column: 2 !important; min-width: 0 !important; width: 100% !important; }
.sjr-pw .pw-cut-size-section .pw-cut-size-wrap,
.sjr-pw .pw-cut-size-section .pw-cut-size-table { width: 100% !important; max-width: 100% !important; min-width: 0 !important; }
.sjr-pw .pw-verification-section .pw-verification-visible-fields {
    display: grid !important; grid-template-columns: minmax(0, 1fr) !important; gap: 12px !important;
}
.sjr-pw .pw-verification-section .pw-verification-visible-fields > div { width: 100% !important; min-width: 0 !important; }
.sjr-pw .pw-verification-section .pw-verification-visible-fields input,
.sjr-pw .pw-verification-section .pw-verification-visible-fields select { width: 100% !important; max-width: 100% !important; box-sizing: border-box !important; }
.sjr-pw .pw-verification-supplier-hidden {
    position: absolute !important; width: 1px !important; height: 1px !important;
    padding: 0 !important; margin: -1px !important; overflow: hidden !important;
    clip: rect(0,0,0,0) !important; white-space: nowrap !important; border: 0 !important;
}
@media (max-width: 900px) {
    .sjr-pw .pw-detail-layout { grid-template-columns: minmax(0,1fr) !important; }
    .sjr-pw .pw-detail-layout > .pw-material-info-section,
    .sjr-pw .pw-detail-layout > .pw-cut-size-section,
    .sjr-pw .pw-detail-layout > .pw-verification-section,
    .sjr-pw .pw-detail-layout > .pw-alternative-section { grid-column: 1 !important; }
    .sjr-pw .pw-detail-layout > .pw-cut-size-section {
        padding-right: 0 !important; border-right: 0 !important;
        border-bottom: 1px solid #dfe7f0 !important; padding-bottom: 14px !important;
    }
}
/* SJR_PROCUREMENT_PRICE_AVAILABILITY_LAYOUT_V6_END */
/* SJR_PROCUREMENT_MODAL_GRID_REFACTOR_V3_END */


/* SJR_PROCUREMENT_MODAL_SPACING_FIX_V2 */

.sjr-pw .pw-modal-content .pw-alt-details-body {
    padding: 8px 12px !important;
}

.sjr-pw .pw-modal-content .pw-alt-details-body > .pw-form {
    margin: 0 !important;
    padding: 0 !important;
}

.sjr-pw .pw-modal-content .pw-alt-layout {
    margin-top: 0 !important;
    gap: 10px !important;
}

.sjr-pw .pw-modal-content .pw-alt-column {
    padding: 12px !important;
}

.sjr-pw .pw-modal-content .pw-alt-full {
    margin-top: 8px !important;
}

.sjr-pw .pw-modal-content .pw-alt-extra {
    margin-top: 8px !important;
}

/* END SJR_PROCUREMENT_MODAL_SPACING_FIX_V2 */


/* SJR_PROCUREMENT_CARD1_ROW3_V8 */
.sjr-pw .pw-modal-content .pw-detail-layout {grid-template-columns:minmax(0,1fr) !important;}
.sjr-pw .pw-material-info-section > .pw-card1-row3 {
 display:grid !important; grid-template-columns:minmax(0,69.6fr) minmax(0,30.4fr) !important;
 gap:0 !important; align-items:stretch !important; width:100%; min-width:0; margin:0; padding:12px 0 0;
}
.sjr-pw .pw-material-info-section > .pw-card1-row3 > section {
 display:block !important; box-sizing:border-box !important; min-width:0 !important; width:100% !important;
 margin:0 !important; padding:0 !important; border:0 !important; border-radius:0 !important;
 background:transparent !important; box-shadow:none !important;
}
.sjr-pw .pw-material-info-section > .pw-card1-row3 > .pw-cut-size-section {padding-right:16px !important; border-right:1px solid #dfe7f0 !important;}
.sjr-pw .pw-material-info-section > .pw-card1-row3 > .pw-verification-section {padding-left:16px !important;}
.sjr-pw .pw-card1-row3 .pw-material-cut-row {margin:0 !important; padding:0 !important; border:0 !important; width:100% !important; max-width:100% !important; background:transparent !important; box-shadow:none !important;}
.sjr-pw .pw-card1-row3 .pw-cut-size-wrap, .sjr-pw .pw-card1-row3 .pw-cut-size-table {width:100% !important; max-width:100% !important;}
.sjr-pw .pw-card1-row3 .pw-cut-size-wrap {overflow-x:auto !important;}
.sjr-pw .pw-card1-row3 .pw-verification-full {margin:0 !important; padding:0 !important; border:0 !important; background:transparent !important; box-shadow:none !important; width:100% !important;}
.sjr-pw .pw-card1-row3 h2 {font-size:14px !important; margin:0 0 10px !important;}
.sjr-pw .pw-card1-row3 .pw-verification-visible-fields {grid-template-columns:minmax(0,1fr) !important;}
@media(max-width:900px){
 .sjr-pw .pw-material-info-section > .pw-card1-row3 {grid-template-columns:minmax(0,1fr) !important;}
 .sjr-pw .pw-material-info-section > .pw-card1-row3 > .pw-cut-size-section {padding:0 0 12px !important; border-right:0 !important; border-bottom:1px solid #dfe7f0 !important;}
 .sjr-pw .pw-material-info-section > .pw-card1-row3 > .pw-verification-section {padding:12px 0 0 !important;}
}
/* END SJR_PROCUREMENT_CARD1_ROW3_V8 */


/* SJR_PROCUREMENT_APPROVAL_PRICE_ACTIONS_V3 */
.sjr-pw .pw-verification-actions{display:flex;gap:9px;flex-wrap:wrap;margin:10px 0 2px}
.sjr-pw .pw-decision-button{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:38px;padding:8px 13px;border:1px solid #cbd5e1;border-radius:9px;background:#fff;color:#24364b;font:inherit;font-size:12px;font-weight:700;cursor:pointer}
.sjr-pw .pw-decision-button:hover{background:#f1f5f9;border-color:#94a3b8}
.sjr-pw .pw-decision-approve{border-color:#16a34a;color:#15803d}
.sjr-pw .pw-decision-approve:hover{background:#f0fdf4;border-color:#16a34a}
.sjr-pw .pw-decision-alternative{border-color:#d97706;color:#b45309}
.sjr-pw .pw-decision-alternative:hover{background:#fffbeb;border-color:#d97706}
.sjr-pw .pw-decision-cancel{color:#475569}
.sjr-pw .pw-approval-confirm{margin:12px 0;padding:13px;border:1px solid #bfdbfe;border-radius:11px;background:#eff6ff;color:#1e293b}
.sjr-pw .pw-approval-confirm[hidden]{display:none!important}
.sjr-pw .pw-approval-confirm>strong{display:block;font-size:13px}
.sjr-pw .pw-approval-confirm>p{margin:4px 0 10px;color:#64748b;font-size:11px}
.sjr-pw .pw-approval-confirm dl{display:grid;gap:7px;margin:0}
.sjr-pw .pw-approval-confirm dl>div{display:flex;justify-content:space-between;gap:12px;padding-bottom:6px;border-bottom:1px solid #dbeafe;font-size:12px}
.sjr-pw .pw-approval-confirm dt{color:#64748b}
.sjr-pw .pw-approval-confirm dd{margin:0;text-align:right;font-weight:700}
.sjr-pw .pw-approval-confirm-actions{display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;margin-top:12px}

/* Hide the permanent fields in the right-hand action area. */
.sjr-pw .pw-verification-fields{display:none!important}

/* SJR_PROCUREMENT_PRICE_MODAL_VISIBILITY_FIX_V5 */
/* Hide price and availability in the permanent Detail Material layout.
   The modal-open selector below has greater specificity and restores them. */
.sjr-pw .pw-verification-section .pw-verification-visible-fields{
    display:none!important;
}
/* Show the same existing fields only while the Update Harga modal is open. */
.sjr-pw .pw-verification-section.pw-price-edit-open .pw-verification-visible-fields{
    display:grid!important;
    grid-template-columns:minmax(0,1fr)!important;
    gap:13px!important;
}
.sjr-pw .pw-verification-section.pw-price-edit-open .pw-verification-visible-fields>div{
    display:block!important;
    width:100%!important;
    min-width:0!important;
}
/* END SJR_PROCUREMENT_PRICE_MODAL_VISIBILITY_FIX_V5 */

.sjr-pw .pw-verification-section .pw-save{display:none!important}

/* Centered Update Harga modal reuses the existing verification form. */
.sjr-pw .pw-verification-section.pw-price-edit-open{
    position:fixed!important;inset:0!important;z-index:12000!important;
    display:flex!important;align-items:center!important;justify-content:center!important;
    width:auto!important;height:auto!important;max-width:none!important;
    margin:0!important;padding:24px!important;overflow-y:auto!important;
    background:rgba(15,23,42,.56)!important;box-sizing:border-box!important;
}
.sjr-pw .pw-verification-section.pw-price-edit-open>h2,
.sjr-pw .pw-verification-section.pw-price-edit-open .pw-verification-actions,
.sjr-pw .pw-verification-section.pw-price-edit-open .pw-approval-confirm{display:none!important}
.sjr-pw .pw-verification-section.pw-price-edit-open form.pw-verification-full{
    display:block!important;width:min(100%,520px)!important;max-width:520px!important;
    max-height:calc(100vh - 48px)!important;overflow-y:auto!important;
    margin:auto!important;padding:22px!important;border:1px solid #dbe3ed!important;
    border-radius:16px!important;background:#fff!important;
    box-shadow:0 24px 70px rgba(15,23,42,.24)!important;box-sizing:border-box!important;
}
.sjr-pw .pw-verification-section.pw-price-edit-open form.pw-verification-full::before{
    content:attr(data-pw-editor-title);display:block;margin:0 0 5px;
    color:#172b45;font-size:17px;font-weight:800;
}
.sjr-pw .pw-verification-section.pw-price-edit-open form.pw-verification-full::after{
    content:"Perbarui harga dan status ketersediaan dari supplier referensi.";
    display:block;margin:0 0 14px;color:#64748b;font-size:12px;
}
.sjr-pw .pw-verification-section.pw-price-edit-open .pw-verification-fields{
    display:grid!important;grid-template-columns:minmax(0,1fr)!important;gap:13px!important;
}
.sjr-pw .pw-verification-section.pw-price-edit-open .pw-verification-fields>div{
    display:block!important;min-width:0!important;width:100%!important;
}
/* SJR_PROCUREMENT_PRICE_MODAL_FIX_V4: harga dan ketersediaan tampil bersama di modal. */
.sjr-pw .pw-verification-section.pw-price-edit-open .pw-verification-fields>div:first-child{display:block!important}
.sjr-pw .pw-verification-section.pw-price-edit-open .pw-verification-fields input,
.sjr-pw .pw-verification-section.pw-price-edit-open .pw-verification-fields select,
.sjr-pw .pw-verification-section.pw-price-edit-open .pw-verification-fields textarea{
    width:100%!important;max-width:100%!important;box-sizing:border-box!important;
}
.sjr-pw .pw-verification-section.pw-price-edit-open .pw-save{display:inline-flex!important;margin-top:14px!important}
.sjr-pw .pw-price-modal-cancel{
    display:inline-flex;align-items:center;justify-content:center;min-height:38px;
    margin:14px 8px 0 0;padding:8px 14px;border:1px solid #cbd5e1;
    border-radius:9px;background:#fff;color:#475569;font:inherit;font-size:12px;
    font-weight:700;cursor:pointer;
}
.sjr-pw .pw-material-price-panel{position:relative}
.sjr-pw .pw-price-label-row{display:flex;align-items:center;justify-content:space-between;gap:8px}
.sjr-pw .pw-price-label-row .pw-material-panel-label{margin:0}
.sjr-pw .pw-price-update-icon{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;margin-left:8px;padding:0;border:1px solid #94a3b8;border-radius:7px;background:transparent;color:#2563eb;vertical-align:middle;cursor:pointer}
.sjr-pw .pw-price-update-icon:hover{border-color:#2563eb;background:#eff6ff}
.sjr-pw .pw-price-update-icon:focus-visible,.sjr-pw .pw-decision-button:focus-visible{outline:2px solid #2563eb;outline-offset:2px}
@media(max-width:600px){
 .sjr-pw .pw-approval-confirm-actions{justify-content:stretch}
 .sjr-pw .pw-approval-confirm-actions button{flex:1}
 .sjr-pw .pw-verification-section.pw-price-edit-open{padding:14px!important}
 .sjr-pw .pw-verification-section.pw-price-edit-open form.pw-verification-full{max-height:calc(100vh - 28px)!important;padding:18px!important}
}
/* SJR_PROCUREMENT_MODAL_ACTIONS_TABLE_REDESIGN_V1 */
.sjr-pw .pw-material-info-section > .pw-card1-row3{
  grid-template-columns:minmax(0,1fr)!important;
}
.sjr-pw .pw-material-info-section > .pw-card1-row3 > .pw-cut-size-section{
  padding-right:0!important;
  border-right:0!important;
}
.sjr-pw .pw-material-info-section > .pw-card1-row3 > .pw-verification-section{
  padding:14px 0 0!important;
  margin-top:14px!important;
  border-top:1px solid #e2e8f0!important;
}
.sjr-pw .pw-verification-section:not(.pw-price-edit-open) > h2,
.sjr-pw .pw-verification-section:not(.pw-price-edit-open) .pw-verification-actions{
  display:none!important;
}
.sjr-pw .pw-cut-size-wrap{
  width:100%;
  overflow:auto;
  border:1px solid #dbe4f0;
  border-radius:16px;
  background:linear-gradient(180deg,#ffffff 0%,#fbfdff 100%);
  box-shadow:0 14px 32px rgba(15,23,42,.06);
}
.sjr-pw .pw-cut-size-table{
  width:100%!important;
  min-width:100%;
  border-collapse:separate;
  border-spacing:0;
  overflow:hidden;
}
.sjr-pw .pw-cut-size-table thead th{
  position:sticky;
  top:0;
  z-index:1;
  padding:14px 16px;
  background:linear-gradient(180deg,#eff6ff 0%,#e0ecff 100%);
  color:#1e3a5f;
  font-size:11px;
  font-weight:800;
  letter-spacing:.04em;
  text-transform:uppercase;
  border-bottom:1px solid #d8e6f7;
}
.sjr-pw .pw-cut-size-table thead th:first-child{border-top-left-radius:16px}
.sjr-pw .pw-cut-size-table thead th:last-child{border-top-right-radius:16px}
.sjr-pw .pw-cut-size-table tbody td{
  padding:14px 16px;
  border-bottom:1px solid #edf2f7;
  vertical-align:middle;
  background:#fff;
}
.sjr-pw .pw-cut-size-table tbody tr:nth-child(even) td{
  background:#fcfdff;
}
.sjr-pw .pw-cut-size-table tbody tr:hover td{
  background:#f8fbff;
}
.sjr-pw .pw-cut-size-table tbody td:first-child{
  width:56px;
  text-align:center;
  font-weight:700;
  color:#475569;
}
.sjr-pw .pw-cut-size-table tbody td:nth-child(2){
  font-weight:700;
  color:#0f172a;
}
.sjr-pw .pw-cut-size-table tbody td:nth-child(4),
.sjr-pw .pw-cut-size-table tbody td:nth-child(5){
  font-variant-numeric:tabular-nums;
  white-space:nowrap;
}
.sjr-pw .pw-cut-size-table .pw-cut-size-total td{
  background:linear-gradient(180deg,#f8fbff 0%,#eef5ff 100%)!important;
  border-bottom:none;
  color:#0f172a;
  font-weight:800;
}
.sjr-pw .pw-cut-size-note{
  display:block;
  margin-top:12px;
  color:#64748b;
  font-size:11px;
}
.sjr-pw .pw-modal-footer{
  display:flex!important;
  align-items:center;
  justify-content:space-between;
  gap:14px;
  flex-wrap:wrap;
  background:linear-gradient(180deg,#ffffff 0%,#f8fbff 100%);
}
.sjr-pw .pw-modal-footer-actions{
  display:flex;
  align-items:center;
  gap:12px;
  flex-wrap:wrap;
}
.sjr-pw .pw-modal-close-group{
  margin-left:auto;
}
.sjr-pw .pw-modal-footer .pw-decision-button{
  min-height:42px;
  padding:10px 16px;
  border-radius:12px;
  border:1px solid #dbe4f0;
  background:#fff;
  color:#1e293b;
  box-shadow:0 8px 20px rgba(15,23,42,.06);
  transition:transform .16s ease, box-shadow .16s ease, border-color .16s ease, background .16s ease;
}
.sjr-pw .pw-modal-footer .pw-decision-button:hover{
  transform:translateY(-1px);
  box-shadow:0 14px 26px rgba(15,23,42,.10);
}
.sjr-pw .pw-modal-footer .pw-decision-approve{
  border-color:#b7e4c7;
  background:linear-gradient(180deg,#f5fff8 0%,#eafbf0 100%);
  color:#166534;
}
.sjr-pw .pw-modal-footer .pw-decision-alternative{
  border-color:#f7d7a8;
  background:linear-gradient(180deg,#fffaf2 0%,#fff4e2 100%);
  color:#b45309;
}
@media(max-width:900px){
  .sjr-pw .pw-modal-footer{
    align-items:stretch;
  }
  .sjr-pw .pw-modal-footer-actions,
  .sjr-pw .pw-modal-close-group{
    width:100%;
  }
  .sjr-pw .pw-modal-footer-actions .pw-decision-button,
  .sjr-pw .pw-modal-close-group button{
    flex:1;
    justify-content:center;
  }
}
/* END SJR_PROCUREMENT_MODAL_ACTIONS_TABLE_REDESIGN_V1 */


/* SJR_PROCUREMENT_MODAL_FOOTER_TABLE_V4 */
.sjr-pw dialog[data-pw-modal]{
  display:none;
}
.sjr-pw dialog[data-pw-modal][open]{
  display:flex!important;
  flex-direction:column!important;
}
.sjr-pw dialog[data-pw-modal] .pw-modal-shell{
  display:flex!important;
  flex:1 1 auto!important;
  flex-direction:column!important;
  width:100%!important;
  height:min(890px,calc(100vh - 24px))!important;
  max-height:calc(100vh - 24px)!important;
  min-height:0!important;
  overflow:hidden!important;
}
.sjr-pw dialog[data-pw-modal] .pw-modal-content{
  display:block!important;
  flex:1 1 auto!important;
  min-height:0!important;
  overflow-y:auto!important;
}
.sjr-pw dialog[data-pw-modal] footer.pw-modal-footer{
  display:flex!important;
  flex:0 0 auto!important;
  position:relative!important;
  inset:auto!important;
  align-items:center!important;
  justify-content:space-between!important;
  gap:14px!important;
  width:100%!important;
  min-height:72px!important;
  box-sizing:border-box!important;
  padding:13px 24px!important;
  margin:0!important;
  visibility:visible!important;
  opacity:1!important;
  border-top:1px solid #e2e8f0!important;
  background:#fff!important;
  box-shadow:0 -8px 22px rgba(22,43,70,.045)!important;
}
.sjr-pw dialog[data-pw-modal] .pw-modal-footer-actions{
  display:flex!important;
  flex:1 1 auto!important;
  align-items:center!important;
  gap:10px!important;
  min-width:0!important;
  visibility:visible!important;
  opacity:1!important;
}
.sjr-pw dialog[data-pw-modal] .pw-modal-footer-actions button{
  display:inline-flex!important;
  visibility:visible!important;
  opacity:1!important;
  align-items:center!important;
  justify-content:center!important;
  gap:8px!important;
  min-height:42px!important;
  padding:0 18px!important;
  border-radius:10px!important;
  font-size:12px!important;
  font-weight:800!important;
  line-height:1!important;
  cursor:pointer!important;
}
.sjr-pw dialog[data-pw-modal] .pw-modal-footer-actions .pw-decision-approve{
  border:1px solid #a8d9bd!important;
  background:#f0fbf4!important;
  color:#17633b!important;
}
.sjr-pw dialog[data-pw-modal] .pw-modal-footer-actions .pw-decision-alternative{
  border:1px solid #efcf9b!important;
  background:#fff8eb!important;
  color:#96500a!important;
}
.sjr-pw dialog[data-pw-modal] .pw-modal-footer-actions button:hover{
  filter:brightness(.98)!important;
  box-shadow:0 5px 14px rgba(15,35,65,.09)!important;
  transform:translateY(-1px)!important;
}
.sjr-pw dialog[data-pw-modal] .pw-modal-close-group{
  display:flex!important;
  flex:0 0 auto!important;
  margin-left:auto!important;
}
.sjr-pw dialog[data-pw-modal] .pw-modal-close-group button{
  display:inline-flex!important;
  align-items:center!important;
  justify-content:center!important;
  min-height:42px!important;
  padding:0 18px!important;
  border:1px solid #d7e0eb!important;
  border-radius:10px!important;
  background:#fff!important;
  color:#475569!important;
  font-size:12px!important;
  font-weight:750!important;
}
.sjr-pw .pw-detail-layout{
  display:grid!important;
  grid-template-columns:minmax(0,1fr)!important;
  width:100%!important;
  gap:16px!important;
}
.sjr-pw .pw-detail-layout > .pw-material-info-section,
.sjr-pw .pw-detail-layout > .pw-cut-size-section,
.sjr-pw .pw-detail-layout > .pw-verification-section{
  grid-column:1/-1!important;
  width:100%!important;
  max-width:none!important;
  min-width:0!important;
}
.sjr-pw .pw-detail-layout > .pw-verification-section{
  display:block!important;
  margin:0!important;
  padding:0!important;
  border:0!important;
  background:transparent!important;
  box-shadow:none!important;
}
.sjr-pw .pw-verification-section > h2,
.sjr-pw .pw-verification-section .pw-verification-actions{
  display:none!important;
}
.sjr-pw .pw-verification-section form.pw-verification-full{
  display:block!important;
  width:100%!important;
  margin:0!important;
  padding:0!important;
  border:0!important;
  background:transparent!important;
  box-shadow:none!important;
}
.sjr-pw .pw-verification-section form.pw-verification-full > :not([data-pw-approval-confirm]){
  display:none!important;
}
.sjr-pw .pw-verification-section [data-pw-approval-confirm]:not([hidden]){
  display:block!important;
  width:100%!important;
  box-sizing:border-box!important;
  margin:0!important;
}
.sjr-pw .pw-cut-size-section{
  width:100%!important;
  min-width:0!important;
}
.sjr-pw .pw-cut-size-wrap{
  width:100%!important;
  overflow:hidden!important;
  border:1px solid #e4e7ec!important;
  border-radius:15px!important;
  background:#fff!important;
  box-shadow:0 5px 18px rgba(22,34,51,.045)!important;
}
.sjr-pw .pw-cut-size-table{
  width:100%!important;
  min-width:100%!important;
  border:0!important;
  border-collapse:separate!important;
  border-spacing:0!important;
  table-layout:auto!important;
}
.sjr-pw .pw-cut-size-table thead th{
  padding:12px 16px!important;
  background:#e9e9ed!important;
  color:#586273!important;
  font-size:10px!important;
  font-weight:750!important;
  letter-spacing:.035em!important;
  text-transform:uppercase!important;
  border:0!important;
  white-space:nowrap!important;
}
.sjr-pw .pw-cut-size-table thead th:first-child{border-radius:14px 0 0 14px!important}
.sjr-pw .pw-cut-size-table thead th:last-child{border-radius:0 14px 14px 0!important}
.sjr-pw .pw-cut-size-table tbody td{
  padding:12px 16px!important;
  border:0!important;
  border-bottom:1px solid #e8e9ed!important;
  color:#4b5563!important;
  font-size:11px!important;
  font-weight:500!important;
  background:#fff!important;
}
.sjr-pw .pw-cut-size-table tbody tr:nth-child(odd) td{background:#f7f7f9!important}
.sjr-pw .pw-cut-size-table tbody tr:nth-child(even) td{background:#fff!important}
.sjr-pw .pw-cut-size-table tbody tr:hover td{background:#f0f4fa!important}
.sjr-pw .pw-cut-size-table tbody td:first-child{
  width:58px!important;
  text-align:center!important;
  color:#687386!important;
  font-weight:650!important;
}
.sjr-pw .pw-cut-size-table tbody td:nth-child(2){
  color:#354052!important;
  font-weight:650!important;
}
.sjr-pw .pw-cut-size-table tbody td:nth-child(3),
.sjr-pw .pw-cut-size-table tbody td:nth-child(4),
.sjr-pw .pw-cut-size-table tbody td:nth-child(5){
  font-variant-numeric:tabular-nums!important;
}
.sjr-pw .pw-cut-size-table .pw-cut-size-total td{
  background:#f0f2f5!important;
  color:#27364a!important;
  font-weight:800!important;
  border-bottom:0!important;
}
.sjr-pw .pw-cut-size-note{
  display:block!important;
  padding:10px 14px 12px!important;
  margin:0!important;
  color:#778294!important;
  font-size:10px!important;
}
@media(max-width:680px){
  .sjr-pw dialog[data-pw-modal] .pw-modal-shell{
    height:calc(100vh - 16px)!important;
    max-height:calc(100vh - 16px)!important;
  }
  .sjr-pw dialog[data-pw-modal] footer.pw-modal-footer{
    flex-wrap:wrap!important;
    padding:12px 14px!important;
  }
  .sjr-pw dialog[data-pw-modal] .pw-modal-footer-actions{
    width:100%!important;
  }
  .sjr-pw dialog[data-pw-modal] .pw-modal-footer-actions button{
    flex:1 1 0!important;
    padding:0 10px!important;
  }
  .sjr-pw dialog[data-pw-modal] .pw-modal-close-group{
    width:100%!important;
    margin:0!important;
  }
  .sjr-pw dialog[data-pw-modal] .pw-modal-close-group button{width:100%!important}
}
/* END SJR_PROCUREMENT_MODAL_FOOTER_TABLE_V4 */

/* SJR_PROCUREMENT_RECOVERY_V1
   Restore the Update Harga fields after the general modal rule hides form children. */
.sjr-pw dialog[data-pw-modal] .pw-verification-section.pw-price-edit-open form.pw-verification-full > .pw-verification-visible-fields{
    display:grid!important;
    visibility:visible!important;
    opacity:1!important;
    grid-template-columns:minmax(0,1fr)!important;
    gap:13px!important;
}
.sjr-pw dialog[data-pw-modal] .pw-verification-section.pw-price-edit-open form.pw-verification-full > .pw-verification-visible-fields > div{
    display:block!important;
    visibility:visible!important;
    width:100%!important;
}
.sjr-pw dialog[data-pw-modal] .pw-verification-section.pw-price-edit-open form.pw-verification-full > .pw-save{
    display:inline-flex!important;
    visibility:visible!important;
    opacity:1!important;
    align-items:center!important;
    justify-content:center!important;
    margin:14px 0 0 auto!important;
}
.sjr-pw dialog[data-pw-modal] .pw-verification-section.pw-price-edit-open form.pw-verification-full > .pw-price-modal-cancel{
    display:inline-flex!important;
    visibility:visible!important;
}
.sjr-pw dialog[data-pw-modal] footer.pw-modal-footer,
.sjr-pw dialog[data-pw-modal] .pw-modal-footer-actions,
.sjr-pw dialog[data-pw-modal] .pw-modal-footer-actions [data-pw-footer-approve],
.sjr-pw dialog[data-pw-modal] .pw-modal-footer-actions [data-pw-footer-alternative]{
    display:flex!important;
    visibility:visible!important;
    opacity:1!important;
}
.sjr-pw dialog[data-pw-modal] .pw-modal-footer-actions [data-pw-footer-approve],
.sjr-pw dialog[data-pw-modal] .pw-modal-footer-actions [data-pw-footer-alternative]{
    align-items:center!important;
    justify-content:center!important;
}
@media(max-width:680px){
    .sjr-pw dialog[data-pw-modal] .pw-verification-section.pw-price-edit-open{
        padding:12px!important;
    }
    .sjr-pw dialog[data-pw-modal] .pw-verification-section.pw-price-edit-open form.pw-verification-full{
        width:min(100%,520px)!important;
        max-width:520px!important;
        max-height:calc(100vh - 24px)!important;
    }
}
/* END SJR_PROCUREMENT_RECOVERY_V1 */


/* SJR_PROCUREMENT_RECOVERY_V2_FINAL
   Keep the shared decision footer visible and make the price editor independent
   from the legacy rules that hide the verification form in the detail layout. */
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] > .pw-modal-shell > footer[data-pw-modal-footer]{
    display:flex!important; visibility:visible!important; opacity:1!important;
    flex:0 0 auto!important; position:relative!important; inset:auto!important;
    width:100%!important; min-height:76px!important; margin:0!important;
    align-items:center!important; justify-content:space-between!important;
    box-sizing:border-box!important; padding:14px 24px!important;
    border-top:1px solid #e2e8f0!important; background:#fff!important;
    z-index:100!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions{
    display:flex!important; visibility:visible!important; opacity:1!important;
    flex:1 1 auto!important; align-items:center!important; gap:10px!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions > button[data-pw-footer-approve],
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions > button[data-pw-footer-alternative]{
    display:inline-flex!important; visibility:visible!important; opacity:1!important;
    align-items:center!important; justify-content:center!important; gap:8px!important;
    min-height:44px!important; padding:0 18px!important; border-radius:10px!important;
    font-size:12px!important; font-weight:800!important; line-height:1.2!important;
    cursor:pointer!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions > [data-pw-footer-approve]{
    border:1px solid #a8d9bd!important; background:#f0fbf4!important; color:#17633b!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions > [data-pw-footer-alternative]{
    border:1px solid #efcf9b!important; background:#fff8eb!important; color:#96500a!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-close-group,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-close-group > button{
    display:inline-flex!important; visibility:visible!important; opacity:1!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open{
    position:fixed!important; inset:0!important; z-index:2147483000!important;
    display:flex!important; visibility:visible!important; opacity:1!important;
    align-items:center!important; justify-content:center!important;
    width:100vw!important; height:100vh!important; max-width:none!important;
    margin:0!important; padding:24px!important; overflow:auto!important;
    background:rgba(15,23,42,.58)!important; box-sizing:border-box!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full{
    display:block!important; visibility:visible!important; opacity:1!important;
    width:min(100%,520px)!important; max-width:520px!important;
    max-height:calc(100vh - 48px)!important; overflow:auto!important;
    margin:auto!important; padding:22px!important; border:1px solid #dbe3ed!important;
    border-radius:16px!important; background:#fff!important;
    box-shadow:0 24px 70px rgba(15,23,42,.24)!important; box-sizing:border-box!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-verification-visible-fields{
    display:grid!important; visibility:visible!important; opacity:1!important;
    grid-template-columns:minmax(0,1fr)!important; gap:14px!important; width:100%!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-verification-visible-fields > div,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-verification-visible-fields label,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-verification-visible-fields input,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-verification-visible-fields select{
    display:block!important; visibility:visible!important; opacity:1!important;
    width:100%!important; max-width:100%!important; box-sizing:border-box!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-save,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-price-modal-cancel{
    display:inline-flex!important; visibility:visible!important; opacity:1!important;
    align-items:center!important; justify-content:center!important; min-height:40px!important;
}
@media(max-width:680px){
    .sjr-pw dialog#pw-material-modal[data-pw-modal][open] > .pw-modal-shell > footer[data-pw-modal-footer]{
        flex-wrap:wrap!important; padding:12px 14px!important;
    }
    .sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions{
        width:100%!important; flex-wrap:wrap!important;
    }
    .sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions > button{flex:1 1 0!important}
    .sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-close-group{width:100%!important;margin:0!important}
    .sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-close-group > button{width:100%!important}
}
/* END SJR_PROCUREMENT_RECOVERY_V2_FINAL */


/* SJR_PROCUREMENT_CLEAN_MODAL_LAYOUT_V2
   Final cascade cleanup: content-sized detail dialog, a true two-column action
   row in Update Harga, and no stale verification fields behind confirmation. */
.sjr-pw dialog#pw-material-modal[data-pw-modal][open]{
  width:min(1120px,calc(100vw - 32px))!important;
  height:auto!important;
  min-height:0!important;
  max-height:calc(100vh - 32px)!important;
  overflow:hidden!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] > .pw-modal-shell{
  width:100%!important;
  height:auto!important;
  min-height:0!important;
  max-height:calc(100vh - 32px)!important;
  overflow:hidden!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-modal-content{
  flex:0 1 auto!important;
  height:auto!important;
  min-height:0!important;
  max-height:calc(100vh - 176px)!important;
  overflow-y:auto!important;
  overflow-x:hidden!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-detail-layout,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-cut-size-section,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-material-cut-row,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-cut-size-title,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-cut-size-wrap{
  width:100%!important;
  max-width:none!important;
  box-sizing:border-box!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section:not(.pw-price-edit-open):not(.pw-approval-open){
  display:none!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section:not(.pw-price-edit-open) .pw-verification-visible-fields,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section:not(.pw-price-edit-open) .pw-save{
  display:none!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full{
  display:grid!important;
  grid-template-columns:minmax(0,1fr) minmax(0,1fr)!important;
  align-items:stretch!important;
  gap:12px!important;
  width:min(100%,480px)!important;
  max-width:480px!important;
  padding:24px!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full::before,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full::after,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-verification-visible-fields{
  grid-column:1 / -1!important;
  width:100%!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-verification-visible-fields{
  order:0!important;
  display:grid!important;
  grid-template-columns:minmax(0,1fr)!important;
  gap:12px!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-price-modal-cancel,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-save{
  order:1!important;
  display:inline-flex!important;
  align-self:stretch!important;
  justify-self:stretch!important;
  width:100%!important;
  min-width:0!important;
  min-height:42px!important;
  margin:0!important;
  padding:0 14px!important;
  box-sizing:border-box!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full::after{
  order:2!important;
  margin:0!important;
  align-self:center!important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-approval-open .pw-verification-visible-fields,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-approval-open .pw-save,
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-approval-open .pw-price-modal-cancel{
  display:none!important;
  visibility:hidden!important;
}
@media(max-width:600px){
  .sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full{
    grid-template-columns:minmax(0,1fr)!important;
    width:min(100%,440px)!important;
  }
  .sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-price-modal-cancel,
  .sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-save{
    grid-column:1!important;
  }
}
/* END SJR_PROCUREMENT_CLEAN_MODAL_LAYOUT_V2 */



/* SJR_PROCUREMENT_MODAL_VIEWPORT_AND_CONTENT_FIX_V3
   Fix the actual cause: the animated parent dialog had a transform, making
   position:fixed Update Harga behave like a child of the dialog and get clipped.
   Keep the entrance fade without transform, and size the detail dialog to content. */
@keyframes pw-detail-modal-fade-v3 {
  from { opacity: 0; }
  to   { opacity: 1; }
}
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] {
  display: flex !important;
  flex-direction: column !important;
  width: min(1120px, calc(100vw - 32px)) !important;
  height: fit-content !important;
  min-height: 0 !important;
  max-height: calc(100dvh - 32px) !important;
  margin: auto !important;
  padding: 0 !important;
  overflow: visible !important;
  transform: none !important;
  animation: pw-detail-modal-fade-v3 .22s ease both !important;
}
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell {
  display: flex !important;
  flex: 0 1 auto !important;
  flex-direction: column !important;
  width: 100% !important;
  height: fit-content !important;
  min-height: 0 !important;
  max-height: calc(100dvh - 32px) !important;
  overflow: visible !important;
  transform: none !important;
}
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > .pw-modal-header {
  flex: 0 0 auto !important;
}
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > .pw-modal-content {
  flex: 0 1 auto !important;
  height: auto !important;
  min-height: 0 !important;
  max-height: calc(100dvh - 230px) !important;
  overflow: auto !important;
}
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > footer[data-pw-modal-footer] {
  flex: 0 0 auto !important;
  min-height: 68px !important;
  margin: 0 !important;
}

/* The edit surface is viewport-level, not constrained by the detail dialog. */
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open {
  position: fixed !important;
  inset: 0 !important;
  z-index: 2147483000 !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  width: 100vw !important;
  height: 100dvh !important;
  max-width: none !important;
  margin: 0 !important;
  padding: 16px !important;
  overflow: auto !important;
  background: rgba(15, 23, 42, .60) !important;
  box-sizing: border-box !important;
  transform: none !important;
}
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full {
  display: flex !important;
  flex: 0 1 auto !important;
  flex-direction: column !important;
  gap: 14px !important;
  width: min(460px, calc(100vw - 32px)) !important;
  max-width: 460px !important;
  max-height: calc(100dvh - 32px) !important;
  margin: auto !important;
  padding: 22px !important;
  overflow: auto !important;
  border: 1px solid #dbe3ed !important;
  border-radius: 16px !important;
  background: #fff !important;
  box-shadow: 0 24px 70px rgba(15, 23, 42, .24) !important;
  box-sizing: border-box !important;
}
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-verification-visible-fields {
  display: grid !important;
  grid-template-columns: minmax(0, 1fr) !important;
  gap: 12px !important;
  width: 100% !important;
  order: 0 !important;
}
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-price-modal-cancel,
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-save {
  display: inline-flex !important;
  flex: 1 1 0 !important;
  align-self: stretch !important;
  justify-content: center !important;
  align-items: center !important;
  width: auto !important;
  min-width: 0 !important;
  min-height: 42px !important;
  margin: 0 !important;
  padding: 0 12px !important;
  box-sizing: border-box !important;
}
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-price-modal-cancel {
  order: 2 !important;
  border: 1px solid #d5deea !important;
  border-radius: 9px !important;
  background: #fff !important;
  color: #475569 !important;
}
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-save {
  order: 3 !important;
  border: 1px solid #2864db !important;
  border-radius: 9px !important;
  background: #2864db !important;
  color: #fff !important;
}
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full::after {
  order: 1 !important;
  margin: 0 !important;
}
@media (max-width: 560px) {
  .sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] {
    width: calc(100vw - 20px) !important;
    max-height: calc(100dvh - 20px) !important;
  }
  .sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell {
    max-height: calc(100dvh - 20px) !important;
  }
  .sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full {
    padding: 18px !important;
  }
}
/* END SJR_PROCUREMENT_MODAL_VIEWPORT_AND_CONTENT_FIX_V3 */

/* SJR_PROCUREMENT_MODAL_FINISHING_POLISH_V4
   Konsolidasikan bentuk dialog, tinggi mengikuti konten, footer seimbang,
   dan lepaskan clipping hanya saat editor harga tampil sebagai overlay. */

/* Dialog detail: radius benar-benar diterapkan pada elemen dialog terluar. */
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] {
  display: flex !important;
  flex-direction: column !important;
  width: min(1080px, calc(100vw - 48px)) !important;
  height: auto !important;
  min-height: 0 !important;
  max-height: calc(100dvh - 48px) !important;
  margin: auto !important;
  padding: 0 !important;
  border: 1px solid #dbe4ef !important;
  border-radius: 22px !important;
  overflow: hidden !important;
  background: #f4f7fb !important;
  box-shadow: 0 28px 90px rgba(15, 23, 42, .28) !important;
  transform: none !important;
  animation: pw-detail-modal-fade-v3 .22s ease both !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell {
  display: flex !important;
  flex: 0 1 auto !important;
  flex-direction: column !important;
  width: 100% !important;
  height: auto !important;
  min-height: 0 !important;
  max-height: calc(100dvh - 48px) !important;
  overflow: hidden !important;
  border-radius: inherit !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > .pw-modal-header {
  position: relative !important;
  flex: 0 0 auto !important;
  min-height: 82px !important;
  padding: 17px 24px !important;
  background: #fff !important;
  border-bottom: 1px solid #e5ebf2 !important;
  backdrop-filter: none !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > .pw-modal-header h2 {
  margin: 0 !important;
  color: #183153 !important;
  font-size: 18px !important;
  line-height: 1.25 !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > .pw-modal-header p {
  margin: 5px 0 0 !important;
  color: #64748b !important;
  font-size: 12px !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > .pw-modal-content {
  display: block !important;
  flex: 0 1 auto !important;
  height: auto !important;
  min-height: 0 !important;
  max-height: calc(100dvh - 190px) !important;
  padding: 16px 18px 18px !important;
  overflow-x: hidden !important;
  overflow-y: auto !important;
  background: #f4f7fb !important;
  scrollbar-gutter: stable !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-detail-layout {
  display: block !important;
  width: 100% !important;
  max-width: none !important;
  margin: 0 !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-material-info-section {
  width: 100% !important;
  max-width: none !important;
  min-width: 0 !important;
  margin: 0 !important;
  padding: 0 !important;
  border: 0 !important;
  background: transparent !important;
  box-shadow: none !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-cut-size-section {
  width: 100% !important;
  max-width: none !important;
  margin: 0 !important;
}

/* Tabel sebagai satu permukaan yang jelas, tidak bertumpuk dengan card kosong. */
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-cut-size-wrap {
  width: 100% !important;
  max-width: none !important;
  padding: 14px !important;
  border: 1px solid #dce5ef !important;
  border-radius: 15px !important;
  background: #fff !important;
  box-shadow: 0 5px 16px rgba(20, 43, 70, .045) !important;
  box-sizing: border-box !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-cut-size-title {
  margin: 0 0 10px !important;
  color: #1e3a5f !important;
  font-size: 13px !important;
  font-weight: 800 !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-cut-size-table {
  width: 100% !important;
  border-collapse: separate !important;
  border-spacing: 0 !important;
  border: 1px solid #e5eaf1 !important;
  border-radius: 11px !important;
  overflow: hidden !important;
  background: #fff !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-cut-size-table thead th {
  padding: 11px 12px !important;
  background: #f1f5f9 !important;
  color: #64748b !important;
  font-size: 10px !important;
  font-weight: 800 !important;
  letter-spacing: .045em !important;
  text-transform: uppercase !important;
  border-bottom: 1px solid #e2e8f0 !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-cut-size-table tbody td {
  padding: 10px 12px !important;
  border-bottom: 1px solid #edf1f5 !important;
  color: #334155 !important;
  font-size: 12px !important;
  background: #fff !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-cut-size-table tbody tr:nth-child(even):not(.pw-cut-size-total) td {
  background: #f8fafc !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-cut-size-table tbody tr:last-child td {
  border-bottom: 0 !important;
}

/* Footer menutup modal dengan rapi dan kedua tombol memiliki lebar identik. */
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > footer[data-pw-modal-footer] {
  display: flex !important;
  flex: 0 0 auto !important;
  align-items: center !important;
  justify-content: flex-start !important;
  gap: 12px !important;
  width: 100% !important;
  min-height: 72px !important;
  margin: 0 !important;
  padding: 12px 22px !important;
  border-top: 1px solid #e5ebf2 !important;
  border-radius: 0 0 22px 22px !important;
  background: #fff !important;
  box-shadow: none !important;
  box-sizing: border-box !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions {
  display: flex !important;
  flex: 0 1 auto !important;
  align-items: center !important;
  gap: 10px !important;
  width: auto !important;
  flex-wrap: nowrap !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions > button[data-pw-footer-approve],
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions > button[data-pw-footer-alternative] {
  display: inline-flex !important;
  flex: 0 0 184px !important;
  width: 184px !important;
  min-width: 184px !important;
  min-height: 44px !important;
  align-items: center !important;
  justify-content: center !important;
  gap: 8px !important;
  margin: 0 !important;
  padding: 0 14px !important;
  border-radius: 11px !important;
  box-shadow: none !important;
  font-size: 12px !important;
  font-weight: 800 !important;
  line-height: 1.2 !important;
  white-space: nowrap !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions > button[data-pw-footer-approve] {
  border: 1px solid #b7dfc7 !important;
  background: #f0faf4 !important;
  color: #17633b !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions > button[data-pw-footer-alternative] {
  border: 1px solid #efd5a9 !important;
  background: #fff8eb !important;
  color: #96500a !important;
}

/* Update Harga adalah overlay viewport. Lepas overflow clipping dari semua
   ancestor hanya selama overlay aktif, agar kartu tidak terpotong di kanan. */
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open]:has(.pw-verification-section.pw-price-edit-open) {
  overflow: visible !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open]:has(.pw-verification-section.pw-price-edit-open) > .pw-modal-shell,
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open]:has(.pw-verification-section.pw-price-edit-open) > .pw-modal-shell > .pw-modal-content {
  overflow: visible !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open {
  position: fixed !important;
  inset: 0 !important;
  z-index: 2147483000 !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  width: 100vw !important;
  height: 100dvh !important;
  max-width: none !important;
  margin: 0 !important;
  padding: 20px !important;
  overflow: auto !important;
  background: rgba(15, 23, 42, .60) !important;
  box-sizing: border-box !important;
  transform: none !important;
  animation: none !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full {
  display: flex !important;
  flex: 0 1 auto !important;
  flex-direction: column !important;
  gap: 14px !important;
  width: min(480px, calc(100vw - 40px)) !important;
  max-width: 480px !important;
  max-height: calc(100dvh - 40px) !important;
  margin: auto !important;
  padding: 24px !important;
  overflow: auto !important;
  border: 1px solid #dce5ef !important;
  border-radius: 18px !important;
  background: #fff !important;
  box-shadow: 0 28px 80px rgba(15, 23, 42, .28) !important;
  box-sizing: border-box !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-verification-visible-fields {
  display: grid !important;
  grid-template-columns: minmax(0, 1fr) !important;
  gap: 13px !important;
  width: 100% !important;
  margin: 0 !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-price-modal-cancel,
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-save {
  display: inline-flex !important;
  flex: 1 1 0 !important;
  align-self: stretch !important;
  justify-content: center !important;
  align-items: center !important;
  width: auto !important;
  min-width: 0 !important;
  min-height: 42px !important;
  margin: 0 !important;
  padding: 0 14px !important;
  box-sizing: border-box !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-price-modal-cancel {
  order: 3 !important;
  border: 1px solid #d5deea !important;
  border-radius: 10px !important;
  background: #fff !important;
  color: #475569 !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-save {
  order: 4 !important;
  border: 1px solid #2864db !important;
  border-radius: 10px !important;
  background: #2864db !important;
  color: #fff !important;
}

@media (max-width: 640px) {
  .sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] {
    width: calc(100vw - 20px) !important;
    max-height: calc(100dvh - 20px) !important;
    border-radius: 16px !important;
  }
  .sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell {
    max-height: calc(100dvh - 20px) !important;
  }
  .sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > .pw-modal-content {
    max-height: calc(100dvh - 150px) !important;
    padding: 12px !important;
  }
  .sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > footer[data-pw-modal-footer] {
    padding: 10px 12px !important;
  }
  .sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions {
    width: 100% !important;
  }
  .sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions > button[data-pw-footer-approve],
  .sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions > button[data-pw-footer-alternative] {
    flex: 1 1 0 !important;
    width: 50% !important;
    min-width: 0 !important;
    white-space: normal !important;
  }
}
/* END SJR_PROCUREMENT_MODAL_FINISHING_POLISH_V4 */

/* SJR_PROCUREMENT_MODAL_SCOPE_AND_HEIGHT_FIX_V5
   Dialog dipasang di luar wrapper .sjr-pw. Selector harus langsung menarget
   dialog berdasarkan ID agar aturan layout benar-benar diterapkan. */

/* Tinggi dialog mengikuti total tinggi header + konten + footer.
   Tidak ada flex-grow yang mengisi ruang kosong di bawah footer. */
dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] {
  display: flex !important;
  flex-direction: column !important;
  box-sizing: border-box !important;
  width: min(1000px, calc(100vw - 40px)) !important;
  height: fit-content !important;
  min-height: 0 !important;
  max-height: calc(100dvh - 40px) !important;
  margin: auto !important;
  padding: 0 !important;
  overflow: hidden !important;
  border: 1px solid #dbe4ef !important;
  border-radius: 20px !important;
  background: #f4f7fb !important;
  box-shadow: 0 24px 72px rgba(15, 23, 42, .24) !important;
}

dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell {
  display: flex !important;
  flex: 0 1 auto !important;
  flex-direction: column !important;
  box-sizing: border-box !important;
  width: 100% !important;
  height: auto !important;
  min-height: 0 !important;
  max-height: calc(100dvh - 40px) !important;
  overflow: hidden !important;
  border-radius: inherit !important;
}

dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > .pw-modal-header {
  display: flex !important;
  flex: 0 0 auto !important;
  align-items: center !important;
  justify-content: space-between !important;
  min-height: 80px !important;
  padding: 16px 22px !important;
  box-sizing: border-box !important;
  background: #fff !important;
  border-bottom: 1px solid #e5ebf2 !important;
}

dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > .pw-modal-content {
  display: block !important;
  flex: 0 1 auto !important;
  height: auto !important;
  min-height: 0 !important;
  max-height: calc(100dvh - 180px) !important;
  padding: 14px 16px 16px !important;
  box-sizing: border-box !important;
  overflow-x: hidden !important;
  overflow-y: auto !important;
  background: #f4f7fb !important;
  scrollbar-gutter: stable !important;
}

/* Pastikan wrapper konten tidak mewarisi tinggi minimum dari layout lama. */
dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-detail-layout,
dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-material-info-section,
dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-cut-size-section {
  height: auto !important;
  min-height: 0 !important;
  align-self: start !important;
}

dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-detail-layout {
  display: block !important;
  width: 100% !important;
  max-width: none !important;
  margin: 0 !important;
}

dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-material-info-section {
  display: block !important;
  width: 100% !important;
  max-width: none !important;
  margin: 0 0 12px !important;
  padding: 0 !important;
  border: 0 !important;
  background: transparent !important;
  box-shadow: none !important;
}

dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-cut-size-section {
  display: block !important;
  width: 100% !important;
  max-width: none !important;
  margin: 0 !important;
  padding: 0 !important;
  border: 0 !important;
  background: transparent !important;
  box-shadow: none !important;
}

/* Satu card tabel yang rapi; judul berada di dalam card, bukan menempel
   pada garis border atas. */
dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-cut-size-wrap {
  display: block !important;
  width: 100% !important;
  max-width: none !important;
  margin: 0 !important;
  padding: 14px !important;
  box-sizing: border-box !important;
  border: 1px solid #dce5ef !important;
  border-radius: 14px !important;
  background: #fff !important;
  box-shadow: 0 4px 14px rgba(20, 43, 70, .04) !important;
}

dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-cut-size-title {
  display: block !important;
  margin: 0 0 11px !important;
  padding: 0 !important;
  color: #1e3a5f !important;
  font-size: 13px !important;
  font-weight: 800 !important;
  line-height: 1.4 !important;
}

dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-cut-size-table {
  width: 100% !important;
  margin: 0 !important;
  border-collapse: separate !important;
  border-spacing: 0 !important;
  border: 1px solid #e5eaf1 !important;
  border-radius: 10px !important;
  overflow: hidden !important;
  background: #fff !important;
}

dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-cut-size-table thead th {
  padding: 10px 12px !important;
  background: #f1f5f9 !important;
  color: #64748b !important;
  font-size: 10px !important;
  font-weight: 800 !important;
  letter-spacing: .04em !important;
  text-transform: uppercase !important;
  border-bottom: 1px solid #e2e8f0 !important;
}

dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-cut-size-table tbody td {
  padding: 10px 12px !important;
  color: #334155 !important;
  font-size: 12px !important;
  border-bottom: 1px solid #edf1f5 !important;
}

dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-cut-size-table tbody tr:nth-child(even):not(.pw-cut-size-total) td {
  background: #f8fafc !important;
}

/* Footer hanya setinggi tombol, tidak mendorong tinggi modal. */
dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > footer[data-pw-modal-footer] {
  display: flex !important;
  flex: 0 0 auto !important;
  align-items: center !important;
  justify-content: flex-start !important;
  width: 100% !important;
  min-height: 68px !important;
  height: auto !important;
  margin: 0 !important;
  padding: 11px 20px !important;
  box-sizing: border-box !important;
  border-top: 1px solid #e5ebf2 !important;
  border-radius: 0 0 20px 20px !important;
  background: #fff !important;
}

dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions {
  display: flex !important;
  flex: 0 1 auto !important;
  align-items: center !important;
  gap: 10px !important;
  width: auto !important;
  flex-wrap: nowrap !important;
}

dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions > button[data-pw-footer-approve],
dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions > button[data-pw-footer-alternative] {
  display: inline-flex !important;
  flex: 0 0 176px !important;
  width: 176px !important;
  min-width: 176px !important;
  min-height: 42px !important;
  height: 42px !important;
  align-items: center !important;
  justify-content: center !important;
  gap: 8px !important;
  margin: 0 !important;
  padding: 0 12px !important;
  box-sizing: border-box !important;
  border-radius: 10px !important;
  font-size: 12px !important;
  font-weight: 800 !important;
  line-height: 1.2 !important;
  white-space: nowrap !important;
}

/* Update Harga tampil di tengah viewport dan tidak terpotong modal induk. */
dialog#pw-material-modal.pw-material-modal[data-pw-modal][open]:has(.pw-verification-section.pw-price-edit-open) {
  overflow: visible !important;
}

dialog#pw-material-modal.pw-material-modal[data-pw-modal][open]:has(.pw-verification-section.pw-price-edit-open) > .pw-modal-shell,
dialog#pw-material-modal.pw-material-modal[data-pw-modal][open]:has(.pw-verification-section.pw-price-edit-open) > .pw-modal-shell > .pw-modal-content {
  overflow: visible !important;
}

dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open {
  position: fixed !important;
  inset: 0 !important;
  z-index: 2147483000 !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  width: 100vw !important;
  height: 100dvh !important;
  max-width: none !important;
  margin: 0 !important;
  padding: 20px !important;
  overflow: auto !important;
  background: rgba(15, 23, 42, .60) !important;
  box-sizing: border-box !important;
  transform: none !important;
}

dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full {
  display: flex !important;
  flex: 0 1 auto !important;
  flex-direction: column !important;
  gap: 13px !important;
  width: min(460px, calc(100vw - 40px)) !important;
  max-width: 460px !important;
  max-height: calc(100dvh - 40px) !important;
  height: auto !important;
  margin: auto !important;
  padding: 22px !important;
  overflow: auto !important;
  box-sizing: border-box !important;
  border: 1px solid #dce5ef !important;
  border-radius: 16px !important;
  background: #fff !important;
  box-shadow: 0 24px 72px rgba(15, 23, 42, .28) !important;
}

dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-verification-visible-fields {
  display: grid !important;
  grid-template-columns: minmax(0, 1fr) !important;
  gap: 12px !important;
  width: 100% !important;
  margin: 0 !important;
}

dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-price-modal-cancel,
dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-save {
  display: inline-flex !important;
  flex: 1 1 0 !important;
  align-self: stretch !important;
  align-items: center !important;
  justify-content: center !important;
  min-width: 0 !important;
  min-height: 42px !important;
  margin: 0 !important;
  box-sizing: border-box !important;
}

dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-price-modal-cancel {
  order: 3 !important;
}

dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-verification-section.pw-price-edit-open > form.pw-verification-full > .pw-save {
  order: 4 !important;
}

@media (max-width: 640px) {
  dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] {
    width: calc(100vw - 20px) !important;
    max-height: calc(100dvh - 20px) !important;
    border-radius: 16px !important;
  }
  dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell {
    max-height: calc(100dvh - 20px) !important;
  }
  dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > .pw-modal-content {
    max-height: calc(100dvh - 150px) !important;
    padding: 12px !important;
  }
  dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > footer[data-pw-modal-footer] {
    padding: 10px 12px !important;
  }
  dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions {
    width: 100% !important;
  }
  dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions > button[data-pw-footer-approve],
  dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] .pw-modal-footer-actions > button[data-pw-footer-alternative] {
    flex: 1 1 0 !important;
    width: 50% !important;
    min-width: 0 !important;
    white-space: normal !important;
  }
}
/* END SJR_PROCUREMENT_MODAL_SCOPE_AND_HEIGHT_FIX_V5 */

/* SJR_PROCUREMENT_MODAL_INTRINSIC_HEIGHT_FIX_V6
   Override selector lama yang lebih spesifik (.sjr-pw dialog[data-pw-modal] ...).
   Shell tidak boleh tumbuh memenuhi tinggi viewport; ukurannya mengikuti isi. */

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] {
  display: flex !important;
  flex-direction: column !important;
  align-items: stretch !important;
  justify-content: flex-start !important;
  box-sizing: border-box !important;
  width: min(1000px, calc(100vw - 40px)) !important;
  height: auto !important;
  min-height: 0 !important;
  max-height: calc(100dvh - 40px) !important;
  margin: auto !important;
  padding: 0 !important;
  overflow: hidden !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell {
  display: flex !important;
  flex: 0 0 auto !important;
  flex-direction: column !important;
  align-self: stretch !important;
  width: 100% !important;
  height: auto !important;
  min-height: 0 !important;
  max-height: calc(100dvh - 40px) !important;
  margin: 0 !important;
  overflow: hidden !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > .pw-modal-header {
  flex: 0 0 auto !important;
  height: auto !important;
  min-height: 76px !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > .pw-modal-content {
  display: block !important;
  flex: 0 1 auto !important;
  height: auto !important;
  min-height: 0 !important;
  max-height: calc(100dvh - 190px) !important;
  overflow-x: hidden !important;
  overflow-y: auto !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > footer[data-pw-modal-footer] {
  display: flex !important;
  flex: 0 0 auto !important;
  height: auto !important;
  min-height: 66px !important;
  margin: 0 !important;
}

@media (max-width: 640px) {
  .sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] {
    width: calc(100vw - 20px) !important;
    max-height: calc(100dvh - 20px) !important;
  }
  .sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell {
    max-height: calc(100dvh - 20px) !important;
  }
  .sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > .pw-modal-content {
    max-height: calc(100dvh - 150px) !important;
  }
}
/* END SJR_PROCUREMENT_MODAL_INTRINSIC_HEIGHT_FIX_V6 */






/* SJR_PROCUREMENT_MODAL_INTRINSIC_HEIGHT_FIX_V7_BLOCK_LAYOUT
   Final override: the native dialog itself must not be a flex container.
   Keep the shell content-sized; only the content region may scroll. */
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] {
    display: block !important;
    box-sizing: border-box !important;
    width: min(1000px, calc(100vw - 40px)) !important;
    height: fit-content !important;
    min-height: 0 !important;
    max-height: calc(100dvh - 40px) !important;
    margin: auto !important;
    padding: 0 !important;
    overflow: hidden !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell {
    display: flex !important;
    flex: none !important;
    flex-direction: column !important;
    align-items: stretch !important;
    width: 100% !important;
    height: fit-content !important;
    min-height: 0 !important;
    max-height: calc(100dvh - 40px) !important;
    margin: 0 !important;
    overflow: hidden !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > .pw-modal-header,
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > footer[data-pw-modal-footer] {
    flex: 0 0 auto !important;
}

.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > .pw-modal-content {
    display: block !important;
    flex: 0 1 auto !important;
    height: auto !important;
    min-height: 0 !important;
    max-height: calc(100dvh - 210px) !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
}

@media (max-width: 640px) {
    .sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] {
        width: calc(100vw - 20px) !important;
        max-height: calc(100dvh - 20px) !important;
    }
    .sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell {
        max-height: calc(100dvh - 20px) !important;
    }
    .sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open] > .pw-modal-shell > .pw-modal-content {
        max-height: calc(100dvh - 170px) !important;
    }
}
/* END SJR_PROCUREMENT_MODAL_INTRINSIC_HEIGHT_FIX_V7_BLOCK_LAYOUT */

</style>

<dialog id="pw-material-modal"
  class="pw-material-modal"
  data-pw-modal
  aria-labelledby="pw-modal-title">

  <div class="pw-modal-shell">
    <header class="pw-modal-header">
      <div class="pw-alt-header-identity">
        <span class="pw-alt-header-icon" aria-hidden="true"><i class="bi bi-layers"></i></span>
        <div>
          <h2 id="pw-modal-title">Detail Material</h2>
          <p style="display:flex;align-items:center;flex-wrap:wrap;gap:4px 8px;">
            <span>Informasi Production dan verifikasi Procurement.</span>
            <span data-pw-header-status hidden style="padding:0 6px;border-radius:6px;background:#dcfce7;color:#166534;font-size:inherit;line-height:inherit;font-weight:700;"></span>
          </p>
        </div>
      </div>
      <button type="button" data-pw-modal-close
        class="pw-modal-close"
        aria-label="Tutup detail">
        <i class="bi bi-x-lg"></i>
      </button>
    </header>

    <div class="pw-modal-content" data-pw-modal-content>
@php
$pwRow = 0;
@endphp
@foreach($pwItems as $pi)
@foreach($pi['materials']??[] as $m)
@php
$r=$m['procurement_reference']??[]; $pwRow++; $pv=$verifications->get($pwRow); $alternative=$alternativeProposals->get($pwRow); $canEditVerification = $record->state === 'PENDING_PROCUREMENT' && !$sentItems->has($pi['item_id']);
$livePrice = ($livePricesByRow ?? [])[$pwRow] ?? null;
if ($livePrice) {
    $r['unit_price'] = (float) $livePrice->amount;
    $r['effective_from'] = $livePrice->effective_from->toDateString();
}
 $canVerify=is_numeric($r['purchase_quantity']??null)&&$r['purchase_quantity']>0&&!empty($r['unit']);
@endphp
<div id="pw-material-{{ $pwRow }}" data-pw-material="{{ $pwRow }}"
    data-pw-verification-status="{{ $pv ? ($pv->availability === 'unavailable' ? 'Tidak tersedia' : 'Terverifikasi') : '' }}"
    @if($canEditVerification && $alternative?->status !== 'APPROVED') data-pw-can-propose @endif @if(($m['source_type'] ?? '') === 'new_material_request') data-pw-new-material @endif hidden>
<div class="pw-detail-layout">
<section class="pw-material-info-section">

@php
    $isNewMaterialRequest = ($m['source_type'] ?? '') === 'new_material_request';
    $materialSpec = trim((string) ($m['spec'] ?? ''));
    preg_match_all('~https?://[^\s<>"\']+~i', $materialSpec, $urlMatches);
    $marketplaceLinks = collect($urlMatches[0] ?? [])
        ->map(fn($url) => rtrim($url, '.,;)]}'))
        ->filter(fn($url) => filter_var($url, FILTER_VALIDATE_URL))
        ->unique()
        ->values();
    $materialSpecDisplay = trim(preg_replace('~https?://\\S+~i', '', $materialSpec));
    $pwMaterialIndex = $loop->index;
    $materialCode = trim((string) ($m['material_code'] ?? $m['code'] ?? 'MM-05'));
@endphp

{{-- Baris pertama: identitas material dan ringkasan kebutuhan --}}
@if(!$isNewMaterialRequest)
<div class="pw-material-hero-top">
    <div class="pw-material-identity">
        <span class="pw-material-icon" aria-hidden="true"><i class="bi bi-layers"></i></span>
        <div class="pw-material-identity-copy">
            <h2>{{ $m['name'] }}</h2>
            @if($materialCode !== '')
                <span class="pw-material-code">{{ $materialCode }}</span>
            @endif
        </div>
    </div>

    @php
        $supplierCollection = collect($suppliers ?? []);
        $contactSupplier = $pv
            ? $supplierCollection->firstWhere('id', $pv->supplier_id)
            : $supplierCollection->firstWhere('name', $r['supplier'] ?? null);
        $contactPhone = trim((string)($contactSupplier->phone ?? ''));
        $waDigits = preg_replace('/\\D+/', '', $contactPhone);
        if (str_starts_with($waDigits, '0')) $waDigits = '62'.substr($waDigits, 1);
    @endphp

    <div class="pw-material-info-panel pw-material-supplier-panel">
        <small class="pw-material-panel-label"><i class="bi bi-shop" aria-hidden="true"></i> Supplier Referensi</small>
        <strong class="pw-material-supplier-name">{{ $r['supplier'] ?? 'Belum tersedia' }}</strong>
        <div class="pw-supplier-inline" aria-label="Kontak supplier referensi">
            @if($contactPhone !== '')
                <a class="pw-icon-action" href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener noreferrer" title="Hubungi supplier melalui WhatsApp" aria-label="WhatsApp supplier"><i class="bi bi-whatsapp" aria-hidden="true"></i></a>
                <a class="pw-icon-action" href="tel:{{ preg_replace('/[^0-9+]/', '', $contactPhone) }}" title="Hubungi supplier melalui telepon" aria-label="Telepon supplier"><i class="bi bi-telephone" aria-hidden="true"></i></a>
            @else
                <span class="pw-icon-action is-disabled" title="Nomor WhatsApp tidak tersedia" aria-label="Nomor WhatsApp tidak tersedia"><i class="bi bi-whatsapp" aria-hidden="true"></i></span>
                <span class="pw-icon-action is-disabled" title="Nomor telepon tidak tersedia" aria-label="Nomor telepon tidak tersedia"><i class="bi bi-telephone" aria-hidden="true"></i></span>
            @endif
        </div>
    </div>

    <div class="pw-material-info-panel pw-material-price-panel">
        <div class="pw-price-label-row">
        <small class="pw-material-panel-label"><i class="bi bi-tag" aria-hidden="true"></i> Harga Referensi / Satuan</small>
        @if($canEditVerification && $canVerify && !$pv)
        <button type="button" class="pw-price-update-icon" data-pw-update-price="{{ $pwRow }}" title="Update harga" aria-label="Update harga referensi">
            <i class="bi bi-pencil" aria-hidden="true"></i>
        </button>
        @endif
    </div>
        <div class="pw-price-line" data-pw-price-summary="{{ $pwRow }}" data-pw-original-price="{{ isset($r['unit_price']) ? (float)$r['unit_price'] : '' }}">
            <strong class="pw-price-original" data-pw-original-display>{{ isset($r['unit_price']) ? 'Rp '.number_format($r['unit_price'],0,',','.') : 'Belum tersedia' }}</strong>
            <span class="pw-price-indicator {{ isset($pv->unit_price) && isset($r['unit_price']) && (float)$pv->unit_price > (float)$r['unit_price'] ? 'up' : ((isset($pv->unit_price) && isset($r['unit_price']) && (float)$pv->unit_price < (float)$r['unit_price']) ? 'down' : '') }}" data-pw-price-indicator>
                @if(isset($pv->unit_price) && isset($r['unit_price']) && (float)$r['unit_price'] > 0 && (float)$pv->unit_price != (float)$r['unit_price'])
                    @php
                        $pwPriceChangeDiff = (float)$pv->unit_price - (float)$r['unit_price'];
                        $pwPriceChangeUp = $pwPriceChangeDiff > 0;
                        $pwPriceChangePercent = abs($pwPriceChangeDiff/(float)$r['unit_price']*100);
                    @endphp
                    <i class="bi bi-arrow-right"></i>
                    <strong>Rp {{ number_format($pv->unit_price,0,',','.') }}</strong>
                    <i class="bi {{ $pwPriceChangeUp ? 'bi-caret-up-fill' : 'bi-caret-down-fill' }}"></i>
                    <span class="pw-price-percent">{{ number_format($pwPriceChangePercent,2,',','.').'%' }}</span>
                @endif
            </span>
        </div>
        <small class="pw-material-price-date">{{ $r['effective_from'] ?? '' }}</small>
    </div>
</div>
@endif

{{-- Baris kedua: spesifikasi material, total kebutuhan Production, dan kebutuhan pembelian --}}
<div class="pw-material-hero-bottom {{ $isNewMaterialRequest ? 'is-new-request' : '' }}">
    <div class="pw-material-info-panel pw-material-spec-panel">
        @if($isNewMaterialRequest)
            <div class="pw-material-panel-heading">
                <div class="pw-alt-header-identity">
                    <span class="pw-alt-header-icon" aria-hidden="true"><i class="bi bi-box-seam"></i></span>
                    <div><small>Permintaan Material Baru</small><h3>{{ $m['name'] }}</h3></div>
                </div>
                <span class="pw-material-request-badge">Belum terdaftar di Material Master</span>
            </div>
            <small class="pw-material-panel-label">Spesifikasi dan referensi Production</small>
            <p class="pw-material-spec-text">{{ $materialSpecDisplay ?: 'Belum ada spesifikasi tambahan.' }}</p>

            @if($marketplaceLinks->isNotEmpty())
                <div class="pw-material-reference-links">
                    @foreach($marketplaceLinks as $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-box-arrow-up-right"></i>
                            {{ parse_url($url, PHP_URL_HOST) ?: 'Buka referensi produk '.$loop->iteration }}
                        </a>
                    @endforeach
                </div>
            @endif

            @if(!empty($m['attachments']))
                <div class="pw-material-attachments">
                    <h4><i class="bi bi-paperclip" aria-hidden="true"></i> Lampiran Production</h4>
                    @foreach($m['attachments'] as $attachmentIndex => $attachment)
                        <a class="pw-request-attachment" href="{{ route('sjr.production.multi.material.attachment', [$record->job_number, $pi['item_id'], $pwMaterialIndex, $attachmentIndex]) }}">
                            <span class="pw-request-attachment-icon" aria-hidden="true"><i class="bi bi-file-earmark"></i></span>
                            <span class="pw-request-attachment-meta">
                                <span class="pw-request-attachment-name">{{ $attachment['original_name'] ?? 'Lampiran' }}</span>
                                @if(isset($attachment['size']))
                                    <small>{{ number_format($attachment['size']/1048576, 2) }} MB</small>
                                @endif
                            </span>
                            <span class="pw-request-attachment-action"><i class="bi bi-download" aria-hidden="true"></i> Unduh</span>
                        </a>
                    @endforeach
                </div>
            @endif
        @else
            <small class="pw-material-panel-label"><i class="bi bi-file-earmark-text" aria-hidden="true"></i> Spesifikasi Material</small>
            <strong class="pw-material-spec-title">{{ $materialCode !== '' ? $materialCode : $m['name'] }}</strong>
            <p class="pw-material-spec-text">{{ $materialSpec ?: 'Tidak ada spesifikasi tambahan.' }}</p>
        @endif
    </div>

    @if(!$isNewMaterialRequest)
    <div class="pw-material-metric pw-material-total-metric">
        <span class="pw-material-metric-icon" aria-hidden="true"><i class="bi bi-boxes"></i></span>
        <div><small>Total Kebutuhan Production</small><strong>{{ $m['quantity'] ?? '—' }} {{ empty($m['cut_sizes']) ? ($m['unit'] ?? '') : 'pcs' }}</strong></div>
    </div>

    <div class="pw-material-metric pw-material-purchase-metric">
        <span class="pw-material-metric-icon" aria-hidden="true"><i class="bi bi-cart3"></i></span>
        <div><small>Kebutuhan Pembelian</small><strong>{{ $r['purchase_quantity'] ?? 'Belum dihitung' }} {{ $r['unit'] ?? '' }}</strong></div>
    </div>
    @endif
</div>

<div class="pw-card1-row3">
<section class="pw-cut-size-section">
{{-- Baris ketiga: tabel ukuran kebutuhan Production, tetap di dalam Card 1 --}}
@if(!empty($m['cut_sizes']))
<div class="pw-material-cut-row">
    <h2 class="pw-cut-size-title">Ukuran kebutuhan Production</h2>
    <div class="pw-scroll pw-cut-size-wrap">
        @php
            $pwCuts = is_array($m['cut_sizes'] ?? null) ? $m['cut_sizes'] : [];
            $pwRef = $m['procurement_reference'] ?? [];
            $pwRate = $pv ? $pv->unit_price : ($r['unit_price'] ?? null);
            $pwRateUnit = $pv ? $pv->purchase_unit : ($r['unit'] ?? null);
            $pwUsesApprovedOffer = $alternative?->status === 'APPROVED';
            if ($pwUsesApprovedOffer) {
                $pwRate = $alternative->alternative_unit_price;
                $pwRateUnit = trim((string) $alternative->alternative_unit) ?: ($pwRef['unit'] ?? null);
                $pwConsumed = \App\Services\SjrProjectEstimate::alternativeConsumedCost($m, $alternative);
            } else {
                $pwConsumed = $pv?->availability === 'unavailable' ? null
                : \App\Services\SjrProjectEstimate::consumedCostAtRate($pwRef, $pwRate, $pwRateUnit);
            }
            $pwCategory = $m['category'] ?? '';
            $pwIsBar = preg_match('/\\bbatang\\b/i', (string) ($m['mm05_snapshot']['unit_label'] ?? $m['mm05_snapshot']['unit'] ?? ''))
                || strtolower((string) ($m['mm05_snapshot']['unit'] ?? '')) === 'btg';
            $pwWeights = [];
            $pwWeightTotal = 0.0;
            foreach ($pwCuts as $pwCut) {
                $pwLength = (float) ($pwCut['length_cm'] ?? 0);
                $pwWidth = (float) ($pwCut['width_cm'] ?? 0);
                $pwQty = (float) ($pwCut['quantity'] ?? 0);
                $pwWeight = ($pwCategory === 'sheet' && !$pwIsBar)
                    ? ($pwLength * $pwWidth * $pwQty)
                    : ($pwLength * $pwQty);
                $pwWeights[] = $pwWeight;
                if ($pwWeight > 0) $pwWeightTotal += $pwWeight;
            }
            $pwCutTotal = 0.0;
            $pwCutRows = [];
            foreach ($pwCuts as $pwIndex => $pwCut) {
                $pwQty = (float) ($pwCut['quantity'] ?? 0);
                $pwWeight = $pwWeights[$pwIndex] ?? 0;
                $pwLineTotal = ($pwConsumed !== null && $pwWeightTotal > 0 && $pwWeight > 0)
                    ? ($pwConsumed * $pwWeight / $pwWeightTotal)
                    : null;
                $pwUnitPrice = ($pwLineTotal !== null && $pwQty > 0) ? ($pwLineTotal / $pwQty) : null;
                if ($pwLineTotal !== null) $pwCutTotal += $pwLineTotal;
                $pwCutRows[] = ['cut' => $pwCut, 'unit_price' => $pwUnitPrice, 'line_total' => $pwLineTotal];
            }
            $pwMoney = fn ($value) => $value === null ? '—' : 'Rp ' . number_format($value, 0, ',', '.');
        @endphp
        <table class="pw-cut-size-table">
            <thead><tr><th>No.</th><th>Ukuran (cm)</th><th>Jumlah</th><th>Harga / pcs</th><th>Total Harga</th></tr></thead>
            <tbody>
                @foreach($pwCutRows as $pwIndex => $pwRowData)
                    @php $c = $pwRowData['cut']; @endphp
                    <tr>
                        <td>{{ $pwIndex + 1 }}</td>
                        <td>{{ $c['length_cm']??'' }}{{ isset($c['width_cm'])?' × '.$c['width_cm']:'' }}</td>
                        <td>{{ $c['quantity'] ?? '—' }} pcs</td>
                        <td>{{ $pwMoney($pwRowData['unit_price']) }}</td>
                        <td>{{ $pwMoney($pwRowData['line_total']) }}</td>
                    </tr>
                @endforeach
                <tr class="pw-cut-size-total">
                    <td colspan="4"><strong>Total Nilai Material Terpakai</strong></td>
                    <td><strong>{{ $pwConsumed !== null && $pwWeightTotal > 0 ? $pwMoney($pwCutTotal) : 'Belum tersedia' }}</strong></td>
                </tr>
            </tbody>
        </table>
        <small class="pw-cut-size-note">@if($pwConsumed !== null)
            Biaya potongan memakai ukuran Production dan {{ $pwUsesApprovedOffer ? 'tarif usulan yang disetujui' : ($pv ? 'tarif terverifikasi' : 'tarif referensi') }} {{ $pwMoney($pwRate) }} / {{ $pwRateUnit }}.
        @else
            Biaya potongan belum tersedia. Periksa tarif dan satuan pembelian.
        @endif</small>
    </div>
</div>
@endif
@if($alternative)
    @php
        $proposalMoney = static fn ($amount) => $amount === null ? 'Belum diisi'
            : 'Rp '.rtrim(rtrim(number_format((float) $amount, 4, ',', '.'), '0'), ',');
        $proposalUnit = trim((string) ($alternative->alternative_unit ?? ''));
        $currentUnit = trim((string) ($pv->purchase_unit ?? $r['unit'] ?? ''));
        $currentPrice = $pv->unit_price ?? $r['unit_price'] ?? null;
        $difference = $currentPrice !== null && $alternative->alternative_unit_price !== null
            && $proposalUnit !== '' && mb_strtolower($proposalUnit) === mb_strtolower($currentUnit)
            ? round((float) $alternative->alternative_unit_price - (float) $currentPrice, 4)
            : null;
    @endphp
    <section class="pw-material-proposal {{ $isNewMaterialRequest ? 'pw-submitted-offer' : '' }}" aria-labelledby="pw-proposal-{{ $pwRow }}">
        <div class="pw-material-proposal-heading">
            <div>
                <h3 id="pw-proposal-{{ $pwRow }}">
                    <i class="bi {{ $isNewMaterialRequest ? 'bi-receipt' : 'bi-arrow-left-right' }}" aria-hidden="true"></i>
                    {{ $isNewMaterialRequest ? 'Penawaran Material Baru' : 'Usulan Material Alternatif' }}
                </h3>
                <span class="pw-material-proposal-status" data-status="{{ strtolower($alternative->status) }}">{{ match ($alternative->status) {
                    'PENDING' => $materialStatus($m, $pv, $alternative, false)[0],
                    'APPROVED' => 'Disetujui Production',
                    'REJECTED' => 'Ditolak Production',
                    default => $alternative->status,
                } }}</span>
            </div>
            <div class="pw-material-proposal-price">
                <span>Harga satuan usulan</span>
                <strong>{{ $proposalMoney($alternative->alternative_unit_price) }}</strong>
                @if($proposalUnit !== '')
                    <small>/ {{ $proposalUnit }}</small>
                @elseif($alternative->alternative_unit_price !== null)
                    <small>Satuan belum tercatat</small>
                @endif
                @if($difference !== null)
                    <small>{{ $difference === 0.0 ? 'Sama dengan' : $proposalMoney(abs($difference)).($difference < 0 ? ' di bawah' : ' di atas') }}
                        harga {{ isset($pv->unit_price) ? 'verifikasi' : 'referensi' }}</small>
                @endif
            </div>
        </div>
        <dl class="pw-material-proposal-main">
            <div>
                <dt>Material &amp; spesifikasi</dt>
                <dd><strong>{{ $alternative->alternative_name }}</strong>
                    @if(!empty($alternative->alternative_spec))<span>{{ $alternative->alternative_spec }}</span>@endif
                </dd>
            </div>
            <div>
                <dt>Supplier</dt>
                <dd><strong>{{ $alternative->alternative_supplier_name ?: 'Belum ditentukan' }}</strong>
                    @if(!empty($alternative->alternative_supplier_contact) || !empty($alternative->alternative_supplier_address))
                        @if($isNewMaterialRequest)
                            @if(!empty($alternative->alternative_supplier_contact))
                                <span><i class="bi bi-telephone" aria-hidden="true"></i> {{ $alternative->alternative_supplier_contact }}</span>
                            @endif
                            @if(!empty($alternative->alternative_supplier_address))
                                <span><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ $alternative->alternative_supplier_address }}</span>
                            @endif
                        @else
                            <span>{{ $alternative->alternative_supplier_contact ?? '' }}@if(!empty($alternative->alternative_supplier_contact) && !empty($alternative->alternative_supplier_address)) · @endif{{ $alternative->alternative_supplier_address ?? '' }}</span>
                        @endif
                    @endif
                </dd>
            </div>
        </dl>
        <div class="pw-material-proposal-foot">
            @if(trim((string) $alternative->reason) !== '')
                <div><strong>{{ $isNewMaterialRequest ? 'Catatan' : 'Alasan pengajuan' }}</strong> {{ $alternative->reason }}</div>
            @endif
            @if($alternative->proposed_at)
                <time>{{ \Illuminate\Support\Carbon::parse($alternative->proposed_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</time>
            @endif
            @if(!empty($alternative->decision_reason))
                <div class="pw-material-proposal-decision"><strong>Catatan Production</strong> {{ $alternative->decision_reason }}</div>
            @endif
            @if($alternative->status === 'PENDING')
                <div class="pw-material-proposal-decision">Material pilihan Production tetap berlaku selama usulan ditinjau.</div>
            @endif
        </div>
    </section>
@endif
</section>

<section class="pw-verification-section">
@if($canEditVerification && $canVerify)
<form class="pw-form pw-verification-full" data-pw-editor-title="{{ $pv ? 'Revisi Verifikasi' : 'Update Harga Material' }}" method="POST" action="{{ route('sjr.procurement.verification.save',['finalization'=>$record->id,'row'=>$pwRow]) }}">
@csrf
<input type="hidden" name="material_row" value="{{ $pwRow }}">
<h2>Verifikasi Procurement</h2>
<div class="pw-verification-actions" data-pw-verification-actions>
    @unless($pv)
    <button type="button" class="pw-decision-button pw-decision-approve" data-pw-approve="{{ $pwRow }}">
        <i class="bi bi-check-circle" aria-hidden="true"></i><span>Setujui</span>
    </button>
    @endunless
    <button type="button" class="pw-decision-button pw-decision-alternative" data-pw-open-alternative="{{ $pwRow }}">
        <i class="bi bi-arrow-left-right" aria-hidden="true"></i><span>Material Alternatif</span>
    </button>
</div>
<div class="pw-approval-confirm" data-pw-approval-confirm hidden>
    <strong>Konfirmasi persetujuan material</strong>
    <p>Pastikan data berikut sesuai sebelum menyimpan verifikasi.</p>
    <dl>
        <div><dt>Supplier</dt><dd data-pw-confirm-supplier>—</dd></div>
        <div><dt>Harga</dt><dd data-pw-confirm-price>—</dd></div>
        <div><dt>Ketersediaan</dt><dd data-pw-confirm-availability>Stok tersedia</dd></div>
    </dl>
    <div class="pw-approval-confirm-actions">
        <button type="button" class="pw-decision-button pw-decision-cancel" data-pw-cancel-approval>Periksa kembali</button>
        <button type="submit" name="verification_action" value="approve" class="pw-decision-button pw-decision-approve" data-pw-confirm-approval>Simpan Persetujuan</button>
    </div>
</div>
@php
    $pwSupplierOptions = collect($suppliers ?? []);
    $pwSupplierCurrent = $pwSupplierOptions->firstWhere('id', (int)($pv->supplier_id ?? 0));
    $pwSupplierMatch = $pwSupplierOptions->firstWhere('name', $r['supplier'] ?? null);
    $pwSupplierDefault = $pwSupplierCurrent->id ?? $pwSupplierMatch->id ?? $pwSupplierOptions->first()->id ?? null;
@endphp
<div class="pw-verification-supplier-hidden" aria-hidden="true">
    <select required name="supplier_id" id="pw-supplier-{{ $pwRow }}" tabindex="-1">
        @foreach($pwSupplierOptions as $supplier)
            <option value="{{ $supplier->id }}" @selected((int)$pwSupplierDefault === (int)$supplier->id)>{{ $supplier->name }}</option>
        @endforeach
    </select>
</div>
<div class="pw-fields pw-verification-fields pw-verification-visible-fields">
    <div>
        <label for="pw-price-{{ $pwRow }}">Harga per {{ $r['unit'] }} (Rp)</label>
        <input required type="text" inputmode="decimal" autocomplete="off" name="unit_price" id="pw-price-{{ $pwRow }}" value="{{ $pv->unit_price??$r['unit_price']??'' }}" data-pw-price-input="{{ $pwRow }}" data-rupiah-input>
    </div>
    <div>
        <label for="pw-availability-{{ $pwRow }}">Ketersediaan</label>
        <select required name="availability" id="pw-availability-{{ $pwRow }}">
            <option value="">Pilih status</option>
            @foreach(['available'=>'Tersedia','order'=>'Perlu pemesanan','unavailable'=>'Tidak tersedia'] as $code=>$label)
                <option value="{{ $code }}" @selected(($pv->availability??null)===$code)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>
<button class="pw-save" type="submit" name="verification_action" value="update_price">Simpan Verifikasi</button>
</form>
@elseif($canEditVerification)
<p class="pw-note">Kebutuhan pembelian atau satuan belum lengkap. Material ini perlu diselesaikan melalui integrasi MM-05 / klarifikasi Production sebelum dapat diverifikasi.</p>
@endif
</section>
</div>
</section>
@php
$alternativeLocked=$alternative && $alternative->status==='APPROVED';
$alternativeDisabled=$alternativeLocked ? 'disabled' : '';
$alternativeAutoOpen = (int) old('material_row', 0) === $pwRow
    && old('alternative_name') !== null && $errors->any();
$collapseNewOfferForm = $isNewMaterialRequest && $alternative?->status === 'PENDING';
@endphp
@if($canEditVerification)
@if(!$isNewMaterialRequest)
<dialog class="pw-alternative-modal" data-pw-alt-modal data-pw-alt-auto-open="{{ $alternativeAutoOpen ? '1' : '0' }}" aria-labelledby="pw-alt-modal-title-{{ $pwRow }}">
<div class="pw-alt-modal-shell">
<header class="pw-alt-modal-header">
    <div class="pw-alt-header-identity">
        <span class="pw-alt-header-icon" aria-hidden="true"><i class="bi bi-arrow-left-right"></i></span>
        <div>
            <h2 id="pw-alt-modal-title-{{ $pwRow }}">Usulan Material Alternatif</h2>
            <p>Ajukan pilihan supplier atau material pengganti untuk ditinjau Production.</p>
        </div>
    </div>
    <button type="button" data-pw-alt-close aria-label="Tutup usulan material alternatif">
        <i class="bi bi-x-lg"></i>
    </button>
</header>
@endif
@if(!$isNewMaterialRequest || !$alternativeLocked)
@if($collapseNewOfferForm)
<details class="pw-offer-edit" @if($alternativeAutoOpen) open @endif>
    <summary>
        <i class="bi bi-pencil-square pw-offer-edit-closed" aria-hidden="true"></i>
        <span class="pw-offer-edit-closed">Edit penawaran</span>
        <i class="bi bi-chevron-up pw-offer-edit-open" aria-hidden="true"></i>
        <span class="pw-offer-edit-open">Tutup editor</span>
    </summary>
@endif
<div class="pw-alt-modal-content {{ $isNewMaterialRequest ? 'pw-new-material-inline' : '' }}">
@php
$rowAlternativeSuppliers = $alternativeSupplierOptionsByRow[$pwRow] ?? collect();
@endphp
<section class="pw-alt-details pw-alt-section">
<div class="pw-alt-details-body">
<form
    id="pw-alt-form-{{ $pwRow }}"
    class="pw-form"
    data-pw-alt-form
    data-pw-can-submit="{{ (!$alternative || in_array($alternative->status,['PENDING','REJECTED'],true)) ? '1' : '0' }}"
    method="POST"
    action="{{ route('sjr.procurement.alternative.propose',['finalization'=>$record->id,'row'=>$pwRow]) }}">
@csrf
<input type="hidden" name="material_row" value="{{ $pwRow }}">

<input type="hidden" name="alternative_quantity" value="{{ $alternative && $alternative->status !== 'REJECTED' ? ($alternative->alternative_quantity ?? '') : '' }}" {{ $alternativeDisabled }}>
<input type="hidden" name="alternative_availability" value="{{ $alternative && $alternative->status !== 'REJECTED' ? ($alternative->alternative_availability ?? '') : '' }}" {{ $alternativeDisabled }}>
<input type="hidden" name="alternative_leadtime_days" value="{{ $alternative && $alternative->status !== 'REJECTED' ? ($alternative->alternative_leadtime_days ?? '') : '' }}" {{ $alternativeDisabled }}>
@if($alternative && $alternative->status==='APPROVED')
<p class="pw-note">Usulan telah disetujui Production. Usulan tidak dapat diubah atau diganti.</p>
@elseif($alternative && $alternative->status==='REJECTED')
<p class="pw-note">Usulan terakhir ditolak Production. Procurement dapat mengajukan alternatif baru dengan data yang diperbaiki.</p>
@elseif($alternative)
<p class="pw-note">Usulan sudah diajukan. Anda masih dapat mengubahnya sebelum diputuskan.</p>
@endif
@if($alternativeAutoOpen)
<div class="pw-alt-validation" role="alert">
    <strong>Usulan belum tersimpan</strong>
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@if($isNewMaterialRequest)
<input type="hidden" name="alternative_source" value="manual">
@endif
<fieldset class="pw-alt-section pw-alt-master-options" @if($isNewMaterialRequest) hidden @endif {{ $alternativeDisabled }}>
    <legend>Penawaran Master Material</legend>
    @php
        $currentSupplierId = $alternative && $alternative->status !== 'REJECTED' ? $alternative->alternative_supplier_id : null;
        $selectedSupplierId = old('alternative_supplier_id', $currentSupplierId);
        $offerSource = old('alternative_source', $selectedSupplierId ? 'master' : 'manual');
        $showManualSupplier = $rowAlternativeSuppliers->isEmpty() || $offerSource === 'manual' && (
            old('alternative_source') === 'manual' || ($alternative && !$currentSupplierId && $alternative->status !== 'REJECTED')
        );
        $masterName = $m['name'] ?? '';
        $masterSpec = $materialSpec ?: 'Sesuai spesifikasi varian Production';
    @endphp
    @if($rowAlternativeSuppliers->isNotEmpty())
    <div class="pw-alt-offer-scroll">
        <table class="pw-alt-offer-table">
            <thead><tr><th>Pilih</th><th>Material</th><th>Spesifikasi</th><th>Supplier</th><th>Harga referensi</th></tr></thead>
            <tbody>
                @foreach($rowAlternativeSuppliers as $supplierOption)
                    <tr>
                        <td><input type="radio" name="alternative_supplier_id" value="{{ $supplierOption->id }}"
                            aria-label="Pilih {{ $supplierOption->name }}"
                            @checked((string) $selectedSupplierId === (string) $supplierOption->id)
                            data-master-name="{{ $masterName }}" data-master-spec="{{ $masterSpec }}"
                            data-master-unit="{{ $supplierOption->price_unit }}"
                            data-master-price="{{ $supplierOption->reference_price }}"
                            onchange="const f=this.form;f.elements.alternative_source.value='master';f.querySelector('[data-pw-manual-supplier]').hidden=true;f.elements.alternative_name.value=this.dataset.masterName;f.elements.alternative_spec.value=this.dataset.masterSpec;f.elements.alternative_unit.value=this.dataset.masterUnit;f.elements.alternative_unit_price.value=this.dataset.masterPrice;f.elements.alternative_supplier_name_manual.value='';f.elements.alternative_supplier_address.value='';f.elements.alternative_supplier_contact.value='';"></td>
                        <td>{{ $masterName }}</td>
                        <td>{{ $masterSpec }}</td>
                        <td>{{ $supplierOption->name }}</td>
                        <td>Rp {{ number_format($supplierOption->reference_price, 2, ',', '.') }} / {{ $supplierOption->price_unit }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
        <p class="pw-alt-offer-empty">Belum ada penawaran Master untuk varian ini. Isi penawaran manual di bawah.</p>
    @endif
    @unless($isNewMaterialRequest)
    <input type="hidden" name="alternative_source" value="{{ $offerSource }}">
    @endunless
    @if($rowAlternativeSuppliers->isNotEmpty())
    <button type="button" class="pw-alt-manual-action"
        data-master-name="{{ $masterName }}" data-master-spec="{{ $masterSpec }}"
        onclick="const f=this.form;f.querySelectorAll('[name=alternative_supplier_id]').forEach(r=>r.checked=false);f.elements.alternative_source.value='manual';f.querySelector('[data-pw-manual-supplier]').hidden=false;if(!f.elements.alternative_name.value)f.elements.alternative_name.value=this.dataset.masterName;if(!f.elements.alternative_spec.value)f.elements.alternative_spec.value=this.dataset.masterSpec;f.elements.alternative_supplier_name_manual.focus();">Isi penawaran manual</button>
    @endif
</fieldset>

@if($isNewMaterialRequest)
<div class="pw-new-offer-card">
    <div class="pw-new-offer-heading">
        <span aria-hidden="true"><i class="bi bi-tag"></i></span>
        <h3>Rincian Penawaran</h3>
    </div>
@endif
<div class="pw-alt-layout">

    <div class="pw-alt-column">
        @unless($isNewMaterialRequest)<h4>Identitas Material Alternatif</h4>@endunless

        <div class="pw-fields pw-alt-material-fields">
            <div>
                <label for="alt-name-{{ $pwRow }}">Nama Material Alternatif *</label>
                <input type="text"
                    id="alt-name-{{ $pwRow }}"
                    name="alternative_name"
                    maxlength="180"
                    value="{{ old('alternative_name', $alternative?->status === 'REJECTED' ? $masterName : ($alternative?->alternative_name ?? $masterName)) }}"
                    placeholder="Masukkan nama material"
                    required {{ $alternativeDisabled }}>
            </div>

            <div>
                <label for="alt-spec-{{ $pwRow }}">Spesifikasi Alternatif *</label>
                <textarea
                    id="alt-spec-{{ $pwRow }}"
                    name="alternative_spec"
                    rows="3"
                    maxlength="5000"
                    placeholder="Masukkan spesifikasi material alternatif"
                    required {{ $alternativeDisabled }}>{{ old('alternative_spec', $alternative?->status === 'REJECTED' ? $materialSpec : ($alternative?->alternative_spec ?? $materialSpec)) }}</textarea>
            </div>


            <div>
                <label for="alt-price-{{ $pwRow }}">Harga Satuan (Rp)</label>
                <input type="number"
                    id="alt-price-{{ $pwRow }}"
                    name="alternative_unit_price"
                    min="0.0001"
                    max="999999999999"
                    step="0.0001"
                    value="{{ old('alternative_unit_price', $alternative && $alternative->status==='REJECTED'?'':($alternative?->alternative_unit_price ?? '')) }}"
                    placeholder="Masukkan harga satuan"
                    {{ $alternativeDisabled }}>
                @unless($isNewMaterialRequest)<small>Harga master terisi saat penawaran dipilih. Harga dapat disesuaikan.</small>@endunless
            </div>
            <div>
                <label for="alt-unit-{{ $pwRow }}">Harga berlaku per</label>
                <input type="text" name="alternative_unit" id="alt-unit-{{ $pwRow }}" maxlength="50"
                    value="{{ old('alternative_unit', $alternative?->status === 'REJECTED' ? '' : ($alternative?->alternative_unit ?? '')) }}"
                    placeholder="Contoh: gulung isi 10 meter" {{ $alternativeDisabled }}>
                <small>Isi sesuai satuan yang dipakai supplier.</small>
            </div>
        </div>
    </div>

    <div class="pw-alt-column" data-pw-manual-supplier @if(!$isNewMaterialRequest && !$showManualSupplier) hidden @endif>
        @unless($isNewMaterialRequest)<h4>Supplier Manual</h4>@endunless

        <div class="pw-fields pw-alt-supplier-fields">
            <div>
                <label for="alt-supplier-manual-{{ $pwRow }}">Nama Supplier</label>
                <input type="text"
                    id="alt-supplier-manual-{{ $pwRow }}"
                    name="alternative_supplier_name_manual"
                    maxlength="255"
                    value="{{ old('alternative_supplier_name_manual', $alternative && $alternative->status==='REJECTED'?'':($currentSupplierId ? '' : ($alternative?->alternative_supplier_name ?? ''))) }}"
                    placeholder="Nama perusahaan atau supplier"
                    {{ $alternativeDisabled }}>
            </div>
            <div>
                <label for="alt-address-{{ $pwRow }}">Alamat</label>
                <textarea id="alt-address-{{ $pwRow }}" name="alternative_supplier_address" maxlength="1000" rows="2"
                    placeholder="Alamat supplier"
                    {{ $alternativeDisabled }}>{{ old('alternative_supplier_address', $alternative?->status === 'REJECTED' ? '' : ($alternative?->alternative_supplier_address ?? '')) }}</textarea>
            </div>
            <div>
                <label for="alt-contact-{{ $pwRow }}">Kontak</label>
                <input id="alt-contact-{{ $pwRow }}" name="alternative_supplier_contact" maxlength="255"
                    value="{{ old('alternative_supplier_contact', $alternative?->status === 'REJECTED' ? '' : ($alternative?->alternative_supplier_contact ?? '')) }}"
                    placeholder="Telepon, WhatsApp, atau email" {{ $alternativeDisabled }}>
            </div>

        </div>
    </div>


    <div class="pw-alt-full" style="grid-column:1/-1">
        <label for="alt-reason-{{ $pwRow }}">{{ $isNewMaterialRequest ? 'Catatan (opsional)' : 'Alasan Penggantian Material *' }}</label>
        <textarea
            id="alt-reason-{{ $pwRow }}"
            name="reason"
            rows="3"
            maxlength="3000"
            placeholder="{{ $isNewMaterialRequest ? 'Contoh: harga dikonfirmasi melalui WhatsApp, stok tersedia.' : 'Contoh: material awal habis atau harga supplier lebih rendah.' }}"
            @unless($isNewMaterialRequest) required @endunless {{ $alternativeDisabled }}>{{ old('reason', $alternative && $alternative->status==='REJECTED'?'':($alternative?->reason ?? '')) }}</textarea>
    </div>

    @if($alternativeHistory->get($pwRow)?->count()>1)
    <div class="pw-alt-full" style="grid-column:1/-1">
            <div class="pw-note">
                <b>Riwayat Usulan Material</b>
                @foreach($alternativeHistory->get($pwRow)->sortByDesc('id') as $history)
                    <div>
                        {{ $history->proposed_at ? \Illuminate\Support\Carbon::parse($history->proposed_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') : '-' }} WIB
                        — {{ $history->alternative_name }}
                        — {{ $history->status }}
                        {{ $history->decided_at ? ' oleh '.($history->decided_by ?? '-') : '' }}
                        @if($history->decision_reason)
                            — {{ $history->decision_reason }}
                        @endif
                    </div>
                @endforeach
            </div>
    </div>
    @endif
</div>
@if($isNewMaterialRequest && !$alternativeLocked)
<div class="pw-new-material-submit">
    <button type="submit" class="btn btn-primary"><i class="bi bi-send" aria-hidden="true"></i> Ajukan Penawaran</button>
</div>
@endif
@if($isNewMaterialRequest)</div>@endif
</form>

</div>
</section>
</div>
@if($collapseNewOfferForm)
</details>
@endif
@endif
@if(!$isNewMaterialRequest)
<footer class="pw-alt-modal-footer">
    <button type="button" data-pw-alt-close>Batal</button>
    <button
        type="submit"
        form="pw-alt-form-{{ $pwRow }}"
        class="pw-alt-modal-submit"
        data-pw-alt-submit
        {{ (!$alternative || in_array($alternative->status,['PENDING','REJECTED'],true)) ? '' : 'disabled' }}>
        <i class="bi bi-send"></i> Ajukan Alternatif
    </button>
</footer>
</div>
</dialog>
@endif
@endif
</div>
</div>
@endforeach
@endforeach
    </div>
    <footer class="pw-modal-footer" data-pw-modal-footer style="display:flex!important;visibility:visible!important;opacity:1!important;flex:0 0 auto!important;position:relative!important;width:100%!important;min-height:76px!important;align-items:center!important;justify-content:space-between!important;gap:14px!important;box-sizing:border-box!important;padding:14px 24px!important;border-top:1px solid #e2e8f0!important;background:#fff!important;z-index:20!important;">
      <div class="pw-modal-footer-actions" data-pw-modal-footer-actions style="display:flex!important;visibility:visible!important;opacity:1!important;align-items:center!important;gap:10px!important;flex-wrap:wrap!important;">
        <button type="button" class="pw-decision-button pw-decision-cancel" data-pw-footer-revise hidden>
          <i class="bi bi-pencil" aria-hidden="true"></i> Revisi Verifikasi
        </button>
        <button type="button"
          class="pw-decision-button pw-decision-approve"
          style="display:inline-flex!important;visibility:visible!important;opacity:1!important;align-items:center!important;justify-content:center!important;gap:8px!important;min-height:44px!important;padding:0 18px!important;border:1px solid #a8d9bd!important;border-radius:10px!important;background:#f0fbf4!important;color:#17633b!important;font-size:12px!important;font-weight:800!important;cursor:pointer!important;"
          data-pw-approve=""
          data-pw-footer-approve>
          <i class="bi bi-check-circle" aria-hidden="true"></i>
          <span>Setujui</span>
        </button>
        <button type="button"
          class="pw-decision-button pw-decision-alternative"
          style="display:inline-flex!important;visibility:visible!important;opacity:1!important;align-items:center!important;justify-content:center!important;gap:8px!important;min-height:44px!important;padding:0 18px!important;border:1px solid #efcf9b!important;border-radius:10px!important;background:#fff8eb!important;color:#96500a!important;font-size:12px!important;font-weight:800!important;cursor:pointer!important;"
          data-pw-open-alternative=""
          data-pw-footer-alternative>
          <i class="bi bi-arrow-left-right" aria-hidden="true"></i>
          <span>Material Alternatif</span>
        </button>
      </div>
    </footer>
  </div>
</dialog>
</section></main><aside>
<section class="pw-card"><h2><i class="bi bi-calculator"></i> Estimasi Pembelian Material</h2><div class="pw-stat"><small>{{ $pwUnknown?'Subtotal referensi pembelian':'Total referensi pembelian' }}</small><strong>Rp {{ number_format($pwPurchase,0,',','.') }}</strong>@if($pwUnknown)<small>{{ $pwUnknown }} baris belum memiliki estimasi pembelian.</small>@endif</div><p><small>Penjumlahan snapshot per baris, belum optimasi lintas item dan belum diverifikasi.</small></p></section>
<section class="pw-card"><h2><i class="bi bi-info-circle"></i> Status & Alur Project</h2><div class="pw-step"><i class="bi bi-check-circle"></i><span>Project diterima dari Marketing</span></div><div class="pw-step"><i class="bi bi-check-circle"></i><span>Persiapan teknis Production</span></div>@if($record->state === 'PRODUCTION_REVIEW')
<div class="pw-step"><i class="bi bi-check-circle"></i><span><b>Verifikasi Procurement</b><br><small>Selesai</small></span></div>
<div class="pw-step current"><i class="bi bi-clock"></i><span><b>Review Production</b><br><small>Dalam proses</small></span></div>
@else
<div class="pw-step current"><i class="bi bi-clock"></i><span><b>Verifikasi Procurement</b><br><small>Dalam proses</small></span></div>
@endif
<div class="pw-step pending"><i class="bi bi-circle"></i><span>Perhitungan HPP</span></div></section>
<section class="pw-card"><h2><i class="bi bi-clock-history"></i> Riwayat Aktivitas</h2>@include('sjr.partials.project-activity-timeline')</section>
</aside></div>
@else
<section class="pw-card"><h2><i class="bi bi-list-check"></i> Project Menunggu Verifikasi Procurement</h2><div class="pw-scroll"><table><thead><tr><th>No. SJR</th><th>Project</th><th>Klien</th><th>Item</th><th>Status</th><th>Aksi</th></tr></thead><tbody>@forelse($jobs as $job)<tr><td>{{ $job->job_number }}</td><td>{{ $job->job_title }}</td><td>{{ $job->client_name }}</td><td>{{ $job->item_count }}</td><td><span class="pw-state">Menunggu Verifikasi</span></td><td><a href="{{ route('dashboard',['workspace'=>'procurement','procurement_job'=>$job->job_number]) }}" aria-label="Buka Project">Buka Project <i class="bi bi-box-arrow-up-right"></i></a></td></tr>@empty<tr><td colspan="6">Belum ada Project yang dikirim.</td></tr>@endforelse</tbody></table></div>{{ $jobs->appends(['workspace'=>'procurement'])->links() }}</section>
@endif
</div>
<script>
(()=>{
  if (window.__sjrProcurementPWInitialized) return;
  window.__sjrProcurementPWInitialized = true;

  const root=document.querySelector('[data-pw-root]');
  if(!root)return;

  function parseRupiahValue(value, editing=false) {
    let s=String(value ?? '').trim().replace(/^Rp\s*/i,'').replace(/\s/g,'');
    if(!s) return NaN;

    if(editing) {
      s=s.replace(/,/g,'.').replace(/[^\d.-]/g,'');
    } else if(s.includes(',')) {
      s=s.replace(/\./g,'').replace(',','.');
    } else if(/^\d{1,3}(\.\d{3})+$/.test(s)) {
      s=s.replace(/\./g,'');
    }

    const n=Number(s);
    return Number.isFinite(n) ? n : NaN;
  }

  function formatRupiahField(field) {
    const n=parseRupiahValue(field.value,true);
    if(!Number.isFinite(n)) return;
    field.value=new Intl.NumberFormat('id-ID',{
      maximumFractionDigits:4
    }).format(n);
  }

  root.querySelectorAll('[data-rupiah-input]').forEach(field=>{
    field.addEventListener('focus',()=>{
      const n=parseRupiahValue(field.value,false);
      if(Number.isFinite(n)) field.value=String(n);
    });

    field.addEventListener('blur',()=>{
      formatRupiahField(field);
    });

    const form=field.closest('form');
    if(form && !form.dataset.rupiahSubmitReady) {
      form.dataset.rupiahSubmitReady='true';
      form.addEventListener('submit',()=>{
        form.querySelectorAll('[data-rupiah-input]').forEach(item=>{
          const n=parseRupiahValue(
            item.value,
            document.activeElement===item
          );
          if(Number.isFinite(n)) item.value=String(n);
        });
      });
    }

    formatRupiahField(field);
  });


  // Correct the visible workspace caption only on this authorized Procurement view.
  for(const el of document.querySelectorAll('small,span,div,p')){
    if(el.children.length===0&&el.textContent.trim()==='Enterprise BPM · Production'){
      el.textContent='Enterprise BPM · Procurement';
    }
  }

  const groups=[...root.querySelectorAll('[data-pw-item-group]')];
  const rows=[...root.querySelectorAll('[data-pw-row]')];
  const tabs=[...root.querySelectorAll('[data-pw-tab]')];
  const buttons=[...root.querySelectorAll('[data-pw-filter]')];
  const search=root.querySelector('[data-pw-search]');
  if(!search)return;

  let activeTab=0;
  const reduced=matchMedia('(prefers-reduced-motion: reduce)').matches;
  const map=new Map();
  let filter='all',active=null;

  const modal=document.querySelector('[data-pw-modal]');
  const modalClose=modal?.querySelector('[data-pw-modal-close]');
  const modalFooterActions=modal?.querySelector('[data-pw-modal-footer-actions]');
  const modalShell=modal?.querySelector('.pw-modal-shell');
  const modalFooter=modal?.querySelector('[data-pw-modal-footer]');
  // Repair placement if a previous edit moved the footer outside the shell.
  if(modalShell && modalFooter && modalFooter.parentElement!==modalShell){
    modalShell.appendChild(modalFooter);
  }
  if(modalFooter){
    Object.assign(modalFooter.style,{display:'flex',visibility:'visible',opacity:'1',flex:'0 0 auto',position:'relative',width:'100%'});
  }
  if(modalFooterActions){
    Object.assign(modalFooterActions.style,{display:'flex',visibility:'visible',opacity:'1'});
    modalFooterActions.querySelectorAll('[data-pw-footer-approve],[data-pw-footer-alternative]').forEach(button=>{
      Object.assign(button.style,{display:'inline-flex',visibility:'visible',opacity:'1',alignItems:'center',justifyContent:'center'});
    });
  }
  const templates=[...root.querySelectorAll('[data-pw-material]')];

  rows.forEach(r=>{
    const id=r.dataset.pwRow;
    const p=root.querySelector('[data-pw-material="'+id+'"]');
    if(!p)return;
    map.set(id,{r,p});
  });

  // Footer action buttons must be prepared in this IIFE because select()
  // below owns the Detail Material modal open flow.
  function syncModalFooterActions(row){
    if(!modalFooterActions) return;
    const approve=modalFooterActions.querySelector('[data-pw-footer-approve]');
    const alternative=modalFooterActions.querySelector('[data-pw-footer-alternative]');
    modalFooterActions.hidden=false;
    modalFooterActions.removeAttribute('hidden');
    modalFooterActions.style.setProperty('display','flex','important');
    modalFooterActions.style.setProperty('visibility','visible','important');
    modalFooterActions.style.setProperty('opacity','1','important');
    const template=map.get(String(row))?.p;
    const isNew=template?.hasAttribute('data-pw-new-material') ?? false;
    const hasForm = Boolean(template?.querySelector('form.pw-verification-full'));
    const status = template?.dataset.pwVerificationStatus || '';
    const badge = modal.querySelector('[data-pw-header-status]');
    const revise = modalFooterActions.querySelector('[data-pw-footer-revise]');
    badge.textContent = status;
    badge.hidden = !status;
    badge.style.background = status === 'Tidak tersedia' ? '#fef3c7' : '#dcfce7';
    badge.style.color = status === 'Tidak tersedia' ? '#92400e' : '#166534';
    const canRevise = hasForm && Boolean(status) && !isNew;
    revise.hidden = !canRevise;
    revise.style.setProperty('display',canRevise?'inline-flex':'none','important');
    revise.dataset.pwUpdatePrice = String(row);
    const canApprove = hasForm && !isNew && !status;
    if(approve){
      approve.disabled=!canApprove;
      approve.classList.toggle('pw-hidden-approval',!canApprove);
      approve.dataset.pwApprove=String(row);
      approve.hidden=false;
      approve.removeAttribute('hidden');
      approve.style.setProperty('display',canApprove?'inline-flex':'none','important');
      approve.style.setProperty('visibility','visible','important');
      approve.style.setProperty('opacity','1','important');
    }
    if(alternative){
      alternative.dataset.pwOpenAlternative=String(row);
      alternative.hidden=false;
      alternative.removeAttribute('hidden');
      alternative.style.setProperty('display',!isNew && template?.hasAttribute('data-pw-can-propose')?'inline-flex':'none','important');
      alternative.style.setProperty('visibility','visible','important');
      alternative.style.setProperty('opacity','1','important');
    }
  }

  function animateDialogClose(dialog, done){
    if(!dialog?.open){ if(done)done(); return; }
    if(dialog.dataset.pwClosing==='1'){
      if(done){
        const waitForClose=()=>{ if(!dialog.open) done(); else window.setTimeout(waitForClose,25); };
        waitForClose();
      }
      return;
    }
    dialog.dataset.pwClosing='1';
    dialog.classList.add('is-closing');
    let finished=false;
    const finish=()=>{
      if(finished)return;
      finished=true;
      dialog.removeEventListener('animationend',onEnd);
      dialog.classList.remove('is-closing');
      delete dialog.dataset.pwClosing;
      if(dialog.open)dialog.close();
      if(done)done();
    };
    const onEnd=event=>{
      if(event.target===dialog && event.animationName==='pw-modal-out')finish();
    };
    dialog.addEventListener('animationend',onEnd);
    window.setTimeout(finish,140);
  }

  function closeModal(){
    if(!modal?.open || modal.dataset.pwClosing==='1') return;
    const closingId=active;
    const current=closingId?map.get(closingId):null;
    const altDialog=current?.p.querySelector('[data-pw-alt-modal]');
    const finish=()=>animateDialogClose(modal);
    // Tutup dialog alternatif terlebih dahulu, lalu bersihkan overlay
    // Update Harga/Konfirmasi sebelum Detail Material ikut ditutup.
    const requestOverlayCleanup = () => {
      const detail = {done:finish, handled:false};
      modal?.dispatchEvent(new CustomEvent('pw:close-detail-overlays', {detail}));
      if (!detail.handled) finish();
    };
    if (altDialog?.open) animateDialogClose(altDialog, requestOverlayCleanup);
    else requestOverlayCleanup();
  }

  function select(id){
    if(!modal || modal.dataset.pwClosing==='1')return;

    if(modal.open && active===id){
      closeModal();
      return;
    }

    if(active){
      const previous=map.get(active);
      if(previous){
        previous.p.hidden=true;
        previous.r.querySelector('button')?.setAttribute('aria-expanded','false');
      }
    }

    const x=map.get(id);
    if(!x)return;

    templates.forEach(p=>p.hidden=true);
    x.p.hidden=false;
    active=id;
    modal.dataset.pwActiveRow=String(id);
    try {
      syncModalFooterActions(id);
      if(modalFooter){
        modalFooter.hidden=false;
        modalFooter.removeAttribute('hidden');
        modalFooter.style.setProperty('display',x.p.hasAttribute('data-pw-new-material')?'none':'flex','important');
        modalFooter.style.setProperty('visibility','visible','important');
        modalFooter.style.setProperty('opacity','1','important');
      }
    } catch(error) { console.error('Procurement footer action setup failed:', error); }

    x.r.querySelector('button')?.setAttribute('aria-expanded','true');

    if(!modal.open)modal.showModal();

    const autoAlt = x.p.querySelector('[data-pw-alt-modal][data-pw-alt-auto-open="1"]');
    if(autoAlt && !autoAlt.open){
      window.setTimeout(()=>{
        if(modal.open && modal.dataset.pwClosing!=='1' && active===id && !autoAlt.open){
          autoAlt.showModal();
        }
      },80);
    }
  }

  modalClose?.addEventListener('click',closeModal);

  modal?.addEventListener('click',e=>{
    if(e.target===modal)closeModal();
  });

  modal?.addEventListener('cancel',event=>{
    event.preventDefault();
    closeModal();
  });

  modal?.addEventListener('close',()=>{
    if(modal.open)return;
    if(active){
      const x=map.get(active);
      if(x){
        x.p.hidden=true;
        x.r.querySelector('button')?.setAttribute('aria-expanded','false');
      }
    }
    active=null;
    if(modal)delete modal.dataset.pwActiveRow;
    if(modalFooterActions){
      modalFooterActions.querySelector('[data-pw-footer-approve]')?.setAttribute('data-pw-approve','');
      modalFooterActions.querySelector('[data-pw-footer-alternative]')?.setAttribute('data-pw-open-alternative','');
    }
  });

  function refresh(){
    const q=search.value.trim().toLocaleLowerCase();
    rows.forEach(r=>{
      r.hidden=!(r.dataset.search.toLocaleLowerCase().includes(q)&&(filter==='all'||r.dataset.missing==='1'));
      if(r.hidden&&active===r.dataset.pwRow){
        closeModal();
      }
    });
    groups.forEach(g=>{
      const hasVisible=[...g.querySelectorAll('[data-pw-row]')].some(r=>!r.hidden);
      g.hidden=Number(g.dataset.pwGroup)!==activeTab;
      g.querySelector('[data-pw-empty]').hidden = hasVisible;
    });
  }

  const updateTabMarquees=()=>{
    tabs.forEach(tab=>{
      const title=tab.querySelector('.pw-tab-title');
      const text=title?.querySelector('span');
      if(!title||!text)return;
      const label=text.textContent.split('　•　')[0].trim();
      const probe=document.createElement('span');
      probe.style.cssText='position:absolute;visibility:hidden;white-space:nowrap;display:inline-block;';
      probe.style.font=getComputedStyle(text).font;
      probe.textContent=label;
      title.appendChild(probe);
      const actualWidth=probe.getBoundingClientRect().width;
      probe.remove();
      const overflow=actualWidth>title.clientWidth+1;
      tab.classList.toggle('is-overflowing',overflow);
      if(overflow)text.setAttribute('data-marquee',label);
      else text.removeAttribute('data-marquee');
    });
  };

  requestAnimationFrame(updateTabMarquees);
  window.addEventListener('resize',updateTabMarquees);
  if(typeof ResizeObserver!=='undefined'){
    const tabResizeObserver=new ResizeObserver(updateTabMarquees);
    tabs.forEach(tab=>{
      const title=tab.querySelector('.pw-tab-title');
      if(title)tabResizeObserver.observe(title);
    });
  }

  tabs.forEach((tab,i)=>{
    tab.addEventListener('click',()=>{
      const current=active?map.get(active):null;
      if(current&&Number(current.r.closest('[data-pw-item-group]').dataset.pwGroup)!==i)closeModal();
      activeTab=i;
      tabs.forEach((t,j)=>{
        t.classList.toggle('is-active',j===i);
        t.setAttribute('aria-selected',String(j===i));
      });
      groups.forEach((g,j)=>{
        g.classList.remove('is-entering');
        if(j===i){void g.offsetWidth;g.classList.add('is-entering');}
      });
      refresh();
    });
  });

  buttons.forEach(b=>{
    b.addEventListener('click',()=>{
      filter=b.dataset.pwFilter;
      buttons.forEach(x=>x.setAttribute('aria-pressed',String(x===b)));
      refresh();
    });
  });

  search.addEventListener('input',refresh);
  rows.forEach(r=>r.querySelector('button')?.addEventListener('click',()=>select(r.dataset.pwRow)));

  // Realtime procurement price change indicator against procurement_reference.unit_price.
  root.querySelectorAll('[data-pw-price-input]').forEach(input=>{
    const update=()=>{
      const row=input.dataset.pwPriceInput;
      const line=root.querySelector('[data-pw-price-summary="'+row+'"]');
      if(!line)return;
      const original=Number(line.dataset.pwOriginalPrice);
      const current=parseRupiahValue(input.value,document.activeElement===input);
      const originalDisplay=line.querySelector('[data-pw-original-display]');
      const indicator=line.querySelector('[data-pw-price-indicator]');
      if(!indicator)return;
      if(!Number.isFinite(original)||!original||!Number.isFinite(current)||!current||current===original){
        indicator.className='pw-price-indicator';
        indicator.innerHTML='';
        return;
      }
      const format=n=>'Rp '+new Intl.NumberFormat('id-ID',{maximumFractionDigits:4}).format(n);
      const up=current>original;
      const percent=Math.abs((current-original)/original*100);
      const percentText=new Intl.NumberFormat('id-ID',{minimumFractionDigits:2,maximumFractionDigits:2}).format(percent)+'%';
      indicator.className='pw-price-indicator '+(up?'up':'down');
      indicator.innerHTML='<i class="bi bi-arrow-right"></i><strong>'+format(current)+'</strong><i class="bi '+(up?'bi-caret-up-fill':'bi-caret-down-fill')+'"></i><span class="pw-price-percent">'+percentText+'</span>'; 
    };
    input.addEventListener('input',update);
    update();
  });

  const approvedRow=map.get(root.dataset.approvedRow)?.r;
  const approvedGroup=approvedRow?.closest('[data-pw-item-group]');
  const processItem = {{ (int) session('pw_process_item', 0) }};
  const processGroup = processItem ? groups.find(group => Number(group.dataset.pwItemId) === processItem) : null;
  const returningGroup = approvedGroup || processGroup;
  if(returningGroup)tabs[Number(returningGroup.dataset.pwGroup)]?.click();
  else refresh();
  if(map.has(root.dataset.initialRow))select(root.dataset.initialRow,false);
})();
</script>

<script>
/* SJR_PROCUREMENT_APPROVAL_PRICE_ACTIONS_V3 */
(() => {
  const root = document.querySelector('[data-pw-root]');
  if (!root || root.dataset.pwApprovalActionsBound === '1') return;
  root.dataset.pwApprovalActionsBound = '1';

  const money = value => {
    const n = Number(String(value ?? '').replace(/[^0-9,.-]/g, '').replace(/\./g, '').replace(',', '.'));
    return Number.isFinite(n) ? 'Rp ' + new Intl.NumberFormat('id-ID', {maximumFractionDigits: 0}).format(n) : 'Belum tersedia';
  };
  const rowTemplate = row => root.querySelector('[data-pw-material="' + row + '"]');
  const modal = document.querySelector('[data-pw-modal]');

  // Simpan nilai persis sebelum form Update Harga dibuka.
  // Nilai harga disimpan sebagai angka kanonis agar aman dipulihkan
  // meskipun field sedang memakai format ribuan Indonesia (325.000).
  const priceEditSnapshots = new WeakMap();

  function canonicalPrice(value) {
    let raw = String(value ?? '').trim().replace(/^Rp\s*/i, '').replace(/\s/g, '');
    if (!raw) return '';
    if (raw.includes(',')) {
      raw = raw.replace(/\./g, '').replace(',', '.');
    } else if (/^\d{1,3}(\.\d{3})+$/.test(raw)) {
      raw = raw.replace(/\./g, '');
    }
    const number = Number(raw);
    return Number.isFinite(number) ? String(number) : String(value ?? '');
  }

  function animateDialogClose(dialog, done) {
    if (!dialog?.open) { if (done) done(); return; }
    if (dialog.dataset.pwClosing === '1') {
      if (done) {
        const waitForClose = () => { if (!dialog.open) done(); else window.setTimeout(waitForClose, 25); };
        waitForClose();
      }
      return;
    }
    dialog.dataset.pwClosing = '1';
    dialog.classList.add('is-closing');
    let finished = false;
    const finish = () => {
      if (finished) return;
      finished = true;
      dialog.removeEventListener('animationend', onEnd);
      dialog.classList.remove('is-closing');
      delete dialog.dataset.pwClosing;
      if (dialog.open) dialog.close();
      if (done) done();
    };
    const onEnd = event => {
      if (event.target === dialog && event.animationName === 'pw-modal-out') finish();
    };
    dialog.addEventListener('animationend', onEnd);
    window.setTimeout(finish, 140);
  }

  // Reset all inline visibility overrides whenever the edit surface closes.
  // Without this reset, fields shown in Update Harga remain visible behind
  // the approval dialog because inline !important styles outlive the modal.
  function resetVerificationFields(form) {
    if (!form) return;
    const fields = form.querySelector('.pw-verification-visible-fields');
    if (fields) {
      fields.hidden = true;
      fields.setAttribute('hidden', 'hidden');
      fields.removeAttribute('style');
      fields.querySelectorAll('*').forEach(el => {
        el.removeAttribute('style');
        el.hidden = false;
        el.removeAttribute('hidden');
      });
    }
    const save = form.querySelector('.pw-save');
    if (save) {
      save.textContent = 'Simpan Verifikasi';
      save.removeAttribute('style');
    }
  }

  function closeApprovalPanel(section, done) {
    const panel = section?.querySelector('[data-pw-approval-confirm]');
    if (!panel || panel.hidden) { done?.(); return; }
    if (panel.classList.contains('pw-approval-closing')) {
      const waitForApprovalClose = () => {
        if (panel.hidden || !panel.classList.contains('pw-approval-closing')) done?.();
        else window.setTimeout(waitForApprovalClose, 25);
      };
      waitForApprovalClose();
      return;
    }
    panel.classList.add('pw-approval-closing');
    let finished = false;
    const finish = () => {
      if (finished) return;
      finished = true;
      panel.removeEventListener('animationend', onEnd);
      panel.classList.remove('pw-approval-closing');
      panel.hidden = true;
      panel.setAttribute('hidden', 'hidden');
      section?.classList.remove('pw-approval-open');
      done?.();
    };
    const onEnd = event => {
      if (event.target === panel && event.animationName === 'pw-approval-out') finish();
    };
    panel.addEventListener('animationend', onEnd);
    window.setTimeout(finish, 140);
  }

  function rollbackPriceDraft(form) {
    const snapshot = form ? priceEditSnapshots.get(form) : null;
    if (!form || !snapshot) return;
    const price = form.querySelector('input[name="unit_price"]');
    const availability = form.querySelector('select[name="availability"]');
    const supplier = form.querySelector('select[name="supplier_id"]');
    if (price) {
      price.value = snapshot.price;
      price.dispatchEvent(new Event('input', { bubbles: true }));
      price.blur();
    }
    if (availability) availability.value = snapshot.availability;
    if (supplier) supplier.value = snapshot.supplier;
    priceEditSnapshots.delete(form);
  }

  function closePriceModal(section, done) {
    if (!section) { done?.(); return; }
    const form = section.querySelector('form.pw-verification-full');
    const finish = () => {
      rollbackPriceDraft(form);
      section.classList.remove('pw-price-edit-open', 'pw-price-edit-closing');
      resetVerificationFields(form);
      form?.querySelector('.pw-price-modal-cancel')?.remove();
      form?.querySelector('.pw-price-modal-supplier')?.remove();
      done?.();
    };
    if (!section.classList.contains('pw-price-edit-open')) { finish(); return; }
    if (section.classList.contains('pw-price-edit-closing')) {
      const waitForPriceClose = () => {
        if (!section.classList.contains('pw-price-edit-open')) done?.();
        else window.setTimeout(waitForPriceClose, 25);
      };
      waitForPriceClose();
      return;
    }
    section.classList.add('pw-price-edit-closing');
    let finished = false;
    const complete = () => {
      if (finished) return;
      finished = true;
      section.removeEventListener('animationend', onEnd);
      finish();
    };
    const onEnd = event => {
      if (event.target === section && event.animationName === 'pw-price-modal-out') complete();
    };
    section.addEventListener('animationend', onEnd);
    window.setTimeout(complete, 140);
  }

  // Integrasi dengan penutupan Detail Material: tutup layer anak dahulu,
  // rollback draft Update Harga, baru izinkan dialog induk ikut tertutup.
  modal?.addEventListener('pw:close-detail-overlays', event => {
    if (event.detail) event.detail.handled = true;
    const done = event.detail?.done;
    const row = modal.dataset.pwActiveRow;
    const template = row ? rowTemplate(row) : null;
    const section = template?.querySelector('.pw-verification-section');
    if (!section) { done?.(); return; }
    closePriceModal(section, () => closeApprovalPanel(section, () => done?.()));
  });

  const actionSurface = document.querySelector('[data-pw-modal]') || root;
  actionSurface.addEventListener('click', event => {
    const approveButton = event.target.closest('[data-pw-footer-approve], [data-pw-approve]');
    const approveRow = approveButton?.dataset.pwApprove || modal?.dataset.pwActiveRow || '';
    if (approveButton && !approveRow) return;
    if (approveButton) {
      const template = rowTemplate(approveRow);
      const section = template?.querySelector('.pw-verification-section');
      const form = section?.querySelector('form.pw-verification-full');
      if (!form) return;
      const supplier = form.querySelector('select[name="supplier_id"]');
      const price = form.querySelector('input[name="unit_price"]');
      const availability = form.querySelector('select[name="availability"]');
      const summary = template.querySelector('[data-pw-price-summary]');
      // Gunakan harga terkini yang sudah ada di input (pv->unit_price),
      // bukan harga snapshot Production yang mungkin sudah kedaluwarsa.
      const currentPrice = price?.value?.trim();
      const panel = section.querySelector('[data-pw-approval-confirm]');
      const originalSupplier = template.querySelector('.pw-material-supplier-name')?.textContent.trim();
      const originalSupplierOption = [...(supplier?.options || [])].find(option => option.textContent.trim() === originalSupplier);
      if (!originalSupplierOption) {
        alert('Supplier referensi Production belum terhubung dengan Supplier Master. Gunakan Material Alternatif atau lengkapi Supplier Master terlebih dahulu.');
        return;
      }
      supplier.value = originalSupplierOption.value;
      if (!currentPrice) {
        alert('Harga referensi belum tersedia. Gunakan Update Harga atau lengkapi data harga terlebih dahulu.');
        return;
      }
      availability.value = 'available';
      section.classList.remove('pw-price-edit-open');
      section.classList.remove('pw-approval-open');
      resetVerificationFields(form);
      panel.querySelector('[data-pw-confirm-supplier]').textContent = supplier.selectedOptions[0]?.textContent.trim() || '—';
      panel.querySelector('[data-pw-confirm-price]').textContent = money(currentPrice) + ' / ' + (price.closest('.pw-verification-fields')?.querySelector('label[for="' + price.id + '"]')?.textContent.replace(/^Harga per\s*/i, '').replace(/\s*\(Rp\).*$/i, '') || 'satuan');
      panel.querySelector('[data-pw-confirm-availability]').textContent = 'Tersedia (ready stock)';
      panel.classList.remove('pw-approval-closing');
      panel.hidden = false;
      panel.removeAttribute('hidden');
      section.classList.add('pw-approval-open');
      return;
    }

    const cancelApproval = event.target.closest('[data-pw-cancel-approval]');
    if (cancelApproval) {
      const section = cancelApproval.closest('.pw-verification-section');
      const panel = section?.querySelector('[data-pw-approval-confirm]');
      closeApprovalPanel(section);
      return;
    }

    const altCloseButton = event.target.closest('[data-pw-alt-close]');
    if (altCloseButton) {
      const altDialog = altCloseButton.closest('[data-pw-alt-modal]');
      if (altDialog) animateDialogClose(altDialog);
      return;
    }

    const alternativeButton = event.target.closest('[data-pw-footer-alternative], [data-pw-open-alternative]');
    const alternativeRow = alternativeButton?.dataset.pwOpenAlternative || modal?.dataset.pwActiveRow || '';
    if (alternativeButton && alternativeRow) {
      const template = rowTemplate(alternativeRow);
      const altDialog = template?.querySelector('[data-pw-alt-modal]');
      if (altDialog && !altDialog.open) {
        altDialog.classList.remove('is-closing');
        altDialog.showModal();
      }
      return;
    }

    const updatePriceButton = event.target.closest('[data-pw-update-price]');
    if (updatePriceButton) {
      const template = rowTemplate(updatePriceButton.dataset.pwUpdatePrice);
      const section = template?.querySelector('.pw-verification-section');
      const form = section?.querySelector('form.pw-verification-full');
      if (!form) return;

      const supplier = form.querySelector('select[name="supplier_id"]');
      const price = form.querySelector('input[name="unit_price"]');
      const availability = form.querySelector('select[name="availability"]');

      // Ambil snapshot SEBELUM default supplier/status disentuh atau harga diedit.
      // Snapshot baru dibuat setiap kali modal dibuka.
      priceEditSnapshots.set(form, {
        price: canonicalPrice(price?.value),
        availability: availability?.value ?? '',
        supplier: supplier?.value ?? ''
      });

      const originalSupplier = template.querySelector('.pw-material-supplier-name')?.textContent.trim();
      if (supplier && !supplier.value) {
        const option = [...supplier.options].find(o => o.textContent.trim() === originalSupplier);
        if (option) supplier.value = option.value;
      }
      if (availability && !availability.value) availability.value = 'available';

      // Pertahankan harga terkini yang dirender dari pv->unit_price.
      // Jangan timpa input dengan harga snapshot Production yang lama.

      // Tutup panel Konfirmasi sampai selesai sebelum menampilkan editor harga.
      // Membuka keduanya bersamaan membuat backdrop/elemen modal saling menimpa.
      closeApprovalPanel(section, () => {
        if (!modal?.open || modal.dataset.pwClosing === '1') return;
        section.classList.remove('pw-price-edit-closing');
        const save = form.querySelector('.pw-save');
        if (save) save.textContent = template.dataset.pwVerificationStatus ? 'Simpan Revisi' : 'Simpan Update Harga';

        if (!form.querySelector('.pw-price-modal-cancel')) {
          const cancel = document.createElement('button');
          cancel.type = 'button';
          cancel.className = 'pw-price-modal-cancel';
          cancel.textContent = 'Batal';
          cancel.addEventListener('click', () => closePriceModal(section));
          save?.parentNode.insertBefore(cancel, save);
        }
        section.classList.add('pw-price-edit-open');
        const visibleFields=form.querySelector('.pw-verification-visible-fields');
        if(visibleFields){
          visibleFields.hidden=false;
          visibleFields.removeAttribute('hidden');
          visibleFields.removeAttribute('style');
          visibleFields.querySelectorAll('*').forEach(el=>{
            el.hidden=false;
            el.removeAttribute('hidden');
            el.removeAttribute('style');
          });
        }
        form.removeAttribute('style');
        save?.removeAttribute('style');
        window.setTimeout(()=>price?.focus(),230);
      });
      return;
    }

    if (event.target.classList?.contains('pw-verification-section') &&
        event.target.classList.contains('pw-price-edit-open')) {
      closePriceModal(event.target);
    }
  });

  root.querySelectorAll('[data-pw-alt-modal]').forEach(altDialog => {
    altDialog.addEventListener('click', event => {
      if (event.target === altDialog) animateDialogClose(altDialog);
    });
    altDialog.addEventListener('cancel', event => {
      event.preventDefault();
      animateDialogClose(altDialog);
    });
  });

  document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    const open = root.querySelector('.pw-verification-section.pw-price-edit-open');
    if (open) closePriceModal(open);
  });
})();
/* END SJR_PROCUREMENT_APPROVAL_PRICE_ACTIONS_V1 */
</script>



<style id="pw-detail-modal-exit-fade">
.sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open].is-closing {
  animation: pw-modal-out .10s linear both !important;
  pointer-events: none !important;
}
@media (prefers-reduced-motion: reduce) {
  .sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open],
  .sjr-pw dialog#pw-material-modal.pw-material-modal[data-pw-modal][open].is-closing {
    animation-duration: .01ms !important;
  }
}
</style>

<style id="pw-modal-smooth-lifecycle-fix">
/* Smooth lifecycle for nested Procurement overlays. */
.sjr-pw dialog.pw-material-modal[open] .pw-verification-section.pw-price-edit-open {
  animation: pw-price-modal-in .22s cubic-bezier(.2,.75,.25,1) both !important;
}
.sjr-pw dialog.pw-material-modal[open] .pw-verification-section.pw-price-edit-open.pw-price-edit-closing {
  animation: pw-price-modal-out .10s linear both !important;
  pointer-events: none !important;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-approval-confirm:not([hidden]) {
  animation: pw-approval-in .20s cubic-bezier(.2,.75,.25,1) both;
  transform-origin: center center;
}
.sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-approval-confirm.pw-approval-closing {
  animation: pw-approval-out .10s linear both !important;
  pointer-events: none !important;
}
@keyframes pw-price-modal-out {
  from { opacity:1; transform:scale(1); }
  to { opacity:0; transform:scale(.985); }
}
@keyframes pw-approval-in {
  from { opacity:0; }
  to { opacity:1; }
}
@keyframes pw-approval-out {
  from { opacity:1; }
  to { opacity:0; }
}
@media (prefers-reduced-motion: reduce) {
  .sjr-pw dialog.pw-material-modal[open] .pw-verification-section.pw-price-edit-open,
  .sjr-pw dialog#pw-material-modal[data-pw-modal][open] .pw-approval-confirm:not([hidden]) {
    animation-duration: .01ms !important;
  }
}
</style>



<style id="pw-alternative-form-layout">
.sjr-pw .pw-alt-validation {
    margin-bottom: 12px;
    padding: 10px 12px;
    border: 1px solid #f0c1c7;
    border-radius: 8px;
    background: #fff3f4;
    color: #8a2433;
}
.sjr-pw .pw-alt-validation ul { margin: 4px 0 0; padding-inline-start: 20px; }

.sjr-pw dialog.pw-alternative-modal .pw-alt-modal-content {
    padding: 18px 22px;
}
.sjr-pw .pw-alt-master-options {
    min-inline-size: 0;
    margin: 0 0 14px;
    padding: 10px 14px 12px;
    border: 1px solid #dbe5f2;
    border-radius: 12px;
    background: #fff;
}
.sjr-pw .pw-alt-master-options legend {
    padding: 0 6px;
    color: #183357;
    font-size: 13px;
    font-weight: 700;
}
.sjr-pw .pw-alt-offer-empty {
    margin: 0 0 8px;
    color: #526782;
    font-size: 13px;
}
.sjr-pw .pw-alt-manual-action {
    padding: 6px 10px;
    border: 1px solid #c7d9f3;
    border-radius: 7px;
    background: #f5f8ff;
    color: #245bb1;
    font-weight: 600;
}
.sjr-pw .pw-alt-offer-scroll {
    overflow-x: auto;
    margin-bottom: 10px;
}
.sjr-pw .pw-alt-offer-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.sjr-pw .pw-alt-offer-table th,
.sjr-pw .pw-alt-offer-table td {
    padding: 8px 10px;
    border-bottom: 1px solid #e1e9f4;
    text-align: start;
    vertical-align: top;
}
.sjr-pw .pw-alt-offer-table th {
    background: #f1f5fb;
    color: #344e72;
}
.sjr-pw .pw-alt-offer-table td:last-child {
    white-space: nowrap;
}
.sjr-pw .pw-alt-modal-content .pw-alt-layout {
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: 12px;
    align-items: start;
}
.sjr-pw .pw-alt-modal-content .pw-alt-column {
    min-width: 0;
    padding: 12px;
}
.sjr-pw .pw-alt-modal-content .pw-alt-column h4 {
    margin: 0 0 10px;
}
.sjr-pw .pw-alt-modal-content .pw-alt-supplier-fields {
    grid-template-columns: minmax(0, 1fr);
    gap: 8px;
}
.sjr-pw .pw-alt-modal-content .pw-alt-column textarea,
.sjr-pw .pw-alt-modal-content .pw-alt-full > textarea {
    min-height: 56px;
}
.sjr-pw .pw-alt-modal-content [data-pw-manual-supplier][hidden] {
    display: none !important;
}
.sjr-pw .pw-alt-modal-content .pw-alt-material-fields {
    grid-template-columns: minmax(0, 1fr);
}
.sjr-pw .pw-alt-modal-content .pw-alt-details-body {
    border-top: 0;
}
.sjr-pw .pw-alt-modal-content .pw-alt-master-options {
    border-top: 0;
}
.sjr-pw dialog.pw-alternative-modal .pw-alt-details-body > form[data-pw-alt-form] {
    border-top: 0;
    margin-top: 0;
    padding-top: 0;
}
.sjr-pw .pw-alt-modal-header {
    align-items: center;
    background: linear-gradient(110deg, #eef5ff, #fff 80%);
}
.sjr-pw .pw-alt-header-identity {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}
.sjr-pw .pw-alt-header-icon {
    display: grid;
    place-items: center;
    flex: 0 0 42px;
    height: 42px;
    border-radius: 11px;
    background: #dceafe;
    color: #245bb1;
    font-size: 18px;
}
.sjr-pw .pw-alt-header-identity h2 {
    margin: 0;
    font-size: 19px;
}
@media (max-width: 680px) {
    .sjr-pw dialog.pw-alternative-modal .pw-alt-modal-content {
        padding: 12px;
    }
    .sjr-pw .pw-alt-modal-content .pw-alt-layout {
        grid-template-columns: minmax(0, 1fr);
    }
}
</style>


<style id="pw-material-detail-proposal">
.sjr-pw .pw-material-proposal {
    margin-top: 14px;
    border: 1px solid #d9e4f2;
    border-radius: 12px;
    background: #fff;
    overflow: hidden;
}
.sjr-pw .pw-material-proposal-heading {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 8px 20px;
    padding: 12px 14px;
    background: #eef4fc;
}
.sjr-pw .pw-material-proposal-heading h3 {
    margin: 0 0 4px;
    color: #183357;
    font-size: 15px;
    font-weight: 750;
}
.sjr-pw .pw-material-proposal-status {
    display: inline-block;
    padding: 2px 7px;
    border-radius: 5px;
    background: #e5edf8;
    color: #344e72;
    font-size: 11px;
    font-weight: 650;
}
.sjr-pw .pw-material-proposal-status[data-status="pending"] { background: #fff0cf; color: #794600; }
.sjr-pw .pw-material-proposal-status[data-status="approved"] { background: #e7f6ed; color: #17603a; }
.sjr-pw .pw-material-proposal-status[data-status="rejected"] { background: #fcebec; color: #9d2434; }
.sjr-pw .pw-material-proposal-price { text-align: end; }
.sjr-pw .pw-material-proposal-price > span,
.sjr-pw .pw-material-proposal-price small {
    display: block;
    color: #526782;
    font-size: 11px;
}
.sjr-pw .pw-material-proposal-price > strong {
    display: block;
    color: #183357;
    font-size: 20px;
    font-variant-numeric: tabular-nums;
    line-height: 1.2;
}
.sjr-pw .pw-material-proposal-main {
    display: grid;
    grid-template-columns: minmax(0, 3fr) minmax(0, 2fr);
    gap: 10px 20px;
    padding: 10px 14px;
    margin: 0;
}
.sjr-pw .pw-material-proposal-main dt { color: #526782; font-size: 11px; font-weight: 650; }
.sjr-pw .pw-material-proposal-main dd { margin: 2px 0 0; color: #183357; overflow-wrap: anywhere; }
.sjr-pw .pw-material-proposal-main dd span { display: block; color: #435b79; font-size: 12px; white-space: pre-line; }
.sjr-pw .pw-material-proposal-foot {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 3px 14px;
    padding: 8px 14px;
    border-top: 1px solid #e3eaf4;
    color: #435b79;
    font-size: 12px;
    overflow-wrap: anywhere;
}
.sjr-pw .pw-material-proposal-foot strong { margin-inline-end: 5px; color: #183357; }
.sjr-pw .pw-material-proposal-foot time { white-space: nowrap; }
.sjr-pw .pw-material-proposal-decision { flex-basis: 100%; }
@media (max-width: 580px) {
    .sjr-pw .pw-material-proposal-main { grid-template-columns: minmax(0, 1fr); }
    .sjr-pw .pw-material-proposal-price { text-align: start; }
}
/* Shared proposal header and new-material offer body. */
.sjr-pw .pw-material-proposal.pw-submitted-offer {
    border-color: #ccdbee;
    box-shadow: 0 5px 16px #1635570b;
}
.sjr-pw .pw-material-proposal .pw-material-proposal-heading {
    padding: 17px 18px;
    gap: 12px 18px;
    background: linear-gradient(115deg, #142a48 0%, #204875 100%);
}
.sjr-pw .pw-material-proposal .pw-material-proposal-heading h3 {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 8px;
    color: #fff;
    font-size: 17px;
}
.sjr-pw .pw-material-proposal .pw-material-proposal-heading h3 i { color: #9fcbff; }
.sjr-pw .pw-material-proposal .pw-material-proposal-price {
    padding-inline-start: 16px;
    border-inline-start: 1px solid #ffffff42;
}
.sjr-pw .pw-material-proposal .pw-material-proposal-price > strong { color: #fff; font-size: 25px; }
.sjr-pw .pw-material-proposal .pw-material-proposal-price > span,
.sjr-pw .pw-material-proposal .pw-material-proposal-price > small { color: #d6e6fa; }
.sjr-pw .pw-material-proposal .pw-material-proposal-status { padding: 4px 8px; }
.sjr-pw .pw-submitted-offer .pw-material-proposal-main {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px 18px;
    padding: 13px 18px;
}
.sjr-pw .pw-submitted-offer .pw-material-proposal-main > div {
    padding: 10px 12px;
    background: #f4f7fc;
    border-radius: 8px;
}
.sjr-pw .pw-submitted-offer .pw-material-proposal-main dd strong { font-size: 15px; }
.sjr-pw .pw-submitted-offer .pw-material-proposal-main dd span { margin-top: 3px; }
.sjr-pw .pw-submitted-offer .pw-material-proposal-main dd i { color: #456b99; margin-inline-end: 4px; }
.sjr-pw .pw-submitted-offer .pw-material-proposal-foot {
    padding: 10px 18px;
    background: #f7f9fd;
}
@media (max-width: 580px) {
    .sjr-pw .pw-submitted-offer .pw-material-proposal-main { grid-template-columns: minmax(0, 1fr); }
    .sjr-pw .pw-material-proposal .pw-material-proposal-price {
        width: 100%;
        padding: 8px 0 0;
        border-inline-start: 0;
        border-top: 1px solid #ffffff42;
        text-align: start;
    }
}
.sjr-pw .pw-offer-edit { margin-top: 12px; }
.sjr-pw .pw-offer-edit > summary {
    display: flex;
    align-items: center;
    gap: 8px;
    width: fit-content;
    min-height: 38px;
    margin-inline-start: auto;
    padding: 6px 12px;
    border: 1px solid #c5d8ef;
    border-radius: 8px;
    background: #f8fbff;
    color: #194581;
    font-size: 13px;
    font-weight: 650;
    list-style: none;
    cursor: pointer;
}
.sjr-pw .pw-offer-edit > summary::-webkit-details-marker { display: none; }
.sjr-pw .pw-offer-edit > summary:hover { background: #eaf2ff; border-color: #99b5dd; }
.sjr-pw .pw-offer-edit > summary:focus-visible { outline: 2px solid #245bc9; outline-offset: 2px; }
.sjr-pw .pw-offer-edit:not([open]) > summary .pw-offer-edit-open,
.sjr-pw .pw-offer-edit[open] > summary .pw-offer-edit-closed { display: none; }

.sjr-pw dialog#pw-material-modal [data-pw-new-material] .pw-material-hero-bottom.is-new-request {
    border: 1px solid #dbe5f2 !important;
    border-radius: 12px;
    padding: 13px 15px !important;
    background: #fff !important;
}
.sjr-pw dialog#pw-material-modal [data-pw-new-material] .pw-material-panel-heading {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
}
.sjr-pw [data-pw-new-material] .pw-material-panel-heading h3 { margin: 0; color: #183357; font-size: 18px; }
.sjr-pw [data-pw-new-material] .pw-material-panel-heading small { color: #526782; font-size: 11px; }
.sjr-pw dialog#pw-material-modal [data-pw-new-material] .pw-material-attachments {
    display: grid;
    gap: 8px;
    margin-top: 14px;
    padding-top: 12px;
}
.sjr-pw dialog#pw-material-modal [data-pw-new-material] .pw-material-attachments h4 {
    margin: 0;
    color: #183357;
    font-size: 14px;
    font-weight: 700;
}
.sjr-pw dialog#pw-material-modal [data-pw-new-material] .pw-material-attachments a.pw-request-attachment {
    display: grid;
    grid-template-columns: auto minmax(0, 1fr) auto;
    align-items: center;
    gap: 9px;
    min-height: 36px;
    padding: 3px 0;
    border: 0;
    background: transparent;
    color: #194581;
    white-space: normal;
}
.sjr-pw dialog#pw-material-modal [data-pw-new-material] a.pw-request-attachment > span { margin: 0; }
.sjr-pw [data-pw-new-material] .pw-request-attachment-name {
    display: block;
    color: #183357;
    font-size: 14px;
    font-weight: 400;
    overflow-wrap: anywhere;
}
.sjr-pw [data-pw-new-material] .pw-request-attachment-meta small { display: block; font-size: 12px; }
.sjr-pw [data-pw-new-material] .pw-request-attachment-action { color: #194581; font-size: 13px; white-space: nowrap; }
.sjr-pw .pw-new-material-inline .pw-alt-master-options[hidden] { display: none !important; }
.sjr-pw dialog#pw-material-modal .pw-new-material-inline .pw-alt-details-body,
.sjr-pw dialog#pw-material-modal .pw-new-material-inline form[data-pw-alt-form] {
    border: 0;
    margin: 0;
    padding: 0;
}
.sjr-pw .pw-new-material-inline { margin-top: 12px; padding: 0; }
.sjr-pw dialog#pw-material-modal .pw-new-offer-card {
    --pw-offer-gutter: 16px;
    padding: 0 var(--pw-offer-gutter);
    border: 1px solid #dbe5f2;
    border-radius: 12px;
    background: #fff;
    overflow: hidden;
}
.sjr-pw .pw-new-offer-heading {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0 calc(-1 * var(--pw-offer-gutter)) 12px;
    padding: 10px var(--pw-offer-gutter);
    border-bottom: 1px solid #e1eaf5;
    background: #eef4fc;
}
.sjr-pw .pw-new-offer-heading > span {
    display: grid;
    place-items: center;
    flex: 0 0 30px;
    height: 30px;
    border-radius: 8px;
    background: #dceafe;
    color: #245bb1;
}
.sjr-pw dialog#pw-material-modal .pw-new-offer-heading h3 {
    margin: 0;
    color: #183357;
    font-size: 15px;
    font-weight: 750;
}
.sjr-pw dialog#pw-material-modal .pw-new-offer-card .pw-alt-layout {
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: 10px 16px;
}
.sjr-pw dialog#pw-material-modal .pw-new-offer-card .pw-alt-column {
    padding: 0;
    border: 0;
    background: transparent;
    box-shadow: none;
}
.sjr-pw dialog#pw-material-modal .pw-new-offer-card .pw-alt-column .pw-fields { gap: 9px; }
.sjr-pw dialog#pw-material-modal .pw-new-offer-card .pw-alt-column textarea {
    box-sizing: border-box;
    height: 64px;
    min-height: 64px;
}
.sjr-pw dialog#pw-material-modal .pw-new-offer-card .pw-alt-full {
    margin: 0;
}
.sjr-pw dialog#pw-material-modal .pw-new-offer-card .pw-alt-full > textarea {
    min-height: 60px;
}
.sjr-pw .pw-new-material-inline { margin-top: 12px; padding: 0; }
.sjr-pw .pw-new-offer-card .pw-new-material-submit {
    display: flex;
    justify-content: flex-end;
    margin: 12px calc(-1 * var(--pw-offer-gutter)) 0;
    padding: 9px var(--pw-offer-gutter);
    border-top: 1px solid #e4edf7;
    background: #f6f9fd;
}
.sjr-pw .pw-new-material-submit button {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border: 1px solid #245bc9;
    border-radius: 8px;
    background: #245bc9;
    color: #fff;
    font-weight: 650;
}
.sjr-pw .pw-new-material-submit button:hover { background: #1c4aa8; }
@media (max-width: 640px) {
    .sjr-pw dialog#pw-material-modal .pw-new-offer-card { --pw-offer-gutter: 12px; }
    .sjr-pw dialog#pw-material-modal .pw-new-offer-card .pw-alt-layout { grid-template-columns: minmax(0, 1fr); }
}
</style>

@endsection

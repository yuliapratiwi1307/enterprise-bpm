@extends('layouts.app')
@section('title', 'Job Workspace — Enterprise BPM')
@section('eyebrow', 'Workspace')
@section('page-title', 'Job Workspace')
@section('page-description', 'Pusat pengelolaan project yang diterima dari Marketing.')
@section('content')
{{-- SJR_UNIFIED_PRODUCTION_V3 --}}
<div id="sjr-unified-production" data-sjr-draft-saved="{{ session('sjr_technical_item') }}" data-preserve-svg>
<style>
@scope (#sjr-unified-production) {

:scope{font-family:Inter,-apple-system,BlinkMacSystemFont,"Segoe UI",Arial,sans-serif;color:#172742;background:#f2f5fb;font-size:13px}*{box-sizing:border-box}:scope{margin:0}a{color:#2563c5;text-decoration:none}button,input{font:inherit}button{cursor:pointer}.app{display:flex;min-height:100vh}.side{width:222px;flex-shrink:0;background:#10203e;color:#b6c4d9;padding:24px 16px;display:flex;flex-direction:column;position:sticky;top:0;height:100vh}.brand{display:flex;gap:12px;align-items:center;color:#fff;font-weight:760;font-size:15px}.logo{background:#3279ed;color:#fff;width:38px;height:38px;display:grid;place-items:center;border-radius:11px;font-size:17px}.brand small{display:block;color:#91a5c4;font-size:11px;font-weight:400;margin-top:3px}.menu-label{font-size:10px;letter-spacing:2px;font-weight:800;margin:36px 11px 12px;color:#849dbe}.nav{display:flex;gap:11px;align-items:center;padding:13px;border-radius:9px;color:#b9c9e0;font-size:12px;font-weight:700}.nav.active,.nav:hover{background:#263f67;color:#fff}.side-foot{margin-top:auto;padding:16px 10px 0;border-top:1px solid #2c4061;color:#8399ba;font-size:10px;line-height:1.8}.main{min-width:0;flex:1}.header{background:#fff;height:66px;border-bottom:1px solid #e0e7f3;display:flex;justify-content:space-between;align-items:center;padding:0 28px}.header strong{display:block;font-size:13px}.header small{font-size:11px;color:#71839f}.header-tag{border-radius:999px;color:#2864bf;background:#e9f2ff;font-size:10px;padding:7px 12px;font-weight:800}.content{padding:25px 28px 60px;max-width:1570px;margin:0 auto}.eyebrow{font-size:10px;color:#2469e3;letter-spacing:2.3px;font-weight:850;text-transform:uppercase}.pagehead{display:flex;align-items:end;justify-content:space-between;gap:16px;margin-bottom:20px}h1{font-size:27px;letter-spacing:-.8px;margin:7px 0 5px;line-height:1.15}h2{font-size:15px;margin:0;color:#172742}h3{font-size:13px;margin:0}p{line-height:1.6}.sub{color:#7286a2;font-size:12px;margin:0}.muted{color:#6b7e9a;font-size:11px}.card{background:white;border:1px solid #dbe5f4;border-radius:13px;padding:19px;margin-bottom:14px}.section-title{display:flex;align-items:center;gap:10px;margin-bottom:18px}.iconbox{width:32px;height:32px;border-radius:10px;display:grid;place-items:center;background:#e9f2ff;color:#2769d1;font-size:16px;flex-shrink:0}.kpi-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin:18px 0}.kpi{display:flex;gap:13px;align-items:center;background:#fff;border:1px solid #dce5f4;border-radius:12px;padding:20px}.kpi strong{font-size:24px;display:block}.kpi small{font-size:11px;color:#7587a1}.toolbar{display:flex;gap:10px;justify-content:space-between;margin:17px 0 12px}.search{width:min(460px,100%);border:1px solid #dbe4f2;border-radius:9px;background:#fff;padding:12px 15px;outline:none}.search:focus{border-color:#3478ec;box-shadow:0 0 0 2px #e5efff}.btn{border:1px solid #cbdaf0;border-radius:9px;padding:10px 14px;text-decoration:none;color:#285caf;background:#fff;font-weight:700;font-size:11px;display:inline-flex;align-items:center;justify-content:center;gap:7px}.btn:hover{background:#eff5ff}.table-scroll{overflow-x:auto}.data-table{width:100%;border-collapse:collapse;text-align:left;font-size:12px;min-width:690px}.data-table th{background:#f6f9fd;color:#6c7e99;font-size:10px;font-weight:750;padding:14px 13px;border-bottom:1px solid #e3ebf7;white-space:nowrap}.data-table td{padding:15px 13px;border-bottom:1px solid #e9eef7;vertical-align:middle}.data-table tbody tr:hover{background:#f8faff}.data-table tbody tr:last-child td{border-bottom:0}.data-table .strong{font-weight:750}.pill{display:inline-flex;align-items:center;gap:5px;border-radius:999px;background:#eaf3ff;color:#2a66bf;padding:7px 10px;font-size:10px;font-weight:700;white-space:nowrap}.pill.amber{background:#fff2dc;color:#a4660c}.pill.green{background:#e7f8ec;color:#168454}.pill.gray{background:#f0f3f8;color:#60738e}.action-icon{display:inline-flex;border:1px solid #cbdcf5;color:#2867c8;border-radius:8px;background:#fff;align-items:center;justify-content:center;width:34px;height:34px;font-size:16px}.action-icon:hover{background:#eff5ff}.two-col{display:grid;grid-template-columns:minmax(0,1.85fr) minmax(320px,1fr);gap:14px;align-items:start}.stat-row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));border-bottom:1px solid #e5ecf6;padding-bottom:14px;margin-bottom:16px}.stat{padding:7px 12px;border-right:1px solid #e4ebf5}.stat:first-child{padding-left:0}.stat:last-child{border:0}.stat label{display:block;color:#7185a5;font-size:10px;margin-bottom:6px}.stat strong{font-size:12px;word-break:break-word}.brief{border-left:3px solid #8eafff;padding:7px 0 7px 14px;line-height:1.65;overflow-wrap:anywhere}.brief p{margin:4px 0}.brief a{word-break:break-word}.item-card{border:1px solid #d8e5f8;border-radius:11px;overflow:hidden;margin:10px 0;background:#fff}.item-card summary{list-style:none;display:flex;align-items:center;gap:14px;padding:12px 13px;cursor:pointer}.item-card summary::-webkit-details-marker{display:none}.item-card summary:hover{background:#f7faff}.thumb{height:62px;width:70px;border:1px solid #dbe5f2;border-radius:8px;object-fit:contain;background:#f6f8fb;flex-shrink:0}.thumb-empty{display:grid;place-items:center;color:#8ea2c2}.item-main{min-width:0;flex:1}.item-main small{display:block;font-size:10px;color:#7489aa;margin:3px 0}.item-main b{font-size:13px}.item-right{text-align:right}.item-right small{display:block;color:#3970c9;margin-top:9px}.item-body{background:#f8faff;border-top:1px solid #e6edf7;padding:16px}.preview-strip{display:flex;gap:9px;flex-wrap:wrap;margin:10px 0 0}.preview-strip img{width:120px;height:90px;object-fit:contain;border-radius:8px;border:1px solid #d8e5f4;background:white}.mini-table{width:100%;border-collapse:collapse;font-size:11px;background:white;border:1px solid #dce6f5}.mini-table th{background:#eef4fc;color:#657d9c;text-align:left;font-size:10px;padding:11px}.mini-table td{border-top:1px solid #e5edf6;padding:11px;overflow-wrap:anywhere}.file-tag{font-size:9px;padding:5px 7px;border-radius:6px;background:#e7f0ff;color:#3664ad;font-weight:800}.doc-row{display:flex;justify-content:space-between;align-items:center;gap:10px;border-bottom:1px solid #e7edf7;padding:13px 0}.doc-row:last-child{border:0}.doc-row strong{font-size:11px;overflow-wrap:anywhere}.doc-row small{display:block;color:#7c8ba3;margin-top:5px}.info-note{padding:13px;border-radius:9px;background:#f0f5ff;color:#3a629d;font-size:11px;line-height:1.6}.empty{padding:28px;text-align:center;color:#788ba7}.foot{text-align:center;color:#8a9bb4;font-size:10px;padding:10px}.count{font-size:11px;color:#7890af}.sidebar-label{color:#7393c5;font-size:11px;font-weight:700;margin-top:10px}@media(max-width:1050px){.side{width:190px}.two-col{grid-template-columns:1fr}.stat-row{grid-template-columns:repeat(2,1fr)}.stat:nth-child(2){border:0}}@media(max-width:700px){.app{display:block}.side{position:static;width:100%;height:auto;padding:12px}.side .menu-label,.side-foot{display:none}.side .nav{padding:6px 10px}.header{height:auto;min-height:56px;padding:12px 16px}.content{padding:20px 13px}.kpi-grid{grid-template-columns:1fr}.pagehead{align-items:start}.stat-row{grid-template-columns:1fr 1fr}.header-tag{display:none}}
.review-form{display:grid;gap:12px}.decision{display:flex;align-items:start;gap:10px;padding:12px;border:1px solid #dbe5f4;border-radius:9px;cursor:pointer}.decision:has(input:checked){background:#eff6ff;border-color:#8db8fa}.decision input{margin-top:3px;accent-color:#2563eb}.decision span{font-weight:700}.decision small{display:block;font-weight:400;color:#71839f;margin-top:5px;line-height:1.5}.review-textarea{width:100%;border:1px solid #cfdaed;border-radius:9px;padding:12px;font:inherit;resize:vertical;min-height:85px}.review-button{border:0;background:#2d69d8;color:white;border-radius:9px;padding:12px 16px;font-weight:750;cursor:pointer}.review-button:hover{background:#2057bd}.notice-success{background:#e7f7ed;border:1px solid #b8e5c8;border-radius:9px;padding:12px;color:#116c3b;margin-bottom:13px}.notice-error{background:#fff1f1;border:1px solid #ffd0d0;color:#b42335;border-radius:9px;padding:12px;margin-bottom:13px}.review-history{border-left:2px solid #c5d9f7;margin:10px 0 0 6px;padding:0 0 0 14px}.review-event{margin:0 0 18px;position:relative}.review-event:before{content:'';position:absolute;left:-21px;top:4px;width:10px;height:10px;border:2px solid white;border-radius:50%;background:#377bf1;box-shadow:0 0 0 1px #a6c7fb}.review-event p{margin:4px 0 0}.readonly-note{padding:13px;border-radius:9px;background:#f4f7fb;color:#5e738f;font-size:11px}
.tech-item{border:1px solid #dbe5f4;border-radius:11px;overflow:hidden;margin-bottom:12px;background:#fff}
.tech-item summary{list-style:none;cursor:pointer;display:flex;justify-content:space-between;align-items:center;gap:10px;background:#f6f9fe;padding:15px}
.tech-item summary::-webkit-details-marker{display:none}.tech-item summary b{display:block}.tech-item summary small{display:block;color:#7286a2;margin-top:4px}.tech-form{padding:16px;display:grid;gap:15px}
.tech-form h3{margin:2px 0 8px}.tech-table{width:100%;border-collapse:collapse}.tech-table th{font-size:10px;color:#71839f;background:#f3f7fd;text-align:left;padding:10px 7px}.tech-table td{padding:7px 4px;border-bottom:1px solid #e7edf7}
.tech-field{border:1px solid #cbd9ec;border-radius:7px;padding:9px 8px;width:100%;min-width:0;background:#fff;font:inherit}
.tech-field:focus{outline:2px solid #bcd4fc;border-color:#5d95f1}.tech-form textarea{min-height:75px;resize:vertical}
.tech-add{border:1px solid #cbdaf0;border-radius:7px;background:#fff;color:#2d69d8;padding:8px 11px;font-weight:650;cursor:pointer}
.tech-remove{border:1px solid #f3cbd1;color:#bb334e;background:#fff;border-radius:7px;padding:8px;cursor:pointer}
.tech-two{display:grid;grid-template-columns:180px 1fr;gap:12px}.tech-foot{display:flex;justify-content:flex-end;align-items:center;gap:10px}
.tech-foot small{color:#7286a2}.tech-saved{color:#13734b;font-weight:700;font-size:11px}
@media(max-width:720px){.tech-two{grid-template-columns:1fr}.tech-table{min-width:620px}}
.inline-tech{margin-top:20px;padding:18px;border:1px solid #d5e3f8;background:#f8fbff;border-radius:11px}.inline-tech-head{display:flex;justify-content:space-between;gap:12px;align-items:center;margin-bottom:14px}.inline-tech-head h3{font-size:13px}.tech-overview{display:flex;flex-wrap:wrap;gap:12px;justify-content:space-between;background:#f6f9ff;border:1px solid #e0eafb;border-radius:8px;padding:10px 12px;margin-bottom:13px;color:#5a7297;font-size:11px}.tech-total-line{text-align:right;padding:12px 2px;font-size:12px}.tech-total-line strong{font-size:14px;color:#153a75}.tech-subtotal{white-space:nowrap;font-weight:700;color:#264b7f;font-size:11px}.tech-table:has([data-rows="processes"]){min-width:940px}.tech-table:has([data-rows="processes"]) td:nth-child(5){min-width:125px}.tech-table:has([data-rows="processes"]) td:nth-child(6){min-width:110px}.inline-tech .tech-form{padding:0;background:transparent;border:0}.inline-tech .tech-form>div{margin-bottom:16px}.inline-tech .tech-form>div:last-child{margin-bottom:0}
/* V5.8.1: simplified material and process inputs; legacy JSON remains compatible. */
.two-col > div,.two-col section,.item-card,.item-body,.inline-tech,.tech-form,.tech-form > div{min-width:0;max-width:100%}
.inline-tech{width:100%;padding:16px;overflow:hidden}
.inline-tech-head{min-width:0;flex-wrap:wrap}
.inline-tech .tech-form{display:flex;flex-direction:column;gap:17px;min-width:0}
.inline-tech .tech-form>div{width:100%;margin-bottom:0;min-width:0}
.inline-tech .table-scroll{width:100%;max-width:100%;overflow:visible}
.inline-tech .tech-table,.inline-tech .tech-table:has([data-rows="processes"]){display:block;width:100%;max-width:100%;min-width:0;border:0;background:transparent}
.inline-tech .tech-table thead{display:none}
.inline-tech .tech-table tbody{display:grid;gap:10px;width:100%}
.inline-tech .tech-table tbody tr{position:relative;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px 12px;padding:13px 46px 13px 13px;border:1px solid #dce7f7;border-radius:10px;background:#fff;min-width:0}
.inline-tech .tech-table tbody td,.inline-tech .tech-table:has([data-rows="processes"]) td:nth-child(5),.inline-tech .tech-table:has([data-rows="processes"]) td:nth-child(6){display:flex;flex-direction:column;gap:5px;min-width:0;width:100%;padding:0;border:0;align-items:stretch}
.inline-tech .tech-table tbody td::before{content:'';font-size:10px;font-weight:750;color:#6a7f9e}
.inline-tech .tech-table tbody[data-rows="materials"] td:nth-child(1)::before{content:'Material'}
.inline-tech .tech-table tbody[data-rows="materials"] td:nth-child(2)::before{content:'Ukuran'}
.inline-tech .tech-table tbody[data-rows="materials"] td:nth-child(3)::before{content:'Jumlah'}



.inline-tech .tech-table tbody[data-rows="processes"] tr{grid-template-columns:repeat(2,minmax(0,1fr))}
.inline-tech .tech-table tbody[data-rows="processes"] td:nth-child(1)::before{content:'Proses / Jasa'}
.inline-tech .tech-table tbody[data-rows="processes"] td:nth-child(2)::before{content:'Deskripsi'}
.inline-tech .tech-table tbody[data-rows="processes"] td:nth-child(3)::before{content:'Jumlah'}
.inline-tech .tech-table tbody[data-rows="processes"] td:nth-child(4)::before{content:'Harga (Rp)'}




.inline-tech .tech-table tbody tr td:last-child{position:absolute;right:10px;top:10px;width:auto;padding:0}
.inline-tech .tech-table tbody tr td:last-child::before{display:none}
.inline-tech .tech-table tbody .tech-subtotal{display:flex;justify-content:center;min-height:35px;padding:8px 10px!important;border:1px solid #dce7f7;border-radius:7px;background:#f4f8ff;white-space:nowrap}
.inline-tech .tech-table tbody .tech-subtotal::before{display:block}
.inline-tech .tech-field{box-sizing:border-box;display:block;width:100%;max-width:100%;min-width:0;height:36px;padding:8px 10px}
.inline-tech textarea.tech-field{height:auto;min-height:100px;resize:vertical}
.inline-tech .tech-two{grid-template-columns:minmax(0,160px) minmax(0,1fr);gap:12px}
.inline-tech .tech-two label{display:block;min-width:0;font-size:11px;font-weight:650;color:#496080}
.inline-tech .tech-two label .tech-field{margin-top:7px}
.inline-tech .tech-foot{display:flex;align-items:center;flex-wrap:wrap;justify-content:flex-end;gap:10px;padding-top:10px;border-top:1px solid #e2eaf7}
.inline-tech .tech-foot .review-button{max-width:100%;white-space:normal}
.inline-tech .tech-total-line{display:flex;justify-content:flex-end;align-items:center;gap:8px;flex-wrap:wrap;padding:12px 0;border-bottom:1px solid #e3ebf8}
.inline-tech .tech-remove{width:27px;height:27px;display:grid;place-items:center;padding:0}
@media(max-width:850px){.inline-tech .tech-table tbody[data-rows="processes"] tr{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:540px){.inline-tech{padding:11px}.inline-tech .tech-table tbody tr,.inline-tech .tech-table tbody[data-rows="processes"] tr{grid-template-columns:1fr;padding:12px 43px 12px 12px}.inline-tech .tech-two{grid-template-columns:1fr}.inline-tech .tech-foot .review-button{width:100%}}
/* V5.7.5: space Add Material below the boxed material row. */
.inline-tech [data-rows="materials"]{margin-bottom:12px}
.inline-tech [data-add="materials"]{display:inline-flex;align-items:center;margin-top:14px;margin-bottom:2px}
.inline-tech [data-add="processes"]{display:inline-flex;align-items:center;margin-top:14px}
/* V5.7.6: enforce one consistent action column for both row variants. */
.inline-tech .tech-table tbody[data-rows="materials"] tr,
.inline-tech .tech-table tbody[data-rows="processes"] tr{
  position:relative;
  border:1px solid #dce7f7;
  border-radius:10px;
  padding:14px 48px 14px 14px;
  background:#fff;
  column-gap:12px;
  row-gap:11px;
  overflow:visible;
}
.inline-tech .tech-table tbody[data-rows="materials"] tr > td:last-child,
.inline-tech .tech-table tbody[data-rows="processes"] tr > td:last-child{
  position:absolute !important;
  display:block !important;
  box-sizing:border-box !important;
  top:12px !important;
  right:12px !important;
  left:auto !important;
  bottom:auto !important;
  width:28px !important;
  min-width:28px !important;
  max-width:28px !important;
  height:28px !important;
  padding:0 !important;
  margin:0 !important;
  border:0 !important;
  background:transparent !important;
  z-index:1;
}
.inline-tech .tech-table tbody tr > td:last-child::before{display:none !important;content:none !important}
.inline-tech .tech-table tbody tr > td:last-child .tech-remove{
  width:28px;height:28px;display:grid;place-items:center;
  padding:0;margin:0;line-height:1;
}
.inline-tech .tech-table tbody tr > td:not(:last-child){min-width:0}
.inline-tech .tech-table tbody tr > td .tech-field{margin:0}
.inline-tech .tech-table tbody[data-rows="materials"],
.inline-tech .tech-table tbody[data-rows="processes"]{display:grid;gap:12px;margin:0}
.inline-tech .tech-table tbody[data-rows="materials"] + *,
.inline-tech .tech-table tbody[data-rows="processes"] + *{margin-top:0}
.inline-tech button.tech-add[data-add="materials"],
.inline-tech button.tech-add[data-add="processes"]{
  display:inline-flex;align-items:center;justify-content:center;
  margin-top:16px;margin-bottom:0;
  min-height:34px;
}
.inline-tech .tech-form>div > h3{margin:0 0 12px}
.inline-tech .tech-form{gap:22px}
.inline-tech .tech-form>div{margin:0}
@media(max-width:540px){
  .inline-tech .tech-table tbody[data-rows="materials"] tr,
  .inline-tech .tech-table tbody[data-rows="processes"] tr{padding:14px 48px 14px 14px}
}

/* V5.7.7 — clear section hierarchy, compact row actions, uniform separators. */
.inline-tech{padding:0;overflow:hidden;background:#f8fbff}
.inline-tech .inline-tech-head{
  display:flex;align-items:center;justify-content:space-between;gap:12px;
  margin:0;padding:15px 17px;border-bottom:1px solid #d7e5f6;
  background:#edf4ff;
}
.inline-tech .tech-heading-copy{display:flex;align-items:center;gap:9px;min-width:0}
.inline-tech .tech-heading-copy h3{margin:0;font-size:14px;line-height:1.35;color:#18355e;font-weight:750}
.inline-tech .tech-heading-icon{display:grid;place-items:center;width:25px;height:25px;flex:none;border-radius:7px;background:#dceaff;color:#2465c8;font-size:14px}
.inline-tech .tech-form{padding:0 17px 17px;gap:0}
.inline-tech .tech-form > div:not(.tech-foot){padding:18px 0 20px;margin:0;border-bottom:1px solid #d9e5f4}
.inline-tech .tech-form > div:not(.tech-foot) > h3{margin:0 0 13px;font-size:12px;font-weight:750;color:#1e3554}
.inline-tech .tech-form > div.tech-foot{margin:0;padding-top:17px}
.inline-tech .tech-table tbody[data-rows="materials"] tr > td:last-child,
.inline-tech .tech-table tbody[data-rows="processes"] tr > td:last-child{
  top:10px !important;right:10px !important;
  width:22px !important;min-width:22px !important;max-width:22px !important;height:22px !important;
}
.inline-tech .tech-table tbody tr > td:last-child .tech-remove{
  width:22px !important;height:22px !important;border-radius:5px;
  font-size:11px;line-height:1;padding:0 !important;
}
.inline-tech .tech-table tbody[data-rows="materials"] tr,
.inline-tech .tech-table tbody[data-rows="processes"] tr{padding-right:39px}
.inline-tech button.tech-add[data-add="materials"],
.inline-tech button.tech-add[data-add="processes"]{margin-top:14px}
@media(max-width:540px){
  .inline-tech .inline-tech-head{padding:13px 12px}
  .inline-tech .tech-form{padding:0 12px 13px}
  .inline-tech .tech-table tbody[data-rows="materials"] tr,
  .inline-tech .tech-table tbody[data-rows="processes"] tr{padding-right:39px}
}

/* V5.8.1 Dynamic Material Input — applies only to material rows. */
.inline-tech .material-tech-table tbody[data-rows="materials"] .dynamic-material-row{display:block;position:relative;padding:16px 48px 16px 16px}
.inline-tech .material-tech-table tbody[data-rows="materials"] .dynamic-material-content{display:block!important;width:100%;padding:0!important}
.inline-tech .material-tech-table tbody[data-rows="materials"] .dynamic-material-content::before{display:none!important;content:none!important}
.inline-tech .dynamic-material-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin:0 0 12px}
.inline-tech .dynamic-material-grid label{display:block;font-size:11px;font-weight:700;color:#637b9d;min-width:0}
.inline-tech .dynamic-material-grid .tech-field{margin-top:6px}
.inline-tech .legacy-material-spec{padding:8px 10px;margin-bottom:10px;background:#f4f7fe;border-radius:6px;color:#657995;font-size:11px}
.inline-tech .material-tech-table tbody[data-rows="materials"] .dynamic-material-action{position:absolute!important;right:12px!important;top:12px!important;width:28px!important;padding:0!important}
@media(max-width:550px){.inline-tech .dynamic-material-grid{grid-template-columns:1fr}}

.sjr-manual-nesting svg{user-select:none;-webkit-user-select:none}
.sjr-manual-nesting button:disabled{opacity:.45;cursor:not-allowed}
.sjr-manual-nesting [data-piece-id]:active{cursor:grabbing}
@media(max-width:540px){.sjr-manual-nesting{padding:9px!important}.sjr-manual-nesting svg{max-width:100%}}

}
</style>
<style>
.sjr-hp-grid{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(0,1fr);gap:18px;align-items:start;margin:10px 0 18px}.sjr-hp-media{min-width:0}.sjr-hp-figure{margin:0;border:1px solid #d8e5f4;border-radius:10px;overflow:hidden;background:#f0f4f9}.sjr-hp-figure[hidden]{display:none!important}.sjr-hp-image{display:flex;align-items:center;justify-content:center;height:clamp(180px,23vw,290px);padding:8px}.sjr-hp-image img{display:block;width:100%;height:100%;object-fit:contain}.sjr-hp-figure figcaption{display:flex;align-items:center;gap:12px;justify-content:space-between;background:#20364e;color:#fff;padding:9px 12px;font-size:11px}.sjr-hp-figure figcaption span{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.sjr-hp-figure figcaption a{color:#fff;flex-shrink:0}.sjr-hp-info{padding:13px 16px;border:1px solid #e0e8f2;border-radius:10px;background:#fff;min-width:0}.sjr-hp-info h4{font-size:13px;margin:0 0 8px;color:#20364e}.sjr-hp-info dl{margin:0}.sjr-hp-info dl div{padding:10px 0;border-bottom:1px solid #e8eef5}.sjr-hp-info dl div:last-child{border-bottom:0;padding-bottom:0}.sjr-hp-info dt{font-size:11px;color:#657d9c}.sjr-hp-info dd{font-size:13px;font-weight:600;margin:4px 0 0;color:#20364e;overflow-wrap:anywhere}.sjr-hp-nav{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:7px;color:#657d9c;font-size:12px}.sjr-hp-nav button{background:white;border:1px solid #d8e5f4;border-radius:6px;color:#2563eb;padding:2px 12px;cursor:pointer;font-size:18px}.sjr-hp-empty{min-height:180px;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:8px;background:#f0f4f9;border-radius:10px;color:#657d9c}.sjr-hp-empty i{font-size:24px}@media(max-width:760px){.sjr-hp-grid{grid-template-columns:1fr;gap:10px}}
</style>
<script>
document.addEventListener('click',function(e){const btn=e.target.closest('[data-sjr-hp-step]');if(!btn)return;const media=btn.closest('.sjr-hp-media');const frames=Array.from(media.querySelectorAll('[data-sjr-hp-figure]'));if(!frames.length)return;const current=frames.findIndex(f=>!f.hidden);const next=(Math.max(0,current)+Number(btn.dataset.sjrHpStep)+frames.length)%frames.length;frames.forEach((f,i)=>{f.hidden=i!==next});media.querySelector('[data-sjr-hp-count]').textContent=(next+1)+' / '+frames.length;});
</script>
<style>
@scope (#sjr-unified-production) {

details.item-card[open] > summary > img.thumb { display: none !important; }

}
</style>
<style>
@scope (#sjr-unified-production) {

/* MM-05: modal pemilihan material lebih lebar */
@media (min-width: 768px) {
  #mm05PickerModal > div {
    width: 96vw !important;
    max-width: 1800px !important;
  }
}

}
</style>
<style id="sjr-boxicons-compact-css">
@scope (#sjr-unified-production) {

.sjr-cp-toolbar{display:flex!important;flex-direction:column!important;align-items:stretch!important;gap:7px!important;padding:9px 10px!important;background:#eee!important}
.sjr-cp-toolbar .sjr-cp-top,.sjr-cp-toolbar .sjr-cp-actions{display:flex!important;align-items:center!important;flex-wrap:nowrap!important;gap:6px!important;min-width:0}
.sjr-cp-toolbar .sjr-cp-top select{min-width:0!important;width:auto!important;flex:0 1 auto!important;max-width:170px!important;height:31px!important;min-height:31px!important;padding:3px 7px!important;font-size:12px!important}
.sjr-cp-toolbar .sjr-cp-top select:nth-child(1){width:98px!important}
.sjr-cp-toolbar .sjr-cp-top select:nth-child(2){width:116px!important}
.sjr-cp-toolbar .sjr-cp-top select:nth-child(3){width:84px!important}
.sjr-cp-toolbar .sjr-cp-color{display:inline-flex;align-items:center;gap:5px;padding:2px 7px;height:31px;border:1px solid #cbd9ec;border-radius:5px;background:#fff;font-size:11px;white-space:nowrap}
.sjr-cp-toolbar .sjr-cp-color input[type=color]{height:22px!important;width:25px!important;min-height:0!important;padding:1px!important;border:0!important}
.sjr-cp-toolbar .sjr-cp-actions button{width:31px!important;min-width:31px!important;height:31px!important;min-height:31px!important;padding:0!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;font-size:17px!important;line-height:1!important;font-weight:400!important}
.sjr-cp-toolbar .sjr-cp-actions button i{font-size:19px!important;line-height:1!important;font-weight:400!important}
.sjr-cp-toolbar .sjr-cp-actions button:hover{background:#edf3ff!important}
@media(max-width:700px){.sjr-cp-toolbar .sjr-cp-top,.sjr-cp-toolbar .sjr-cp-actions{flex-wrap:wrap!important}}

}
</style>
<style id="sjr-ui-v6-stage1-css">
@scope (#sjr-unified-production) {

.sjr-v6-tabs{display:flex;gap:8px;flex-wrap:wrap;margin:14px 0;padding:9px;background:#edf3fd;border:1px solid #d8e5f6;border-radius:12px}
.sjr-v6-tab{border:1px solid #cbdaf0;background:#fff;color:#254b7d;border-radius:9px;padding:11px 16px;font-weight:750;min-width:105px}
.sjr-v6-tab[aria-selected="true"]{background:#205ec2;border-color:#205ec2;color:#fff}
:scope.sjr-v6-ready .item-card.sjr-v6-inactive{display:none!important}
:scope.sjr-v6-ready .item-card.sjr-v6-active>summary{background:#eaf2ff}
.sjr-v6-quicknav{display:flex;gap:7px;flex-wrap:wrap;margin:10px 0 14px;padding:10px;border:1px solid #d9e5f6;background:#fff;border-radius:9px}
.sjr-v6-quicknav button{background:#f4f8ff;border:1px solid #d6e3f5;border-radius:7px;padding:8px 11px;color:#244b80;font-weight:650}
:scope.sjr-v6-ready .item-card.sjr-v6-active .tech-foot{position:sticky;bottom:0;z-index:30;background:#fff;padding:12px 14px!important;border:1px solid #c9d9ef;border-radius:10px;box-shadow:0 -4px 18px rgba(17,46,88,.10)}
.sjr-v6-dirty{color:#9a5b12;font-weight:700;font-size:11px}
@media(max-width:650px){.sjr-v6-tab{flex:1;min-width:75px}:scope.sjr-v6-ready .item-card.sjr-v6-active .tech-foot{bottom:0}}

}
</style>
<style id="sjr-ui-v6-stage2-css">
@scope (#sjr-unified-production) {

/* SJR_UI_V6_STAGE2: reference-inspired white outlined tabs */
.sjr-v6-tabs{background:#f8faff!important;border:1px solid #e5ebf5!important;border-radius:14px!important;padding:8px 9px 0!important;gap:3px!important}
.sjr-v6-tab{border:1px solid transparent!important;border-bottom:0!important;border-radius:12px 12px 0 0!important;background:transparent!important;color:#44546d!important;padding:12px 16px!important;box-shadow:none!important;min-width:0!important}
.sjr-v6-tab[aria-selected="true"]{background:white!important;color:#387ca3!important;border-color:#e4eaf2!important;box-shadow:0 -2px 10px rgba(25,55,90,.035)!important}
:scope.sjr-v6-ready .sjr-v6-quicknav{display:none!important}
.sjr-v6-subtabs,.sjr-v6-material-tabs{display:flex;align-items:stretch;gap:3px;overflow-x:auto;max-width:100%;padding:8px 8px 0;background:#f8faff;border:1px solid #e5ebf5;border-radius:13px 13px 0 0;scrollbar-width:thin;margin:12px 0 0}
.sjr-v6-subtab,.sjr-v6-material-tab{appearance:none;flex:0 0 auto;display:inline-flex;align-items:center;gap:8px;white-space:nowrap;background:transparent;border:1px solid transparent;border-bottom:0;border-radius:11px 11px 0 0;padding:12px 15px;color:#43516a;font:inherit;font-size:13px;font-weight:650;cursor:pointer}
.sjr-v6-subtab[aria-selected="true"],.sjr-v6-material-tab[aria-selected="true"]{background:#fff;color:#337da5;border-color:#e1e8f0;box-shadow:0 -2px 10px rgba(30,70,110,.035)}
.sjr-v6-subtab:focus-visible,.sjr-v6-material-tab:focus-visible{outline:2px solid #3578cc;outline-offset:-3px}
.sjr-v6-subtab-icon{font-size:16px;line-height:1;opacity:.8}
:scope.sjr-v6-ready .sjr-v6-section-hidden{display:none!important}
:scope.sjr-v6-ready .dynamic-material-row.sjr-v6-material-hidden{display:none!important}
.sjr-v6-material-tabs .sjr-v6-add-material{margin-left:auto;color:#205ec2;font-weight:750}
.sjr-v6-material-tabs .sjr-v6-material-tab[aria-selected="true"]{color:#337da5}
:scope.sjr-v6-ready .dynamic-material-section>.table-scroll{margin-top:0;border:1px solid #e5ebf5;border-top:0;border-radius:0 0 12px 12px}
:scope.sjr-v6-ready .dynamic-material-section>h3{margin-bottom:4px}
:scope.sjr-v6-ready .dynamic-material-section>[data-add="materials"]{display:none!important}
:scope.sjr-v6-ready .tech-foot{position:sticky!important;bottom:0!important;z-index:35!important;background:#fff!important;padding:12px!important;border:1px solid #d8e5f3!important;border-radius:10px!important;box-shadow:0 -4px 18px rgba(17,46,88,.10)!important}
@media(max-width:650px){.sjr-v6-subtab,.sjr-v6-material-tab{padding:11px 12px;font-size:12px}}

}
</style>
<style id="sjr-ui-v6-tabs-menyatu-css">
@scope (#sjr-unified-production) {

/* SJR_UI_V6_TABS_MENYATU_V1: one unified visual panel, no duplicated cards */
.sjr-v6-unified-workspace{background:#fff;border:1px solid #dce6f4;border-radius:16px;overflow:hidden;margin:14px 0;min-width:0}
.sjr-v6-unified-workspace>.sjr-v6-tabs{margin:0!important;border:0!important;border-bottom:1px solid #e2e9f3!important;border-radius:0!important;padding:12px 12px 0!important;background:#f7f9fd!important;gap:4px!important;flex-wrap:nowrap!important;overflow-x:auto!important;scrollbar-width:thin}
.sjr-v6-unified-workspace>.sjr-v6-tabs>.sjr-v6-tab{white-space:nowrap!important;flex:0 0 auto!important;border-radius:12px 12px 0 0!important;padding:14px 18px!important}
.sjr-v6-unified-workspace>.sjr-v6-tabs>.sjr-v6-tab[aria-selected="true"]{position:relative!important;background:#fff!important;border:1px solid #dce6f4!important;border-bottom:1px solid #fff!important;margin-bottom:-1px!important;color:#367fa7!important;z-index:1}
.sjr-v6-unified-workspace>details.item-card{border:0!important;border-radius:0!important;margin:0!important;overflow:visible!important;box-shadow:none!important;background:#fff!important}
.sjr-v6-unified-workspace>details.item-card>summary{border:0!important;border-radius:0!important;background:#fff!important;padding:18px 20px!important}
.sjr-v6-unified-workspace>details.item-card>.item-body{border-top:1px solid #e8eef6!important;background:#fff!important;padding:18px 20px!important}
.sjr-v6-unified-workspace .sjr-v6-subtabs{margin:14px 0 0!important;border-radius:12px 12px 0 0!important;border-bottom:1px solid #e5ebf5!important}
.sjr-v6-unified-workspace .sjr-v6-subtabs+.dynamic-material-section{margin-top:0!important}
.sjr-v6-unified-workspace .sjr-v6-material-tabs{margin:12px 0 0!important;border-radius:12px 12px 0 0!important}
.sjr-v6-unified-workspace :scope.sjr-v6-ready .tech-foot{max-width:100%}
@media(max-width:650px){.sjr-v6-unified-workspace>.sjr-v6-tabs>.sjr-v6-tab{padding:12px!important}.sjr-v6-unified-workspace>details.item-card>.item-body{padding:12px!important}}

}
</style>
<style id="sjr-v6-scrollbar-fix">
@scope (#sjr-unified-production) {

/* SJR UI V6: tab Item tanpa scrollbar vertikal */
.sjr-v6-unified-workspace .sjr-v6-tabs {
    overflow-x: auto !important;
    overflow-y: hidden !important;
}

}
</style>
<style id="sjr-v6-parent-child-visual-v1">
@scope (#sjr-unified-production) {

/* SJR V6: layout parent sesuai screenshot 1 */
.sjr-v6-unified-workspace .sjr-v6-subtabs {
  display:flex!important;
  align-items:center!important;
  gap:7px!important;
  padding:8px 0 0!important;
  margin:0!important;
  background:transparent!important;
  border:0!important;
  border-radius:0!important;
  overflow-x:auto!important;
  overflow-y:hidden!important;
  scrollbar-width:none!important;
}
.sjr-v6-unified-workspace .sjr-v6-subtabs::-webkit-scrollbar {
  display:none!important;
}
.sjr-v6-unified-workspace .sjr-v6-subtabs .sjr-v6-subtab {
  border:1px solid transparent!important;
  border-radius:8px!important;
  padding:12px 17px!important;
  background:transparent!important;
  color:#375477!important;
  font-size:13px!important;
  font-weight:750!important;
  box-shadow:none!important;
  white-space:nowrap!important;
}
.sjr-v6-unified-workspace .sjr-v6-subtabs .sjr-v6-subtab[aria-selected="true"] {
  background:#245eaa!important;
  color:#fff!important;
  border-color:#245eaa!important;
  box-shadow:0 2px 6px #17447726!important;
}
.sjr-v6-unified-workspace .sjr-v6-material-tabs {
  display:flex!important;
  align-items:stretch!important;
  gap:4px!important;
  margin:15px 0 0!important;
  padding:7px 7px 0!important;
  background:#f8fafc!important;
  border:1px solid #e1e8f2!important;
  border-bottom:1px solid #dbe5f1!important;
  border-radius:10px 10px 0 0!important;
  overflow-x:auto!important;
  overflow-y:hidden!important;
}
.sjr-v6-unified-workspace .sjr-v6-material-tabs .sjr-v6-material-tab {
  padding:10px 13px!important;
  border:1px solid transparent!important;
  border-bottom:0!important;
  border-radius:8px 8px 0 0!important;
  background:transparent!important;
  color:#61748d!important;
  font-size:11px!important;
  font-weight:650!important;
  box-shadow:none!important;
}
.sjr-v6-unified-workspace .sjr-v6-material-tabs .sjr-v6-material-tab[aria-selected="true"] {
  background:#fff!important;
  color:#245eaa!important;
  border-color:#dbe5f1!important;
}
.sjr-v6-unified-workspace .sjr-v6-material-tabs .sjr-v6-add-material {
  color:#245eaa!important;
  font-weight:750!important;
}

}
</style>
<style id='sjr-v6-compact-header-tabs'>
@scope (#sjr-unified-production) {

/* SJR_V6_COMPACT_TABS_IN_HEADER_V1 */
.sjr-v6-unified-workspace .inline-tech-head {
  display: flex !important;
  flex-wrap: wrap !important;
  align-items: center !important;
  gap: 8px 12px !important;
  margin-bottom: 0 !important;
}

.sjr-v6-unified-workspace .inline-tech-head > .sjr-v6-subtabs {
  order: 3 !important;
  flex: 0 0 100% !important;
  width: 100% !important;
  display: flex !important;
  flex-wrap: wrap !important;
  align-items: center !important;
  justify-content: flex-start !important;
  gap: 4px !important;
  padding: 2px 0 0 !important;
  margin: 0 !important;
  background: transparent !important;
  border: 0 !important;
  border-radius: 0 !important;
  overflow: visible !important;
  box-shadow: none !important;
}

.sjr-v6-unified-workspace .inline-tech-head .sjr-v6-subtab {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  gap: 5px !important;
  flex: 0 0 auto !important;
  width: auto !important;
  min-height: 29px !important;
  padding: 5px 10px !important;
  margin: 0 !important;
  border: 0 !important;
  border-radius: 7px !important;
  background: transparent !important;
  color: #3e5578 !important;
  font-size: 11px !important;
  font-weight: 700 !important;
  line-height: 1.3 !important;
  box-shadow: none !important;
}

.sjr-v6-unified-workspace .inline-tech-head
.sjr-v6-subtab[aria-selected="true"] {
  background: #d6e8ff !important;
  color: #205a9e !important;
}

.sjr-v6-unified-workspace .inline-tech-head
.sjr-v6-subtab:hover {
  background: #dfeafb !important;
}

.sjr-v6-unified-workspace .inline-tech-head
.sjr-v6-subtab:focus-visible {
  outline: 2px solid #2563eb !important;
  outline-offset: 2px !important;
}

.sjr-v6-unified-workspace .inline-tech-head
.sjr-v6-subtab-icon {
  font-size: 12px !important;
  line-height: 1 !important;
}

}
</style>
<style id="sjr-v6-compact-item-tabs">
@scope (#sjr-unified-production) {

/* SJR_V6_COMPACT_ITEM_TABS_V1 */

.sjr-v6-unified-workspace .sjr-v6-tabs {
    display: flex !important;
    align-items: flex-end !important;
    gap: 4px !important;
    min-height: 0 !important;
    padding: 8px 12px 0 !important;
    margin: 0 !important;
    overflow-x: auto !important;
    overflow-y: hidden !important;
    background: #f6f8fc !important;
    border-bottom: 1px solid #dce6f4 !important;
}

.sjr-v6-unified-workspace .sjr-v6-tabs .sjr-v6-tab {
    flex: 0 0 auto !important;
    width: auto !important;
    min-height: 0 !important;
    padding: 9px 14px !important;
    margin: 0 !important;
    font-size: 12px !important;
    font-weight: 650 !important;
    line-height: 1.3 !important;
    border-radius: 9px 9px 0 0 !important;
    box-shadow: none !important;
}

.sjr-v6-unified-workspace .sjr-v6-tabs
.sjr-v6-tab[aria-selected="true"] {
    background: #ffffff !important;
    color: #2875ad !important;
    border: 1px solid #dce6f4 !important;
    border-bottom: 1px solid #ffffff !important;
}

.sjr-v6-unified-workspace .sjr-v6-tabs
.sjr-v6-tab[aria-selected="false"] {
    background: transparent !important;
    color: #44546e !important;
    border: 1px solid transparent !important;
}

.sjr-v6-unified-workspace .sjr-v6-tabs
.sjr-v6-tab:hover {
    color: #2563a6 !important;
    background: #eaf2ff !important;
}

.sjr-v6-unified-workspace .sjr-v6-tabs
.sjr-v6-tab:focus-visible {
    outline: 2px solid #2563eb !important;
    outline-offset: -2px !important;
}

}
</style>
<style id="sjr-v6-material-dropdown-nav">
@scope (#sjr-unified-production) {

/* SJR_V6_MATERIAL_DROPDOWN_NAV_V1 */

.sjr-v6-material-tabs.sjr-material-nav-ready {
    display: none !important;
}

.sjr-material-dropdown-nav {
    display: flex;
    align-items: end;
    gap: 9px;
    width: 100%;
    min-width: 0;
    padding: 12px;
    margin: 0;
    border: 1px solid #d9e5f6;
    border-bottom: 0;
    border-radius: 10px 10px 0 0;
    background: #f5f8fd;
}

.sjr-material-dropdown-main {
    flex: 1;
    min-width: 0;
}

.sjr-material-dropdown-label {
    display: block;
    margin-bottom: 5px;
    font-size: 10px;
    font-weight: 750;
    color: #617998;
}

.sjr-material-dropdown-select {
    display: block;
    width: 100%;
    min-width: 0;
    height: 36px;
    padding: 7px 11px;
    border: 1px solid #cbdcf2;
    border-radius: 7px;
    background: white;
    color: #1e3557;
    font-size: 12px;
    font-weight: 650;
    outline: none;
}

.sjr-material-dropdown-select:focus {
    border-color: #4c8be8;
    box-shadow: 0 0 0 2px #e3efff;
}

.sjr-material-dropdown-arrow {
    display: grid;
    place-items: center;
    flex: 0 0 36px;
    width: 36px;
    height: 36px;
    border: 1px solid #cbdcf2;
    border-radius: 7px;
    background: #fff;
    color: #2864b6;
    font-size: 19px;
    font-weight: 700;
    cursor: pointer;
}

.sjr-material-dropdown-arrow:hover:not(:disabled) {
    background: #e8f2ff;
}

.sjr-material-dropdown-arrow:disabled {
    opacity: .35;
    cursor: default;
}

.sjr-material-dropdown-add {
    flex: 0 0 auto;
    height: 36px;
    padding: 0 12px;
    border: 1px solid #b9d2f6;
    border-radius: 7px;
    background: white;
    color: #2563b6;
    font-size: 11px;
    font-weight: 750;
    cursor: pointer;
}

@media(max-width:650px) {
    .sjr-material-dropdown-nav {
        flex-wrap: wrap;
    }
    .sjr-material-dropdown-main {
        flex-basis: 100%;
    }
}

}
</style>
<style id="sjr-material-child-spacing-v1">
/* SJR_MATERIAL_CHILD_SPACING_V1 */
#sjr-unified-production .inline-tech .dynamic-material-section:has(> .sjr-material-dropdown-nav) > .table-scroll {
    box-sizing: border-box !important;
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    padding: 12px !important;
    margin: 0 !important;
}
#sjr-unified-production .inline-tech .dynamic-material-section:has(> .sjr-material-dropdown-nav) .material-tech-table tbody[data-rows="materials"] > .dynamic-material-row {
    box-sizing: border-box !important;
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    margin: 0 !important;
}
</style>

<?php
$phChecks=[]; foreach($items as $phItem) $phChecks[$phItem['item_id']]=\App\Services\SjrTechnicalReadiness::checks($phItem,$technicalDrafts[$phItem['item_id']]??null);
$phReady=count(array_filter($phChecks,fn($c)=>\App\Services\SjrTechnicalReadiness::ready($c)));
$phAll=$technicalReady && count($items)>0 && $phReady===count($items) && $technicalDrafts->count()===count($items);
$phEstimate=\App\Services\SjrProjectEstimate::totals($items,$technicalDrafts,collect($mm05Options)->keyBy('id')->all(),$technicalFinalization);
$phMoney=fn($v,$missing)=>$missing && !$v ? 'Belum tersedia' : (($missing?'Subtotal ': '').'Rp '.number_format($v,0,',','.'));
$phStatus=$technicalFinalization ? ($technicalFinalization->state==='PENDING_PROCUREMENT'?'Menunggu Verifikasi Procurement':($technicalFinalization->state==='READY_FOR_HPP'?'Siap Hitung HPP (legacy)':($technicalFinalization->state==='PRODUCTION_REVIEW'?'Review Production':($technicalFinalization->state==='HPP_SENT_TO_MARKETING'?'HPP dikirim ke Marketing':$technicalFinalization->state)))) : ($technicalReady?'Persiapan Teknis':'Diterima Produksi');
?>
<div class="content">
<div class="pagehead"><div><div class="eyebrow">PRODUKSI / DETAIL PROJECT / {{ $record->job_number }}</div><h1>{{ $record->job_title }}</h1><p class="sub">{{ $record->client_name }} · Target {{ $record->target_date ? \Illuminate\Support\Carbon::parse($record->target_date)->format('d/m/Y') : '—' }}</p><p style="margin:11px 0 0"><span class="pill">{{ $phStatus }}</span> <span class="muted">{{ count($items) }} jenis item · {{ collect($items)->sum('quantity') }} unit</span></p></div><a class="btn" href="{{ route('dashboard', ['workspace' => 'production']) }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Job Workspace</a></div>
<div class="two-col"><div>
<section class="card"><div class="section-title"><span class="iconbox"><i class="bi bi-list-task" aria-hidden="true"></i></span><h2>Informasi Project</h2></div><div class="stat-row"><div class="stat"><label>Nomor SJR</label><strong>{{ $record->job_number }}</strong></div><div class="stat"><label>Klien</label><strong>{{ $record->client_name }}</strong></div><div class="stat"><label>Target Selesai</label><strong>{{ $record->target_date ? \Illuminate\Support\Carbon::parse($record->target_date)->format('d/m/Y') : '—' }}</strong></div><div class="stat"><label>Total Kuantitas</label><strong>{{ collect($items)->sum('quantity') }} unit</strong></div></div><h3 style="margin-bottom:12px">Detail Brief / Spesifikasi Umum</h3><div class="brief">{!! \App\Support\SjrBriefHtml::clean($record->brief_details_html ?: e($record->brief_details)) !!}</div></section>
<section class="card ph-summary"><div class="section-title"><span class="iconbox"><i class="bi bi-list-check"></i></span><h2>Kesiapan Persiapan Teknis</h2></div>
<div class="ph-grid"><?php foreach([['Total Item',count($items),''],['Item Siap',$phReady,'ph-green'],['Belum Siap',count($items)-$phReady,'ph-amber']] as [$label,$number,$tone]): ?><div class="ph-metric {{ $tone }}"><small>{{ $label }}</small><strong>{{ $number }}</strong></div><?php endforeach; ?></div>
<div class="ph-progress-label"><b>Kesiapan seluruh item</b><span>{{ $phReady }} dari {{ count($items) }} item</span></div><div class="ph-progress"><div style="width:{{ count($items)?100*$phReady/count($items):0 }}%"></div></div>
<div class="ph-table"><table><thead><tr><th>Item Project</th><th>Material</th><th>Proses / Jasa</th><th>Lead Time</th><th>Catatan</th><th>Status</th></tr></thead><tbody><?php foreach($items as $phItem): $checks=$phChecks[$phItem['item_id']];$ok=\App\Services\SjrTechnicalReadiness::ready($checks); ?><tr><td><button type="button" class="ph-item-link" data-ph-item="{{ $phItem['item_id'] }}">{{ $phItem['index'] }}. {{ $phItem['name'] }}</button></td><?php foreach($checks as $key=>$reason): $optional=!$reason && \App\Services\SjrTechnicalReadiness::optional($key,$technicalDrafts[$phItem['item_id']]??null); $label=$reason??($optional?($key==='notes'?'Catatan opsional':'Tidak memerlukan Proses / Jasa'):'Lengkap'); ?><td class="ph-center" title="{{ $label }}"><i class="bi {{ $reason?'bi-exclamation-circle':($optional?'bi-dash-circle':'bi-check-circle') }} {{ $reason?'ph-warn':($optional?'ph-muted':'ph-ok') }}" aria-label="{{ $label }}"></i></td><?php endforeach; ?><td class="{{ $ok?'ph-ok':'ph-warn' }}">{{ $ok?'Siap':'Belum lengkap' }}</td></tr><?php endforeach; ?></tbody></table></div><p class="muted">Kesiapan berdasarkan draft tersimpan. <i class="bi bi-check-circle ph-ok"></i> Lengkap &nbsp; <i class="bi bi-dash-circle ph-muted"></i> Opsional / tidak diperlukan &nbsp; <i class="bi bi-exclamation-circle ph-warn"></i> Wajib dilengkapi.</p></section>
<section class="card ph-summary"><div class="section-title"><span class="iconbox"><i class="bi bi-calculator"></i></span><h2>Ringkasan Estimasi Biaya Project</h2></div>
<div class="ph-table"><table><thead><tr><th>Item Project</th><th>Material Terpakai</th><th>Proses / Jasa</th><th>Total Estimasi</th></tr></thead><tbody><?php foreach($phEstimate['rows'] as $r): $a=$r['amounts'];$u=$r['unknown']; ?><tr><td>{{ $r['name'] }}</td><td>{{ $phMoney($a['consumed'],$u['consumed']) }}</td><td>{{ $phMoney($a['internal']+$a['external']+$a['other'],$u['internal']+$u['external']+$u['other']) }}</td><td>{{ $phMoney($a['technical'],$u['technical']) }}</td></tr><?php endforeach; ?></tbody></table></div>
<div class="ph-grid"><?php foreach([['Total Biaya Pembelian','purchase',''],['Estimasi Nilai Sisa Material','remainder',''],['Nilai Material Terpakai','consumed','ph-green'],['Proses Internal','internal',''],['Jasa Eksternal','external',''],['Total Estimasi Biaya Teknis','technical','ph-green']] as [$label,$key,$tone]): ?><div class="ph-metric {{ $tone }}"><small>{{ $label }}</small><strong>{{ $phMoney($phEstimate['totals'][$key],$phEstimate['unknown'][$key]) }}</strong><?php if($phEstimate['unknown'][$key]): ?><small>{{ $phEstimate['unknown'][$key] }} data belum tersedia</small><?php endif; ?></div><?php endforeach; ?></div>
<?php if($phEstimate['totals']['other']||$phEstimate['unknown']['other']): ?><p class="muted">Proses belum dikategorikan: {{ $phMoney($phEstimate['totals']['other'],$phEstimate['unknown']['other']) }} (termasuk dalam total teknis).</p><?php endif; ?>
<p class="muted">Estimasi berdasarkan kebutuhan yang diinput per item (tidak dikalikan ulang kuantitas item). Total teknis = material terpakai + proses/jasa. Pembelian dijumlah per item tanpa optimasi lintas item. Harga referensi belum diverifikasi; bukan HPP final.</p></section>
<section class="card"><div class="section-title"><span class="iconbox"><i class="bi bi-list-task" aria-hidden="true"></i></span><h2>Daftar Item Project ({{ count($items) }})</h2></div><p class="muted">Setiap item berisi preview, desain disetujui, dan Persiapan Teknis khusus item tersebut.</p>
<?php if (session('sjr_technical_success')): ?><div class="notice-success" data-sjr-flash-success="true">{{ session('sjr_technical_success') }}</div><?php endif; ?>
<?php if ($errors->any()): ?><div class="notice-error" role="alert"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach ($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div>{{ $error }}</div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php endif; ?>
<div class="tech-overview"><span>Draft teknis tersimpan: <b>{{ $technicalDrafts->count() }}/{{ count($items) }} item</b></span><span><?php if ($technicalFinalization): ?><b>{{ $phStatus }} · Seluruh item dikunci</b><?php else: ?> Simpan draft setiap item sebelum mengirim Project.<?php endif; ?></span></div>
<!-- SJR_UI_V6_STAGE1 -->
<div class="sjr-pnav-shell">
<style id="sjr-production-item-navigator-v1">
.sjr-pnav-tabs{display:flex;gap:8px;overflow-x:auto;padding:2px 2px 8px;scrollbar-width:thin;border-bottom:1px solid #dce5f2}
.sjr-pnav-tabs button{position:relative;display:flex;flex-direction:column;gap:9px;flex:1 0 145px;min-width:145px;max-width:240px;text-align:left;padding:10px 12px 12px;background:transparent!important;border:0!important;box-shadow:none!important;border-radius:8px;color:#475569;font:inherit;cursor:pointer;white-space:normal}
.sjr-pnav-tabs button[aria-selected=true]{background:#edf3fc!important;color:#2868c5}
.sjr-pnav-tabs button[aria-selected=true]::after{content:'';position:absolute;bottom:0;left:12px;right:12px;height:2px;background:#3479d6;border-radius:2px}
.sjr-pnav-tab-top{display:flex;align-items:center;justify-content:space-between;gap:8px}
.sjr-pnav-number{display:grid;place-items:center;width:24px;height:24px;border-radius:6px;background:#edf1f6;color:#64748b;font-size:12px;font-weight:600}
.sjr-pnav-tabs [aria-selected=true] .sjr-pnav-number{background:#3479d6;color:white}
.sjr-pnav-toolbar{display:flex;align-items:center;justify-content:space-between;gap:10px;margin:4px 0 8px;color:#64748b;font-size:11px}
.sjr-pnav-toolbar select{max-width:55%;min-width:0;border:1px solid #dce3ec;border-radius:6px;padding:5px 8px;background:#fff;color:#334155;font:inherit}
.sjr-pnav-navigation{display:flex;align-items:center;gap:6px;min-width:0}
.sjr-pnav-navigation .sjr-pnav-tabs{flex:1;min-width:0;align-items:stretch;scrollbar-width:thin;scrollbar-color:#a8bddb #edf1f6}
.sjr-pnav-navigation .sjr-pnav-tabs button{flex:0 0 calc((100% - 16px)/3);min-width:125px;max-width:none;background:#f1f4f8!important;border:1px solid #dce3ec!important;color:#475569;transition:background-color 180ms,border-color 180ms,color 180ms;gap:9px}
.sjr-pnav-navigation .sjr-pnav-tabs button:hover{background:#eaf0fa!important}
.sjr-pnav-navigation .sjr-pnav-tabs button[aria-selected=true]{background:#e5eefc!important;border-color:#b4cdf3!important;color:#215eb5}
.sjr-pnav-navigation .sjr-pnav-tabs button[aria-selected=true]::after{height:3px}
.sjr-pnav-navigation .sjr-pnav-number{background:#dfe6ee;color:#475569}
.sjr-pnav-navigation .sjr-pnav-tab-name{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:2.9em}
.sjr-pnav-navigation .sjr-pnav-arrow{display:inline-flex;align-items:center;justify-content:center;flex:0 0 32px;width:32px;height:44px;padding:0!important;border:0!important;background:transparent!important;box-shadow:none!important;color:#2868c5;font-size:18px;cursor:pointer}
.sjr-pnav-navigation .sjr-pnav-arrow:disabled{color:#b9c4d3;cursor:default;opacity:1}
@media(prefers-reduced-motion:reduce){.sjr-pnav-navigation .sjr-pnav-tabs button{transition:none!important}.sjr-pnav-tabs{scroll-behavior:auto!important}}
.sjr-pnav-shell{min-width:0;margin:12px 0 0}.sjr-pnav-tabs{flex-wrap:nowrap}.sjr-pnav-tabs button{align-items:stretch;min-height:80px}.sjr-pnav-tabs button:focus-visible{outline:2px solid #3479d6;outline-offset:-2px}.sjr-pnav-tabs button[aria-selected=true] .sjr-pnav-number{background:#3479d6;color:white}.sjr-pnav-ok{color:#397653!important}.sjr-pnav-pending{color:#a47b37!important}.sjr-pnav-neutral{color:#94a3b8!important}
</style>
<div class="sjr-pnav-toolbar"><span data-pnav-counter aria-live="polite">Item 1 dari {{ count($items) }}</span></div>
<div class="sjr-pnav-navigation">
<button type="button" class="sjr-pnav-arrow" data-pnav-prev aria-label="Item sebelumnya" disabled><i class="bi bi-chevron-left" aria-hidden="true"></i></button>
<div class="sjr-pnav-tabs" id="sjr-v6-tabs" role="tablist" aria-label="Pilih item proyek">
<?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach ($__currentLoopData as $tabItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<button type="button" role="tab" data-sjr-v6-item="{{ $tabItem['item_id'] }}" aria-selected="false" aria-controls="sjr-pnav-panel-{{ $tabItem['item_id'] }}" id="sjr-pnav-tab-{{ $tabItem['item_id'] }}" title="{{ $tabItem['name'] }}"><span class="sjr-pnav-tab-top"><span class="sjr-pnav-number">{{ $tabItem['index'] }}</span><?php $navReady=\App\Services\SjrTechnicalReadiness::ready($phChecks[$tabItem['item_id']]); ?>
<i class="bi {{ $navReady ? 'bi-check-circle-fill sjr-pnav-ok' : 'bi-exclamation-circle sjr-pnav-pending' }}" role="img" aria-label="{{ $navReady ? 'Siap' : 'Belum lengkap' }}"></i></span><span class="sjr-pnav-tab-name">{{ $tabItem['name'] }}</span></button>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<button type="button" class="sjr-pnav-arrow" data-pnav-next aria-label="Item berikutnya" disabled><i class="bi bi-chevron-right" aria-hidden="true"></i></button>
</div></div>
<?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach ($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<details class="item-card" id="sjr-pnav-panel-{{ $item['item_id'] }}" aria-labelledby="sjr-pnav-tab-{{ $item['item_id'] }}" {{ (session('sjr_technical_item') ? (int)session('sjr_technical_item')===(int)$item['item_id'] : $loop->first) ? 'open' : '' }}><summary class="sjr-static-item-header">
<?php if (isset($previews[$item['item_id']]) && $previews[$item['item_id']]->isNotEmpty()): ?><img class="thumb" loading="lazy" src="{{ route('sjr.production.multi.preview',[$record->job_number,$previews[$item['item_id']]->first()->id]) }}" alt="Preview {{ $item['name'] }}"><?php else: ?><div class="thumb thumb-empty"><i class="bi bi-image" aria-hidden="true"></i></div><?php endif; ?>
<div class="item-main"><small>ITEM {{ $item['index'] }}</small><b>{{ $item['name'] }}</b><small>{{ $item['dimensions'] }} {{ $item['dimension_unit'] }} · Qty {{ $item['quantity'] }} · {{ isset($previews[$item['item_id']]) ? $previews[$item['item_id']]->count() : 0 }} preview</small></div><div class="item-right"><span class="pill {{ $item['requires_designer'] ? 'green' : 'gray' }}">{{ $item['requires_designer'] ? 'Desain Disetujui' : 'Tanpa Designer' }}</span><small>Lihat detail ⌄</small></div>
</summary><div class="item-body">
<details class="sjr-compact-group sjr-compact-preview" open><summary class="sjr-compact-head"><span class="sjr-compact-icon" aria-hidden="true">▧</span><span class="sjr-compact-copy"><b>Preview &amp; Informasi Item</b><small class="sjr-compact-meta">Referensi gambar, spesifikasi dan file desain</small></span></summary><div class="sjr-compact-content">
<!-- SJR_PRODUCTION_HORIZONTAL_PREVIEW_V1 -->
<h3>Preview Item</h3>
<div class="sjr-hp-grid">
  <div class="sjr-hp-media">
    <?php $sjrHpPreviews=$previews[$item['item_id']]??collect(); ?>
    <?php if($sjrHpPreviews->isNotEmpty()): ?>
      <?php foreach($sjrHpPreviews as $sjrHpIndex=>$sjrHpPreview): ?>
      <figure class="sjr-hp-figure" data-sjr-hp-figure <?php if($sjrHpIndex!==$sjrHpPreviews->keys()->first()): ?>hidden<?php endif; ?>>
        <a class="sjr-hp-image" target="_blank" rel="noopener" href="{{ route('sjr.production.multi.preview',[$record->job_number,$sjrHpPreview->id]) }}" title="{{ $sjrHpPreview->original_name }}"><img loading="lazy" src="{{ route('sjr.production.multi.preview',[$record->job_number,$sjrHpPreview->id]) }}" alt="{{ $sjrHpPreview->original_name }}"></a>
        <figcaption><span>{{ $sjrHpPreview->original_name }}</span><a target="_blank" rel="noopener" href="{{ route('sjr.production.multi.preview',[$record->job_number,$sjrHpPreview->id]) }}" title="Buka gambar ukuran penuh" aria-label="Buka gambar ukuran penuh"><i class="bi bi-arrows-fullscreen" aria-hidden="true"></i></a></figcaption>
      </figure>
      <?php endforeach; ?>
      <?php if($sjrHpPreviews->count()>1): ?><div class="sjr-hp-nav"><button type="button" data-sjr-hp-step="-1" aria-label="Referensi sebelumnya">‹</button><span data-sjr-hp-count>1 / {{ $sjrHpPreviews->count() }}</span><button type="button" data-sjr-hp-step="1" aria-label="Referensi berikutnya">›</button></div><?php endif; ?>
    <?php else: ?><div class="sjr-hp-empty"><i class="bi bi-image" aria-hidden="true"></i><span>Belum ada gambar referensi</span></div><?php endif; ?>
  </div>
  <div class="sjr-hp-info"><h4>Informasi Item</h4><dl><div><dt>Dimensi</dt><dd>{{ $item['dimensions'] }} {{ $item['dimension_unit'] }}</dd></div><div><dt>Kuantitas</dt><dd>{{ $item['quantity'] }} unit</dd></div><div><dt>Hasil desain</dt><dd>{{ $item['requires_designer'] ? ('Versi '.($item['approved_version']??'–')) : 'Tanpa Designer' }}</dd></div><div><dt>Referensi</dt><dd>{{ $sjrHpPreviews->count() }} gambar</dd></div></dl></div>
</div>
<!-- /SJR_PRODUCTION_HORIZONTAL_PREVIEW_V1 -->
<?php if ($item['requires_designer']): ?><h3 style="margin:17px 0 10px">Hasil Desain Disetujui Marketing · Versi {{ $item['approved_version'] }}</h3>
<?php if ($item['approved_submission_id'] && isset($designFiles[$item['approved_submission_id']]) && $designFiles[$item['approved_submission_id']]->isNotEmpty()): ?><div class="table-scroll"><table class="mini-table"><thead><tr><th>No.</th><th>Nama File</th><th>Tipe</th><th>Aksi</th></tr></thead><tbody><?php $__currentLoopData = $designFiles[$item['approved_submission_id']]; $__env->addLoop($__currentLoopData); foreach ($__currentLoopData as $df): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td>{{ $loop->iteration }}</td><td>{{ $df->original_name }}</td><td><span class="file-tag">{{ strtoupper(pathinfo($df->original_name, PATHINFO_EXTENSION)) }}</span></td><td><a class="action-icon" style="width:30px;height:30px" title="Unduh {{ $df->original_name }}" aria-label="Unduh {{ $df->original_name }}" href="{{ route('sjr.production.multi.designfile',[$record->job_number,$df->id]) }}"><i class="bi bi-file-earmark-arrow-down" aria-hidden="true"></i></a></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody></table></div><?php else: ?><p class="muted">Tidak ada file desain yang terlampir.</p><?php endif; ?>
<?php else: ?><p class="muted" style="margin-bottom:0">Item ini tidak membutuhkan proses Designer.</p><?php endif; ?>
</div></details>
<?php $td=$technicalDrafts[$item['item_id']]??null; ?>
<?php $materials=$td ? (json_decode($td->materials_json,true)?:[]) : []; ?>
<?php $processes=$td ? (json_decode($td->processes_json,true)?:[]) : []; ?>
<div class="inline-tech" id="technical-item-{{ $item['item_id'] }}">
<div class="inline-tech-head"><div class="tech-heading-copy"><span class="tech-heading-icon" aria-hidden="true"><i class="bi bi-gear" aria-hidden="true"></i></span><h3>Persiapan Teknis Item {{ $item['index'] }}</h3></div><span class="pill {{ $td?'green':'gray' }}">{{ $technicalFinalization?'Terkunci':($td?'Draft Tersimpan':'Belum Diisi') }}</span></div>
@once
<style>
.inline-tech details.sjr-compact-group.sjr-procurement-focus {
    border:1px solid #90afe5;
    border-left:4px solid #2b61c5;
    box-shadow:0 3px 12px #1d4b9914;
}
.inline-tech .sjr-procurement-focus > .sjr-compact-head { background:#e4efff; }
.inline-tech .sjr-procurement-focus > .sjr-compact-head b { font-size:13px; }
.sjr-hpp-preview { padding:12px; border-top:1px solid #d5e3f8; background:#f5f8fe; }
.sjr-hpp-actions { display:flex; justify-content:flex-end; gap:8px; flex-wrap:wrap; }
.sjr-hpp-actions button {
    display:inline-flex; align-items:center; gap:8px; width:auto; min-height:40px;
    padding:0 14px; cursor:pointer; border:1px solid #2458bd; border-radius:8px;
    color:#fff; background:#2458bd; font:inherit; font-weight:700;
}
.sjr-hpp-actions button:hover { background:#1c4597; }
.sjr-hpp-actions button[data-sjr-hpp-print] { background:#fff; color:#2458bd; }
.sjr-hpp-actions button[data-sjr-hpp-print]:hover { background:#eaf2ff; }
.sjr-hpp-actions button:focus-visible { outline:2px solid #2458bd; outline-offset:3px; }
.sjr-hpp-preview > details > summary {
    display:flex; align-items:center; justify-content:space-between; gap:10px;
    padding:10px 12px; border-radius:7px; background:#e4efff; color:#183357;
    cursor:pointer; font-weight:700; list-style:none;
}
.sjr-hpp-preview > details > summary::-webkit-details-marker { display:none; }
.sjr-hpp-preview > details > summary:focus-visible { outline:2px solid #2458bd; outline-offset:2px; }
.sjr-hpp-preview > details[open] > summary .sjr-hpp-chevron { transform:rotate(180deg); }
.sjr-hpp-preview .sjr-hpp-actions { margin-top:12px; padding-top:10px; border-top:1px solid #d5e3f8; }
.sjr-hpp-preview dl { display:grid; grid-template-columns:repeat(auto-fit,minmax(155px,1fr)); gap:8px; margin:12px 0; }
.sjr-hpp-preview dl > div { padding:9px 12px; border-radius:7px; background:#fff; }
.sjr-hpp-preview dt { color:#526782; }
.sjr-hpp-preview .sjr-hpp-services { margin-top:12px; }
.sjr-hpp-preview .sjr-hpp-services caption { padding:9px 12px; text-align:left; font-weight:700; color:#155249; background:#d9f1eb; }
.sjr-hpp-preview .sjr-hpp-services thead th { background:#edf8f5; color:#285851; }
.sjr-hpp-preview dd { margin:3px 0 0; color:#183357; font-weight:750; }
.sjr-procurement-review h4 { margin:0 0 8px; color:#183357; font-size:13px; }
.sjr-procurement-review .table-scroll + h4, .sjr-procurement-review p + h4 { margin-top:16px; }
.sjr-procurement-review .mini-table { min-width:540px; }
.sjr-procurement-review .mini-table tbody th { background:#fff; color:#183357; text-transform:none; vertical-align:top; }
.sjr-procurement-review .mini-table td { vertical-align:top; }
.sjr-procurement-review .sjr-review-status { display:table; margin-top:5px; padding:3px 7px; border-radius:5px; background:#e4f7ec; color:#17633b; font-size:10px; font-weight:650; }
.sjr-procurement-review .sjr-review-caption { display:block; margin-top:3px; color:#526782; }
.sjr-procurement-review .sjr-review-price { font-weight:700; font-variant-numeric:tabular-nums; color:#183357; }
.sjr-procurement-review span.sjr-review-price { display:block; margin-top:4px; }
.sjr-procurement-review .sjr-review-change { display:block; margin-top:4px; font-weight:650; }
.sjr-procurement-review .sjr-review-change.is-up { color:#a12621; }
.sjr-procurement-review .sjr-review-change.is-down { color:#17633b; }
</style>
<script>
document.addEventListener('click', async function (event) {
    const button = event.target.closest('[data-sjr-hpp-print]');
    const footer = button?.closest('[data-sjr-hpp]');
    if (!footer) return;
    const content = footer.querySelector('[data-sjr-hpp-content]');

    const heading = footer.querySelector('[data-sjr-hpp-print-heading]');
    const printable = content.cloneNode(true);
    const frame = document.createElement('iframe');
    frame.title = 'Dokumen cetak Preview HPP';
    frame.setAttribute('aria-hidden', 'true');
    frame.style.cssText = 'position:fixed;width:1px;height:1px;left:-10000px;top:0;border:0';
    document.body.appendChild(frame);
    const printWindow = frame.contentWindow;
    const printDocument = frame.contentDocument;
    printDocument.documentElement.lang = 'id';
    printDocument.title = 'Preview HPP';
    const styles = printDocument.createElement('style');
    styles.textContent = `
        @page { size:A4; margin:12mm; }
        * { box-sizing:border-box; }
        body { margin:0; font:8pt/1.2 system-ui,sans-serif; color:#182a43; }
        header { border-top:3pt solid #2458bd; padding-top:8pt; margin-bottom:7pt; break-inside:avoid; }
        h1 { margin:0 0 3pt; font-size:11pt; }
        header p { margin:2pt 0; color:#465671; }
        .hpp-product { display:flex; align-items:center; gap:9pt; border:1px solid #ccd8e7; border-radius:6pt; padding:5pt; margin-top:6pt; background:#f5f8fc; }
        .hpp-product img { width:69pt; height:38pt; flex:none; object-fit:contain; background:#fff; border-radius:4pt; }
        .hpp-product strong { display:block; margin-top:2pt; }
        .hpp-product small { display:block; color:#465671; }
        .hpp-product [hidden] { display:none; }
        dl { display:flex; gap:7pt; margin:0 0 11pt; break-inside:avoid; }
        dl div { flex:1; min-width:0; border:1px solid #ccd8e7; border-radius:5pt; padding:4pt 6pt; }
        dl div:last-child { background:#eaf2ff; border-color:#aec5eb; }
        dt { font-size:7.5pt; }
        dd { margin:2pt 0 0; font-weight:700; font-variant-numeric:tabular-nums; }
        table { width:100%; border-collapse:collapse; margin-bottom:6pt; font-size:7.5pt; line-height:1.15; }
        caption { text-align:left; font-weight:700; padding-bottom:4pt; }
        th,td { padding:2pt 4pt; border:1px solid #d7e1ee; text-align:left; vertical-align:top; overflow-wrap:anywhere; }
        thead { display:table-header-group; background:#eef4fc; }
        .sjr-hpp-services thead { background:#edf8f5; }
        tr { break-inside:avoid; }
        [data-hpp-preview-notes] { display:none; }
        .muted { color:#465671; font-size:8pt; }
        header, thead, dl { print-color-adjust:exact; -webkit-print-color-adjust:exact; }
        `;
    printDocument.head.appendChild(styles);
    printDocument.body.append(printDocument.importNode(heading.content, true), printable);
    const productImage = printDocument.querySelector('.hpp-product img');
    if (productImage) {
        let timeout;
        try {
            await Promise.race([
                productImage.decode(),
                new Promise((_, reject) => { timeout = setTimeout(reject, 5000); }),
            ]);
        } catch {
            productImage.remove();
            printDocument.querySelector('[data-hpp-image-fallback]').hidden = false;
        } finally {
            clearTimeout(timeout);
        }
    }
    printWindow.addEventListener('afterprint', () => frame.remove(), { once:true });
    printWindow.focus();
    printWindow.print();
});
</script>
@endonce
<?php
$sjrFrozenItem=null;
foreach (json_decode($technicalFinalization->technical_snapshot_json ?? '[]',true) ?: [] as $sjrFrozenCandidate) {
    if ((string)($sjrFrozenCandidate['item_id']??'') === (string)$item['item_id']) { $sjrFrozenItem=$sjrFrozenCandidate; break; }
}
?>
@if($submission = $procurementSubmissions->get($item['item_id']))
    <?php
        $review = json_decode($submission->verification_snapshot, true, 512, JSON_THROW_ON_ERROR);
        $previewProposals = [];
        foreach (array_keys($sjrFrozenItem['materials'] ?? []) as $index => $key) {
            $row = $alternativeRows[$item['item_id']][$key] ?? null;
            $previewProposals[$index] = $row ? $alternativeProposals->get($row) : null;
        }
        $hppPreview = \App\Services\SjrProjectEstimate::verifiedItemPreview($sjrFrozenItem ?? [], $review, $previewProposals);
    ?>
    <details class="sjr-compact-group sjr-procurement-focus" open>
        <summary class="sjr-compact-head">
            <span class="sjr-compact-icon"><i class="bi bi-clipboard-check" aria-hidden="true"></i></span>
            <span class="sjr-compact-copy">
                <b>Hasil Verifikasi Procurement</b>
                <small class="sjr-compact-meta">Diterima {{ \Illuminate\Support\Carbon::parse($submission->sent_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB · {{ count($review['materials']) }} material · {{ count($review['processes']) }} jasa</small>
            </span>
        </summary>
        <div class="sjr-compact-content sjr-procurement-review">
            <?php $priceLabel = static fn ($value) => is_numeric($value) ? 'Rp '.rtrim(rtrim(number_format((float) $value, 4, ',', '.'), '0'), ',') : '—'; ?>
            <?php
                $priceChange = static function ($before, $after, $originalUnit, $verifiedUnit) {
                    $unit = mb_strtolower(trim((string) $originalUnit));
                    if ($unit === '' || $unit !== mb_strtolower(trim((string) $verifiedUnit))
                        || !is_numeric($before) || !is_numeric($after) || $before <= 0 || $after < 0) {
                        return null;
                    }
                    $difference = round((float) $after - (float) $before, 4);
                    return $difference == 0.0 ? null : [
                        'up' => $difference > 0,
                        'percent' => number_format(abs($difference / (float) $before * 100), 2, ',', '.'),
                    ];
                };
                $materialReferences = array_values($sjrFrozenItem['materials'] ?? []);
                $processReferences = array_values($sjrFrozenItem['processes'] ?? []);
            ?>
            <h4>Material</h4>
            @if(count($review['materials']))
                <div class="table-scroll"><table class="mini-table">
                    <thead><tr><th scope="col">Material</th><th scope="col">Supplier &amp; tarif terverifikasi</th><th scope="col">Usulan Procurement</th></tr></thead>
                    <tbody>
                        @foreach($review['materials'] as $index => $material)
                            @php
                                $verification = $material['verification'] ?? null;
                                $acuan = $materialReferences[$index]['procurement_reference'] ?? [];
                                $change = $priceChange($acuan['unit_price'] ?? null, $verification['unit_price'] ?? null,
                                    $acuan['unit'] ?? null, $verification['purchase_unit'] ?? null);
                                $proposal = $material['proposal'] ?? null;
                                $showProposal = in_array($proposal['status'] ?? null, ['PENDING', 'APPROVED'], true);
                            @endphp
                            <tr>
                                <th scope="row">
                                    {{ $material['name'] }}
                                    <span class="sjr-review-status">{{ $material['status'] }}</span>
                                </th>
                                <td>
                                    @if($verification)
                                        {{ $verification['supplier_name'] }}
                                        <span class="sjr-review-price">{{ $priceLabel($verification['unit_price']) }} / {{ $verification['purchase_unit'] ?? 'satuan' }}</span>
                                        @if($change)
                                            <span class="sjr-review-caption">Acuan {{ $priceLabel($acuan['unit_price']) }} / {{ $acuan['unit'] }}</span>
                                            <span class="sjr-review-change {{ $change['up'] ? 'is-up' : 'is-down' }}">
                                                {{ $change['up'] ? '↑ Naik' : '↓ Turun' }} {{ $change['percent'] }}%
                                            </span>
                                        @endif
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    @if($showProposal)
                                        {{ $proposal['alternative_name'] }} · {{ $proposal['alternative_supplier_name'] ?: 'Supplier belum tercatat' }}
                                        <span class="sjr-review-price">
                                            {{ $priceLabel($proposal['alternative_unit_price'] ?? null) }}
                                            @if(!empty($proposal['alternative_unit'])) / {{ $proposal['alternative_unit'] }} @endif
                                        </span>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                            @php
                                $proposalMaterialIndex = array_keys($sjrFrozenItem['materials'] ?? [])[$loop->index] ?? null;
                                $proposalRow = $alternativeRows[$item['item_id']][$proposalMaterialIndex] ?? null;
                            @endphp
                            @if($proposalRow && $alternativeProposals->has($proposalRow))
                                <tr>
                                    <td colspan="3">
                                        <details class="sjr-compact-group">
                                            <summary class="sjr-compact-head">
                                                <span class="sjr-compact-copy"><b>Lihat perbandingan dan keputusan · {{ $material['name'] }}</b></span>
                                            </summary>
                                            <div class="sjr-compact-content">
                                                @include('sjr.production-procurement-material-proposal', ['proposalMaterialIndex' => $proposalMaterialIndex])
                                            </div>
                                        </details>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table></div>
            @else
                <p class="muted">Tidak ada material pada hasil verifikasi ini.</p>
            @endif
            <h4>Proses / Jasa</h4>
            @if(count($review['processes']))
                <div class="table-scroll"><table class="mini-table">
                    <thead><tr><th scope="col">Pekerjaan</th><th scope="col">Kontraktor</th><th scope="col">Kebutuhan</th><th scope="col">Tarif satuan</th><th scope="col">Total jasa</th></tr></thead>
                    <tbody>
                        @foreach($review['processes'] as $index => $process)
                            @php
                                $contractor = $process['verification'];
                                $acuan = $processReferences[$index] ?? [];
                                $change = $priceChange($acuan['unit_price'] ?? null, $contractor['unit_price'] ?? null,
                                    $acuan['unit'] ?? null, $process['unit'] ?? null);
                                $total = is_numeric($process['quantity'] ?? null) && is_numeric($contractor['unit_price'] ?? null)
                                    ? $process['quantity'] * $contractor['unit_price'] : null;
                            @endphp
                            <tr>
                                <th scope="row">{{ $process['name'] }}</th>
                                <td>
                                    {{ $contractor['contractor_name'] }}
                                    @if(in_array($contractor['work_type'] ?? null, ['internal', 'external'], true))
                                        <span class="sjr-review-caption">{{ $contractor['work_type'] === 'internal' ? 'Internal' : 'Eksternal' }}</span>
                                    @endif
                                </td>
                                <td>{{ $process['quantity'] }} {{ $process['unit'] }}</td>
                                <td>
                                    <strong>{{ $priceLabel($contractor['unit_price']) }} / {{ $process['unit'] }}</strong>
                                    @if($change)
                                        <span class="sjr-review-caption">Acuan {{ $priceLabel($acuan['unit_price']) }} / {{ $acuan['unit'] }}</span>
                                        <span class="sjr-review-change {{ $change['up'] ? 'is-up' : 'is-down' }}">
                                            {{ $change['up'] ? '↑ Naik' : '↓ Turun' }} {{ $change['percent'] }}%
                                        </span>
                                    @endif
                                </td>
                                <td class="sjr-review-price">{{ $priceLabel($total) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table></div>
            @else
                <p class="muted">Tanpa Proses / Jasa.</p>
            @endif
        </div>
        <footer class="sjr-hpp-preview" data-sjr-hpp>
            <details>
                <summary>
                    <span><i class="bi bi-calculator" aria-hidden="true"></i> Preview HPP</span>
                    <i class="bi bi-chevron-down sjr-hpp-chevron" aria-hidden="true"></i>
                </summary>
                <template data-sjr-hpp-print-heading>
                    <header>
                        <h1>Preview HPP</h1>
                        <p>{{ $record->job_number }} · {{ $record->job_title }}</p>
                        <div class="hpp-product">
                            @if($productPreview = ($previews[$item['item_id']] ?? collect())->first())
                                <img src="{{ route('sjr.production.multi.preview', [$record->job_number, $productPreview->id]) }}" alt="Preview {{ $item['name'] ?? '' }}">
                            @endif
                            <div>
                                <small>Preview produk · Item {{ $item['index'] }}</small>
                                <strong>{{ $item['name'] ?? $item['item_name'] ?? 'Item '.$item['index'] }}</strong>
                                <p>{{ $item['dimensions'] ?? '' }} {{ $item['dimension_unit'] ?? '' }} · {{ $item['quantity'] ?? '—' }} unit</p>
                                <small data-hpp-image-fallback @if($productPreview) hidden @endif>Gambar preview belum tersedia</small>
                            </div>
                        </div>
                    </header>
                </template>
                <div data-sjr-hpp-content>
                    <dl>
                        <div><dt>Material terpakai</dt><dd>{{ $priceLabel(round($hppPreview['material'])) }}</dd></div>
                        <div><dt>Proses / Jasa</dt><dd>{{ $priceLabel(round($hppPreview['services'])) }}</dd></div>
                        <div>
                            <dt>{{ $hppPreview['missing'] ? 'Subtotal biaya yang tersedia' : 'Subtotal biaya langsung item' }}</dt>
                            <dd>{{ $priceLabel(round($hppPreview['material']) + round($hppPreview['services'])) }}</dd>
                        </div>
                    </dl>
                    @if($hppPreview['materialRows'])
                        <div class="table-scroll">
                            <table class="mini-table">
                                <thead><tr><th scope="col">Material</th><th scope="col">Ukuran kebutuhan Production</th><th scope="col">Biaya terpakai untuk HPP</th></tr></thead>
                                <tbody>
                                    @foreach($hppPreview['materialRows'] as $costRow)
                                        <tr>
                                            <th scope="row">{{ $costRow['name'] }}</th>
                                            <td>
                                                @forelse($costRow['cuts'] as $cut)
                                                    <div>
                                                        {{ $cut['length_cm'] ?? '—' }}@if(!empty($cut['width_cm'])) × {{ $cut['width_cm'] }}@endif cm
                                                        · {{ $cut['quantity'] ?? '—' }} potong
                                                    </div>
                                                @empty
                                                    {{ $costRow['quantity'] ?? '—' }} {{ $costRow['unit'] }}
                                                @endforelse
                                            </td>
                                            <td>
                                                @if($costRow['cost'] !== null)
                                                    <strong>{{ $priceLabel(round($costRow['cost'])) }}</strong>
                                                @else
                                                    {{ $costRow['reason'] }}
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                    @if($hppPreview['serviceRows'])
                        <div class="table-scroll sjr-hpp-services">
                            <table class="mini-table">
                                <caption>Proses / Jasa</caption>
                                <thead><tr><th scope="col">Pekerjaan</th><th scope="col">Kebutuhan Production</th><th scope="col">Tarif terverifikasi</th><th scope="col">Biaya jasa untuk HPP</th></tr></thead>
                                <tbody>
                                    @foreach($hppPreview['serviceRows'] as $serviceRow)
                                        <tr>
                                            <th scope="row">{{ $serviceRow['name'] }}</th>
                                            <td>{{ $serviceRow['quantity'] ?? '—' }} {{ $serviceRow['unit'] }}</td>
                                            <td>{{ $priceLabel($serviceRow['rate']) }}@if($serviceRow['rate'] !== null && $serviceRow['unit']) / {{ $serviceRow['unit'] }}@endif</td>
                                            <td><strong>{{ $serviceRow['cost'] === null ? 'Belum dapat dihitung' : $priceLabel(round($serviceRow['cost'])) }}</strong></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                    @if($hppPreview['missing'] || $hppPreview['assumedUnits'])
                        <ul data-hpp-preview-notes>
                            @foreach(array_merge($hppPreview['missing'], $hppPreview['assumedUnits']) as $note)
                                <li>{{ $note }}</li>
                            @endforeach
                        </ul>
                    @endif
                    <p class="muted">Biaya material dihitung dari ukuran dan jumlah kebutuhan Production dengan tarif yang berlaku untuk hasil verifikasi. Preview ini mencakup biaya langsung per item.</p>
                </div>
                <div class="sjr-hpp-actions">
                    <button type="button" data-sjr-hpp-print>
                        <i class="bi bi-printer" aria-hidden="true"></i> Cetak HPP
                    </button>
                </div>
            </details>
        </footer>
    </details>
@endif
<?php if (!$technicalReady): ?>
<div class="readonly-note">Persiapan Teknis tersedia setelah brief dinyatakan <b>Brief Cukup Jelas</b>.</div>
<?php else: ?>
<?php if ($canEditTechnical): ?>
<form class="tech-form" method="post" enctype="multipart/form-data" action="{{ route('sjr.production.multi.technical.save',[$record->job_number,$item['item_id']]) }}" data-tech-form><?php echo csrf_field(); ?>
<div class="dynamic-material-section"><h3>Kebutuhan Material</h3>
<?php $materialFields=[
 'sheet'=>[['thickness_mm','Ketebalan (mm)'],['length_cm','Panjang (cm)'],['width_cm','Lebar (cm)']],
 'profile'=>[['profile_size','Ukuran Profil'],['wall_mm','Ketebalan Dinding (mm)'],['length_m','Panjang (m)']],
 'pipe'=>[['diameter','Diameter / Ukuran'],['length_m','Panjang (m)']],
 'cable'=>[['cable_type','Jenis / Ukuran'],['length_m','Panjang (m)']],
 'liquid'=>[['variant','Warna / Varian'],['volume_l','Volume (liter)']],
 'hardware'=>[['type','Tipe / Diameter'],['length_mm','Panjang (mm)']],
 'other'=>[['description','Spesifikasi']],
]; ?>
<div class="table-scroll"><table class="tech-table material-tech-table"><tbody data-rows="materials">
<?php $__currentLoopData = count($materials)?$materials:[['name'=>'','spec'=>'','unit'=>'','quantity'=>'','category'=>'sheet','attributes'=>[],'custom_attributes'=>[]]]; $__env->addLoop($__currentLoopData); foreach ($__currentLoopData as $mi=>$m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php $cat=in_array($m['category']??'sheet',array_keys($materialFields),true)?($m['category']??'sheet'):'sheet'; ?>
<tr class="dynamic-material-row"><td class="dynamic-material-content">
<div class="dynamic-material-grid">
<div class="mm05-first-row sjr-new-material-request-ui" style="grid-column:1/-1;display:grid;grid-template-columns:minmax(0,1fr) auto auto;gap:9px;align-items:end">
<label>Material terpilih<input class="tech-field mm05-selected-label" readonly value="{{ $m['name']??'Belum dipilih' }}" placeholder="Pilih dari Master Material"></label>
<button type="button" class="tech-add mm05-open-picker">Cari Master Material</button>
<button type="button" class="tech-add sjr-new-material-toggle" aria-pressed="{{ ($m['source_type']??'')==='new_material_request'?'true':'false' }}">+ Ajukan Material Baru</button>
</div>
<input type="hidden" class="sjr-material-source-type" name="materials[{{ $mi }}][source_type]" value="{{ $m['source_type']??((!empty($m['material_variant_id']))?'mm05_existing':'') }}">
<div class="sjr-new-material-panel" style="display:{{ ($m['source_type']??'')==='new_material_request'?'block':'none' }};grid-column:1/-1;padding:12px;border:1px solid #d7a64a;background:#fffaf0;border-radius:9px">
<strong>Pengajuan Material Baru</strong>
<p style="margin:5px 0 10px;color:#76551b;font-size:12px">Isi kebutuhan barang dan informasi yang diperlukan untuk pembelian. Data diteruskan setelah Persiapan Teknis difinalisasi.</p>
<div class="sjr-spec-field" style="display:block;margin-bottom:10px"><strong>Spesifikasi lengkap</strong>
<textarea class="tech-field sjr-material-spec-visible" data-spec-visible maxlength="5000" placeholder="Tuliskan merek, tipe, ukuran/kompatibilitas, referensi toko, supplier/vendor, dan link marketplace.">{{ $m['spec']??'' }}</textarea></div>
<div class="sjr-attachment-widget">
  <strong>Attachment Material</strong>
  <div class="sjr-attachment-drop" tabindex="0" role="button" aria-label="Pilih atau tarik file lampiran">
    <span class="sjr-upload-icon"><i class="bi bi-cloud-upload" aria-hidden="true"></i></span><b>Tarik file ke sini atau klik untuk memilih</b>
    <small>PDF, gambar, DOC/DOCX, XLS/XLSX · Maksimal 5 file baru, 200 MB per file</small>
    <input class="sjr-attachment-input" type="file" name="materials[{{ $mi }}][attachments][]" multiple accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.xls,.xlsx">
  </div>
  <div class="sjr-pending-attachments" aria-live="polite"></div>
  <div class="sjr-existing-attachments">
    <?php $__currentLoopData = ($m['attachments'] ?? []); $__env->addLoop($__currentLoopData); foreach ($__currentLoopData as $ai => $attachment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="sjr-attachment-file" data-attachment-path="{{ $attachment['path'] ?? '' }}">
      <span class="sjr-file-symbol">📎</span><span class="sjr-file-name">{{ $attachment['original_name'] ?? 'Lampiran' }}<small>{{ number_format(($attachment['size'] ?? 0)/1048576,2) }} MB · Tersimpan</small></span>
      <a class="sjr-file-action" title="Download" aria-label="Download {{ $attachment['original_name'] ?? 'lampiran' }}" href="{{ route('sjr.production.multi.material.attachment', [$record->job_number, $item['item_id'], $mi, $ai]) }}">↓</a>
      <button type="button" class="sjr-file-action sjr-remove-saved" title="Hapus lampiran" aria-label="Hapus {{ $attachment['original_name'] ?? 'lampiran' }}">×</button>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
  <input class="sjr-existing-attachment-data" type="hidden" name="materials[{{ $mi }}][existing_attachments]" value="{{ !empty($m['attachments']) ? json_encode($m['attachments'], JSON_UNESCAPED_UNICODE) : '[]' }}">
  <small class="sjr-attachment-hint">Penghapusan lampiran tersimpan berlaku setelah klik Simpan Draft.</small>
</div>
</div>
<div class="sjr-material-category-wrap" style="display:none">
<label>Jenis Material<select class="tech-field material-category" name="materials[{{ $mi }}][category]" data-material-category>
<?php $__currentLoopData = ['sheet'=>'Lembaran / Plat','profile'=>'Batangan / Profil','pipe'=>'Pipa','cable'=>'Kabel / Gulungan','liquid'=>'Cairan / Cat','hardware'=>'Aksesori / Hardware','other'=>'Material Lainnya']; $__env->addLoop($__currentLoopData); foreach ($__currentLoopData as $k=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<option value="{{ $k }}" {{ $cat===$k?'selected':'' }}>{{ $label }}</option>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
<label>Referensi MM-05<select class="tech-field mm05-select" name="materials[{{ $mi }}][material_variant_id]"><option value="">Legacy / belum dipetakan</option><?php $__currentLoopData = $mm05Options; $__env->addLoop($__currentLoopData); foreach ($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="{{ $opt['id'] }}" {{ (string)($m['material_variant_id']??'')===(string)$opt['id']?'selected':'' }}>{{ $opt['label'] }}</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
</div>
<details class="sjr-compact-group sjr-compact-reference"><summary class="sjr-compact-head"><span class="sjr-compact-icon" aria-hidden="true">▣</span><span class="sjr-compact-copy"><b>Informasi Material (MM-05)</b><small class="sjr-compact-meta">Spesifikasi dan harga referensi</small></span></summary><div class="sjr-compact-content"><div class="mm05-reference-panel" style="grid-column:1/-1;display:none;padding:12px;background:#edf4ff;border:1px solid #c7d9f6;border-radius:8px;font-size:12px;line-height:1.6" aria-live="polite"></div></div></details>
<label class="mm05-legacy-name" style="grid-column:1/-1">Nama Material / Barang<input class="tech-field" name="materials[{{ $mi }}][name]" value="{{ $m['name']??'' }}" placeholder="Contoh: PVC Board" maxlength="180"></label>
</div>
<details class="sjr-compact-group sjr-compact-sizes" open><summary class="sjr-compact-head"><span class="sjr-compact-icon" aria-hidden="true">⌑</span><span class="sjr-compact-copy"><b>Ukuran &amp; Kebutuhan</b><small class="sjr-compact-meta">Isi dimensi dan jumlah material</small></span></summary><div class="sjr-compact-content">
<div class="dynamic-material-grid material-standard-fields" data-standard-fields>
<?php $__currentLoopData = $materialFields[$cat]; $__env->addLoop($__currentLoopData); foreach ($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<label>{{ $field[1] }}<input class="tech-field" name="materials[{{ $mi }}][attributes][{{ $field[0] }}]" value="{{ $m['attributes'][$field[0]]??'' }}" maxlength="180"></label>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div class="v6-sizes" data-v6-sizes style="margin:12px 0;padding:12px;border:1px solid #d8e5f5;border-radius:9px">
<strong>Daftar Ukuran Kebutuhan (Multi-Size)</strong>
<!-- MM05_JOIN_MANUAL_V1: explicit manual selection, never auto-enabled -->
<label class="mm05-join-control" style="display:none;margin-top:12px;padding:10px;border:1px solid #cbdcf3;border-radius:7px;background:#f6f9ff;font-weight:650">Mode pengerjaan batang
<select class="tech-field mm05-join-mode" name="materials[{{ $mi }}][cut_settings][join_mode]" style="margin-top:6px">
<option value="cut" {{ ($m['cut_settings']['join_mode']??'cut')==='cut'?'selected':'' }}>Potong biasa (tanpa sambungan)</option>
<option value="join" {{ ($m['cut_settings']['join_mode']??'cut')==='join'?'selected':'' }}>Dengan sambungan — dipilih manual Production</option>
</select>
<small style="display:block;font-weight:400;margin-top:6px">Sambungan memerlukan pemeriksaan teknis; simulasi tidak mengesahkan kekuatan sambungan.</small>
</label>
<div class="dynamic-material-grid" style="margin-top:10px;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px">
<label>Kerf / lebar potong (cm)<input class="tech-field v7-kerf" type="number" min="0" max="5" step="0.01" name="materials[{{ $mi }}][cut_settings][kerf_cm]" value="{{ $m['cut_settings']['kerf_cm']??'0' }}"></label>
<label>Margin tepi lembar (cm)<input class="tech-field v7-margin" type="number" min="0" max="50" step="0.1" name="materials[{{ $mi }}][cut_settings][edge_margin_cm]" value="{{ $m['cut_settings']['edge_margin_cm']??'0' }}"></label>
</div>
<small style="display:block;color:#557;margin:5px 0 9px">Isi sesuai mesin dan SOP produksi. Margin diterapkan pada keempat tepi; kerf menjadi jarak antar-potongan. Nilai awal 0 berarti belum diterapkan.</small>
<div data-v6-size-rows>
<?php $__currentLoopData = (!empty($m['cut_sizes']) && is_array($m['cut_sizes']) ? $m['cut_sizes'] : [['length_cm'=>$m['attributes']['length_cm']??'', 'width_cm'=>$m['attributes']['width_cm']??'', 'quantity'=>$m['quantity']??'']]); $__env->addLoop($__currentLoopData); foreach ($__currentLoopData as $si=>$cut): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="v6-size-row" style="display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:8px;align-items:end;margin:9px 0">
<label>Panjang (cm)<input class="tech-field v6-length" type="number" step="0.01" min="0.01" name="materials[{{ $mi }}][cut_sizes][{{ $si }}][length_cm]" value="{{ $cut['length_cm']??'' }}"></label>
<label>Lebar (cm)<input class="tech-field v6-width" type="number" step="0.01" min="0.01" name="materials[{{ $mi }}][cut_sizes][{{ $si }}][width_cm]" value="{{ $cut['width_cm']??'' }}"></label>
<label>Jumlah (pcs)<input class="tech-field v6-qty" type="number" step="1" min="1" name="materials[{{ $mi }}][cut_sizes][{{ $si }}][quantity]" value="{{ $cut['quantity']??'' }}"></label>
<button type="button" class="tech-remove v6-remove-size" title="Hapus ukuran">✕</button>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<button type="button" class="tech-add v6-add-size">+ Tambah Ukuran</button>
<small style="display:block;margin-top:8px;color:#557">Ukuran lama tetap tersimpan untuk kompatibilitas. Perhitungan gabungan menggunakan daftar ukuran ini.</small>
</div>
<div class="dynamic-material-grid dynamic-quantity-fields"><label>Jumlah potongan (pcs)<input class="tech-field" type="number" step="any" min="0.001" name="materials[{{ $mi }}][quantity]" value="{{ $m['quantity']??'' }}" placeholder="1"></label><label>Satuan Kebutuhan<select class="tech-field" name="materials[{{ $mi }}][unit]">
<?php $__currentLoopData = [''=>'Pilih satuan','pcs'=>'Pcs','lembar'=>'Lembar','batang'=>'Batang','meter'=>'Meter','roll'=>'Roll','liter'=>'Liter','kg'=>'Kg','kaleng'=>'Kaleng','set'=>'Set']; $__env->addLoop($__currentLoopData); foreach ($__currentLoopData as $unitValue=>$unitLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<option value="{{ $unitValue }}" {{ ($m['unit']??'')===$unitValue?'selected':'' }}>{{ $unitLabel }}</option>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label></div>

</div></details>
<textarea class="sjr-material-spec-hidden" name="materials[{{ $mi }}][spec]" style="display:none">{{ $m['spec']??'' }}</textarea>
<input type="hidden" class="manual-cut-layout" name="materials[{{ $mi }}][cut_layout_json]" value="{{ isset($m['cut_layout']) ? json_encode($m['cut_layout'], JSON_UNESCAPED_UNICODE) : '' }}">
<div class="mm05-calculation" style="margin-top:14px;padding:12px;border:1px solid #d8e5f5;background:#f7faff;border-radius:8px;font-size:12px;line-height:1.8" aria-live="polite">Pilih material untuk menghitung kebutuhan bahan.</div>
</td><td class="dynamic-material-action"><button type="button" class="tech-remove material-remove-row" title="Hapus material" aria-label="Hapus material">✕</button></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody></table></div><button type="button" class="tech-add" data-add="materials">+ Tambah Material</button></div>
<div><h3>Proses / Jasa</h3><label style="display:flex;align-items:center;gap:8px;margin:12px 0;font-size:13px"><input type="checkbox" name="no_process_required" value="1" {{ \App\Services\SjrTechnicalReadiness::noProcess($td)?'checked':'' }}> Tidak memerlukan Proses / Jasa</label><div class="table-scroll"><table class="tech-table"><thead><tr><th>Proses / Jasa</th><th>Deskripsi</th><th>Jumlah</th><th>Harga (Rp)</th><th>Aksi</th></tr></thead><tbody data-rows="processes">
<?php $__currentLoopData = count($processes)?$processes:[['name'=>'','spec'=>'','unit'=>'','quantity'=>'']]; $__env->addLoop($__currentLoopData); foreach ($__currentLoopData as $pi=>$p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr><td><input class="tech-field" name="processes[{{ $pi }}][name]" value="{{ $p['name']??'' }}" placeholder="Cutting CNC"><input type="hidden" name="processes[{{ $pi }}][unit]" value="{{ $p['unit']??'' }}"><input type="hidden" name="processes[{{ $pi }}][work_type]" value="{{ $p['work_type']??'' }}"></td><td><input class="tech-field" name="processes[{{ $pi }}][spec]" value="{{ $p['spec']??'' }}" placeholder="Pemotongan"></td><td><input class="tech-field" type="number" step="any" min="0.001" name="processes[{{ $pi }}][quantity]" value="{{ $p['quantity']??'' }}" placeholder="1"></td><td><input class="tech-field tech-price" type="number" min="0" max="999999999999" step="1" name="processes[{{ $pi }}][unit_price]" value="{{ $p['unit_price']??'' }}" placeholder="0" aria-label="Harga satuan rupiah"></td><td><button type="button" class="tech-remove" onclick="this.closest('tr').remove()" title="Hapus baris">✕</button></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody></table></div><button type="button" class="tech-add" data-add="processes">+ Tambah Proses / Jasa</button><p class="muted">Harga diisi oleh Asst. Manager Produksi. Nilai ini masih draft estimasi proses/jasa, belum menjadi HPP yang disetujui.</p></div>
<div class="sjrlt-panel"><h3>Estimasi Lead Time Produksi</h3>
<div class="sjrlt-summary"><span class="sjrlt-icon"><i class="bi bi-clock" aria-hidden="true"></i></span><div><small>Estimasi Durasi Pengerjaan</small><div class="sjrlt-value"><strong data-sjrlt-value>—</strong> <span>Hari Kerja</span></div><small>Belum merupakan jadwal produksi aktual</small></div></div>
<label class="sjrlt-label" for="sjrlt-days-{{ $item['item_id'] }}">Durasi pengerjaan</label>
<div class="sjrlt-controls"><button type="button" class="sjrlt-btn" data-sjrlt-step="-1" aria-label="Kurangi satu hari"><i class="bi bi-dash-lg" aria-hidden="true"></i></button><input id="sjrlt-days-{{ $item['item_id'] }}" class="tech-field sjrlt-days" type="number" name="leadtime_days" min="1" max="3650" step="1" value="{{ old('leadtime_days', $td?->leadtime_days) }}" placeholder="Contoh: 5"><button type="button" class="sjrlt-btn" data-sjrlt-step="1" aria-label="Tambah satu hari"><i class="bi bi-plus-lg" aria-hidden="true"></i></button><span>Hari kerja</span></div>
<div class="sjrlt-presets" aria-label="Pilihan durasi cepat"><button type="button" class="sjrlt-btn" data-sjrlt-preset="1">1 hari</button><button type="button" class="sjrlt-btn" data-sjrlt-preset="3">3 hari</button><button type="button" class="sjrlt-btn" data-sjrlt-preset="5">5 hari</button><button type="button" class="sjrlt-btn" data-sjrlt-preset="7">7 hari</button><button type="button" class="sjrlt-btn" data-sjrlt-preset="14">14 hari</button></div>
<div class="sjrlt-note"><label class="sjrlt-label" for="sjrlt-note-{{ $item['item_id'] }}">Catatan Lead Time (opsional)</label><textarea id="sjrlt-note-{{ $item['item_id'] }}" class="tech-field" name="leadtime_note" rows="3" maxlength="3000" placeholder="Ketersediaan material, ketergantungan vendor, kapasitas mesin...">{{ old('leadtime_note', $td?->leadtime_note) }}</textarea></div>
<p class="sjrlt-info"><i class="bi bi-info-circle" aria-hidden="true"></i><span>Lead Time merupakan estimasi untuk kebutuhan penawaran. Jadwal produksi aktual ditentukan setelah project dikonfirmasi.</span></p></div>
<div class="sjrn-panel"><h3>Catatan &amp; Instruksi Teknis</h3><p class="muted">Informasi tambahan mengenai metode, konstruksi dan standar pengerjaan item.</p>
<input type="hidden" name="notes_present" value="1"><input type="hidden" name="notes_format" value="plain">
<textarea id="sjrn-{{ $item['item_id'] }}" class="tech-field sjrn-editor" name="instructions" maxlength="10000" rows="7" data-html="{{ $td->instructions_html ?? '' }}" placeholder="Tuliskan catatan teknis pengerjaan...">{{ $td?->instructions }}</textarea>
<p class="sjrn-status muted" aria-live="polite">Catatan dapat diisi sebagai teks biasa.</p>
<p class="sjrn-guide"><i class="bi bi-info-circle" aria-hidden="true"></i> Gunakan catatan untuk metode pengerjaan, toleransi ukuran, standar kualitas dan perhatian khusus. Catatan bersifat opsional.</p>
<section class="sjrn-attachments"><h3>Lampiran Referensi Teknis <small>(Opsional)</small></h3><div class="sjrn-drop"><i class="bi bi-cloud-upload" aria-hidden="true"></i><strong>Tarik file ke sini atau klik untuk memilih</strong><small>PDF, gambar, Word, Excel · Maks. 5 file, 20 MB/file, total 50 MB</small><button type="button" class="tech-add sjrn-pick">Pilih File</button><input type="file" class="sjrn-input" name="notes_files[]" multiple accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.xls,.xlsx" hidden></div><div class="sjrn-existing"><?php foreach ((json_decode($td->notes_attachments_json ?? '[]', true) ?: []) as $noteFile): ?>
<div class="sjrn-file"><div><strong>{{ $noteFile['original_name'] }}</strong><small>{{ number_format($noteFile['size']/1048576,2) }} MB</small></div>
<?php if (in_array($noteFile['mime_type'] ?? '', ['image/jpeg','image/png','image/webp'],true)): ?>
<a class="action-icon" target="_blank" rel="noopener" title="Preview gambar" href="{{ route('sjr.production.multi.notes.attachment', [$record->job_number,$item['item_id'],$noteFile['id'],'preview'=>1]) }}"><i class="bi bi-image" aria-hidden="true"></i></a><?php endif; ?>
<a class="action-icon" title="Download" href="{{ route('sjr.production.multi.notes.attachment', [$record->job_number,$item['item_id'],$noteFile['id']]) }}"><i class="bi bi-file-earmark-arrow-down" aria-hidden="true"></i></a>
<button type="button" class="action-icon sjrn-remove" data-note-id="{{ $noteFile['id'] }}" aria-label="Hapus lampiran" title="Hapus lampiran"><i class="bi bi-trash" aria-hidden="true"></i></button>
</div><?php endforeach; ?></div><div class="sjrn-pending"></div><div class="sjrn-removed"></div><p class="muted sjrn-feedback" role="status"></p></section></div>
<div class="tech-foot"><?php if ($td): ?><small>Terakhir disimpan {{ \Illuminate\Support\Carbon::parse($td->saved_at)->format('d/m/Y H:i') }}</small><?php endif; ?> <button class="review-button" type="submit">Simpan Draft Item</button></div>
</form>
<?php elseif ($technicalFinalization): ?>
<?php
$sjrMoney=static fn($v)=>is_numeric($v)?'Rp '.number_format((float)$v,0,',','.'):'Belum tersedia';
$sjrValue=static fn($v)=>is_scalar($v)&&trim((string)$v)!==''?(string)$v:'—';
?>
<div class="tech-form sjr-readonly-workspace" data-sjr-ro>
<?php if (!$sjrFrozenItem): ?><p class="readonly-note">Snapshot finalisasi item tidak tersedia. Hubungi administrator; data tidak dapat diedit.</p><?php else: ?>
<div class="readonly-note"><i class="bi bi-lock" aria-hidden="true"></i> Data teknis telah dikirim ke Procurement. Seluruh detail dapat dilihat, tetapi tidak dapat diubah.</div>
<div class="sjr-v6-subtabs sjr-ro-tabs" role="tablist" aria-label="Persiapan teknis terkunci">
<?php foreach (['Material'=>'box-seam','Proses / Jasa'=>'tools','Lead Time'=>'clock','Catatan'=>'pencil-square'] as $sjrTabName=>$sjrTabIcon): ?>
<button type="button" class="sjr-v6-subtab" role="tab" aria-selected="{{ $sjrTabName==='Material'?'true':'false' }}" data-ro-tab><span class="sjr-v6-subtab-icon"><i class="bi bi-{{ $sjrTabIcon }}"></i></span>{{ $sjrTabName }}</button>
<?php endforeach; ?></div>
<?php $sjrFrozenMaterials=$sjrFrozenItem['materials']??[]; ?>
<section data-ro-panel><h3>Kebutuhan Material · {{ count($sjrFrozenMaterials) }} Material</h3>
<?php if ($sjrFrozenMaterials): ?>
<div class="sjr-ro-nav"><label>Material <span data-ro-count>1 dari {{ count($sjrFrozenMaterials) }}</span><select class="tech-field" data-ro-select><?php foreach ($sjrFrozenMaterials as $sjrMi=>$sjrM): ?><option value="{{ $sjrMi }}">{{ $sjrMi+1 }}. {{ $sjrM['name']??'Material' }}</option><?php endforeach; ?></select></label><button type="button" class="tech-add" data-ro-step="-1" aria-label="Material sebelumnya">‹</button><button type="button" class="tech-add" data-ro-step="1" aria-label="Material berikutnya">›</button></div>
<?php foreach ($sjrFrozenMaterials as $sjrMi=>$sjrM): ?>
<?php $sjrRef=$sjrM['mm05_snapshot']??[]; $sjrCost=$sjrM['procurement_reference']??[]; $sjrCuts=$sjrM['cut_sizes']??[]; $sjrSettings=$sjrM['cut_settings']??[]; $sjrLayout=$sjrM['cut_layout']??[]; $sjrBar=preg_match('/\bbatang\b/i',(string)($sjrCost['unit']??$sjrRef['unit_label']??$sjrM['unit']??''))||strtolower((string)($sjrRef['unit']??''))==='btg'; ?>
<?php
$sjrUnit=$sjrRef['unit_label']??$sjrCost['unit']??$sjrM['unit']??null;
if (preg_match('/^UOM[-_]/i',(string)$sjrUnit)) $sjrUnit=null;
$sjrQtyUnit=$sjrCuts?'potongan':($sjrUnit??'satuan belum tersedia');
$sjrQty=$sjrCuts?array_sum(array_column($sjrCuts,'quantity')):($sjrM['quantity']??null);
$sjrMeta=[$sjrRef['label']??$sjrM['name']??'Material'];
foreach ($sjrRef['specification_attributes']??[] as $sjrAttr) {
 if (preg_match('/ketebalan|thickness|warna|color|colour|ukuran|size/i',(string)($sjrAttr['name']??'')) && isset($sjrAttr['value'])) $sjrMeta[]=trim($sjrAttr['value'].' '.($sjrAttr['unit']??''));
}
if (!empty($sjrRef['sheet_length_cm']) && !empty($sjrRef['sheet_width_cm'])) $sjrMeta[]=$sjrRef['sheet_length_cm'].' × '.$sjrRef['sheet_width_cm'].' cm';
$sjrMeta[]=$sjrMoney($sjrCost['unit_price']??null).($sjrUnit?' / '.$sjrUnit:'');
?>
<div data-ro-material <?php if ($sjrMi!==array_key_first($sjrFrozenMaterials)): ?>hidden<?php endif; ?>>
<details class="sjr-compact-group sjr-compact-reference"><summary class="sjr-compact-head"><span class="sjr-compact-icon"><i class="bi bi-box-seam"></i></span><span class="sjr-compact-copy"><b>Informasi Material (MM-05)</b><small class="sjr-compact-meta">{{ implode(' · ',$sjrMeta) }}</small></span></summary><div class="sjr-compact-content"><dl class="sjr-ro-spec">
<?php foreach (['Material / Varian'=>$sjrRef['label']??$sjrM['name']??null,'Spesifikasi'=>$sjrM['spec']??null,'Satuan'=>$sjrUnit,'Ukuran lembar master'=>(!empty($sjrRef['sheet_length_cm'])&&!empty($sjrRef['sheet_width_cm']))?$sjrRef['sheet_length_cm'].' × '.$sjrRef['sheet_width_cm'].' cm':null,'Harga referensi'=>$sjrMoney($sjrCost['unit_price']??null),'Vendor'=>$sjrCost['supplier']??null,'Harga berlaku sejak'=>$sjrCost['effective_from']??null] as $sjrK=>$sjrV): ?><div><dt>{{ $sjrK }}</dt><dd>{{ $sjrValue($sjrV) }}</dd></div><?php endforeach; ?>
<?php foreach ($sjrRef['specification_attributes']??[] as $sjrA): ?><div><dt>{{ $sjrA['name']??'Atribut' }}</dt><dd>{{ $sjrValue($sjrA['value']??null) }} {{ $sjrA['unit']??'' }}</dd></div><?php endforeach; ?></dl>
<?php if (($sjrM['source_type']??'')==='new_material_request'): ?><p>Pengajuan material baru</p><?php endif; ?>
<?php foreach ($sjrM['attachments']??[] as $sjrAi=>$sjrAttachment): ?><p><a href="{{ route('sjr.production.multi.material.attachment',[$record->job_number,$item['item_id'],$sjrMi,$sjrAi]) }}">{{ $sjrAttachment['original_name']??'Unduh lampiran' }}</a></p><?php endforeach; ?></div></details>
<details class="sjr-compact-group sjr-compact-sizes"><summary class="sjr-compact-head"><span class="sjr-compact-icon"><i class="bi bi-rulers"></i></span><span class="sjr-compact-copy"><b>Ukuran &amp; Kebutuhan</b><small class="sjr-compact-meta">{{ count($sjrCuts) }} ukuran · {{ $sjrValue($sjrQty) }} {{ $sjrQtyUnit }}</small></span></summary><div class="sjr-compact-content"><dl class="sjr-ro-spec"><div><dt>Jumlah kebutuhan</dt><dd>{{ $sjrValue($sjrQty) }} {{ $sjrQtyUnit }}</dd></div><?php foreach (array_merge($sjrM['attributes']??[],$sjrM['custom_attributes']??[]) as $sjrK=>$sjrV): ?><?php if (is_scalar($sjrV)): ?><div><dt>{{ str_replace('_',' ',$sjrK) }}</dt><dd>{{ $sjrV }}</dd></div><?php endif; ?><?php endforeach; ?><?php if ($sjrCuts): ?><div><dt>Kerf (cm)</dt><dd>{{ $sjrSettings['kerf_cm']??0 }}</dd></div><div><dt>Margin (cm)</dt><dd>{{ $sjrSettings['edge_margin_cm']??0 }}</dd></div><?php endif; ?></dl>
<?php if ($sjrCuts): ?><div class="table-scroll"><table class="mini-table"><thead><tr><th>Panjang (cm)</th><?php if (!$sjrBar): ?><th>Lebar (cm)</th><?php endif; ?><th>Jumlah (pcs)</th></tr></thead><tbody><?php foreach ($sjrCuts as $sjrCut): ?><tr><td>{{ $sjrCut['length_cm']??'—' }}</td><?php if (!$sjrBar): ?><td>{{ $sjrCut['width_cm']??'—' }}</td><?php endif; ?><td>{{ $sjrCut['quantity']??'—' }}</td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></div></details>
<details class="sjr-compact-group sjr-compact-calc"><summary class="sjr-compact-head"><span class="sjr-compact-icon"><i class="bi bi-calculator"></i></span><span class="sjr-compact-copy"><b>Estimasi Biaya Material</b><small class="sjr-compact-meta">Pembelian {{ $sjrMoney($sjrCost['purchase']??null) }} · Terpakai {{ $sjrMoney($sjrCost['consumed']??null) }} · Sisa {{ $sjrMoney($sjrCost['remainder']??null) }}</small></span></summary><div class="sjr-compact-content"><dl class="sjr-ro-spec"><?php foreach (['Kebutuhan pembelian'=>$sjrValue($sjrCost['purchase_quantity']??null),'Total Biaya Pembelian'=>$sjrMoney($sjrCost['purchase']??null),'Estimasi Nilai Sisa Material'=>$sjrMoney($sjrCost['remainder']??null),'Nilai Material Terpakai'=>$sjrMoney($sjrCost['consumed']??null)] as $sjrK=>$sjrV): ?><div><dt>{{ $sjrK }}</dt><dd>{{ $sjrV }}</dd></div><?php endforeach; ?></dl><p class="muted">Harga snapshot finalisasi, belum merupakan HPP final.</p></div></details>
<?php if (($sjrBar||($sjrM['category']??null)==='sheet')&&($sjrCuts||!empty($sjrLayout['pieces']))): ?><details class="sjr-compact-group sjr-compact-calc"><summary class="sjr-compact-head"><span class="sjr-compact-icon"><i class="bi bi-scissors"></i></span><span class="sjr-compact-copy"><b>Rencana Pemotongan {{ $sjrBar?'per Batang':'per Lembar' }}</b><small class="sjr-compact-meta">Lihat susunan potongan · baca saja</small></span></summary><div class="sjr-compact-content" data-ro-cut data-cut="{{ json_encode(['bar'=>(bool)$sjrBar,'layout'=>$sjrLayout,'cuts'=>$sjrCuts,'settings'=>$sjrSettings,'reference'=>$sjrRef],JSON_INVALID_UTF8_SUBSTITUTE) }}"><p class="muted">Sisa teoritis belum menjadi stok; pola potong wajib diverifikasi Production.</p></div></details><?php endif; ?>
@unless($procurementSubmissions->has($item['item_id']))
    @include('sjr.production-procurement-material-proposal', ['proposalMaterialIndex' => $sjrMi])
@endunless
</div><?php endforeach; ?><?php else: ?><p class="muted">Tidak ada material pada snapshot.</p><?php endif; ?></section>

<section data-ro-panel hidden><h3>Proses / Jasa</h3><?php if (!empty($sjrFrozenItem['no_process_required'])): ?><p>Tidak memerlukan Proses / Jasa.</p><?php else: ?><div class="table-scroll"><table class="mini-table"><thead><tr><th>Proses / Jasa</th><th>Jumlah</th><th>Harga satuan</th><th>Total</th></tr></thead><tbody><?php foreach ($sjrFrozenItem['processes']??[] as $sjrP): ?><tr><td><b>{{ $sjrP['name']??'—' }}</b><br>{{ $sjrP['spec']??'' }}<br>{{ $sjrP['work_type']??'' }}</td><td>{{ $sjrP['quantity']??'—' }} {{ $sjrP['unit']??'' }}</td><td>{{ $sjrMoney($sjrP['unit_price']??null) }}</td><td>{{ $sjrMoney(is_numeric($sjrP['unit_price']??null)&&is_numeric($sjrP['quantity']??null)?$sjrP['unit_price']*$sjrP['quantity']:null) }}</td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section>
<section data-ro-panel hidden><h3>Estimasi Lead Time Produksi</h3><div class="sjrlt-summary"><span class="sjrlt-icon"><i class="bi bi-clock"></i></span><div><small>Estimasi Durasi Pengerjaan</small><div class="sjrlt-value"><strong>{{ $sjrFrozenItem['leadtime_days']??'—' }}</strong> Hari Kerja</div><small>Belum merupakan jadwal produksi aktual</small></div></div><p>Catatan Lead Time: {{ $sjrFrozenItem['leadtime_note']?:'—' }}</p></section>
<section data-ro-panel hidden><h3>Catatan &amp; Instruksi Teknis</h3><div class="sjrn-content"><?php if (!empty($sjrFrozenItem['notes_html'])): ?>{!! \App\Support\SjrBriefHtml::clean($sjrFrozenItem['notes_html']) !!}<?php else: ?>{!! nl2br(e($sjrFrozenItem['notes']??'—')) !!}<?php endif; ?></div><h3>Lampiran Referensi Teknis</h3><?php foreach ($sjrFrozenItem['notes_attachments']??[] as $sjrNote): ?><div class="sjrn-file"><div><strong>{{ $sjrNote['original_name']??'Lampiran' }}</strong></div><a class="action-icon" title="Download" href="{{ route('sjr.production.multi.notes.attachment',[$record->job_number,$item['item_id'],$sjrNote['id']]) }}"><i class="bi bi-file-earmark-arrow-down"></i></a></div><?php endforeach; ?></section>
<p class="muted"><i class="bi bi-lock"></i> Persiapan teknis terkunci setelah finalisasi.</p>
<?php endif; ?></div>
<?php else: ?>
<div class="tech-form"><?php if ($td): ?><span class="tech-saved">Draft tersimpan</span><p>Material: {{ count($materials) }} baris · Proses/Jasa: {{ \App\Services\SjrTechnicalReadiness::noProcess($td)?'Tidak diperlukan':count($processes).' baris' }}</p><p><b>Estimasi biaya Proses/Jasa: Rp {{ number_format(collect($processes)->sum(fn($p)=>(float)($p['quantity']??0)*(float)($p['unit_price']??0)),0,',','.') }}</b></p><p><b>Lead Time Produksi:</b> {{ $td->leadtime_days ? $td->leadtime_days.' hari kerja' : 'Belum diisi' }}</p><p><b>Catatan Lead Time:</b> {{ $td->leadtime_note ?: '—' }}</p><section class="sjrn-readonly"><h3>Catatan &amp; Instruksi Teknis</h3><div class="sjrn-content"> <?php if (!empty($td->instructions_html)): ?>{!! \App\Support\SjrBriefHtml::clean($td->instructions_html) !!}<?php else: ?>{!! nl2br(e($td->instructions ?: '—')) !!}<?php endif; ?></div><h3>Lampiran Referensi Teknis</h3><?php foreach ((json_decode($td->notes_attachments_json ?? '[]', true) ?: []) as $noteFile): ?>
<div class="sjrn-file"><div><strong>{{ $noteFile['original_name'] }}</strong><small>{{ number_format($noteFile['size']/1048576,2) }} MB</small></div>
<?php if (in_array($noteFile['mime_type'] ?? '', ['image/jpeg','image/png','image/webp'],true)): ?>
<a class="action-icon" target="_blank" rel="noopener" title="Preview gambar" href="{{ route('sjr.production.multi.notes.attachment', [$record->job_number,$item['item_id'],$noteFile['id'],'preview'=>1]) }}"><i class="bi bi-image" aria-hidden="true"></i></a><?php endif; ?>
<a class="action-icon" title="Download" href="{{ route('sjr.production.multi.notes.attachment', [$record->job_number,$item['item_id'],$noteFile['id']]) }}"><i class="bi bi-file-earmark-arrow-down" aria-hidden="true"></i></a>

</div><?php endforeach; ?></section><?php else: ?><p class="muted">Belum ada draft teknis item.</p><?php endif; ?><div class="readonly-note">{{ $technicalFinalization ? 'Persiapan teknis terkunci setelah finalisasi.' : 'Hanya Asst. Manager Produksi dapat mengisi draft teknis pada checkpoint ini.' }}</div></div>
<?php endif; ?>
<?php endif; ?>
</div></div></details>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></section>
</div><div><section class="card"><div class="section-title"><span class="iconbox"><i class="bi bi-folder" aria-hidden="true"></i></span><h2>Lampiran Dokumen Project ({{ $attachments->count() }})</h2></div><?php $__sjrBlade31Empty1 = true; $__currentLoopData = $attachments; $__env->addLoop($__currentLoopData); foreach ($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__sjrBlade31Empty1 = false; ?><div class="doc-row"><div style="min-width:0"><strong>{{ $file->original_name }}</strong><small>{{ number_format($file->byte_size/1048576,2) }} MB · {{ $file->attachment_note ?: 'Tanpa catatan' }}</small></div><a class="action-icon" href="{{ route('sjr.production.multi.download',[$record->job_number,$file->id]) }}" title="Unduh {{ $file->original_name }}" aria-label="Unduh {{ $file->original_name }}"><i class="bi bi-file-earmark-arrow-down" aria-hidden="true"></i></a></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__sjrBlade31Empty1): ?><p class="muted">Tidak ada lampiran Project.</p><?php endif; ?></section>
@if($technicalFinalization?->state === 'HPP_SENT_TO_MARKETING')
    <section class="card ph-summary"><h2>HPP dikirim ke Marketing</h2></section>
@elseif($technicalFinalization?->state === 'PRODUCTION_REVIEW'
    && \Illuminate\Support\Facades\Schema::hasTable('sjr_final_costs')
    && auth()->user()->roles()->whereIn('code', ['ASST_MANAGER_PRODUKSI', 'ASSISTANT_MANAGER_PRODUKSI'])->exists())
    <section class="card ph-summary">
        <h2>HPP Final</h2>
        <p>Material terpakai dan Proses / Jasa terverifikasi menjadi dasar HPP untuk Marketing.</p>
        <form method="POST" action="{{ route('sjr.production.hpp.approve', $record->job_number) }}">
            @csrf
            <button class="review-button" type="submit">Setujui dan Kirim HPP</button>
        </form>
    </section>
@endif
<section class="card ph-summary"><div class="section-title"><span class="iconbox"><i class="bi bi-info-lg"></i></span><h2>Status & Alur Project</h2></div>
<?php foreach([['Project Diterima dari Marketing',true,false],['Pemeriksaan Brief Produksi',$technicalReady,!$technicalReady],['Persiapan Teknis',(bool)$technicalFinalization,$technicalReady&&!$technicalFinalization],['Verifikasi Procurement',in_array($technicalFinalization?->state, ['PRODUCTION_REVIEW', 'HPP_SENT_TO_MARKETING'], true),$technicalFinalization?->state==='PENDING_PROCUREMENT'],['Review Production',$technicalFinalization?->state==='HPP_SENT_TO_MARKETING',$technicalFinalization?->state==='PRODUCTION_REVIEW'],['Perhitungan HPP',$technicalFinalization?->state==='HPP_SENT_TO_MARKETING',$technicalFinalization?->state==='READY_FOR_HPP']] as [$label,$done,$active]): ?><div class="ph-stage"><i class="bi {{ $done?'bi-check-circle':($active?'bi-clock':'bi-circle') }} {{ $done?'ph-ok':($active?'ph-active':'ph-muted') }}"></i><div><b>{{ $label }}</b><small>{{ $done?($label==='Pemeriksaan Brief Produksi'?'Brief Cukup Jelas':'Selesai'):($active?'Dalam proses':'Menunggu') }}</small></div></div><?php endforeach; ?></section>
<section class="card ph-summary"><div class="section-title"><span class="iconbox"><i class="bi bi-send"></i></span><h2>Pengiriman ke Procurement</h2></div>
<?php if($technicalFinalization): ?><div class="ph-metric ph-green"><b>{{ $phStatus }}</b><small>Data teknis terkunci · {{ \Illuminate\Support\Carbon::parse($technicalFinalization->finalized_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</small></div>
<?php elseif($canBriefReview): ?><div class="ph-metric {{ $phAll?'ph-green':'ph-amber' }}"><b>{{ $phAll?'Siap Dikirim':'Belum Siap Dikirim' }}</b><small>{{ $phReady }} dari {{ count($items) }} item siap.</small></div>
<?php if(!$phAll): foreach($items as $phItem): if(!\App\Services\SjrTechnicalReadiness::ready($phChecks[$phItem['item_id']])): ?><p class="ph-warn"><button type="button" class="ph-item-link" data-ph-item="{{ $phItem['item_id'] }}">{{ $phItem['index'] }}. {{ $phItem['name'] }}</button></p><?php endif; endforeach; endif; ?>
<form id="ph-send" method="post" action="{{ route('sjr.production.multi.technical.finalize',$record->job_number) }}"> <?php echo csrf_field(); ?><input type="hidden" name="draft_revision" value="{{ \App\Services\SjrTechnicalReadiness::revision($technicalDrafts) }}">
<label class="ph-confirm"><input type="checkbox" name="confirm" value="1" required {{ $phAll?'':'disabled' }}> Saya telah memeriksa seluruh data teknis dan kuantitas kebutuhan Project.</label><button class="review-button" type="submit" disabled><i class="bi bi-send"></i> Kirim ke Procurement</button><p class="muted" id="ph-send-hint">Seluruh item akan dikunci secara bersamaan.</p></form>
<dialog id="ph-dialog" aria-labelledby="ph-dialog-title"><div class="ph-dialog-icon"><i class="bi bi-send"></i></div><h2 id="ph-dialog-title">Kirim Project ke Procurement?</h2><p>{{ $record->job_number }} · {{ count($items) }} item</p><p>Procurement menerima kebutuhan material untuk verifikasi harga, supplier dan ketersediaan.</p><div class="ph-metric ph-amber"><b><i class="bi bi-lock"></i> Data teknis akan dikunci</b><small>Pengiriman tidak membuat PO maupun menjalankan HPP.</small></div><div class="ph-dialog-actions"><button type="button" class="btn" id="ph-cancel">Batal</button><button type="button" class="review-button" id="ph-confirm-send">Kirim ke Procurement</button></div></dialog>
<?php else: ?><p class="muted">Hanya Asst. Manager Produksi dapat mengirim Project.</p><?php endif; ?></section>
<?php if (!$technicalReady || $errors->any() || session('sjr_review_success')): ?>
<section class="card" id="brief-review" data-sjr-brief-state="{{ $briefReview?->decision === 'CLEAR' ? 'clear' : ($briefReview?->decision === 'CLARIFICATION' ? 'clarification' : 'pending') }}" data-sjr-brief-action="{{ $canBriefReview && (!$briefReview || $briefReview->decision !== 'CLEAR') ? 'yes' : 'no' }}"><div class="section-title"><span class="iconbox"><i class="bi bi-clipboard-check" aria-hidden="true"></i></span><h2>Pemeriksaan Brief Produksi</h2></div>
<style id="sjr-brief-action-focus-v1">
#brief-review[data-sjr-brief-state="pending"],#brief-review[data-sjr-brief-state="clarification"]{background:#fff7eb!important;border-color:#e8c998!important;transition:background-color .3s,border-color .3s;scroll-margin-top:100px}
#brief-review[data-sjr-brief-state="clear"]{background:#edf7ef!important;border-color:#bcdac6!important;transition:background-color .3s,border-color .3s}
#brief-review:not([data-sjr-brief-state="clear"]) .section-title .iconbox{background:#faebd0!important;color:#a8762d!important}
#brief-review[data-sjr-brief-state="clear"] .section-title .iconbox{background:#dff0e4!important;color:#397653!important}
#brief-review .sjr-brief-action-callout{background:#faebd0;border:1px solid #ead0a6;border-radius:8px;padding:12px;margin:0 0 14px;color:#87591f;font-size:12px;line-height:1.5}
#brief-review .sjr-brief-action-callout strong{display:block;margin-bottom:4px;color:#87591f}
#brief-review .review-form .decision{background:#fff;transition:background-color .3s,border-color .3s}
#brief-review .review-form .decision:has(input[value="CLEAR"]:checked){background:#e6f2e9;border-color:#9dc9aa}
#brief-review .review-form .decision:has(input[value="CLARIFICATION"]:checked){background:#f9ebd1;border-color:#d8b579}
#brief-review.sjr-brief-focus-highlight{animation:sjrBriefFocusRing 2s ease-out 1}
@keyframes sjrBriefFocusRing{0%,25%{box-shadow:0 0 0 4px rgba(193,138,55,.28)}100%{box-shadow:0 0 0 0 rgba(193,138,55,0)}}
@media(prefers-reduced-motion:reduce){#brief-review,#brief-review .decision{transition:none!important}#brief-review.sjr-brief-focus-highlight{animation:none!important}}

/* sjr-brief-persistent-pulse-v11 */
#brief-review[data-sjr-brief-state="pending"][data-sjr-brief-action="yes"]{animation:sjrBriefPersistentPulse 2.8s ease-in-out infinite}
#brief-review[data-sjr-brief-state="pending"][data-sjr-brief-action="yes"].sjr-brief-focus-highlight{animation:sjrBriefPersistentPulse 2.8s ease-in-out infinite}
@keyframes sjrBriefPersistentPulse{0%,100%{box-shadow:0 0 0 0 rgba(220,158,65,0);border-color:#e8c998}50%{box-shadow:0 0 0 5px rgba(220,158,65,.17),0 0 20px rgba(220,158,65,.12);border-color:#ce9849}}
#brief-review[data-sjr-brief-state="pending"][data-sjr-brief-action="yes"] .sjr-brief-action-callout strong::before{content:"";display:inline-block;width:8px;height:8px;margin-right:8px;vertical-align:1px;border-radius:50%;background:#d59b43;animation:sjrBriefDotPulse 2.8s ease-in-out infinite}
@keyframes sjrBriefDotPulse{0%,100%{box-shadow:0 0 0 0 rgba(220,158,65,0)}50%{box-shadow:0 0 0 5px rgba(220,158,65,.22)}}
/* Pause motion while the reviewer is interacting with the form. */
#brief-review[data-sjr-brief-state="pending"][data-sjr-brief-action="yes"]:focus-within,#brief-review:focus-within .sjr-brief-action-callout strong::before{animation-play-state:paused}
@media(prefers-reduced-motion:reduce){#brief-review[data-sjr-brief-state="pending"][data-sjr-brief-action="yes"],#brief-review[data-sjr-brief-state="pending"][data-sjr-brief-action="yes"].sjr-brief-focus-highlight,#brief-review[data-sjr-brief-state="pending"][data-sjr-brief-action="yes"] .sjr-brief-action-callout strong::before{animation:none!important}}
</style>
<?php $sjrRevision = $latestClarificationRevision ?? null; ?>
<?php if ($canBriefReview && !$briefReview): ?>
<div class="sjr-brief-action-callout"><strong><i class="bi bi-exclamation-circle" aria-hidden="true"></i> Memerlukan Tindakan Anda</strong>{{ $sjrRevision ? 'Periksa jawaban Marketing dan perubahan project sebelum melanjutkan Persiapan Teknis.' : 'Silakan periksa dan konfirmasi Brief Project sebelum memulai Persiapan Teknis.' }}</div>
<?php endif; ?>
<script>
(function(){
 const card=document.getElementById('brief-review');
 if(!card||card.dataset.sjrBriefState!=='pending'||card.dataset.sjrBriefAction!=='yes')return;
 let interacted=false;
 const events=['pointerdown','keydown','wheel','touchstart'];
 const stop=()=>{interacted=true;};
 events.forEach(e=>window.addEventListener(e,stop,{once:true,passive:true}));
 function run(){
   events.forEach(e=>window.removeEventListener(e,stop));
   const nav=performance.getEntriesByType('navigation')[0];
   if(interacted||!card.isConnected||!card.getClientRects().length||!card.querySelector('form.review-form')||card.querySelector('.notice-error')||location.hash||nav?.type==='back_forward'||nav?.type==='reload')return;
   if(document.activeElement && document.activeElement!==document.body && document.activeElement!==document.documentElement)return;
   const reduced=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
   card.scrollIntoView({behavior:reduced?'instant':'smooth',block:'start',inline:'nearest'});
   if(!reduced){card.classList.add('sjr-brief-focus-highlight');setTimeout(()=>card.classList.remove('sjr-brief-focus-highlight'),2100);}
 }
 if(document.readyState==='complete')requestAnimationFrame(run);else window.addEventListener('load',()=>requestAnimationFrame(run),{once:true});
})();
</script>

<?php if (session('sjr_review_success')): ?><div class="notice-success" role="status" data-sjr-flash-success="true">{{ session('sjr_review_success') }}</div><?php endif; ?>
<?php if ($errors->any()): ?><div class="notice-error" role="alert"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach ($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div>{{ $err }}</div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php endif; ?>
<p><span class="pill {{ $briefReview?->decision==='CLEAR' ? 'green' : ($briefReview?->decision==='CLARIFICATION'?'amber':'gray') }}">{{ $briefReview?->decision==='CLEAR' ? 'Brief Cukup Jelas' : ($briefReview?->decision==='CLARIFICATION'?'Perlu Klarifikasi':($sjrRevision ? 'Menunggu Pemeriksaan Ulang — Revisi '.$sjrRevision->revision : 'Belum Diperiksa')) }}</span></p>
<?php if ($sjrRevision): ?>
@include('sjr.partials.clarification-production-revision', ['revisionRecord' => $sjrRevision])
<?php endif; ?>
<?php if ($briefReview && $briefReview->note): ?><p class="info-note" style="white-space:pre-wrap">{{ $briefReview->note }}</p><?php endif; ?>
<?php if ($briefReview?->decision==='CLARIFICATION'): ?><div class="readonly-note">Menunggu jawaban dan pengiriman ulang Marketing.</div>
<?php elseif ($canBriefReview && (!$briefReview || $briefReview->decision!=='CLEAR')): ?>
<form class="review-form" method="post" action="{{ route('sjr.production.multi.brief.review',$record->job_number) }}"><?php echo csrf_field(); ?>
<label class="decision"><input type="radio" name="decision" value="CLEAR" required {{ old('decision')==='CLEAR'?'checked':'' }}><div><span>Brief Cukup Jelas</span><small>Data Project lengkap. Pemeriksaan disimpan, tetapi Persiapan Teknis baru aktif pada tahap berikutnya.</small></div></label>
<?php if (!$briefReview || $briefReview->decision!=='CLARIFICATION'): ?><label class="decision"><input type="radio" name="decision" value="CLARIFICATION" required {{ old('decision')==='CLARIFICATION'?'checked':'' }}><div><span>Minta Klarifikasi</span><small>Mengirim pertanyaan kepada Marketing untuk diperbaiki.</small></div></label><?php endif; ?>
<label for="brief-review-note" style="font-weight:700;font-size:11px">Catatan pemeriksaan</label>
<textarea class="review-textarea" id="brief-review-note" name="note" maxlength="3000" placeholder="Catatan wajib jika meminta klarifikasi. Maks. 3.000 karakter.">{{ old('note') }}</textarea>
<button class="review-button" type="submit">Simpan Keputusan Pemeriksaan</button>
</form>
<?php elseif (!$canBriefReview): ?><div class="readonly-note">Hanya Asst. Manager Produksi yang dapat menyimpan keputusan. Akun lain hanya dapat melihat hasil pemeriksaan.</div>
<?php else: ?><div class="readonly-note">Pemeriksaan brief telah selesai. Pemeriksaan selesai. Draft Persiapan Teknis dapat diisi pada bagian kiri halaman.</div><?php endif; ?>
</section>
<?php endif; ?>
<section class="card"><div class="section-title"><span class="iconbox"><i class="bi bi-clock-history" aria-hidden="true"></i></span><h2>Riwayat Aktivitas</h2></div>
@include('sjr.partials.project-activity-timeline')
</section>
</div></div>
</div>
<div id="mm05-picker" class="mm05-modal" hidden role="dialog" aria-modal="true" aria-labelledby="mm05-picker-title">
<div class="mm05-modal-card"><div class="mm05-modal-head"><strong id="mm05-picker-title">Pilih Master Material MM-05</strong><button type="button" class="tech-add" id="mm05-picker-close">Tutup ✕</button></div>
<input id="mm05-picker-search" class="tech-field" placeholder="Cari material, spesifikasi, SKU, atau varian..." aria-label="Cari material" autocomplete="off">
<div class="mm05-modal-table-wrap"><table class="mm05-modal-table"><thead><tr><th>Material / Varian</th><th>Spesifikasi</th><th>Vendor</th><th>Harga Referensi</th></tr></thead><tbody id="mm05-picker-results"></tbody></table></div>
<p class="muted">Harga hanya referensi MM-05 yang memenuhi syarat; estimasi bukan HPP final. Maksimum 100 hasil per pencarian.</p></div></div>
<style>
@scope (#sjr-unified-production) {

.mm05-modal[hidden]{display:none!important}.mm05-modal{position:fixed;inset:0;background:rgba(10,25,50,.65);z-index:9999;display:flex;justify-content:center;align-items:center;padding:18px}.mm05-modal-card{background:#fff;border-radius:13px;width:min(1050px,100%);max-height:90vh;display:flex;flex-direction:column;padding:20px;gap:12px;box-shadow:0 12px 50px #142b4a55}.mm05-modal-head{display:flex;align-items:center;justify-content:space-between}.mm05-modal-table-wrap{overflow:auto;min-height:0}.mm05-modal-table{border-collapse:collapse;width:100%;font-size:12px}.mm05-modal-table th,.mm05-modal-table td{padding:11px;border-bottom:1px solid #e2e9f3;text-align:left;vertical-align:top}.mm05-modal-table th{position:sticky;top:0;background:#f3f7fc}.mm05-modal-table td{overflow-wrap:anywhere}.mm05-legacy-name{display:none}.mm05-calculation strong{color:#163e75}

.mm05-picker-row-selectable{cursor:pointer}.mm05-picker-row-selectable:hover,.mm05-picker-row-selectable:focus-visible{background:#eaf2ff;outline:2px solid #82a9f6;outline-offset:-2px}
.dynamic-material-row.sjr-is-new-request .mm05-legacy-name{display:block!important}
.dynamic-material-row.sjr-is-new-request .sjr-material-category-wrap{display:block!important}
.dynamic-material-row.sjr-is-new-request .mm05-reference-panel{display:none!important}
.dynamic-material-row.sjr-is-new-request .mm05-calculation{display:none!important}
.dynamic-material-row.sjr-is-new-request .v6-sizes{display:none!important}
.dynamic-material-row.sjr-is-new-request .dynamic-quantity-fields label:has(select[name$="[unit]"]){display:block!important}

}
</style><script>
(function(){
  var mm05Catalog = <?php echo json_encode($mm05Options, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT, 512); ?>;
  function mm05Rupiah(n){return 'Rp '+Math.round(n).toLocaleString('id-ID');}
  function mm05Thickness(spec){
    var m=String(spec||'').match(/(?:^|[^0-9])([0-9]+(?:[.,][0-9]+)?)\s*mm\b/i);
    return m ? Number(m[1].replace(',','.')) : null;
  }
  var picker=document.getElementById('mm05-picker'),pickerSearch=document.getElementById('mm05-picker-search'),pickerResults=document.getElementById('mm05-picker-results'),pickerRow=null;
  function priceText(o){return o.reference_price===null||o.reference_price===undefined?'Harga belum tersedia':'Rp '+Number(o.reference_price).toLocaleString('id-ID',{maximumFractionDigits:2})+' / '+(o.unit_label||o.unit);}


  function mm05MaterialName(o){
    var label=String(o.label||'').trim();
    var spec=String(o.spec||'').trim();

    // Hilangkan spesifikasi tekstual di akhir label
    if(spec && label.endsWith(' - '+spec)){
      label=label.slice(0,-(spec.length+3));
    }

    // Hilangkan ukuran yang tertera di akhir nama varian
    label=label.replace(
      /\s*-\s*\d+(?:[.,]\d+)?\s*[x×]\s*\d+(?:[.,]\d+)?(?:\s*-\s*\d+(?:[.,]\d+)?\s*(?:mm|cm|m))?\s*$/i,
      ''
    );

    return label||'—';
  }

  function mm05Specification(o){
    var attrs=Array.isArray(o.specification_attributes)
      ?o.specification_attributes:[];

    var result=attrs.map(function(a){
      var value=String(a.value??'').trim();
      if(!value)return '';
      var name=String(a.name||'').trim();
      var unit=String(a.unit||'').trim();
      return (name?name+': ':'')+value+(unit?' '+unit:'');
    }).filter(Boolean).join(' · ');

    return result||String(o.spec||'').trim()||'—';
  }
  function renderPicker(){
    var term=pickerSearch.value.trim().toLocaleLowerCase('id-ID');pickerResults.replaceChildren();
    var found=mm05Catalog.filter(function(o){return !term||[
      o.label,
      o.spec,
      o.sku,
      mm05Specification(o),
      o.price_vendor
    ].join(' ').toLocaleLowerCase('id-ID').includes(term);}).slice(0,100);
    found.forEach(function(o){var tr=document.createElement('tr');
      tr.className='mm05-picker-row-selectable';tr.tabIndex=0;tr.setAttribute('role','button');
      tr.setAttribute('aria-label','Pilih '+o.label);
      [mm05MaterialName(o),mm05Specification(o),o.price_vendor||'Belum tersedia',priceText(o)].forEach(function(t){var td=document.createElement('td');td.textContent=t;tr.appendChild(td);});
      var choose=function(){if(!pickerRow)return;var s=pickerRow.querySelector('.mm05-select');if(!s)return;s.value=String(o.id);mm05Apply(s,true);picker.hidden=true;};
      tr.addEventListener('click',choose);
      tr.addEventListener('keydown',function(e){if(e.key==='Enter'||e.key===' '){e.preventDefault();choose();}});
      pickerResults.appendChild(tr);
    });
    if(!found.length){var tr=document.createElement('tr'),td=document.createElement('td');td.colSpan=4;td.textContent='Material tidak ditemukan.';tr.appendChild(td);pickerResults.appendChild(tr);}
  }
  function sjrPrepareNewRequestRow(row, enabled){
    if(!row)return;
    var panel=row.querySelector('.sjr-new-material-panel');
    var nameLabel=row.querySelector('.mm05-legacy-name');
    var qtyWrap=row.querySelector('.dynamic-quantity-fields');
    // Query label langsung; anchor pemulihan dapat menjadi child pertama.
    var qtyLabel=qtyWrap ? qtyWrap.querySelector('label') : null;
    var unitLabel=qtyWrap ? qtyWrap.querySelector('label:has(select[name$="[unit]"])') : null;
    var specVisible=row.querySelector('[data-spec-visible]');
    var specHidden=row.querySelector('.sjr-material-spec-hidden');

    function ensureHomeAnchor(field, className){
      if(!field || row.querySelector('.'+className))return;
      var anchor=document.createElement('span');
      anchor.className=className;
      anchor.hidden=true;
      field.parentNode.insertBefore(anchor,field);
    }
    function restoreField(field, className){
      var anchor=row.querySelector('.'+className);
      if(field && anchor && anchor.parentNode)anchor.parentNode.insertBefore(field,anchor.nextSibling);
    }

    ensureHomeAnchor(nameLabel,'sjr-name-home-anchor');
    ensureHomeAnchor(qtyLabel,'sjr-quantity-home-anchor');

    if(panel){
      var basicGrid=panel.querySelector('.sjr-new-material-basic-grid');
      if(!basicGrid){
        basicGrid=document.createElement('div');
        basicGrid.className='sjr-new-material-basic-grid';
      }
      if(enabled){
        if(nameLabel)basicGrid.appendChild(nameLabel);
        if(qtyLabel)basicGrid.appendChild(qtyLabel);
        var specLabel=panel.querySelector('.sjr-spec-field');
        // SJR_FIX_NEW_MATERIAL_INSERT_BEFORE
        var reference=specLabel || panel.querySelector('label');
        while(reference && reference.parentElement!==panel){
          reference=reference.parentElement;
        }
        if(reference){
          panel.insertBefore(basicGrid,reference);
        }else{
          panel.appendChild(basicGrid);
        }
      }else{
        restoreField(nameLabel,'sjr-name-home-anchor');
        restoreField(qtyLabel,'sjr-quantity-home-anchor');
        if(basicGrid.parentNode)basicGrid.remove();
      }
    }

    if(unitLabel)unitLabel.style.display=enabled?'none':'';
    if(nameLabel)nameLabel.style.display=enabled?'block':'';
    if(qtyLabel){
      var qInput=qtyLabel.querySelector('input');
      if(qtyLabel.firstChild)qtyLabel.firstChild.textContent=enabled?'Quantity':'Jumlah potongan (pcs)';
      if(qInput){qInput.placeholder=enabled?'Contoh: 4':'1';qInput.required=!!enabled;}
    }
    if(qtyWrap)qtyWrap.style.display=enabled?'none':'';
    if(specVisible && specHidden){
      specVisible.style.display=enabled?'block':'none';
      if(enabled)specVisible.value=specHidden.value||specVisible.value;
      specVisible.required=!!enabled;
      specVisible.oninput=function(){specHidden.value=specVisible.value;};
    }
    var standard=row.querySelector('[data-standard-fields]');if(standard)standard.style.display=enabled?'none':'';
    var sizes=row.querySelector('[data-v6-sizes]');if(sizes)sizes.style.display=enabled?'none':'';
    var calc=row.querySelector('.mm05-calculation');if(calc)calc.style.display=enabled?'none':'';
  }
  function setNewMaterialMode(row, enabled){
    if(!row)return;
    var source=row.querySelector('.sjr-material-source-type');
    var reason=row.querySelector('.sjr-material-request-reason');
    var panel=row.querySelector('.sjr-new-material-panel');
    var categoryWrap=row.querySelector('.sjr-material-category-wrap');
    var select=row.querySelector('.mm05-select');
    var name=row.querySelector('input[name$="[name]"]');
    var unit=row.querySelector('select[name$="[unit]"]');
    var hiddenUnit=row.querySelector('.mm05-unit-hidden');
    row.classList.toggle('sjr-is-new-request',!!enabled);
    sjrPrepareNewRequestRow(row,!!enabled);
    if(panel)panel.style.display=enabled?'block':'none';
    if(categoryWrap)categoryWrap.style.display=enabled?'block':'none';
    if(source)source.value=enabled?'new_material_request':'';
    if(reason){reason.required=!!enabled;if(!enabled)reason.value='';}
    if(enabled){
      if(select)select.value='';
      if(hiddenUnit)hiddenUnit.remove();
      if(name)name.readOnly=false;
      if(unit)unit.disabled=false;
      var selected=row.querySelector('.mm05-selected-label');
      if(selected)selected.value=name&&name.value?name.value:'Material baru — belum terdaftar di MM-05';
      row.classList.remove('mm05-awaiting-selection');
      var standard=row.querySelector('[data-standard-fields]');if(standard)standard.style.display='';
      var sizes=row.querySelector('[data-v6-sizes]');if(sizes)sizes.style.display='none';
      var calc=row.querySelector('.mm05-calculation');if(calc)calc.style.display='none';
    }else{
      if(select)select.value='';
      mm05Apply(select);
    }
  }
  document.addEventListener('click',function(e){
    var toggle=e.target.closest('.sjr-new-material-toggle');
    if(toggle){
      var row=toggle.closest('.dynamic-material-row');
      var enabled=!row.classList.contains('sjr-is-new-request');
      setNewMaterialMode(row,enabled);
      toggle.setAttribute('aria-pressed',enabled?'true':'false');
      toggle.textContent=enabled?'Batalkan Pengajuan':'+ Ajukan Material Baru';
      return;
    }
    var b=e.target.closest('.mm05-open-picker');if(!b)return;
    pickerRow=b.closest('.dynamic-material-row');
    if(pickerRow && pickerRow.classList.contains('sjr-is-new-request')){
      setNewMaterialMode(pickerRow,false);
      var t=pickerRow.querySelector('.sjr-new-material-toggle');
      if(t){t.setAttribute('aria-pressed','false');t.textContent='+ Ajukan Material Baru';}
    }
    picker.hidden=false;pickerSearch.value='';renderPicker();pickerSearch.focus();
  });
  document.getElementById('mm05-picker-close').addEventListener('click',function(){picker.hidden=true;});
  picker.addEventListener('click',function(e){if(e.target===picker)picker.hidden=true;});
  document.addEventListener('keydown',function(e){if(e.key==='Escape'&&!picker.hidden)picker.hidden=true;});
  pickerSearch.addEventListener('input',renderPicker);
  function sheetSize(o){
    var length=Number(o.sheet_length_cm),width=Number(o.sheet_width_cm);
    if(o.sheet_length_cm!==null&&o.sheet_width_cm!==null&&Number.isFinite(length)&&Number.isFinite(width)&&length>0&&width>0){return [length,width];}
    return null;
  }
  function v6Sync(row){
    var sizes=Array.from(row.querySelectorAll('.v6-size-row')).map(function(r){return {p:Number(r.querySelector('.v6-length').value),l:Number(r.querySelector('.v6-width').value),q:Number(r.querySelector('.v6-qty').value)};});
    var first=sizes[0];if(!first)return sizes;
    var oldP=row.querySelector('input[name$="[attributes][length_cm]"]'),oldL=row.querySelector('input[name$="[attributes][width_cm]"]'),oldQ=row.querySelector('.dynamic-quantity-fields input[name$="[quantity]"]') /* SJR-V6.2 quantity selector fix */;
    if(oldP)oldP.value=first.p>0?first.p:'';if(oldL)oldL.value=first.l>0?first.l:'';
    if(oldQ)oldQ.value=sizes.reduce(function(n,x){return n+(Number.isInteger(x.q)&&x.q>0?x.q:0);},0)||'';
    return sizes;
  }
  document.addEventListener('click',function(e){
    var add=e.target.closest('.v6-add-size'),remove=e.target.closest('.v6-remove-size');if(!add&&!remove)return;
    var row=e.target.closest('.dynamic-material-row');if(!row)return;
    var box=row.querySelector('[data-v6-size-rows]');if(!box)return;
    if(add){if(box.children.length>=30)return;var el=box.firstElementChild.cloneNode(true),prefix=row.querySelector('[data-material-category]').name.replace(/\[category\]$/,'');
      var next=Math.max(-1,...Array.from(box.querySelectorAll('.v6-length')).map(function(i){var m=i.name.match(/\[cut_sizes\]\[(\d+)\]/);return m?Number(m[1]):-1;}))+1;
      el.querySelectorAll('input').forEach(function(input){input.name=input.name.replace(/materials\[\d+\]\[cut_sizes\]\[\d+\]/,prefix+'[cut_sizes]['+next+']');input.value=input.classList.contains('v6-qty')?'1':'';});box.appendChild(el);mm05BarUi(row,mm05IsBar(mm05Catalog.find(function(o){return String(o.id)===row.querySelector('.mm05-select')?.value;})));
    }else if(box.children.length>1){remove.closest('.v6-size-row').remove();}
    else{remove.closest('.v6-size-row').querySelectorAll('input').forEach(function(input){input.value='';});}
    recalcMaterial(row);
  });
  // SJR-V6.1 quantity synchronization guard
  // Some number-input controls commit their final value on change/blur.
  // Recalculate from current DOM values, not a cached previous quantity.
  function v61Refresh(e){
    if(!e.target || !e.target.closest || !e.target.closest('.v6-size-row'))return;
    var row=e.target.closest('.dynamic-material-row');
    if(row)recalcMaterial(row);
  }
  document.addEventListener('input',v61Refresh);
  document.addEventListener('change',v61Refresh);
  document.addEventListener('blur',v61Refresh,true);
  document.addEventListener('keyup',function(e){
    if(e.target && e.target.matches && e.target.matches('.v6-qty,.v6-length,.v6-width'))v61Refresh(e);
  });
  document.querySelectorAll('form[data-tech-form]').forEach(function(form){
    form.addEventListener('submit',function(){
      form.querySelectorAll('.dynamic-material-row').forEach(function(row){
        if(row.querySelector('.v6-size-row'))recalcMaterial(row);
      });
    },true);
  });
  // SJR-V7: deterministic mixed-size shelf nesting with rotation, kerf and edge margins.
  // This is a practical heuristic, not a mathematically global-optimal nesting solver.
  // SJR Manual Nesting V1: interactive SVG editor with collision/bounds validation.
  function renderV63Layout(row,result,sheets,sz,settings){
    var wrap=document.createElement('section');wrap.className='sjr-manual-nesting';
    wrap.style.cssText='margin:14px 0;padding:14px;background:#fff;border:1px solid #cdddf6;border-radius:12px;box-shadow:0 2px 9px rgba(27,65,120,.05)';
    var head=document.createElement('div');head.style.cssText='display:flex;justify-content:space-between;gap:10px;align-items:center;flex-wrap:wrap';
    var title=document.createElement('strong');title.style.cssText='font-weight:800;color:#183762;font-size:13px';title.textContent='✂ Rencana Pemotongan per Lembar';head.appendChild(title);
    var status=document.createElement('span');status.style.cssText='font-size:11px;color:#176b45;font-weight:700';status.textContent='Validasi aktif';head.appendChild(status);wrap.appendChild(head);
    var toolbar=document.createElement('div');toolbar.style.cssText='display:flex;gap:7px;flex-wrap:wrap;margin-bottom:14px;padding:10px 0 12px;border-bottom:1px solid #e7edf7';wrap.appendChild(toolbar);
    function button(label,fn){var b=document.createElement('button');b.type='button';b.className='tech-add';b.textContent=label;b.addEventListener('click',fn);toolbar.appendChild(b);return b;}
    var palette=['#347de1','#10a8aa','#7858d8','#dd8c25','#d45b8a','#308b61','#687cbd','#bd6948'];
    var hidden=row.querySelector('.manual-cut-layout');
    var seed=[];sheets.forEach(function(sh,si){sh.placed.forEach(function(p,pi){seed.push({id:'p'+(seed.length+1),group:p.group,sheet:si,x:p.x,y:p.y,w:p.w,h:p.h,base_w:p.w,base_h:p.h,rotated:!!p.rotated});});});
    var state=seed;
    if(hidden&&hidden.value){try{var saved=JSON.parse(hidden.value);if(saved&&Array.isArray(saved.pieces)&&saved.stock_width===sz[0]&&saved.stock_height===sz[1]&&saved.pieces.length===seed.length){var candidate=saved.pieces.map(function(p){return {id:String(p.id),group:Number(p.group),sheet:Number(p.sheet),x:Number(p.x),y:Number(p.y),w:Number(p.w),h:Number(p.h),base_w:Number(p.base_w||(p.rotated?p.h:p.w)),base_h:Number(p.base_h||(p.rotated?p.w:p.h)),rotated:!!p.rotated};});if(candidate.every(function(p){return Number.isFinite(p.x)&&Number.isFinite(p.y)&&Number.isFinite(p.w)&&Number.isFinite(p.h)&&Number.isFinite(p.base_w)&&Number.isFinite(p.base_h)&&p.w>0&&p.h>0&&((Math.abs(p.w-p.base_w)<1e-7&&Math.abs(p.h-p.base_h)<1e-7)||(Math.abs(p.w-p.base_h)<1e-7&&Math.abs(p.h-p.base_w)<1e-7))&&Number.isInteger(p.sheet)&&p.sheet>=0&&p.x>=settings.margin&&p.y>=settings.margin&&p.x+p.w<=sz[0]-settings.margin+1e-7&&p.y+p.h<=sz[1]-settings.margin+1e-7;})&&candidate.every(function(p,i){return !candidate.slice(i+1).some(function(q){return p.sheet===q.sheet&&p.x<q.x+q.w-1e-7&&p.x+p.w>q.x+1e-7&&p.y<q.y+q.h-1e-7&&p.y+p.h>q.y+1e-7;});})&&candidate.every(function(p){return seed.filter(function(q){return q.group===p.group&&Math.abs(q.w*q.h-p.w*p.h)<1e-6&&((Math.abs(q.w-p.w)<1e-6&&Math.abs(q.h-p.h)<1e-6)||(Math.abs(q.w-p.h)<1e-6&&Math.abs(q.h-p.w)<1e-6));}).length===candidate.filter(function(q){return q.group===p.group&&Math.abs(q.w*q.h-p.w*p.h)<1e-6&&((Math.abs(q.w-p.w)<1e-6&&Math.abs(q.h-p.h)<1e-6)||(Math.abs(q.w-p.h)<1e-6&&Math.abs(q.h-p.w)<1e-6));}).length;})&&candidate.every(function(p){var expected=seed.filter(function(q){return q.group===p.group;}).reduce(function(a,q){return a+q.w*q.h;},0),actual=candidate.filter(function(q){return q.group===p.group;}).reduce(function(a,q){return a+q.w*q.h;},0);return Math.abs(expected-actual)<Math.max(0.05,expected*0.00001);})){state=candidate;}}}catch(e){}}
    var selected=state.length?state[0].id:null,activeSheet=0,drag=null,canvasHost=document.createElement('div');wrap.appendChild(canvasHost);
    var colorLegend=document.createElement('div');colorLegend.style.cssText='display:flex;gap:13px;flex-wrap:wrap;border-top:1px solid #e7edf7;padding-top:11px;margin-top:13px;font-size:10px;color:#3e5573';
    var groups=Array.from(new Set(seed.map(function(p){return p.group;}))).sort(function(a,b){return a-b;});
    groups.forEach(function(group){var piece=seed.find(function(p){return p.group===group;}),count=seed.filter(function(p){return p.group===group;}).length;var item=document.createElement('span');item.style.cssText='display:inline-flex;align-items:center;gap:5px';var sw=document.createElement('i');sw.style.cssText='display:inline-block;width:19px;height:11px;border-radius:3px;background:'+palette[(group-1)%palette.length];item.appendChild(sw);item.appendChild(document.createTextNode('Potongan '+piece.base_w+' × '+piece.base_h+' cm ('+count+' pcs)'));colorLegend.appendChild(item);});
    var remItem=document.createElement('span');remItem.style.cssText='display:inline-flex;align-items:center;gap:5px';var remSw=document.createElement('i');remSw.style.cssText='display:inline-block;width:19px;height:11px;border:1px solid #cbd9ed;border-radius:3px;background:repeating-linear-gradient(135deg,#edf3fc,#edf3fc 5px,#dce8f8 5px,#dce8f8 9px)';remItem.appendChild(remSw);remItem.appendChild(document.createTextNode('Sisa material'));colorLegend.appendChild(remItem);wrap.appendChild(colorLegend);
    var legend=document.createElement('div');legend.style.cssText='font-size:10px;color:#526782;margin-top:9px';wrap.appendChild(legend);
    function overlap(a,b){return a.x<b.x+b.w-1e-7&&a.x+a.w>b.x+1e-7&&a.y<b.y+b.h-1e-7&&a.y+a.h>b.y+1e-7;}
    function valid(p,ignoreId){if(p.x<settings.margin-1e-7||p.y<settings.margin-1e-7||p.x+p.w>sz[0]-settings.margin+1e-7||p.y+p.h>sz[1]-settings.margin+1e-7)return false;return !state.some(function(q){if(q.id===ignoreId||q.sheet!==p.sheet)return false;if(overlap(p,q))return true;if(settings.kerf>0){var k=settings.kerf;return p.x<q.x+q.w+k-1e-7&&p.x+p.w+k>q.x+1e-7&&p.y<q.y+q.h+k-1e-7&&p.y+p.h+k>q.y+1e-7;}return false;});}
    function save(){if(hidden){hidden.value=JSON.stringify({version:1,stock_width:sz[0],stock_height:sz[1],kerf:settings.kerf,margin:settings.margin,pieces:state});}}
    function render(){canvasHost.replaceChildren();var sheetCount=Math.max(1,...state.map(function(p){return p.sheet+1;}));
      for(let si=0;si<sheetCount;si++){
        var section=document.createElement('div');section.style.cssText='margin:10px 0 12px;padding:12px;border:1px solid '+(activeSheet===si?'#8fb5f1':'#dce7f6')+';border-radius:10px;background:#fff';
        var shHead=document.createElement('div');shHead.style.cssText='display:flex;justify-content:space-between;align-items:center;margin-bottom:11px;gap:8px;flex-wrap:wrap';
        var shTitle=document.createElement('div');shTitle.style.cssText='display:inline-flex;flex-direction:column;align-items:center;justify-content:center;min-width:88px;padding:7px 11px;border:1px solid #c9d9f1;border-radius:8px;background:#f3f7fe;color:#1a3764;font-size:11px;line-height:1.45';var shName=document.createElement('strong');shName.textContent='Lembar '+(si+1);shTitle.appendChild(shName);var shDim=document.createElement('span');shDim.textContent=sz[0]+' × '+sz[1]+' cm';shTitle.appendChild(shDim);shHead.appendChild(shTitle);
        var shBtn=document.createElement('button');shBtn.type='button';shBtn.className='tech-add';shBtn.textContent=activeSheet===si?'Lembar aktif':'Pilih lembar';shBtn.addEventListener('click',function(idx){return function(){activeSheet=idx;render();};}(si));shHead.appendChild(shBtn);
        if(!state.some(function(p){return p.sheet===si;})){
          var del=document.createElement('button');del.type='button';del.className='tech-remove';del.textContent='Hapus lembar kosong';del.style.cssText='width:auto;height:auto;padding:7px 9px';
          del.addEventListener('click',function(idx){return function(){
            if(state.some(function(p){return p.sheet===idx;}))return;
            state.forEach(function(p){if(p.sheet>idx)p.sheet--;});
            activeSheet=Math.max(0,Math.min(activeSheet,Math.max(0,...state.map(function(p){return p.sheet;}))));
            save();render();status.textContent='Lembar kosong dihapus';status.style.color='#176b45';
          };}(si));shHead.appendChild(del);
        }
        section.appendChild(shHead);
        let svg=document.createElementNS('http://www.w3.org/2000/svg','svg');svg.setAttribute('viewBox','0 0 '+sz[1]+' '+sz[0]);svg.setAttribute('role','group');svg.setAttribute('aria-label','Editor potongan lembar '+(si+1));svg.style.cssText='display:block;width:100%;max-width:760px;height:auto;touch-action:none;background:#fff;border:1px solid #cddbf1;border-radius:8px';
        // SJR-NESTING-V7-LANDSCAPE-PERMANENT: visual rotation only; no stock geometry or saved layout migration.
        let drawingLayer=document.createElementNS(svg.namespaceURI,'g');
        drawingLayer.setAttribute('transform','translate('+sz[1]+' 0) rotate(90)');drawingLayer.setAttribute('data-v7-coordinate-layer','1');
        svg.appendChild(drawingLayer);
        if(settings.margin>0){var mr=document.createElementNS(svg.namespaceURI,'rect');[['x',settings.margin],['y',settings.margin],['width',sz[0]-2*settings.margin],['height',sz[1]-2*settings.margin],['fill','none'],['stroke','#c04444'],['stroke-dasharray','2 1'],['stroke-width',Math.max(sz[0],sz[1])/500]].forEach(function(a){mr.setAttribute(a[0],a[1]);});drawingLayer.appendChild(mr);}
        state.filter(function(p){return p.sheet===si;}).forEach(function(p){var g=document.createElementNS(svg.namespaceURI,'g');g.dataset.pieceId=p.id;g.style.cursor='grab';var rect=document.createElementNS(svg.namespaceURI,'rect');[['x',p.x],['y',p.y],['width',p.w],['height',p.h],['fill',palette[(p.group-1)%palette.length]],['stroke',p.id===selected?'#153f94':'#ffffff'],['stroke-width',p.id===selected?Math.max(sz[0],sz[1])/150:Math.max(sz[0],sz[1])/500]].forEach(function(a){rect.setAttribute(a[0],a[1]);});g.appendChild(rect);var txt=document.createElementNS(svg.namespaceURI,'text');txt.setAttribute('x',p.x+p.w/2);txt.setAttribute('y',p.y+p.h/2);txt.setAttribute('text-anchor','middle');txt.setAttribute('dominant-baseline','middle');var originalW=Number(p.base_w)||p.w,originalH=Number(p.base_h)||p.h;
        var formatCm=function(n){return Number(n.toFixed(2)).toLocaleString('id-ID',{maximumFractionDigits:2});};
        var sizeLabel=formatCm(originalW)+' × '+formatCm(originalH)+' cm';
        // Text remains horizontal after rotation; fit the label inside the piece.
        var fontSize=Math.min(6,Math.max(1.6,p.h*0.22),p.w/(sizeLabel.length*0.59));
        txt.setAttribute('font-size',Math.max(1.4,fontSize));
        txt.setAttribute('font-weight','750');txt.setAttribute('fill','#ffffff');
        txt.setAttribute('pointer-events','none');txt.setAttribute('transform','rotate(-90 '+(p.x+p.w/2)+' '+(p.y+p.h/2)+')');txt.textContent=sizeLabel;g.appendChild(txt);
          g.addEventListener('pointerdown',function(e){
            if(e.button!==0 && e.pointerType==='mouse')return;
            e.preventDefault();selected=p.id;activeSheet=si;
            var pt=point(e,svg);
            drag={id:p.id,pointerId:e.pointerId,svg:svg,dx:pt.x-p.x,dy:pt.y-p.y,
              original:{x:p.x,y:p.y,sheet:p.sheet},preview:{x:p.x,y:p.y}};
            svg.setPointerCapture(e.pointerId);
            // Keep the SVG mounted throughout the drag; do not rerender on click.
            svg.querySelectorAll('[data-piece-id]').forEach(function(el){
              var r=el.querySelector('rect');if(r)r.setAttribute('stroke-width',el.dataset.pieceId===p.id?Math.max(sz[0],sz[1])/150:Math.max(sz[0],sz[1])/500);
            });
          });
          drawingLayer.appendChild(g);});
        svg.addEventListener('pointermove',function(e){
          if(!drag||drag.svg!==svg||drag.pointerId!==e.pointerId)return;
          var p=state.find(function(q){return q.id===drag.id;});if(!p)return;
          var pt=point(e,svg),lo=settings.margin;
          var x=Math.max(lo,Math.min(sz[0]-lo-p.w,pt.x-drag.dx));
          var y=Math.max(lo,Math.min(sz[1]-lo-p.h,pt.y-drag.dy));
          drag.preview={x:x,y:y};
          var el=Array.from(svg.querySelectorAll('[data-piece-id]')).find(function(g){return g.dataset.pieceId===p.id;});
          if(el){var r=el.querySelector('rect'),t=el.querySelector('text'),candidate=Object.assign({},p,{x:x,y:y});
            r.setAttribute('x',x);r.setAttribute('y',y);
            r.setAttribute('stroke',valid(candidate,p.id)?'#153f94':'#cf354a');
            t.setAttribute('x',x+p.w/2);t.setAttribute('y',y+p.h/2);t.setAttribute('transform','rotate(-90 '+(x+p.w/2)+' '+(y+p.h/2)+')');
          }
        });
        function finishDrag(e,cancelled){
          if(!drag||drag.svg!==svg||drag.pointerId!==e.pointerId)return;
          var d=drag;drag=null;
          var p=state.find(function(q){return q.id===d.id;});if(!p)return;
          var chosen=null;
          if(!cancelled){
            var x=d.preview.x,y=d.preview.y,k=settings.kerf,threshold=Math.max(1.2,Math.min(3,Math.min(sz[0],sz[1])*0.025));
            // Magnetic guides: stock edges and both sides of other pieces, kerf-aware.
            var xs=[settings.margin,sz[0]-settings.margin-p.w],ys=[settings.margin,sz[1]-settings.margin-p.h];
            state.forEach(function(q){if(q.id===p.id||q.sheet!==p.sheet)return;
              xs.push(q.x+q.w+k,q.x-p.w-k);ys.push(q.y+q.h+k,q.y-p.h-k);
            });
            var cx=xs.filter(function(v){return Math.abs(v-x)<=threshold;});
            var cy=ys.filter(function(v){return Math.abs(v-y)<=threshold;});
            cx.push(x);cy.push(y);
            var choices=[];
            cx.forEach(function(xx){cy.forEach(function(yy){
              var c=Object.assign({},p,{x:xx,y:yy});
              if(valid(c,p.id))choices.push({c:c,score:(xx-x)*(xx-x)+(yy-y)*(yy-y),snapped:xx!==x||yy!==y});
            });});
            choices.sort(function(a,b){return a.score-b.score||(Number(b.snapped)-Number(a.snapped));});
            chosen=choices.length?choices[0].c:null;
          }
          if(chosen){p.x=chosen.x;p.y=chosen.y;status.textContent='Posisi tersimpan · magnetic snap aktif';status.style.color='#176b45';}
          else{p.x=d.original.x;p.y=d.original.y;status.textContent=cancelled?'Pemindahan dibatalkan':'Posisi ditolak: bertabrakan atau melanggar kerf';status.style.color=cancelled?'#526782':'#b42335';}
          save();render();
        }
        svg.addEventListener('pointerup',function(e){finishDrag(e,false);});
        svg.addEventListener('pointercancel',function(e){finishDrag(e,true);});
        svg.addEventListener('lostpointercapture',function(e){if(drag&&drag.svg===svg)finishDrag(e,true);});
        section.appendChild(svg);canvasHost.appendChild(section);
      }
      var p=state.find(function(q){return q.id===selected;});legend.textContent=p?'Terpilih: potongan '+p.id+' · ukuran '+p.w+' × '+p.h+' cm · posisi X '+p.x.toFixed(1)+' / Y '+p.y.toFixed(1)+' cm · lembar '+(p.sheet+1):'Belum ada potongan.';
      rotateBtn.disabled=!p;nextBtn.disabled=!p;newBtn.disabled=!p;refreshTargets();}
    function point(e,svg){var pt=svg.createSVGPoint();pt.x=e.clientX;pt.y=e.clientY;var layer=svg.querySelector('g[data-v7-coordinate-layer]');var m=(layer||svg).getScreenCTM();if(m){pt=pt.matrixTransform(m.inverse());}return {x:pt.x,y:pt.y};}
    function renderLive(svg,si){var old=svg.querySelectorAll('g');old.forEach(function(g){var p=state.find(function(q){return q.id===g.dataset.pieceId;});if(!p)return;var r=g.querySelector('rect'),t=g.querySelector('text');r.setAttribute('x',p.x);r.setAttribute('y',p.y);t.setAttribute('x',p.x+p.w/2);t.setAttribute('y',p.y+p.h/2);});}
    // V2: rotate in place when possible; otherwise find the nearest legal placement
    // on the SAME sheet. All candidates pass the existing margin/kerf/collision validator.
    function nearestRotatedPlacement(p){
      var w=p.h,h=p.w,lo=settings.margin,hiX=sz[0]-settings.margin-w,hiY=sz[1]-settings.margin-h;
      if(hiX<lo-1e-7||hiY<lo-1e-7)return null;
      var xs=[lo,hiX,p.x,p.x+(p.w-w)/2],ys=[lo,hiY,p.y,p.y+(p.h-h)/2];
      state.forEach(function(q){if(q.id===p.id||q.sheet!==p.sheet)return;
        xs.push(q.x-w-settings.kerf,q.x+q.w+settings.kerf,q.x,q.x+q.w-w);
        ys.push(q.y-h-settings.kerf,q.y+q.h+settings.kerf,q.y,q.y+q.h-h);
      });
      function coords(values,hi){return [...new Set(values.filter(Number.isFinite).map(function(v){return Math.round(Math.max(lo,Math.min(hi,v))*1000000)/1000000;}))];}
      xs=coords(xs,hiX);ys=coords(ys,hiY);
      var best=null;
      xs.forEach(function(x){ys.forEach(function(y){var c=Object.assign({},p,{x:x,y:y,w:w,h:h,rotated:!p.rotated});
        if(!valid(c,p.id))return;
        var score=Math.pow((x+w/2)-(p.x+p.w/2),2)+Math.pow((y+h/2)-(p.y+p.h/2),2);
        if(!best||score<best.score-1e-7)best={candidate:c,score:score};
      });});
      return best&&best.candidate;
    }
    var rotateBtn=button('Putar 90°',function(){
      var p=state.find(function(q){return q.id===selected;});if(!p)return;
      var c=Object.assign({},p,{w:p.h,h:p.w,rotated:!p.rotated});
      var moved=false;
      if(!valid(c,p.id)){c=nearestRotatedPlacement(p);moved=!!c;}
      if(c){p.x=c.x;p.y=c.y;p.w=c.w;p.h=c.h;p.rotated=c.rotated;
        status.textContent=moved?'Rotasi berhasil · dipindahkan ke ruang terdekat':'Rotasi berhasil di posisi semula';
        status.style.color='#176b45';save();render();
      }else{status.textContent='Rotasi tidak memungkinkan: tidak ada ruang valid pada lembar ini. Geser potongan lain atau gunakan Pindah lembar.';status.style.color='#b42335';}
    });
    function moveSelected(target){
      var p=state.find(function(q){return q.id===selected;});if(!p)return;
      if(target===p.sheet){status.textContent='Potongan sudah berada pada lembar itu';return;}
      // Search legal positions on destination sheet, including edges of existing pieces.
      var xs=[settings.margin,sz[0]-settings.margin-p.w],ys=[settings.margin,sz[1]-settings.margin-p.h];
      state.forEach(function(q){if(q.sheet!==target||q.id===p.id)return;
        xs.push(q.x+q.w+settings.kerf,q.x-p.w-settings.kerf);
        ys.push(q.y+q.h+settings.kerf,q.y-p.h-settings.kerf);
      });
      var best=null;
      xs.forEach(function(x){ys.forEach(function(y){var c=Object.assign({},p,{sheet:target,x:x,y:y});
        if(valid(c,p.id)&&(!best||y<best.y-1e-7||(Math.abs(y-best.y)<1e-7&&x<best.x)))best=c;
      });});
      if(!best){status.textContent='Tidak ada ruang valid pada lembar tujuan';status.style.color='#b42335';return;}
      p.sheet=target;p.x=best.x;p.y=best.y;
      // Compact trailing empty sheets automatically; preserve indices of occupied sheets.
      activeSheet=target;save();render();status.textContent='Potongan dipindahkan ke Lembar '+(target+1);status.style.color='#176b45';
    }
    var targetSelect=document.createElement('select');targetSelect.className='tech-field';targetSelect.style.cssText='width:auto;max-width:165px;height:35px';targetSelect.setAttribute('aria-label','Lembar tujuan');toolbar.appendChild(targetSelect);
    var nextBtn=button('Pindah ke lembar dipilih',function(){moveSelected(Number(targetSelect.value));});
    var newBtn=button('+ Tambah lembar baru',function(){moveSelected(Math.max(1,...state.map(function(p){return p.sheet+1;})));});
    function refreshTargets(){var count=Math.max(1,...state.map(function(p){return p.sheet+1;}));var current=targetSelect.value;targetSelect.replaceChildren();
      for(var i=0;i<count;i++){var option=document.createElement('option');option.value=String(i);option.textContent='Lembar '+(i+1);targetSelect.appendChild(option);}
      var selectedPiece=state.find(function(p){return p.id===selected;});
      var other=Array.from(targetSelect.options).find(function(o){return !selectedPiece||Number(o.value)!==selectedPiece.sheet;});
      targetSelect.value=other?other.value:(current&&Number(current)<count?current:'0');
    }
    button('Kembalikan susunan otomatis',function(){state=seed.map(function(p){return Object.assign({},p);});selected=state[0]?.id||null;activeSheet=0;save();status.textContent='Susunan otomatis dipulihkan';status.style.color='#176b45';render();});
    render();save();compactGroup(result,wrap,'cut','Rencana Pemotongan per Lembar','Lihat dan atur susunan potongan');
  }
  function v7Nest(panels,stockW,stockH,kerf,margin){
    var usableW=stockW-2*margin,usableH=stockH-2*margin;
    if(!(usableW>0&&usableH>0))return {error:'Margin terlalu besar dibanding ukuran lembar master.'};
    var sheets=[];
    function orientations(p){return p.w===p.h?[[p.w,p.h,false]]:[[p.w,p.h,false],[p.h,p.w,true]];}
    var invalidPanel=false;
    panels.forEach(function(panel){
      if(invalidPanel)return;
      var best=null;
      // Try every existing shelf and both orientations; choose the tightest fit.
      sheets.forEach(function(sheet,si){sheet.shelves.forEach(function(shelf,ri){
        orientations(panel).forEach(function(o){var w=o[0],h=o[1],x=shelf.usedWidth+(shelf.placed?kerf:0);
          if(h<=shelf.h+1e-8&&x+w<=usableW+1e-8){var score=(usableW-(x+w))+Math.max(0,shelf.h-h)*0.20;
            if(!best||score<best.score)best={kind:'shelf',sheet:si,shelf:ri,x:x,y:shelf.y,w:w,h:h,rotated:o[2],score:score};}
        });
      });});
      if(best){var sh=sheets[best.sheet],sl=sh.shelves[best.shelf];sl.usedWidth=best.x+best.w;sl.placed=true;sh.placed.push({x:margin+best.x,y:margin+best.y,w:best.w,h:best.h,group:panel.group,rotated:best.rotated});return;}
      // No shelf fits: open a new shelf on an existing sheet if possible.
      var newShelf=null;
      sheets.forEach(function(sheet,si){orientations(panel).forEach(function(o){var w=o[0],h=o[1],y=sheet.usedHeight+(sheet.shelves.length?kerf:0);
        if(w<=usableW+1e-8&&y+h<=usableH+1e-8){var score=(usableH-(y+h))+(usableW-w)*0.20;
          if(!newShelf||score<newShelf.score)newShelf={sheet:si,y:y,w:w,h:h,rotated:o[2],score:score};}
      });});
      if(newShelf){var sh=sheets[newShelf.sheet];sh.shelves.push({y:newShelf.y,h:newShelf.h,usedWidth:newShelf.w,placed:true});sh.usedHeight=newShelf.y+newShelf.h;sh.placed.push({x:margin,y:margin+newShelf.y,w:newShelf.w,h:newShelf.h,group:panel.group,rotated:newShelf.rotated});return;}
      // Create a new stock sheet; choose orientation with the least remaining bounding waste.
      var choices=orientations(panel).filter(function(o){return o[0]<=usableW+1e-8&&o[1]<=usableH+1e-8;}).map(function(o){return {w:o[0],h:o[1],rotated:o[2],score:(usableW-o[0])*(usableH-o[1])};}).sort(function(a,b){return a.score-b.score;});
      if(!choices.length){invalidPanel=true;return;}
      var c=choices[0],sheet={usedHeight:c.h,shelves:[{y:0,h:c.h,usedWidth:c.w,placed:true}],placed:[{x:margin,y:margin,w:c.w,h:c.h,group:panel.group,rotated:c.rotated}]};sheets.push(sheet);
    });
    if(invalidPanel)return {error:'Ada ukuran potongan yang tidak muat pada area lembar setelah margin. Periksa ukuran, orientasi, atau margin.'};
    return {sheets:sheets,usableArea:usableW*usableH};
  }

  // MM05_BAR_V1 - kalkulator batang independen; tidak mengubah v7Nest.
  function mm05IsBar(o){
    if(!o)return false;
    var u=String(o.unit_label||o.unit||'').toLowerCase();
    return /\bbatang\b/.test(u)||String(o.unit||'').toLowerCase()==='btg';
  }
  function mm05BarLength(o){
    var a=Array.isArray(o.specification_attributes)?o.specification_attributes:[];
    var x=a.find(function(a){return /panjang|length/i.test(String(a.name||''));});
    if(!x)return null;
    var n=Number(String(x.value).replace(',','.'));if(!(n>0))return null;
    var u=String(x.unit||'').toLowerCase().trim();
    if(u==='mm'||/milimeter|millimeter/.test(u))return n/10;
    if(u==='cm'||/sentimeter|centimeter/.test(u))return n;
    if(u==='m'||/^(meter|metre)$/.test(u))return n*100;
    if(u==='km'||/kilometer/.test(u))return n*100000;
    return null; // satuan tak dikenal: jangan mengarang konversi
  }
  // MM05_JOIN_MANUAL_V1: manual-only joins; estimated segments, no structural approval.
  function mm05BarCalc(row,o,result,line){
    var length=mm05BarLength(o);
    if(!length){line('Panjang master atau satuannya belum tersedia di MM-05.');return;}
    var rows=Array.from(row.querySelectorAll('.v6-size-row'));
    var requests=[],total=0;
    for(var i=0;i<rows.length;i++){
      var p=Number(rows[i].querySelector('.v6-length').value),q=Number(rows[i].querySelector('.v6-qty').value);
      if(!(p>0)||!Number.isFinite(p)||!Number.isInteger(q)||q<1){line('Isi panjang dan jumlah pcs yang valid.');return;}
      if(total+q>2500){line('Maksimum 2.500 potongan per simulasi.');return;}
      total+=q;for(var j=0;j<q;j++)requests.push(p);
    }
    var kerf=Number(row.querySelector('.v7-kerf')?.value||0),margin=Number(row.querySelector('.v7-margin')?.value||0);
    if(!Number.isFinite(kerf)||kerf<0||kerf>5||!Number.isFinite(margin)||margin<0||margin>50){line('Kerf 0–5 cm, margin 0–50 cm.');return;}
    var capacity=length-2*margin,mode='join'; // MM05_JOIN_AUTO_V2
    if(capacity<=kerf){line('Kapasitas batang tidak cukup setelah kerf dan margin.');return;}
    if(mode!=='join'&&requests.some(function(p){return p+kerf>capacity+1e-8;})){
      line('Potongan melebihi panjang master. Mode Potong Biasa tidak mengizinkan sambungan.',true);
      line('Jika pekerjaan mengizinkan, Production harus memilih “Dengan sambungan” secara manual.');return;
    }
    var qtyInput=row.querySelector('.dynamic-quantity-fields input[name$="[quantity]"]');if(qtyInput)qtyInput.value=String(total);
    var segments=[],joinCount=0,segmentLimit=5000;
    for(var r=0;r<requests.length;r++){
      var remain=requests[r],parts=[];
      if(mode==='join'&&remain+kerf>capacity+1e-8){
        while(remain>1e-7){
          var part=Math.min(remain,capacity-kerf);
          if(!(part>0)||segments.length>=segmentLimit){line('Terlalu banyak segmen untuk disimulasikan.');return;}
          segments.push({p:part,job:r+1});parts.push(part);remain-=part;
          if(remain<1e-7)remain=0;
        }
        joinCount+=parts.length-1;
      }else segments.push({p:remain,job:r+1});
    }
    segments.sort(function(a,b){return b.p-a.p;});
    var bars=[];
    segments.forEach(function(s){var b=bars.find(function(b){return b.used+s.p+kerf<=capacity+1e-8;});if(!b){b={used:0,parts:[]};bars.push(b);}b.used+=s.p+kerf;b.parts.push(s);});
    var totalLength=requests.reduce(function(s,x){return s+x;},0);
    // SJR_BAR_COST_SUMMARY_V1
    var price=Number(o.reference_price), priceAvailable=o.reference_price!==null&&o.reference_price!==undefined&&String(o.reference_price).trim()!==''&&Number.isFinite(price)&&price>=0;
    var stockLength=bars.length*length, purchase=stockLength/length*price, consumed=totalLength/length*price;
    var grossRestLength=Math.max(0,stockLength-totalLength), utilization=stockLength?totalLength/stockLength*100:0;
    var usableRest=bars.reduce(function(sum,b){return sum+Math.max(0,capacity-b.used);},0);
    function el(tag,text,style,parent){var e=document.createElement(tag);if(text!==null)e.textContent=text;if(style)e.style.cssText=style;if(parent)parent.appendChild(e);return e;}
    function money(n){return priceAvailable?mm05Rupiah(n):'Belum tersedia';}
    var summary=el('section',null,'margin:14px 0 18px;color:#19375e',result);
    el('strong','Ringkasan Perhitungan Batangan','display:block;font-size:13px;margin-bottom:12px',summary);
    var stats=el('div',null,'display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:7px',summary);stats.className='sjr-bar-stat-grid';
    function stat(label,value,sub){var c=el('div',null,'min-width:0;background:#f1f5fb;border:1px solid #dce7f5;border-radius:7px;padding:8px',stats);el('small',label,'display:block;color:#647d9d;font-weight:650;font-size:10px',c);el('strong',value,'display:block;font-size:15px;color:#193b68;overflow-wrap:anywhere',c);el('small',sub,'display:block;color:#647d9d;font-size:10px',c);}
    stat('Kebutuhan bahan',bars.length+' batang',fmt(length)+' cm per batang');
    stat('Total panjang potongan',fmt(totalLength)+' cm',total+' pcs');
    stat('Sisa panjang kerja teoritis',fmt(usableRest)+' cm','Setelah kerf dan margin');
    stat('Harga master',money(price),'Per batang');
    el('strong','Pemanfaatan panjang batang · '+fmt(utilization)+'%','display:block;font-size:11px;margin:10px 0 5px',summary);
    var track=el('div',null,'height:8px;border-radius:8px;background:#dce6f4;overflow:hidden',summary);el('div',null,'height:100%;background:#3479d6;width:'+Math.min(100,utilization)+'%',track);
    el('small','Panjang terpakai '+fmt(totalLength)+' cm · Sisa bruto teoritis '+fmt(grossRestLength)+' cm','display:block;margin:5px 0 14px;color:#647d9d',summary);
    el('strong','Daftar Panjang Potongan','display:block;font-size:12px;margin:12px 0 7px',summary);
    var wrap=el('div',null,'overflow-x:auto;border:1px solid #d3e0f2;border-radius:7px',summary);
    // SJR_BAR_COST_TABLE_FIX_V11: isolate from outer material table card styles.
    var table=el('div',null,'width:100%;min-width:440px;font-size:11px;color:#19375e',wrap);table.setAttribute('role','table');table.setAttribute('aria-label','Daftar Panjang Potongan');
    var head=el('div',null,'background:#edf3fc',table),body=el('div',null,'',table);head.setAttribute('role','rowgroup');body.setAttribute('role','rowgroup');
    function addRow(parent,values,header,bold){var tr=el('div',null,'display:grid;grid-template-columns:minmax(38px,.45fr) minmax(95px,1.4fr) minmax(65px,.75fr) minmax(100px,1.2fr) minmax(110px,1.3fr);align-items:center;min-height:30px;border-bottom:1px solid #e0e8f3;box-sizing:border-box',parent);tr.setAttribute('role','row');values.forEach(function(v,i){var cell=el('div',v,'min-width:0;padding:7px 8px;box-sizing:border-box;overflow-wrap:anywhere;text-align:'+(i>=2?'right':'left')+';'+(bold||i===4?'font-weight:700;':''),tr);cell.setAttribute('role',header?'columnheader':'cell');});}
    addRow(head,['No.','Panjang (cm)','Jumlah','Harga / pcs','Total Harga'],true,true);
    var grouped=new Map();requests.forEach(function(p){grouped.set(p,(grouped.get(p)||0)+1);});
    Array.from(grouped.entries()).forEach(function(x,i){var unit=price*x[0]/length;addRow(body,[String(i+1),fmt(x[0]),x[1]+' pcs',money(unit),money(unit*x[1])],false,false);});
    addRow(body,['','Total',total+' pcs','',money(consumed)],false,true);
    el('small','Harga potongan berdasarkan proporsi panjang batang master; total dihitung sebelum pembulatan rupiah.','display:block;color:#64748b;font-size:10px;margin:6px 0 16px',summary);
    el('strong','Rincian Estimasi Biaya','display:block;font-size:12px;margin-bottom:8px',summary);
    var grid=el('div',null,'display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px',summary);grid.className='sjr-bar-cost-grid';
    function cost(label,value,sub,bg,border,color){var c=el('div',null,'min-width:0;border:1px solid '+border+';border-radius:7px;padding:12px;background:'+bg+';display:flex;flex-direction:column;gap:5px',grid);el('span',label,'font-size:11px;font-weight:650;color:#526b83',c);el('strong',money(value),'font-size:19px;line-height:1.35;font-variant-numeric:tabular-nums;overflow-wrap:anywhere;color:'+color,c);el('small',sub,'font-size:10px;color:#64748b',c);}
    cost('Total Biaya Pembelian',purchase,bars.length+' batang material utuh','#f1f5fb','#dce6f3','#193b68');
    cost('Estimasi Nilai Sisa Material',Math.max(0,purchase-consumed),'Selisih teoritis, termasuk kerf dan margin','#f5f7f6','#e0e7e3','#466456');
    cost('Nilai Material Terpakai',consumed,'Berdasarkan panjang potongan bersih','#eef6f1','#d9e8df','#285c40');
    if(!document.getElementById('sjr-bar-cost-responsive-v1')){var css=el('style','@media(max-width:650px){.sjr-bar-cost-grid{grid-template-columns:1fr!important}.sjr-bar-stat-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}}','',document.head);css.id='sjr-bar-cost-responsive-v1';}
    line('Mode: '+(mode==='join'?'SAMBUNG OTOMATIS BILA DIPERLUKAN':'POTONG BIASA')+'.',true);
    line('Metode alokasi batang: First Fit Decreasing (estimasi, bukan optimasi global).');
    line('Segmen: '+segments.length+' | Titik sambungan: '+joinCount+' | Kerf '+kerf+' cm/segmen; margin '+margin+' cm/ujung.');
    compactGroup(result,summary,'cost','Estimasi Biaya Material','Kebutuhan '+bars.length+' batang · '+fmt(utilization)+'% terpakai');
    // MM05_BAR_PLAN_UI_V1: visual only; allocation, quantity, pricing and saving unchanged.
    // SJR_MATERIAL_GROUPING_FIX_V1
    var costGroup=result.querySelector('details[data-compact-key="cost"]');
    var costContent=costGroup&&costGroup.querySelector('.sjr-compact-content');
    if(costContent){while(costGroup.nextSibling)costContent.appendChild(costGroup.nextSibling);}

    var plan=document.createElement('section');plan.className='mm05-bar-plan';
    plan.style.cssText='margin:14px 0;padding:14px;border:1px solid #cdddf6;border-radius:12px;background:#fff;box-shadow:0 2px 9px rgba(27,65,120,.05)';
    var heading=document.createElement('div');heading.style.cssText='font-weight:800;color:#183762;font-size:13px;margin-bottom:13px';heading.textContent='✂ Rencana Pemotongan per Batang';plan.appendChild(heading);
    var unique=Array.from(new Set(segments.map(function(s){return String(Number(s.p.toFixed(4)));}))).map(Number).sort(function(a,b){return a-b;});
    var palette=['#347de1','#10a8aa','#7858d8','#dd8c25','#d45b8a','#308b61','#687cbd','#bd6948'];
    function fmt(n){return n.toLocaleString('id-ID',{maximumFractionDigits:2});}
    function colorFor(n){var idx=unique.findIndex(function(v){return Math.abs(v-n)<0.0001;});return palette[(idx<0?0:idx)%palette.length];}
    bars.forEach(function(b,i){
      var outer=document.createElement('div');outer.style.cssText='display:flex;align-items:center;gap:10px;margin:10px 0;min-width:0';
      var badge=document.createElement('div');badge.style.cssText='width:83px;flex:0 0 83px;text-align:center;padding:8px 3px;border:1px solid #c9d9f1;border-radius:8px;background:#f3f7fe;color:#1a3764;font-size:11px;line-height:1.4';
      var strong=document.createElement('strong');strong.textContent='Batang '+(i+1);badge.appendChild(strong);
      var sub=document.createElement('div');sub.textContent=fmt(length)+' cm';badge.appendChild(sub);outer.appendChild(badge);
      var track=document.createElement('div');track.style.cssText='display:flex;flex:1;min-width:0;height:43px;overflow:hidden;border:1px solid #cddbf1;border-radius:8px;background:#f0f4fa';
      b.parts.forEach(function(part){
        var tile=document.createElement('div');tile.style.cssText='box-sizing:border-box;min-width:0;display:flex;flex-direction:column;align-items:center;justify-content:center;overflow:hidden;border-right:1px solid rgba(255,255,255,.8);color:white;font-size:10px;font-weight:750;background:'+colorFor(part.p)+';width:'+((part.p+kerf)/length*100)+'%';
        tile.title=fmt(part.p)+' cm · P'+part.job+(kerf?' · kerf '+fmt(kerf)+' cm':'');
        var label=document.createElement('span');label.style.cssText='white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%;padding:0 2px';label.textContent=fmt(part.p)+' cm';tile.appendChild(label);
        if((part.p+kerf)/length>=.085){var id=document.createElement('small');id.style.cssText='font-size:9px;font-weight:500;opacity:.95';id.textContent='P'+part.job;tile.appendChild(id);}
        track.appendChild(tile);
      });
      var remainder=Math.max(0,capacity-b.used),grossRest=Math.max(0,length-b.used-2*margin);
      if(grossRest>0.00001){
        var leftover=document.createElement('div');leftover.style.cssText='min-width:0;display:flex;align-items:center;justify-content:center;text-align:center;color:#36516f;font-size:10px;font-weight:700;background:repeating-linear-gradient(135deg,#edf3fc,#edf3fc 5px,#dce8f8 5px,#dce8f8 9px);width:'+(grossRest/length*100)+'%';
        leftover.textContent=(grossRest/length>=.095?'Sisa '+fmt(remainder)+' cm':'');leftover.title='Sisa area kerja '+fmt(remainder)+' cm';track.appendChild(leftover);
      }
      outer.appendChild(track);plan.appendChild(outer);
      if(grossRest/length<.095 && remainder>0){var tiny=document.createElement('div');tiny.style.cssText='text-align:right;color:#526987;font-size:10px;margin:-7px 0 8px';tiny.textContent='Sisa batang '+(i+1)+': '+fmt(remainder)+' cm';plan.appendChild(tiny);}
    });
    var legend=document.createElement('div');legend.style.cssText='display:flex;gap:13px;flex-wrap:wrap;border-top:1px solid #e7edf7;padding-top:11px;margin-top:13px;font-size:10px;color:#3e5573';
    unique.forEach(function(n){var count=segments.filter(function(s){return Math.abs(s.p-n)<.0001;}).length;var item=document.createElement('span');item.style.cssText='display:inline-flex;align-items:center;gap:5px';var sw=document.createElement('i');sw.style.cssText='display:inline-block;width:19px;height:11px;border-radius:3px;background:'+colorFor(n);item.appendChild(sw);item.appendChild(document.createTextNode('Potongan '+fmt(n)+' cm ('+count+' segmen)'));legend.appendChild(item);});
    var left=document.createElement('span');left.style.cssText='display:inline-flex;align-items:center;gap:5px';var sw=document.createElement('i');sw.style.cssText='display:inline-block;width:19px;height:11px;border:1px solid #cbd9ed;border-radius:3px;background:repeating-linear-gradient(135deg,#edf3fc,#edf3fc 5px,#dce8f8 5px,#dce8f8 9px)';left.appendChild(sw);left.appendChild(document.createTextNode('Sisa material'));legend.appendChild(left);plan.appendChild(legend);
    var cutGroup=compactGroup(result,plan,'cut','Rencana Pemotongan per Batang',bars.length+' batang · '+segments.length+' segmen');

    if(mode==='join')line('PERINGATAN: simulasi tidak memasukkan overlap, bahan penguat, kekuatan sambungan, atau biaya pengelasan. Wajib verifikasi teknis Production sebelum digunakan.',true);
    line('Sisa teoritis belum menjadi stok; pola potong harus diverifikasi Production.');
    var cutContent=cutGroup.querySelector('.sjr-compact-content');
    if(cutContent){while(cutGroup.nextSibling)cutContent.appendChild(cutGroup.nextSibling);}
  }
  function mm05BarUi(row,isBar){
    var box=row.querySelector('[data-v6-sizes]');if(!box)return;
    var joinControl=box.querySelector('.mm05-join-control');if(joinControl){joinControl.style.display='none';var joinSelect=joinControl.querySelector('select');if(joinSelect){joinSelect.value='join';joinSelect.disabled=true;}}
    var heading=box.querySelector('strong');if(heading)heading.textContent=isBar?'Daftar Panjang Potongan Batang (Multi-Size)':'Daftar Ukuran Kebutuhan (Multi-Size)';
    box.querySelectorAll('.v6-size-row').forEach(function(r){var w=r.querySelector('.v6-width');if(w){w.closest('label').style.display=isBar?'none':'';w.disabled=isBar;}});
    var margin=box.querySelector('.v7-margin');if(margin){var label=margin.closest('label');if(label)label.childNodes[0].textContent=isBar?'Margin ujung batang (cm)':'Margin tepi lembar (cm)';}
  }

  // SJR_COMPACT_PRODUCTION_WORKSPACE_V1: presentation only; retain existing nodes and handlers.
  function compactGroup(result,node,key,title,meta){
    var group=document.createElement('details');group.className='sjr-compact-group sjr-compact-calc';group.dataset.compactKey=key;
    group.open=!!(result._sjrCompactOpen&&result._sjrCompactOpen[key]);
    var head=document.createElement('summary');head.className='sjr-compact-head';
    var icon=document.createElement('span');icon.className='sjr-compact-icon';icon.setAttribute('aria-hidden','true');icon.textContent=key==='cut'?'✂':'▤';head.appendChild(icon);
    var copy=document.createElement('span');copy.className='sjr-compact-copy';var label=document.createElement('b');label.textContent=title;copy.appendChild(label);
    var sub=document.createElement('span');sub.className='sjr-compact-meta';sub.textContent=meta||'Lihat rincian';copy.appendChild(sub);head.appendChild(copy);group.appendChild(head);
    var content=document.createElement('div');content.className='sjr-compact-content';group.appendChild(content);
    if(node.parentNode===result)result.insertBefore(group,node);else result.appendChild(group);content.appendChild(node);
    return group;
  }

  function recalcMaterial(row){
    var result=row.querySelector('.mm05-calculation');if(!result)return;
    var select=row.querySelector('.mm05-select'),o=mm05Catalog.find(function(x){return String(x.id)===select.value});
    var fmt=function(n){return Number(n).toLocaleString('id-ID',{maximumFractionDigits:2});};
    result._sjrCompactOpen=Object.fromEntries(Array.from(result.querySelectorAll('details[data-compact-key]')).map(function(d){return [d.dataset.compactKey,d.open];}));
    result.replaceChildren();var line=function(s,bold){var d=document.createElement('div');if(bold){var strong=document.createElement('strong');strong.textContent=s;d.appendChild(strong);}else d.textContent=s;result.appendChild(d);};
    if(!o){line('Pilih material MM-05 untuk menghitung kebutuhan lembar.');return;}
    var category=row.querySelector('[data-material-category]');if(mm05IsBar(o)){mm05BarCalc(row,o,result,line);return;}if(!category||category.value!=='sheet'){line('Kalkulator lembar hanya berlaku untuk kategori lembaran/plat.');return;}
    var sz=sheetSize(o),sizes=v6Sync(row),kerfInput=row.querySelector('.v7-kerf'),marginInput=row.querySelector('.v7-margin');
    var kerf=kerfInput&&kerfInput.value!==''?Number(kerfInput.value):0,margin=marginInput&&marginInput.value!==''?Number(marginInput.value):0;
    if(!Number.isFinite(kerf)||kerf<0||kerf>5||!Number.isFinite(margin)||margin<0||margin>50){line('Kerf harus 0–5 cm dan margin 0–50 cm.');return;}
    if(!sz||!sizes.length||sizes.some(function(x){return !(x.p>0&&x.l>0&&Number.isInteger(x.q)&&x.q>0);})){line('Isi semua ukuran dan jumlah pcs dengan angka valid. Ukuran master harus tersedia.');return;}
    var stockArea=sz[0]*sz[1],usableW=sz[0]-2*margin,usableH=sz[1]-2*margin,used=0,panels=[],details=[];
    if(!(usableW>0&&usableH>0)){line('Margin terlalu besar dibanding ukuran lembar master.');return;}
    for(var si=0;si<sizes.length;si++){
      var x=sizes[si];
      // Setiap kebutuhan adalah satu potongan utuh. Rotasi 90 derajat diperbolehkan,
      // tetapi pemotongan menjadi panel yang lebih kecil tidak dilakukan otomatis.
      var fits=(x.p<=usableW+1e-8&&x.l<=usableH+1e-8)||(x.l<=usableW+1e-8&&x.p<=usableH+1e-8);
      if(!fits){line('Ukuran '+(si+1)+' ('+x.p+' × '+x.l+' cm) tidak muat utuh pada lembar master setelah margin, termasuk bila diputar 90°. Tidak dilakukan pembagian otomatis.');return;}
      if(panels.length+x.q>2500){line('Simulasi dibatasi maksimal 2.500 potongan untuk menjaga kinerja browser.');return;}
      used+=x.p*x.l*x.q;
      for(var j=0;j<x.q;j++)panels.push({w:x.p,h:x.l,group:si+1});
      details.push('Ukuran '+(si+1)+': '+x.p+' × '+x.l+' cm, '+x.q+' pcs → '+x.q+' potongan utuh');
    }
    panels.sort(function(a,b){return Math.max(b.w,b.h)-Math.max(a.w,a.h)||b.w*b.h-a.w*a.h;});
    var nested=v7Nest(panels,sz[0],sz[1],kerf,margin);if(nested.error){line(nested.error);return;}
    var sheets=nested.sheets,sheetCount=sheets.length,netRemnant=Math.max(0,sheetCount*nested.usableArea-used),grossRemainder=Math.max(0,sheetCount*stockArea-used);
    // Ringkasan visual lembaran: hanya presentasi, tanpa mengubah perhitungan.
    var summary=document.createElement('section');summary.className='sjr-sheet-summary';
    summary.style.cssText='background:#fff;border:1px solid #d2e1f7;border-radius:12px;padding:14px;margin:2px 0 15px;color:#19375e;line-height:1.5';
    var heading=document.createElement('div');heading.style.cssText='display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:13px';
    var headingTitle=document.createElement('strong');headingTitle.style.cssText='font-size:13px;color:#173b70';headingTitle.textContent='Ringkasan Perhitungan Lembaran';heading.appendChild(headingTitle);
    var headingCount=document.createElement('span');headingCount.style.cssText='background:#e8f5ed;color:#177149;border-radius:20px;padding:5px 10px;font-size:10px;font-weight:800';headingCount.textContent=panels.length+' potongan utuh';heading.appendChild(headingCount);summary.appendChild(heading);
    var priceAvailable=o.reference_price!==null&&o.reference_price!==undefined&&String(o.reference_price).trim()!==''&&Number.isFinite(Number(o.reference_price))&&Number(o.reference_price)>=0;
    var price=priceAvailable?Number(o.reference_price):0;
    var consumed=price*used/stockArea,purchase=sheetCount*price;
    var compactStyle=document.getElementById('sjr-sheet-summary-compact-style');if(!compactStyle){compactStyle=document.createElement('style');compactStyle.id='sjr-sheet-summary-compact-style';compactStyle.textContent='@media(max-width:600px){.sjr-sheet-summary .sjr-sheet-stats{grid-template-columns:repeat(2,minmax(0,1fr)) !important}}';document.head.appendChild(compactStyle);}
    var statGrid=document.createElement('div');statGrid.className='sjr-sheet-stats';statGrid.style.cssText='display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:6px;margin-bottom:10px';
    function stat(label,value,sub){var card=document.createElement('div');card.style.cssText='background:#f3f7fd;border:1px solid #e2ebf8;border-radius:7px;padding:7px 6px;min-width:0';var t=document.createElement('div');t.style.cssText='font-size:9px;color:#607696;font-weight:650';t.textContent=label;card.appendChild(t);var v=document.createElement('strong');v.style.cssText='display:block;color:#173e78;font-size:14px;line-height:1.4;overflow-wrap:anywhere';v.textContent=value;card.appendChild(v);var d=document.createElement('div');d.style.cssText='font-size:9px;color:#627997';d.textContent=sub;card.appendChild(d);statGrid.appendChild(card);}
    var fmtArea=function(n){return n.toLocaleString('id-ID',{maximumFractionDigits:2})+' cm²';};
    var utilization=stockArea*sheetCount>0?used/(stockArea*sheetCount)*100:0;
    stat('Kebutuhan bahan',sheetCount+' lembar',fmt(sz[0])+' × '+fmt(sz[1])+' cm per lembar');
    stat('Total luas potongan',fmtArea(used),utilization.toLocaleString('id-ID',{maximumFractionDigits:1})+'% dari luas pembelian');
    stat('Sisa area kerja teoritis',fmtArea(netRemnant),'Setelah margin; belum diverifikasi');
    stat('Harga master',priceAvailable?mm05Rupiah(price):'Belum tersedia','Per lembar');
    summary.appendChild(statGrid);
    var usageTitle=document.createElement('div');usageTitle.style.cssText='display:flex;justify-content:space-between;gap:8px;font-size:11px;font-weight:700;margin-bottom:6px';var usageName=document.createElement('span');usageName.textContent='Pemanfaatan luas lembar';var usageValue=document.createElement('span');usageValue.textContent=utilization.toLocaleString('id-ID',{maximumFractionDigits:1})+'%';usageTitle.appendChild(usageName);usageTitle.appendChild(usageValue);summary.appendChild(usageTitle);
    var progress=document.createElement('div');progress.style.cssText='height:11px;background:#dce8f7;border-radius:20px;overflow:hidden';var fill=document.createElement('div');fill.style.cssText='height:100%;width:'+Math.min(100,Math.max(0,utilization))+'%;background:#347de1';progress.appendChild(fill);summary.appendChild(progress);
    var usageFoot=document.createElement('div');usageFoot.style.cssText='font-size:10px;color:#657b99;margin:5px 0 13px';usageFoot.textContent='Luas terpakai '+fmtArea(used)+' · Sisa bruto teoritis '+fmtArea(grossRemainder);summary.appendChild(usageFoot);
    // SJR_SHEET_COST_SUMMARY_V1
    var costs=document.createElement('section');costs.style.cssText='margin:16px 0 18px;color:#19375e';
    var costsTitle=document.createElement('strong');costsTitle.style.cssText='display:block;font-size:12px;margin-bottom:8px';costsTitle.textContent='Rincian Estimasi Biaya';costs.appendChild(costsTitle);
    var costGrid=document.createElement('div');costGrid.className='sjr-sheet-cost-grid';costGrid.style.cssText='display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px';
    function costCard(label,value,sub,bg,border,color){
      var c=document.createElement('div');c.style.cssText='min-width:0;border:1px solid '+border+';border-radius:7px;padding:12px;background:'+bg+';display:flex;flex-direction:column;gap:5px';
      var t=document.createElement('span');t.style.cssText='font-size:11px;font-weight:650;color:#526b83';t.textContent=label;c.appendChild(t);
      var v=document.createElement('strong');v.style.cssText='font-size:19px;line-height:1.35;font-variant-numeric:tabular-nums;overflow-wrap:anywhere;color:'+color;v.textContent=priceAvailable?mm05Rupiah(value):'Belum tersedia';c.appendChild(v);
      var d=document.createElement('small');d.style.cssText='font-size:10px;color:#64748b';d.textContent=sub;c.appendChild(d);costGrid.appendChild(c);
    }
    costCard('Total Biaya Pembelian',purchase,sheetCount+' lembar material utuh','#f1f5fb','#dce6f3','#193b68');
    costCard('Estimasi Nilai Sisa Material',Math.max(0,purchase-consumed),'Nilai teoritis, belum diverifikasi','#f5f7f6','#e0e7e3','#466456');
    costCard('Nilai Material Terpakai',consumed,'Berdasarkan luas potongan','#eef6f1','#d9e8df','#285c40');
    costs.appendChild(costGrid);
    var costStyle=document.getElementById('sjr-sheet-cost-responsive-v1');if(!costStyle){costStyle=document.createElement('style');costStyle.id='sjr-sheet-cost-responsive-v1';costStyle.textContent='@media(max-width:650px){.sjr-sheet-cost-grid{grid-template-columns:1fr!important}}';document.head.appendChild(costStyle);}
    var tableTitle=document.createElement('strong');tableTitle.style.cssText='display:block;font-size:11px;margin-bottom:7px';tableTitle.textContent='Daftar Ukuran Potongan';summary.appendChild(tableTitle);
    // Gunakan CSS grid berperan sebagai tabel agar aturan .tech-table tbody tr/td
    // milik formulir induk tidak mengubah baris ringkasan menjadi kartu.
    var table=document.createElement('div');
    table.className='sjr-sheet-sizes-grid';
    table.setAttribute('role','table');
    table.setAttribute('aria-label','Daftar Ukuran Potongan');
    table.style.cssText='width:100%;border:1px solid #dce7f7;border-radius:7px;overflow:hidden;background:#fff;margin-bottom:12px;font-size:11px';
    function sizeRow(values,header){
      var r=document.createElement('div');r.setAttribute('role','row');
      r.style.cssText='display:grid;grid-template-columns: minmax(38px,.45fr) minmax(95px,1.4fr) minmax(65px,.75fr) minmax(100px,1.2fr) minmax(110px,1.3fr);align-items:center;min-height:30px;'+(header?'background:#edf4fd;':'border-top:1px solid #e5edf8;');
      values.forEach(function(value,j){
        var cell=document.createElement('div');cell.setAttribute('role',header?'columnheader':'cell');cell.textContent=value;
        cell.style.cssText='padding:7px 9px;min-width:0;color:#173e78;'+(header?'font-weight:700;':'')+(j>=2?'text-align:right;':'')+(j===4&&!header?'font-weight:700;':'');
        r.appendChild(cell);
      });table.appendChild(r);
    }
    sizeRow(['No.','Ukuran (cm)','Jumlah','Harga / pcs','Total Harga'],true);
    sizes.forEach(function(x,i){var unitCost=price*x.p*x.l/stockArea;sizeRow([String(i+1),fmt(x.p)+' × '+fmt(x.l),x.q+' pcs',priceAvailable?mm05Rupiah(unitCost):'—',priceAvailable?mm05Rupiah(unitCost*x.q):'—'],false);});
    sizeRow(['','Total',panels.length+' pcs','',priceAvailable?mm05Rupiah(consumed):'—'],false);
    table.style.overflowX='auto';Array.from(table.children).forEach(function(r){r.style.minWidth='440px';});
    summary.appendChild(table);
    var roundingNote=document.createElement('small');roundingNote.style.cssText='display:block;color:#64748b;font-size:10px;margin:-5px 0 12px';roundingNote.textContent=priceAvailable?'Harga potongan berdasarkan proporsi luas lembar master; total dihitung sebelum pembulatan rupiah.':'Harga referensi belum tersedia; estimasi biaya belum dapat dihitung.';summary.appendChild(roundingNote);
    summary.appendChild(costs); // SJR_SHEET_COST_ORDER_V2

    compactGroup(result,summary,'cost','Estimasi Biaya Material',priceAvailable?'Pembelian '+mm05Rupiah(purchase)+' · Terpakai '+mm05Rupiah(consumed)+' · Sisa '+mm05Rupiah(Math.max(0,purchase-consumed)):'Harga referensi belum tersedia');
    renderV63Layout(row,result,sheets,sz,{kerf:kerf,margin:margin});
  }
  document.addEventListener('change',function(e){if(e.target.matches('.mm05-join-mode')){var r=e.target.closest('.dynamic-material-row');if(r)recalcMaterial(r);}});
  document.addEventListener('input',function(e){if(e.target.matches('.v7-kerf,.v7-margin,input[name*="[attributes][length_cm]"],input[name*="[attributes][width_cm]"],input[name$="[quantity]"]')){var r=e.target.closest('.dynamic-material-row');if(r)recalcMaterial(r);}});
  function mm05Apply(select, fromPicker){
    if(!select)return;
    var row=select.closest('.dynamic-material-row');if(!row)return;
    var o=mm05Catalog.find(function(x){return String(x.id)===select.value});
    var source=row.querySelector('.sjr-material-source-type');
    if(o){
      row.classList.remove('sjr-is-new-request');
      if(source)source.value='mm05_existing';
      var reason=row.querySelector('.sjr-material-request-reason');if(reason){reason.required=false;reason.value='';}
      var requestPanel=row.querySelector('.sjr-new-material-panel');if(requestPanel)requestPanel.style.display='none';
      var categoryWrap=row.querySelector('.sjr-material-category-wrap');if(categoryWrap)categoryWrap.style.display='none';
      var toggle=row.querySelector('.sjr-new-material-toggle');if(toggle){toggle.setAttribute('aria-pressed','false');toggle.textContent='+ Ajukan Material Baru';}
    } else if(source && source.value==='new_material_request'){
      row.classList.add('sjr-is-new-request');
    }
    var isBar=mm05IsBar(o);if(isBar){var cat=row.querySelector('[data-material-category]');if(cat)cat.value='profile';}var isSheet=!!o && !isBar && row.querySelector('[data-material-category]')?.value==='sheet';
    var sizesBox=row.querySelector('[data-v6-sizes]');if(sizesBox)sizesBox.style.display=(isSheet||isBar)?'block':'none';mm05BarUi(row,isBar);
    var standard=row.querySelector('[data-standard-fields]');if(standard)standard.style.display=(isSheet||isBar)?'none':'';
    var qtyFields=row.querySelector('.dynamic-quantity-fields');if(qtyFields){var qtyLabel=qtyFields.querySelector('label');if(qtyLabel)qtyLabel.style.display=(isSheet||isBar)?'none':'';}
    var name=row.querySelector('input[name$="[name]"]');
    var unit=row.querySelector('select[name$="[unit]"]');
    var spec=row.querySelector('[name$="[spec]"]');
    var panel=row.querySelector('.mm05-reference-panel');
    if(o){
      if(name)name.value=o.name;
      if(spec)spec.value=o.spec;
      if(unit){
        if(!Array.from(unit.options).some(function(x){return x.value===o.unit}))unit.add(new Option(o.unit_label||o.unit,o.unit));
        var option=Array.from(unit.options).find(function(x){return x.value===o.unit});
        if(option)option.textContent=o.unit_label||o.unit;
        unit.value=o.unit;
      }
    }
    var selected=row.querySelector('.mm05-selected-label');if(selected)selected.value=o?o.label:(name&&name.value?name.value:'Legacy / belum dipetakan');
    if(name)name.readOnly=!!o;
    if(unit)unit.disabled=!!o;
    var hidden=row.querySelector('.mm05-unit-hidden');if(hidden)hidden.remove();
    if(o&&unit){hidden=document.createElement('input');hidden.type='hidden';hidden.className='mm05-unit-hidden';hidden.name=unit.name;hidden.value=o.unit;unit.parentNode.append(hidden);}
    var thicknessField=row.querySelector('input[name$="[attributes][thickness_mm]"]');
    if(thicknessField&&thicknessField.closest('label'))thicknessField.closest('label').style.display=o?'none':'';
    if(panel){
      panel.replaceChildren();panel.style.display=o?'block':'none';
      if(o){
        var heading=document.createElement('strong');heading.textContent='Informasi Master Material MM-05';panel.appendChild(heading);
        var specs=document.createElement('div');specs.style.cssText='display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:7px 14px;margin-top:9px';panel.appendChild(specs);
        function detail(label,value){var d=document.createElement('div');var small=document.createElement('div');small.style.cssText='font-size:11px;color:#536b8c';small.textContent=label;var val=document.createElement('strong');val.textContent=value||'—';d.appendChild(small);d.appendChild(val);specs.appendChild(d);}
        var thickness=mm05Thickness(o.label+'; '+o.spec);
        var dims=sheetSize(o);
        detail('Material / Varian',o.label);
        // Tampilkan atribut sesuai Master MM-05, bukan asumsi semua material lembaran.
        var masterAttrs=Array.isArray(o.specification_attributes)?o.specification_attributes:[];
        if(masterAttrs.length){
          masterAttrs.forEach(function(attr){
            var val=String(attr.value??'').trim();
            var unit=String(attr.unit??'').trim();
            if(val)detail(String(attr.name||'Atribut'),val+(unit?' '+unit:''));
          });
        }else{
          detail('Spesifikasi MM-05','Belum ada nilai atribut tersimpan');
        }
        if(row.querySelector('[data-material-category]')?.value==='sheet'){
          detail('Ukuran lembar master',dims?dims[0]+' × '+dims[1]+' cm':'Tidak tersedia');
        }
        detail('Satuan',o.unit_label||o.unit);
        detail('Harga referensi',priceText(o));
        detail('Vendor',o.price_vendor||'Belum tersedia');
        detail('Harga berlaku sejak',o.price_valid_from||'Belum tersedia');
        if(o.price_valid_until)detail('Berlaku sampai',o.price_valid_until);
        var thicknessInput=row.querySelector('input[name$="[attributes][thickness_mm]"]');
        if(thicknessInput){
          var thicknessLabel=thicknessInput.closest('label');
          if(thicknessLabel)thicknessLabel.style.display='none';
          if(fromPicker&&thickness!==null)thicknessInput.value=String(thickness);
          var needed=thicknessInput.value.trim()?Number(String(thicknessInput.value).replace(',','.')):null;
          if(thickness!==null&&needed!==null&&needed!==thickness){
            var warning=document.createElement('div');warning.style.cssText='color:#a02b23;font-weight:700;margin-top:9px';
            warning.textContent='Draft lama memiliki ketebalan '+needed+' mm, berbeda dari master '+thickness+' mm. Pilih ulang material dari modal untuk menggunakan ketebalan master sebelum menyimpan.';panel.appendChild(warning);
          }
        }
        var note=document.createElement('div');note.style.cssText='margin-top:8px;color:#536b8c';note.textContent='Ukuran potongan pekerjaan diisi terpisah dan tidak diubah oleh ukuran master.';panel.appendChild(note);
      }
    }
    // SJR-V6.2: tampilkan field lanjutan hanya setelah material MM-05 dipilih.
    row.classList.toggle('mm05-awaiting-selection', !o && !(source && source.value==='new_material_request'));
    recalcMaterial(row);
  }
  function hideV63Unit(){document.querySelectorAll('.dynamic-material-row select[name$="[unit]"]').forEach(function(el){var label=el.closest('label');if(label)label.style.setProperty('display','none','important');});}
  hideV63Unit();
  document.addEventListener('click',function(e){if(e.target.closest('[data-add="materials"]'))requestAnimationFrame(hideV63Unit);});
  document.addEventListener('change',function(e){if(e.target.matches('.mm05-select'))mm05Apply(e.target);if(e.target.matches('input[name$="[attributes][thickness_mm]"]')){var row=e.target.closest('.dynamic-material-row');if(row)mm05Apply(row.querySelector('.mm05-select'));}});
  document.querySelectorAll('.dynamic-material-row').forEach(function(row){
    var source=row.querySelector('.sjr-material-source-type');
    var isNew=source && source.value==='new_material_request';
    if(isNew){
      row.classList.add('sjr-is-new-request');
      var panel=row.querySelector('.sjr-new-material-panel');if(panel)panel.style.display='block';
      var categoryWrap=row.querySelector('.sjr-material-category-wrap');if(categoryWrap)categoryWrap.style.display='block';
      var reason=row.querySelector('.sjr-material-request-reason');if(reason)reason.required=true;
      var toggle=row.querySelector('.sjr-new-material-toggle');if(toggle){toggle.setAttribute('aria-pressed','true');toggle.textContent='Batalkan Pengajuan';}
    }
    sjrPrepareNewRequestRow(row,!!isNew);
  });
  document.querySelectorAll('.mm05-select').forEach(mm05Apply);
  // SJR_MULTI_ITEM_RECALC_ON_OPEN_V1
  // Each item is an independent <details>. Recalculate after it becomes visible.
  document.querySelectorAll('details.item-card').forEach(function(itemPanel){
    itemPanel.addEventListener('toggle',function(){
      if(!itemPanel.open)return;
      requestAnimationFrame(function(){
        if(!itemPanel.open)return;
        itemPanel.querySelectorAll('.dynamic-material-row').forEach(function(materialRow){
          var select=materialRow.querySelector('.mm05-select');
          if(select && select.value && !materialRow.classList.contains('sjr-is-new-request')){
            mm05Apply(select);
          }
        });
      });
    });
  });

  function rupiah(n){return 'Rp '+Math.round(n).toLocaleString('id-ID');}
  var materialTemplate={
    sheet:[['thickness_mm','Ketebalan (mm)'],['length_cm','Panjang (cm)'],['width_cm','Lebar (cm)']],
    profile:[['profile_size','Ukuran Profil'],['wall_mm','Ketebalan Dinding (mm)'],['length_m','Panjang (m)']],
    pipe:[['diameter','Diameter / Ukuran'],['length_m','Panjang (m)']],
    cable:[['cable_type','Jenis / Ukuran'],['length_m','Panjang (m)']],
    liquid:[['variant','Warna / Varian'],['volume_l','Volume (liter)']],
    hardware:[['type','Tipe / Diameter'],['length_mm','Panjang (mm)']],
    other:[['description','Spesifikasi']]
  };
  function createStandardFields(row){
    var category=row.querySelector('[data-material-category]').value;
    var prefix=row.querySelector('[data-material-category]').name.replace(/\[category\]$/,'');
    var box=row.querySelector('[data-standard-fields]');
    box.replaceChildren();
    (materialTemplate[category]||materialTemplate.other).forEach(function(field){
      var label=document.createElement('label');label.textContent=field[1];
      var input=document.createElement('input');input.className='tech-field';input.maxLength=180;
      input.name=prefix+'[attributes]['+field[0]+']';label.appendChild(input);box.appendChild(label);
    });
  }
  document.addEventListener('click',function(e){
    var btn=e.target.closest('.material-remove-row');if(!btn)return;
    var row=btn.closest('.dynamic-material-row');if(!row)return;
    var body=row.parentElement;
    if(body.children.length===1){
      row.querySelectorAll('input').forEach(function(input){input.value='';});
      row.querySelectorAll('select').forEach(function(sel){sel.selectedIndex=0;});
      var note=row.querySelector('.legacy-material-spec');if(note)note.remove();
      createStandardFields(row);mm05Apply(row.querySelector('.mm05-select'));
    }else{row.remove();}
  });
  document.addEventListener('change',function(e){if(e.target.matches('[data-material-category]'))createStandardFields(e.target.closest('.dynamic-material-row'));});
  document.querySelectorAll('[data-tech-form]').forEach(function(form){
    form.querySelectorAll('[data-add]').forEach(function(button){
      button.addEventListener('click',function(){
        var type=button.getAttribute('data-add');
        if(type==='materials'){
          var body=form.querySelector('[data-rows="materials"]');if(!body||body.children.length>=30)return;
          var source=body.querySelector('.dynamic-material-row');if(!source)return;
          var next=Math.max(-1,...Array.from(body.querySelectorAll('[data-material-category]')).map(function(el){var m=el.name.match(/materials\[(\d+)\]/);return m?+m[1]:-1;}))+1;
          var row=source.cloneNode(true);
          row.querySelectorAll('.sjr-cp-editor').forEach(function(el){el.remove();});
          row.querySelectorAll('.sjr-existing-attachments .sjr-attachment-file').forEach(function(el){el.remove();});
          row.querySelectorAll('.sjr-pending-attachments').forEach(function(el){el.replaceChildren();});
          row.querySelectorAll('.sjr-attachment-widget').forEach(function(el){delete el.dataset.sjrAttachmentReady;});
          row.querySelectorAll('textarea[data-spec-visible]').forEach(function(el){delete el.dataset.sjrCpReady;});
          row.classList.remove('sjr-is-new-request');
          row.querySelectorAll('input,select,textarea').forEach(function(el){el.name=el.name.replace(/materials\[\d+\]/,'materials['+next+']');if(el.tagName==='SELECT')el.selectedIndex=0;else el.value='';if(el.classList.contains('sjr-material-request-reason'))el.required=false;});
          var requestPanel=row.querySelector('.sjr-new-material-panel');if(requestPanel)requestPanel.style.display='none';
          var categoryWrap=row.querySelector('.sjr-material-category-wrap');if(categoryWrap)categoryWrap.style.display='none';
          var sourceType=row.querySelector('.sjr-material-source-type');if(sourceType)sourceType.value='';
          var requestToggle=row.querySelector('.sjr-new-material-toggle');if(requestToggle){requestToggle.setAttribute('aria-pressed','false');requestToggle.textContent='+ Ajukan Material Baru';}
          var v6box=row.querySelector('[data-v6-size-rows]');if(v6box){Array.from(v6box.children).slice(1).forEach(function(el){el.remove();});v6box.querySelectorAll('input').forEach(function(el){el.value='';});}
          var legacy=row.querySelector('.legacy-material-spec');if(legacy)legacy.remove();
          createStandardFields(row);body.appendChild(row);mm05Apply(row.querySelector('.mm05-select'));return;
        }

        var body=form.querySelector('[data-rows="'+type+'"]');
        if(!body || body.children.length>=30)return;
        var i=Math.max(-1,...Array.from(body.querySelectorAll('input')).map(function(el){var m=el.name.match(/\[(\d+)\]/);return m?Number(m[1]):-1;}))+1;
        var row=document.createElement('tr');
        (type==='processes'?['name','spec','quantity','unit_price']:['name','spec','quantity']).forEach(function(key){
          var td=document.createElement('td'),input=document.createElement('input');
          input.className='tech-field';input.name=type+'['+i+']['+key+']';
          if(key==='quantity'){input.type='number';input.step='any';input.min='0.001';}if(key==='unit_price'){input.type='number';input.step='1';input.min='0';input.max='999999999999';input.className+=' tech-price';}
          td.appendChild(input);row.appendChild(td);
        });
        // Hidden compatibility field, not displayed to the user.
        var legacyUnit=document.createElement('input');legacyUnit.type='hidden';legacyUnit.name=type+'['+i+'][unit]';legacyUnit.value='';row.querySelector('td').appendChild(legacyUnit);
        var last=document.createElement('td'),del=document.createElement('button');
        del.type='button';del.className='tech-remove';del.textContent='✕';del.title='Hapus baris';
        del.addEventListener('click',function(){row.remove()});last.appendChild(del);row.appendChild(last);body.appendChild(row);
      });
    });
  });
})();
</script>

<style id="sjr-codepen-editor-style">
@scope (#sjr-unified-production) {

/* SJR_CODEPEN_EDITOR_V1 */
.sjr-spec-field textarea[data-spec-visible]{display:none!important}
.sjr-cp-editor{margin-top:8px;border:1px solid #cbd9ec;border-radius:8px;background:#fff;overflow:hidden}
.sjr-cp-toolbar{padding:9px;background:#f1f4f9;border-bottom:1px solid #dce5f1;display:flex;gap:6px;flex-wrap:wrap;align-items:center}
.sjr-cp-toolbar button,.sjr-cp-toolbar select{min-height:32px;border:1px solid #cbd9ec;border-radius:5px;background:#fff;color:#172742;padding:4px 8px;font:inherit;cursor:pointer}
.sjr-cp-toolbar button{min-width:33px;font-weight:700}
.sjr-cp-toolbar input[type=color]{height:30px;width:33px;padding:2px;border:1px solid #cbd9ec;border-radius:5px;background:white;cursor:pointer}
.sjr-cp-body{min-height:135px;max-height:420px;overflow:auto;padding:12px 14px;outline:none;line-height:1.55;white-space:pre-wrap;overflow-wrap:anywhere}
.sjr-cp-body:focus{box-shadow:inset 0 0 0 2px #bcd4fc}
.sjr-cp-body ul,.sjr-cp-body ol{padding-left:22px}
.sjr-cp-body a{color:#2563c5;text-decoration:underline}

}
</style>

<script id="sjr-codepen-editor-runtime">
(function(){
'use strict';
const MAX=5000;
const allowedTags=new Set(['B','STRONG','I','EM','U','S','STRIKE','P','DIV','BR','UL','OL','LI','A','SPAN','FONT','H1','H2','H3','H4','H5','H6','BLOCKQUOTE']);
function clean(html){
  const t=document.createElement('template');t.innerHTML=String(html||'');
  function walk(parent){
    [...parent.childNodes].forEach(node=>{
      if(node.nodeType===8){node.remove();return;}
      if(node.nodeType===3)return;
      if(node.nodeType!==1){node.remove();return;}
      const tag=node.tagName;
      if(['SCRIPT','STYLE','IFRAME','OBJECT','SVG','MATH','FORM','INPUT','BUTTON','SELECT','TEXTAREA'].includes(tag)){node.remove();return;}
      walk(node);
      if(!allowedTags.has(tag)){node.replaceWith(...[...node.childNodes]);return;}
      const attrs=[...node.attributes];
      attrs.forEach(a=>node.removeAttribute(a.name));
      if(tag==='A'){
        const href=attrs.find(a=>a.name.toLowerCase()==='href')?.value||'';
        if(/^https?:\/\//i.test(href)) {node.setAttribute('href',href);node.setAttribute('rel','noopener noreferrer');}
      }
      const style=attrs.find(a=>a.name.toLowerCase()==='style')?.value||'';
      const safe=[];
      style.split(';').forEach(pair=>{
        const [rawKey,...rest]=pair.split(':');
        const k=(rawKey||'').trim().toLowerCase(),v=rest.join(':').trim().toLowerCase();
        if(k==='text-align'&&/^(left|right|center|justify)$/.test(v))safe.push(k+':'+v);
        if(k==='color'||k==='background-color'){
          if(/^#[0-9a-f]{3,8}$/.test(v)||/^rgb(a)?\([\d\s.,%]+\)$/.test(v))safe.push(k+':'+v);
        }
        if(k==='font-size'&&/^\d{1,2}px$/.test(v)&&parseInt(v)<=72)safe.push(k+':'+v);
        if(k==='font-family'&&/^(arial|georgia|times new roman|courier new|sans-serif|serif|monospace)$/.test(v.replace(/["']/g,'')))safe.push(k+':'+v);
      });
      if(safe.length)node.setAttribute('style',safe.join(';'));
      if(tag==='FONT'){
        const c=attrs.find(a=>a.name.toLowerCase()==='color')?.value;
        if(c&&/^#[0-9a-f]{3,8}$/i.test(c))node.setAttribute('color',c);
        const z=attrs.find(a=>a.name.toLowerCase()==='size')?.value;
        if(z&&/^[1-7]$/.test(z))node.setAttribute('size',z);
        const f=attrs.find(a=>a.name.toLowerCase()==='face')?.value;
        if(f&&/^(Arial|Georgia|Times New Roman|Courier New)$/i.test(f))node.setAttribute('face',f);
      }
    });
  }
  walk(t.content);return t.innerHTML;
}
function init(ta){
 if(ta.dataset.sjrCpReady)return;
 ta.dataset.sjrCpReady='1';
 const source=ta.closest('.dynamic-material-row')?.querySelector('.sjr-material-spec-hidden');
 if(!source)return;
 const wrap=document.createElement('div');wrap.className='sjr-cp-editor';
 const bar=document.createElement('div');bar.className='sjr-cp-toolbar';
 const body=document.createElement('div');body.className='sjr-cp-body';body.contentEditable='true';body.spellcheck=true;
 body.setAttribute('role','textbox');body.setAttribute('aria-multiline','true');body.setAttribute('aria-label','Spesifikasi lengkap');
 wrap.append(bar,body);ta.after(wrap);
 const initial=source.value||ta.value||'';
 if(/<\/?(?:p|div|span|strong|b|i|em|u|ul|ol|li|font|h[1-6])[\s>]/i.test(initial))body.innerHTML=clean(initial);
 else body.textContent=initial;
 let savedRange=null;
 function capture(){
  const sel=window.getSelection();
  if(sel&&sel.rangeCount&&body.contains(sel.anchorNode)&&body.contains(sel.focusNode))savedRange=sel.getRangeAt(0).cloneRange();
 }
 function restore(){
  body.focus();
  if(savedRange){
   try{const sel=window.getSelection();sel.removeAllRanges();sel.addRange(savedRange);}catch(_){}
  }
 }
 function sync(){
  const html=clean(body.innerHTML);
  source.value=html;
  ta.value=html;
  source.dispatchEvent(new Event('input',{bubbles:false}));
 }
 function cmd(name,value){
  restore();
  document.execCommand(name,false,value===undefined?null:value);
  capture();sync();
 }
 function button(text,title,name,action){
  const b=document.createElement('button');b.type='button';b.title=title;b.setAttribute('aria-label',title);
  // SJR_BOXICONS_FINAL_COMPACT: icons only; keep original handlers.
  const iconMap={'undo':'bi-arrow-counterclockwise','redo':'bi-arrow-clockwise','bold':'bi-type-bold','italic':'bi-type-italic','underline':'bi-type-underline','strikeThrough':'bi-type-strikethrough','justifyLeft':'bi-text-left','justifyCenter':'bi-text-center','justifyRight':'bi-text-right','justifyFull':'bi-justify','insertUnorderedList':'bi-list-ul','insertOrderedList':'bi-list-ol','createLink':'bi-link-45deg','unlink':'bi-link','removeFormat':'bi-eraser'};
  const key=name||(title==='Tambah tautan'?'createLink':null);
  if(iconMap[key]){const i=document.createElement('i');i.className='bi '+iconMap[key];i.setAttribute('aria-hidden','true');b.append(i);}
  else b.textContent=text;
  b.addEventListener('mousedown',e=>e.preventDefault());
  b.addEventListener('click',()=>action?action():cmd(name));
  bar.append(b);return b;
 }
 function select(title,options,command){
  const sel=document.createElement('select');sel.title=title;sel.setAttribute('aria-label',title);
  options.forEach(([value,label])=>{const o=document.createElement('option');o.value=value;o.textContent=label;sel.append(o);});
  sel.addEventListener('mousedown',capture);
  sel.addEventListener('change',()=>{cmd(command,sel.value);sel.selectedIndex=0;});
  bar.append(sel);
 }
 select('Format',[['','Format'],['p','Paragraph'],['h1','Heading 1'],['h2','Heading 2'],['h3','Heading 3']], 'formatBlock');
 select('Font',[['','Font'],['Arial','Arial'],['Georgia','Georgia'],['Times New Roman','Times New Roman'],['Courier New','Courier New']], 'fontName');
 select('Ukuran',[['','Size'],['2','Small'],['3','Normal'],['4','Medium'],['5','Large'],['6','XL'],['7','XXL']], 'fontSize');
 function color(label,command){
  const inp=document.createElement('input');inp.type='color';inp.title=label;inp.setAttribute('aria-label',label);
  inp.addEventListener('mousedown',capture);
  inp.addEventListener('input',()=>cmd(command,inp.value));bar.append(inp);
 }
 color('Warna teks','foreColor');color('Warna latar','hiliteColor');
 [['↶','Undo','undo'],['↷','Redo','redo'],['B','Bold','bold'],['I','Italic','italic'],['U','Underline','underline'],['S','Strikethrough','strikeThrough'],['≡','Rata kiri','justifyLeft'],['≣','Rata tengah','justifyCenter'],['☷','Rata kanan','justifyRight'],['☰','Justify','justifyFull'],['•','Bullet','insertUnorderedList'],['1.','Numbering','insertOrderedList']].forEach(x=>button(...x));
 button('🔗','Tambah tautan',null,()=>{
   const url=prompt('Masukkan URL (https://...)');
   if(url&&/^https?:\/\//i.test(url))cmd('createLink',url);
 });
 button('×','Hapus format','removeFormat');

// SJR_TOOLBAR_REFERENCE_V2: susunan dua baris mengikuti CodePen.
button('🔗̸','Hapus tautan','unlink');
const controls=[...bar.children];
const first=document.createElement('div');first.className='sjr-cp-toolbar-head';
const second=document.createElement('div');second.className='sjr-cp-toolbar-actions';
const selects=controls.filter(el=>el.tagName==='SELECT');
const colors=controls.filter(el=>el.matches('input[type="color"]'));
selects.forEach(el=>first.appendChild(el));
colors.forEach((el,i)=>{
 const label=document.createElement('label');label.className='sjr-cp-color';
 const name=document.createElement('span');name.textContent=i===0?'Color':'Background';
 label.append(name,el);first.appendChild(label);
});
const byTitle=new Map(controls.filter(el=>el.tagName==='BUTTON').map(el=>[el.title,el]));
const order=['Undo','Redo','Bold','Underline','Italic','Strikethrough','Rata kiri','Rata tengah','Rata kanan','Justify','Numbering','Bullet','Tambah tautan','Hapus tautan','Hapus format'];
order.forEach(title=>{const b=byTitle.get(title);if(b)second.appendChild(b);});
bar.replaceChildren(first,second);

 body.addEventListener('keyup',capture);
 body.addEventListener('mouseup',capture);
 body.addEventListener('input',()=>{
   if(body.textContent.length>MAX){body.textContent=body.textContent.slice(0,MAX);}
   sync();
 });
 const form=ta.closest('form');
 if(form&&!form.dataset.sjrCpSubmit){
  form.dataset.sjrCpSubmit='1';
  form.addEventListener('submit',()=>form.querySelectorAll('.sjr-cp-body').forEach(el=>el.dispatchEvent(new Event('input'))),true);
 }
 sync();
}
function scan(root){
 if(root.matches?.('textarea[data-spec-visible]'))init(root);
 root.querySelectorAll?.('textarea[data-spec-visible]').forEach(init);
}
function boot(){
 scan(document);
 const obs=new MutationObserver(records=>records.forEach(r=>r.addedNodes.forEach(n=>{if(n.nodeType===1)scan(n);})));
 obs.observe(document.body,{childList:true,subtree:true});
 document.addEventListener('click',e=>{
  if(e.target.closest('.sjr-new-material-toggle,[data-add="materials"]'))setTimeout(()=>scan(document),0);
 });
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',boot);
else boot();
})();
</script>


<style id="sjr-toolbar-reference-style">
@scope (#sjr-unified-production) {

/* SJR_BOXICONS_FINAL_COMPACT */
.sjr-cp-toolbar{display:flex!important;flex-direction:column!important;align-items:stretch!important;gap:6px!important;padding:8px!important;background:#eee!important;min-width:0}
.sjr-cp-toolbar-head{display:flex;align-items:center;gap:6px;flex-wrap:nowrap;min-width:0}
.sjr-cp-toolbar-head select{height:31px;min-height:31px;min-width:0!important;flex:0 1 105px;padding:3px 6px;background:#fff;font-size:11px}
.sjr-cp-toolbar-head select:nth-child(2){flex-basis:125px}
.sjr-cp-toolbar-head select:nth-child(3){flex-basis:75px}
.sjr-cp-color{display:inline-flex;align-items:center;gap:4px;height:31px;padding:2px 5px;border:1px solid #cbd9ec;border-radius:5px;background:#fff;font-size:10px;color:#172742;white-space:nowrap;flex:0 0 auto}
.sjr-cp-color input[type=color]{width:21px;height:23px;min-height:0;border:0;padding:1px}
.sjr-cp-toolbar-actions{display:grid;grid-template-columns:repeat(15,minmax(0,1fr));gap:4px;min-width:0}
.sjr-cp-toolbar-actions button{box-sizing:border-box;width:100%;min-width:0!important;height:30px;min-height:30px;padding:0;display:inline-flex;align-items:center;justify-content:center;background:#fff;border:1px solid #cbd9ec;border-radius:5px;color:#172742;font-size:16px}
.sjr-cp-toolbar-actions button .bi{font-size:17px;line-height:1}
.sjr-cp-toolbar-actions button:hover{background:#e8f0ff;border-color:#a8c7f6}
.sjr-cp-toolbar-actions button:focus-visible{outline:2px solid #3478ec;outline-offset:1px}
@media(max-width:540px){.sjr-cp-toolbar-head{flex-wrap:wrap}.sjr-cp-toolbar-actions{overflow-x:auto;grid-template-columns:repeat(15,30px);padding-bottom:3px}}

}
</style>

<style id="sjr-attachment-v1-style">
@scope (#sjr-unified-production) {

.sjr-attachment-widget{padding:14px;border:1px solid #dbe5f4;border-radius:11px;background:#fff;margin:12px 0}
.sjr-attachment-widget>strong{display:block;margin-bottom:10px;color:#203b61}
.sjr-attachment-drop{display:flex;flex-direction:column;align-items:center;gap:7px;text-align:center;border:2px dashed #a9c3e9;border-radius:10px;background:#f5f9ff;padding:20px;cursor:pointer;position:relative;color:#254f8c}
.sjr-attachment-drop:hover,.sjr-attachment-drop:focus,.sjr-attachment-drop.sjr-drag-over{background:#eaf3ff;border-color:#3279ed;outline:none}
.sjr-upload-icon{font-size:26px}.sjr-attachment-drop small,.sjr-attachment-hint{color:#667c99;font-size:11px}
.sjr-attachment-input{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer}
.sjr-pending-attachments,.sjr-existing-attachments{display:grid;gap:7px;margin-top:10px}
.sjr-attachment-file{display:flex;align-items:center;gap:10px;border:1px solid #e0e8f5;border-radius:8px;padding:9px 11px;background:#fff;min-width:0}
.sjr-file-symbol{font-size:19px}.sjr-file-name{flex:1;min-width:0;overflow-wrap:anywhere;font-size:12px;font-weight:650}.sjr-file-name small{display:block;color:#7286a2;font-weight:400;margin-top:3px}
.sjr-file-action{display:grid;place-items:center;width:30px;height:30px;flex-shrink:0;border:1px solid #d3dff0;border-radius:7px;background:#fff;color:#2767c8;text-decoration:none;font-size:19px;cursor:pointer}
.sjr-remove-saved,.sjr-remove-pending{color:#b42335}.sjr-attachment-hint{display:block;margin-top:9px}

}
</style>
<script id="sjr-attachment-v1-runtime">
(function(){'use strict';
function init(widget){if(widget.dataset.sjrAttachmentReady)return;widget.dataset.sjrAttachmentReady='1';
 var input=widget.querySelector('.sjr-attachment-input'),drop=widget.querySelector('.sjr-attachment-drop'),pending=widget.querySelector('.sjr-pending-attachments'),hidden=widget.querySelector('.sjr-existing-attachment-data');
 var selected=[];
 function sync(){var dt=new DataTransfer();selected.forEach(function(f){dt.items.add(f);});input.files=dt.files;pending.replaceChildren();selected.forEach(function(f,i){var row=document.createElement('div');row.className='sjr-attachment-file';var label=document.createElement('span');label.className='sjr-file-name';label.textContent=f.name;var meta=document.createElement('small');meta.textContent=(f.size/1048576).toFixed(2)+' MB · Belum disimpan';label.appendChild(meta);var del=document.createElement('button');del.type='button';del.className='sjr-file-action sjr-remove-pending';del.textContent='×';del.title='Batalkan file';del.onclick=function(){selected.splice(i,1);sync();};row.append(label,del);pending.appendChild(row);});}
 function add(files){Array.from(files).forEach(function(f){if(selected.length>=5){alert('Maksimal 5 file baru per penyimpanan.');return;}if(f.size>200*1048576){alert('File melebihi 200 MB: '+f.name);return;}if(!/\.(pdf|jpe?g|png|webp|docx?|xlsx?)$/i.test(f.name)){alert('Tipe file tidak didukung: '+f.name);return;}selected.push(f);});sync();}
 input.addEventListener('change',function(){var files=Array.from(input.files);add(files);});
 ['dragenter','dragover'].forEach(function(n){drop.addEventListener(n,function(e){e.preventDefault();drop.classList.add('sjr-drag-over');});});
 ['dragleave','drop'].forEach(function(n){drop.addEventListener(n,function(e){e.preventDefault();drop.classList.remove('sjr-drag-over');});});
 drop.addEventListener('drop',function(e){add(e.dataTransfer.files);});
 drop.addEventListener('keydown',function(e){if(e.target===drop&&(e.key==='Enter'||e.key===' ')){e.preventDefault();input.click();}});
 widget.addEventListener('click',function(e){var btn=e.target.closest('.sjr-remove-saved');if(!btn)return;var row=btn.closest('.sjr-attachment-file');if(!row||!confirm('Hapus lampiran ini setelah Simpan Draft?'))return;var data=[];try{data=JSON.parse(hidden.value||'[]');}catch(e){}var path=row.dataset.attachmentPath;hidden.value=JSON.stringify(data.filter(function(a){return a.path!==path;}));row.remove();});
}
function scan(){document.querySelectorAll('.sjr-attachment-widget').forEach(init);}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',scan);else scan();
new MutationObserver(scan).observe(document.documentElement,{childList:true,subtree:true});
})();
</script>
<!-- SJR_DIAGRAM_ALL_ITEMS_V2: sinkronisasi preview per material, tanpa mengubah rumus cutting -->
<script id="sjr-diagram-all-items-v2">
(function(){
  'use strict';
  function sync(root){
    (root || document).querySelectorAll('.dynamic-material-row').forEach(function(row){
      var select=row.querySelector('.mm05-select');
      var calc=row.querySelector('.mm05-calculation');
      var source=row.querySelector('.sjr-material-source-type');
      if(!select || !calc)return;
      var valid=select.value!=='' && (!source || source.value!=='new_material_request');
      if(!valid){
        row.classList.remove('sjr-mm05-preview-ready');
        calc.style.removeProperty('display');
        return;
      }
      // Gunakan handler kalkulator asli yang sudah ada; tidak menghitung ulang dengan rumus baru.
      select.dispatchEvent(new Event('change',{bubbles:true}));
      row.classList.remove('mm05-awaiting-selection');
      row.classList.add('sjr-mm05-preview-ready');
      calc.style.setProperty('display','block','important');
    });
  }
  function schedule(root){requestAnimationFrame(function(){sync(root);});}
  function init(){
    sync(document);
    document.querySelectorAll('details.item-card').forEach(function(d){
      d.addEventListener('toggle',function(){if(d.open)schedule(d);});
    });
    document.addEventListener('change',function(e){
      if(e.target.matches('.mm05-select')){
        // Handler utama memproses perubahan lebih dulu; hindari memicu change rekursif.
        var row=e.target.closest('.dynamic-material-row');if(!row)return;
        requestAnimationFrame(function(){
          var calc=row.querySelector('.mm05-calculation');
          var source=row.querySelector('.sjr-material-source-type');
          var valid=e.target.value!==''&&(!source||source.value!=='new_material_request');
          row.classList.toggle('sjr-mm05-preview-ready',valid);
          if(valid){row.classList.remove('mm05-awaiting-selection');if(calc)calc.style.setProperty('display','block','important');}
          else if(calc)calc.style.removeProperty('display');
        });
      }
    });
    document.addEventListener('click',function(e){
      if(e.target.closest('[data-add="materials"]'))requestAnimationFrame(function(){sync(document);});
    });
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init,{once:true});else init();
})();
</script>
<style id="sjr-diagram-all-items-v2-style">
@scope (#sjr-unified-production) {

.dynamic-material-row.sjr-mm05-preview-ready .mm05-calculation{display:block!important}

}
</style>
<script id="sjr-save-draft-multisize-final">
(function(){
  function sync(form){
    if(!form || !form.matches('form[data-tech-form]')) return;
    form.querySelectorAll('.dynamic-material-row').forEach(function(row){
      var source=row.querySelector('.sjr-material-source-type');
      var isNew=row.classList.contains('sjr-is-new-request') || (source && source.value==='new_material_request');
      var variant=row.querySelector('.mm05-select');
      var cat=row.querySelector('[data-material-category]');
      var cuts=row.querySelectorAll('.v6-size-row');
      var legacy=row.querySelector('.dynamic-quantity-fields input[name$="[quantity]"]');
      var multi=!isNew && variant && variant.value && cat && (cat.value==='profile'||cat.value==='sheet') && cuts.length;
      if(multi && legacy){
        var sum=0, valid=true;
        cuts.forEach(function(c){var el=c.querySelector('.v6-qty');var n=Number(el && el.value);if(!el || !Number.isInteger(n) || n<1)valid=false;else sum+=n;});
        if(valid && sum>0)legacy.value=String(sum);
        legacy.required=false;
      }
      // Rich-text proxy textarea tanpa name tidak ikut payload form.
      // Validasi konten sebenarnya tetap di backend melalui materials.*.spec.
      row.querySelectorAll('textarea:not([name])').forEach(function(el){
        if(el.required && !el.getClientRects().length)el.required=false;
      });
    });
  }
  document.addEventListener('click',function(e){
    var b=e.target.closest('button,input[type="submit"]');
    if(b && b.form && b.type==='submit')sync(b.form);
  },true);
  document.addEventListener('submit',function(e){sync(e.target);},true);
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',function(){document.querySelectorAll('form[data-tech-form]').forEach(sync);});
  else document.querySelectorAll('form[data-tech-form]').forEach(sync);
})();
</script>
<script id="sjr-save-draft-hidden-field-validation-v2">
(function(){
  // Periksa hanya input lama yang tersembunyi pada material MM-05.
  // Input pada Pengajuan Material Baru tetap divalidasi seperti semula.
  function sync(form){
    if(!form || !form.matches('form[data-tech-form]')) return;
    form.querySelectorAll('.dynamic-material-row').forEach(function(row){
      var source=row.querySelector('.sjr-material-source-type');
      var isNew=row.classList.contains('sjr-is-new-request') || (source && source.value==='new_material_request');
      if(isNew) return;
      var legacy=row.querySelector('.dynamic-quantity-fields input[name$="[quantity]"]');
      if(!legacy) return;
      var label=legacy.closest('label');
      var hidden=label && (getComputedStyle(label).display==='none' || !label.getClientRects().length);
      // Jangan menonaktifkan validasi jika field memang terlihat dan digunakan.
      if(hidden) legacy.required=false;
    });
  }
  function all(){document.querySelectorAll('form[data-tech-form]').forEach(sync);}
  document.addEventListener('click',function(e){
    var button=e.target.closest('button,input[type="submit"]');
    if(button && button.form && button.type==='submit') sync(button.form);
  },true);
  document.addEventListener('submit',function(e){sync(e.target);},true);
  document.addEventListener('invalid',function(e){
    var el=e.target, form=el.form;
    if(!form || !form.matches('form[data-tech-form]')) return;
    // Hanya input quantity legacy MM-05 yang tersembunyi yang diperbaiki.
    var row=el.closest('.dynamic-material-row');
    if(!row || !el.matches('.dynamic-quantity-fields input[name$="[quantity]"]')) return;
    var source=row.querySelector('.sjr-material-source-type');
    if(row.classList.contains('sjr-is-new-request') || (source && source.value==='new_material_request')) return;
    var label=el.closest('label');
    if(label && !label.getClientRects().length){el.required=false;}
  },true);
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',all);else all();
})();
</script>
<!-- SJR_MM05_LEGACY_QUANTITY_GUARD_V3 -->
<script id="sjr-mm05-legacy-quantity-guard-v3">
(function(){
  'use strict';
  var selector='.dynamic-quantity-fields input[name$="[quantity]"]';
  function syncInput(input){
    if(!input || !input.matches(selector))return;
    var row=input.closest('.dynamic-material-row');
    if(!row)return;
    var source=row.querySelector('.sjr-material-source-type');
    var isNew=row.classList.contains('sjr-is-new-request') || !!(source && source.value==='new_material_request');
    // Legacy quantity is only mandatory for an actual new-material request.
    // MM-05 Multi-Size quantities are validated from cut_sizes by Laravel.
    if(input.required!==isNew)input.required=isNew;
  }
  function sync(root){
    (root || document).querySelectorAll(selector).forEach(syncInput);
  }
  // Other scripts may reapply required after initial page load. Observe only
  // legacy quantity fields, never alter the cutting-size inputs or their values.
  var observed=new WeakSet();
  function watch(){
    document.querySelectorAll(selector).forEach(function(input){
      if(observed.has(input))return;
      observed.add(input);
      new MutationObserver(function(){syncInput(input);}).observe(input,{attributes:true,attributeFilter:['required']});
      syncInput(input);
    });
  }
  function start(){
    watch();
    document.querySelectorAll('form[data-tech-form]').forEach(function(form){
      form.addEventListener('click',function(e){
        if(e.target.closest('button[type="submit"],input[type="submit"]'))sync(form);
      },true);
    });
    new MutationObserver(watch).observe(document.body,{childList:true,subtree:true});
  }
  document.addEventListener('click',function(e){
    if(e.target.closest('.sjr-new-material-toggle,.mm05-open-picker,.mm05-picker-row-selectable')){
      queueMicrotask(function(){sync();});
    }
  },true);
  document.addEventListener('change',function(e){
    if(e.target.matches('.mm05-select,.sjr-material-source-type'))queueMicrotask(function(){sync();});
  },true);
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',start,{once:true});
  else start();
})();
</script>
<!-- SJR_SAVE_DRAFT_UNBLOCK_V4 -->
<script id="sjr-save-draft-unblock-v4">
(function(){
  'use strict';
  function isNew(row){
    var source=row.querySelector('.sjr-material-source-type');
    return row.classList.contains('sjr-is-new-request') || !!(source && source.value==='new_material_request');
  }
  function prepare(form){
    form.querySelectorAll('.dynamic-material-row').forEach(function(row){
      if(isNew(row))return;
      // Quantity lama boleh tetap dikirim ke backend, tetapi tidak wajib
      // ketika MM-05 memakai daftar potongan Multi-Size.
      row.querySelectorAll('input[name$="[quantity]"]').forEach(function(el){
        if(el.closest('.v6-size-row'))return;
        if(el.closest('.dynamic-quantity-fields'))el.required=false;
      });
    });
  }
  function validateVisible(form){
    prepare(form);
    var fields=Array.from(form.elements).filter(function(el){
      if(!el.willValidate || el.disabled || !el.required)return false;
      if(el.type==='hidden')return false;
      if(el.closest('.sjr-new-material-panel') && getComputedStyle(el.closest('.sjr-new-material-panel')).display==='none')return false;
      // Hidden legacy controls are validated by Laravel, not browser focus.
      if(!el.getClientRects().length)return false;
      return true;
    });
    for(var i=0;i<fields.length;i++){
      if(!fields[i].checkValidity()){
        fields[i].reportValidity();
        fields[i].focus();
        return false;
      }
    }
    return true;
  }
  function init(form){
    if(form.dataset.sjrSaveUnblockV4)return;
    form.dataset.sjrSaveUnblockV4='1';
    // Prevent Chrome from blocking submission on a hidden legacy field.
    // Laravel continues to validate the actual submitted payload.
    form.noValidate=true;
    prepare(form);
    form.addEventListener('click',function(e){
      var button=e.target.closest('button[type="submit"],input[type="submit"]');
      if(!button || button.form!==form)return;
      prepare(form);
      if(!validateVisible(form)){
        e.preventDefault();e.stopImmediatePropagation();
      }
    },true);
    form.addEventListener('submit',function(e){
      prepare(form);
      if(!validateVisible(form)){
        e.preventDefault();e.stopImmediatePropagation();
      }
    },true);
  }
  function boot(){
    document.querySelectorAll('form[data-tech-form]').forEach(init);
    new MutationObserver(function(){document.querySelectorAll('form[data-tech-form]').forEach(init);})
      .observe(document.body,{childList:true,subtree:true});
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',boot,{once:true});else boot();
})();
</script>
<script id="sjr-ui-v6-stage1-runtime">
(function(){'use strict';
function init(){
 var tabs=document.getElementById('sjr-v6-tabs');if(!tabs||tabs.dataset.ready)return;
 var cards=Array.from(document.querySelectorAll('details.item-card'));
 var buttons=Array.from(tabs.querySelectorAll('[data-sjr-v6-item]'));
 if(!cards.length||cards.length!==buttons.length)return;
 tabs.dataset.ready='1';
 var shell=tabs.closest('.sjr-pnav-shell'), prev=shell.querySelector('[data-pnav-prev]'), next=shell.querySelector('[data-pnav-next]'), counter=shell.querySelector('[data-pnav-counter]');
 var selected=-1, animation=null;
 function activate(index,focus){
  if(index<0||index>=buttons.length)return;
  var old=selected, reduced=matchMedia('(prefers-reduced-motion: reduce)').matches;
  if(animation){animation.cancel();animation=null;}
  cards.forEach(function(card,i){card.classList.toggle('sjr-v6-active',i===index);card.classList.toggle('sjr-v6-inactive',i!==index);if(i===index)card.open=true;});
  buttons.forEach(function(btn,i){btn.setAttribute('aria-selected',String(i===index));btn.tabIndex=i===index?0:-1;});
  selected=index;prev.disabled=index===0;next.disabled=index===buttons.length-1;
  counter.textContent=`Item ${index+1} dari ${buttons.length}`;
  var tab=buttons[index], a=tab.getBoundingClientRect(), b=tabs.getBoundingClientRect();
  var delta=a.left<b.left?a.left-b.left-2:a.right>b.right?a.right-b.right+2:0;
  if(delta)tabs.scrollBy({left:delta,behavior:focus&&!reduced?'smooth':'instant'});
  if(focus)tab.focus({preventScroll:true});
  if(focus&&old>=0&&old!==index&&!reduced&&cards[index].animate){
   animation=cards[index].animate([{transform:`translateX(${index>old?42:-42}px)`,opacity:.15},{transform:'translateX(0)',opacity:1}],{duration:280,easing:'cubic-bezier(.22,.61,.36,1)'});
  }
 }
 prev.addEventListener('click',function(){activate(selected-1,true)});
 next.addEventListener('click',function(){activate(selected+1,true)});
 var active=cards.findIndex(function(card){return card.open});if(active<0)active=0;
 cards.forEach(function(card,i){
  var body=card.querySelector('.item-body');if(!body)return;
  var form=body.querySelector('form[data-tech-form]');
  if(!form)return;
  var quick=document.createElement('nav');quick.className='sjr-v6-quicknav';quick.setAttribute('aria-label','Navigasi bagian teknis');
  [['Material','.dynamic-material-section'],['Proses / Jasa','[data-rows="processes"]'],['Lead Time','[name="leadtime_days"]'],['Catatan','[name="instructions"]']].forEach(function(pair){
   var target=form.querySelector(pair[1]);if(!target)return;
   var button=document.createElement('button');button.type='button';button.textContent=pair[0];button.addEventListener('click',function(){target.scrollIntoView({behavior:'smooth',block:'start'});});quick.appendChild(button);
  });
  form.parentNode.insertBefore(quick,form);
  var foot=form.querySelector('.tech-foot');if(foot){
   var dirty=document.createElement('span');dirty.className='sjr-v6-dirty';dirty.hidden=true;dirty.textContent='Perubahan belum disimpan';foot.insertBefore(dirty,foot.firstChild);
   form.addEventListener('input',function(){dirty.hidden=false;});form.addEventListener('change',function(){dirty.hidden=false;});
  }
 });
 buttons.forEach(function(btn,i){btn.addEventListener('click',function(){activate(i,true)});btn.addEventListener('keydown',function(e){if(e.key==='ArrowRight'||e.key==='ArrowLeft'){e.preventDefault();activate((i+(e.key==='ArrowRight'?1:-1)+buttons.length)%buttons.length,true);}});});
 document.getElementById('sjr-unified-production').classList.add('sjr-v6-ready');activate(active,false);
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();
</script>
<script id="sjr-ui-v6-stage2-runtime">
(function(){'use strict';
function init(){
 if(document.documentElement.dataset.sjrV6Stage2==='1')return;
 var forms=Array.from(document.querySelectorAll('form[data-tech-form]'));
 if(!forms.length)return;
 document.documentElement.dataset.sjrV6Stage2='1';
 forms.forEach(function(form,fi){
  var material=form.querySelector('.dynamic-material-section');
  var processes=form.querySelector('[data-rows="processes"]');
  var lead=form.querySelector('[name="leadtime_days"]');
  var notes=form.querySelector('[name="instructions"]');
  if(!material||!processes||!lead||!notes)return;
  function topChild(el){while(el&&el.parentElement!==form)el=el.parentElement;return el;}
  var panels=[material,topChild(processes),topChild(lead),topChild(notes)];
  if(panels.some(function(p){return !p})||new Set(panels).size!==4)return;
  var subnav=document.createElement('div');subnav.className='sjr-v6-subtabs';subnav.setAttribute('role','tablist');subnav.setAttribute('aria-label','Persiapan teknis');
  var labels=[['<i class="bi bi-box-seam"></i>','Material'],['<i class="bi bi-tools"></i>','Proses / Jasa'],['<i class="bi bi-clock"></i>','Lead Time'],['<i class="bi bi-pencil-square"></i>','Catatan']];
  var subbuttons=labels.map(function(pair,i){
   var b=document.createElement('button');b.type='button';b.className='sjr-v6-subtab';b.setAttribute('role','tab');
   b.innerHTML='<span class="sjr-v6-subtab-icon" aria-hidden="true">'+pair[0]+'</span><span>'+pair[1]+'</span>';
   b.addEventListener('click',function(){activateSection(i)});subnav.appendChild(b);return b;
  });
  var techHeader=form.closest('.inline-tech')?.querySelector('.inline-tech-head');
   if(techHeader){
     techHeader.appendChild(subnav);
   }else{
     form.insertBefore(subnav,panels[0]);
   }
  function activateSection(i){
   panels.forEach(function(p,j){p.classList.toggle('sjr-v6-section-hidden',i!==j)});
   subbuttons.forEach(function(b,j){b.setAttribute('aria-selected',String(i===j));b.tabIndex=i===j?0:-1});
   if(i===0)refreshMaterial();
   form.dispatchEvent(new CustomEvent('sjr:v6:tab-activated',{bubbles:true,detail:{section:i}}));
   window.dispatchEvent(new Event('resize'));
  }
  subbuttons.forEach(function(b,i){b.addEventListener('keydown',function(e){if(e.key==='ArrowRight'||e.key==='ArrowLeft'){e.preventDefault();var n=(i+(e.key==='ArrowRight'?1:-1)+subbuttons.length)%subbuttons.length;activateSection(n);subbuttons[n].focus();}})});
  var tbody=material.querySelector('tbody[data-rows="materials"]');
  var add=material.querySelector('[data-add="materials"]');
  if(!tbody||!add){activateSection(0);return;}
  var matnav=document.createElement('div');matnav.className='sjr-v6-material-tabs';matnav.setAttribute('role','tablist');matnav.setAttribute('aria-label','Material pada item');
  var table=material.querySelector('.table-scroll');material.insertBefore(matnav,table);
  var activeRow=null,observer=null,queued=false;
  function rows(){return Array.from(tbody.querySelectorAll(':scope > tr.dynamic-material-row'))}
  function materialName(row,i){
   var field=row.querySelector('.mm05-selected-label');
   var input=row.querySelector('input[name$="[name]"]');
   var name=(field&&field.value||input&&input.value||'').trim();
   if(!name||name==='Belum dipilih')name='Material '+(i+1);
   return name.length>27?name.slice(0,26)+'…':name;
  }
  function activateMaterial(row){
   var all=rows();if(!all.includes(row))row=all[0]||null;activeRow=row;
   all.forEach(function(r){r.classList.toggle('sjr-v6-material-hidden',r!==row)});
   Array.from(matnav.querySelectorAll('[data-sjr-material-tab]')).forEach(function(b){
    var isActive=all[Number(b.dataset.sjrMaterialTab)]===row;
    b.setAttribute('aria-selected',String(isActive));b.tabIndex=isActive?0:-1;
   });
   window.dispatchEvent(new Event('resize'));
   if(row)row.dispatchEvent(new CustomEvent('sjr:v6:material-activated',{bubbles:true}));
  }
  function refreshMaterial(){
   var all=rows();if(!all.length)return;
   if(!all.includes(activeRow))activeRow=all[0];
   matnav.replaceChildren();
   all.forEach(function(row,i){
    var b=document.createElement('button');b.type='button';b.className='sjr-v6-material-tab';b.dataset.sjrMaterialTab=String(i);
    b.setAttribute('role','tab');b.textContent=(i+1)+'. '+materialName(row,i);
    b.addEventListener('click',function(){activateMaterial(row)});matnav.appendChild(b);
   });
   var plus=document.createElement('button');plus.type='button';plus.className='sjr-v6-material-tab sjr-v6-add-material';plus.textContent='+ Tambah Material';
   plus.addEventListener('click',function(){
    var before=new Set(rows());add.click();
    requestAnimationFrame(function(){var created=rows().find(function(r){return !before.has(r)});if(created)activeRow=created;refreshMaterial();});
   });matnav.appendChild(plus);
   activateMaterial(activeRow);
  }
  observer=new MutationObserver(function(mutations){
   if(!mutations.some(function(m){return m.type==='childList'}))return;
   if(queued)return;queued=true;requestAnimationFrame(function(){queued=false;refreshMaterial()});
  });observer.observe(tbody,{childList:true});
  form.addEventListener('input',function(e){if(e.target.closest('.dynamic-material-row')&&e.target.matches('.mm05-selected-label,input[name$="[name]"]')){var b=matnav.querySelector('[data-sjr-material-tab="'+rows().indexOf(e.target.closest('.dynamic-material-row'))+'"]');if(b)b.textContent=(rows().indexOf(e.target.closest('.dynamic-material-row'))+1)+'. '+materialName(e.target.closest('.dynamic-material-row'),rows().indexOf(e.target.closest('.dynamic-material-row')));}});
  form.addEventListener('change',function(e){if(e.target.closest('.dynamic-material-row'))requestAnimationFrame(refreshMaterial)});
  refreshMaterial();activateSection(0);
 });
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();
</script>
<script id="sjr-ui-v6-tabs-menyatu-runtime">
(function(){'use strict';
function init(){
 var tabs=document.getElementById('sjr-v6-tabs');
 if(!tabs||tabs.closest('.sjr-v6-unified-workspace'))return;
 var cards=Array.from(document.querySelectorAll('details.item-card'));
 if(!cards.length||cards.length!==tabs.querySelectorAll('[data-sjr-v6-item]').length)return;
 var shell=tabs.closest('.sjr-pnav-shell');
 var parent=shell.parentElement;
 if(!parent||cards.some(function(card){return card.parentElement!==parent}))return;
 // Only relocate contiguous item cards; do not disturb unrelated page elements.
 var node=shell.nextElementSibling;
 for(var i=0;i<cards.length;i++){
  if(node!==cards[i])return;
  node=node.nextElementSibling;
 }
 var wrapper=document.createElement('div');wrapper.className='sjr-v6-unified-workspace';
 parent.insertBefore(wrapper,shell);wrapper.appendChild(shell);
 cards.forEach(function(card){wrapper.appendChild(card)});
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();
</script>

<script id="sjr-v6-material-dropdown-runtime">
/* SJR_V6_MATERIAL_DROPDOWN_NAV_V1 */
(function () {
  'use strict';

  function setup(tabs) {
    if (tabs.dataset.materialDropdownReady === '1') return;

    var buttons = Array.from(
      tabs.querySelectorAll('.sjr-v6-material-tab')
    );

    if (!buttons.length) return;

    var nav = document.createElement('div');
    nav.className = 'sjr-material-dropdown-nav';

    var main = document.createElement('div');
    main.className = 'sjr-material-dropdown-main';

    var label = document.createElement('label');
    label.className = 'sjr-material-dropdown-label';

    var select = document.createElement('select');
    select.className = 'sjr-material-dropdown-select';
    select.setAttribute('aria-label', 'Pilih material');

    label.textContent = 'Pilih material';

    main.appendChild(label);
    main.appendChild(select);

    var prev = document.createElement('button');
    prev.type = 'button';
    prev.className = 'sjr-material-dropdown-arrow';
    prev.textContent = '‹';
    prev.title = 'Material sebelumnya';

    var next = document.createElement('button');
    next.type = 'button';
    next.className = 'sjr-material-dropdown-arrow';
    next.textContent = '›';
    next.title = 'Material berikutnya';

    var addButton = document.createElement('button');
    addButton.type = 'button';
    addButton.className = 'sjr-material-dropdown-add';
    addButton.textContent = '+ Tambah Material';
    addButton.title = 'Tambah material baru';

    nav.appendChild(main);
    nav.appendChild(prev);
    nav.appendChild(next);
    nav.appendChild(addButton);

    tabs.parentNode.insertBefore(nav, tabs);

    var activeIndex = 0;
    var currentButtons = [];

    function refresh() {
      currentButtons = Array.from(
        tabs.querySelectorAll('.sjr-v6-material-tab')
      ).filter(function (b) {
        return b.isConnected && !b.classList.contains('sjr-v6-add-material');
      });

      if (!currentButtons.length) {
        nav.style.display = 'none';
        return;
      }

      nav.style.display = '';
      var selectedButton = currentButtons.findIndex(function (b) {
        return b.getAttribute('aria-selected') === 'true'
          || b.classList.contains('active')
          || b.classList.contains('is-active');
      });

      if (selectedButton >= 0) {
        activeIndex = selectedButton;
      } else {
        activeIndex = Math.min(
          activeIndex,
          currentButtons.length - 1
        );
      }

      select.replaceChildren();

      currentButtons.forEach(function (b, i) {
        var option = document.createElement('option');
        option.value = String(i);
        option.textContent = b.textContent.trim()
          || ('Material ' + (i + 1));
        select.appendChild(option);
      });

      select.value = String(activeIndex);
      label.textContent =
        'Material ' + (activeIndex + 1) +
        ' dari ' + currentButtons.length;

      prev.disabled = activeIndex === 0;
      next.disabled =
        activeIndex === currentButtons.length - 1;
    }

    function activate(i) {
      if (i < 0 || i >= currentButtons.length) return;

      activeIndex = i;

      // Klik tab asli agar logika material lama tetap dipakai.
      currentButtons[i].click();

      refresh();
    }

    select.addEventListener('change', function () {
      activate(Number(select.value));
    });

    prev.addEventListener('click', function () {
      activate(activeIndex - 1);
    });

    next.addEventListener('click', function () {
      activate(activeIndex + 1);
    });

    addButton.addEventListener('click', function () {
      var nativeAdd = tabs.querySelector('.sjr-v6-add-material');
      if (nativeAdd) nativeAdd.click();
    });

    // Amati perubahan jumlah dan status tab.
    var observer = new MutationObserver(function () {
      if (setup._refreshPending) return;
      setup._refreshPending = true;

      requestAnimationFrame(function () {
        setup._refreshPending = false;
        refresh();
      });
    });

    observer.observe(tabs, {
      childList: true,
      subtree: true,
      attributes: true,
      attributeFilter: ['aria-selected', 'class']
    });

    tabs.dataset.materialDropdownReady = '1';
    tabs.classList.add('sjr-material-nav-ready');

    refresh();
  }

  function scan() {
    document.querySelectorAll(
      '.sjr-v6-material-tabs'
    ).forEach(setup);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', scan);
  } else {
    scan();
  }

  new MutationObserver(function () {
    scan();
  }).observe(document.documentElement, {
    childList: true,
    subtree: true
  });
})();
</script>


<style id="sjr-v6-2-picker-only">
@scope (#sjr-unified-production) {

.dynamic-material-row.mm05-awaiting-selection .mm05-legacy-name,
.dynamic-material-row.mm05-awaiting-selection .material-standard-fields,
.dynamic-material-row.mm05-awaiting-selection .v6-sizes,
.dynamic-material-row.mm05-awaiting-selection .dynamic-quantity-fields,
.dynamic-material-row.mm05-awaiting-selection .legacy-material-spec,
.dynamic-material-row.mm05-awaiting-selection .mm05-calculation { display:none !important; }

}
</style>

<style id="sjr-v6-3-hide-unit">
@scope (#sjr-unified-production) {
.dynamic-material-row .dynamic-quantity-fields label:has(select[name$="[unit]"]){display:none!important}
}
</style>

<style id="sjr-new-material-four-fields">
@scope (#sjr-unified-production) {

.dynamic-material-row.sjr-is-new-request .sjr-material-category-wrap,
.dynamic-material-row.sjr-is-new-request .mm05-reference-panel,
.dynamic-material-row.sjr-is-new-request .material-standard-fields,
.dynamic-material-row.sjr-is-new-request .v6-sizes,
.dynamic-material-row.sjr-is-new-request .mm05-calculation{display:none!important}
.dynamic-material-row.sjr-is-new-request .sjr-new-material-panel{display:block!important}
.dynamic-material-row.sjr-is-new-request .dynamic-quantity-fields{display:block!important}
.dynamic-material-row.sjr-is-new-request .dynamic-quantity-fields label:has(select[name$="[unit]"]){display:none!important}
.dynamic-material-row.sjr-is-new-request .sjr-material-spec-visible{min-height:130px}

/* Perapian card Pengajuan Material Baru: field berurutan dan lebih lega. */
.dynamic-material-row.sjr-is-new-request .sjr-new-material-panel{
  display:flex!important;
  flex-direction:column;
  gap:14px;
  padding:16px!important;
}
.dynamic-material-row.sjr-is-new-request .sjr-new-material-panel > label{
  display:block!important;
  width:100%;
  margin:0!important;
  line-height:1.5;
}
.dynamic-material-row.sjr-is-new-request .sjr-new-material-panel .tech-field{
  display:block;
  width:100%;
  margin-top:7px;
}
.dynamic-material-row.sjr-is-new-request .sjr-new-material-panel > strong{
  margin-bottom:0;
}
.dynamic-material-row.sjr-is-new-request .sjr-new-material-panel > p{
  margin:0 0 2px!important;
  line-height:1.6;
}
.dynamic-material-row.sjr-is-new-request .sjr-new-material-panel small{
  line-height:1.5;
}

/* Nama Material dan Quantity berdampingan dalam satu baris di dalam card. */
.dynamic-material-row.sjr-is-new-request .sjr-new-material-panel .sjr-new-material-basic-grid{
  display:grid!important;
  grid-template-columns:minmax(0,1.35fr) minmax(150px,.65fr);
  gap:12px 16px;
  width:100%;
  margin:2px 0 4px;
}
.dynamic-material-row.sjr-is-new-request .sjr-new-material-basic-grid > label{
  display:block!important;
  min-width:0;
  width:100%;
  margin:0!important;
  grid-column:auto!important;
  line-height:1.5;
}
.dynamic-material-row.sjr-is-new-request .sjr-new-material-basic-grid .tech-field{
  display:block;
  width:100%;
  box-sizing:border-box;
  margin-top:7px;
}
.dynamic-material-row.sjr-is-new-request .sjr-new-material-panel > label{
  display:block!important;
  width:100%;
  margin:0 0 14px!important;
  line-height:1.55;
}
.dynamic-material-row.sjr-is-new-request .sjr-new-material-panel textarea{
  display:block;
  width:100%;
  min-height:130px;
  box-sizing:border-box;
  margin-top:8px;
}
.dynamic-material-row.sjr-is-new-request .sjr-new-material-panel input[type="file"]{
  display:block;
  width:100%;
  box-sizing:border-box;
  margin-top:8px;
}
@media(max-width:640px){
  .dynamic-material-row.sjr-is-new-request .sjr-new-material-panel .sjr-new-material-basic-grid{
    grid-template-columns:minmax(0,1fr);
    gap:12px;
  }
}

}
</style>

<style>
/* SJR_PRODUCTION_DETAIL_FULL_WIDTH_V1 */
main.page-content:has(>#sjr-unified-production){width:100%!important;max-width:none!important;min-width:0!important;margin:0!important;padding:0!important;box-sizing:border-box!important;}
#sjr-unified-production{width:100%;min-width:0;max-width:100%;margin:0;font-family:inherit;color:#17243a;box-sizing:border-box;}
#sjr-unified-production > .content{width:100%!important;max-width:none!important;min-width:0;box-sizing:border-box!important;margin:0!important;}
@scope (#sjr-unified-production) {
.content{padding:32px 50px 48px!important;max-width:none!important;margin:0!important;}
.pagehead h1{font-size:27px;letter-spacing:-.8px;}
.kpi-grid{margin:0 0 20px;gap:12px;}
.kpi{padding:20px;}
.iconbox .bi{font-size:16px;}
.action-icon .bi{font-size:15px;}
@media(max-width:900px){.content{padding:24px 24px 36px!important;}}
@media(max-width:680px){.content{padding:20px 18px 32px!important;}}
}
</style>
</div>

<style id="sjr-flat-workspace-v1">
/* SJR_FLAT_WORKSPACE_V1 */
#sjr-unified-production .sjr-v6-unified-workspace {
  border:0!important; border-radius:0!important; box-shadow:none!important;
  background:transparent!important; overflow:visible!important;
}
#sjr-unified-production .sjr-v6-unified-workspace > details.item-card > summary,
#sjr-unified-production .sjr-v6-unified-workspace > details.item-card > .item-body {
  padding:16px 0!important; background:transparent!important;
}
#sjr-unified-production .sjr-v6-unified-workspace > .sjr-v6-tabs {
  padding-left:0!important; padding-right:0!important; border-radius:0!important;
}
#sjr-unified-production .inline-tech {
  border:0!important; border-radius:0!important; box-shadow:none!important;
  background:transparent!important; padding:0!important; overflow:visible!important;
  margin-top:24px!important; border-top:1px solid #dce5f2!important;
}
#sjr-unified-production .inline-tech .inline-tech-head {
  background:transparent!important; border-radius:0!important; border:0!important;
  border-bottom:1px solid #dce5f2!important; padding:14px 0 10px!important;
}
#sjr-unified-production .inline-tech .tech-form {padding:0!important;}
#sjr-unified-production .inline-tech .tech-form > div:not(.tech-foot) {
  background:transparent!important; border-radius:0!important; box-shadow:none!important;
  border:0!important; padding:18px 0!important;
}
#sjr-unified-production .inline-tech .dynamic-material-section:has(> .sjr-material-dropdown-nav) > .table-scroll {
  border:0!important; border-radius:0!important; background:transparent!important;
  padding:0!important; margin:16px 0 0!important; box-shadow:none!important;
}
#sjr-unified-production .inline-tech .sjr-material-dropdown-nav {
  border:0!important; border-radius:0!important; background:transparent!important;
  padding:0 0 12px!important; border-bottom:1px solid #e1e8f2!important;
  box-sizing:border-box!important;
}
#sjr-unified-production .inline-tech .material-tech-table tbody[data-rows="materials"] > .dynamic-material-row {
  border:0!important; border-radius:0!important; box-shadow:none!important;
  background:transparent!important; padding:0!important;
}
#sjr-unified-production .inline-tech .dynamic-material-row .mm05-first-row {
  padding-right:38px!important; box-sizing:border-box!important;
}
#sjr-unified-production .inline-tech .material-tech-table tbody[data-rows="materials"] .dynamic-material-action {
  right:0!important; top:0!important;
}
#sjr-unified-production .inline-tech .dynamic-material-row .v6-sizes,
#sjr-unified-production .inline-tech .dynamic-material-row .mm05-calculation,
#sjr-unified-production .inline-tech .sjr-sheet-summary,
#sjr-unified-production .inline-tech .sjr-manual-nesting,
#sjr-unified-production .inline-tech .mm05-bar-plan {
  border:0!important; border-top:1px solid #dce5f2!important;
  border-radius:0!important; box-shadow:none!important; background:transparent!important;
  padding:16px 0 0!important; margin:20px 0 0!important;
}
#sjr-unified-production .inline-tech .tech-table tbody[data-rows="processes"] > tr {
  border:0!important; border-bottom:1px solid #e1e8f2!important;
  border-radius:0!important; background:transparent!important; box-shadow:none!important;
  padding-left:0!important;
}
#sjr-unified-production .inline-tech .tech-foot {
  border:0!important; border-top:1px solid #dce5f2!important;
  border-radius:0!important; box-shadow:none!important;
  padding:14px 0!important; background:#fff!important;
}
</style>
<style id="sjr-material-single-divider-v1">
/* SJR_MATERIAL_SINGLE_DIVIDER_V1 */
#sjr-unified-production .inline-tech .dynamic-material-row .mm05-calculation {
  margin-top:16px!important;
  padding-top:16px!important;
}
#sjr-unified-production .inline-tech .dynamic-material-row .mm05-calculation > .sjr-sheet-summary {
  border-top:0!important;
  padding-top:0!important;
  margin-top:0!important;
}
#sjr-unified-production .inline-tech .dynamic-material-row .mm05-calculation > section:has(> .sjr-bar-stat-grid) {
  margin-top:0!important;
}
</style>


<style id="sjr-material-selected-count-v1">
/* SJR_MATERIAL_SELECTED_COUNT_V1 */
#sjr-unified-production .dynamic-material-section > h3.sjr-material-count-heading {
  display:flex; align-items:center; justify-content:space-between;
  gap:10px; flex-wrap:wrap;
}
#sjr-unified-production .sjr-material-selected-count {
  display:inline-flex; align-items:center; gap:6px;
  margin-left:auto; padding:5px 10px; border-radius:6px;
  background:#eaf3ed; color:#38664b; font-size:11px;
  font-weight:650; line-height:1.5; white-space:nowrap;
}
#sjr-unified-production .sjr-material-selected-count[data-empty="true"] {
  background:#f1f5f9; color:#64748b;
}
</style>
<script id="sjr-material-selected-count-runtime-v1">
(function(){
  'use strict';
  function isSelected(row){
    var variant=row.querySelector('.mm05-select');
    var source=row.querySelector('.sjr-material-source-type');
    // SJR_MATERIAL_SELECTED_COUNT_V2: count actual material entries, not empty slots.
    var name=row.querySelector('input[name$="[name]"]');
    var hasName=!!(name && String(name.value || '').trim());
    var isRequest=(source && source.value==='new_material_request') ||
      row.classList.contains('sjr-is-new-request');
    if(isRequest)return hasName;
    return !!(variant && String(variant.value || '').trim()) || hasName;
  }
  function init(){
    var root=document.getElementById('sjr-unified-production');
    if(!root || root.dataset.materialSelectedCountReady==='1')return;
    root.dataset.materialSelectedCountReady='1';
    var observers=new WeakSet(), pending=false;
    function update(){
      pending=false;
      root.querySelectorAll('form[data-tech-form] .dynamic-material-section').forEach(function(section){
        var heading=section.querySelector(':scope > h3');
        var body=section.querySelector('tbody[data-rows="materials"]');
        if(!heading || !body)return;
        var badge=heading.querySelector('.sjr-material-selected-count');
        if(!badge){
          heading.classList.add('sjr-material-count-heading');
          badge=document.createElement('span');
          badge.className='sjr-material-selected-count';
          badge.setAttribute('role','status');
          var icon=document.createElement('i');
          icon.className='bi bi-box-seam';icon.setAttribute('aria-hidden','true');
          var label=document.createElement('span');label.className='sjr-material-count-text';
          badge.append(icon,label);heading.appendChild(badge);
        }
        var count=Array.from(body.querySelectorAll(':scope > tr.dynamic-material-row')).filter(isSelected).length;
        var text=count+' Material';
        var label=badge.querySelector('.sjr-material-count-text');
        if(label.textContent!==text)label.textContent=text;
        badge.dataset.empty=String(count===0);
        if(!observers.has(body)){
          observers.add(body);
          new MutationObserver(schedule).observe(body,{childList:true});
          new MutationObserver(function(records){
            if(records.some(function(r){return r.target.matches('.sjr-material-source-type,.dynamic-material-row,.mm05-select');}))schedule();
          }).observe(body,{subtree:true,attributes:true,attributeFilter:['value','class']});
        }
      });
    }
    function schedule(){if(!pending){pending=true;requestAnimationFrame(update);}}
    // Picker applies the value programmatically; also observe pointer/keyboard actions.
    ['click','keydown','change','input','sjr:v6:material-activated','sjr:v6:tab-activated'].forEach(function(name){
      document.addEventListener(name,schedule,true);
    });
    update();schedule();
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init,{once:true});else init();
})();
</script>

<script id="sjr-flash-autodismiss-v1">
/* SJR_FLASH_AUTODISMISS_V1 */
(function () {
  function init() {
    document.querySelectorAll('[data-sjr-flash-success="true"]').forEach(function (el) {
      if (el.dataset.dismissScheduled) return;
      el.dataset.dismissScheduled = '1';
      setTimeout(function () {
        if (!el.isConnected) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !el.animate) {
          el.remove(); return;
        }
        var css = getComputedStyle(el);
        var height = el.getBoundingClientRect().height;
        var animation = el.animate([
          {opacity:1, height:height+'px', paddingTop:css.paddingTop, paddingBottom:css.paddingBottom, marginTop:css.marginTop, marginBottom:css.marginBottom, borderTopWidth:css.borderTopWidth, borderBottomWidth:css.borderBottomWidth},
          {opacity:0, height:'0px', paddingTop:'0px', paddingBottom:'0px', marginTop:'0px', marginBottom:'0px', borderTopWidth:'0px', borderBottomWidth:'0px'}
        ], {duration:350, easing:'ease-in-out', fill:'forwards'});
        el.style.boxSizing='border-box';
        el.style.minHeight='0';
        el.style.overflow='hidden';
        animation.onfinish=function(){el.remove();};
      }, 5000);
    });
  }
  if(document.readyState==='loading') document.addEventListener('DOMContentLoaded',init,{once:true}); else init();
})();
</script>

<style id="sjr-process-workspace-v1">
/* SJR_PROCESS_WORKSPACE_V1 */
#sjr-unified-production .sjrp-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:12px}
#sjr-unified-production .sjrp-count{background:#eaf3ed;color:#38664b;padding:5px 9px;border-radius:5px;font-size:11px;font-weight:650}
#sjr-unified-production .sjrp-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;margin-bottom:20px}
#sjr-unified-production .sjrp-stat{background:#f1f5fb;border:1px solid #dce6f3;border-radius:7px;padding:12px;display:grid;gap:6px;color:#193b68}
#sjr-unified-production .sjrp-stat strong{font-size:19px;overflow-wrap:anywhere}#sjr-unified-production .sjrp-stat small{font-size:11px;color:#526b83}#sjr-unified-production .sjrp-total{background:#eef6f1;color:#285c40;border-color:#d9e8df}
#sjr-unified-production .sjrp-table{border:1px solid #dce5f2;border-radius:7px;overflow:auto}#sjr-unified-production .sjrp-row{display:grid;grid-template-columns:minmax(140px,2fr) minmax(70px,.8fr) minmax(90px,1fr) minmax(90px,1fr) 70px;min-width:460px;align-items:center;border-bottom:1px solid #e1e8f2;font-size:12px;color:#19375c}#sjr-unified-production .sjrp-row>div{padding:9px;overflow-wrap:anywhere}#sjr-unified-production .sjrp-row>div:nth-child(n+2){text-align:right}#sjr-unified-production .sjrp-row small{display:block;color:#64748b;margin-top:4px}#sjr-unified-production .sjrp-th{background:#edf3fc;font-weight:650}#sjr-unified-production .sjrp-note{display:block;margin-top:9px;color:#64748b}
#sjr-unified-production .sjrp-button,#sjr-unified-production .sjrp-icon,#sjr-unified-production .sjrp-primary{border:1px solid #cbdcf2;border-radius:6px;padding:8px 10px;background:white;color:#2563b6;font:inherit;font-size:12px;cursor:pointer}#sjr-unified-production .sjrp-icon{padding:5px;margin-left:3px}#sjr-unified-production .sjrp-delete{color:#b44646}#sjr-unified-production .sjrp-primary{background:#2868d5;color:white;border-color:#2868d5;font-weight:650}
#sjr-unified-production .sjrp-dialog{position:fixed;inset:0;margin:auto;width:min(480px,calc(100vw - 32px));max-height:90vh;overflow:auto;border:1px solid #dce5f2;border-radius:12px;padding:24px;background:white;color:#19375c;box-shadow:0 20px 60px #17243a33;box-sizing:border-box}#sjr-unified-production .sjrp-dialog::backdrop{background:#142b4655;backdrop-filter:blur(3px)}#sjr-unified-production .sjrp-label{display:grid;gap:5px;margin:10px 0;font-size:12px;font-weight:600}#sjr-unified-production .sjrp-field{width:100%;box-sizing:border-box;border:1px solid #cbdcf2;border-radius:6px;padding:9px;font:inherit;background:white;color:#19375c}#sjr-unified-production .sjrp-estimate{background:#eef6f1;padding:12px;border-radius:6px;font-weight:650;color:#285c40}#sjr-unified-production .sjrp-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:16px}#sjr-unified-production .sjrp-error{color:#b44646;font-size:12px}
@media(max-width:600px){#sjr-unified-production .sjrp-stats{grid-template-columns:1fr}}
</style>

<script id="sjr-process-workspace-runtime">

(function(){'use strict';
function init(){document.querySelectorAll('form[data-tech-form]').forEach(function(form){
 const body=form.querySelector('tbody[data-rows="processes"]'); if(!body||body.dataset.processWorkspace)return;
 const oldAdd=form.querySelector('[data-add="processes"]'), scroll=body.closest('.table-scroll'); if(!oldAdd||!scroll)return;
 const panel=scroll.parentElement, heading=panel.querySelector('h3'); if(!heading)return;
 const keys=['name','spec','unit','quantity','unit_price','work_type'];
 const field=(row,k)=>row.querySelector('[name$="['+k+']"]');
 const val=(row,k)=>field(row,k)?.value||'';
 const rows=()=>Array.from(body.children).filter(r=>r.tagName==='TR');
 const el=(tag,cls,txt,parent)=>{const x=document.createElement(tag);if(cls)x.className=cls;if(txt!=null)x.textContent=txt;if(parent)parent.append(x);return x;};
 const btn=(parent,text,cls,fn)=>{const b=el('button',cls,text,parent);b.type='button';b.addEventListener('click',fn);return b;};
 const rup=n=>'Rp '+Math.round(n).toLocaleString('id-ID');
 const priced=r=>val(r,'unit_price')!==''&&val(r,'quantity')!==''&&Number(val(r,'quantity'))>0&&Number(val(r,'unit_price'))>=0;
 const amount=r=>Number(val(r,'quantity'))*Number(val(r,'unit_price'));
 const header=el('div','sjrp-head',null);heading.before(header);header.append(heading);heading.textContent='Kebutuhan Proses / Jasa';const counter=el('span','sjrp-count','',header);counter.setAttribute('aria-live','polite');
 const ui=el('div','sjrp-ui',null);scroll.before(ui);
 const stats=el('div','sjrp-stats',null,ui);const title=el('div','sjrp-head',null,ui);el('strong','','Daftar Proses / Jasa',title);const add=btn(title,'+ Tambah Proses / Jasa','sjrp-button',()=>open(null));const noProcess=form.elements.no_process_required;noProcess.addEventListener('change',render);
 const table=el('div','sjrp-table',null,ui);table.setAttribute('role','table');
 const note=el('small','sjrp-note','',ui);
 const dialog=el('dialog','sjrp-dialog',null,ui);dialog.setAttribute('aria-label','Form Proses / Jasa');
 const dh=el('div','sjrp-head',null,dialog);const dhTitle=el('h3','','Tambah Proses / Jasa',dh);btn(dh,'×','sjrp-button',()=>dialog.close()).setAttribute('aria-label','Tutup');
 const inputs={};function input(k,label,type){const l=el('label','sjrp-label',label,dialog);const x=el(type==='textarea'?'textarea':type==='select'?'select':'input','sjrp-field',null,l);if(type!=='textarea'&&type!=='select')x.type=type;inputs[k]=x;return x;}
 const kind=input('work_type','Jenis pengerjaan','select');[['','Belum ditentukan'],['internal','Proses Internal'],['external','Jasa Eksternal']].forEach(a=>{const o=el('option','',a[1],kind);o.value=a[0];});kind.required=true;
 input('name','Nama Proses / Jasa','text').maxLength=180;inputs.name.required=true;input('spec','Deskripsi pekerjaan','textarea').maxLength=500;input('unit','Satuan (pcs, m², jam, job, dll.)','text').maxLength=50;inputs.unit.required=true;
 const q=input('quantity','Jumlah','number');q.min='0.000001';q.max='999999999';q.step='any';q.required=true;
 const p=input('unit_price','Harga satuan (Rp)','number');p.min='0';p.max='999999999999';p.step='any';
 const estimate=el('div','sjrp-estimate','',dialog);const error=el('div','sjrp-error','',dialog);error.setAttribute('role','alert');
 const foot=el('div','sjrp-actions',null,dialog);btn(foot,'Batal','sjrp-button',()=>dialog.close());btn(foot,'Simpan Proses / Jasa','sjrp-primary',commit);
 let editing=null; Object.values(inputs).forEach(x=>x.disabled=true);dialog.addEventListener('close',()=>Object.values(inputs).forEach(x=>x.disabled=true));
 function preview(){estimate.textContent='Total estimasi biaya: '+(p.value!==''&&q.value!==''&&Number(q.value)>0&&Number(p.value)>=0?rup(Number(q.value)*Number(p.value)):'Belum tersedia');}
 Object.values(inputs).forEach(x=>{x.addEventListener('input',preview);x.addEventListener('keydown',e=>{if(e.key==='Enter'&&x.tagName!=='TEXTAREA'){e.preventDefault();}});});
 function open(row){Object.values(inputs).forEach(x=>x.disabled=false);editing=row;error.textContent='';dhTitle.textContent=row?'Edit Proses / Jasa':'Tambah Proses / Jasa';keys.forEach(k=>inputs[k].value=row?val(row,k):'');if(!row)q.value='1';preview();dialog.showModal();inputs.name.focus();}
 function notify(){form.dispatchEvent(new Event('change',{bubbles:true}));render();}
 function commit(){for(const k of keys){if(!inputs[k].reportValidity())return;}if(!inputs.name.value.trim()||!inputs.unit.value.trim()||!kind.value){error.textContent='Jenis, nama dan satuan wajib diisi.';return;}
 let r=editing;if(!r){r=rows().find(x=>!keys.some(k=>val(x,k).trim()));if(!r){if(rows().length>=30){error.textContent='Maksimal 30 proses / jasa.';return;}const before=new Set(rows());oldAdd.click();r=rows().find(x=>!before.has(x));}if(!r){error.textContent='Tidak dapat menambah baris.';return;}}
 const match=field(r,'name')?.name.match(/^processes\[(\d+)\]/);if(!match){error.textContent='Struktur form berbeda.';return;}
 keys.forEach(k=>{let f=field(r,k);if(!f){f=el('input','',null,r.firstElementChild);f.type='hidden';f.name='processes['+match[1]+']['+k+']';}f.value=inputs[k].value.trim();});dialog.close();Object.values(inputs).forEach(x=>x.disabled=true);notify();}
 function render(){const list=rows().filter(r=>keys.some(k=>val(r,k).trim()));counter.textContent=list.length+' Proses / Jasa';noProcess.disabled=list.length>0;if(list.length)noProcess.checked=false;add.disabled=noProcess.checked;stats.replaceChildren();
 const sum=a=>a.filter(priced).reduce((s,r)=>s+amount(r),0);
 [['Proses Internal',list.filter(r=>val(r,'work_type')==='internal')],['Jasa Eksternal',list.filter(r=>val(r,'work_type')==='external')],['Total Biaya Proses / Jasa',list]].forEach((a,i)=>{const c=el('div','sjrp-stat'+(i===2?' sjrp-total':''),null,stats);el('small','',a[0],c);el('strong','',a[1].length&&!a[1].some(priced)?'Belum tersedia':rup(sum(a[1])),c);el('small','',a[1].length+' jenis'+(a[1].some(r=>!priced(r))?' · harga belum lengkap':''),c);});
 table.replaceChildren();function line(values,head){const r=el('div','sjrp-row'+(head?' sjrp-th':''),null,table);r.setAttribute('role','row');values.forEach(t=>{const c=el('div','',t,r);c.setAttribute('role',head?'columnheader':'cell');});return r;}
 line(['Proses / Jasa','Jumlah','Harga satuan','Total','Aksi'],true);
 list.forEach(r=>{const lineEl=line([val(r,'name')||'Belum bernama',val(r,'quantity')+' '+val(r,'unit'),val(r,'unit_price')===''?'—':rup(Number(val(r,'unit_price'))),priced(r)?rup(amount(r)):'—',''],false);el('small','',val(r,'spec'),lineEl.firstChild);el('small','',({internal:'Internal',external:'Eksternal'})[val(r,'work_type')]||'Belum dikategorikan',lineEl.firstChild);const actions=lineEl.lastChild;const edit=btn(actions,'','sjrp-icon',()=>open(r));el('i','bi bi-pencil',null,edit);edit.title='Edit';edit.setAttribute('aria-label','Edit proses');const del=btn(actions,'','sjrp-icon sjrp-delete',()=>{r.remove();notify();});el('i','bi bi-trash',null,del);del.title='Hapus dari draft';del.setAttribute('aria-label','Hapus proses');});
 line(['Total Biaya','','',rup(sum(list)),''],true);const missing=list.filter(r=>!priced(r)).length, unknown=list.filter(r=>!['internal','external'].includes(val(r,'work_type'))).length;note.textContent=(missing?missing+' proses belum memiliki harga lengkap. ':'')+(unknown?unknown+' proses belum dikategorikan; nilainya tetap masuk total jika harga tersedia. ':'')+'Harga merupakan estimasi, belum menjadi HPP yang disetujui.';}
 body.dataset.processWorkspace='1';scroll.style.setProperty('display','none','important');oldAdd.style.setProperty('display','none','important');render();
 });}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();

</script>
<style id="sjr-lead-time-workspace-v2">
/* SJR_LEAD_TIME_WORKSPACE_V2 */
#sjr-unified-production .sjrlt-summary{display:flex;align-items:center;gap:16px;background:#f0f5fc;border:1px solid #dce6f3;border-radius:8px;padding:16px;margin:12px 0 20px;color:#193b68}
#sjr-unified-production .sjrlt-icon{display:grid;place-items:center;width:56px;height:56px;flex:0 0 56px;background:#e2ecfb;border-radius:9px;color:#3874bc;font-size:28px}
#sjr-unified-production .sjrlt-summary small{display:block;color:#647d9d;font-size:12px}#sjr-unified-production .sjrlt-value{display:flex;align-items:baseline;gap:8px;margin:4px 0}#sjr-unified-production .sjrlt-value strong{font-size:28px;line-height:1.2}#sjr-unified-production .sjrlt-value span{font-size:13px;font-weight:600}
#sjr-unified-production .sjrlt-label{display:block;font-weight:650;color:#526b83;font-size:12px;margin-bottom:6px}
#sjr-unified-production .sjrlt-controls,#sjr-unified-production .sjrlt-presets{display:flex;align-items:center;gap:8px;flex-wrap:wrap}#sjr-unified-production .sjrlt-controls .sjrlt-days{width:120px!important;max-width:100%;height:36px;margin:0!important;text-align:center;box-sizing:border-box}#sjr-unified-production .sjrlt-controls>span{color:#526b83;font-size:12px}
#sjr-unified-production .sjrlt-btn{border:1px solid #cbdcf2;background:#fff;color:#2563b6;border-radius:6px;font:inherit;font-size:12px;font-weight:600;min-height:36px;padding:7px 12px;cursor:pointer}#sjr-unified-production .sjrlt-btn:hover:not(:disabled){background:#edf3fc}#sjr-unified-production .sjrlt-btn:disabled{opacity:.45;cursor:default}#sjr-unified-production .sjrlt-btn[aria-pressed="true"]{background:#e4efff;border-color:#abc9f0;color:#245eaa}#sjr-unified-production .sjrlt-presets{margin-top:10px}#sjr-unified-production .sjrlt-note{border-top:1px solid #dce5f2;margin-top:20px;padding-top:16px}#sjr-unified-production .sjrlt-note textarea{width:100%;box-sizing:border-box;resize:vertical}#sjr-unified-production .sjrlt-info{display:flex;align-items:flex-start;gap:8px;color:#64748b;font-size:12px;margin:12px 0 0}#sjr-unified-production .sjrlt-info i{color:#6485ad}
</style>
<script id="sjr-lead-time-workspace-runtime">
(function(){'use strict';function init(){document.querySelectorAll('#sjr-unified-production .sjrlt-panel').forEach(function(panel){if(panel.dataset.sjrltReady)return;const input=panel.querySelector('[name="leadtime_days"]'),value=panel.querySelector('[data-sjrlt-value]');const presets=Array.from(panel.querySelectorAll('[data-sjrlt-preset]')),steps=Array.from(panel.querySelectorAll('[data-sjrlt-step]'));const valid=()=>input.value!==''&&Number.isInteger(Number(input.value))&&Number(input.value)>=1&&Number(input.value)<=3650;function render(){const n=valid()?Number(input.value):null;value.textContent=n===null?'—':String(n);presets.forEach(b=>b.setAttribute('aria-pressed',String(n===Number(b.dataset.sjrltPreset))));steps.forEach(b=>b.disabled=Number(b.dataset.sjrltStep)<0?(n===null||n<=1):n===3650);}function set(n){input.value=String(Math.max(1,Math.min(3650,n)));input.dispatchEvent(new Event('input',{bubbles:true}));input.dispatchEvent(new Event('change',{bubbles:true}));render();}input.addEventListener('input',render);input.addEventListener('change',render);presets.forEach(b=>b.addEventListener('click',()=>set(Number(b.dataset.sjrltPreset))));steps.forEach(b=>b.addEventListener('click',()=>set((valid()?Number(input.value):0)+Number(b.dataset.sjrltStep))));panel.dataset.sjrltReady='1';render();});}if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();})();
</script>

<style id="sjr-notes-workspace-v1">
#sjr-unified-production .sjrn-panel{min-width:0}#sjr-unified-production .sjrn-editor{width:100%;min-height:200px}#sjr-unified-production .sjrn-guide{display:flex;gap:8px;background:#f1f5fc;padding:12px;border-radius:6px;color:#526984;font-size:12px}#sjr-unified-production .sjrn-attachments{border-top:1px solid #dce5f2;margin-top:16px;padding-top:16px}#sjr-unified-production .sjrn-drop{display:flex;flex-direction:column;align-items:center;gap:8px;padding:18px;border:1px dashed #cbdcf2;border-radius:8px;background:#fafbfd;color:#34547e;cursor:pointer;text-align:center}#sjr-unified-production .sjrn-drop>i{font-size:28px;color:#7295c3}#sjr-unified-production .sjrn-drop small{color:#64748b;font-size:11px}#sjr-unified-production .sjrn-drop.sjrn-over{background:#edf3fc;border-color:#3479d6}#sjr-unified-production .sjrn-file{display:flex;align-items:center;gap:8px;padding:10px 0;border-bottom:1px solid #dce5f2}#sjr-unified-production .sjrn-file>div{flex:1;min-width:0;overflow-wrap:anywhere}#sjr-unified-production .sjrn-file small{display:block;color:#64748b}#sjr-unified-production .sjrn-content{overflow-wrap:anywhere}#sjr-unified-production .sjrn-feedback{color:#9a3412}#sjr-unified-production .sjrn-panel .tox-tinymce{border:1px solid #cbdcf2;border-radius:7px}
</style>
<?php if (config('sjr_notes.tinymce_license') && is_file(public_path('vendor/tinymce/tinymce.min.js'))): ?>
<script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>
<?php endif; ?>
<script id="sjr-notes-workspace-runtime" data-license="{{ config('sjr_notes.tinymce_license') }}">
(function(){'use strict';
const license=document.currentScript.dataset.license;
function init(){document.querySelectorAll('#sjr-unified-production .sjrn-panel').forEach(panel=>{
 const form=panel.closest('form'),ta=panel.querySelector('.sjrn-editor'),fmt=panel.querySelector('[name="notes_format"]'),status=panel.querySelector('.sjrn-status'),input=panel.querySelector('.sjrn-input'),drop=panel.querySelector('.sjrn-drop'),pending=panel.querySelector('.sjrn-pending'),feedback=panel.querySelector('.sjrn-feedback');
 let editor=null,loading=false,files=[];
 const dirty=()=>ta.dispatchEvent(new Event('input',{bubbles:true}));
 function openEditor(){if(editor||loading||!ta.getClientRects().length)return;if(!window.tinymce||!license){status.textContent='TinyMCE belum dikonfigurasi. Catatan teks biasa tetap dapat disimpan.';return;}loading=true;
 const original=ta.value;
 const html=ta.dataset.html||original.replace(/[&<>]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;'}[c])).replace(/\r?\n/g,'<br>');
 ta.value=html;
 tinymce.init({target:ta,license_key:license,plugins:'lists link autoresize wordcount',toolbar:'undo redo | blocks | bold italic underline | bullist numlist | link removeformat',menubar:false,promotion:false,min_height:240,max_height:520,resize:false,block_formats:'Paragraph=p;Heading=h3',valid_elements:'p,div,br,strong/b,em/i,u,ul,ol,li,h3,blockquote,pre,code,a[href|target|rel],span,s',formats:{underline:{inline:'u'}},automatic_uploads:false,content_style:'body{font-family:system-ui,sans-serif;font-size:14px;color:#193251}',setup(ed){ed.on('init',()=>{editor=ed;fmt.value='html';status.textContent='TinyMCE · Catatan teknis';ed.save();});ed.on('input change undo redo',()=>{ed.save();dirty();});}}).then(eds=>{loading=false;if(!eds.length){ta.value=original;fmt.value='plain';}}).catch(()=>{loading=false;ta.value=original;fmt.value='plain';status.textContent='Editor gagal dimuat. Gunakan teks biasa.';});}
 form.addEventListener('sjr:v6:tab-activated',e=>{if(e.detail.section===3)requestAnimationFrame(openEditor);});
 form.addEventListener('submit',e=>{if(editor)editor.save();if(loading||ta.value.length>10000){e.preventDefault();feedback.textContent=loading?'Tunggu editor selesai dimuat.':'Catatan maksimal 10.000 karakter termasuk format HTML.';const tab=form.closest('.inline-tech')?.querySelectorAll('.sjr-v6-subtab')[3];if(tab)tab.click();feedback.scrollIntoView({block:'nearest'});}},true);
 function render(){const dt=new DataTransfer();files.forEach(f=>dt.items.add(f));input.files=dt.files;pending.replaceChildren();files.forEach((f,i)=>{const row=document.createElement('div');row.className='sjrn-file';const info=document.createElement('div');const name=document.createElement('strong');name.textContent=f.name;info.append(name);const size=document.createElement('small');size.textContent=(f.size/1048576).toFixed(2)+' MB · Belum disimpan';info.append(size);const b=document.createElement('button');b.type='button';b.className='action-icon';b.title='Hapus lampiran';b.setAttribute('aria-label','Hapus lampiran');b.innerHTML='<i class="bi bi-trash" aria-hidden="true"></i>';b.onclick=()=>{files.splice(i,1);render();dirty();};row.append(info,b);pending.append(row);});}
 function add(list){feedback.textContent='';const next=[...files];for(const f of list){if(!/\.(pdf|jpe?g|png|webp|docx?|xlsx?)$/i.test(f.name)||f.size>20*1048576){feedback.textContent='Jenis file tidak didukung atau ukuran melebihi 20 MB.';continue;}if(!next.some(x=>x.name===f.name&&x.size===f.size&&x.lastModified===f.lastModified))next.push(f);}if(panel.querySelectorAll('.sjrn-existing .sjrn-file').length+next.length>5||next.reduce((n,f)=>n+f.size,0)>50*1048576){feedback.textContent='Maksimal 5 file dan total 50 MB.';}else files=next;render();dirty();}
 input.addEventListener('change',()=>add(Array.from(input.files)));drop.addEventListener('click',e=>{if(e.target!==input)input.click();});['dragover','dragenter'].forEach(n=>drop.addEventListener(n,e=>{e.preventDefault();drop.classList.add('sjrn-over');}));['dragleave','drop'].forEach(n=>drop.addEventListener(n,e=>{e.preventDefault();drop.classList.remove('sjrn-over');}));drop.addEventListener('drop',e=>add(Array.from(e.dataTransfer.files)));
 panel.querySelectorAll('.sjrn-remove').forEach(b=>b.addEventListener('click',()=>{const x=document.createElement('input');x.type='hidden';x.name='notes_remove[]';x.value=b.dataset.noteId;panel.querySelector('.sjrn-removed').append(x);b.closest('.sjrn-file').remove();dirty();feedback.textContent='Lampiran dilepas setelah Simpan Draft Item.';}));
 requestAnimationFrame(openEditor);
 });}if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();})();
</script>
<style id="sjr-soft-accent-tabs-v1">
#sjr-unified-production .sjr-v6-unified-workspace .inline-tech-head > .sjr-v6-subtabs {
 display:grid!important; grid-template-columns:repeat(4,minmax(0,1fr)); gap:8px!important;
 padding:4px 0 2px!important; margin:4px 0 0!important; align-items:stretch!important;
}
#sjr-unified-production .sjr-v6-unified-workspace .inline-tech-head .sjr-v6-subtabs > .sjr-v6-subtab {
 position:relative; width:100%!important; min-width:0; min-height:44px!important;
 padding:10px 8px 13px!important; gap:7px!important; font-size:13px!important;
 font-weight:600!important; line-height:1.3!important; white-space:normal!important;
 border:1px solid #e1e8f2!important; border-radius:8px!important;
 background:#fff!important; color:#526984!important; box-shadow:none!important;
 overflow:hidden; transition:background-color .15s,border-color .15s,color .15s;
}
#sjr-unified-production .sjr-v6-unified-workspace .inline-tech-head .sjr-v6-subtabs > .sjr-v6-subtab .sjr-v6-subtab-icon {font-size:17px!important; opacity:1!important; flex-shrink:0;}
#sjr-unified-production .sjr-v6-unified-workspace .inline-tech-head .sjr-v6-subtabs > .sjr-v6-subtab:hover {background:#f5f8fc!important; border-color:#cbdcf2!important;}
#sjr-unified-production .sjr-v6-unified-workspace .inline-tech-head .sjr-v6-subtabs > .sjr-v6-subtab[aria-selected="true"] {background:#eaf1fc!important; border-color:#b8cfee!important; color:#245eaa!important;}
#sjr-unified-production .sjr-v6-unified-workspace .inline-tech-head .sjr-v6-subtabs > .sjr-v6-subtab[aria-selected="true"]::after {content:""; position:absolute; bottom:0; left:0; right:0; height:3px; background:#3479d6;}
#sjr-unified-production .sjr-v6-unified-workspace .inline-tech-head .sjr-v6-subtabs > .sjr-v6-subtab:focus-visible {outline:2px solid #2563eb!important; outline-offset:2px!important;}
@media(max-width:650px){#sjr-unified-production .sjr-v6-unified-workspace .inline-tech-head > .sjr-v6-subtabs {grid-template-columns:repeat(2,minmax(0,1fr));}}
@media(prefers-reduced-motion:reduce){#sjr-unified-production .sjr-v6-unified-workspace .inline-tech-head .sjr-v6-subtabs > .sjr-v6-subtab {transition:none;}}
</style>
<style id="sjr-production-procurement-v1">
#sjr-unified-production .ph-summary .ph-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;margin:12px 0}#sjr-unified-production .ph-metric{background:#f1f5fb;border:1px solid #dce5f2;border-radius:7px;padding:12px;min-width:0;display:flex;flex-direction:column;gap:5px}#sjr-unified-production .ph-metric strong{font-size:19px;color:#193b68;overflow-wrap:anywhere}#sjr-unified-production .ph-metric small{font-size:11px;color:#64748b}#sjr-unified-production .ph-metric.ph-green{background:#eef6f1;border-color:#d9e8df;color:#285c40}#sjr-unified-production .ph-metric.ph-amber{background:#faf5ec;border-color:#eee1c9;color:#98651e}#sjr-unified-production .ph-progress-label{display:flex;justify-content:space-between;margin:12px 0 6px;font-size:12px}#sjr-unified-production .ph-progress{height:7px;background:#e5ebf3;border-radius:5px;overflow:hidden;margin-bottom:14px}#sjr-unified-production .ph-progress div{background:#79ad91;height:100%}#sjr-unified-production .ph-table{overflow-x:auto;border:1px solid #dce5f2;border-radius:7px;margin:10px 0}#sjr-unified-production .ph-table table{display:table!important;width:100%;border-collapse:collapse;font-size:11px}#sjr-unified-production .ph-table th,#sjr-unified-production .ph-table td{padding:9px 7px;border-bottom:1px solid #e2e9f3;text-align:left;vertical-align:middle;white-space:normal}#sjr-unified-production .ph-table thead{display:table-header-group!important}#sjr-unified-production .ph-table tbody{display:table-row-group!important}#sjr-unified-production .ph-table tr{display:table-row!important}#sjr-unified-production .ph-table th,#sjr-unified-production .ph-table td{display:table-cell!important}#sjr-unified-production .ph-table td::before{content:none!important}#sjr-unified-production .ph-table th{background:#edf3fb;color:#34547e}#sjr-unified-production .ph-table .ph-center{text-align:center}#sjr-unified-production .ph-item-link{border:0;background:none;padding:0;text-align:left;color:#245eaa;cursor:pointer;font:inherit}#sjr-unified-production .ph-ok{color:#428564}#sjr-unified-production .ph-warn{color:#98651e}#sjr-unified-production .ph-active{color:#2868d5}#sjr-unified-production .ph-muted{color:#a9b7ca}#sjr-unified-production .ph-stage{display:flex;gap:12px;align-items:flex-start;margin:14px 0;font-size:12px}#sjr-unified-production .ph-stage i{font-size:17px}#sjr-unified-production .ph-stage small{display:block;color:#64748b;margin-top:4px}#ph-send{margin-top:14px}#ph-send .ph-confirm{display:flex;gap:8px;align-items:flex-start;margin:14px 0}#ph-send button{width:100%}#ph-send button:disabled{opacity:.5;cursor:not-allowed}#ph-dialog{width:min(460px,calc(100vw - 32px));max-height:90vh;overflow:auto;border:1px solid #dbe5f1;border-radius:16px;padding:24px;color:#193251;background:white;box-shadow:0 24px 80px #10233d40;margin:auto}#ph-dialog::backdrop{background:rgba(15,28,48,.48);backdrop-filter:blur(2px)}#ph-dialog .ph-dialog-icon{display:grid;place-items:center;width:48px;height:48px;border-radius:12px;background:#e8f1ff;color:#206bdb;font-size:23px;margin-bottom:16px}#ph-dialog .ph-dialog-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:18px}#ph-dialog h2{font-size:20px}#sjr-v6-tabs{overflow-x:auto!important;flex-wrap:nowrap!important}#sjr-v6-tabs .sjr-v6-tab{flex-shrink:0} @media(max-width:700px){#sjr-unified-production .ph-summary .ph-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
</style>
<script id="sjr-production-procurement-js-v1">
(function(){function init(){document.querySelectorAll('[data-ph-item]').forEach(b=>b.addEventListener('click',()=>{const tab=Array.from(document.querySelectorAll('#sjr-v6-tabs [data-sjr-v6-item]')).find(t=>t.dataset.sjrV6Item===b.dataset.phItem);if(tab){tab.click();tab.closest('.sjr-pnav-shell').scrollIntoView({block:'start',behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'instant':'smooth'});}}));const form=document.getElementById('ph-send');if(!form)return;const check=form.elements.confirm,button=form.querySelector('button[type=submit]'),hint=document.getElementById('ph-send-hint'),dialog=document.getElementById('ph-dialog');const drafts=Array.from(document.querySelectorAll('form[data-tech-form]'));const signature=f=>JSON.stringify(Array.from(new FormData(f)).filter(([k])=>k!=='notes_format'&&k!=='instructions').map(([k,v])=>[k,v instanceof File?[v.name,v.size,v.name?v.lastModified:0]:v]));const baseline=new Map(drafts.map(f=>[f,signature(f)]));const dirty=()=>drafts.some(f=>{const mark=f.querySelector('.sjr-v6-dirty');return (mark&&!mark.hidden)||signature(f)!==baseline.get(f);});const valid=()=>!check.disabled&&check.checked&&!dirty();function update(){const changed=dirty();button.disabled=!valid();hint.textContent=changed?'Simpan semua perubahan draft sebelum pengiriman.':'Seluruh item akan dikunci secara bersamaan.';}
form.addEventListener('input',update);form.addEventListener('change',update);document.addEventListener('input',()=>queueMicrotask(update));document.addEventListener('change',()=>queueMicrotask(update));document.addEventListener('click',()=>queueMicrotask(update));let approved=false;form.addEventListener('submit',e=>{if(!valid()){e.preventDefault();update();return;}if(!approved){e.preventDefault();dialog.showModal();document.getElementById('ph-cancel').focus();}});document.getElementById('ph-cancel').onclick=()=>dialog.close();document.getElementById('ph-confirm-send').onclick=()=>{dialog.close();if(!valid()){update();return;}approved=true;form.requestSubmit();approved=false;};update();}if(document.readyState==='complete')init();else window.addEventListener('load',init,{once:true});})();
</script>

<style>
/* SJR_COLLAPSIBLE_PROJECT_BRIEF_V1 */
.sjr-cpb-heading{display:flex!important;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
.sjr-cpb-toggle{display:inline-flex;align-items:center;gap:6px;border:0!important;background:transparent!important;box-shadow:none!important;color:#2868c5!important;font:inherit;font-size:12px!important;font-weight:500!important;padding:5px 0!important;cursor:pointer;white-space:nowrap}
.sjr-cpb-toggle:hover{color:#174b98!important}.sjr-cpb-toggle:focus-visible{outline:2px solid #8ab4f8;outline-offset:3px;border-radius:4px}
.sjr-cpb-body{position:relative;overflow:hidden;transition:max-height 250ms ease}
.sjr-cpb-body.sjr-cpb-closed{max-height:104px!important;mask-image:linear-gradient(to bottom,#000 70%,transparent 100%)}
.sjr-cpb-toggle[hidden]{display:none!important}
@media(prefers-reduced-motion:reduce){.sjr-cpb-body{transition:none}}

/* SJR_TECH_MINIMAL_UNDERLINE_V1 */
#sjr-unified-production .sjr-v6-unified-workspace .inline-tech .sjr-v6-subtabs.sjr-v6-subtabs {
  display:grid!important; grid-template-columns:repeat(4,minmax(0,1fr))!important;
  width:100%!important; flex:0 0 100%!important; gap:0!important;
  align-items:stretch!important; padding:0!important; margin:8px 0 0!important;
  background:transparent!important; border:0!important; border-bottom:1px solid #e1e8f2!important;
  border-radius:0!important; box-shadow:none!important; overflow:visible!important;
}
#sjr-unified-production .sjr-v6-unified-workspace .inline-tech .sjr-v6-subtabs.sjr-v6-subtabs > .sjr-v6-subtab {
  position:relative!important; display:flex!important; align-items:center!important; justify-content:center!important;
  width:100%!important; min-width:0!important; min-height:44px!important;
  padding:10px 4px 12px!important; margin:0!important; gap:7px!important;
  border:0!important; border-bottom:3px solid transparent!important; border-radius:0!important;
  box-shadow:none!important; background:transparent!important; color:#526984!important;
  font-size:13px!important; font-weight:500!important; line-height:1.35!important; white-space:normal!important;
  transition:color .18s ease,border-color .18s ease!important;
}
#sjr-unified-production .sjr-v6-unified-workspace .inline-tech .sjr-v6-subtabs.sjr-v6-subtabs > .sjr-v6-subtab:hover {color:#245eaa!important;background:transparent!important;}
#sjr-unified-production .sjr-v6-unified-workspace .inline-tech .sjr-v6-subtabs.sjr-v6-subtabs > .sjr-v6-subtab[aria-selected="true"] {
  background:transparent!important; color:#2563c5!important; border-color:#3479d6!important;
  font-weight:650!important; box-shadow:none!important;
}
#sjr-unified-production .sjr-v6-unified-workspace .inline-tech .sjr-v6-subtabs.sjr-v6-subtabs > .sjr-v6-subtab[aria-selected="true"]::after {content:none!important;display:none!important;}
#sjr-unified-production .sjr-v6-unified-workspace .inline-tech .sjr-v6-subtabs.sjr-v6-subtabs > .sjr-v6-subtab .sjr-v6-subtab-icon {font-size:16px!important;opacity:1!important;flex-shrink:0;}
#sjr-unified-production .sjr-v6-unified-workspace .inline-tech .sjr-v6-subtabs.sjr-v6-subtabs > .sjr-v6-subtab:focus-visible {outline:2px solid #2563eb!important;outline-offset:-3px!important;}
@media(max-width:520px){
 #sjr-unified-production .sjr-v6-unified-workspace .inline-tech .sjr-v6-subtabs.sjr-v6-subtabs > .sjr-v6-subtab {flex-direction:column!important;gap:5px!important;font-size:11px!important;padding:9px 2px!important;}
}
@media(prefers-reduced-motion:reduce){#sjr-unified-production .sjr-v6-unified-workspace .inline-tech .sjr-v6-subtabs.sjr-v6-subtabs > .sjr-v6-subtab {transition:none!important;}}


/* SJR_COMPACT_PRODUCTION_WORKSPACE_V1 */
.item-card details.sjr-compact-group{display:block;margin:8px 0;border:1px solid #dbe5f2;border-radius:8px;background:#fff;min-width:0;overflow:visible}
.item-card details.sjr-compact-group>summary.sjr-compact-head{display:flex!important;align-items:center!important;gap:10px!important;list-style:none!important;padding:10px 12px!important;min-height:46px;background:#f3f6fb!important;border:0!important;border-radius:7px!important;color:#203b61!important;cursor:pointer;box-shadow:none!important;text-align:left!important}
.item-card details.sjr-compact-group>summary::-webkit-details-marker{display:none}
.sjr-compact-head:after{content:'⌄';margin-left:auto;color:#41658f;font-size:17px;flex-shrink:0}
.sjr-compact-group[open]>summary.sjr-compact-head:after{content:'⌃'}
.sjr-compact-group[open]>summary.sjr-compact-head{border-radius:7px 7px 0 0!important;border-bottom:1px solid #dbe5f2!important}
.sjr-compact-head:focus-visible{outline:2px solid #3479d6;outline-offset:2px}
.sjr-compact-head .sjr-compact-copy{display:block;flex:1;min-width:0}
.sjr-compact-head .sjr-compact-copy b{display:block;font-size:12px;font-weight:700;line-height:1.45}
.sjr-compact-head .sjr-compact-meta{display:block;color:#597391;font-size:11px;font-weight:400;line-height:1.5;overflow-wrap:anywhere}
.sjr-compact-head .sjr-compact-icon{width:24px;flex:0 0 24px;text-align:center;font-size:17px;color:#416b9b}
.sjr-compact-content{padding:10px 12px;min-width:0;max-width:100%}
.sjr-compact-reference{grid-column:1/-1}
.sjr-compact-reference .mm05-reference-panel{margin:0!important}
.sjr-compact-reference:not([open]) .mm05-reference-panel{display:none!important}
.sjr-compact-reference:has(.mm05-reference-panel[style*="display: none"]),.sjr-is-new-request .sjr-compact-reference,.mm05-awaiting-selection .sjr-compact-reference{display:none!important}
.mm05-awaiting-selection .sjr-compact-sizes{display:none!important}
.sjr-compact-sizes .v6-sizes{margin:0!important}
.sjr-compact-preview .sjr-hp-image{max-height:200px!important}
.sjr-compact-preview .sjr-hp-image img{max-height:200px!important;object-fit:contain!important}
.sjr-compact-calc .sjr-sheet-summary,.sjr-compact-calc .sjr-manual-nesting,.sjr-compact-calc .mm05-bar-plan{margin:0!important}
.item-card .mm05-calculation:has(.sjr-compact-calc){background:transparent!important;border:0!important;padding:0!important;margin:8px 0!important}
/* sjr-compact-preview-animation-v1 */
.sjr-compact-preview.sjr-preview-moving { overflow-anchor: none; box-sizing: border-box; }
html:has(.sjr-compact-preview.sjr-preview-moving) { overflow-anchor: none; }
</style>
<script>
(function(){
 const selector='.sjr-v541-brief-body, #sjr-unified-production .brief';
 const entries=new Map(); let serial=0, queued=false;
 function attach(body){
  if(entries.has(body))return;
  const heading=body.previousElementSibling;
  if(!heading || heading.tagName!=='H3' || heading.textContent.trim()!=='Detail Brief / Spesifikasi Umum')return;
  const btn=document.createElement('button');btn.type='button';btn.className='sjr-cpb-toggle';btn.hidden=true;
  if(!body.id){do{serial++;}while(document.getElementById('sjr-cpb-body-'+serial));body.id='sjr-cpb-body-'+serial;}
  btn.setAttribute('aria-controls',body.id);heading.classList.add('sjr-cpb-heading');heading.append(btn);
  const entry={body,btn,open:false,long:false};entries.set(body,entry);body.classList.add('sjr-cpb-body');
  btn.addEventListener('click',()=>{entry.open=!entry.open;paint(entry);});
  measure(entry);
 }
 function paint(e){
  const collapsed=e.long&&!e.open;
  e.btn.hidden=!e.long;e.btn.setAttribute('aria-expanded',String(!collapsed));
  const label=collapsed?'Lihat Detail Brief':'Sembunyikan';
  if(e.btn.dataset.label!==label){e.btn.dataset.label=label;e.btn.replaceChildren(document.createTextNode(label+' '));const icon=document.createElement('i');icon.className='bi bi-chevron-'+(collapsed?'down':'up');icon.setAttribute('aria-hidden','true');e.btn.append(icon);}
  e.body.classList.toggle('sjr-cpb-closed',collapsed);e.body.inert=collapsed;
  e.body.style.maxHeight=e.long?(collapsed?'104px':(e.body.scrollHeight+2)+'px'):'none';
 }
 function measure(e){if(!e.body.getClientRects().length)return;e.long=e.body.scrollHeight>156;paint(e);}
 function scan(){queued=false;for(const [body,e] of entries){if(!body.isConnected)entries.delete(body);else measure(e);}document.querySelectorAll(selector).forEach(attach);}
 function schedule(){if(!queued){queued=true;requestAnimationFrame(scan);}}
 function start(){scan();new MutationObserver(records=>{if(records.some(r=>!r.target.closest||!r.target.closest('.sjr-cpb-toggle')))schedule();}).observe(document.body,{childList:true,subtree:true});window.addEventListener('resize',schedule);document.addEventListener('load',schedule,true);if(document.fonts)document.fonts.ready.then(schedule);}
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',start,{once:true});else start();
})();
</script>
<script id="sjr-draft-stay-v1">
(function(){'use strict';
 const key='sjr:draft:stay:v1';
 const locationKey=()=>location.pathname+location.search;
 const tabs=()=>Array.from(document.querySelectorAll('#sjr-v6-tabs [data-sjr-v6-item]'));
 const cards=()=>Array.from(document.querySelectorAll('details.item-card'));
 function indexOfSelected(nodes){return nodes.findIndex(b=>b.getAttribute('aria-selected')==='true');}
 function list(root,selector){return Array.from(root.querySelectorAll(selector));}
 window.addEventListener('submit',function(e){
  const form=e.target;
  if(!form.matches('form[data-tech-form]')||e.defaultPrevented)return;
  const card=form.closest('details.item-card'), i=cards().indexOf(card), tab=tabs()[i];
  if(!tab)return;
  const origin=new URL(location.href), action=new URL(form.action,location.href);
  const job=action.pathname.split('/').slice(-4,-3)[0];
  // Fixed route choice only; no arbitrary redirect URL is submitted.
  if(origin.pathname.replace(/\/$/,'').endsWith('/dashboard') && origin.searchParams.get('production_job')===decodeURIComponent(job||'')){
   let field=form.querySelector('[name="_sjr_draft_origin"]');
   if(!field){field=document.createElement('input');field.type='hidden';field.name='_sjr_draft_origin';form.append(field);}
   field.value='dashboard';
  }
  const section=indexOfSelected(list(form.closest('.inline-tech'),'.sjr-v6-subtab'));
  const material=indexOfSelected(list(form,'[data-sjr-material-tab]'));
  try{sessionStorage.setItem(key,JSON.stringify({page:locationKey(),item:tab.dataset.sjrV6Item,section,material,x:window.scrollX,y:window.scrollY,at:Date.now()}));}catch(_){}
 });
 function restore(){
  let state;try{state=JSON.parse(sessionStorage.getItem(key)||'null');sessionStorage.removeItem(key);}catch(_){return;}
  if(!state||state.page!==locationKey()||Date.now()-state.at>300000)return;
  const root=document.getElementById('sjr-unified-production');
  if(!root)return;
  const success=root.querySelector('[data-sjr-flash-success]'), error=root.querySelector('.notice-error');
  // A success flash may already have been dismissed by the existing UI.
  const saved=root.dataset.sjrDraftSaved;
  if(!success&&!error&&saved!==String(state.item))return;
  const i=tabs().findIndex(t=>t.dataset.sjrV6Item===String(state.item));
  if(i<0)return;
  tabs()[i].click();
  const form=cards()[i]?.querySelector('form[data-tech-form]');if(!form)return;
  const section=list(form.closest('.inline-tech'),'.sjr-v6-subtab')[state.section];if(section)section.click();
  const materials=list(form,'[data-sjr-material-tab]');
  const material=materials[Math.min(state.material,materials.length-1)];if(material)material.click();
  const foot=form.querySelector('.tech-foot');
  if(foot){const message=document.createElement('span');message.setAttribute('role',error?'alert':'status');message.style.cssText='font-size:12px;color:'+(error?'#a12626':'#187044');message.textContent=error?error.textContent.trim():'Draft berhasil disimpan';foot.prepend(message);}
  // Cancel the tab's smooth scroll and restore the original viewport.
  const scroll=()=>window.scrollTo({left:state.x,top:state.y,behavior:'instant'});
  scroll();requestAnimationFrame(()=>{scroll();requestAnimationFrame(scroll);});
 }
 if(document.readyState==='complete')restore();else window.addEventListener('load',restore,{once:true});
})();
</script>
<script id="sjr-compact-production-runtime">
(function(){
 'use strict';
 function update(row){
  if(!row)return;
  var panel=row.querySelector('.mm05-reference-panel'),ref=row.querySelector('.sjr-compact-reference .sjr-compact-meta');
  if(panel&&ref){
   var wanted=['Material / Varian','Ukuran lembar master','Ukuran','Ketebalan','Warna','Harga referensi'];var parts=[];
   panel.querySelectorAll('strong').forEach(function(s){var prev=s.previousElementSibling;if(prev&&wanted.includes(prev.textContent.trim()))parts.push(s.textContent.trim());});
   ref.textContent=parts.length?parts.join(' · '):(row.querySelector('.mm05-selected-label')?.value||'Lihat spesifikasi master');
   if(panel.querySelector('[style*="#a02b23"]'))row.querySelector('.sjr-compact-reference').open=true;
  }
  var sizes=row.querySelector('.sjr-compact-sizes .sjr-compact-meta');
  if(sizes){var rows=Array.from(row.querySelectorAll('.v6-size-row'));var filled=rows.filter(function(r){return Number(r.querySelector('.v6-qty')?.value)>0&&Number(r.querySelector('.v6-length')?.value)>0;});var qty=filled.reduce(function(n,r){return n+Number(r.querySelector('.v6-qty').value);},0);sizes.textContent=filled.length?filled.length+' ukuran · '+qty+' potongan':'Isi dimensi, jumlah dan kebutuhan material';}
 }
 function init(){
  document.querySelectorAll('.dynamic-material-row').forEach(update);
  // Store only accordion UI state for the submitted item, not form values.
  var storageKey='sjr:compact:open:v1';
  function groupKey(d){var row=d.closest('.dynamic-material-row');if(!row)return 'preview';var field=row.querySelector('[data-material-category]');var kind=d.dataset.compactKey||(d.classList.contains('sjr-compact-reference')?'reference':'sizes');return (field?field.name:'')+':'+kind;}
  window.addEventListener('submit',function(e){var form=e.target;if(!form.matches('form[data-tech-form]')||e.defaultPrevented)return;var card=form.closest('details.item-card');if(!card)return;try{sessionStorage.setItem(storageKey,JSON.stringify({page:location.pathname+location.search,item:card.id,at:Date.now(),groups:Array.from(card.querySelectorAll('details.sjr-compact-group')).map(function(d){return [groupKey(d),d.open];})}));}catch(_){}},true);
  function restore(){var state;try{state=JSON.parse(sessionStorage.getItem(storageKey)||'null');sessionStorage.removeItem(storageKey);}catch(_){return;}if(!state||state.page!==location.pathname+location.search||Date.now()-state.at>300000)return;var card=document.getElementById(state.item);if(!card)return;var groups=new Map(state.groups);card.querySelectorAll('details.sjr-compact-group').forEach(function(d){var key=groupKey(d);if(groups.has(key))d.open=groups.get(key);});}
  if(document.readyState==='complete')restore();else window.addEventListener('load',restore,{capture:true,once:true});
  document.addEventListener('input',function(e){update(e.target.closest('.dynamic-material-row'));});
  document.addEventListener('change',function(e){requestAnimationFrame(function(){update(e.target.closest('.dynamic-material-row'));});});
  document.addEventListener('invalid',function(e){var p=e.target.closest('details.sjr-compact-group');while(p){p.open=true;p=p.parentElement.closest('details.sjr-compact-group');}},true);
  var pending=new Set(),scheduled=false;
  var observer=new MutationObserver(function(records){records.forEach(function(r){var el=r.target.nodeType===1?r.target:r.target.parentElement;if(!el||el.closest('.sjr-compact-head'))return;var row=el.closest('.dynamic-material-row');if(row)pending.add(row);});if(pending.size&&!scheduled){scheduled=true;requestAnimationFrame(function(){scheduled=false;pending.forEach(update);pending.clear();});}});
  document.querySelectorAll('tbody[data-rows="materials"]').forEach(function(el){observer.observe(el,{childList:true,subtree:true,characterData:true});});
 }
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();
</script>
<script id="sjr-compact-preview-animation-v1">
(function(){
  const running=new WeakMap();
  document.addEventListener('click',function(e){
    const head=e.target.closest('details.sjr-compact-group > summary.sjr-compact-head');
    if(!head || e.defaultPrevented || e.target.closest('a,button,input,select,textarea'))return;
    const panel=head.parentElement;
    if(panel.classList.contains('sjr-compact-calc') && window.CSS &&
       CSS.supports('selector(details::details-content)') &&
       CSS.supports('interpolate-size','allow-keywords') &&
       CSS.supports('transition-behavior','allow-discrete'))return;
    if(!panel.animate || matchMedia('(prefers-reduced-motion: reduce)').matches)return;
    e.preventDefault();
    const previous=running.get(panel);
    const opening=previous ? !previous.opening : !panel.open;
    const start=panel.getBoundingClientRect().height;
    if(previous)previous.animation.cancel();
    panel.style.height='auto';
    panel.style.overflow='hidden';
    panel.open=true;
    let end=panel.getBoundingClientRect().height;
    if(!opening){
      panel.open=false;
      end=panel.getBoundingClientRect().height;
      panel.open=true;
    }
    panel.style.height=start+'px';
    panel.classList.add('sjr-preview-moving');
    const animation=panel.animate([{height:start+'px'},{height:end+'px'}],{
      duration:280,easing:'cubic-bezier(.22,.61,.36,1)',fill:'both'
    });
    const state={animation,opening};running.set(panel,state);
    animation.onfinish=function(){
      if(running.get(panel)!==state)return;
      panel.open=opening;
      panel.style.removeProperty('height');
      panel.style.removeProperty('overflow');
      panel.classList.remove('sjr-preview-moving');
      running.delete(panel);
      animation.cancel();
    };
  },true);
})();
</script>
<style id="sjr-project-card-collapse-v1-css">
#sjr-unified-production .sjr-pc-heading{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
#sjr-unified-production .sjr-pc-toggle{margin-left:auto;display:inline-flex;align-items:center;gap:6px;cursor:pointer;border:0;background:transparent;color:#2868c5;font:inherit;font-size:12px;padding:5px 0;box-shadow:none}
#sjr-unified-production .sjr-pc-toggle:focus-visible{outline:2px solid #8ab4f8;outline-offset:3px;border-radius:4px}
.sjr-pc-toggle i{transition:transform 280ms cubic-bezier(.22,.61,.36,1)}
.sjr-pc-toggle[aria-expanded="true"] i{transform:rotate(180deg)}
.sjr-pc-body{display:grid;grid-template-rows:0fr;transition:grid-template-rows 280ms cubic-bezier(.22,.61,.36,1),opacity 280ms;opacity:0}
.sjr-pc-body.sjr-pc-open{grid-template-rows:1fr;opacity:1}
.sjr-pc-inner{min-height:0;overflow:hidden}
.sjr-pc-inner.sjr-pc-visible{overflow:visible}
#sjr-unified-production .sjr-cpb-body{transition:max-height 280ms cubic-bezier(.22,.61,.36,1)}
html:has(.sjr-pc-moving){overflow-anchor:none}
@media(prefers-reduced-motion:reduce){.sjr-pc-body,.sjr-pc-toggle i,#sjr-unified-production .sjr-cpb-body{transition:none!important}}
</style>
<script id="sjr-project-card-collapse-v1">
(function(){
'use strict';
function init(){
 const root=document.getElementById('sjr-unified-production');if(!root)return;
 const specs=[['Kesiapan Persiapan Teknis','readiness'],['Ringkasan Estimasi Biaya Project','cost']];
 const key='sjr:project-cards:v1:'+location.pathname+location.search;
 let saved={};try{saved=JSON.parse(sessionStorage.getItem(key)||'{}')||{};}catch(_){}
 const reduced=()=>matchMedia('(prefers-reduced-motion: reduce)').matches;
 for(const [title,kind] of specs){
  const section=Array.from(root.querySelectorAll('section.ph-summary')).find(s=>s.querySelector('.section-title h2')?.textContent.trim()===title);
  if(!section||section.dataset.sjrPc)continue;
  const head=section.querySelector('.section-title'), table=section.querySelector('.ph-table'), grid=section.querySelector('.ph-grid');
  if(!head||!table||!grid)continue;
  const nodes=Array.from(section.children);let move;
  if(kind==='readiness')move=nodes.slice(nodes.indexOf(table));
  else{
   const total=Array.from(grid.children).find(n=>n.querySelector('small')?.textContent.trim()==='Total Estimasi Biaya Teknis');
   if(!total)continue;
   const summary=document.createElement('div');summary.className='ph-grid';summary.style.gridTemplateColumns='minmax(0,1fr)';
   section.insertBefore(summary,table);summary.appendChild(total);
   // Preserve the original subtotal and missing-data indicator, not a duplicate.
   move=nodes.filter(n=>n!==head&&n!==null);
  }
  section.dataset.sjrPc=kind;head.classList.add('sjr-pc-heading');
  const button=document.createElement('button');button.type='button';button.className='sjr-pc-toggle';
  const label=document.createElement('span'),icon=document.createElement('i');icon.className='bi bi-chevron-down';icon.setAttribute('aria-hidden','true');button.append(label,icon);head.append(button);
  const body=document.createElement('div');body.className='sjr-pc-body';body.id='sjr-pc-'+kind;
  const inner=document.createElement('div');inner.className='sjr-pc-inner';body.append(inner);section.append(body);move.forEach(n=>inner.append(n));
  button.setAttribute('aria-controls',body.id);let open=saved[kind]===true,timer;
  function paint(animate){
   clearTimeout(timer);inner.classList.remove('sjr-pc-visible');
   button.setAttribute('aria-expanded',String(open));label.textContent=open?'Sembunyikan':'Lihat Detail';
   if(!open&&body.contains(document.activeElement))button.focus({preventScroll:true});
   body.inert=!open;body.setAttribute('aria-hidden',String(!open));
   if(animate&&!reduced())section.classList.add('sjr-pc-moving');
   body.classList.toggle('sjr-pc-open',open);
   const finish=()=>{section.classList.remove('sjr-pc-moving');inner.classList.toggle('sjr-pc-visible',open);};
   if(animate&&!reduced())timer=setTimeout(finish,300);else finish();
  }
  paint(false);button.addEventListener('click',()=>{open=!open;saved[kind]=open;try{sessionStorage.setItem(key,JSON.stringify(saved));}catch(_){}paint(true);});
 }
 // Brief keeps its original preview, content and toggle; just stabilize anchoring during animation.
 root.addEventListener('click',e=>{const b=e.target.closest('.sjr-cpb-toggle');if(!b||reduced())return;const s=b.closest('section');if(!s)return;clearTimeout(s._sjrPcTimer);s.classList.add('sjr-pc-moving');s._sjrPcTimer=setTimeout(()=>s.classList.remove('sjr-pc-moving'),300);},true);
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init,{once:true});else init();
})();
</script>
<style id="sjr-static-item-header-v1-css">
.sjr-v6-ready details.item-card > summary.sjr-static-item-header {cursor:default!important;outline:none!important;box-shadow:none!important;list-style:none!important;pointer-events:none!important}
.sjr-v6-ready details.item-card > summary.sjr-static-item-header::-webkit-details-marker {display:none!important}
.sjr-v6-ready details.item-card > summary.sjr-static-item-header::marker {content:''}
.sjr-v6-ready details.item-card > summary.sjr-static-item-header .item-right > small {display:none!important}
.sjr-v6-ready details.item-card > summary.sjr-static-item-header::after {display:none!important}
</style>
<style id="sjr-material-accordion-polish-v1">
/* Remove the redundant divider between size and cost groups. */
#sjr-unified-production .inline-tech .dynamic-material-row .mm05-calculation,
.item-card .dynamic-material-row .mm05-calculation:has(.sjr-compact-calc) {
 border:0!important; border-top:0!important; padding:0!important; margin:8px 0!important;
}
/* Preserve name input for submission and explicit new-material requests. */
.item-card .dynamic-material-row:not(.sjr-is-new-request) .mm05-legacy-name {display:none!important;}
.sjr-compact-group.sjr-preview-moving {overflow-anchor:none;box-sizing:border-box;}
html:has(.sjr-compact-group.sjr-preview-moving) {overflow-anchor:none;}
</style>
<style id="sjr-material-accordion-polish-v2">
/* One 8px gutter between material disclosure cards, including nested calculation cards. */
.item-card .dynamic-material-row .dynamic-material-grid:has(> .sjr-compact-reference),
#sjr-unified-production .inline-tech .dynamic-material-row .dynamic-material-grid:has(> .sjr-compact-reference) {
  margin-bottom:8px!important;
}
.item-card .dynamic-material-row details.sjr-compact-reference,
.item-card .dynamic-material-row details.sjr-compact-sizes,
.item-card .dynamic-material-row .mm05-calculation > details.sjr-compact-calc {
  margin:0!important;
}
.item-card .dynamic-material-row .mm05-calculation:has(> .sjr-compact-calc),
#sjr-unified-production .inline-tech .dynamic-material-row .mm05-calculation:has(> .sjr-compact-calc) {
  margin:8px 0 0!important; padding:0!important; border:0!important;
}
.item-card .dynamic-material-row .mm05-calculation > details.sjr-compact-calc ~ details.sjr-compact-calc {
  margin-top:8px!important;
}
/* Browser-native disclosure transitions survive dynamic calculator rendering. */
@supports selector(details::details-content) and (interpolate-size: allow-keywords) and (transition-behavior: allow-discrete) {
  .item-card details.sjr-compact-calc { interpolate-size:allow-keywords; overflow-anchor:none; }
  .item-card details.sjr-compact-calc::details-content {
    block-size:0; opacity:0; overflow:clip;
    transition:block-size 280ms cubic-bezier(.22,.61,.36,1), opacity 280ms ease, content-visibility 280ms allow-discrete;
  }
  .item-card details.sjr-compact-calc[open]::details-content { block-size:auto; opacity:1; }
  @media (prefers-reduced-motion: reduce) {
    .item-card details.sjr-compact-calc::details-content { transition:none; }
  }
}
</style>


<script id="sjr-static-item-header-v1">
(function(){
'use strict';
const selector='details.item-card > summary.sjr-static-item-header';
function init(){
 document.querySelectorAll(selector).forEach(function(head){
  if(!head.closest('.sjr-v6-ready'))return;
  head.tabIndex=-1;
  head.setAttribute('role','heading');head.setAttribute('aria-level','3');
 });
}
function stop(e){
 const head=e.target.closest(selector);
 if(!head || !head.closest('.sjr-v6-ready'))return;
 if(e.type==='keydown' && e.key!=='Enter' && e.key!==' ')return;
 e.preventDefault();e.stopPropagation();
}
document.addEventListener('click',stop,true);
document.addEventListener('keydown',stop,true);
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
window.addEventListener('load',init,{once:true});
})();
</script>
<script id="sjr-smart-accordion-auto-scroll-v1">
(function(){
'use strict';
const selectors='details.sjr-compact-preview > summary.sjr-compact-head, details.sjr-compact-reference > summary.sjr-compact-head, details.sjr-compact-sizes > summary.sjr-compact-head, details.sjr-compact-calc > summary.sjr-compact-head, .sjr-pc-toggle, .sjr-cpb-toggle';
let timer=0, generation=0;
function cancel(){clearTimeout(timer);generation++;}
function scrollParent(el){
 for(let p=el.parentElement;p&&p!==document.body&&p!==document.documentElement;p=p.parentElement){
  if(/^(auto|scroll|overlay)$/.test(getComputedStyle(p).overflowY)&&p.scrollHeight>p.clientHeight+2)return p;
 }
 return document.scrollingElement||document.documentElement;
}
function center(el){
 if(!el.isConnected||!el.getClientRects().length)return;
 const sc=scrollParent(el), page=sc===document.scrollingElement||sc===document.documentElement||sc===document.body;
 const rect=el.getBoundingClientRect(), origin=page?0:sc.getBoundingClientRect().top+sc.clientTop;
 const h=page?window.innerHeight:sc.clientHeight;
 const top=Math.max(0,Math.min(sc.scrollHeight-sc.clientHeight,sc.scrollTop+rect.top+rect.height/2-origin-h*.2));
 if(Math.abs(top-sc.scrollTop)<4)return;
 const behavior=matchMedia('(prefers-reduced-motion: reduce)').matches?'instant':'smooth';
 if(page)window.scrollTo({top,behavior});else sc.scrollTo({top,behavior});
}
for(const name of ['wheel','touchstart','pointerdown'])document.addEventListener(name,cancel,{capture:true,passive:true});
document.addEventListener('keydown',e=>{if(['ArrowUp','ArrowDown','PageUp','PageDown','Home','End'].includes(e.key))cancel();},true);
document.addEventListener('click',e=>{
 if(!e.isTrusted||!(e.target instanceof Element))return;
 const trigger=e.target.closest(selectors);if(!trigger)return;
 const nested=e.target.closest('a,button,input,select,textarea');if(nested&&nested!==trigger)return;
 cancel();const token=generation;
 // Wait for the existing 280ms disclosure transition, then measure actual geometry.
 timer=setTimeout(()=>{if(token!==generation)return;requestAnimationFrame(()=>{if(token!==generation)return;
  const target=trigger.matches('.sjr-pc-toggle')?trigger.closest('.section-title')||trigger:trigger;
  center(target);
 });},matchMedia('(prefers-reduced-motion: reduce)').matches?0:310);
},true);
})();
</script>





<!-- SJR_READONLY_V2 -->
<style id="sjr-readonly-workspace-v1">
.sjr-readonly-workspace [hidden]{display:none!important}.sjr-readonly-workspace .sjr-ro-tabs{display:flex!important;background:transparent!important;border:0!important;border-bottom:1px solid #dbe5f2!important;padding:0!important;gap:0!important;margin:8px 0 14px!important}.sjr-readonly-workspace .sjr-ro-tabs .sjr-v6-subtab{flex:1;justify-content:center;border:0!important;border-radius:0!important;background:transparent!important;box-shadow:none!important;border-bottom:3px solid transparent!important;padding:10px 4px!important}.sjr-readonly-workspace .sjr-ro-tabs .sjr-v6-subtab[aria-selected=true]{border-bottom-color:#3479d6!important;color:#245eaa!important}.sjr-ro-nav{display:flex;align-items:end;gap:8px;margin:12px 0}.sjr-ro-nav label{flex:1;min-width:0}.sjr-ro-nav select{display:block;width:100%}.sjr-ro-spec{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin:0 0 12px}.sjr-ro-spec dt{font-size:11px;color:#536b8c}.sjr-ro-spec dd{margin:3px 0;font-weight:650;overflow-wrap:anywhere;white-space:pre-wrap}.sjr-ro-drawing{width:100%;height:auto;max-width:760px;display:block;margin:8px 0 16px;background:#f8fafc;border:1px solid #cddbf1;border-radius:8px}.sjr-ro-metrics{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;margin:12px 0}.sjr-ro-metrics>div{background:#f1f5fb;border:1px solid #dce5f2;border-radius:7px;padding:10px}.sjr-ro-metrics small,.sjr-ro-metrics strong{display:block}.sjr-ro-metrics small{color:#536b8c;font-size:11px}.sjr-ro-legend{display:flex;flex-wrap:wrap;gap:10px;margin:8px 0 14px;font-size:11px}.sjr-ro-legend span{display:inline-flex;align-items:center;gap:5px}.sjr-ro-legend i{width:16px;height:9px;border-radius:2px}.sjr-readonly-workspace [data-ro-material]>details{margin:0 0 8px!important}.sjr-ro-bar{display:flex;overflow:hidden;background:#eef2f7;border:1px solid #cad8ec;border-radius:5px;height:32px;margin:4px 0 12px}.sjr-ro-bar span{box-sizing:border-box;flex-shrink:0;overflow:hidden;color:white;font-size:10px;text-align:center;line-height:30px;border-right:1px solid white}
</style>
<script id="sjr-readonly-workspace-runtime-v1">
(function(){'use strict';
const palette=['#347de1','#10a8aa','#7858d8','#dd8c25','#d45b8a','#308b61','#687cbd','#bd6948'];
function init(){document.querySelectorAll('[data-sjr-ro]').forEach(root=>{
const tabs=[...root.querySelectorAll('[data-ro-tab]')],panels=[...root.querySelectorAll('[data-ro-panel]')];
function tab(i){tabs.forEach((b,j)=>{b.setAttribute('aria-selected',String(i===j));b.tabIndex=i===j?0:-1;});panels.forEach((p,j)=>p.hidden=i!==j);}
tabs.forEach((b,i)=>{b.addEventListener('click',()=>tab(i));b.addEventListener('keydown',e=>{if(!['ArrowLeft','ArrowRight','Home','End'].includes(e.key))return;e.preventDefault();const j=e.key==='Home'?0:e.key==='End'?tabs.length-1:(i+(e.key==='ArrowRight'?1:-1)+tabs.length)%tabs.length;tab(j);tabs[j].focus();});});if(tabs.length)tab(0);
const sel=root.querySelector('[data-ro-select]'),materials=[...root.querySelectorAll('[data-ro-material]')],steps=[...root.querySelectorAll('[data-ro-step]')];
if(sel){function select(i){i=Math.max(0,Math.min(materials.length-1,i));sel.selectedIndex=i;materials.forEach((m,j)=>m.hidden=j!==i);root.querySelector('[data-ro-count]').textContent=(i+1)+' dari '+materials.length;steps.forEach(b=>b.disabled=i+Number(b.dataset.roStep)<0||i+Number(b.dataset.roStep)>=materials.length);}sel.addEventListener('change',()=>select(sel.selectedIndex));steps.forEach(b=>b.addEventListener('click',()=>select(sel.selectedIndex+Number(b.dataset.roStep))));select(0);}
root.querySelectorAll('[data-ro-cut]').forEach(host=>{let d;try{d=JSON.parse(host.dataset.cut);}catch(_){return;}const note=document.createElement('p');note.className='muted';host.prepend(note);
const layout=d.layout||{},pieces=Array.isArray(layout.pieces)?layout.pieces:[],w=Number(layout.stock_width),h=Number(layout.stock_height);
if(!d.bar&&w>0&&h>0&&pieces.length){
 const valid=pieces.every(p=>[p.x,p.y,p.w,p.h,p.sheet,p.group].every(v=>v!==null&&v!==''&&Number.isFinite(Number(v)))&&Number(p.w)>0&&Number(p.h)>0&&Number(p.x)>=0&&Number(p.y)>=0&&Number(p.x)+Number(p.w)<=w+1e-6&&Number(p.y)+Number(p.h)<=h+1e-6&&Number.isInteger(Number(p.sheet))&&Number(p.sheet)>=0&&Number.isInteger(Number(p.group))&&Number(p.group)>=1);
 if(!valid){note.textContent='Koordinat snapshot tidak lengkap atau di luar batas lembar. Visualisasi tidak ditampilkan.';return;}
 note.textContent='Susunan potongan tersimpan pada snapshot · orientasi tampilan landscape.';
 const ns='http://www.w3.org/2000/svg', make=(tag,attrs)=>{const el=document.createElementNS(ns,tag);Object.entries(attrs).forEach(([k,v])=>el.setAttribute(k,v));return el;};
 const fmt=n=>Number(n).toLocaleString('id-ID',{maximumFractionDigits:2});
 const count=Math.max(...pieces.map(p=>Number(p.sheet)))+1;
 if(count>500){note.textContent='Jumlah lembar snapshot di luar batas visualisasi.';return;}
 const area=pieces.reduce((s,p)=>s+Number(p.w)*Number(p.h),0),pct=area/(count*w*h)*100;
 const metrics=document.createElement('div');metrics.className='sjr-ro-metrics';
 for(const [k,v] of [['Kebutuhan bahan',count+' lembar'],['Total potongan',pieces.length+' pcs'],['Pemanfaatan luas',fmt(pct)+'%']]){const box=document.createElement('div'),label=document.createElement('small'),value=document.createElement('strong');label.textContent=k;value.textContent=v;box.append(label,value);metrics.append(box);}
 host.insertBefore(metrics,host.lastElementChild);
 const groups=new Map();
 for(let si=0;si<count;si++){
 const title=document.createElement('strong');title.textContent='Lembar '+(si+1)+' · '+fmt(w)+' × '+fmt(h)+' cm';host.insertBefore(title,host.lastElementChild);
 const svg=make('svg',{viewBox:'0 0 '+h+' '+w,class:'sjr-ro-drawing',role:'img','aria-label':title.textContent});
 const layer=make('g',{transform:'translate('+h+' 0) rotate(90)'});svg.append(layer);
 const margin=Number(layout.margin??d.settings?.edge_margin_cm??0);if(margin>0&&2*margin<Math.min(w,h))layer.append(make('rect',{x:margin,y:margin,width:w-2*margin,height:h-2*margin,fill:'none',stroke:'#c04444','stroke-dasharray':'2 1','stroke-width':Math.max(w,h)/500}));
 for(const p of pieces.filter(p=>Number(p.sheet)===si)){
 const x=Number(p.x),y=Number(p.y),pw=Number(p.w),ph=Number(p.h),cx=x+pw/2,cy=y+ph/2,color=palette[(Number(p.group)-1)%palette.length],label=fmt(p.base_w||pw)+' × '+fmt(p.base_h||ph)+' cm';
 const rect=make('rect',{x,y,width:pw,height:ph,fill:color,stroke:'white','stroke-width':Math.max(w,h)/500});const tip=make('title',{});tip.textContent=label;rect.append(tip);layer.append(rect);
 const size=Math.min(6,ph/(label.length*.59),pw*.6);if(size>=1.4){const text=make('text',{x:cx,y:cy,'text-anchor':'middle','dominant-baseline':'middle','font-size':size,'font-weight':750,fill:'white',transform:'rotate(-90 '+cx+' '+cy+')','pointer-events':'none'});text.textContent=label;layer.append(text);}
 const key=Number(p.group);if(!groups.has(key))groups.set(key,{label,color,n:0});groups.get(key).n++;
 }host.insertBefore(svg,host.lastElementChild);
 }
 const legend=document.createElement('div');legend.className='sjr-ro-legend';for(const g of groups.values()){const line=document.createElement('span'),sw=document.createElement('i');sw.style.background=g.color;line.append(sw,document.createTextNode(g.label+' ('+g.n+' pcs)'));legend.append(line);}host.insertBefore(legend,host.lastElementChild);return;
}
if(d.bar){const attr=(d.reference?.specification_attributes||[]).find(a=>/panjang|length/i.test(a.name||''));const factor={mm:.1,milimeter:.1,millimeter:.1,cm:1,sentimeter:1,centimeter:1,m:100,meter:100,metre:100,km:100000,kilometer:100000}[String(attr?.unit||'').trim().toLowerCase()];const len=Number(String(attr?.value||'').replace(',','.'))*factor,k=Number(d.settings?.kerf_cm||0),m=Number(d.settings?.edge_margin_cm||0),cap=len-2*m;let seg=[],count=0,joins=0,valid=Number.isFinite(cap)&&cap>k&&k>=0&&k<=5&&m>=0&&m<=50;for(const c of d.cuts||[]){const p=Number(c.length_cm),q=Number(c.quantity);if(!valid||!Number.isFinite(p)||p<=0||!Number.isInteger(q)||q<1||(count+=q)>2500){valid=false;break;}for(let i=0;i<q&&valid;i++){let left=p,n=0;while(left>1e-7){if(seg.length>=5000){valid=false;break;}const part=Math.min(left,cap-k);seg.push(part);left-=part;n++;}joins+=Math.max(0,n-1);}}if(valid&&seg.length){seg.sort((a,b)=>b-a);const bars=[];for(const p of seg){let b=bars.find(b=>b.used+p+k<=cap+1e-8);if(!b){b={used:0,parts:[]};bars.push(b);}b.used+=p+k;b.parts.push(p);}note.textContent='Simulasi ulang dari ukuran snapshot · First Fit Decreasing · '+seg.length+' segmen · '+joins+' sambungan. Bukan susunan manual tersimpan.';const sizes=[...new Set(seg)].sort((a,b)=>a-b);bars.forEach((b,i)=>{const title=document.createElement('strong');title.textContent='Batang '+(i+1)+' · '+len+' cm';host.insertBefore(title,host.lastElementChild);const track=document.createElement('div');track.className='sjr-ro-bar';for(const p of b.parts){const s=document.createElement('span');s.style.width=((p+k)/len*100)+'%';s.style.background=palette[sizes.indexOf(p)%palette.length];s.textContent=Number(p.toFixed(2))+' cm';s.title=s.textContent;track.append(s);}host.insertBefore(track,host.lastElementChild);});const warning=document.createElement('p');warning.textContent='Peringatan: simulasi tidak memasukkan overlap, bahan penguat, kekuatan sambungan atau biaya pengelasan.';host.append(warning);return;}}
note.textContent='Susunan potongan tidak tersimpan atau data master snapshot belum lengkap. Lihat ukuran kebutuhan; tidak dibuat asumsi susunan baru.';
});});}if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init,{once:true});else init();})();
</script>

<?php $__env->stopSection(); ?>

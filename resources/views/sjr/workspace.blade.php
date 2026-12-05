
<style>
.sjr-workspace-native {
    width: 100%;
    min-width: 0;
    position: relative;
    color: #17243a;
}
.sjr-workspace-native > .shell {
    display: block !important;
    width: 100% !important;
    min-height: 0 !important;
}
.sjr-workspace-native .side,
.sjr-workspace-native .top {
    display: none !important;
}
.sjr-workspace-native .content {
    width: 100% !important;
    min-width: 0 !important;
    margin: 0 !important;
}
.sjr-workspace-native .main {
    width: 100%;
}

:scope{font-family:Inter,ui-sans-serif,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;color:#17243a;background:#f3f6fb}*{box-sizing:border-box}:scope{margin:0}button,input,textarea,select{font:inherit}button{cursor:pointer} .shell{display:grid;grid-template-columns:245px 1fr;min-height:100vh}.side{background:#101f3b;color:#eaf1ff;padding:27px 18px;display:flex;flex-direction:column;gap:27px}.brand{display:flex;gap:12px;align-items:center;padding:0 10px}.brandicon{width:41px;height:41px;background:#397af0;border-radius:12px;display:grid;place-items:center;font-weight:900}.brand strong{font-size:15px}.brand small{display:block;color:#9fb2d0;margin-top:4px;font-size:11px}.sidetitle{font-size:10px;color:#7893bb;letter-spacing:2px;margin:0 12px 9px}.navbtn{display:flex;align-items:center;gap:12px;width:100%;padding:12px 14px;margin:4px 0;border:0;border-radius:10px;background:transparent;color:#c6d4eb;text-align:left;font-weight:600;font-size:13px}.navbtn.active,.navbtn:hover{background:#243c65;color:white}.navbtn .symbol{font-size:17px;width:20px}.sidebottom{margin-top:auto;border-top:1px solid #304261;padding:16px 10px;color:#9ab0cf;font-size:11px;line-height:1.7}.content{min-width:0}.top{background:white;border-bottom:1px solid #e5eaf1;min-height:76px;display:flex;align-items:center;justify-content:space-between;padding:15px 35px;gap:16px}.top strong{font-size:14px}.top small{display:block;color:#7a8a9f;font-size:12px;margin-top:5px}.topright{display:flex;align-items:center;gap:12px;flex-wrap:wrap}.tag{border-radius:30px;padding:6px 10px;background:#eaf1ff;color:#2e60a5;font-size:11px;font-weight:700}.role{border:1px solid #d8e2ef;background:white;border-radius:9px;padding:9px 12px;color:#203653;max-width:210px;font-weight:650}.main{max-width:1220px;margin:auto;padding:33px 35px 55px}.eyebrow{font-size:11px;font-weight:800;letter-spacing:2px;color:#3677db;text-transform:uppercase}.pagehead{display:flex;justify-content:space-between;gap:14px;align-items:start;margin-bottom:25px}.pagehead h1{font-size:30px;letter-spacing:-.8px;margin:8px 0}.muted{color:#71829b;font-size:13px;line-height:1.6}.card{background:white;border:1px solid #e0e7f1;box-shadow:0 12px 35px rgba(18,42,80,.035);border-radius:16px;padding:26px;margin-bottom:18px}.card h2{font-size:17px;margin:0 0 6px}.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:19px}.fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:19px}.field{display:flex;flex-direction:column;gap:8px}.field.full{grid-column:1/-1}.field label{font-size:12px;font-weight:750;color:#293b55}.field input,.field textarea,.field select{width:100%;border:1px solid #d9e2ee;background:#fcfdff;border-radius:9px;padding:12px 13px;color:#1d2e45;outline:0}.field input:focus,.field textarea:focus{border-color:#4283e8;box-shadow:0 0 0 3px #4283e820}.field textarea{min-height:100px;resize:vertical}.choice{display:flex;align-items:center;gap:14px;flex-wrap:wrap}.option{border:1px solid #d9e2ee;border-radius:10px;padding:12px 15px;display:flex;align-items:center;gap:9px;font-size:13px;font-weight:650;cursor:pointer}.option:has(input:checked){border-color:#397cf1;background:#eef5ff}.option input{accent-color:#357af0}.btn{border:0;border-radius:10px;padding:12px 17px;font-weight:750;font-size:13px;background:#246fe3;color:white}.btn:hover{filter:brightness(.95)}.btn.secondary{background:#eaf1fb;color:#244875}.btn.outline{background:white;color:#2b5eac;border:1px solid #c6d6ee}.btn.danger{background:#fff0ed;color:#ae4039}.actions{display:flex;gap:10px;justify-content:flex-end;align-items:center;flex-wrap:wrap;margin-top:22px}.notice{background:#edf5ff;border:1px solid #cfe3ff;border-radius:11px;padding:13px 16px;color:#345c92;font-size:12px;line-height:1.65}.notice.warn{background:#fff7e9;border-color:#ffe0a8;color:#8e5f18}.notice.good{background:#eaf8f1;border-color:#bfe8d4;color:#28674b}.kpis{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:15px;margin:22px 0}.kpi{background:white;border:1px solid #dfe7f1;border-radius:15px;padding:20px}.kpi b{font-size:28px;display:block;margin-top:10px}.kpi small{color:#74849b;font-size:12px}.jobrow{display:flex;align-items:center;justify-content:space-between;padding:17px 0;border-bottom:1px solid #edf0f5;gap:15px}.jobrow:last-child{border:0}.jobrow h3{font-size:14px;margin:0 0 6px}.jobrow p{font-size:12px;color:#7b8da2;margin:0}.pill{display:inline-block;padding:7px 10px;border-radius:30px;background:#e9f1ff;color:#295db0;font-size:11px;font-weight:750;white-space:nowrap}.pill.green{background:#e5f7ee;color:#20734d}.pill.amber{background:#fff3da;color:#8f620d}.pill.violet{background:#efe9ff;color:#6944a7}.stepper{display:flex;gap:7px;margin-top:18px;flex-wrap:wrap}.step{flex:1;min-width:130px;border-radius:10px;background:#f0f3f8;padding:12px;text-align:center;color:#8491a3;font-size:11px;font-weight:700}.step.done{background:#e6f7ef;color:#237451}.step.current{background:#e9f2ff;color:#2864b3}.empty{text-align:center;padding:65px 25px}.empty .symbol{font-size:40px}.empty h3{margin-bottom:5px} .small{font-size:12px}.hr{border:0;border-top:1px solid #edf0f4;margin:24px 0}.info-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}.infobox{background:#f7f9fc;border:1px solid #e6ebf4;border-radius:12px;padding:16px}.infobox small{display:block;color:#8292a6;margin-bottom:7px}.infobox strong{font-size:13px}.hidden{display:none!important}.toast{position:fixed;bottom:20px;right:23px;background:#182b48;color:white;padding:14px 20px;border-radius:12px;box-shadow:0 14px 45px #182b4840;font-size:12px;z-index:5;max-width:390px}.layout-2{display:grid;grid-template-columns:1.3fr .7fr;gap:18px}.timeline{border-left:2px solid #dae5f2;padding-left:19px;margin:17px 0}.event{position:relative;margin:0 0 18px;color:#53657e;font-size:13px}.event:before{content:"";position:absolute;left:-26px;top:3px;width:10px;height:10px;border-radius:100%;background:#4586e8;border:3px solid white;box-shadow:0 0 0 1px #d4e2f5}.event small{display:block;color:#9aabc0;margin-top:5px} footer{color:#91a0b3;font-size:11px;margin-top:25px;text-align:center}@media(max-width:960px){.shell{grid-template-columns:1fr}.side{padding:14px;gap:8px}.brand{margin-bottom:7px}.sidebottom,.sidetitle{display:none}.nav{display:flex;flex-wrap:wrap}.navbtn{width:auto}.top{padding:15px 20px}.main{padding:25px 18px}.layout-2{grid-template-columns:1fr}}@media(max-width:620px){.fields,.grid,.info-grid,.kpis{grid-template-columns:1fr}.card{padding:18px}.pagehead h1{font-size:24px}.top{display:block}.topright{margin-top:12px}.actions .btn{flex:1}}
.uploadbox{border:1.5px dashed #a9bedc;background:#f8fbff;border-radius:12px;padding:20px;text-align:center}.uploadbox strong{font-size:13px}.uploadbox .muted{font-size:12px}.attachment-list{display:grid;gap:10px;margin:12px 0}.attachment-item{display:flex;gap:12px;justify-content:space-between;align-items:center;flex-wrap:wrap;border:1px solid #e1e8f0;background:#fbfcff;padding:10px 13px;border-radius:9px}.attachment-item a{color:#2262b6;font-size:12px;font-weight:700}.fileerror{color:#ad4038;font-size:12px;margin-top:8px}
/* SJR_JOB_WORKSPACE_V2 */
/* sjr-v33-layout */
.workspace-controls{display:flex;gap:12px;flex-wrap:wrap;align-items:center;justify-content:space-between;margin:18px 0}.workspace-filters{display:flex;gap:9px;flex:1;flex-wrap:wrap}.workspace-filters input,.workspace-filters select{min-height:42px;border:1px solid #d9e2ee;background:#fff;border-radius:10px;padding:9px 12px;color:#203653;max-width:100%;font-size:13px}.workspace-filters input{flex:2;min-width:210px}.workspace-filters select{flex:1;min-width:150px}.workspace-views{display:flex;gap:5px;background:#eaf0f8;border-radius:10px;padding:4px}.workspace-views button{border:0;background:transparent;color:#526782;border-radius:7px;padding:9px 13px;font-weight:750;font-size:12px}.workspace-views button.is-active{background:white;color:#2268cf;box-shadow:0 2px 8px #16284314}.workspace-list{display:grid;gap:10px}.workspace-item{display:grid;grid-template-columns:minmax(0,2fr) minmax(125px,.7fr) minmax(120px,.8fr) auto;align-items:center;gap:18px;padding:18px;border:1px solid #e5ebf4;background:#fff;border-radius:13px}.workspace-code{font-size:11px;font-weight:800;color:#2a70d5;letter-spacing:.4px}.workspace-item h3{font-size:15px;margin:5px 0}.workspace-meta{font-size:12px;color:#7688a0;line-height:1.6}.workspace-key{font-size:11px;color:#8494aa;display:block;margin-bottom:5px}.workspace-value{font-size:12px;font-weight:700;color:#263a56}.workspace-item .btn{white-space:nowrap}.workspace-list.is-cards{grid-template-columns:repeat(2,minmax(0,1fr))}.workspace-list.is-cards .workspace-item{grid-template-columns:1fr auto;align-items:start}.workspace-list.is-cards .workspace-item>.workspace-primary{grid-column:1/-1}.workspace-list.is-cards .workspace-item>.workspace-extra{display:none}.workspace-list.is-cards .workspace-item>.workspace-status{grid-column:1}.workspace-list.is-cards .workspace-item>.workspace-open{grid-column:2}.workspace-kpis{grid-template-columns:repeat(4,minmax(0,1fr))}.workspace-kpi{box-shadow:0 8px 22px #20345106}.workspace-kpi b{color:#192e4e}.workspace-subtitle{font-size:12px;color:#7990ac}.workspace-rowbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;gap:12px;flex-wrap:wrap}.workspace-count{font-size:12px;color:#71829b}@media(max-width:1000px){.workspace-item{grid-template-columns:1fr auto}.workspace-extra{display:none}.workspace-status{grid-column:1}.workspace-open{grid-column:2}.workspace-kpis{grid-template-columns:repeat(2,1fr)}}@media(max-width:640px){.workspace-item,.workspace-list.is-cards .workspace-item{grid-template-columns:1fr}.workspace-list.is-cards{grid-template-columns:1fr}.workspace-status,.workspace-open,.workspace-list.is-cards .workspace-item>.workspace-status,.workspace-list.is-cards .workspace-item>.workspace-open{grid-column:1}.workspace-views{width:100%}.workspace-views button{flex:1}.workspace-filters input,.workspace-filters select{width:100%;flex:auto}.workspace-kpis{grid-template-columns:repeat(2,1fr)}}

/* SJR_JOB_WORKSPACE_V3: scoped redesign, preserves SJR form, API and attachments */
.sjr-v3-heading{display:flex;align-items:end;justify-content:space-between;gap:20px;margin:2px 0 28px;flex-wrap:wrap}.sjr-v3-heading h1{font-size:34px;letter-spacing:-1.1px;margin:7px 0 6px}.sjr-v3-heading p{color:#77859a;font-size:13px;margin:0}.sjr-v3-toolbar{display:flex;gap:10px;align-items:center;flex-wrap:wrap}.sjr-v3-search{display:flex;align-items:center;gap:8px;background:#fff;border:1px solid #dfe7f1;border-radius:10px;padding:0 12px;min-width:270px}.sjr-v3-search input{border:0;background:transparent;padding:13px 0;outline:0;width:270px;max-width:100%;font-size:12px;color:#253b5c}.sjr-v3-search span{font-size:24px;color:#91a0b4}.sjr-v3-button,.sjr-v3-open{border:1px solid #dde6f1;border-radius:10px;padding:12px 15px;background:#fff;color:#273b59;font-weight:700;font-size:12px;cursor:pointer}.sjr-v3-sort{display:flex;align-items:center;gap:5px}.sjr-v3-sort select{border:0;background:transparent;color:#273b59;max-width:145px;outline:0;font-weight:700;font-size:12px}.sjr-v3-kpis{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px;margin-bottom:22px}.sjr-v3-kpi{background:#fff;border:1px solid #dce6f4;border-radius:12px;min-height:90px;display:flex;align-items:center;gap:11px;padding:13px 15px}.sjr-v3-kpi-icon{background:#eaf2ff;color:#266add;border-radius:50%;display:grid;place-items:center;width:39px;height:39px;font-size:21px;flex-shrink:0}.sjr-v3-kpi:nth-child(2) .sjr-v3-kpi-icon{background:#f1ebff;color:#7251d1}.sjr-v3-kpi:nth-child(3) .sjr-v3-kpi-icon{background:#ffeced;color:#d35467}.sjr-v3-kpi:nth-child(5) .sjr-v3-kpi-icon{background:#e5f7ed;color:#24874c}.sjr-v3-kpi strong{display:block;font-size:24px}.sjr-v3-kpi small{display:block;color:#6b7991;font-size:11px;line-height:1.4}.sjr-v3-filterrow{background:#fff;padding:13px 15px;border:1px solid #dfe7f1;border-radius:12px;margin-bottom:13px;display:flex;gap:12px;align-items:end;flex-wrap:wrap}.sjr-v3-filterrow[hidden]{display:none}.sjr-v3-filterrow label{display:flex;flex-direction:column;gap:5px;font-size:11px;color:#6b7991}.sjr-v3-filterrow select{border:1px solid #dfe7f1;border-radius:8px;padding:8px;background:white;min-width:180px}.sjr-v3-tablewrap{border:1px solid #dfe6ee;border-radius:15px;background:#fff;box-shadow:0 7px 22px rgba(19,42,73,.025);overflow:auto}.sjr-v3-table{width:100%;border-collapse:collapse;min-width:960px}.sjr-v3-table th{font-size:12px;font-weight:650;text-align:left;background:#f9fbfe;color:#6f7e93;padding:18px 14px;border-bottom:1px solid #e7edf4;white-space:nowrap}.sjr-v3-table td{border-bottom:1px solid #ebeff5;padding:18px 14px;font-size:12px;color:#45546c;line-height:1.5}.sjr-v3-code{color:#375680!important;white-space:nowrap}.sjr-v3-title{font-weight:750;color:#1a2b46!important;min-width:175px}.sjr-v3-table tr:hover td{background:#f9fbff}.sjr-v3-pill{border-radius:99px;display:inline-block;padding:7px 10px;white-space:nowrap;font-weight:700;font-size:11px}.sjr-v3-violet{background:#f1eaff;color:#704ac7}.sjr-v3-blue{background:#e8f1ff;color:#2763c8}.sjr-v3-teal{background:#e5f8f5;color:#087e75}.sjr-v3-red{background:#ffebee;color:#c63b5a}.sjr-v3-amber{background:#fff2dd;color:#a65b00}.sjr-v3-green{background:#e7f8ee;color:#0b8a4c}.sjr-v3-neutral{background:#f1f3f7;color:#677588}.sjr-v3-open{padding:9px 13px;white-space:nowrap}.sjr-v3-open:hover{background:#edf5ff;color:#246bd4}.sjr-v3-empty{text-align:center;padding:35px!important}.sjr-v3-footer{padding:15px 20px;display:flex;align-items:center;justify-content:space-between;gap:12px;color:#6e7d93;font-size:12px}.sjr-v3-pager{display:flex;align-items:center;gap:12px}.sjr-v3-pager button{background:#fff;border:1px solid #dfe7f1;border-radius:8px;padding:6px 12px;cursor:pointer}.sjr-v3-pager button:disabled{opacity:.35;cursor:default}@media(max-width:1280px){.sjr-v3-kpis{grid-template-columns:repeat(3,minmax(0,1fr))}}@media(max-width:720px){.sjr-v3-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}.sjr-v3-heading h1{font-size:27px}.sjr-v3-toolbar{width:100%}.sjr-v3-search{flex:1;min-width:180px}.sjr-v3-search input{width:100%}.sjr-v3-footer{flex-wrap:wrap}}

/* sjr-v34-modal-layout */
.sjr-modal-active{overflow:hidden}
.sjr-modal-backdrop{position:fixed;inset:0;background:rgba(13,28,51,.58);z-index:100;display:flex;align-items:center;justify-content:center;padding:22px}
.sjr-modal-dialog{width:min(1080px,100%);max-height:min(92vh,950px);display:flex;flex-direction:column;background:#fff;border-radius:20px;border:1px solid #dce5f0;box-shadow:0 28px 85px rgba(8,22,45,.26);overflow:hidden}
.sjr-modal-header{display:flex;justify-content:space-between;align-items:flex-start;gap:18px;padding:23px 28px 19px;border-bottom:1px solid #e5ebf3;flex-shrink:0}
.sjr-modal-header h2{font-size:25px;line-height:1.2;margin:5px 0}
.sjr-modal-header p{margin:0}
.sjr-modal-close{width:40px;height:40px;border:1px solid #dfe7f1;border-radius:11px;background:#fff;color:#324866;cursor:pointer;font-size:18px;flex-shrink:0}
.sjr-modal-close:hover{background:#f3f7fc}
.sjr-modal-close:disabled{opacity:.5;cursor:wait}
.sjr-modal-content{padding:20px 28px 28px;overflow-y:auto;min-height:0;overscroll-behavior:contain}
.sjr-modal-content .card{padding:0;border:0;box-shadow:none;margin:0}
.sjr-modal-content .fields{gap:15px 20px}
.sjr-modal-content .field textarea{min-height:86px}
.sjr-modal-content .uploadbox{padding:15px}
.sjr-modal-content .actions{position:sticky;bottom:-28px;background:white;border-top:1px solid #e9eef5;padding:15px 0;margin-top:18px}
@media(max-width:720px){.sjr-modal-backdrop{padding:8px;align-items:stretch}.sjr-modal-dialog{max-height:100%;border-radius:14px}.sjr-modal-header{padding:17px}.sjr-modal-content{padding:16px}.sjr-modal-content .fields{grid-template-columns:1fr}.sjr-modal-content .actions{bottom:-16px}}

/* sjr-v35-compact-modal: presentation-only update */
@media (min-width: 681px){
 .sjr-modal-backdrop{padding:32px 24px;background:rgba(13,28,51,.44)}
 .sjr-modal-dialog{width:min(780px,calc(100vw - 52px));max-height:min(84vh,760px);border-radius:17px;box-shadow:0 24px 70px rgba(8,22,45,.22)}
 .sjr-modal-header{padding:15px 22px 13px}
 .sjr-modal-header h2{font-size:21px;margin:3px 0 3px}
 .sjr-modal-header p{font-size:12px}
 .sjr-modal-close{width:34px;height:34px}
 .sjr-modal-content{padding:15px 22px 17px}
 .sjr-modal-content .fields{gap:10px 14px}
 .sjr-modal-content .field{gap:5px}
 .sjr-modal-content .field label{font-size:11px}
 .sjr-modal-content .field input,.sjr-modal-content .field select{padding:9px 11px;min-height:38px}
 .sjr-modal-content .field textarea{padding:9px 11px;min-height:70px}
 .sjr-modal-content .uploadbox{padding:10px 12px}
 .sjr-modal-content .uploadbox input{max-width:100%}
 .sjr-modal-content .option{padding:9px 11px}
 .sjr-modal-content .actions{bottom:-17px;padding:12px 0 3px;margin-top:12px}
 .sjr-modal-content .notice{padding:9px 11px}
 .sjr-modal-content .hr{margin:15px 0}
}
@media (max-width:680px){
 .sjr-modal-dialog{width:100%;max-height:94dvh;align-self:center}
 .sjr-modal-header h2{font-size:21px}
 .sjr-modal-content{padding:13px 15px 18px}
 .sjr-modal-content .uploadbox{padding:12px}
}

/* sjr-v36-refined-new-job */
.sjr-modal-dialog{width:min(830px,calc(100vw - 40px));max-height:min(88vh,860px)}
.sjr-modal-content .fields{gap:13px 16px}
.sjr-editor{border:1px solid #cddcf0;border-radius:12px;overflow:hidden;background:#fff}
.sjr-editor:focus-within{border-color:#397af0;box-shadow:0 0 0 3px #397af018}
.sjr-editor-toolbar{display:flex;align-items:center;flex-wrap:wrap;gap:5px;padding:8px;background:#f3f7fd;border-bottom:1px solid #dbe7f4}
.sjr-editor-toolbar button,.sjr-editor-toolbar select{font-size:12px;line-height:1.2;min-height:30px;padding:6px 9px;border:1px solid transparent;background:white;color:#284a7e;border-radius:7px;cursor:pointer}
.sjr-editor-toolbar button:hover{border-color:#abc8f3;background:#e7f0ff}.sjr-editor-toolbar select{flex:1;min-width:95px;border-color:#dae5f3;max-width:160px}
.sjr-editor-area{min-height:112px;max-height:235px;overflow-y:auto;padding:12px 14px;outline:0;font-size:13px;line-height:1.65;color:#243957}
.sjr-editor-area:empty:before{content:attr(data-placeholder);color:#98a7bd;pointer-events:none}
.sjr-editor-area h3{font-size:16px;margin:8px 0}.sjr-editor-area ul,.sjr-editor-area ol{padding-left:22px}
.sjr-editor-foot{display:flex;justify-content:space-between;gap:10px;color:#8493ab;font-size:10px;flex-wrap:wrap}
.sjr-attachment-label span{color:#8091ab;font-weight:500}
.sjr-upload-area{position:relative;min-height:115px;border:1.5px dashed #9bbdf3;background:#f7faff;border-radius:12px;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;gap:4px;padding:16px 12px;cursor:pointer}
.sjr-upload-area:hover{background:#ecf4ff;border-color:#3d7be3}.sjr-upload-icon{font-size:26px;color:#3975d4;font-weight:700;line-height:1}
.sjr-upload-area strong{font-size:12px;color:#24549a}.sjr-upload-area p{font-size:10px;color:#7688a4;margin:2px 0}
.sjr-upload-area input[type=file]{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer}
.sjr-upload-selected{display:grid;gap:6px}.sjr-file-empty{font-size:11px;color:#8090a7}.sjr-file-item{display:flex;align-items:center;justify-content:space-between;gap:8px;border:1px solid #e0e8f4;background:#fff;border-radius:9px;padding:9px 12px;color:#264265;font-size:11px}
.sjr-file-item small{color:#8090a7}.sjr-designer-options{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
.sjr-designer-card{display:flex;align-items:center;gap:10px;border:1px solid #dae4f2;border-radius:11px;padding:11px;cursor:pointer;background:white;position:relative}
.sjr-designer-card:has(input:checked){border-color:#3b7eea;background:#f0f6ff;box-shadow:0 0 0 1px #3b7eea}
.sjr-designer-card input{position:absolute;opacity:0;width:1px;height:1px}.sjr-designer-icon{display:grid;place-items:center;width:36px;height:36px;flex-shrink:0;background:#edf3fe;color:#2e6fd7;border-radius:10px;font-size:18px}
.sjr-designer-text{display:flex;flex-direction:column;gap:4px;flex:1}.sjr-designer-text strong{font-size:12px}.sjr-designer-text small{font-size:10px;color:#7889a0;line-height:1.35}.sjr-designer-check{display:grid;place-items:center;width:21px;height:21px;border-radius:50%;border:1px solid #cbd7e9;color:transparent;font-size:12px}
.sjr-designer-card:has(input:checked) .sjr-designer-check{background:#3178e8;border-color:#3178e8;color:white}
@media(max-width:620px){.sjr-designer-options{grid-template-columns:1fr}.sjr-modal-dialog{width:calc(100vw - 16px)}.sjr-editor-toolbar select{max-width:none}}

/* SJR V3.7: compact reference-style attachment table */
.sjr-attachment-section{gap:10px!important}
.sjr-attachment-head,.sjr-file-table-header{display:flex;align-items:center;gap:11px;color:#21416e;font-size:15px}
.sjr-attachment-head small{font-size:12px;font-weight:500;color:#8191aa}
.sjr-doc-icon{background:#eaf3ff;border:1px solid #b8d3f7;color:#326db8;border-radius:50%;height:35px;width:35px;display:grid;place-items:center;flex-shrink:0;font-size:20px}
.sjr-attachment-section .sjr-upload-area{border:1.5px dashed #9ebff0;min-height:118px;padding:16px 12px;background:#f6faff;cursor:pointer}
.sjr-attachment-section .sjr-upload-area:hover{background:#eff6ff;border-color:#427bd2}
.sjr-attachment-section .sjr-upload-area input{position:absolute;width:1px;height:1px;opacity:0;pointer-events:none}
.sjr-upload-controls{display:flex;align-items:center;gap:12px;flex-wrap:wrap}
.sjr-upload-controls .btn{padding:9px 13px}
.sjr-upload-controls span{font-size:11px;color:#7689a4}
.sjr-file-table-header{margin-top:4px}
.sjr-file-table-scroll{max-width:100%;overflow-x:auto;border:1px solid #dbe6f3;border-radius:11px}
.sjr-file-table{width:100%;border-collapse:collapse;min-width:450px;background:white;font-size:12px}
.sjr-file-table thead{background:#eff5fc;color:#385479}
.sjr-file-table th,.sjr-file-table td{padding:11px 12px;text-align:left;border-bottom:1px solid #e5edf6}
.sjr-file-table tbody tr:last-child td{border-bottom:0}
.sjr-file-table td:nth-child(2){max-width:275px;overflow-wrap:anywhere;font-weight:650;color:#263f63}
.sjr-remove-file{background:#fff;border:1px solid #cbdaf0;color:#b13d49;padding:7px 11px;border-radius:8px;cursor:pointer}
.sjr-remove-file:hover{background:#fff0f1}
.sjr-file-empty{text-align:center!important;color:#8b99ad!important;font-weight:400!important}

/* SJR V3.8: independent attachment cards */
.sjr-attachment-section{display:grid!important;gap:13px!important}
.sjr-attachment-card{border:1px solid #dbe5f3;background:#fff;border-radius:13px;padding:16px;display:grid;gap:13px}
.sjr-attachment-card .sjr-upload-area{min-height:104px}
.sjr-attachment-card .sjr-file-table-scroll{margin-top:0}
.sjr-file-pending{font-size:12px;color:#667a99;background:#f6f9fe;border:1px solid #e5ebf5;border-radius:9px;padding:9px 12px}
.sjr-file-pending.has-file{color:#2160a8;background:#edf5ff;border-color:#b9d5ff;font-weight:650}
.sjr-attachment-card textarea{min-height:62px;resize:vertical}
.sjr-attachment-card .sjr-upload-controls{margin-top:0}
.sjr-file-table th:nth-child(5),.sjr-file-table td:nth-child(5){min-width:130px;max-width:200px;overflow-wrap:anywhere}
@media(max-width:680px){.sjr-attachment-card{padding:12px}.sjr-file-table{min-width:610px}}

/* V3.9: Satu border untuk Lampiran Dokumen dan Daftar Lampiran */
.sjr-attachment-section{display:block!important}
.sjr-attachment-card{gap:14px}
.sjr-attachment-divider{height:1px;background:#e2e9f4;margin:5px 0 3px}
.sjr-attachment-card .sjr-file-table-header{margin-top:2px}

/* sjr-v41-two-columns-fix: form left, combined attachments card right */
@media(min-width:981px){
 .sjr-modal-dialog{width:min(1460px,calc(100vw - 40px));max-height:92vh}
 .sjr-newjob-columns{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:22px;align-items:start}
 .sjr-newjob-right{min-width:0;min-height:0}
 .sjr-newjob-left{min-width:0}
 .sjr-modal-content{padding:20px 24px 24px}
 .sjr-newjob-right .sjr-attachment-card{padding:17px}
 .sjr-newjob-right .sjr-file-table-scroll{overflow-x:auto}
 .sjr-newjob-right .sjr-file-table{min-width:540px}
 .sjr-newjob-left .sjr-editor-area{min-height:130px}
}
@media(max-width:980px){
 .sjr-newjob-columns{display:grid;grid-template-columns:minmax(0,1fr);gap:16px}
 .sjr-newjob-left,.sjr-newjob-right{min-width:0}
 .sjr-newjob-right .sjr-file-table-scroll{overflow-x:auto}
}

/* SJR V4.3: brief designer hanya terlihat ketika opsi Ya aktif */
.sjr-designer-brief-fields[hidden]{display:none!important}
.sjr-designer-brief-fields{display:grid;gap:13px;padding:16px;border:1px solid #d7e5fb;border-radius:12px;background:#f8fbff;margin-top:3px}
.sjr-designer-brief-heading{display:flex;align-items:center;gap:9px;font-size:13px;color:#234d89}
.sjr-designer-brief-heading span{display:grid;place-items:center;background:#e7f0ff;border-radius:9px;width:28px;height:28px;color:#286ee0}
.sjr-designer-brief-fields textarea{min-height:94px;resize:vertical}
.sjr-designer-brief-fields input{max-width:100%}

/* SJR_DETAIL_V44: UI-only detail layout */
.sjr-detail-heading{display:flex;align-items:center;justify-content:space-between;gap:15px;margin:0 0 24px;flex-wrap:wrap}.sjr-detail-heading h1{font-size:29px;line-height:1.2;letter-spacing:-.7px;margin:8px 0}.sjr-detail-heading p{margin:0;color:#71829b;font-size:13px}.sjr-detail-top-actions{display:flex;align-items:center;gap:12px;flex-wrap:wrap}.sjr-detail-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:18px;align-items:start}.sjr-detail-col{min-width:0}.sjr-detail-card{padding:22px;margin-bottom:18px}.sjr-detail-cardtitle{display:flex;align-items:center;gap:10px;margin-bottom:18px}.sjr-detail-cardtitle h2{margin:0;font-size:17px}.sjr-detail-icon{height:34px;width:34px;background:#eaf3ff;color:#2c6fcc;border-radius:11px;display:grid;place-items:center;font-weight:850}.sjr-detail-infos{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.sjr-detail-infobox{min-width:0;background:#f7f9fd;border:1px solid #e8edf5;border-radius:11px;padding:12px}.sjr-detail-infobox small{display:block;color:#71839a;font-size:11px;margin-bottom:5px}.sjr-detail-infobox strong{display:block;color:#1b2b45;font-size:13px;overflow-wrap:anywhere}.sjr-detail-sub{border-top:1px solid #edf0f5;margin-top:19px;padding-top:17px}.sjr-detail-sub h3{font-size:13px;margin:0 0 8px}.sjr-detail-para{white-space:pre-wrap;overflow-wrap:anywhere;color:#405675;font-size:13px;line-height:1.7;margin:0}.sjr-detail-deadline{display:flex;align-items:center;justify-content:space-between;gap:10px;background:#f2f7ff;border:1px solid #dbe8fa;padding:13px 15px;border-radius:10px;margin-top:18px;font-size:12px}.sjr-detail-deadline strong{color:#265ca8}.sjr-detail-hint{margin-top:12px;color:#71839a;font-size:12px;line-height:1.6}.sjr-detail-count{background:#eaf1ff;color:#3268b6;padding:4px 9px;border-radius:99px;font-size:12px}.sjr-detail-table-wrap{width:100%;overflow:auto}.sjr-detail-table{border-collapse:collapse;width:100%;min-width:475px}.sjr-detail-table th{background:#f1f6fe;text-align:left;font-weight:750;font-size:11px;color:#405a7b;padding:11px 9px}.sjr-detail-table td{border-bottom:1px solid #e8eef6;font-size:12px;color:#445b77;padding:12px 9px;vertical-align:middle;max-width:170px;overflow-wrap:anywhere}.sjr-detail-file{display:flex;gap:8px;align-items:center;font-weight:650;color:#203756}.sjr-detail-fileicon{background:#eaf2fd;color:#2e6fbe;font-size:9px;border-radius:7px;padding:8px 6px;font-weight:800}.sjr-detail-download{display:inline-block;color:#245cae;text-decoration:none;font-weight:750;white-space:nowrap}.sjr-detail-empty{text-align:center!important;color:#8998ae!important}.sjr-detail-card .timeline{margin-bottom:0}@media(max-width:1080px){.sjr-detail-grid{grid-template-columns:1fr}}@media(max-width:620px){.sjr-detail-infos{grid-template-columns:1fr}.sjr-detail-card{padding:16px}}

/* SJR_DETAIL_V3_APPROVED_UI */
.sjr-detail-v44{max-width:none!important;margin:0!important;padding:24px 22px 50px!important}
.sjr-detail-heading{align-items:flex-end!important;margin-bottom:20px!important}.sjr-detail-heading h1{font-size:27px!important}.sjr-detail-grid{grid-template-columns:minmax(0,1.72fr) minmax(330px,1fr)!important;gap:16px!important}
.sjr-detail-card{padding:21px!important;border-radius:15px!important}.sjr-detail-cardtitle{margin-bottom:17px!important}.sjr-v3-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:9px}.sjr-v3-stat{border:1px solid #e6edf7;background:#f5f8fd;border-radius:10px;padding:12px;min-height:68px}.sjr-v3-stat small{display:block;color:#7485a0;font-size:11px;margin-bottom:5px}.sjr-v3-stat strong{font-size:12px;overflow-wrap:anywhere}.sjr-v3-brief{margin-top:18px}.sjr-v3-brief h3{font-size:13px;margin-bottom:9px}.sjr-v3-brief p{background:#f7faff;border:1px solid #e3edff;border-radius:10px;padding:14px!important;line-height:1.7}
.sjr-v3-designer{border-color:#bdd4ff!important}.sjr-v3-designer-top{display:flex;align-items:center;gap:10px}.sjr-v3-designer-top h2{margin:0!important}.sjr-v3-spacer{flex:1}.sjr-v3-approved{border-radius:20px;padding:6px 10px;color:#16834a;background:#e4f6eb;font-size:11px;font-weight:750}.sjr-v3-open{width:37px;height:37px;display:grid;place-items:center;border:1px solid #d5e1f2;border-radius:9px;color:#2359a7;text-decoration:none;background:#fff;font-size:18px}.sjr-v3-designer-text{white-space:pre-line;line-height:1.75;margin:16px 0}.sjr-v3-deadline{display:flex;align-items:center;justify-content:space-between;gap:10px;border-radius:9px;border:1px solid #f3d9a5;border-left:3px solid #dd9c25;background:#fffaf0;padding:10px 13px;margin:13px 0 17px}.sjr-v3-deadline span{font-size:11px;text-transform:uppercase;letter-spacing:.7px;color:#93631d;font-weight:750}.sjr-v3-deadline strong{font-size:13px;color:#845012}.sjr-v3-divider{border:0;border-top:1px solid #dce7fa;margin:20px 0 17px}.sjr-v3-subtitle{font-size:14px;font-weight:750;margin-bottom:12px}.sjr-v3-tabs{display:flex;width:max-content;gap:4px;background:#eef3fa;border-radius:9px;padding:4px;margin:13px 0 17px}.sjr-v3-tabs button{border:0;background:transparent;color:#677e9d;font-size:12px;font-weight:750;padding:9px 12px;border-radius:7px}.sjr-v3-tabs button.active{color:#2456aa;background:#fff;box-shadow:0 1px 3px #cbd7e8}.sjr-v3-version{border:1px solid #dce7f8;border-radius:10px;overflow:hidden;margin:10px 0}.sjr-v3-versionhead{background:#f1f5fc;display:flex;justify-content:space-between;padding:11px 12px;gap:9px;font-size:12px}.sjr-v3-versionbody{padding:13px}.sjr-v3-muted{color:#7c8fab;font-size:11px}.sjr-v3-file{border:1px solid #e1eaf7;border-radius:10px;padding:10px;display:flex;gap:12px;align-items:center;margin-top:10px;min-width:0}.sjr-v3-fileicon{flex:none;width:46px;height:46px;border-radius:9px;background:#fff0f0;color:#bd3344;display:grid;place-items:center;font-size:11px;font-weight:800}.sjr-v3-fileicon.zip{background:#f1eaff;color:#7956bd}.sjr-v3-fileicon.image{background:#eaf2ff;color:#2863b5}.sjr-v3-fileinfo{min-width:0;flex:1}.sjr-v3-fileinfo b{display:block;font-size:12px;overflow-wrap:anywhere}.sjr-v3-fileinfo small{color:#778ba7;font-size:11px}.sjr-v3-action{flex:none;width:37px;height:37px;display:grid;place-items:center;border:1px solid #d4e1f5;border-radius:9px;background:white;color:#235cae;text-decoration:none;font-size:17px}.sjr-v3-note{color:#40669d;background:#edf4ff;padding:12px;border-radius:9px;margin-top:13px;font-size:12px}.sjr-v3-reference{display:flex;align-items:center;gap:10px;border:1px solid #e0e9f6;border-radius:11px;padding:9px;margin:9px 0}.sjr-v3-reference .sjr-v3-fileicon{width:43px;height:43px}.sjr-v3-reference .sjr-v3-fileinfo{overflow:hidden}.sjr-v3-reference small{display:block}.sjr-v3-history .event{font-size:12px;font-weight:650;padding-bottom:20px}.sjr-v3-history .event small{font-weight:400}
@media(max-width:1050px){.sjr-detail-grid{grid-template-columns:1fr!important}.sjr-v3-stats{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:520px){.sjr-v3-stats{grid-template-columns:1fr 1fr}.sjr-detail-v44{padding:14px!important}.sjr-v3-designer-top{flex-wrap:wrap}}

/* V5.4.2 only: safe server-filtered rich text in Project Detail */
.sjr-v541-brief-:scope:has(>p),.sjr-v541-brief-:scope:has(>div),.sjr-v541-brief-:scope:has(>ul),.sjr-v541-brief-:scope:has(>ol){white-space:normal}
.sjr-v541-brief-:scope p,.sjr-v541-brief-:scope div{margin:0 0 .6em}
.sjr-v541-brief-:scope p:last-child,.sjr-v541-brief-:scope div:last-child{margin-bottom:0}
.sjr-v541-brief-:scope ul,.sjr-v541-brief-:scope ol{padding-left:24px;margin:6px 0 12px}
.sjr-v541-brief-:scope h3{font-size:1.13em;margin:10px 0 6px}
.sjr-v541-brief-:scope code{background:#ecf1f8;border-radius:4px;padding:1px 4px}
.sjr-v541-brief-:scope pre{background:#f0f4fa;padding:10px;border-radius:8px;white-space:pre-wrap}


/* SJR V5.5.8 — item preview belongs to Brief Designer; Project documents live separately */
.sjr-v558-brief-layout{display:flex;align-items:flex-start;gap:18px}
.sjr-v558-brief-text{flex:1;min-width:0}
.sjr-v558-preview{width:190px;flex:0 0 190px;margin:0}
.sjr-v558-preview a{display:block;border-radius:10px;overflow:hidden;border:1px solid #d5e4f8;background:white}
.sjr-v558-preview img{display:block;width:100%;height:156px;object-fit:contain;background:#fff}
.sjr-v558-preview figcaption{color:#6782a5;font-size:10px;line-height:1.35;margin-top:5px;text-align:center}
.sjr-v558-doc-table{overflow-x:auto;border:1px solid #dce8f7;border-radius:10px}
.sjr-v558-doc-table table{width:100%;border-collapse:collapse;font-size:12px}
.sjr-v558-doc-table th{background:#f2f6fc;color:#647b9b;text-align:left;font-size:11px;padding:12px 10px;white-space:nowrap}
.sjr-v558-doc-table td{padding:12px 10px;border-top:1px solid #e8eff8;vertical-align:middle}
.sjr-v558-file{display:flex;align-items:center;gap:9px;min-width:170px;overflow-wrap:anywhere;color:#1d395e;font-weight:600}
.sjr-v558-filetype{display:inline-grid;place-items:center;background:#e7efff;color:#305db8;border-radius:7px;padding:7px;min-width:38px;font-size:10px}
.sjr-v558-doc-action{display:inline-flex;align-items:center;justify-content:center;border:1px solid #d4e3f7;width:30px;height:30px;border-radius:8px;color:#2065ca;text-decoration:none}
.sjr-v558-doc-empty{color:#6b819e;font-size:13px;padding:10px 0}
@media(max-width:600px){.sjr-v558-brief-layout{flex-direction:column}.sjr-v558-preview{width:min(100%,190px);flex-basis:auto}.sjr-v558-preview img{width:100%;height:156px}}
/* SJR V5.5.3 UI Alignment — visuals only; existing Designer API and form unchanged */
.sjr-v553-design-workspace .sjr-v553-grid{display:grid;grid-template-columns:minmax(0,1.9fr) minmax(290px,.9fr);gap:18px;align-items:start}
.sjr-v553-left,.sjr-v553-right{min-width:0}
.sjr-v553-design-workspace .card{margin-bottom:16px}
.sjr-v553-design-workspace .sjr-v553-brief{border:1px solid #9ac3ff;background:linear-gradient(115deg,#edf5ff,#fff 75%);padding:21px;border-radius:16px}
.sjr-v553-brief h2,.sjr-v553-panel h2{display:flex;align-items:center;gap:9px;margin:0 0 16px;font-size:16px;color:#152b4d}
.sjr-v553-symbol{color:#2065ca;font-size:18px}
.sjr-v553-brief-content{font-size:15px;line-height:1.7;color:#243f63;white-space:normal;min-height:38px}
.sjr-v553-deadline{margin-top:14px;background:#e7f0ff;color:#53739b;border-radius:8px;padding:11px 13px;font-size:12px}
.sjr-v553-deadline strong{color:#24486d;font-weight:700}
.sjr-v553-panel{padding:20px!important;border-radius:16px}
.sjr-v553-square{display:inline-grid;place-items:center;background:#e7f1ff;color:#286cd2;width:28px;height:28px;border-radius:8px;font-size:15px}
.sjr-v553-subtitle{font-size:13px;color:#425b7d;margin:14px 0 12px}
.sjr-v553-design-workspace .sjr-v541-gallery{padding:4px 0 0}
.sjr-v553-design-workspace .sjr-v541-shot{width:175px}
.sjr-v553-design-workspace .sjr-v541-shot img{width:175px;height:128px}
.sjr-v553-topstatus{display:flex;align-items:center;gap:12px;margin:8px 0 18px;color:#647d9e;font-size:12px;flex-wrap:wrap}
.sjr-v553-flow{background:#eaf2ff;color:#426da8;font-size:11px;padding:10px 12px;border-radius:7px;margin-bottom:14px;letter-spacing:.02em}
.sjr-v553-statusline{font-size:13px;color:#516c90;margin:0 0 16px}
.sjr-v553-design-workspace .sjr-v552-version{padding:0;overflow:hidden;border-color:#d4e2f5}
.sjr-v553-design-workspace .sjr-v552-version>strong{display:block;background:#f1f6ff;padding:12px 14px;color:#213b5f}
.sjr-v553-design-workspace .sjr-v552-version>p{padding:0 14px;margin:12px 0}
.sjr-v553-design-workspace .sjr-v552-file{margin:0 14px}
.sjr-v553-info{margin:0}
.sjr-v553-info>div{display:grid;grid-template-columns:minmax(0,44%) minmax(0,56%);gap:10px;border-bottom:1px solid #ebf0f7;padding:11px 0;align-items:start}
.sjr-v553-info>div:last-child{border-bottom:0}
.sjr-v553-info dt{font-size:12px;color:#687fa0}
.sjr-v553-info dd{font-size:12px;font-weight:700;color:#203b62;margin:0;overflow-wrap:anywhere}
.sjr-v553-timeline{border-left:2px solid #cadef6;margin:12px 0 14px 5px;padding-left:16px}
.sjr-v553-event{position:relative;margin:0 0 18px}
.sjr-v553-event:before{content:'';position:absolute;width:9px;height:9px;background:#3b82f6;border:2px solid white;box-shadow:0 0 0 1px #afd0ff;border-radius:50%;left:-23px;top:3px}
.sjr-v553-event strong{font-size:12px;color:#25466e}
.sjr-v553-event p{margin:5px 0 0;color:#768aa3;font-size:11px;line-height:1.5;white-space:pre-wrap}
.sjr-v553-table-wrap{overflow-x:auto}
.sjr-v553-table{width:100%;border-collapse:collapse;font-size:12px}
.sjr-v553-table th,.sjr-v553-table td{text-align:left;padding:9px;border-bottom:1px solid #e9eff8}
.sjr-v553-table th{color:#647da0;background:#f4f8fe}
@media(max-width:980px){.sjr-v553-design-workspace .sjr-v553-grid{grid-template-columns:1fr}}

/* SJR V5.5.11 — Marketing visibility enhancements */
.sjr-v5511-status-stack{display:flex;flex-direction:column;align-items:flex-start;gap:5px}
.sjr-v5511-status-stack .sjr-v3-pill{white-space:nowrap}
.sjr-v5511-progress-note{font-size:10px;color:#7083a0}
.sjr-v5511-progress-chip{font-size:11px;font-weight:700;padding:5px 10px;border-radius:16px;background:#e8f0ff;color:#2459b3}
.sjr-v5511-amber{background:#fff2d9;color:#9a5704}.sjr-v5511-red{background:#ffebee;color:#ae3048}.sjr-v5511-green{background:#e4f7ec;color:#16764c}.sjr-v5511-violet{background:#f0eaff;color:#7045a6}
.sjr-v5511-icon-action{width:30px;height:30px;display:inline-flex;align-items:center;justify-content:center;border:1px solid #cfe0f8;border-radius:8px;color:#2768d8;text-decoration:none;flex-shrink:0;background:#fff}
.sjr-v5511-icon-action:hover{background:#eef5ff;border-color:#8fb8ff}
.sjr-v54-file>a.sjr-v5511-icon-action{margin-left:auto}
.sjr-v5511-project-progress{margin-top:12px}.sjr-v5511-project-item{display:flex;justify-content:space-between;gap:14px;border-top:1px solid #e6edf7;padding:10px 0;font-size:11px;color:#456080}.sjr-v5511-project-item strong{text-align:right;color:#183b69}
.sjr-v5511-timeline{padding:0 4px 0 14px}.sjr-v5511-event{border-left:2px solid #c7dafa;padding:0 0 16px 16px;position:relative}.sjr-v5511-event:before{content:'';position:absolute;width:9px;height:9px;left:-6px;top:3px;background:#347de6;border:2px solid white;border-radius:50%;box-shadow:0 0 0 1px #b6d4ff}.sjr-v5511-event strong{display:block;font-size:12px;color:#173a68}.sjr-v5511-event small{display:block;margin-top:3px;font-size:11px;color:#74869e;line-height:1.5;white-space:pre-wrap}
.sjr-v554-file{gap:12px}.sjr-v554-file .sjr-v5511-icon-action{margin-left:auto}

/* SJR V5.6 - isolated multi-item readiness */
.sjr-v560-readiness{border:1px solid #d7e3f7;border-radius:12px;padding:14px;margin-top:12px;background:#f8fbff}
.sjr-v560-readiness>strong{font-size:13px;color:#142b51}
.sjr-v560-readiness>p{font-size:12px;color:#526b90;margin:8px 0 12px}
.sjr-v560-check{display:flex;align-items:center;justify-content:space-between;gap:12px;border-top:1px solid #e4ebf7;padding:9px 0;font-size:12px;color:#233c60}
.sjr-v560-check span:last-child{font-weight:600;text-align:right}
.sjr-v560-readiness .btn{margin-top:12px;width:100%;font-size:12px}
.sjr-v560-readiness #sjrV560Send,.sjr-hpp-stage .btn{box-sizing:border-box;display:flex;align-items:center;justify-content:center;width:100%;min-height:38px;padding:8px 12px;font-size:12px;line-height:1.4;border-radius:8px;text-align:center}
.sjr-v560-readiness .btn:disabled{opacity:.5;cursor:not-allowed}
.sjr-v560-readiness small{display:block;margin-top:9px;color:#657c9c}
.sjr-v560-help{color:#a12632!important}


/* V3.1: full-width workspace only; keep other SJR screens intact */
.main:has(.sjr-v3-heading){max-width:none;width:100%;margin:0;padding:28px clamp(20px,2.25vw,42px) 55px}
.sjr-v3-heading{margin-bottom:18px}
.sjr-v31-actions{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin:15px 0 14px}
.sjr-v31-left{display:flex;align-items:center;gap:10px;flex-wrap:wrap;min-width:0;flex:1}.sjr-v31-left .sjr-v3-search{flex:1 1 280px;max-width:480px;min-width:190px}.sjr-v31-left .sjr-v3-search input{width:100%}
.sjr-v31-new{display:inline-flex;align-items:center;justify-content:center;min-width:136px;min-height:42px}
.sjr-v3-tablewrap{width:100%}
@media(max-width:680px){.main:has(.sjr-v3-heading){padding:20px 14px 40px}.sjr-v31-actions{align-items:stretch}.sjr-v31-left{width:100%}.sjr-v31-left > *{flex:1}.sjr-v31-new{width:100%}}


/* Scoped correction: approved V3 UI, no workflow changes. */
.main:has(.sjr-detail-v44){max-width:none!important;width:100%!important;margin:0!important;padding:22px clamp(14px,1.4vw,24px) 48px!important}
.main:has(.sjr-detail-v44) .sjr-detail-v44{width:100%!important;max-width:none!important;margin:0!important;padding:0!important}
.main:has(.sjr-detail-v44) .sjr-detail-grid{width:100%;grid-template-columns:minmax(0,1.72fr) minmax(310px,1fr)!important}
.sjr-v3-table td:last-child,.sjr-v3-table th:last-child{text-align:center;white-space:nowrap;width:72px}
.sjr-v3-table .sjr-open-detail-icon,.sjr-detail-v44 .sjr-design-link-icon{
 display:inline-flex!important;align-items:center!important;justify-content:center!important;
 flex:none!important;width:38px!important;height:38px!important;min-width:38px!important;max-width:38px!important;
 padding:0!important;margin:0!important;line-height:1!important;white-space:nowrap!important;box-sizing:border-box!important;
 background:#fff;border:1px solid #d5e1f2;border-radius:9px;color:#2359a7;text-decoration:none;
 font-size:0!important;overflow:hidden!important;vertical-align:middle;
}
.sjr-v3-table .sjr-open-detail-icon svg,.sjr-detail-v44 .sjr-design-link-icon svg{display:block!important;flex-shrink:0!important;width:19px!important;height:19px!important}
.sjr-v3-table .sjr-open-detail-icon:hover,.sjr-detail-v44 .sjr-design-link-icon:hover{background:#edf5ff;color:#1b64cb}
.sjr-v3-table .sjr-open-detail-icon:focus-visible,.sjr-detail-v44 .sjr-design-link-icon:focus-visible{outline:3px solid #9ac3ff;outline-offset:2px}
@media(max-width:850px){.main:has(.sjr-detail-v44) .sjr-detail-grid{grid-template-columns:1fr!important}}


/* restore the Marketing UI reference on New Job V5.3 only */
.v52-dialog .v532-rich-block{margin-bottom:12px}.v52-dialog .v532-rich-block>label{margin-bottom:7px}.v52-dialog .v532-rich-block .sjr-editor{border-radius:12px;overflow:hidden}.v52-dialog .v532-rich-block .sjr-editor-toolbar{display:flex;flex-wrap:wrap;align-items:center;gap:5px;padding:9px;background:#f3f7fd;border-bottom:1px solid #dce6f4}.v52-dialog .v532-rich-block .sjr-editor-toolbar button,.v52-dialog .v532-rich-block .sjr-editor-toolbar select{width:auto!important;min-height:32px;font-size:12px!important;margin:0;padding:6px 10px}.v52-dialog .v532-rich-block .sjr-editor-area{min-height:138px;padding:13px;font-size:13px;line-height:1.6;outline:none}.v52-dialog .v532-rich-block .sjr-editor-area:focus{box-shadow:inset 0 0 0 2px #a7c6f8}.v52-dialog .v532-rich-block .sjr-editor-foot{text-align:right;font-size:11px;color:#8293ab;margin-top:5px}
.v52-dialog .v532-attachments .sjr-attachment-head{display:flex;align-items:center;gap:10px;margin-bottom:15px}.v52-dialog .v532-attachments .sjr-attachment-head strong{font-size:13px}.v52-dialog .v532-attachments .sjr-attachment-head small{font-size:11px;color:#8391aa}.v52-dialog .v532-attachments .sjr-upload-area{position:relative;padding:22px 10px;text-align:center;border:2px dashed #abcaff;background:#f4f8ff;border-radius:12px;cursor:pointer}.v52-dialog .v532-attachments .sjr-upload-icon{font-size:27px;color:#3172df}.v52-dialog .v532-attachments .sjr-upload-area>strong{display:block;color:#2860b6;font-size:12px}.v52-dialog .v532-attachments .sjr-upload-area>p{font-size:10px;color:#788ca7;margin:6px 0 0}.v52-dialog .v532-attachments input[type=file]{position:absolute;opacity:0;width:1px;height:1px;pointer-events:none}.v52-dialog .v532-attachments .sjr-file-pending{margin:10px 0 13px;padding:10px;border:1px solid #e0e9f4;background:#f6f8fc;border-radius:8px;font-size:11px;color:#74849b;overflow-wrap:anywhere}.v52-dialog .v532-attachments textarea{min-height:75px;resize:vertical}.v52-dialog .v532-attachments .v532-add-attachment{background:#e9f2ff;border-color:#dce9fc;color:#285a9c}.v52-dialog .v532-attachments .sjr-attachment-divider{border-top:1px solid #e0e9f5;margin:17px 0}.v52-dialog .v532-attachments .sjr-file-table-header{display:flex;align-items:center;gap:9px;font-size:12px;margin-bottom:11px}.v52-dialog .v532-attachments .sjr-file-table-scroll{overflow-x:auto}.v52-dialog .v532-attachments .sjr-file-table{width:100%;border-collapse:collapse;font-size:10px;min-width:330px}.v52-dialog .v532-attachments .sjr-file-table th{background:#edf3fb;color:#4d6488;text-align:left;font-weight:700;padding:10px 6px}.v52-dialog .v532-attachments .sjr-file-table td{border-bottom:1px solid #e4ebf5;padding:9px 6px;max-width:120px;overflow-wrap:anywhere}.v52-dialog .v532-attachments .sjr-file-empty{text-align:center;color:#8090a5}.v52-dialog .v532-remove{color:#bd3446;background:transparent;border:1px solid #dae4f2;border-radius:6px;padding:5px;font-size:10px;cursor:pointer}.v52-dialog .v532-attachments .sjr-doc-icon{background:#e8f1ff;color:#3473ca;padding:8px;border-radius:50%}

.v52-dialog{max-width:1390px!important;width:min(96vw,1390px)!important}.v52-:scope{padding:20px 24px}.v52-columns{display:grid;grid-template-columns:minmax(0,1.6fr) minmax(280px,1fr);gap:16px}.v52-card{background:#fff;border:1px solid #e2e9f2;border-radius:14px;padding:18px;margin-bottom:15px}.v52-card h3{font-size:15px;margin:0 0 14px;color:#182b49}.v52-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.v52-card label{display:block;font-size:12px;font-weight:650;color:#33445e;margin-bottom:11px}.v52-card input:not([type=checkbox]):not([type=file]),.v52-card textarea,.v52-card select{display:block;width:100%;border:1px solid #ced8e6;border-radius:9px;background:#fff;padding:10px;margin-top:6px;color:#17243a}.v52-card input[type=file]{width:100%;margin:10px 0}.v52-between{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:8px}.v52-between h3{margin:0}.v52-btn{background:white;border:1px solid #cbd5e1;border-radius:9px;padding:9px 13px;font-weight:650;color:#263a5b;cursor:pointer}.v52-btn.primary{color:white;background:#275dd5;border-color:#275dd5}.v52-btn:disabled{opacity:.6;cursor:not-allowed}.v52-item{padding:15px;border:1px solid #dbe4f1;border-radius:12px;margin:13px 0;background:#fbfcff}.v52-check{display:flex!important;gap:9px;align-items:center;font-size:13px!important}.v52-design{padding:11px;border-radius:10px;background:#eef4ff}.v52-design[hidden]{display:none}.v52-sub{font-size:12px;color:#63748c;line-height:1.5}.v52-preview{border:1px dashed #b7c8df;border-radius:10px;padding:12px}.v52-gallery{display:grid;grid-template-columns:repeat(auto-fill,minmax(100px,1fr));gap:9px}.v52-photo{border:1px solid #dbe4f1;border-radius:9px;overflow:hidden;background:white;padding:5px}.v52-photo img{width:100%;height:95px;object-fit:cover;border-radius:5px}.v52-photo small{display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.v52-photo button,.v52-doc button{border:none;background:none;color:#aa3344;cursor:pointer}.v52-doc{display:flex;justify-content:space-between;gap:10px;padding:9px;border-bottom:1px solid #e5eaf1;font-size:12px;overflow-wrap:anywhere}.v52-footer{display:flex;justify-content:flex-end;gap:10px;padding-top:13px;border-top:1px solid #e6ecf4}.v52-error{background:#fff1f2;color:#9f1239;border:1px solid #fecdd3;padding:12px;border-radius:9px;margin-bottom:15px}.v52-error[hidden],.v52-saved[hidden],.v52-:scope[hidden]{display:none}.v52-saved{padding:26px}.v52-saved li{padding:5px}.v52-dialog .sjr-modal-content{display:none}@media(max-width:850px){.v52-columns,.v52-grid{grid-template-columns:1fr}.v52-dialog{width:98vw!important}.v52-:scope{padding:12px}}
/* SJR V5.2.1: make multi-item form scroll inside the modal. */
.v52-dialog{height:min(92dvh,950px)!important;max-height:calc(100dvh - 24px)!important;display:flex!important;flex-direction:column!important;overflow:hidden!important}
.v52-dialog>.sjr-modal-header{flex:0 0 auto!important}
.v52-dialog>.v52-:scope{flex:1 1 auto!important;min-height:0!important;overflow-y:auto!important;overflow-x:hidden!important;overscroll-behavior:contain;-webkit-overflow-scrolling:touch;scrollbar-gutter:stable}
.v52-dialog>.v52-saved{flex:1 1 auto;min-height:0;overflow-y:auto;overscroll-behavior:contain}
.v52-dialog .v52-footer{position:sticky;bottom:-20px;z-index:2;background:#fff;padding:14px 0 10px}
@media(max-width:850px){.v52-dialog{height:calc(100dvh - 16px)!important;max-height:calc(100dvh - 16px)!important}.v52-dialog>.v52-:scope{padding-bottom:18px}}


/* V5.3: presentation only; existing input names, API and upload flow unchanged */
.v52-dialog{width:min(1280px,96vw)!important}
.v52-:scope{scrollbar-gutter:stable;padding:18px 22px}
.v52-columns{grid-template-columns:minmax(0,1.75fr) minmax(270px,.85fr);align-items:start;gap:15px}
.v52-card{padding:16px;margin-bottom:12px}
.v52-item{padding:0;margin:10px 0;overflow:hidden;background:#fff}
.v53-item-head{display:flex;align-items:center;gap:8px;padding:9px 12px;background:#f8faff}
.v53-toggle{display:flex;align-items:center;justify-content:space-between;flex:1;min-width:0;gap:10px;border:0;background:transparent;text-align:left;color:#213451;cursor:pointer;padding:6px 3px}
.v53-head-label{display:flex;flex-direction:column;min-width:0;gap:4px}
.v53-item-summary{font-size:11px;color:#7b8ca3;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:100%;font-weight:500}
.v53-chevron{color:#4774b4;font-size:21px;line-height:1;transform:rotate(180deg);transition:transform .15s}
.v53-collapsed .v53-chevron{transform:rotate(0)}
.v53-item-fields{padding:14px}
.v53-collapsed .v53-item-fields{display:none}
.v52-preview{background:#f9fbff;padding:14px;position:relative}
.v52-preview strong:before{content:'▧';color:#3978df;margin-right:9px;font-size:19px}
.v52-preview .v52-file-input{border:1px solid #d4e1f3;border-radius:9px;padding:9px;background:#fff;font-size:12px}
.v52-preview .v52-file-input::file-selector-button{border:0;border-radius:7px;background:#e8f1ff;color:#2457a6;padding:8px 11px;font-weight:700;margin-right:9px;cursor:pointer}
.v52-gallery{margin-top:10px}
.v52-card h3{margin-bottom:12px}
.v52-card textarea{min-height:65px}
@media(max-width:850px){.v52-columns{grid-template-columns:1fr}.v52-dialog{width:min(97vw,760px)!important}}
@media(max-width:500px){.v52-:scope{padding:12px}.v53-item-head{padding:8px}.v53-item-fields{padding:11px}.v53-item-summary{max-width:210px}}


/* Only New Job multi-item dialog. No changes to workspace or backend. */
.v52-dialog{font-size:12px;line-height:1.45}
.v52-dialog .sjr-modal-header h2{font-size:19px!important;line-height:1.25!important;letter-spacing:-.3px}
.v52-dialog .sjr-modal-header p{font-size:11px!important;line-height:1.5}
.v52-dialog .v52-card h3{font-size:13px!important;line-height:1.4}
.v52-dialog .v52-card label{font-size:11px!important;line-height:1.4}
.v52-dialog .v52-card input:not([type=checkbox]):not([type=file]),
.v52-dialog .v52-card textarea,
.v52-dialog .v52-card select{font-size:12px!important;line-height:1.4}
.v52-dialog .v52-btn,
.v52-dialog .v53-toggle,
.v52-dialog .v52-photo button,
.v52-dialog .v52-doc button{font-size:12px!important;line-height:1.4!important;font-weight:650}
.v52-dialog .v53-item-head .v52-item-title{font-size:12px!important;line-height:1.4}
.v52-dialog .v52-sub,
.v52-dialog .v52-card p,
.v52-dialog .v52-doc{font-size:11px!important;line-height:1.55}
.v52-dialog .v52-check{font-size:11px!important}
.v52-dialog .v52-file-input,
.v52-dialog .v52-file-input::file-selector-button{font-size:11px!important;line-height:1.4}
.v52-dialog .v52-footer .v52-btn{font-size:12px!important}
.v52-dialog .v52-error,.v52-dialog .v52-saved{font-size:12px}


/* SJR New Job V5.3.4: scoped visual adjustments. */
.v52-dialog .v534-section-heading{display:flex;align-items:center;gap:10px;line-height:1.35;min-height:36px}
.v52-dialog .v534-section-icon,.v52-dialog .v534-icon{display:inline-flex;align-items:center;justify-content:center;flex:none;width:36px;height:36px;border-radius:50%;background:#eff6ff;border:1px solid #b9d6ff;color:#2563eb}
.v52-dialog .v534-section-icon svg,.v52-dialog .v534-icon svg{width:18px;height:18px;stroke-width:1.9}
.v52-dialog .v532-attachments .sjr-attachment-head,.v52-dialog .v532-attachments .sjr-file-table-header{display:flex;align-items:center;gap:10px}
.v52-dialog .v534-designer-zone{margin-top:14px}
.v52-dialog .v534-designer-zone .v52-check{margin:0;display:flex;align-items:center;gap:7px}
.v52-dialog .v534-designer-zone .v52-design:not([hidden]){margin-top:12px}
.v52-dialog .v534-designer-zone .v52-design[hidden]{display:none!important}


/* Only for Marketing New Job multi-item modal. */
.v52-dialog #sjrV52Details[hidden]{display:none!important;visibility:hidden!important;position:absolute!important}
.v52-dialog .v532-rich-block .sjr-editor{border:1px solid #d4e0ee;border-radius:11px;overflow:hidden}
.v52-dialog .v532-rich-block .sjr-editor-area{min-height:135px;max-height:250px;padding:12px 14px}
.v52-dialog .v532-rich-block .sjr-editor-toolbar button{white-space:nowrap}
.v52-dialog .v532-rich-block .sjr-editor-toolbar button:focus-visible,.v52-dialog .v532-rich-block .sjr-editor-toolbar select:focus-visible{outline:2px solid #3c7be9;outline-offset:2px}
.v52-dialog .v532-attachments .sjr-doc-icon{display:inline-flex;align-items:center;justify-content:center;flex:0 0 33px}
.v52-dialog .v532-attachments .sjr-upload-icon{display:flex;align-items:center;justify-content:center;color:#3275e0}
.v52-dialog .v532-attachments .sjr-upload-area:focus-visible{outline:3px solid #7caff7;outline-offset:2px}
.v52-dialog .v52-preview strong:before{content:none!important;display:none!important}
.v52-dialog .v533-preview-title{display:flex;align-items:center;gap:8px;font-size:12px;color:#243a5b}
.v52-dialog .v533-preview-title svg{color:#3479db;flex-shrink:0}
.v52-dialog .v52-preview .v52-file-input{width:100%;margin:12px 0 0;padding:10px;border:1.5px dashed #abc8f7;border-radius:9px;background:#f6f9ff;max-width:100%;color:#57708e;cursor:pointer}
.v52-dialog .v52-preview .v52-file-input::file-selector-button{background:#e5efff;color:#245baa;border:1px solid #cedffc;font-size:11px;border-radius:7px}
/* Attachment list: cards at narrow side-column widths so long names never compress actions. */
.v52-dialog .v532-attachments .sjr-file-table-scroll{border:0;overflow:visible;max-width:100%}
.v52-dialog .v532-attachments .sjr-file-table{min-width:0!important;width:100%;display:block;border:0;background:transparent}
.v52-dialog .v532-attachments .sjr-file-table thead{display:none}
.v52-dialog .v532-attachments .sjr-file-table tbody{display:flex;flex-direction:column;gap:9px;width:100%}
.v52-dialog .v532-attachments .sjr-file-table tr{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:4px 10px;border:1px solid #dfe8f4;border-radius:9px;background:#fafcff;padding:10px 11px;align-items:start}
.v52-dialog .v532-attachments .sjr-file-table td{display:block;max-width:none!important;min-width:0;padding:0!important;border:0!important;overflow-wrap:anywhere;word-break:normal;font-size:11px;line-height:1.5}
.v52-dialog .v532-attachments .sjr-file-table td:nth-child(1){display:none}
.v52-dialog .v532-attachments .sjr-file-table td:nth-child(2){grid-column:1;grid-row:1;font-weight:650;color:#233b5b}
.v52-dialog .v532-attachments .sjr-file-table td:nth-child(3){grid-column:1;grid-row:2;display:inline;color:#6b7d96}
.v52-dialog .v532-attachments .sjr-file-table td:nth-child(3):after{content:' · '}
.v52-dialog .v532-attachments .sjr-file-table td:nth-child(4){grid-column:1;grid-row:3;color:#6b7d96}
.v52-dialog .v532-attachments .sjr-file-table td:nth-child(5){grid-column:1;grid-row:4;color:#647997}
.v52-dialog .v532-attachments .sjr-file-table td:nth-child(5):not(:empty):before{content:'Catatan: ';font-weight:650}
.v52-dialog .v532-attachments .sjr-file-table td:nth-child(6){grid-column:2;grid-row:1 / span 4;align-self:start}
.v52-dialog .v532-attachments .sjr-file-table td.sjr-file-empty{grid-column:1/-1;display:block;font-weight:400}
.v52-dialog .v532-remove{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;padding:0;border:1px solid #e4cbd1;border-radius:8px;color:#ad3347;background:#fff}
.v52-dialog .v532-remove:hover{background:#fff0f2}


/* Rich text toolbar, adapted to approved reference and scoped to New Job modal only. */
.v52-dialog .v535-toolbar{position:relative;display:flex;align-items:center;justify-content:flex-start;flex-wrap:wrap;gap:3px;padding:7px 9px;background:#f6f8fc;border-bottom:1px solid #dae4f2}
.v52-dialog .v535-toolbar select{flex:0 0 136px;max-width:136px;min-height:34px;border:1px solid #d2dfef;border-radius:8px;background:#fff;color:#213c65;font-size:12px}
.v52-dialog .v535-toolbar button.v535-tool{width:32px;height:32px;min-height:32px;display:inline-flex;align-items:center;justify-content:center;padding:5px;border:0;border-radius:7px;background:transparent;color:#344e70;font-size:15px;line-height:1;transition:background .12s}
.v52-dialog .v535-toolbar button.v535-tool:hover{background:#e7eefb;color:#2563eb}
.v52-dialog .v535-toolbar .v535-separator{height:22px;width:1px;background:#d7e0ee;margin:0 4px}
.v52-dialog .v535-toolbar .v535-color-button{width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;border-radius:7px;position:relative;cursor:pointer}
.v52-dialog .v535-toolbar .v535-color-button:hover{background:#e7eefb}
.v52-dialog .v535-toolbar .v535-color-dot{display:block;width:19px;height:19px;border-radius:50%;background:#687ee7;box-shadow:inset 0 0 0 1px #c9d4f7}
.v52-dialog .v535-toolbar input[type=color]{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer;padding:0}
.v52-dialog .v535-toolbar .v535-emoji-panel{position:absolute;z-index:30;top:100%;right:5px;display:flex;gap:3px;padding:6px;border:1px solid #d6e3f5;background:#fff;border-radius:9px;box-shadow:0 8px 20px #20385420}
.v52-dialog .v535-toolbar .v535-emoji-panel[hidden]{display:none!important}
.v52-dialog .v535-toolbar .v535-emoji-panel button{font-size:18px;background:#fff;border:0;padding:5px;border-radius:5px;cursor:pointer}
.v52-dialog .v535-toolbar .v535-emoji-panel button:hover{background:#edf4ff}
.v52-dialog .v535-rich-editor code{background:#eef2f9;border-radius:3px;padding:1px 3px;font-family:ui-monospace,SFMono-Regular,monospace}
@media (max-width:800px){.v52-dialog .v535-toolbar select{flex-basis:105px;max-width:105px}.v52-dialog .v535-toolbar .v535-separator{margin:0 2px}}


/* V5.3.6: compact but legible editing toolbar; visual-only changes. */
.v52-dialog .v532-rich-block .sjr-editor.v535-rich-editor{border:1px solid #cbdaf0;border-radius:11px;overflow:hidden;background:#fff;box-shadow:0 1px 2px rgba(21,48,88,.04)}
.v52-dialog .v535-rich-editor .v535-toolbar{display:flex;align-items:center;justify-content:space-between;flex-wrap:nowrap;gap:5px;padding:8px 10px;background:#f3f6fc;min-height:52px;overflow:visible}
.v52-dialog .v535-rich-editor .v535-toolbar select{flex:0 0 145px;width:145px!important;max-width:145px;height:36px!important;min-height:36px!important;padding:0 10px!important;font-size:12px!important;border-radius:8px;border:1px solid #d2dfef;background:#fff}
.v52-dialog .v535-rich-editor .v535-toolbar button.v535-tool{flex:0 0 35px;width:35px!important;min-width:35px;max-width:35px;height:35px!important;min-height:35px!important;padding:0!important;border-radius:7px;background:transparent;color:#324c70;display:inline-flex;align-items:center;justify-content:center;font-size:17px!important;font-weight:500;line-height:1}
.v52-dialog .v535-rich-editor .v535-toolbar button.v535-tool svg{width:19px;height:19px;display:block;stroke-width:1.9}
.v52-dialog .v535-rich-editor .v535-toolbar button.v535-tool:hover,.v52-dialog .v535-rich-editor .v535-toolbar button.v535-tool:focus-visible{background:#e4edff;color:#1d5fd3;outline:none;box-shadow:inset 0 0 0 1px #c3d7f9}
.v52-dialog .v535-rich-editor .v535-toolbar .v535-separator{flex:0 0 1px;width:1px;height:22px;margin:0 3px;background:#d5dfee}
.v52-dialog .v535-rich-editor .v535-toolbar .v535-color-button{flex:0 0 35px;width:35px;height:35px;border-radius:7px}
.v52-dialog .v535-rich-editor .v535-toolbar .v535-color-dot{width:17px;height:17px;border:2px solid #fff;box-shadow:0 0 0 1px #b7c8e3}
.v52-dialog .v535-rich-editor .sjr-editor-area{min-height:166px;padding:15px 16px!important;font-size:13px!important;line-height:1.65;outline:none;color:#1b3151}
.v52-dialog .v535-rich-editor .sjr-editor-area:focus{box-shadow:inset 0 0 0 1px #91b8f1}
.v52-dialog .v532-rich-block .sjr-editor-foot{margin-top:6px;color:#788aa8;font-size:11px}
@media(max-width:1050px){.v52-dialog .v535-rich-editor .v535-toolbar{justify-content:flex-start;flex-wrap:wrap;gap:4px}.v52-dialog .v535-rich-editor .v535-toolbar select{flex-basis:135px;width:135px!important}}
@media(max-width:580px){.v52-dialog .v535-rich-editor .v535-toolbar{padding:7px}.v52-dialog .v535-rich-editor .v535-toolbar button.v535-tool{flex-basis:32px;width:32px!important;min-width:32px;height:32px!important;min-height:32px!important}.v52-dialog .v535-rich-editor .v535-toolbar .v535-separator{margin:0 1px}}


/* V5.3.7: compact 16px icon sizing and true vertical centering of color control. */
.v52-dialog .v535-rich-editor .v535-toolbar{
  justify-content:flex-start!important;align-items:center!important;
  flex-wrap:wrap!important;column-gap:3px!important;row-gap:3px!important;
  padding:6px 8px!important;min-height:44px!important;
}
.v52-dialog .v535-rich-editor .v535-toolbar select{
  flex:0 0 132px!important;width:132px!important;max-width:132px!important;
  height:32px!important;min-height:32px!important;padding:0 9px!important;
}
.v52-dialog .v535-rich-editor .v535-toolbar button.v535-tool{
  flex:0 0 30px!important;width:30px!important;min-width:30px!important;
  max-width:30px!important;height:30px!important;min-height:30px!important;
  padding:0!important;margin:0!important;font-size:13px!important;
  line-height:1!important;display:inline-flex!important;
  align-items:center!important;justify-content:center!important;
}
.v52-dialog .v535-rich-editor .v535-toolbar button.v535-tool svg{
  width:16px!important;height:16px!important;stroke-width:1.85!important;
  display:block!important;flex:none!important;
}
.v52-dialog .v535-rich-editor .v535-toolbar .v535-separator{
  flex:0 0 1px!important;height:18px!important;margin:0 4px!important;
  align-self:center!important;
}
/* The color control is a label, unlike the other toolbar buttons: override form-label rules. */
.v52-dialog .v535-rich-editor .v535-toolbar label.v535-color-button{
  box-sizing:border-box!important;flex:0 0 30px!important;
  width:30px!important;min-width:30px!important;max-width:30px!important;
  height:30px!important;min-height:30px!important;margin:0!important;
  padding:0!important;display:inline-flex!important;flex-direction:row!important;
  align-items:center!important;justify-content:center!important;
  line-height:1!important;vertical-align:middle!important;align-self:center!important;
  position:relative!important;
}
.v52-dialog .v535-rich-editor .v535-toolbar label.v535-color-button .v535-color-dot{
  box-sizing:border-box!important;position:static!important;display:block!important;
  width:15px!important;height:15px!important;min-width:15px!important;
  min-height:15px!important;margin:0!important;flex:0 0 15px!important;
  border:2px solid #fff!important;border-radius:50%!important;
  box-shadow:0 0 0 1px #b7c8e3!important;
}
.v52-dialog .v535-rich-editor .v535-toolbar label.v535-color-button input[type=color]{
  position:absolute!important;inset:0!important;width:100%!important;height:100%!important;
  opacity:0!important;cursor:pointer!important;margin:0!important;padding:0!important;
}
@media(max-width:580px){.v52-dialog .v535-rich-editor .v535-toolbar select{flex-basis:110px!important;width:110px!important;max-width:110px!important}}


/* V5.3.8: consistent inset chevrons for select controls inside New Job only.
   Explicit SVG avoids native platform arrows ignoring CSS background-position. */
.v52-dialog .v52-card select,
.v52-dialog .v535-rich-editor .v535-toolbar select{
  appearance:none!important;
  -webkit-appearance:none!important;
  -moz-appearance:none!important;
  padding-right:38px!important;
  background-color:#fff!important;
  background-image:url("data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20width='14'%20height='14'%20viewBox='0%200%2014%2014'%20fill='none'%3E%3Cpath%20d='m3.5%205.25%203.5%203.5%203.5-3.5'%20stroke='%233C5474'%20stroke-width='1.6'%20stroke-linecap='round'%20stroke-linejoin='round'/%3E%3C/svg%3E")!important;
  background-repeat:no-repeat!important;
  background-size:14px 14px!important;
  background-position:right 15px center!important;
}
/* Keep the toolbar dropdown compact while preserving the arrow inset. */
.v52-dialog .v535-rich-editor .v535-toolbar select{
  padding-left:10px!important;
  padding-right:34px!important;
  background-position:right 13px center!important;
}


/* V5.3.9: match Project document upload border to Item preview outer border. */
.v52-dialog .v532-attachments .sjr-upload-area{
  border:1px dashed #b7c8df;
  border-radius:10px;
  background:#f9fbff;
  box-shadow:none;
}
.v52-dialog .v532-attachments .sjr-upload-area:hover{
  border-color:#93b3e1;
  background:#f5f9ff;
}


/* SJR V5.4 — read-only multi-item project detail; scoped visual styles. */
.sjr-v54-summary{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin:0 0 17px}
.sjr-v54-chip{display:inline-flex;align-items:center;gap:6px;padding:6px 10px;background:#fff7e9;color:#9a6000;border:1px solid #f3dfb8;border-radius:999px;font-size:12px;font-weight:700}
.sjr-v54-item{border:1px solid #dfe9f7;border-radius:13px;overflow:hidden;margin:0 0 12px;background:#fff}
.sjr-v54-item-head{padding:13px 16px;display:flex;align-items:center;justify-content:space-between;gap:10px;background:#f7faff}
.sjr-v54-item-head strong{font-size:13px;color:#1c3354}.sjr-v54-item-head small{display:block;margin-top:4px;color:#657c9b;font-size:11px}
.sjr-v54-item-:scope{padding:14px 16px}.sjr-v54-state{font-size:11px;font-weight:750;border-radius:999px;padding:6px 9px;white-space:nowrap;background:#e8f8f0;color:#157a4b}.sjr-v54-state.need{background:#fff1db;color:#9d6205}
.sjr-v54-previews{display:flex;gap:10px;flex-wrap:wrap;margin-top:10px}.sjr-v54-preview{display:block;width:140px;max-width:100%;text-decoration:none;color:#446080}
.sjr-v54-preview img{width:140px;height:105px;display:block;object-fit:cover;border:1px solid #dce8f8;border-radius:9px;background:#f1f5fa}
.sjr-v54-preview span{display:block;font-size:10px;margin-top:5px;line-height:1.4;overflow-wrap:anywhere}
.sjr-v54-designer{border-top:1px solid #e8eef8;margin-top:14px;padding-top:12px}.sjr-v54-designer h4{font-size:12px;margin:0 0 6px}.sjr-v54-designer p{font-size:12px;line-height:1.6;white-space:pre-wrap;overflow-wrap:anywhere;margin:0 0 7px}
.sjr-v54-muted{color:#72849f;font-size:12px}.sjr-v54-notice{padding:12px 14px;border-radius:10px;border:1px solid #d9e6f9;background:#f3f8ff;color:#315b94;font-size:12px;line-height:1.5}
.sjr-v54-file{padding:11px 0;border-bottom:1px solid #edf1f7;display:flex;justify-content:space-between;gap:10px;align-items:center}.sjr-v54-file:last-child{border-bottom:0}
.sjr-v54-file b{display:block;font-size:12px;overflow-wrap:anywhere}.sjr-v54-file small{display:block;color:#7789a3;font-size:11px;line-height:1.5;margin-top:3px}.sjr-v54-file a{color:#245fc1;white-space:nowrap;font-size:12px}
@media(max-width:670px){.sjr-v54-item-head{align-items:flex-start}.sjr-v54-preview,.sjr-v54-preview img{width:115px}.sjr-v54-preview img{height:90px}}

/* V5.4.1 Marketing Detail — visual refinement (read only). */
.sjr-v541-info{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:0;margin:4px 0 22px;border-bottom:1px solid #e7edf5}
.sjr-v541-info-cell{padding:5px 16px 15px 0;min-width:0}
.sjr-v541-info-cell:not(:first-child){padding-left:17px;border-left:1px solid #e9eef7}
.sjr-v541-info-cell small{font-size:11px;color:#7b8ca6;display:block;margin-bottom:6px}
.sjr-v541-info-cell strong{font-size:13px;font-weight:700;color:#213556;overflow-wrap:anywhere}
.sjr-v541-brief-label{font-size:13px;font-weight:750;color:#213556;margin:0 0 11px}
.sjr-v541-brief-:scope{border-left:3px solid #89b5fb;padding:7px 0 7px 16px;background:none;color:#263853;line-height:1.75;font-size:13px;white-space:pre-wrap;overflow-wrap:anywhere}
.sjr-v541-brief-:scope a{color:#245ed7;text-decoration:underline;text-underline-offset:2px}
.sjr-v541-brief-note{font-size:11px;color:#8292a8;margin-top:10px}
.sjr-v541-item-list{display:grid;gap:12px;margin-top:14px}
.sjr-v541-item{border:1px solid #dfe8f6;border-radius:13px;background:#fff;overflow:hidden}
.sjr-v541-item[open]{border-color:#c8dafa;box-shadow:0 3px 10px rgba(36,80,135,.035)}
.sjr-v541-item>summary{list-style:none;cursor:pointer;display:flex;align-items:center;gap:13px;padding:14px 15px;background:#fff}
.sjr-v541-item>summary::-webkit-details-marker{display:none}
.sjr-v541-cover{width:74px;height:64px;flex:0 0 74px;border:1px solid #e1eaf7;border-radius:10px;background:#f4f7fc;object-fit:cover}
.sjr-v541-cover-empty{display:grid;place-items:center;color:#91a5c2;font-size:22px}
.sjr-v541-ident{flex:1;min-width:0}
.sjr-v541-ident .index{font-size:10px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#7790b1}
.sjr-v541-ident strong{display:block;font-size:14px;color:#172e50;margin:3px 0 6px;line-height:1.2}
.sjr-v541-meta{display:flex;gap:6px 12px;flex-wrap:wrap;font-size:11px;color:#647d9c}
.sjr-v541-side{display:flex;align-items:flex-end;flex-direction:column;gap:8px}
.sjr-v541-status{font-size:10px;font-weight:750;border-radius:999px;padding:5px 9px;background:#e8f7ef;color:#14784a;white-space:nowrap}
.sjr-v541-status.need{background:#fff1db;color:#9d6205}
.sjr-v541-expand{color:#4c79b5;font-size:11px;white-space:nowrap}
.sjr-v541-item[open] .sjr-v541-expand::before{content:'Sembunyikan · '}
.sjr-v541-item:not([open]) .sjr-v541-expand::before{content:'Lihat detail · '}
.sjr-v541-details{border-top:1px solid #e8eef8;padding:15px 16px 17px;background:#fafcff}
.sjr-v541-detail-title{font-size:11px;font-weight:750;color:#5b7292;margin:0 0 9px}
.sjr-v541-gallery{display:flex;gap:11px;flex-wrap:wrap}
.sjr-v541-shot{display:block;width:160px;max-width:100%;color:#547196;text-decoration:none}
.sjr-v541-shot img{display:block;width:160px;height:112px;object-fit:cover;border:1px solid #dce6f6;border-radius:9px;background:#fff}
.sjr-v541-shot small{font-size:10px;overflow-wrap:anywhere;display:block;line-height:1.5;margin-top:5px}
.sjr-v541-designer-box{background:#fff;border:1px solid #e5ecf7;border-radius:10px;padding:13px 14px;margin-top:14px}
.sjr-v541-designer-box p{font-size:12px;white-space:pre-wrap;line-height:1.65;margin:6px 0 10px;color:#253a5c}
.sjr-v541-designer-box .sjr-v541-design-foot{display:flex;gap:10px;flex-wrap:wrap;font-size:11px;color:#617998}
.sjr-v541-design-label{font-weight:750;font-size:12px;color:#243956}
.sjr-v541-no-designer{font-size:11px;color:#577b69;margin-top:12px}
.sjr-v541-counter{display:flex;gap:8px;flex-wrap:wrap;font-size:11px;color:#607896;margin:10px 0 0}
.sjr-v541-counter span{background:#f2f6fc;border-radius:7px;padding:6px 9px}
@media(max-width:1150px){.sjr-v541-info{grid-template-columns:repeat(2,minmax(0,1fr))}.sjr-v541-info-cell:nth-child(3){border-left:0;padding-left:0}}
@media(max-width:600px){.sjr-v541-info{grid-template-columns:1fr}.sjr-v541-info-cell:not(:first-child){border-left:0;padding-left:0}.sjr-v541-item>summary{gap:8px;padding:10px}.sjr-v541-cover{width:58px;height:56px;flex-basis:58px}.sjr-v541-side{max-width:120px}.sjr-v541-status{white-space:normal;text-align:center}.sjr-v541-shot,.sjr-v541-shot img{width:125px}}

.sjr-v552-form{display:grid;gap:10px;margin:12px 0 18px;padding:16px;border:1px solid #dbe6f5;border-radius:12px;background:#f8fbff}.sjr-v552-form input[type=file],.sjr-v552-form textarea{width:100%;border:1px solid #ccd9eb;border-radius:9px;padding:10px;background:white;font:inherit}.sjr-v552-form textarea{resize:vertical;min-height:80px}.sjr-v552-actions{display:flex;gap:9px;justify-content:flex-end;flex-wrap:wrap}.sjr-v552-error{color:#ae1239;background:#fff0f3;padding:10px;border-radius:8px}.sjr-v552-sent{padding:12px;background:#e7f5ed;border-radius:9px;color:#146c42}.sjr-v552-version{border:1px solid #dce6f4;border-radius:10px;padding:12px;margin:10px 0}.sjr-v552-version>p{white-space:pre-wrap}.sjr-v552-file{display:flex;gap:12px;align-items:center;justify-content:space-between;padding:9px 0;border-top:1px solid #edf2f7;overflow-wrap:anywhere}.sjr-v552-file>a{flex-shrink:0}.sjr-v552-form [hidden]{display:none!important}

.sjr-v554-revision-alert{background:#fff5e7;border:1px solid #f2d49d;color:#81520a;padding:12px 14px;border-radius:9px;margin:10px 0;font-size:12px}.sjr-v554-revision-alert p{white-space:pre-wrap;margin:6px 0 0}.sjr-v554-review{border-top:1px solid #e4ecf8;margin-top:16px;padding-top:14px;color:#213556}
.sjr-v554-review>h3{font-size:13px;margin:0 0 12px;color:#18355b}
.sjr-v554-version{border:1px solid #dce6f5;border-radius:10px;overflow:hidden;margin:10px 0;background:#fff}
.sjr-v554-version-head{background:#f1f6fd;padding:10px 12px;font-size:12px}
.sjr-v554-version>p{padding:0 12px;white-space:pre-wrap;font-size:12px}
.sjr-v554-file{padding:10px 12px;border-top:1px solid #e9eff8;display:flex;gap:12px;justify-content:space-between;align-items:center;font-size:11px;overflow-wrap:anywhere}
.sjr-v554-file a{color:#1e5bd4;white-space:nowrap}
.sjr-v554-note{margin:0 12px 12px;background:#f2f7fe;padding:10px 12px;border-radius:8px;font-size:12px}
.sjr-v554-note p{white-space:pre-wrap;margin:6px 0 0}
.sjr-v554-form{display:grid;gap:9px;margin-top:15px}
.sjr-v554-form label{font-size:12px;font-weight:700}
.sjr-v554-form textarea{display:block;width:100%;background:#fff;border:1px solid #cddcf0;border-radius:9px;padding:11px 12px;font:inherit;font-size:12px;resize:vertical}
.sjr-v554-actions{display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap}
.sjr-v554-hint{font-size:11px;color:#647b9b;line-height:1.6}
.sjr-v554-error{font-size:12px;color:#aa183b;background:#fff0f3;padding:9px;border-radius:7px}

.sjr-v555-active{border:1px solid #cfdef4;border-radius:12px;background:#f7faff;padding:16px;margin:14px 0 18px;display:grid;gap:12px}.sjr-v555-head{display:flex;align-items:center;justify-content:space-between;gap:12px}.sjr-v555-head h3{margin:4px 0 0;font-size:15px;color:#193251}.sjr-v555-overline{font-size:10px;letter-spacing:.1em;font-weight:750;color:#40659d}.sjr-v555-pill{border-radius:999px;background:#fff1d9;color:#9a5700;padding:6px 12px;font-size:11px;font-weight:700}.sjr-v555-help{font-size:12px;line-height:1.55;margin:0;color:#587092}.sjr-v555-files{border:1px solid #d8e4f4;border-radius:9px;background:white;padding:5px 12px}.sjr-v555-files .sjr-v552-file:last-child{border-bottom:0}.sjr-v555-note{border:1px solid #d8e4f4;border-radius:9px;background:white;padding:12px;white-space:pre-wrap;margin:0;color:#183252}.sjr-v555-send{margin:0}.sjr-v555-editor .sjr-v555-head{margin-bottom:5px}.sjr-v555-history-title{margin:20px 0 8px}.sjr-v555-active .sjr-v552-error[hidden]{display:none!important}@media(max-width:640px){.sjr-v555-head{align-items:flex-start;flex-wrap:wrap}.sjr-v555-active{padding:12px}}

/* SJR_V556_ATTACHMENT_TABLE: draft mutable; sent versions read-only */
.sjr-v556-scroll{overflow-x:auto;width:100%;border:1px solid #dbe6f4;border-radius:10px;background:#fff;margin:9px 0 14px}
.sjr-v556-table{border-collapse:collapse;width:100%;min-width:700px;font-size:11px;color:#263b5a}
.sjr-v556-table th{background:#f1f5fb;color:#617898;font-weight:750;text-align:left;padding:12px 10px;border-bottom:1px solid #dbe6f4;white-space:nowrap}
.sjr-v556-table td{padding:10px;border-bottom:1px solid #e5edf7;vertical-align:middle}
.sjr-v556-table tr:last-child td{border-bottom:0}
.sjr-v556-table th:first-child,.sjr-v556-table td:first-child{width:38px;text-align:center}
.sjr-v556-table th:last-child,.sjr-v556-table td:last-child{width:83px;text-align:center}
.sjr-v556-name{display:flex;align-items:center;gap:8px;min-width:175px;max-width:320px}
.sjr-v556-name strong{overflow-wrap:anywhere;font-weight:700;font-size:11px}
.sjr-v556-type{flex:none;min-width:34px;height:32px;padding:0 5px;border-radius:8px;display:grid;place-items:center;background:#e9f1ff;color:#2868b7;font-size:9px;font-weight:800}
.sjr-v556-type.type-pdf{color:#c74753;background:#fff0f0}.sjr-v556-type.type-zip{color:#7554bb;background:#f2ecff}
.sjr-v556-actions{display:flex;align-items:center;justify-content:center;gap:5px}
.sjr-v556-icon{display:inline-grid;place-items:center;width:30px;height:30px;border:1px solid #d9e5f6;border-radius:8px;background:white;color:#2865b8;cursor:pointer;padding:0;text-decoration:none}
.sjr-v556-icon:hover{background:#edf4ff}.sjr-v556-icon.danger{color:#c23d52}.sjr-v556-icon.danger:hover{background:#fff0f3;border-color:#f0bac4}.sjr-v556-icon:disabled{opacity:.4;cursor:wait}


/* V5.5.7: breathing room for read-only attachment tables in sent versions only. */
.sjr-v553-design-workspace .sjr-v552-version > .sjr-v556-scroll {
  width: auto;
  margin: 12px 14px 16px;
}
@media (max-width: 640px) {
  .sjr-v553-design-workspace .sjr-v552-version > .sjr-v556-scroll {
    margin-left: 12px;
    margin-right: 12px;
  }
}


details.sjr-v541-item[open] > summary > img.sjr-v541-cover { display: none !important; }


/* SJR_V52_MODAL_FOOTER_FIX_20261125 */

/* Desktop: modal tetap berada dalam batas layar */
.sjr-modal-backdrop#sjrModalBackdrop {
    overflow: hidden;
}

.sjr-modal-dialog.v52-dialog {
    min-height: 0 !important;
    overflow: hidden !important;
}

/* Form menjadi area scroll utama */
.v52-dialog > .v52-body {
    min-height: 0 !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    overscroll-behavior: contain;
    -webkit-overflow-scrolling: touch;
}

/* Header selalu terlihat */
.v52-dialog > .sjr-modal-header {
    flex: 0 0 auto !important;
}

/* Footer dan tombol selalu terlihat */
.v52-dialog .v52-footer {
    position: sticky !important;
    bottom: 0 !important;
    z-index: 5 !important;
    background: #fff !important;
    margin-top: 12px;
    padding: 14px 0 10px !important;
    border-top: 1px solid #e6ecf4;
    box-shadow: 0 -7px 15px rgba(20, 40, 70, .05);
}

.v52-dialog .v52-footer .v52-btn {
    min-height: 42px;
}

/* MacBook dan tablet */
@media (min-width: 851px) {
    .sjr-modal-dialog.v52-dialog {
        width: min(1280px, 96vw) !important;
        max-height: calc(100dvh - 24px) !important;
    }
}

/* Layar kecil */
@media (max-width: 850px) {
    .sjr-modal-backdrop#sjrModalBackdrop {
        padding: 8px !important;
    }

    .sjr-modal-dialog.v52-dialog {
        width: calc(100vw - 16px) !important;
        height: calc(100dvh - 16px) !important;
        max-height: calc(100dvh - 16px) !important;
        border-radius: 14px !important;
    }

    .v52-dialog > .sjr-modal-header {
        padding: 14px 16px !important;
    }

    .v52-dialog > .v52-body {
        padding: 14px !important;
    }

    .v52-dialog .v52-footer {
        padding-bottom: max(10px, env(safe-area-inset-bottom)) !important;
        gap: 8px;
    }

    .v52-dialog .v52-footer .v52-btn {
        flex: 1;
    }
}



/* FINAL FIX V5.2.5 - NEW JOB MODAL LAYOUT */

/* Backdrop: beri ruang di semua sisi */
.sjr-modal-backdrop {
    padding: 32px !important;
    overflow-y: auto !important;
    box-sizing: border-box !important;
}

/* Ukuran dan struktur modal */
.sjr-modal-backdrop .v52-dialog {
    width: min(1380px, calc(100vw - 64px)) !important;
    max-width: 1380px !important;
    height: min(90dvh, 900px) !important;
    max-height: calc(100dvh - 64px) !important;
    min-height: 0 !important;
    display: flex !important;
    flex-direction: column !important;
    overflow: hidden !important;
    margin: auto !important;
    border-radius: 18px !important;
    box-sizing: border-box !important;
}

/* Header tidak ikut tergulung */
.sjr-modal-backdrop .v52-dialog .sjr-modal-header {
    flex: 0 0 auto !important;
    padding: 20px 26px !important;
}

/* Area formulir menjadi area scroll utama */
.sjr-modal-backdrop .v52-dialog .v52-body {
    flex: 1 1 auto !important;
    min-height: 0 !important;
    height: auto !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    padding: 22px 26px 28px !important;
    box-sizing: border-box !important;
    overscroll-behavior: contain;
    -webkit-overflow-scrolling: touch;
}

/* Jarak antar kolom dan kartu */
.sjr-modal-backdrop .v52-dialog .v52-columns {
    gap: 20px !important;
    align-items: start !important;
}

.sjr-modal-backdrop .v52-dialog .v52-card {
    padding: 20px !important;
    margin-bottom: 16px !important;
    min-width: 0 !important;
}

/* Footer tetap terlihat tanpa menutupi formulir */
.sjr-modal-backdrop .v52-dialog .v52-footer {
    position: relative !important;
    inset: auto !important;
    flex: 0 0 auto !important;
    z-index: 5 !important;
    background: #fff !important;
    border-top: 1px solid #e5ebf3 !important;
    padding: 14px 22px !important;
    margin: 0 !important;
    box-sizing: border-box !important;
}

/* Tombol footer */
.sjr-modal-backdrop .v52-dialog .v52-footer .v52-btn {
    min-height: 42px !important;
}

/* Laptop kecil dan tablet */
@media (max-width: 850px) {
    .sjr-modal-backdrop {
        padding: 12px !important;
    }

    .sjr-modal-backdrop .v52-dialog {
        width: calc(100vw - 24px) !important;
        height: calc(100dvh - 24px) !important;
        max-height: calc(100dvh - 24px) !important;
        border-radius: 14px !important;
    }

    .sjr-modal-backdrop .v52-dialog .v52-body {
        padding: 16px !important;
    }

    .sjr-modal-backdrop .v52-dialog .v52-columns {
        grid-template-columns: minmax(0, 1fr) !important;
    }

    .sjr-modal-backdrop .v52-dialog .v52-footer {
        padding: 12px 14px !important;
    }
}

/* Ponsel */
@media (max-width: 500px) {
    .sjr-modal-backdrop {
        padding: 8px !important;
    }

    .sjr-modal-backdrop .v52-dialog {
        width: calc(100vw - 16px) !important;
        height: calc(100dvh - 16px) !important;
        max-height: calc(100dvh - 16px) !important;
    }

    .sjr-modal-backdrop .v52-dialog .sjr-modal-header {
        padding: 14px 16px !important;
    }

    .sjr-modal-backdrop .v52-dialog .v52-body {
        padding: 12px !important;
    }
}



/* SJR V5.2.6 - MODAL VISUAL REFINEMENT */

/* Modal sedikit lebih lebar */
.sjr-modal-backdrop .v52-dialog {
    width: min(1380px, 92vw) !important;
    max-width: 1380px !important;
    border-radius: 18px !important;
}

/* Ruang dalam modal */
.sjr-modal-backdrop .v52-dialog .v52-body {
    padding: 22px 24px 26px !important;
}

/* Proporsi kolom dan jarak */
.sjr-modal-backdrop .v52-dialog .v52-columns {
    gap: 18px !important;
    align-items: start !important;
}

.sjr-modal-backdrop .v52-dialog .v52-columns > :last-child {
    align-self: start !important;
}

/* Kartu lebih konsisten */
.sjr-modal-backdrop .v52-dialog .v52-card {
    padding: 18px !important;
    border-radius: 14px !important;
}

/* Ringkasan tidak perlu dipaksa setinggi kolom kiri */
.sjr-modal-backdrop .v52-dialog .v52-columns > :last-child > * {
    height: auto;
    min-height: 0;
}

/* Footer lebih ringkas */
.sjr-modal-backdrop .v52-dialog .v52-footer {
    padding: 11px 20px !important;
    min-height: 58px;
}

@media (max-width: 850px) {
    .sjr-modal-backdrop .v52-dialog {
        width: calc(100vw - 24px) !important;
    }

    .sjr-modal-backdrop .v52-dialog .v52-body {
        padding: 14px !important;
    }
}


/* SJR_DESIGN_CARD_UI_V1 */
.sjr-v555-editor.sjr-modern{background:#fff;border:1px solid #d5e2f3;border-radius:14px;padding:20px;gap:14px;box-shadow:0 3px 12px #19325108}
.sjr-modern .sjr-v555-head{padding-bottom:15px;border-bottom:1px solid #e6edf7;margin-bottom:0;flex-wrap:wrap}.sjr-modern .sjr-v555-head h3{font-size:18px;margin:0}.sjr-modern-title{display:flex;align-items:center;gap:12px}.sjr-modern-icon{display:grid;place-items:center;width:42px;height:42px;border-radius:11px;background:#e7efff;color:#206bdb;flex-shrink:0}.sjr-modern-icon svg{width:23px;height:23px}.sjr-modern-sub{font-size:12px;color:#587092;margin:5px 0 0}.sjr-modern-badge{font-size:12px;font-weight:700;color:#245ca5;background:#eaf2ff;border-radius:99px;padding:7px 12px}.sjr-modern-badge.revision{background:#fff1d9;color:#925a10}
.sjr-modern .sjr-drop{position:relative;display:flex;flex-direction:column;align-items:center;gap:7px;text-align:center;padding:25px 12px;border:1.5px dashed #9ab9e7;border-radius:12px;background:#f7faff;color:#193251;cursor:pointer}.sjr-modern .sjr-drop:hover,.sjr-modern .sjr-drop.dragover,.sjr-modern .sjr-drop:focus-within{background:#edf4ff;border-color:#206bdb;outline:2px solid #206bdb33}.sjr-modern .sjr-drop input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;padding:0}.sjr-drop small,.sjr-modern-count{color:#587092;font-size:12px}.sjr-modern-link{color:#206bdb;font-weight:700;font-size:13px}.sjr-modern-label{display:flex;align-items:center;justify-content:space-between;gap:8px}.sjr-modern-list{display:grid;gap:7px}.sjr-modern-file{display:flex;align-items:center;gap:10px;padding:10px;border:1px solid #e0e9f5;border-radius:9px}.sjr-modern-file div{flex:1;min-width:0;overflow-wrap:anywhere}.sjr-modern-file small{display:block;color:#587092;margin-top:3px}.sjr-modern-file button{border:0;background:transparent;color:#a12a3a;cursor:pointer;font-size:19px;padding:6px 10px}.sjr-modern textarea{min-height:100px;line-height:1.5}.sjr-modern .sjr-v552-actions{padding-top:14px;border-top:1px solid #e6edf7}.sjr-modern .sjr-v552-actions button{display:inline-flex;align-items:center;gap:7px}.sjr-modern .sjr-v552-actions svg{width:16px;height:16px}.sjr-modern-warning{color:#a12a3a;font-size:12px;margin:0}.sjr-modern .sjr-v3-muted{margin:0}@media(max-width:640px){.sjr-v555-editor.sjr-modern{padding:13px}.sjr-modern .sjr-v552-actions button{justify-content:center;flex:1}}


/* SJR_DESIGN_TYPOGRAPHY_V2 */
.sjr-modern .sjr-v555-head h3{font-size:16px;font-weight:600;line-height:1.4}
.sjr-modern .sjr-modern-sub{font-size:12px;font-weight:400;line-height:1.5}
.sjr-modern .sjr-modern-title>.sjr-modern-icon{width:36px;height:36px}
.sjr-modern .sjr-modern-icon svg{width:20px;height:20px}
.sjr-modern .sjr-modern-badge{font-size:11px;font-weight:500}
.sjr-modern .sjr-modern-label strong,.sjr-modern label strong,.sjr-modern>strong{font-size:13px;font-weight:500}
.sjr-modern .sjr-drop{padding:22px 12px;gap:5px}
.sjr-modern .sjr-drop>strong{font-size:13px;font-weight:500}
.sjr-modern .sjr-drop>.sjr-modern-icon{width:36px;height:36px}
.sjr-modern .sjr-modern-link{font-size:12px;font-weight:500}
.sjr-modern .sjr-drop small,.sjr-modern .sjr-modern-count,.sjr-modern #sjrV552Help{font-size:11px;font-weight:400;line-height:1.5}
.sjr-modern .sjr-modern-list:empty,.sjr-modern .sjr-modern-warning:empty{display:none}
.sjr-modern .sjr-modern-file strong{font-size:12px;font-weight:400}
.sjr-modern .sjr-modern-file small{font-size:11px;font-weight:400}
.sjr-modern textarea{font-size:13px;font-weight:400;min-height:90px;line-height:1.6}
.sjr-modern .sjr-v552-actions button,.sjr-v555-active .sjr-v552-actions button{font-size:12px;font-weight:500}
.sjr-modern .sjr-v552-actions button.primary{font-weight:600}
.sjr-v555-history-title{display:flex;align-items:center;gap:9px;font-size:15px;font-weight:600;line-height:1.4}
.sjr-v555-history-title .sjr-history-icon{display:inline-grid;place-items:center;width:32px;height:32px;border-radius:8px;background:#e7efff;color:#206bdb;flex-shrink:0}
.sjr-history-icon svg{width:18px;height:18px}
.sjr-v555-history-title~.sjr-v552-version>strong{font-size:13px;font-weight:500}
.sjr-v555-history-title~.sjr-v552-version>p{font-size:13px;font-weight:400;line-height:1.6}
.sjr-v555-history-title~.sjr-v552-version .sjr-v556-table th,.sjr-v555-active .sjr-v556-table th{font-weight:500;font-size:11px}
.sjr-v555-history-title~.sjr-v552-version .sjr-v556-name strong,.sjr-v555-active .sjr-v556-name strong{font-size:12px;font-weight:400}
.sjr-v554-revision-alert>strong{font-weight:600;font-size:12px}
.sjr-v554-revision-alert>p{font-weight:400;font-size:12px}
.sjr-v555-active .sjr-v555-head h3{font-size:15px;font-weight:600}
.sjr-v555-active>strong{font-size:13px;font-weight:500}
.sjr-v555-active .sjr-v555-note{font-size:13px;font-weight:400}


/* SJR_FILETYPE_ICON_V3 */
.sjr-v555-history-title .sjr-history-icon .icon{width:18px;height:18px;stroke-width:1.8}
.sjr-v556-name{gap:10px}
.sjr-v556-type{width:36px;min-width:36px;height:36px;padding:0;border-radius:10px;display:grid;place-items:center;font-size:0;background:#eef4ff;color:#2a68b8}
.sjr-v556-type .icon{width:18px;height:18px;stroke-width:1.8}
.sjr-v556-type.type-pdf{color:#c2414d;background:#fff1f2}
.sjr-v556-type.type-zip{color:#7a4fc4;background:#f4efff}
.sjr-v556-type.type-doc,.sjr-v556-type.type-docx{color:#2b67c2;background:#eef4ff}
.sjr-v556-type.type-xls,.sjr-v556-type.type-xlsx{color:#12805c;background:#eefbf4}
.sjr-v556-type.type-ppt,.sjr-v556-type.type-pptx{color:#c56a10;background:#fff4e8}
.sjr-v556-type.type-ai,.sjr-v556-type.type-eps{color:#946200;background:#fff6df}
.sjr-v556-type.type-psd{color:#6056c8;background:#f0efff}
.sjr-v556-type.type-jpg,.sjr-v556-type.type-jpeg,.sjr-v556-type.type-png,.sjr-v556-type.type-webp{color:#14785f;background:#edf9f4}
.sjr-modern-file{align-items:center}
.sjr-modern-file .sjr-modern-icon.filetype{width:36px;height:36px;border-radius:10px;background:#eef4ff;color:#2a68b8}
.sjr-modern-file .sjr-modern-icon.filetype .icon{width:18px;height:18px;stroke-width:1.8}
.sjr-modern-file.type-pdf .sjr-modern-icon.filetype{color:#c2414d;background:#fff1f2}
.sjr-modern-file.type-zip .sjr-modern-icon.filetype{color:#7a4fc4;background:#f4efff}
.sjr-modern-file.type-doc .sjr-modern-icon.filetype,.sjr-modern-file.type-docx .sjr-modern-icon.filetype{color:#2b67c2;background:#eef4ff}
.sjr-modern-file.type-xls .sjr-modern-icon.filetype,.sjr-modern-file.type-xlsx .sjr-modern-icon.filetype{color:#12805c;background:#eefbf4}
.sjr-modern-file.type-ppt .sjr-modern-icon.filetype,.sjr-modern-file.type-pptx .sjr-modern-icon.filetype{color:#c56a10;background:#fff4e8}
.sjr-modern-file.type-ai .sjr-modern-icon.filetype,.sjr-modern-file.type-eps .sjr-modern-icon.filetype{color:#946200;background:#fff6df}
.sjr-modern-file.type-psd .sjr-modern-icon.filetype{color:#6056c8;background:#f0efff}
.sjr-modern-file.type-jpg .sjr-modern-icon.filetype,.sjr-modern-file.type-jpeg .sjr-modern-icon.filetype,.sjr-modern-file.type-png .sjr-modern-icon.filetype,.sjr-modern-file.type-webp .sjr-modern-icon.filetype{color:#14785f;background:#edf9f4}

/* SJR_EXPLICIT_BOOTSTRAP_ICONS_V4 */
.sjr-detail-v44.sjr-v553-design-workspace{box-sizing:border-box;padding:24px 24px 0!important}
.sjr-explicit-bi{display:inline-flex!important;align-items:center;justify-content:center;font-size:16px!important;line-height:1!important;font-weight:400!important;flex-shrink:0;color:inherit;vertical-align:middle;pointer-events:none}
.sjr-v3-table .sjr-open-detail-icon .sjr-explicit-bi{font-size:19px!important;color:inherit!important}
.sjr-drop .sjr-explicit-bi{font-size:20px!important}
.sjr-v553-square .sjr-explicit-bi,.sjr-detail-icon .sjr-explicit-bi{font-size:15px!important}
@media(max-width:640px){.sjr-detail-v44.sjr-v553-design-workspace{padding:14px 12px 0!important}}

/* SJR_DETAIL_HEADER_ALIGNMENT_V5 */
.main:has(.sjr-detail-v44.sjr-v553-design-workspace) {
    box-sizing: border-box !important;
    padding: 32px clamp(24px, 3.5vw, 54px) 48px !important;
}
.main:has(.sjr-detail-v44.sjr-v553-design-workspace) .sjr-detail-v44.sjr-v553-design-workspace {
    padding: 0 !important;
    margin: 0 !important;
    width: 100% !important;
    box-sizing: border-box !important;
}
@media (max-width: 900px) {
    .main:has(.sjr-detail-v44.sjr-v553-design-workspace) {
        padding: 24px 24px 36px !important;
    }
}
@media (max-width: 680px) {
    .main:has(.sjr-detail-v44.sjr-v553-design-workspace) {
        padding: 20px 18px 32px !important;
    }
}
/* SJR_CONFIRM_DIALOG_V1 */
.sjr-confirm-dialog{box-sizing:border-box;width:min(460px,calc(100vw - 32px));max-height:calc(100dvh - 32px);overflow:auto;border:1px solid #dbe5f1;border-radius:16px;padding:24px;color:#193251;background:white;box-shadow:0 24px 80px #10233d40;font:inherit;margin:auto;text-align:left}
.sjr-confirm-dialog::backdrop{background:rgba(15,28,48,.48);backdrop-filter:blur(2px)}
.sjr-confirm-top{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px}.sjr-confirm-symbol{display:grid;place-items:center;width:48px;height:48px;border-radius:12px;background:#e8f1ff;color:#206bdb;font-size:23px}.sjr-confirm-close{border:0;background:transparent;color:#64748b;font-size:17px;cursor:pointer;padding:6px}.sjr-confirm-dialog h2{font-size:19px;font-weight:600;margin:0 0 7px;line-height:1.4}.sjr-confirm-dialog p{font-size:13px;font-weight:400;line-height:1.6;margin:0;color:#587092}.sjr-confirm-summary{margin:18px 0 14px;padding:12px 14px;border:1px solid #e0e8f3;border-radius:10px;background:#f7f9fc;display:grid;gap:9px}.sjr-confirm-summary>div{display:flex;justify-content:space-between;gap:14px;font-size:12px}.sjr-confirm-summary span{color:#64748b}.sjr-confirm-summary strong{font-weight:500;text-align:right;overflow-wrap:anywhere;max-width:65%}.sjr-confirm-warning{display:flex;gap:10px;align-items:flex-start;background:#fff6e8;border:1px solid #f5dfb9;border-radius:9px;padding:12px;color:#865410}.sjr-confirm-warning>i{font-size:17px}.sjr-confirm-warning strong{font-size:12px;font-weight:600}.sjr-confirm-warning p{font-size:12px;color:#865410;margin-top:3px}.sjr-confirm-actions{display:flex;justify-content:flex-end;gap:9px;margin-top:22px;padding-top:16px;border-top:1px solid #e6edf5}.sjr-confirm-actions button{display:inline-flex;align-items:center;justify-content:center;gap:7px;border-radius:8px;padding:10px 14px;font:inherit;font-size:13px;font-weight:500;cursor:pointer}.sjr-confirm-cancel{background:white;color:#345475;border:1px solid #d4e0ef}.sjr-confirm-send{background:#206bdb;color:white;border:1px solid #206bdb}.sjr-confirm-send:hover{background:#195bc0}.sjr-confirm-dialog button:focus-visible{outline:2px solid #75a9ff;outline-offset:3px}@media(max-width:480px){.sjr-confirm-dialog{padding:18px}.sjr-confirm-actions button{flex:1}}
/* SJR_CONFIRM_LOCK_ICON_V1 */
.sjr-confirm-warning>i{font-size:17px;line-height:1;color:#a16207}
/* SJR_LOCK_TRASH_EXPLICIT_V2 */
.sjr-fixed-bi{display:inline-block!important;flex-shrink:0;line-height:1!important;font-style:normal!important;font-weight:400!important;color:inherit!important;pointer-events:none}
.sjr-fixed-bi::before{font-family:bootstrap-icons!important;font-style:normal!important;font-weight:400!important;display:inline-block!important;line-height:1!important;vertical-align:0!important}
.sjr-confirm-warning>.sjr-fixed-bi{font-size:19px!important;margin-top:2px}
.sjr-v556-icon>.sjr-fixed-bi{font-size:16px!important}
/* SJR_MARKETING_ACTIVITY_V1 */
.sjr-v5511-timeline{padding:4px 2px 0 12px}
.sjr-v5511-event{padding:0 0 18px 16px;border-left:2px solid #d7e4f5}
.sjr-v5511-event:last-child{padding-bottom:4px}
.sjr-v5511-event strong{font-size:12px;font-weight:600;line-height:1.5}
.sjr-v5511-event small{font-size:12px;font-weight:400;line-height:1.5;overflow-wrap:anywhere}
.sjr-v5511-event .sjr-activity-time{display:flex;align-items:center;gap:5px;font-size:11px;font-weight:400;color:#64748b;margin-top:5px;line-height:1.5}
.sjr-v554-file .sjr-v5511-icon-action .bi{font-size:16px;line-height:1}
/* SJR_MARKETING_LAYOUT_V2 */
.sjr-v554-version .sjr-review-designer-note{margin:12px;padding:10px 12px;border-radius:8px;background:#f7f9fc;border:1px solid #e4ebf5;font-size:12px;line-height:1.6}
.sjr-review-designer-note>span{display:block;font-weight:500;color:#587092;margin-bottom:4px}
.sjr-review-designer-note>p{margin:0;white-space:pre-wrap;overflow-wrap:anywhere;font-weight:400;color:#193251}
.sjr-v554-version .sjr-review-attachments{margin:0 12px 12px;border:1px solid #dce6f5;border-radius:8px;overflow:hidden;background:#fff}
.sjr-review-attachments-title{display:flex;align-items:center;gap:6px;padding:9px 12px;background:#f1f6fd;color:#587092;font-size:12px;font-weight:500}
.sjr-review-attachments .sjr-v554-file{border-top:1px solid #e9eff8}
.sjr-review-attachments>p{padding:0 12px}
.sjr-v5511-timeline .sjr-v5511-event{border-left:2px solid #d7e4f5;position:relative}
.sjr-v5511-timeline .sjr-v5511-event::before{box-sizing:border-box;left:-1px;transform:translateX(-50%);width:12px;height:12px;top:3px;border:2px solid #fff;border-radius:50%;background:#347de6;box-shadow:0 0 0 1px #b6d4ff}

/* SJR_MARKETING_HEADER_ALIGNMENT_V1 */
.main:has(.sjr-detail-v44.sjr-marketing-project-detail) {
    box-sizing: border-box !important;
    padding: 32px 50px 48px !important;
}
@media (max-width: 900px) {
    .main:has(.sjr-detail-v44.sjr-marketing-project-detail) {
        padding: 24px 24px 36px !important;
    }
}
@media (max-width: 680px) {
    .main:has(.sjr-detail-v44.sjr-marketing-project-detail) {
        padding: 20px 18px 32px !important;
    }
}

/* SJR_MARKETING_VERSION_COLORS_V2 */
.sjr-v554-version.sjr-review-approved{background:#fbfdfb;border-color:#dbe9df}
.sjr-v554-version.sjr-review-approved .sjr-v554-version-head,
.sjr-v554-version.sjr-review-approved .sjr-v554-note{background:#eef5ef;color:#41664b}
.sjr-v554-version.sjr-review-approved .sjr-review-designer-note{background:#fcfdfc;border-color:#e3ece5}
.sjr-v554-version.sjr-review-approved .sjr-review-attachments{border-color:#e0eae2}
.sjr-v554-version.sjr-review-approved .sjr-review-attachments-title{background:#f3f7f3;color:#41664b}
.sjr-v554-version.sjr-review-revision{background:#fefcf9;border-color:#eee3d5}
.sjr-v554-version.sjr-review-revision .sjr-v554-version-head,
.sjr-v554-version.sjr-review-revision .sjr-v554-note{background:#f8f2e9;color:#805e3e}
.sjr-v554-version.sjr-review-revision .sjr-review-designer-note{background:#fefdfb;border-color:#f0e8de}
.sjr-v554-version.sjr-review-revision .sjr-review-attachments{border-color:#f0e8de}
.sjr-v554-version.sjr-review-revision .sjr-review-attachments-title{background:#faf5ee;color:#805e3e}
/* SJR_NEW_JOB_TRASH_ICONS_V1 */
.v52-dialog .v53-item-head .v52-remove-item,
.v52-dialog .v532-attachments .v532-remove{display:inline-flex!important;align-items:center;justify-content:center;flex:0 0 32px;width:32px;height:32px;min-width:32px;padding:0!important;border:1px solid #e4cbd1;border-radius:8px;background:#fff;color:#ad3347;cursor:pointer}
.v52-dialog .v53-item-head .v52-remove-item:hover,
.v52-dialog .v532-attachments .v532-remove:hover{background:#fff0f2}
.v52-dialog .v52-remove-item>.bi-trash,.v52-dialog .v532-remove>.bi-trash{font-size:16px!important;line-height:1!important;color:inherit!important;pointer-events:none}
/* SJR_NEW_JOB_GHOST_ICONS_V1 */
.v52-dialog .v53-item-head .v52-remove-item,
.v52-dialog .v532-attachments .v532-remove,
.v52-dialog .sjr-modal-close {
  display:inline-flex!important; align-items:center; justify-content:center;
  width:32px!important; height:32px!important; min-width:32px!important;
  flex:0 0 32px; padding:0!important; border:0!important;
  background:transparent!important; box-shadow:none!important;
  cursor:pointer; border-radius:6px;
}
.v52-dialog .v52-remove-item, .v52-dialog .v532-remove {color:#ad3347!important}
.v52-dialog .v52-remove-item:hover:not(:disabled),
.v52-dialog .v532-remove:hover:not(:disabled) {color:#862438!important;background:transparent!important}
.v52-dialog .sjr-modal-close:hover {background:transparent!important;color:#245eaa!important}
.v52-dialog .v52-remove-item:focus-visible,
.v52-dialog .v532-remove:focus-visible,
.v52-dialog .sjr-modal-close:focus-visible {outline:2px solid #3479d6!important;outline-offset:2px}
.v52-dialog .v52-remove-item>.bi-trash,
.v52-dialog .v532-remove>.bi-trash {font-size:18px!important;line-height:1!important;color:inherit!important}
.v52-dialog .v52-remove-item:disabled,
.v52-dialog .v532-remove:disabled {cursor:not-allowed;opacity:.45}
/* SJR_MARKETING_GHOST_ICONS_V1 */
.sjr-marketing-project-detail .sjr-detail-cardtitle > .sjr-marketing-heading-icon {
 display:inline-flex!important;align-items:center;justify-content:center;
 width:22px!important;height:22px!important;min-width:22px!important;
 background:transparent!important;border:0!important;box-shadow:none!important;
 border-radius:0!important;color:#2c6fcc!important;flex-shrink:0;
}
.sjr-marketing-project-detail .sjr-marketing-heading-icon > i {font-size:19px!important;line-height:1!important;color:inherit!important;}
.sjr-marketing-project-detail .sjr-marketing-project-download {
 display:inline-flex!important;align-items:center;justify-content:center;
 width:32px!important;height:32px!important;min-width:32px!important;
 flex:0 0 32px;padding:0!important;border:0!important;background:transparent!important;
 box-shadow:none!important;color:#2c6fcc!important;text-decoration:none!important;
}
.sjr-marketing-project-detail .sjr-marketing-project-download > i {font-size:18px!important;line-height:1!important;color:inherit!important;}
.sjr-marketing-project-detail .sjr-marketing-project-download:hover {color:#174b98!important;background:transparent!important;}
.sjr-marketing-project-detail .sjr-marketing-project-download:focus-visible {outline:2px solid #3479d6!important;outline-offset:2px;}
/* SJR_MARKETING_SOFT_TYPOGRAPHY_V1 */
.sjr-marketing-project-detail {color:#475569;}
.sjr-marketing-project-detail .sjr-detail-heading h1,
.sjr-marketing-project-detail .sjr-detail-card h2 {color:#243b53!important;}
.sjr-marketing-project-detail .sjr-v541-info-cell strong,
.sjr-marketing-project-detail .sjr-v541-brief-label,
.sjr-marketing-project-detail .sjr-v541-ident strong,
.sjr-marketing-project-detail .sjr-v54-file b,
.sjr-marketing-project-detail .sjr-v541-design-label {color:#334155!important;}
.sjr-marketing-project-detail .sjr-v541-brief-body,
.sjr-marketing-project-detail .sjr-v541-designer-box p {color:#475569;}
.sjr-marketing-project-detail .sjr-v541-brief-body :is(h1,h2,h3,h4,h5,h6,b,strong):not([style*="color" i]) {color:#334155;}
.sjr-marketing-project-detail .sjr-v541-brief-body :is([style*="color: rgb(0, 0, 0)" i],[style*="color:rgb(0,0,0)" i],[style*="color: #000000;" i],[style$="color: #000000" i],[style*="color:#000;" i],[style$="color:#000" i],[style*="color: black;" i],[style$="color: black" i]):not([style*="background" i]) {color:#475569!important;}
.sjr-marketing-project-detail .sjr-v541-brief-body font:is([color="#000000" i],[color="#000" i],[color="black" i]) {color:#475569!important;}
/* SJR_DESIGNER_GHOST_ICONS_V1 */
.sjr-v553-design-workspace :is(.sjr-v553-square,.sjr-v553-symbol,.sjr-modern-title>.sjr-modern-icon,.sjr-drop>.sjr-modern-icon,.sjr-history-icon) {
 display:inline-flex!important;align-items:center;justify-content:center;flex-shrink:0;
 width:22px!important;height:22px!important;min-width:22px!important;
 background:transparent!important;border:0!important;box-shadow:none!important;border-radius:0!important;color:#2c6fcc!important;
}
.sjr-v553-design-workspace :is(.sjr-v553-square,.sjr-v553-symbol,.sjr-modern-title>.sjr-modern-icon,.sjr-drop>.sjr-modern-icon,.sjr-history-icon)>i {font-size:19px!important;line-height:1!important;color:inherit!important;}
.sjr-v553-design-workspace .sjr-drop>.sjr-modern-icon>i {font-size:24px!important;}
.sjr-v553-design-workspace :is(.sjr-v558-doc-action,.sjr-v556-icon,.sjr-modern-file>button) {
 display:inline-flex!important;align-items:center;justify-content:center;width:32px!important;height:32px!important;min-width:32px!important;
 padding:0!important;background:transparent!important;border:0!important;box-shadow:none!important;color:#2c6fcc!important;text-decoration:none!important;
}
.sjr-v553-design-workspace :is(.sjr-v558-doc-action,.sjr-v556-icon,.sjr-modern-file>button)>i {font-size:18px!important;line-height:1!important;color:inherit!important;}
.sjr-v553-design-workspace :is(.sjr-v556-icon.danger,.sjr-modern-file>button){color:#ad3347!important;}
.sjr-v553-design-workspace :is(.sjr-v558-doc-action,.sjr-v556-icon,.sjr-modern-file>button):hover{background:transparent!important;color:#174b98!important;}
.sjr-v553-design-workspace :is(.sjr-v556-icon.danger,.sjr-modern-file>button):hover{color:#8b2035!important;}
.sjr-v553-design-workspace :is(.sjr-v558-doc-action,.sjr-v556-icon,.sjr-modern-file>button):focus-visible{outline:2px solid #3479d6!important;outline-offset:2px;}

/* SJR_DESIGNER_FILE_ICONS_V2 */
.sjr-v553-design-workspace .sjr-project-file-icon {
 display:inline-flex;align-items:center;justify-content:center;flex:0 0 22px;
 color:#2c6fcc;background:transparent;border:0;box-shadow:none;
 font-size:20px;line-height:1;
}
.sjr-v553-design-workspace .sjr-modern-title > .sjr-modern-icon {
 background:transparent!important;border:0!important;box-shadow:none!important;
}
.sjr-v553-design-workspace .sjr-v556-type > i,
.sjr-v553-design-workspace .sjr-modern-icon.filetype > i,
.sjr-v553-design-workspace .sjr-modern-title > .sjr-modern-icon > i {
  font-size: 18px !important;
  line-height: 1 !important;
  color: inherit !important;
}
.sjr-v553-design-workspace .sjr-modern-title > .sjr-modern-icon > i.bi-vector-pen {
  font-size: 19px !important;
}
.sjr-v553-design-workspace .sjr-v556-type .bi-filetype-ai,
.sjr-v553-design-workspace .sjr-v556-type .bi-filetype-psd,
.sjr-v553-design-workspace .sjr-v556-type .bi-filetype-png,
.sjr-v553-design-workspace .sjr-modern-icon.filetype .bi-filetype-ai,
.sjr-v553-design-workspace .sjr-modern-icon.filetype .bi-filetype-psd,
.sjr-v553-design-workspace .sjr-modern-icon.filetype .bi-filetype-png {
  font-size: 15px !important;
}
.sjr-v553-design-workspace .sjr-v558-file { gap: 10px !important; }
.sjr-v553-design-workspace .sjr-v558-file > span:last-child {
  overflow-wrap: anywhere;
}

/* SJR_FLOATING_PREVIEW_V1 */
.sjr-v553-design-workspace .sjr-floating-preview{width:clamp(190px,35%,300px);flex:0 0 clamp(190px,35%,300px);min-width:0;margin:0}
.sjr-floating-preview .sjr-fp-frame{border-radius:10px;overflow:hidden;background:#f1f5f9}
.sjr-floating-preview .sjr-fp-slide{display:block;border:0!important;border-radius:0!important;background:#f1f5f9!important}
.sjr-floating-preview .sjr-fp-slide[hidden]{display:none!important}
.sjr-floating-preview .sjr-fp-slide img{width:100%;height:auto!important;aspect-ratio:4/3;object-fit:contain;background:#f1f5f9}
.sjr-floating-preview .sjr-fp-caption{display:flex;align-items:center;justify-content:space-between;background:#243b53;color:#fff;padding:4px 10px;font-size:11px;min-height:34px}
.sjr-floating-preview .sjr-fp-open,.sjr-floating-preview .sjr-fp-nav button{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;padding:0;border:0!important;background:transparent!important;box-shadow:none!important;border-radius:0;color:inherit;cursor:pointer;text-decoration:none}
.sjr-floating-preview .sjr-fp-nav{display:flex;align-items:center;justify-content:center;gap:1px;flex-wrap:wrap;margin-top:4px;color:#64748b}
.sjr-floating-preview .sjr-fp-dot{width:18px!important}
.sjr-floating-preview .sjr-fp-dot span{width:7px;height:7px;border-radius:50%;background:#cbd5e1}
.sjr-floating-preview .sjr-fp-dot[aria-current=true] span{background:#3479d6}
.sjr-floating-preview .sjr-fp-nav button:hover{color:#2868c5}
.sjr-floating-preview button:focus-visible,.sjr-floating-preview a:focus-visible{outline:2px solid #3479d6;outline-offset:2px}
@media(max-width:600px){.sjr-v553-design-workspace .sjr-floating-preview{width:min(100%,300px);flex:0 0 auto}}

/* SJR_MARKETING_CLEAN_MODAL_V2 */
#sjrMarketingReviewDialog{width:min(480px,calc(100vw - 32px));padding:24px;border-radius:14px;color:#334155;}
#sjrMarketingReviewDialog::backdrop{backdrop-filter:blur(2px);}
#sjrMarketingReviewDialog .sjr-confirm-top{display:flex;align-items:center;gap:12px;justify-content:flex-start;margin:0 0 12px;}
#sjrMarketingReviewDialog .sjr-confirm-symbol{width:28px;height:28px;flex:0 0 28px;background:transparent!important;border:0;box-shadow:none;font-size:28px;color:#2868d5;}
#sjrMarketingReviewDialog .sjr-confirm-symbol i{font-size:28px!important;line-height:1;}
#sjrMarketingReviewDialog h2{flex:1;min-width:0;margin:0;font-size:19px;line-height:1.4;color:#243b53;}
#sjrMarketingReviewDialog .sjr-confirm-close{margin-left:auto;flex:none;background:transparent!important;border:0!important;box-shadow:none!important;}
#sjrMarketingReviewDialog #sjrMarketingReviewDesc{color:#64748b;}
#sjrMarketingReviewDialog .sjr-confirm-summary{background:transparent;border:0;border-top:1px solid #e2e8f0;border-bottom:1px solid #e2e8f0;border-radius:0;padding:14px 0;margin:16px 0;gap:12px;}
#sjrMarketingReviewDialog .sjr-confirm-summary>div{align-items:baseline;font-size:13px;}
#sjrMarketingReviewDialog .sjr-confirm-summary strong{color:#334155;}
#sjrMarketingReviewDialog [data-review-version]{background:#edf3fc;border-radius:4px;padding:3px 7px;color:#345e97;}
#sjrMarketingReviewDialog .sjr-clean-note{display:grid;gap:8px;margin:0 0 14px;}
#sjrMarketingReviewDialog .sjr-clean-note>span{font-size:13px;font-weight:600;color:#334155;}
#sjrMarketingReviewDialog [data-review-note]{display:block;background:#f5f7fa;border-radius:8px;padding:12px;font-size:13px;line-height:1.55;color:#475569;white-space:pre-wrap;overflow-wrap:anywhere;max-height:140px;overflow:auto;}
#sjrMarketingReviewDialog .sjr-confirm-warning{background:transparent;border:0;border-radius:0;padding:0;gap:8px;color:#927344;}
#sjrMarketingReviewDialog .sjr-confirm-warning p{margin:0;color:#927344;font-size:12px;}
#sjrMarketingReviewDialog .sjr-confirm-actions{margin-top:18px;padding-top:14px;}
#sjrMarketingReviewDialog .sjr-confirm-cancel{background:transparent!important;border:1px solid transparent!important;box-shadow:none!important;color:#64748b;}
#sjrMarketingReviewDialog .sjr-confirm-cancel:hover{color:#243b53;}
#sjrMarketingReviewDialog button:focus-visible{outline:1px solid #5488d4!important;outline-offset:2px!important;box-shadow:none!important;}
@media(max-width:480px){#sjrMarketingReviewDialog{padding:18px;}#sjrMarketingReviewDialog .sjr-confirm-summary strong{max-width:60%;}}


.sjr-revision-dialog form{display:grid;gap:12px}.sjr-revision-dialog label{display:grid;gap:5px;font-size:13px;font-weight:600}.sjr-revision-dialog input:not([type=checkbox]),.sjr-revision-dialog textarea,.sjr-clarification-answer{box-sizing:border-box;width:100%;border:1px solid #cbd9ea;border-radius:8px;padding:10px;font:inherit;background:white;color:#193251}.sjr-revision-dialog .sjr-revision-check{display:flex;align-items:center;gap:8px}.sjr-revision-dialog [data-revision-error]{color:#a12626;margin:0}.sjr-clarification-answer{margin-top:8px;resize:vertical}


.sjr-hpp-stage{display:grid;gap:8px}
.sjr-hpp-stage .btn{text-decoration:none}

/* SJR V2C UI refinement */
.sjr-v2c-item-actions{display:flex;align-items:center;justify-content:flex-end;gap:8px;flex-wrap:wrap}
.sjr-v2c-archive{margin-top:14px;border:1px solid #dbe5f1;border-radius:10px;padding:12px;background:#f8fafc}
.sjr-v2c-archive summary{cursor:pointer;font-weight:600;color:#36516f;padding:4px 0}
.sjr-v2c-archive[open] summary{margin-bottom:12px}
.sjr-v2c-marketing-note{background:#edf4ff!important;border-color:#bfd5f6!important;color:#244c80!important}
.sjr-v2d-clarification{background:#fff8ec!important;border:1px solid #efd3a0!important;padding:14px 18px!important}.sjr-v2d-clarification .sjr-detail-cardtitle{margin-bottom:5px}.sjr-v2d-clarification p{margin:8px 0;white-space:pre-wrap;overflow-wrap:anywhere}.sjr-v2d-clarification small{color:#805b27;font-size:12px}.sjr-v2d-number{margin-left:auto;font-size:11px;color:#805b27;background:#f7e6c8;border-radius:12px;padding:4px 9px}.sjr-v2d-answer{display:grid;gap:8px;margin:12px 0;padding-top:12px;border-top:1px solid #d9e2ee}.sjr-v2d-answer label{font-size:12px;font-weight:600}.sjr-v2d-answer textarea{resize:vertical;min-height:85px}.sjr-v2d-answer small{overflow-wrap:anywhere}
</style>

<div class="sjr-workspace-native">
    <div class="shell">
        <aside class="side" aria-hidden="true">
            <nav id="nav" hidden></nav>
        </aside>
        <section class="content">
            <header class="top" hidden></header>
            <select id="role" hidden aria-hidden="true">
                <option value="marketing">Marketing</option>
                <option value="designer">Designer</option>
                <option value="production">Produksi</option>
                <option value="manager">Manager Produksi</option>
            </select>
            <main id="main" class="main"></main>
        </section>
    </div>
    <div id="toast" class="toast hidden" role="status"></div>
</div>

<script>

(()=>{'use strict';const state={role:'marketing',page:'list',modalOpen:false,jobs:[],selected:null,serial:1},roles={marketing:'Marketing',designer:'Designer',production:'Produksi',manager:'Manager Produksi'};const $=id=>document.getElementById(id),esc=x=>String(x??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));let tick=0;function notify(t){const n=$('toast');n.textContent=t;n.classList.remove('hidden');setTimeout(()=>{if(tick===i)n.classList.add('hidden')},3500);const i=++tick}function menu(){return state.role==='marketing'?[['list','▦','Job Workspace']]:[['list','▦',state.role==='designer'?'Inbox Designer':'Inbox Pekerjaan']]}function nav(){const n=$('nav');n.innerHTML=menu().map(([id,ico,label])=>`<button class="navbtn ${state.page===id?'active':''}" data-page="${id}"><span class="symbol">${ico}</span>${label}</button>`).join('');n.querySelectorAll('[data-page]').forEach(b=>b.onclick=()=>{state.page=b.dataset.page;render()})}function head(s,t,d){return `<div class="pagehead"><div><div class="eyebrow">${esc(s)}</div><h1>${esc(t)}</h1><div class="muted">${esc(d)}</div></div></div>`}function badge(j){let t={DESIGNER:'Menunggu Designer',AWAITING_DESIGNER:'Menunggu Designer',DESIGN_IN_PROGRESS:'Dalam Proses',DESIGN_REVIEW:'Review Marketing',DESIGN_REVISION:'Perlu Revisi',REVIEW:'Review Marketing',REVISION:'Revisi Designer',DESIGN_APPROVED:'Disetujui Marketing',PRODUCTION:'Inbox Produksi',CLARIFICATION:'Klarifikasi Marketing',TECHNICAL:'Persiapan Teknis',HPP:'Perhitungan HPP',APPROVAL:'Persetujuan HPP',HPP_REVISION:'Revisi HPP',DONE:'HPP Disetujui',MULTI_ITEM_PENDING:'Menunggu Kesiapan Item',MULTI_ITEM_SENT:'Dikirim ke Produksi'};let cl=['DONE'].includes(j.status)?'green':['REVISION','CLARIFICATION','HPP_REVISION'].includes(j.status)?'amber':['DESIGNER','REVIEW'].includes(j.status)?'violet':'';return `<span class="pill ${cl}">${t[j.status]||j.status}</span>`}function form(){return `<form id="briefForm"><div class="card"><div class="sjr-newjob-columns"><div class="sjr-newjob-left"><div class="fields"><div class="field"><label>Nama pelanggan *</label><input name="client" required placeholder="Contoh: Indicia"></div><div class="field"><label>Nama pekerjaan *</label><input name="title" required placeholder="Contoh: Floor Display Mulan Nutrition"></div><div class="field"><label>PIC pelanggan</label><input name="pic" placeholder="Nama kontak"></div><div class="field"><label>Target selesai *</label><input name="deadline" type="date" required></div><div class="field full"><label>Detail Brief / Spesifikasi *</label><div class="sjr-editor"><div class="sjr-editor-toolbar"><select id="sjrTextStyle" aria-label="Gaya teks"><option value="p">Normal</option><option value="h3">Judul Kecil</option></select><button type="button" data-editor="bold" title="Tebal"><b>B</b></button><button type="button" data-editor="italic" title="Miring"><em>I</em></button><button type="button" data-editor="underline" title="Garis bawah"><u>U</u></button><button type="button" data-editor="insertUnorderedList" title="Daftar">• Daftar</button><button type="button" data-editor="insertOrderedList" title="Daftar bernomor">1. Daftar</button><button type="button" data-editor="link" title="Sisipkan tautan">Tautan</button><button type="button" data-editor="removeFormat" title="Hapus format">Hapus format</button></div><div id="sjrRichEditor" class="sjr-editor-area" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Detail Brief / Spesifikasi" data-placeholder="Jelaskan konsep, spesifikasi material, ukuran, kebutuhan, referensi, dll."></div></div><textarea name="details" id="sjrDetailsValue" hidden></textarea><div class="sjr-editor-foot"><span id="sjrEditorCount">0 / 10.000 karakter</span></div></div><div class="field"><label>Kuantitas *</label><input name="qty" required placeholder="Contoh: 50 unit"></div><div class="field"><label>Catatan tambahan</label><input name="notes" placeholder="Opsional"></div><div class="field full"><label>Apakah membutuhkan Designer? *</label><div class="sjr-designer-options"><label class="sjr-designer-card"><input type="radio" name="designer" value="yes" required><span class="sjr-designer-icon">✦</span><span class="sjr-designer-text"><strong>Perlu Designer</strong><small>Desain dibuat terlebih dahulu dan diperiksa Marketing.</small></span><span class="sjr-designer-check">✓</span></label><label class="sjr-designer-card"><input type="radio" name="designer" value="no"><span class="sjr-designer-icon">▦</span><span class="sjr-designer-text"><strong>Tanpa Designer</strong><small>Brief langsung masuk ke Produksi untuk ditindaklanjuti.</small></span><span class="sjr-designer-check">✓</span></label></div></div><div id="sjrDesignBriefFields" class="field full sjr-designer-brief-fields" hidden><div class="sjr-designer-brief-heading"><span>✦</span><strong>Arahan untuk Designer</strong></div><div class="field"><label for="sjrDesignerBrief">Brief Designer *</label><textarea name="designer_brief" id="sjrDesignerBrief" maxlength="10000" rows="4" placeholder="Jelaskan konsep desain, arahan visual, referensi, dan hasil yang diharapkan..." disabled></textarea></div><div class="field"><label for="sjrDesignerDeadline">Deadline Designer *</label><input name="designer_deadline" id="sjrDesignerDeadline" type="date" disabled></div></div></div></div><div class="sjr-newjob-right"><div class="field full sjr-attachment-section"><section class="sjr-attachment-card"><div class="sjr-attachment-head"><span class="sjr-doc-icon">▤</span><strong>Lampiran Dokumen <small>(opsional)</small></strong></div><div class="sjr-upload-area" id="sjrUploadArea" role="button" tabindex="0" aria-label="Pilih dokumen untuk dilampirkan"><div class="sjr-upload-icon">⇧</div><strong>Klik untuk memilih dokumen</strong><p>Gambar, PDF, Office, ZIP, AI, PSD, EPS · Maks. 5 file, 200 MB/file</p><input id="sjrAttachments" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx,.zip,.ai,.psd,.eps" aria-label="Pilih lampiran pekerjaan" /></div><div class="sjr-file-pending" id="sjrFilePending">Belum ada file dipilih.</div><div class="field"><label for="sjrAttachmentNote">Catatan Lampiran (opsional)</label><textarea id="sjrAttachmentNote" maxlength="1000" rows="2" placeholder="Contoh: Referensi desain, ukuran material, logo klien..."></textarea></div><div class="sjr-upload-controls"><button type="button" class="btn secondary" id="sjrAddAttachment">＋ Tambah Lampiran</button></div><div class="sjr-attachment-divider"></div><div class="sjr-file-table-header"><span class="sjr-doc-icon">▤</span><strong>Daftar Lampiran <span id="sjrFileCount">(0)</span></strong></div><div class="sjr-file-table-scroll"><table class="sjr-file-table"><thead><tr><th>No.</th><th>Nama File</th><th>Tipe</th><th>Ukuran</th><th>Catatan</th><th>Aksi</th></tr></thead><tbody id="sjrFileList"><tr><td colspan="6" class="sjr-file-empty">Belum ada lampiran ditambahkan.</td></tr></tbody></table></div></section></div></div></div><hr class="hr"><div class="notice">Setelah dikirim: <strong>Perlu Designer</strong> → Designer mengerjakan desain → Marketing review/revisi → Produksi. <strong>Tanpa Designer</strong> → langsung masuk Inbox Produksi.</div><div class="actions"><button class="btn" type="submit">Kirim Brief Pekerjaan →</button></div></div></form>`}function newJobModal(){return `<div class="sjr-modal-backdrop" id="sjrModalBackdrop"><section class="sjr-modal-dialog v52-dialog" role="dialog" aria-modal="true" aria-labelledby="sjrModalTitle"><header class="sjr-modal-header"><div><div class="eyebrow">MARKETING / SIMPLE JOB REQUEST</div><h2 id="sjrModalTitle">New Job · Multi-Item V5.4.2.4</h2><p class="muted">Satu Project, banyak item. Penyimpanan tahap ini belum meneruskan ke Designer atau Produksi.</p></div><button type="button" class="sjr-modal-close" id="sjrModalClose" aria-label="Tutup">✕</button></header><form id="sjrV52Form" class="v52-body"><div id="sjrV52Error" class="v52-error" hidden></div><div class="v52-columns"><div><section class="v52-card"><h3 class="v534-section-heading"><span class="v534-section-icon"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M3 11h18"/></svg></span><span>Informasi Project</span></h3><div class="v52-grid"><label>Klien *<input name="client" maxlength="200" required placeholder="Nama klien"></label><label>Nama Project *<input name="title" maxlength="250" required placeholder="Contoh: Revisual Rest Area KM 7+200"></label><label>PIC Pelanggan<input name="pic" maxlength="200" placeholder="Nama PIC"></label><label>Target Selesai *<input type="date" name="deadline" required></label></div><div class="v532-rich-block"><label for="sjrV52Editor">Detail Brief / Spesifikasi Umum *</label><div class="sjr-editor v535-rich-editor"><div class="sjr-editor-toolbar v535-toolbar" id="sjrV52Toolbar" role="toolbar" aria-label="Format Detail Brief"><select id="sjrV52TextStyle" aria-label="Gaya teks"><option value="p">Normal</option><option value="h3">Judul Kecil</option></select><span class="v535-separator" aria-hidden="true"></span><button type="button" class="v535-tool" data-v532-cmd="bold" title="Tebal" aria-label="Tebal" ><b>B</b></button><button type="button" class="v535-tool" data-v532-cmd="italic" title="Miring" aria-label="Miring" ><i>I</i></button><button type="button" class="v535-tool" data-v532-cmd="underline" title="Garis bawah" aria-label="Garis bawah" ><u>U</u></button><button type="button" class="v535-tool" data-v532-cmd="link" title="Sisipkan tautan" aria-label="Sisipkan tautan" ><svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.5.6l3-3a5 5 0 0 0-7.1-7.1l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.6l-3 3a5 5 0 0 0 7.1 7.1l1.7-1.7"/></svg></button><span class="v535-separator" aria-hidden="true"></span><button type="button" class="v535-tool" data-v532-cmd="insertUnorderedList" title="Daftar poin" aria-label="Daftar poin" ><svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6h12M9 12h12M9 18h12"/><path d="M4 6h.01M4 12h.01M4 18h.01"/></svg></button><button type="button" class="v535-tool" data-v532-cmd="insertOrderedList" title="Daftar bernomor" aria-label="Daftar bernomor" ><svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 6h11M10 12h11M10 18h11"/><path d="M3 4h2v5M3 9h3M3 13h2a1 1 0 0 1 0 2H3v2h3M3 21h3"/></svg></button><span class="v535-separator" aria-hidden="true"></span><label class="v535-color-button" title="Warna teks" aria-label="Warna teks"><span class="v535-color-dot" id="v535ColorDot" aria-hidden="true"></span><input type="color" id="v535TextColor" value="#687ee7" aria-label="Pilih warna teks"></label><button type="button" class="v535-tool" data-v532-cmd="code" title="Format kode" aria-label="Format kode" ><svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m8 17-5-5 5-5m8 0 5 5-5 5m-2-14-4 20"/></svg></button><button type="button" class="v535-tool" data-v532-cmd="attach" title="Pilih lampiran Project" aria-label="Pilih lampiran Project" ><svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.44 11.05-9.2 9.2a6 6 0 0 1-8.48-8.48l9.2-9.2a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.82l8.49-8.49"/></svg></button><span class="v535-separator" aria-hidden="true"></span><button type="button" class="v535-tool" data-v532-cmd="emoji" title="Sisipkan emoji" aria-label="Sisipkan emoji" ><svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01"/></svg></button><div class="v535-emoji-panel" id="v535EmojiPanel" hidden role="group" aria-label="Pilih emoji"><button type="button" data-v535-emoji="✓">✓</button><button type="button" data-v535-emoji="★">★</button><button type="button" data-v535-emoji="📌">📌</button><button type="button" data-v535-emoji="😊">😊</button><button type="button" data-v535-emoji="⚠️">⚠️</button></div></div><div id="sjrV52Editor" class="sjr-editor-area" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Detail Brief / Spesifikasi Umum" data-placeholder="Jelaskan spesifikasi, material, ukuran, dan kebutuhan pekerjaan..."></div></div><textarea name="details" id="sjrV52Details" hidden></textarea><div class="sjr-editor-foot"><span id="sjrV52Count">0 / 10.000 karakter</span></div></div></section><section class="v52-card"><div class="v52-between"><h3 class="v534-section-heading"><span class="v534-section-icon"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 2 9 5-9 5-9-5 9-5z"/><path d="m3 12 9 5 9-5M3 17l9 5 9-5"/></svg></span><span>Item Pekerjaan</span></h3><button class="v52-btn" type="button" id="sjrV52Add">+ Tambah Item</button></div><div id="sjrV52Items"></div></section></div><div><section class="v52-card v532-attachments"><div class="sjr-attachment-head"><span class="sjr-doc-icon v534-icon"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M12 18v-7m0 0-3 3m3-3 3 3"/></svg></span><strong>Lampiran Dokumen Project <small>(opsional)</small></strong></div><div class="sjr-upload-area" id="sjrV52UploadArea" role="button" tabindex="0" aria-label="Pilih dokumen"><div class="sjr-upload-icon"><svg viewBox="0 0 24 24" width="31" height="31" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V3m0 0L7 8m5-5 5 5"/><path d="M4 16v4h16v-4"/></svg></div><strong>Klik untuk memilih dokumen</strong><p>Gambar, PDF, Office, ZIP, AI, PSD, EPS · Maks. 5 file, 200 MB/file</p><input type="file" id="sjrV52AttachPick" accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx,.zip,.ai,.psd,.eps" aria-label="Pilih dokumen project"></div><div class="sjr-file-pending" id="sjrV52FilePending">Belum ada file dipilih.</div><label>Catatan Lampiran (opsional)<textarea id="sjrV52AttachNote" maxlength="1000" rows="2" placeholder="Contoh: Referensi desain, ukuran material, logo klien..."></textarea></label><button class="v52-btn v532-add-attachment" type="button" id="sjrV52AttachAdd">+ Tambah Lampiran</button><div class="sjr-attachment-divider"></div><div class="sjr-file-table-header"><span class="sjr-doc-icon v534-icon"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 6h13M8 12h13M8 18h13"/><path d="M3 6h.01M3 12h.01M3 18h.01"/></svg></span><strong>Daftar Lampiran <span id="sjrV52DocCount">(0)</span></strong></div><div class="sjr-file-table-scroll"><table class="sjr-file-table"><thead><tr><th>No.</th><th>Nama File</th><th>Tipe</th><th>Ukuran</th><th>Catatan</th><th>Aksi</th></tr></thead><tbody id="sjrV52Attachments"><tr><td colspan="6" class="sjr-file-empty">Belum ada lampiran ditambahkan.</td></tr></tbody></table></div></section><section class="v52-card"><h3>Ringkasan Project</h3><div id="sjrV52Summary"></div><p class="v52-sub">Setelah disimpan, Project berstatus <strong>Menunggu Kesiapan Item</strong>. Tidak ada pengiriman sebagian ke Produksi.</p></section></div></div><div class="v52-footer"><button type="button" class="v52-btn" id="sjrV52Cancel">Batal</button><button type="submit" class="v52-btn primary" id="sjrV52Save">Simpan Project Multi-Item</button></div></form><div id="sjrV52Saved" class="v52-saved" hidden></div></section></div>`}
function relevant(j){if(state.role==='marketing')return true;if(state.role==='designer')return j.designer&&['DESIGNER','AWAITING_DESIGNER','DESIGN_IN_PROGRESS','REVIEW','DESIGN_REVIEW','REVISION','DESIGN_REVISION','DESIGN_APPROVED'].includes(j.status);if(state.role==='production')return ['PRODUCTION','CLARIFICATION','TECHNICAL','HPP','APPROVAL','HPP_REVISION','DONE'].includes(j.status);return ['APPROVAL','HPP_REVISION','DONE'].includes(j.status)}const workspaceState={search:'',status:'all',designer:'all',sort:'newest',page:1,pageSize:8};
const statusText={DESIGNER:'Menunggu Designer',DESIGN_REVIEW:'Menunggu Review Marketing',DESIGN_REVISION:'Perlu Revisi',REVIEW:'Review Marketing',REVISION:'Menunggu Revisi',DESIGN_APPROVED:'Disetujui Marketing',PRODUCTION:'Ke Produksi',CLARIFICATION:'Klarifikasi',TECHNICAL:'Persiapan Teknis',HPP:'Perhitungan HPP',APPROVAL:'Persetujuan HPP',HPP_REVISION:'Revisi HPP',DONE:'HPP Disetujui',MULTI_ITEM_PENDING:'Menunggu Kesiapan Item',MULTI_ITEM_SENT:'Dikirim ke Produksi'};
function sjrDate(value){if(!value)return '-';const raw=String(value).slice(0,10);const parts=raw.split('-');return parts.length===3?`${parts[2]}/${parts[1]}/${parts[0]}`:raw}
function sjrStatus(j){const c={DESIGNER:'violet',DESIGN_REVIEW:'blue',DESIGN_REVISION:'red',REVIEW:'blue',REVISION:'red',DESIGN_APPROVED:'green',PRODUCTION:'teal',CLARIFICATION:'amber',TECHNICAL:'blue',HPP:'blue',APPROVAL:'amber',HPP_REVISION:'red',DONE:'green',MULTI_ITEM_PENDING:'amber',MULTI_ITEM_SENT:'teal'};return `<span class="sjr-v3-pill sjr-v3-${c[j.status]||'blue'}">${esc(statusText[j.status]||j.status)}</span>`}
// V5.5.11: Project status and design progress are distinct.
function sjrV5511Progress(items){
 const relevant=(items||[]).filter(i=>!!i.requires_designer), total=relevant.length;
 if(!total)return {label:'Tanpa Designer',kind:'neutral',done:0,total:0};
 const states=relevant.map(i=>String(i.design_state||'PENDING'));
 const approved=states.filter(x=>x==='APPROVED').length;
 let label='Menunggu Designer',kind='violet';
 if(approved===total){label='Semua Desain Disetujui';kind='green';}
 else if(states.includes('REVISION_REQUESTED')){label='Perlu Revisi Desain';kind='red';}
 else if(states.includes('IN_REVIEW')){label='Review Marketing';kind='blue';}
 else if(states.includes('DRAFT')){label='Draft Desain';kind='amber';}
 else if(approved>0){label='Sebagian Desain Disetujui';kind='blue';}
 return {label,kind,done:approved,total};
}
function workspaceJobStatus(j){
 return state.role==='marketing'&&j.final_hpp_url?'HPP_RECEIVED':j.status;
}
function sjrV5511Status(j){
 if(workspaceJobStatus(j)==='HPP_RECEIVED'){
  return '<span class="sjr-v3-pill sjr-v3-blue">HPP Diterima · Siap Susun PH</span>';
 }
 const primary=sjrStatus(j);
 if(!j.multi_item)return primary;
 const entry=sjrV54Cache.get(j.id),items=entry?.data?.items;
 if(!Array.isArray(items))return primary+'<div class="sjr-v5511-progress-note">Status desain sedang dimuat</div>';
 const p=sjrV5511Progress(items);
 return `<div class="sjr-v5511-status-stack">${primary}<span class="sjr-v3-pill sjr-v3-${p.kind}">${esc(p.done===p.total&&p.total?"Desain disetujui":p.label)}${p.total?' · '+p.done+'/'+p.total:''}</span></div>`;
}
function workspaceRowActions(j){
 return `<button type="button" class="sjr-v3-open sjr-open-detail-icon" data-open="${j.id}" title="Buka Detail Pekerjaan" aria-label="Buka Detail Pekerjaan ${esc(j.code)}"><i class="bi bi-three-dots-vertical sjr-explicit-bi" aria-hidden="true"></i></button>`;
}
function workspaceFiltered(){const all=state.jobs.filter(relevant);const q=workspaceState.search.toLowerCase().trim();return all.filter(j=>(!q||[j.code,j.title,j.client].join(' ').toLowerCase().includes(q))&&(workspaceState.status==='all'||workspaceJobStatus(j)===workspaceState.status)&&(workspaceState.designer==='all'||(j.designer?'yes':'no')===workspaceState.designer)).sort((a,b)=>{if(workspaceState.sort==='title')return a.title.localeCompare(b.title);if(workspaceState.sort==='deadline')return String(a.deadline||'9999').localeCompare(String(b.deadline||'9999'));const projectId = j => Number(j.designer_item_v55?.job_id ?? j.id);
const created = j => {
    const s = String(j.created_at ?? '').trim().replace(' ', 'T');
    return Date.parse(s && !/(Z|[+-]\d{2}:?\d{2})$/i.test(s) ? s+'Z' : s) || 0;
};
return created(b)-created(a)
    || projectId(b)-projectId(a)
    || Number(a.designer_item_v55?.item_index ?? 0)
       - Number(b.designer_item_v55?.item_index ?? 0)})}
function listing(){if(state.loadError)return `<div class="card" role="alert" style="padding:24px;color:#a32933"><h2>Gagal memuat Inbox SJR</h2><p>${esc(state.loadError)}</p><p>Ini masalah akses atau koneksi, bukan berarti tidak ada pekerjaan.</p></div>`;const all=state.jobs.filter(relevant),jobs=workspaceFiltered(),pages=Math.max(1,Math.ceil(jobs.length/workspaceState.pageSize));workspaceState.page=Math.min(workspaceState.page,pages);const from=(workspaceState.page-1)*workspaceState.pageSize,slice=jobs.slice(from,from+workspaceState.pageSize);
const count=s=>all.filter(j=>s.includes(j.status)).length;
return `<div class="sjr-v3-heading"><div><div class="eyebrow">${esc(roles[state.role])} / SJR</div><h1>${state.role==='designer'?'Inbox Designer':'Job Workspace'}</h1><p>${state.role==='designer'?'Kelola brief desain, revisi, dan hasil desain yang perlu diserahkan ke Marketing.':'Pantau seluruh pekerjaan, status, dan tindak lanjut sesuai divisi Anda.'}</p></div></div>
${state.role==='designer'?`<div class="sjr-v3-kpis"><div class="sjr-v3-kpi"><span class="sjr-v3-kpi-icon">▤</span><div><strong>${all.length}</strong><small>Total Tugas Desain</small></div></div><div class="sjr-v3-kpi"><span class="sjr-v3-kpi-icon">◷</span><div><strong>${count(['DESIGNER','AWAITING_DESIGNER'])}</strong><small>Menunggu Dikerjakan</small></div></div><div class="sjr-v3-kpi"><span class="sjr-v3-kpi-icon">↻</span><div><strong>${count(['REVISION','DESIGN_REVISION'])}</strong><small>Perlu Revisi</small></div></div><div class="sjr-v3-kpi"><span class="sjr-v3-kpi-icon">⚙</span><div><strong>${count(['DESIGN_IN_PROGRESS'])}</strong><small>Sedang Dikerjakan</small></div></div><div class="sjr-v3-kpi"><span class="sjr-v3-kpi-icon">✓</span><div><strong>${count(['REVIEW','DESIGN_REVIEW'])}</strong><small>Menunggu Review Marketing</small></div></div></div>`: `<div class="sjr-v3-kpis"><div class="sjr-v3-kpi"><span class="sjr-v3-kpi-icon">▤</span><div><strong>${all.length}</strong><small>Total Pekerjaan</small></div></div><div class="sjr-v3-kpi"><span class="sjr-v3-kpi-icon">◷</span><div><strong>${count(['DESIGNER'])}</strong><small>Menunggu Designer</small></div></div><div class="sjr-v3-kpi"><span class="sjr-v3-kpi-icon">↻</span><div><strong>${count(['REVISION','HPP_REVISION'])}</strong><small>Menunggu Revisi</small></div></div><div class="sjr-v3-kpi"><span class="sjr-v3-kpi-icon">⚙</span><div><strong>${all.filter(j=>j.status!=='DONE').length}</strong><small>Dalam Proses</small></div></div><div class="sjr-v3-kpi"><span class="sjr-v3-kpi-icon">✓</span><div><strong>${count(['DONE'])}</strong><small>HPP Disetujui</small></div></div></div>`}
<div class="sjr-v3-filterrow" id="wsFilterRow" hidden><label>Status <select id="wsStatus"><option value="all">Semua status</option>${Object.entries(state.role==='marketing'?{...statusText,HPP_RECEIVED:'HPP Diterima · Siap Susun PH'}:statusText).map(([k,v])=>`<option value="${k}" ${workspaceState.status===k?'selected':''}>${v}</option>`).join('')}</select></label><label>Kebutuhan Designer <select id="wsDesigner"><option value="all">Semua kebutuhan</option><option value="yes" ${workspaceState.designer==='yes'?'selected':''}>Perlu Designer</option><option value="no" ${workspaceState.designer==='no'?'selected':''}>Tanpa Designer</option></select></label><button type="button" id="wsClear" class="sjr-v3-button">Reset Filter</button></div>
<div class="sjr-v31-actions"><div class="sjr-v31-left"><label class="sjr-v3-search"><span>⌕</span><input type="search" id="wsSearch" placeholder="Cari No. SJR, pekerjaan, atau klien..." aria-label="Cari pekerjaan" value="${esc(workspaceState.search)}"></label><button type="button" id="wsFilterBtn" class="sjr-v3-button" aria-expanded="false">☷ Filter</button><label class="sjr-v3-button sjr-v3-sort">⇅ <select id="wsSort" aria-label="Urutkan pekerjaan"><option value="newest" ${workspaceState.sort==='newest'?'selected':''}>Terbaru</option><option value="deadline" ${workspaceState.sort==='deadline'?'selected':''}>Target Terdekat</option><option value="title" ${workspaceState.sort==='title'?'selected':''}>Nama Pekerjaan</option></select></label></div>${state.role==='marketing'?'<button type="button" class="btn sjr-v31-new" id="wsNewJob">＋ New Job</button>':''}</div>
<div class="sjr-v3-tablewrap"><table class="sjr-v3-table"><thead><tr><th>No. SJR</th><th>Pekerjaan</th><th>Klien</th><th>Kebutuhan Designer</th><th>Target Selesai</th><th>Status</th><th>Aksi</th></tr></thead><tbody id="wsResults">${slice.length?slice.map(j=>`<tr><td class="sjr-v3-code">${esc(j.code)}</td><td class="sjr-v3-title">${esc(j.title)}</td><td>${esc(j.client)}</td><td><span class="sjr-v3-pill ${j.designer?'sjr-v3-green':'sjr-v3-neutral'}">${j.designer?'Ya':'Tidak'}</span></td><td>${esc(sjrDate(j.deadline))}</td><td>${sjrV5511Status(j)}</td><td>${workspaceRowActions(j)}</td></tr>`).join(''):`<tr><td colspan="7" class="sjr-v3-empty">Tidak ada pekerjaan sesuai pencarian atau filter.</td></tr>`}</tbody></table><div class="sjr-v3-footer"><span>Menampilkan ${jobs.length?from+1:0}–${Math.min(from+workspaceState.pageSize,jobs.length)} dari ${jobs.length} pekerjaan</span><div class="sjr-v3-pager"><button type="button" data-page-num="${workspaceState.page-1}" ${workspaceState.page===1?'disabled':''}>‹</button><span>${workspaceState.page} / ${pages}</span><button type="button" data-page-num="${workspaceState.page+1}" ${workspaceState.page===pages?'disabled':''}>›</button></div></div></div>`}
function bindWorkspace(){const search=$('wsSearch');if(!search)return;const add=$('wsNewJob');if(add)add.onclick=()=>{state.modalOpen=true;render()};search.addEventListener('input',e=>{workspaceState.search=e.target.value;workspaceState.page=1;updateWorkspaceResults()});$('wsSort').addEventListener('change',e=>{workspaceState.sort=e.target.value;workspaceState.page=1;render()});$('wsFilterBtn').onclick=()=>{const row=$('wsFilterRow');row.hidden=!row.hidden;$('wsFilterBtn').setAttribute('aria-expanded',String(!row.hidden))};$('wsStatus').addEventListener('change',e=>{workspaceState.status=e.target.value;workspaceState.page=1;render()});$('wsDesigner').addEventListener('change',e=>{workspaceState.designer=e.target.value;workspaceState.page=1;render()});$('wsClear').onclick=()=>{workspaceState.status='all';workspaceState.designer='all';workspaceState.page=1;render()};document.querySelectorAll('[data-page-num]').forEach(b=>b.onclick=()=>{workspaceState.page=Number(b.dataset.pageNum);render()})}
function updateWorkspaceResults(){const existing=$('wsResults');if(!existing)return;const temp=document.createElement('div');temp.innerHTML=listing();const result=temp.querySelector('#wsResults');if(result){existing.innerHTML=result.innerHTML;existing.querySelectorAll('[data-open]').forEach(b=>b.onclick=()=>{state.selected=Number(b.dataset.open);state.page='detail';render()})}const footer=document.querySelector('.sjr-v3-footer');if(footer){footer.innerHTML=temp.querySelector('.sjr-v3-footer').innerHTML;footer.querySelectorAll('[data-page-num]').forEach(b=>b.onclick=()=>{workspaceState.page=Number(b.dataset.pageNum);render()})}}
function log(j,txt){j.logs.unshift({text:txt,time:new Date().toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'})})}function selectHtml(j){return `<div class="info-grid"><div class="infobox"><small>Nomor SJR</small><strong>${esc(j.code)}</strong></div><div class="infobox"><small>Klien</small><strong>${esc(j.client)}</strong></div><div class="infobox"><small>Target</small><strong>${esc(j.deadline)}</strong></div><div class="infobox"><small>Kuantitas</small><strong>${esc(j.qty)}</strong></div><div class="infobox"><small>Designer</small><strong>${j.designer?'Diperlukan':'Tidak diperlukan'}</strong></div><div class="infobox"><small>Status</small>${badge(j)}</div></div>`}function panel(j){if(j.persisted)return `<div class="card"><h2>Brief sudah terkirim</h2><p class="muted">Pekerjaan tersimpan di database pengujian. Tindakan Designer, review Marketing dan Produksi akan diaktifkan pada tahap berikutnya.</p></div>`;let s=j.status,r=state.role;let q=(title,desc,field,placeholder,btn,act,cls='')=>`<div class="card"><h2>${title}</h2><p class="muted">${desc}</p><form data-action="${act}">${field?`<div class="field"><label>${field}</label><textarea required name="message" placeholder="${placeholder}"></textarea></div>`:''}<div class="actions"><button class="btn ${cls}" type="submit">${btn}</button></div></form></div>`;if(r==='designer'&&['DESIGNER','REVISION'].includes(s))return q('Kirim Hasil Desain','Simulasikan penyerahan file desain dengan memasukkan nama berkas atau tautan referensi.','Referensi / nama file desain','Contoh: desain-display-v2.pdf','Kirim ke Marketing','submitDesign');if(r==='marketing'&&s==='REVIEW')return `<div class="card"><h2>Review Desain oleh Marketing</h2><p class="muted">Hasil Designer: <strong>${esc(j.designResult||'-')}</strong></p><div class="grid"><form data-action="revision"><div class="field"><label>Catatan revisi *</label><textarea name="message" required placeholder="Jelaskan bagian yang perlu diperbaiki"></textarea></div><div class="actions"><button class="btn danger">Minta Revisi Desain</button></div></form><form data-action="approveDesign"><div class="notice good">Jika sudah sesuai, hasil desain final akan diteruskan ke Inbox Produksi.</div><div class="actions"><button class="btn">Setujui & Teruskan ke Produksi →</button></div></form></div></div>`;if(r==='marketing'&&s==='CLARIFICATION')return q('Jawab Klarifikasi Produksi',`Pertanyaan: ${esc(j.clarification||'-')}`,'Jawaban / klarifikasi','Jelaskan informasi yang diminta','Kirim Jawaban ke Produksi','replyClarification');if(r==='production'&&s==='PRODUCTION')return `<div class="card"><h2>Pemeriksaan Awal Produksi</h2><p class="muted">Baca Brief, pastikan kebutuhan pekerjaan jelas.</p><div class="grid"><form data-action="clarify"><div class="field"><label>Pertanyaan klarifikasi *</label><textarea name="message" required placeholder="Informasi apa yang belum jelas?"></textarea></div><div class="actions"><button class="btn secondary">Minta Klarifikasi</button></div></form><form data-action="startTechnical"><div class="notice good">Brief siap untuk dipersiapkan secara teknis.</div><div class="actions"><button class="btn">Mulai Persiapan Teknis →</button></div></form></div></div>`;if(r==='production'&&s==='TECHNICAL')return q('Persiapan Teknis','Masukkan ringkasan metode produksi dan kebutuhan material.','Rencana teknis *','Material, ukuran, metode, mesin...','Lanjut Hitung HPP','saveTechnical');if(r==='production'&&['HPP','HPP_REVISION'].includes(s))return `<div class="card"><h2>${s==='HPP_REVISION'?'Perbaiki Perhitungan HPP':'Perhitungan HPP'}</h2>${j.hppFeedback?`<div class="notice warn">Catatan Manager: ${esc(j.hppFeedback)}</div>`:''}<form data-action="submitHpp"><div class="fields"><div class="field"><label>Estimasi HPP (Rupiah) *</label><input name="hpp" type="number" min="1" step="1" required placeholder="Contoh: 12500000"></div><div class="field"><label>Catatan biaya</label><input name="message" placeholder="Bahan, proses, tenaga kerja..."></div></div><div class="actions"><button class="btn">Kirim untuk Persetujuan HPP →</button></div></form></div>`;if(r==='manager'&&s==='APPROVAL')return `<div class="card"><h2>Persetujuan HPP — Manager Produksi</h2><p class="muted">HPP diajukan: <strong>Rp ${Number(j.hpp||0).toLocaleString('id-ID')}</strong></p><div class="grid"><form data-action="reviseHpp"><div class="field"><label>Catatan perbaikan *</label><textarea name="message" required placeholder="Keterangan perubahan biaya"></textarea></div><div class="actions"><button class="btn danger">Minta Perbaikan HPP</button></div></form><form data-action="approveHpp"><div class="notice good">Setujui perhitungan HPP untuk menyelesaikan tahap biaya.</div><div class="actions"><button class="btn">Setujui HPP ✓</button></div></form></div></div>`;return `<div class="card"><h2>Tidak ada tindakan untuk divisi ini saat ini</h2><p class="muted">Pantau status pekerjaan. Pilih divisi lain di pojok kanan atas untuk menyimulasikan langkah berikutnya.</p></div>`}function sjrV3FormatType(file){return String(file.name||'').split('.').pop().toUpperCase().slice(0,8)||'FILE'}
function sjrV3TypeClass(type){return type==='ZIP'?' zip':(['PNG','JPG','JPEG','WEBP','GIF'].includes(type)?' image':'')}
function sjrV3FileCard(a,href,meta){const type=sjrV3FormatType(a);return `<div class="sjr-v3-file"><span class="sjr-v3-fileicon${sjrV3TypeClass(type)}">${esc(type)}</span><div class="sjr-v3-fileinfo"><b>${esc(a.name)}</b><small>${esc(meta)}</small></div>${href?`<a class="sjr-v3-action" href="${esc(href)}" title="Unduh ${esc(a.name)}" aria-label="Unduh ${esc(a.name)}" target="_blank" rel="noopener">⇩</a>`:''}</div>`}
function sjrV3Versions(j){const target=document.getElementById('sjrV3DesignResults');if(!target)return;const versions=(j.sjrVersions||[]).slice().sort((a,b)=>b.version-a.version);if(!versions.length){target.innerHTML='<p class="sjr-v3-muted">Belum ada hasil desain yang dikirim.</p>';return}const approved=j.status==='DESIGN_APPROVED';const current=versions[0];const tab=state.sjrV3Tab||'approved';const selected=tab==='all'?versions:approved?[current]:versions.slice(0,1);target.innerHTML=`<div class="sjr-v3-tabs"><button type="button" data-sjr-v3-tab="approved" class="${tab==='approved'?'active':''}">${approved?'Versi disetujui':'Versi terbaru'}</button><button type="button" data-sjr-v3-tab="all" class="${tab==='all'?'active':''}">Semua versi (${versions.length})</button></div>${selected.map(v=>`<div class="sjr-v3-version"><div class="sjr-v3-versionhead"><strong>Versi ${esc(v.version)}</strong><span class="sjr-v3-muted">${esc(v.sentAt||'')}</span></div><div class="sjr-v3-versionbody"><div style="font-size:12px">Catatan Designer: ${esc(v.note||'-')}</div>${(v.files||[]).map(f=>sjrV3FileCard({name:f.name},f.downloadUrl,(f.name.split('.').pop()||'FILE').toUpperCase()+' · '+(f.sizeText||'-'))).join('')||'<p class="sjr-v3-muted">Tidak ada file.</p>'}</div></div>`).join('')}${approved?'<div class="sjr-v3-note">Desain disetujui Marketing dan menunggu integrasi antrean Produksi SJR.</div>':''}`;target.querySelectorAll('[data-sjr-v3-tab]').forEach(b=>b.onclick=()=>{state.sjrV3Tab=b.dataset.sjrV3Tab;sjrV3Versions(j)})}
async function sjrV3LoadDesign(j){if(!j.designer||!j.persisted)return;try{const res=await fetch('/sjr/api/design-detail?sjr='+encodeURIComponent(j.code),{credentials:'same-origin',headers:{'Accept':'application/json'}});if(!res.ok)throw new Error('detail desain tidak tersedia');const data=await res.json();if(state.selected!==j.id||state.page!=='detail')return;j.sjrVersions=Array.isArray(data.submissions)?data.submissions:[];sjrV3Versions(j)}catch(e){const el=document.getElementById('sjrV3DesignResults');if(el)el.innerHTML='<p class="sjr-v3-muted">Detail hasil desain belum dapat dimuat. Gunakan ikon buka untuk melihat versi pada Design Workspace.</p>'}}

// SJR_V55_DESIGNER_ITEM_INBOX_READ_ONLY
const sjrV54Cache=new Map();
async function sjrV54Load(j){
 if(!j?.multi_item||sjrV54Cache.has(j.id))return;
 sjrV54Cache.set(j.id,{loading:true});
 try{
  const r=await fetch('/simple-jobs/api/jobs-v52/'+encodeURIComponent(j.id),{credentials:'same-origin',headers:{'Accept':'application/json'}});
  if(!r.ok)throw new Error('Gagal membaca item Project (HTTP '+r.status+').');
  const data=await r.json();sjrV54Cache.set(j.id,{data});
 }catch(e){sjrV54Cache.set(j.id,{error:e.message});}
 if(state.page==='detail'&&state.selected===j.id)render();
}
function sjrV541RichPlain(text){
 // Existing V5.2 API stores plain text. Escape first and auto-link validated URLs;
 // do not attempt to reconstruct formatting that was never persisted.
 const plain=String(text||'-');const urlRe=/https?:\/\/[^\s<>"']+/g;
 let out='',last=0,match;
 while((match=urlRe.exec(plain))!==null){
  const raw=match[0],clean=raw.replace(/[.,;!?)]+$/,'');
  out+=esc(plain.slice(last,match.index));
  if(clean){out+='<a href="'+esc(clean)+'" target="_blank" rel="noopener noreferrer">'+esc(clean)+'</a>'+esc(raw.slice(clean.length));}
  else out+=esc(raw);
  last=match.index+raw.length;
 }
 return out+esc(plain.slice(last));
}
function sjrActivityTime(value){
 if(!value)return 'Waktu tidak tersedia';
 let s=String(value).trim().replace(' ','T');
 if(!/(Z|[+-]\d{2}:?\d{2})$/i.test(s))s+='Z';
 const d=new Date(s);if(!Number.isFinite(d.getTime()))return 'Waktu tidak tersedia';
 const date=new Intl.DateTimeFormat('id-ID',{timeZone:'Asia/Jakarta',day:'2-digit',month:'short',year:'numeric'}).format(d);
 const time=new Intl.DateTimeFormat('id-ID',{timeZone:'Asia/Jakarta',hour:'2-digit',minute:'2-digit',hourCycle:'h23'}).format(d).replace('.',':');
 return date+' · '+time+' WIB';
}
function sjrActivitySortedV2(events){
 const stamp=e=>{if(!e.at)return -Infinity;let s=String(e.at).trim().replace(' ','T');if(!/(Z|[+-]\d{2}:?\d{2})$/i.test(s))s+='Z';const n=Date.parse(s);return Number.isFinite(n)?n:-Infinity;};
 return events.slice().reverse().sort((a,b)=>{const x=stamp(a),y=stamp(b);return x===y?0:y>x?1:-1;});
}
function sjrActivityRoleV2(role){return '<span class="sjr-activity-role" data-role="'+esc(role)+'">'+esc(role)+'</span>';}
const sjrWorkflowActivity = new Map();
async function sjrLoadWorkflowActivity(job){
 if(sjrWorkflowActivity.has(job.id))return;
 sjrWorkflowActivity.set(job.id,{loading:true});
 try{
  const response=await fetch('/simple-jobs/api/jobs-v52/'+encodeURIComponent(job.id)+'?workflow_activity=1',{
   credentials:'same-origin',headers:{'Accept':'application/json'}
  });
  if(!response.ok)throw new Error('Gagal membaca alur Project');
  const data=await response.json();
  sjrWorkflowActivity.set(job.id,{events:data.activity});
 }catch{
  sjrWorkflowActivity.set(job.id,{error:true});
 }
 const timeline=$('sjrV5511Activity'),detail=sjrV54Cache.get(job.id)?.data;
 if(state.page==='detail'&&state.selected===job.id&&timeline&&detail?.items){
  timeline.innerHTML=sjrV5511Activity(detail.items,job);
 }
}
function sjrV5511Activity(items,job){
 const events=[{title:'Project dibuat oleh Marketing',note:'Project '+String(job.code||'')+' tersimpan; '+items.length+' item',role:'Marketing',order:-1,at:job.created_at}];
 for(const [index,item] of items.entries()){
  if(!item.requires_designer)continue;
  const id=Number(item.id),rec=sjrV554Cache.get(id),name=String(item.item_name||('Item '+(index+1)));
  events.push({title:name+' · Brief Designer tersedia',note:'Deadline '+sjrDate(item.designer_deadline),role:'Marketing',order:index,at:item.created_at});
  if(rec?.data){
   const versions=[...(rec.data.versions||[])].sort((a,b)=>Number(a.version)-Number(b.version));
   for(const version of versions){
    const rev=(rec.data.reviews||[]).find(r=>Number(r.submission_id)===Number(version.id));
    const ver='Versi '+Number(version.version);
    events.push({title:name+' · '+ver+(version.state==='DRAFT'?' disimpan sebagai Draft':' dikirim Designer'),note:String(version.note||'-'),role:'Designer',order:index*100+Number(version.version)*2,at:version.state==='DRAFT'?version.created_at:version.submitted_at});
    if(rev)events.push({title:name+' · '+ver+(rev.decision==='APPROVED'?' disetujui Marketing':' diminta revisi'),note:String(rev.note||'-'),role:'Marketing',order:index*100+Number(version.version)*2+1,at:rev.created_at});
   }
  }
 }
 const workflow=sjrWorkflowActivity.get(job.id);
 for(const event of workflow?.events||[]){
  const role=event.key.startsWith('procurement:')?'Procurement'
   :event.key==='handoff'||event.key.startsWith('clarification-revision:')?'Marketing'
   :'Asst. Manager Produksi';
  events.push({title:event.title,note:event.detail,actor:event.actor,role,at:event.at});
 }
 const feedback=workflow?.error?'<p role="status">Riwayat alur Project gagal dimuat. Muat ulang halaman untuk mencoba lagi.</p>'
  :workflow?.loading?'<p role="status">Memuat riwayat alur Project…</p>':'';
 return feedback+sjrActivitySortedV2(events).map(e=>`<div class="sjr-v5511-event">${sjrActivityRoleV2(e.role)}<strong>${esc(e.title)}</strong>${e.note?`<small>${esc(e.note)}</small>`:''}${e.actor?`<small>${esc(e.actor)}</small>`:''}<span class="sjr-activity-time"><i class="bi bi-clock" aria-hidden="true"></i>${esc(sjrActivityTime(e.at))}</span></div>`).join('');
}
// SJR_V560_PROJECT_READINESS_UI - computed display only; POST revalidates on server.
function sjrV560Readiness(items, sent){
 const all=Array.isArray(items)?items:[];
 const needs=all.filter(x=>!!x.requires_designer);
 const incomplete=needs.filter(x=>String(x.design_state)!=='APPROVED');
 return {ready:all.length>0&&incomplete.length===0, sent:!!sent, approved:needs.length-incomplete.length,
   needed:needs.length, total:all.length, incomplete};
}
// SJR_PRODUCTION_CONFIRM_DIALOG_V1
function sjrConfirmProduction(jobId){
 if(document.querySelector('dialog.sjr-confirm-dialog[open]'))return Promise.resolve(false);
 const j=state.jobs.find(x=>Number(x.id)===Number(jobId));
 const entry=sjrV54Cache.get(j?.id??jobId)?.data;
 if(!j||!entry||!Array.isArray(entry.items))return Promise.resolve(false);
 const items=entry.items;
 const ready=sjrV560Readiness(items,entry.job?.status==='MULTI_ITEM_SENT'&&!entry.clarification);
 if(!ready.ready||ready.sent)return Promise.resolve(false);
 const d=document.createElement('dialog');d.id='sjrConfirmProductionDialog';d.className='sjr-confirm-dialog';d.setAttribute('aria-labelledby','sjrProductionConfirmTitle');d.setAttribute('aria-describedby','sjrProductionConfirmDesc');
 d.innerHTML=`<div class="sjr-confirm-top"><span class="sjr-confirm-symbol"><i class="bi bi-send sjr-fixed-bi" aria-hidden="true"></i></span><button type="button" class="sjr-confirm-close" aria-label="Tutup"><i class="bi bi-x-lg sjr-fixed-bi" aria-hidden="true"></i></button></div><h2 id="sjrProductionConfirmTitle">Kirim Project ke Produksi?</h2><p id="sjrProductionConfirmDesc">Seluruh Project beserta semua item dan lampiran akan dikirim ke Produksi.</p><div class="sjr-confirm-summary"><div><span>Nomor SJR</span><strong data-code></strong></div><div><span>Nama Project</span><strong data-title></strong></div><div><span>Jumlah item</span><strong data-total></strong></div><div><span>Desain disetujui</span><strong data-approved></strong></div></div><div class="sjr-confirm-warning"><i class="bi bi-lock sjr-fixed-bi" aria-hidden="true"></i><div><strong>Pengiriman tidak dapat dibatalkan</strong><p>Pastikan seluruh item dan lampiran sudah benar sebelum melanjutkan.</p></div></div><div class="sjr-confirm-actions"><button type="button" class="sjr-confirm-cancel">Batal</button><button type="button" class="sjr-confirm-send"><i class="bi bi-send sjr-fixed-bi" aria-hidden="true"></i> Kirim ke Produksi</button></div>`;
 d.querySelector('[data-code]').textContent=j.code||'-';d.querySelector('[data-title]').textContent=j.title||'-';d.querySelector('[data-total]').textContent=ready.total+' item';d.querySelector('[data-approved]').textContent=ready.needed?ready.approved+'/'+ready.needed+' disetujui':'Tidak memerlukan Designer';
 return new Promise(resolve=>{
  let finished=false;const previous=document.activeElement;
  const finish=ok=>{if(finished)return;finished=true;if(d.open)d.close();d.remove();if(previous?.isConnected)previous.focus({preventScroll:true});resolve(ok);};
  d.querySelector('.sjr-confirm-close').onclick=()=>finish(false);d.querySelector('.sjr-confirm-cancel').onclick=()=>finish(false);d.querySelector('.sjr-confirm-send').onclick=()=>finish(true);
  d.addEventListener('cancel',e=>{e.preventDefault();finish(false)});d.addEventListener('close',()=>finish(false));
  document.body.append(d);try{d.showModal();d.querySelector('.sjr-confirm-cancel').focus();}catch(e){finish(false);}
 });
}

function sjrV2dWire(job){
 const data=sjrV54Cache.get(job.id)?.data, c=data?.clarification;
 const field=$('sjrClarificationAnswer'), save=$('sjrV2dSave'), send=$('sjrV560Send'), feedback=$('sjrV2dFeedback');
 if(!c||!field||!save||!send||!feedback)return;
 const ready=sjrV560Readiness(data.items,false).ready;
 const refresh=()=>{send.disabled=!ready||!field.value.trim()||save.disabled;};
 field.addEventListener('input',refresh);refresh();
 save.onclick=async()=>{
  const answer=field.value;save.disabled=true;refresh();feedback.textContent='Menyimpan...';
  try{
   const response=await fetch('/simple-jobs/api/jobs-v52/'+encodeURIComponent(job.id)+'/clarification-draft',{method:'POST',credentials:'same-origin',headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content||''},body:JSON.stringify({review_id:c.id,answer})});
   const result=await response.json();if(!response.ok)throw new Error(result.message||'Draft gagal disimpan.');
   const current=sjrV54Cache.get(job.id)?.data?.clarification;if(current&&current.id===c.id)current.marketing_answer_draft=answer;
   feedback.textContent='Draft jawaban tersimpan.';
  }catch(e){feedback.textContent=e.message||'Draft gagal disimpan.';}
  finally{save.disabled=false;refresh();}
 };
}
async function sjrV560Send(jobId){
 const btn=document.getElementById('sjrV560Send');
 if(!btn||btn.disabled)return;
 const clarification=sjrV54Cache.get(jobId)?.data?.clarification;
 const answer=clarification?document.getElementById('sjrClarificationAnswer')?.value.trim():null;
 if(clarification&&!answer){const field=document.getElementById('sjrClarificationAnswer');field?.reportValidity();field?.focus();return;}
 if(!await sjrConfirmProduction(jobId))return;
 if(!btn.isConnected||btn.disabled)return;
 btn.disabled=true;
 const msg=document.getElementById('sjrV560Message');
 try{
  const r=await fetch('/simple-jobs/api/jobs-v56/'+encodeURIComponent(jobId)+'/handoff',{
   method:'POST',credentials:'same-origin',headers:{'Accept':'application/json','Content-Type':'application/json',
    'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content||''},body:JSON.stringify({clarification_answer:answer})});
  const data=await r.json();
  if(!r.ok)throw new Error(data.message||Object.values(data.errors||{}).flat().join(' ')||'Pengiriman Project gagal.');
  const job=state.jobs.find(x=>Number(x.id)===Number(jobId));
  if(job){job.status='MULTI_ITEM_SENT';job.multi_item=true;}
  sjrV54Cache.delete(jobId);
  sjrWorkflowActivity.delete(jobId);
  await sjrV54Load(job);
  notify('Project berhasil dikirim ke Production Inbox Multi-Item.');
 }catch(e){if(msg){msg.textContent=e.message;msg.hidden=false;}btn.disabled=false;}
}

// SJR_MARKETING_ITEM_WORKSPACE_V2
const sjrMIWSelection=new Map();
function sjrMIWStatus(i){
 const state=i.requires_designer?i.design_state:'NOT_REQUIRED';
 const icons={APPROVED:'check-circle-fill',NOT_REQUIRED:'check-circle',REVISION_REQUESTED:'exclamation-circle-fill',IN_REVIEW:'eye',PENDING:'clock',DRAFT:'pencil-square'};
 return {label:sjrV554State(state),icon:icons[state]||'clock',tone:['APPROVED','NOT_REQUIRED'].includes(state)?'green':state==='REVISION_REQUESTED'?'red':state==='IN_REVIEW'?'blue':'amber'};
}
// SJR_MARKETING_ITEM_WORKSPACE_V21
function sjrMIWSync(list, smooth=false){
 const tabs=[...list.querySelectorAll('[data-miw-tab]')];
 const i=tabs.findIndex(b=>b.getAttribute('aria-selected')==='true');if(i<0)return;
 const prev=list.querySelector('[data-miw-prev]'),next=list.querySelector('[data-miw-next]'),pick=list.querySelector('[data-miw-pick]');
 if(prev)prev.disabled=i===0;if(next)next.disabled=i===tabs.length-1;if(pick)pick.value=tabs[i].dataset.miwId;
 const counter=list.querySelector('[data-miw-counter]');if(counter)counter.textContent=`Item ${i+1} dari ${tabs.length}`;
 const tab=tabs[i],strip=tab.parentElement,a=tab.getBoundingClientRect(),b=strip.getBoundingClientRect();
 let delta=a.left<b.left?a.left-b.left-2:a.right>b.right?a.right-b.right+2:0;
 if(delta)strip.scrollBy({left:delta,behavior:smooth&&!matchMedia('(prefers-reduced-motion: reduce)').matches?'smooth':'instant'});
}
function sjrMIWActivate(tab){
 const list=tab.closest('.sjr-miw-list');if(!list)return;
 const tabs=[...list.querySelectorAll('[data-miw-tab]')],old=tabs.findIndex(b=>b.getAttribute('aria-selected')==='true'),now=tabs.indexOf(tab);
 if(now<0||old===now)return;
 const key=tab.dataset.miwId;sjrMIWSelection.set(list.dataset.miwProject,key);
 tabs.forEach(b=>{const active=b===tab;b.setAttribute('aria-selected',String(active));b.tabIndex=active?0:-1;});
 let panel=null;list.querySelectorAll('[data-miw-panel]').forEach(p=>{p.getAnimations().forEach(a=>a.cancel());p.hidden=p.dataset.miwPanel!==key;if(!p.hidden)panel=p;});
 sjrMIWSync(list,true);
 if(panel&&old>=0&&!matchMedia('(prefers-reduced-motion: reduce)').matches&&panel.animate){
 panel.animate([{transform:`translateX(${now>old?42:-42}px)`,opacity:.15},{transform:'translateX(0)',opacity:1}],{duration:280,easing:'cubic-bezier(.22,.61,.36,1)'});
 }
}
// Only react to newly rendered item lists, not review-slot updates.
const sjrMIWObserver=new MutationObserver(records=>{
 for(const rec of records)for(const node of rec.addedNodes){if(node.nodeType!==1)continue;
 const lists=node.matches('.sjr-miw-list')?[node]:node.querySelectorAll('.sjr-miw-list');
 for(const list of lists)requestAnimationFrame(()=>{if(list.isConnected)sjrMIWSync(list);});}
});
sjrMIWObserver.observe(document.documentElement,{childList:true,subtree:true});
document.addEventListener('change',e=>{
 const pick=e.target.closest('.sjr-miw-list [data-miw-pick]');if(!pick)return;
 const tab=[...pick.closest('.sjr-miw-list').querySelectorAll('[data-miw-tab]')].find(t=>t.dataset.miwId===pick.value);if(tab)sjrMIWActivate(tab);
});
document.addEventListener('click',e=>{
 const btn=e.target.closest('.sjr-miw-list [data-miw-prev],.sjr-miw-list [data-miw-next]');if(!btn)return;
 const tabs=[...btn.closest('.sjr-miw-list').querySelectorAll('[data-miw-tab]')],i=tabs.findIndex(t=>t.getAttribute('aria-selected')==='true');
 const next=tabs[i+(btn.hasAttribute('data-miw-next')?1:-1)];if(next)sjrMIWActivate(next);
});
document.addEventListener('click',e=>{
 const tab=e.target.closest('.sjr-miw-list [data-miw-tab]');if(tab){sjrMIWActivate(tab);return;}
 const btn=e.target.closest('.sjr-miw-preview button[data-miw-step],.sjr-miw-preview button[data-miw-index]');if(!btn)return;
 const fig=btn.closest('.sjr-miw-preview'),slides=[...fig.querySelectorAll('.sjr-miw-slide')];if(!slides.length)return;
 const n=btn.hasAttribute('data-miw-index')?Number(btn.dataset.miwIndex):(Number(fig.dataset.miwCurrent)+Number(btn.dataset.miwStep)+slides.length)%slides.length;
 if(!slides[n])return;fig.dataset.miwCurrent=String(n);slides.forEach((a,k)=>a.hidden=k!==n);
 fig.querySelector('.sjr-miw-count').textContent='Referensi '+(n+1)+' dari '+slides.length;
 fig.querySelector('.sjr-miw-open').href=slides[n].href;
 const dl=fig.querySelector('.sjr-miw-download');dl.href=slides[n].href;dl.download=slides[n].dataset.filename;
 fig.querySelector('.sjr-miw-filename').textContent=slides[n].dataset.filename;
 fig.querySelectorAll('[data-miw-index]').forEach((b,k)=>b.setAttribute('aria-current',String(k===n)));
});
document.addEventListener('keydown',e=>{
 const tab=e.target.closest('.sjr-miw-list [data-miw-tab]');if(!tab||!['ArrowLeft','ArrowRight','Home','End'].includes(e.key))return;
 const tabs=[...tab.parentElement.querySelectorAll('[data-miw-tab]')],i=tabs.indexOf(tab);
 const n=e.key==='Home'?0:e.key==='End'?tabs.length-1:(i+(e.key==='ArrowRight'?1:-1)+tabs.length)%tabs.length;
 e.preventDefault();sjrMIWActivate(tabs[n]);tabs[n].focus({preventScroll:true});
});

document.addEventListener('submit',async e=>{
 const f=e.target;if(!f.matches('[data-sjr-clarification-item]'))return;
 e.preventDefault();const j=state.jobs.find(x=>Number(x.id)===Number(f.dataset.job));if(!j)return;
 const b=f.querySelector('button[type=submit]');b.disabled=true;
 try{const r=await fetch('/simple-jobs/api/jobs-v52/'+encodeURIComponent(j.id)+'/clarification-item',{method:'POST',credentials:'same-origin',headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content||''},body:JSON.stringify({item_id:Number(f.dataset.item),quantity:Number(f.elements.quantity.value),item_name:f.elements.item_name.value,dimensions:f.elements.dimensions.value,dimension_unit:f.elements.dimension_unit.value,design_revision:!!f.elements.design_revision?.checked,designer_brief:f.elements.designer_brief?.value||'',designer_deadline:f.elements.designer_deadline?.value||null})});const d=await r.json();if(!r.ok)throw new Error(Object.values(d.errors||{}).flat().join(' ')||d.message);f.closest('dialog')?.close();sjrV54Cache.delete(j.id);await sjrV54Load(j);}catch(err){f.querySelector('[data-revision-error]').textContent=err.message;b.disabled=false;}
});
document.addEventListener('click',e=>{
 const open=e.target.closest('[data-sjr-open-revision]');if(open){document.getElementById('sjrRevision-'+open.dataset.sjrOpenRevision)?.showModal();return;}
 const close=e.target.closest('[data-sjr-close-revision]');if(close)close.closest('dialog')?.close();
});
function sjrMultiDetail(j){
 const entry=sjrV54Cache.get(j.id);
 const hppReceived=workspaceJobStatus(j)==='HPP_RECEIVED';
 const hppStage=hppReceived
  ? `<div class="sjr-v54-notice sjr-hpp-stage"><strong>HPP Diterima · Siap Susun PH</strong><a class="btn" href="${esc(j.final_hpp_url)}">Lihat HPP Final</a></div>`
  : '';
 const h=`<div class="sjr-detail-heading"><div><div class="eyebrow">MARKETING / DETAIL PROJECT / ${esc(j.code)}</div><h1>${esc(j.title)}</h1><p>${esc(j.client)} · Target ${esc(sjrDate(j.deadline))}</p></div><div class="sjr-detail-top-actions"><button class="btn outline" id="back">← Job Workspace</button></div></div>`;
 if(!entry||entry.loading)return `<div class="sjr-detail-v44 sjr-marketing-project-detail">${h}<section class="card sjr-detail-card" role="status">Memuat daftar item dan preview Project...</section></div>`;
 if(entry.error)return `<div class="sjr-detail-v44 sjr-marketing-project-detail">${h}<section class="card sjr-detail-card" role="alert"><h2>Detail belum dapat dimuat</h2><p>${esc(entry.error)}</p><p>Periksa sesi Marketing dan API V5.2. Data yang sudah tersimpan tidak berubah.</p><button class="btn" id="sjrV54Retry" type="button">Coba Lagi</button></section></div>`;
 const d=entry.data,items=Array.isArray(d.items)?d.items:[],attachments=Array.isArray(d.attachments)?d.attachments:[];
 const job=d.job||{},readiness=sjrV560Readiness(items,job.status==='MULTI_ITEM_SENT'&&!d.clarification),totalQty=items.reduce((v,i)=>v+(Number(i.quantity)||0),0),designers=items.filter(i=>i.requires_designer).length;
 const info=[['Nomor SJR',j.code],['Klien',job.client_name||j.client],['PIC Pelanggan',job.client_pic||'-'],['Total Kuantitas',totalQty+' unit']];
 const projectKey=String(j.id),selected=sjrMIWSelection.get(projectKey);
 const activeIndex=Math.max(0,items.findIndex(i=>String(i.id)===selected));
 const tabStrip=items.length?`<div class="sjr-miw-tabs" role="tablist" aria-label="Daftar Item Project">${items.map((i,idx)=>{const s=sjrMIWStatus(i);return `<button type="button" id="sjr-miw-tab-${idx}" role="tab" data-miw-tab data-miw-id="${esc(String(i.id))}" aria-controls="sjr-miw-panel-${idx}" aria-selected="${idx===activeIndex}" tabindex="${idx===activeIndex?0:-1}" title="${esc(i.item_name)}: ${esc(s.label)}"><span class="sjr-miw-tab-top"><span class="sjr-miw-number">${idx+1}</span><i class="bi bi-${s.icon} sjr-miw-${s.tone}" aria-label="${esc(s.label)}"></i></span><span class="sjr-miw-tab-name">${esc(i.item_name)}</span></button>`;}).join('')}</div>`:'';
 const tabs=items.length?`${items.length>1?`<div class="sjr-miw-toolbar"><span data-miw-counter aria-live="polite">Item ${activeIndex+1} dari ${items.length}</span>${items.length>10?`<select data-miw-pick aria-label="Pilih item">${items.map((i,n)=>`<option value="${esc(String(i.id))}" ${n===activeIndex?'selected':''}>${n+1}. ${esc(i.item_name)}</option>`).join('')}</select>`:''}</div>`:''}<div class="sjr-miw-navigation">${items.length>1?`<button type="button" class="sjr-miw-arrow" data-miw-prev aria-label="Item sebelumnya" title="Previous Item" ${activeIndex===0?'disabled':''}><i class="bi bi-chevron-left" aria-hidden="true"></i></button>`:''}${tabStrip}${items.length>1?`<button type="button" class="sjr-miw-arrow" data-miw-next aria-label="Item berikutnya" title="Next Item" ${activeIndex===items.length-1?'disabled':''}><i class="bi bi-chevron-right" aria-hidden="true"></i></button>`:''}</div>`:'';
 const body=items.map((i,idx)=>{
  const needs=!!i.requires_designer,prev=Array.isArray(i.previews)?i.previews:[],s=sjrMIWStatus(i);
  const url=p=>'/simple-jobs/api/jobs-v52/'+encodeURIComponent(j.id)+'/previews/'+encodeURIComponent(p.id);
  const gallery=`<figure class="sjr-miw-preview" data-miw-current="0"><div class="sjr-miw-preview-title">Preview Item <small>${prev.length} gambar</small></div>${prev.length?`<div class="sjr-miw-frame">${prev.map((p,n)=>`<a class="sjr-miw-slide" ${n?'hidden':''} href="${url(p)}" data-filename="${esc(p.original_name||'Referensi')}" target="_blank" rel="noopener" title="Buka gambar asli"><img src="${url(p)}" alt="Referensi ${n+1}: ${esc(i.item_name)}" loading="lazy"></a>`).join('')}<div class="sjr-miw-caption"><span class="sjr-miw-count" aria-live="polite">Referensi 1 dari ${prev.length}</span><a class="sjr-miw-open" href="${url(prev[0])}" target="_blank" rel="noopener" aria-label="Buka gambar asli" title="Buka gambar asli"><i class="bi bi-arrows-fullscreen" aria-hidden="true"></i></a></div></div>${prev.length>1?`<div class="sjr-miw-nav"><button type="button" data-miw-step="-1" aria-label="Gambar sebelumnya"><i class="bi bi-chevron-left" aria-hidden="true"></i></button>${prev.map((p,n)=>`<button type="button" data-miw-index="${n}" aria-label="Referensi ${n+1}" aria-current="${n===0}"><span></span></button>`).join('')}<button type="button" data-miw-step="1" aria-label="Gambar berikutnya"><i class="bi bi-chevron-right" aria-hidden="true"></i></button></div>`:''}<div class="sjr-miw-file"><small class="sjr-miw-filename">${esc(prev[0].original_name||'Referensi')}</small><a class="sjr-miw-download" href="${url(prev[0])}" download="${esc(prev[0].original_name||'Referensi')}" aria-label="Unduh referensi" title="Unduh referensi"><i class="bi bi-file-earmark-arrow-down-fill" aria-hidden="true"></i></a></div>`:'<p class="sjr-v54-muted">Belum ada preview untuk item ini.</p>'}</figure>`;
  const brief=needs?`<div class="sjr-v541-design-label">Brief Designer</div><p>${esc(i.designer_brief||'-')}</p><div class="sjr-v541-design-foot"><span>Deadline: ${esc(sjrDate(i.designer_deadline)||'-')}</span><span>Status: ${esc(s.label)}</span></div>`:'<div class="sjr-v541-no-designer">Item ini tidak membutuhkan proses Designer.</div>';
  const review=needs?`<div class="sjr-v554-review-slot" data-review-item="${Number(i.id)}">Memuat riwayat hasil desain...</div>`:'';
  return `<section class="sjr-miw-panel" id="sjr-miw-panel-${idx}" role="tabpanel" aria-labelledby="sjr-miw-tab-${idx}" data-miw-panel="${esc(String(i.id))}" ${idx===activeIndex?'':'hidden'}><div class="sjr-miw-header"><div class="sjr-v541-ident"><span class="index">ITEM ${idx+1} DARI ${items.length}</span><strong>${esc(i.item_name)}</strong><div class="sjr-v541-meta"><span>${esc(i.dimensions)} ${esc(i.dimension_unit)}</span><span>Qty ${esc(i.quantity)}</span><span>${prev.length} preview</span></div></div><div class="sjr-v2c-item-actions"><div class="sjr-miw-status sjr-miw-${s.tone}">${esc(s.label)}</div>${d.clarification?`<button type="button" class="btn outline" data-sjr-open-revision="${Number(i.id)}"><i class="bi bi-pencil"></i> Edit Item</button>`:''}</div></div><div class="sjr-v541-designer-box sjr-miw-content"><div class="sjr-miw-grid"><div class="sjr-miw-brief">${brief}</div>${gallery}</div>${review}${d.clarification?`<dialog class="sjr-confirm-dialog sjr-revision-dialog" id="sjrRevision-${Number(i.id)}"><h2>Edit Item Project</h2><form data-sjr-clarification-item data-job="${Number(j.id)}" data-item="${Number(i.id)}"><label>Nama item<input name="item_name" maxlength="250" required value="${esc(i.item_name)}"></label><label>Dimensi<input name="dimensions" maxlength="150" required value="${esc(i.dimensions)}"></label><label>Satuan dimensi<input name="dimension_unit" maxlength="20" required value="${esc(i.dimension_unit)}"></label><label>Kuantitas<input type="number" name="quantity" min="1" max="1000000" required value="${Number(i.quantity)}"></label>${needs&&i.design_state==='APPROVED'?`<label class="sjr-revision-check"><input type="checkbox" name="design_revision"> Revisi melalui Design</label><label>Deadline revisi Designer<input type="date" name="designer_deadline"></label><label>Catatan revisi Designer<textarea name="designer_brief" maxlength="10000" rows="4" placeholder="Wajib jika revisi desain"></textarea></label>`:''}<p data-revision-error role="alert"></p><div class="sjr-confirm-actions"><button type="button" class="sjr-confirm-cancel" data-sjr-close-revision>Batal</button><button type="submit" class="btn">Simpan Perubahan</button></div></form></dialog>`:''}</div></section>`;
 }).join('');
 const files=attachments.map(a=>`<div class="sjr-v54-file"><div><b>${esc(a.original_name)}</b><small>${(Number(a.byte_size||0)/1048576).toFixed(2)} MB · ${esc(a.attachment_note||'Tanpa catatan')}</small></div><a class="sjr-v5511-icon-action sjr-marketing-project-download" href="/simple-jobs/api/jobs/${encodeURIComponent(j.id)}/attachments/${encodeURIComponent(a.id)}/download" target="_blank" rel="noopener" title="Unduh ${esc(a.original_name)}" aria-label="Unduh ${esc(a.original_name)}"><i class="bi bi-file-earmark-arrow-down-fill" aria-hidden="true"></i></a></div>`).join('');
 return `<div class="sjr-detail-v44 sjr-marketing-project-detail">${h}${d.clarification?`<section class="card sjr-detail-card sjr-v2d-clarification"><div class="sjr-detail-cardtitle"><span class="sjr-detail-icon"><i class="bi bi-chat-left-text" aria-hidden="true"></i></span><h2>Klarifikasi Produksi</h2><span class="sjr-v2d-number">Klarifikasi ${esc(String(d.clarification.revision).padStart(2,'0'))}</span></div><small>Produksi · ${esc(sjrDate(d.clarification.reviewed_at))}</small><p>${esc(d.clarification.note)}</p><small>Perbaiki project berdasarkan catatan ini sebelum mengirim ulang.</small></section>`:''}<div class="sjr-v54-summary"><span class="sjr-v54-chip">${hppReceived?'HPP Diterima · Siap Susun PH':d.clarification?'Dalam Klarifikasi':readiness.sent?'Dikirim ke Produksi':readiness.ready?'Siap Dikirim ke Produksi':'Menunggu Kesiapan Item'}</span><span class="sjr-v54-muted">${items.length} item · ${totalQty} unit · ${designers} memerlukan Designer</span>${!hppReceived&&designers?`<span class="sjr-v5511-progress-chip sjr-v5511-${sjrV5511Progress(items).kind}">${esc(sjrV5511Progress(items).label)} · ${sjrV5511Progress(items).done}/${designers} disetujui</span>`:`<span class="sjr-v5511-progress-chip sjr-v5511-green">Tidak memerlukan Designer</span>`}</div><div class="sjr-detail-grid"><div class="sjr-detail-col"><section class="card sjr-detail-card"><div class="sjr-detail-cardtitle"><span class="sjr-detail-icon sjr-marketing-heading-icon"><i class="bi bi-info-square-fill" aria-hidden="true"></i></span><h2>Informasi Project</h2></div><div class="sjr-v541-info">${info.map(([k,v])=>`<div class="sjr-v541-info-cell"><small>${esc(k)}</small><strong>${esc(v)}</strong></div>`).join('')}</div><h3 class="sjr-v541-brief-label">Detail Brief / Spesifikasi Umum</h3><div class="sjr-v541-brief-body">${job.brief_details_html?job.brief_details_html:sjrV541RichPlain(job.brief_details||j.details||'-')}</div></section><section class="card sjr-detail-card"><div class="sjr-detail-cardtitle"><span class="sjr-detail-icon sjr-marketing-heading-icon"><i class="bi bi-view-list" aria-hidden="true"></i></span><h2>Daftar Item Project (${items.length})</h2></div><div class="sjr-v541-counter"><span>${items.length} jenis item</span><span>${totalQty} total unit</span><span>${designers} perlu Designer</span></div><div class="sjr-v541-item-list sjr-miw-list" data-miw-project="${esc(projectKey)}">${tabs}${body||'<p class="sjr-v54-muted">Belum ada item.</p>'}</div></section></div><div class="sjr-detail-col"><section class="card sjr-detail-card"><div class="sjr-detail-cardtitle"><span class="sjr-detail-icon sjr-marketing-heading-icon"><i class="bi bi-folder2-open" aria-hidden="true"></i></span><h2>Lampiran Dokumen Project (${attachments.length})</h2></div>${files||'<p class="sjr-v54-muted">Tidak ada lampiran dokumen.</p>'}</section><section class="card sjr-detail-card sjr-readiness-tone ${readiness.sent||readiness.ready?'is-ready':'is-pending'}"><div class="sjr-detail-cardtitle"><span class="sjr-detail-icon sjr-marketing-heading-icon"><i class="bi bi-diagram-3" aria-hidden="true"></i></span><h2>Status & Alur Project</h2></div>${hppReceived?hppStage:`<div class="sjr-v54-notice">${readiness.sent?'Project sudah dikirim ke Production Inbox Multi-Item.':readiness.ready?'Seluruh item siap. Marketing dapat mengirim Project lengkap ke Produksi.':'Project belum siap: '+readiness.incomplete.length+' item desain masih menunggu persetujuan Marketing.'}</div><div class="sjr-v560-readiness"><strong>Kesiapan seluruh item</strong><p>${readiness.total} jenis item · ${readiness.needed} perlu Designer · ${readiness.approved}/${readiness.needed} desain disetujui</p>${items.map(i=>`<div class="sjr-v560-check"><span>${esc(i.item_name)}</span><span>${!i.requires_designer?'Siap · Tanpa Designer':i.design_state==='APPROVED'?'Siap · Disetujui':'Belum siap · '+esc(sjrV554State(i.design_state))}</span></div>`).join('')}${d.clarification?`<div class="sjr-v2d-answer"><label for="sjrClarificationAnswer">Jawaban Klarifikasi Marketing *</label><textarea class="sjr-clarification-answer" id="sjrClarificationAnswer" required maxlength="3000" rows="4" placeholder="Jelaskan perbaikan yang telah dilakukan...">${esc(d.clarification.marketing_answer_draft||'')}</textarea><button type="button" id="sjrV2dSave" class="btn outline"><i class="bi bi-save" aria-hidden="true"></i> Simpan Draft Jawaban</button><small id="sjrV2dFeedback" role="status" aria-live="polite"></small></div>`:''}<button type="button" id="sjrV560Send" class="btn" ${!readiness.ready||readiness.sent||(d.clarification&&!String(d.clarification.marketing_answer_draft||'').trim())?'disabled':''}>${readiness.sent?'Sudah Dikirim ke Produksi':d.clarification?'Kirim Ulang Project ke Produksi':'Kirim Seluruh Project ke Produksi'}</button><p class="sjr-v560-help" id="sjrV560Message" hidden role="alert"></p><small>Pengiriman satu Project utuh, tidak parsial dan tidak otomatis.</small></div><div class="sjr-v5511-project-progress">${items.filter(i=>i.requires_designer).map(i=>`<div class="sjr-v5511-project-item"><span>${esc(i.item_name)}</span><strong>${esc(sjrV554State(i.design_state))}</strong></div>`).join('')||'<p>Seluruh item tidak membutuhkan Designer.</p>'}</div>`}</section><section class="card sjr-detail-card"><div class="sjr-detail-cardtitle"><span class="sjr-detail-icon sjr-marketing-heading-icon"><i class="bi bi-clock-history" aria-hidden="true"></i></span><h2>Riwayat Aktivitas</h2></div><div id="sjrV5511Activity" class="sjr-v5511-timeline">${sjrV5511Activity(items,j)}</div></section></div></div></div>`;
}

 // SJR_V554_MARKETING_ITEM_REVIEW
 const sjrV554Cache=new Map();
 function sjrV554State(x){return ({PENDING:'Menunggu Designer',DRAFT:'Draft Desain',IN_REVIEW:'Menunggu Review Marketing',REVISION_REQUESTED:'Perlu Revisi',APPROVED:'Disetujui Marketing',NOT_REQUIRED:'Tanpa Designer'})[x]||String(x||'Menunggu Designer');}
 function sjrV554Panel(itemId,record){
   if(record?.error)return `<p class="sjr-v554-error" role="alert">${esc(record.error)} <button class="btn outline" data-review-retry="${itemId}" type="button">Muat ulang</button></p>`;
   const versions=(record?.data?.versions||[]).filter(v=>v.state!=='DRAFT');
   const reviews=record?.data?.reviews||[];
   const item=Array.from(sjrV54Cache.values()).flatMap(e=>e?.data?.items||[]).find(x=>Number(x.id)===itemId);
   const stateLabel=sjrV554State(item?.design_state);
   if(!versions.length)return '<p class="sjr-v554-hint">Belum ada hasil desain yang dikirim Designer.</p>';
   const latest=versions.slice().sort((a,b)=>b.version-a.version)[0];
   const blocks=versions.slice().sort((a,b)=>b.version-a.version).map(v=>{
     const review=reviews.find(r=>Number(r.submission_id)===Number(v.id));
     return `<div class="sjr-v554-version ${review?.decision==='APPROVED'&&(Number(v.id)!==Number(latest.id)||item?.design_state!=='APPROVED')?'sjr-review-neutral':review?.decision==='APPROVED'?'sjr-review-approved':review?.decision==='REVISION_REQUESTED'?'sjr-review-revision':'sjr-review-neutral'}"><div class="sjr-v554-version-head"><strong>Versi ${Number(v.version)} · ${review?sjrV554State(review.decision):'Dikirim ke Marketing'}${review?.decision==='APPROVED'?(Number(v.id)===Number(latest.id)&&item?.design_state==='APPROVED'?' · Versi Aktif':' · Arsip'):''}</strong></div><div class="sjr-review-designer-note"><span>Catatan Designer</span><p>${esc(v.note||'-')}</p></div><div class="sjr-review-attachments"><div class="sjr-review-attachments-title"><i class="bi bi-paperclip" aria-hidden="true"></i> File hasil desain (${(v.files||[]).length})</div>${(v.files||[]).map(f=>`<div class="sjr-v554-file"><span>${esc(f.name)} · ${(Number(f.size)/1048576).toFixed(2)} MB</span><a class="sjr-v5511-icon-action" href="/simple-jobs/api/designer-items-v55/${itemId}/results/files/${Number(f.id)}" target="_blank" rel="noopener" title="Unduh ${esc(f.name)}" aria-label="Unduh ${esc(f.name)}"><i class="bi bi-file-earmark-arrow-down" aria-hidden="true"></i></a></div>`).join('')||'<p class="sjr-v3-muted">Tidak ada file.</p>'}</div>${review?`<div class="sjr-v554-note"><strong>Keputusan Marketing:</strong> ${esc(review.decision==='APPROVED'?'Setujui Desain':'Minta Revisi')}${review.note?`<p>${esc(review.note)}</p>`:''}</div>`:''}</div>`;
   });
   const archive=blocks.length>1?`<details class="sjr-v2c-archive"><summary>Arsip Desain Sebelumnya (${blocks.length-1})</summary>${blocks.slice(1).join('')}</details>`:'';
   const waiting=item?.design_state==='IN_REVIEW';
   const form=waiting?`<form class="sjr-v554-form" data-review-form="${itemId}"><input type="hidden" name="submission_id" value="${Number(latest.id)}"><label for="sjrReviewNote${itemId}">Catatan Review Marketing</label><textarea id="sjrReviewNote${itemId}" name="note" rows="3" maxlength="3000" placeholder="Wajib diisi jika meminta revisi; opsional untuk persetujuan."></textarea><p class="sjr-v554-error" role="alert" hidden></p><div class="sjr-v554-actions"><button type="submit" class="btn outline" data-decision="revision">Minta Revisi</button><button type="submit" class="btn primary" data-decision="approve">Setujui Desain</button></div></form>`:`<div class="sjr-v554-hint">Status item: ${esc(stateLabel)}. Tidak ada keputusan baru yang dapat dibuat saat ini.</div>`;
   return `<div class="sjr-v554-review"><h3>Review Hasil Desain Item</h3>${blocks[0]}${form}${archive}</div>`;
 }
 async function sjrV554Load(itemId, force=false){
   if(!force && sjrV554Cache.has(itemId))return;
   sjrV554Cache.set(itemId,{loading:true});
   try{
     const r=await fetch('/simple-jobs/api/designer-items-v55/'+itemId+'/results',{credentials:'same-origin',headers:{'Accept':'application/json'}});
     const data=await r.json();if(!r.ok)throw new Error(data.message||'Gagal membaca riwayat item.');
     sjrV554Cache.set(itemId,{data});
   }catch(e){sjrV554Cache.set(itemId,{error:e.message});}
   sjrV554RefreshSlots();
   const activity=document.getElementById('sjrV5511Activity'),job=state.jobs.find(j=>j.id===state.selected),entry=sjrV54Cache.get(job?.id);
   if(activity&&entry?.data?.items)activity.innerHTML=sjrV5511Activity(entry.data.items,job);
 }
 function sjrV554RefreshSlots(){
   if(state.role!=='marketing'||state.page!=='detail')return;
   document.querySelectorAll('[data-review-item]').forEach(slot=>{
     const id=Number(slot.dataset.reviewItem),entry=sjrV554Cache.get(id);
     if(!entry || entry.loading)return;
     slot.innerHTML=sjrV554Panel(id,entry);
     const retry=slot.querySelector('[data-review-retry]');if(retry)retry.onclick=()=>sjrV554Load(id,true);
     const form=slot.querySelector('[data-review-form]');if(form)form.addEventListener('submit',e=>sjrV554Submit(e,id));
   });
 }
 function sjrV554Hydrate(){
   if(state.role!=='marketing'||state.page!=='detail')return;
   document.querySelectorAll('[data-review-item]').forEach(el=>{
     const id=Number(el.dataset.reviewItem),entry=sjrV554Cache.get(id);
     if(!entry)sjrV554Load(id);else if(!entry.loading)sjrV554RefreshSlots();
   });
 }
 // SJR_MARKETING_REVIEW_MODAL_V1
function sjrConfirmMarketingReview(form,itemId,action,note){
 if(document.querySelector('dialog.sjr-confirm-dialog[open]'))return Promise.resolve(false);
 const item=Array.from(sjrV54Cache.values()).flatMap(e=>e?.data?.items||[]).find(x=>Number(x.id)===Number(itemId));
 const submissionId=Number(form.elements.submission_id.value);
 const version=(sjrV554Cache.get(itemId)?.data?.versions||[]).find(v=>Number(v.id)===submissionId);
 const approve=action==='approve';
 const d=document.createElement('dialog');d.className='sjr-confirm-dialog';d.id='sjrMarketingReviewDialog';
 d.setAttribute('aria-labelledby','sjrMarketingReviewTitle');d.setAttribute('aria-describedby','sjrMarketingReviewDesc');
 d.innerHTML=`<div class="sjr-confirm-top"><span class="sjr-confirm-symbol" style="background:transparent"><i class="bi ${approve?'bi-check-circle':'bi-arrow-counterclockwise'} sjr-fixed-bi" aria-hidden="true"></i></span><h2 id="sjrMarketingReviewTitle">${approve?'Setujui Desain':'Minta Revisi Desain'}</h2><button type="button" class="sjr-confirm-close" aria-label="Tutup"><i class="bi bi-x-lg sjr-fixed-bi" aria-hidden="true"></i></button></div><p id="sjrMarketingReviewDesc">${approve?'Konfirmasi persetujuan hasil desain item ini.':'Hasil desain item ini akan dikembalikan kepada Designer untuk diperbaiki.'}</p><div class="sjr-confirm-summary"><div><span>Item pekerjaan</span><strong data-review-item-name></strong></div><div><span>Versi desain</span><strong data-review-version></strong></div></div><div class="sjr-clean-note"><span>Catatan Review Marketing</span><div data-review-note></div></div><div class="sjr-confirm-warning"><i class="bi bi-info-circle sjr-fixed-bi" aria-hidden="true"></i><div><p>${approve?'Item ini akan ditandai disetujui. Pengiriman Project ke Produksi tetap dilakukan secara terpisah.':'Designer akan menerima permintaan revisi beserta catatan Marketing.'}</p></div></div><div class="sjr-confirm-actions"><button type="button" class="sjr-confirm-cancel">Batal</button><button type="button" class="sjr-confirm-send"><i class="bi ${approve?'bi-check-lg':'bi-arrow-counterclockwise'} sjr-fixed-bi" aria-hidden="true"></i> ${approve?'Setujui Desain':'Minta Revisi'}</button></div>`;
 d.querySelector('[data-review-item-name]').textContent=item?.item_name||item?.name||('Item #'+itemId);
 d.querySelector('[data-review-version]').textContent=version?'Versi '+version.version:'-';
 d.querySelector('[data-review-note]').textContent=note||'-';
 return new Promise(resolve=>{
  let finished=false;const previous=document.activeElement;
  const finish=ok=>{if(finished)return;finished=true;if(d.open)d.close();d.remove();if(previous?.isConnected)previous.focus({preventScroll:true});resolve(ok);};
  d.querySelector('.sjr-confirm-close').onclick=()=>finish(false);
  d.querySelector('.sjr-confirm-cancel').onclick=()=>finish(false);
  d.querySelector('.sjr-confirm-send').onclick=()=>finish(true);
  d.addEventListener('cancel',e=>{e.preventDefault();finish(false)});d.addEventListener('close',()=>finish(false));
  document.body.append(d);try{d.showModal();d.querySelector('.sjr-confirm-cancel').focus();}catch(e){finish(false);}
 });
}

 async function sjrV554Submit(event,itemId){
   event.preventDefault();const form=event.currentTarget,action=event.submitter?.dataset.decision;
   if(!['approve','revision'].includes(action))return;
   const error=form.querySelector('[role=alert]'),note=form.elements.note.value.trim();
   if(action==='revision'&&!note){error.textContent='Catatan revisi wajib diisi.';error.hidden=false;return;}
   if(form.dataset.reviewConfirmPending==='1')return;
   form.dataset.reviewConfirmPending='1';
   let confirmed=false;
   try{confirmed=await sjrConfirmMarketingReview(form,itemId,action,note);}finally{delete form.dataset.reviewConfirmPending;}
   if(!confirmed||!form.isConnected||form.elements.note.value.trim()!==note||event.submitter?.disabled)return;
   const buttons=[...form.querySelectorAll('button')];buttons.forEach(b=>b.disabled=true);error.hidden=true;
   try{
     const body={submission_id:Number(form.elements.submission_id.value),decision:action,note};
     const r=await fetch('/simple-jobs/api/marketing-items-v55/'+itemId+'/review',{method:'POST',credentials:'same-origin',headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content},body:JSON.stringify(body)});
     const data=await r.json();if(!r.ok)throw new Error(data.errors?Object.values(data.errors).flat().join(' '):data.message||'Gagal menyimpan review.');
     notify(data.message||'Keputusan berhasil disimpan.');
     const job=state.jobs.find(j=>j.id===state.selected);
     const cache=sjrV54Cache.get(job?.id),item=cache?.data?.items?.find(i=>Number(i.id)===itemId);
     if(item)item.design_state=data.result.design_state;
     sjrV554Cache.delete(itemId);render();
   }catch(e){error.textContent=e.message;error.hidden=false;buttons.forEach(b=>b.disabled=false);}
 }

// V5.5 Stage 1: item-specific read-only Designer detail, isolated from legacy Design Workspace.
const sjrV552Cache=new Map();
async function sjrV552Read(itemId,refresh=false){
 if(!refresh&&sjrV552Cache.has(itemId))return;
 sjrV552Cache.set(itemId,{loading:true});
 try{
  const res=await fetch('/simple-jobs/api/designer-items-v55/'+itemId+'/results',{credentials:'same-origin',headers:{'Accept':'application/json'}});
  const json=await res.json();if(!res.ok)throw new Error(json.message||'Gagal membaca hasil desain (HTTP '+res.status+').');
  sjrV552Cache.set(itemId,{data:json});
 }catch(e){sjrV552Cache.set(itemId,{error:e.message});}
 if(state.page==='detail'&&state.jobs.find(j=>j.id===state.selected)?.designer_item_v55?.item_id===itemId)render();
}
// SJR_V555_DRAFT_ACTIVE_UI: draft aktif terpisah dari riwayat terkirim.
const sjrV555Editing=new Set();
function sjrV552ResultUI(i){
 const entry=sjrV552Cache.get(i.item_id);
 if(!entry||entry.loading)return '<p class="sjr-v3-muted">Memuat draft dan hasil desain...</p>';
 if(entry.error)return `<p class="sjr-v3-muted" role="alert">${esc(entry.error)}</p><button type="button" class="btn outline" id="sjrV552Retry">Muat Ulang</button>`;
 const versions=entry.data.versions||[],draft=versions.find(v=>v.state==='DRAFT');
 const blocked=['IN_REVIEW','APPROVED'].includes(entry.data.design_state);
 const edit=sjrV555Editing.has(i.item_id);
 const old=versions.filter(v=>v.state!=='DRAFT');
 const tablerFileMeta=(filename)=>sjrModernTypeMeta(filename);
 const miniIcon=(name)=>name==='download'?'<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-4-4 4 4 4-4M4 17v4h16v-4"/></svg>':'<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 0-1 15H6L5 6m5 4v7m4-7v7"/></svg>';
 const fileTable=(v,canDelete=false)=>{const files=v.files||[];if(!files.length)return '<p class="sjr-v3-muted">Belum ada file.</p>';return `<div class="sjr-v556-scroll"><table class="sjr-v556-table"><thead><tr><th>No.</th><th>Nama File</th><th>Tipe</th><th>Ukuran</th><th>Diupload Oleh</th><th>Tanggal</th><th>Aksi</th></tr></thead><tbody>${files.map((f,n)=>{const type=String(f.name||'').split('.').pop().toUpperCase().slice(0,5)||'FILE';const name=esc(f.name);const at=String(f.created_at||'').slice(0,10);const stamp=/^\d{4}-\d{2}-\d{2}$/.test(at)?at.split('-').reverse().join('/'):'—';const url='/simple-jobs/api/designer-items-v55/'+i.item_id+'/results/files/'+f.id;const meta=tablerFileMeta(f.name);return `<tr><td>${n+1}</td><td><div class="sjr-v556-name"><span class="sjr-v556-type type-${meta.ext}" aria-hidden="true">${meta.icon}</span><strong title="${name}">${name}</strong></div></td><td>${esc(type)}</td><td>${(Number(f.size)/1048576).toFixed(2)} MB</td><td>Designer</td><td>${stamp}</td><td><div class="sjr-v556-actions"><a class="sjr-v556-icon" href="${url}" title="Unduh ${name}" aria-label="Unduh ${name}" target="_blank" rel="noopener"><i class="bi bi-file-earmark-arrow-down-fill" aria-hidden="true"></i></a>${canDelete?`<button type="button" class="sjr-v556-icon danger" data-v556-delete="${f.id}" data-v556-name="${name}" title="Hapus ${name} dari Draft" aria-label="Hapus ${name} dari Draft"><i class="bi bi-trash" aria-hidden="true"></i></button>`:''}</div></td></tr>`}).join('')}</tbody></table></div>`};
 const history=old.map(v=>`<div class="sjr-v552-version"><strong>Versi ${esc(v.version)} · Dikirim ke Marketing</strong><p>${esc(v.note||'Tanpa catatan')}</p>${fileTable(v,false)}</div>`).join('');
 const revision=entry.data.design_state==='REVISION_REQUESTED'&&!(i.clarification_design_requests||[]).length?`<div class="sjr-v554-revision-alert"><strong>Catatan Revisi Marketing</strong><p>${esc((entry.data.reviews||[]).filter(r=>r.decision==='REVISION_REQUESTED').slice(-1)[0]?.note||'Perbaiki hasil desain berdasarkan arahan Marketing.')}</p></div>`:'';
 let active='';
 if(blocked){
   active='<p class="sjr-v552-sent">Hasil desain sudah dikirim ke Marketing. Menunggu keputusan review; perubahan dibatasi sampai tahap revisi tersedia.</p>';
 }else if(draft&&!edit){
   active=`<section class="sjr-v555-active" aria-label="Draft aktif"><div class="sjr-v555-head"><div><span class="sjr-v555-overline">DRAFT AKTIF</span><h3>Versi ${esc(draft.version)} · Belum Dikirim</h3></div><span class="sjr-v555-pill">Draft</span></div><p class="sjr-v555-help">File dan catatan sudah tersimpan. Kirim versi ini ke Marketing atau pilih Edit Draft untuk menambahkan file maupun memperbarui catatan.</p><strong>File tersimpan (${(draft.files||[]).length})</strong><div class="sjr-v555-files">${fileTable(draft,true)}</div><strong>Catatan Designer</strong><p class="sjr-v555-note">${esc(draft.note||'Belum ada catatan.')}</p><p class="sjr-v552-error" id="sjrV552Error" role="alert" hidden></p><form id="sjrV552Form" class="sjr-v555-send" enctype="multipart/form-data"><input type="hidden" name="note" value="${esc(draft.note||'')}"><div class="sjr-v552-actions"><button class="btn outline" type="button" id="sjrV555Edit">Edit Draft</button><button class="btn primary" type="submit" data-action="submit">Kirim Versi ${esc(draft.version)} ke Marketing</button></div></form></section>`;
 }else{
   const num=draft?.version||((old.reduce((n,v)=>Math.max(n,Number(v.version)||0),0))+1);
   active=`<form id="sjrV552Form" class="sjr-v552-form sjr-v555-editor sjr-modern" data-stored="${(draft?.files||[]).length}" enctype="multipart/form-data"><div class="sjr-v555-head"><div class="sjr-modern-title"><span class="sjr-modern-icon"><i class="bi bi-vector-pen" aria-hidden="true"></i></span><div><h3>${draft?'Edit Draft Aktif':'Buat Hasil Desain'}</h3><p class="sjr-modern-sub">Siapkan hasil desain untuk review Marketing.</p></div></div><span class="sjr-modern-badge ${entry.data.design_state==='REVISION_REQUESTED'?'revision':''}">Versi ${esc(num)} · ${draft?'Draft':entry.data.design_state==='REVISION_REQUESTED'?'Revisi':'Baru'}</span>${draft?'<button type="button" class="btn outline" id="sjrV555Cancel">Batal Edit</button>':''}</div><div class="sjr-modern-label"><strong>File hasil desain</strong><span class="sjr-modern-count">${(draft?.files||[]).length} / 10 file</span></div><label class="sjr-drop" for="sjrV552Files"><span class="sjr-modern-icon"><i class="bi bi-cloud-upload" aria-hidden="true"></i></span><strong>Tarik dan lepas file di sini</strong><span class="sjr-modern-link">atau pilih file dari komputer</span><small>Maks. 10 file · 200 MB per file</small><input type="file" id="sjrV552Files" name="files[]" multiple accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.ai,.psd,.eps" aria-describedby="sjrV552Help"></label><div class="sjr-modern-list" aria-live="polite"></div><p class="sjr-modern-warning" role="alert"></p><p id="sjrV552Help" class="sjr-v3-muted">${draft?'File yang sudah tersimpan tidak perlu dipilih ulang.':'Draft dapat dilanjutkan kemudian.'}</p>${draft?`<strong>File saat ini (${(draft.files||[]).length})</strong><div class="sjr-v555-files">${fileTable(draft,true)}</div>`:''}<label for="sjrV552Note"><strong>Catatan Designer</strong></label><textarea id="sjrV552Note" name="note" rows="3" maxlength="3000" placeholder="Jelaskan hasil desain atau perubahan...">${esc(draft?.note||'')}</textarea><p id="sjrV552Error" class="sjr-v552-error" role="alert" hidden></p><div class="sjr-v552-actions"><button class="btn outline" type="submit" data-action="draft"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h14l2 2v14H4zM8 4v6h8V4M8 20v-6h8v6"/></svg>Simpan Draft</button>${draft?'':`<button class="btn primary" type="submit" data-action="submit"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l18-8-8 18-2-8-8-2zm8 2L21 3"/></svg>Kirim Versi ${esc(num)} ke Marketing</button>`}</div></form>`;
 }
 return `${revision}${active}<h3 class="sjr-v555-history-title"><span class="sjr-history-icon" aria-hidden="true"><i class="bi bi-clock-history" aria-hidden="true"></i></span>Riwayat Versi Terkirim</h3>${history||'<p class="sjr-v3-muted">Belum ada versi yang dikirim ke Marketing.</p>'}`;
}
// SJR_DESIGN_CARD_UI_V1
function sjrModernTypeMeta(name){
 const raw=String(name||'').split('.').pop().toLowerCase();
 const ext=/^[a-z0-9]{1,10}$/.test(raw)?raw:'file';
 const bi=(name)=>'<i class="bi bi-'+name+'" aria-hidden="true"></i>';
 const icons={
  pdf:bi('file-earmark-pdf-fill'),
  jpg:bi('file-earmark-image-fill'),
  png:bi('filetype-png'),
  zip:bi('file-earmark-zip-fill'),
  word:bi('file-earmark-word-fill'),
  xls:bi('file-earmark-spreadsheet-fill'),
  ppt:bi('file-earmark-ppt-fill'),
  ai:bi('filetype-ai'),
  psd:bi('filetype-psd'),
  file:bi('file-earmark-fill')
 };
 let key='file';
 if(['jpg','jpeg','webp'].includes(ext))key='jpg';
 else if(ext==='png')key='png';
 else if(ext==='pdf')key='pdf';
 else if(ext==='zip')key='zip';
 else if(['doc','docx'].includes(ext))key='word';
 else if(['xls','xlsx'].includes(ext))key='xls';
 else if(['ppt','pptx'].includes(ext))key='ppt';
 else if(['ai','eps'].includes(ext))key='ai';
 else if(ext==='psd')key='psd';
 return {ext,key,icon:icons[key]||icons.file};
}
function sjrModernRefresh(form){
 const input=form.querySelector('#sjrV552Files'), list=form.querySelector('.sjr-modern-list'), count=form.querySelector('.sjr-modern-count');
 if(!input||!list||!count)return;
 const files=Array.from(input.files), stored=Number(form.dataset.stored||0);
 count.textContent=(stored+files.length)+' / 10 file'; list.replaceChildren();
 files.forEach((file,index)=>{const meta=sjrModernTypeMeta(file.name);const row=document.createElement('div');row.className='sjr-modern-file type-'+meta.ext;const badge=document.createElement('span');badge.className='sjr-modern-icon filetype';badge.innerHTML=meta.icon;const info=document.createElement('div'),name=document.createElement('strong'),metaText=document.createElement('small');name.textContent=file.name;metaText.textContent=(file.size/1048576).toFixed(2)+' MB · Siap diunggah';info.append(name,metaText);const remove=document.createElement('button');remove.type='button';remove.innerHTML='<i class="bi bi-trash" aria-hidden="true"></i>';remove.setAttribute('aria-label','Hapus '+file.name);remove.onclick=()=>sjrModernSet(form,files.filter((_,n)=>n!==index));row.append(badge,info,remove);list.append(row);});
}
function sjrModernSet(form,files){
 const input=form.querySelector('#sjrV552Files'), warning=form.querySelector('.sjr-modern-warning');
 const allowed=input.accept.split(','); const valid=files.length+Number(form.dataset.stored||0)<=10 && files.every(f=>f.size<=200*1048576 && allowed.some(ext=>f.name.toLowerCase().endsWith(ext)));
 if(!valid){warning.textContent='Periksa jenis file, maksimum 10 file per versi dan 200 MB per file.';return false;}
 try{const transfer=new DataTransfer();files.forEach(f=>transfer.items.add(f));input.files=transfer.files;}catch(e){warning.textContent='Browser tidak mendukung perubahan daftar file. Pilih ulang melalui area upload.';return false;}
 warning.textContent='';sjrModernRefresh(form);return true;
}
// SJR_MULTI_ATTACH_ACCUMULATE_V1
const sjrMultiAttachState=new WeakMap();
document.addEventListener('change',e=>{
 if(e.target.id!=='sjrV552Files')return;const form=e.target.closest('.sjr-modern');if(!form)return;
 const previous=sjrMultiAttachState.get(form)||[];const incoming=Array.from(e.target.files||[]);
 const seen=new Set(previous.map(f=>[f.name,f.size,f.lastModified].join('|')));
 const combined=[...previous,...incoming.filter(f=>!seen.has([f.name,f.size,f.lastModified].join('|')))];
 if(!sjrModernSet(form,combined)){const warning=form.querySelector('.sjr-modern-warning');if(warning)warning.textContent='File tambahan tidak ditambahkan. Maksimum 10 file per versi dan 200 MB per file.';const transfer=new DataTransfer();previous.forEach(f=>transfer.items.add(f));e.target.files=transfer.files;sjrModernRefresh(form);return;}
 sjrMultiAttachState.set(form,combined);
});
const sjrOriginalModernSet=sjrModernSet;
sjrModernSet=function(form,files){const ok=sjrOriginalModernSet(form,files);if(ok)sjrMultiAttachState.set(form,files.slice());return ok;};
document.addEventListener('dragover',e=>{const zone=e.target.closest?.('.sjr-modern .sjr-drop');if(!zone)return;e.preventDefault();zone.classList.add('dragover');});
document.addEventListener('dragleave',e=>{const zone=e.target.closest?.('.sjr-modern .sjr-drop');if(zone&&!zone.contains(e.relatedTarget))zone.classList.remove('dragover');});
document.addEventListener('drop',e=>{const zone=e.target.closest?.('.sjr-modern .sjr-drop');if(!zone)return;e.preventDefault();zone.classList.remove('dragover');const form=zone.closest('form');const input=form.querySelector('#sjrV552Files');sjrModernSet(form,[...input.files,...(e.dataTransfer?.files||[])]);});

// SJR_CONFIRM_DIALOG_V1
function sjrConfirmDesign(form,item,submitter){
 if(document.getElementById('sjrConfirmDesignDialog'))return Promise.resolve(false);
 const d=document.createElement('dialog');d.id='sjrConfirmDesignDialog';d.className='sjr-confirm-dialog';d.setAttribute('aria-labelledby','sjrConfirmTitle');d.setAttribute('aria-describedby','sjrConfirmDesc');
 d.innerHTML=`<div class="sjr-confirm-top"><span class="sjr-confirm-symbol"><i class="bi bi-send" aria-hidden="true"></i></span><button type="button" class="sjr-confirm-close" aria-label="Tutup"><i class="bi bi-x-lg" aria-hidden="true"></i></button></div><h2 id="sjrConfirmTitle">Kirim hasil desain?</h2><p id="sjrConfirmDesc">Hasil desain akan dikirim ke Marketing untuk diperiksa.</p><div class="sjr-confirm-summary"><div><span>Item pekerjaan</span><strong data-item></strong></div><div><span>Versi desain</span><strong data-version></strong></div><div><span>Jumlah lampiran</span><strong data-count></strong></div></div><div class="sjr-confirm-warning"><i class="bi bi-lock sjr-fixed-bi" aria-hidden="true"></i><div><strong>Desain akan dikunci</strong><p>Setelah dikirim, draft tidak dapat diedit sampai ada keputusan Marketing.</p></div></div><div class="sjr-confirm-actions"><button type="button" class="sjr-confirm-cancel">Batal</button><button type="button" class="sjr-confirm-send"><i class="bi bi-send" aria-hidden="true"></i> Kirim ke Marketing</button></div>`;
 const draft=(sjrV552Cache.get(item.item_id)?.data?.versions||[]).find(v=>v.state==='DRAFT');
 const version=String(submitter?.textContent||'').match(/Versi\s+(\d+)/i)?.[1]||draft?.version||'-';
 const count=(draft?.files||[]).length+(form.querySelector('input[type=file]')?.files.length||0);
 d.querySelector('[data-item]').textContent=item.item_name||item.job_number||'-';d.querySelector('[data-version]').textContent='Versi '+version;d.querySelector('[data-count]').textContent=count+' file';
 return new Promise(resolve=>{
  let finished=false;const previous=document.activeElement;
  const finish=ok=>{if(finished)return;finished=true;d.close();d.remove();if(previous?.isConnected)previous.focus({preventScroll:true});resolve(ok);};
  d.querySelector('.sjr-confirm-close').onclick=()=>finish(false);d.querySelector('.sjr-confirm-cancel').onclick=()=>finish(false);d.querySelector('.sjr-confirm-send').onclick=()=>finish(true);
  d.addEventListener('cancel',e=>{e.preventDefault();finish(false)});d.addEventListener('close',()=>finish(false));
  document.body.append(d);try{d.showModal();d.querySelector('.sjr-confirm-cancel').focus();}catch(e){d.remove();resolve(false);}
 });
}

async function sjrV552Submit(event,i){
 event.preventDefault();const form=event.currentTarget,buttons=[...form.querySelectorAll('button[type=submit]')],error=document.getElementById('sjrV552Error');
 const submitter=event.submitter,action=submitter?.dataset.action||'draft';
 if(action==='submit'&&!await sjrConfirmDesign(form,i,submitter))return;
 error.hidden=true;buttons.forEach(b=>b.disabled=true);
 try{
  const data=new FormData(form);data.set('action',action);const response=await fetch('/simple-jobs/api/designer-items-v55/'+i.item_id+'/results',{method:'POST',credentials:'same-origin',headers:{'Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content},body:data});
  const json=await response.json();if(!response.ok)throw new Error(json.errors?Object.values(json.errors).flat().join(' '):json.message||'Gagal menyimpan.');
  const job=state.jobs.find(j=>j.designer_item_v55?.item_id===i.item_id);if(job){job.designer_item_v55.design_state=json.result.state;job.status=json.result.state==='IN_REVIEW'?'DESIGN_REVIEW':'DESIGN_IN_PROGRESS';}
  sjrV555Editing.delete(i.item_id);notify(json.message||'Hasil desain tersimpan.');sjrV552Cache.delete(i.item_id);await sjrV552Read(i.item_id,true);
 }catch(e){error.textContent=e.message;error.hidden=false;buttons.forEach(b=>b.disabled=false);}
}
// SJR Floating Preview delegated navigation; survives workspace re-render.
document.addEventListener('click',function(e){
 const b=e.target.closest('.sjr-floating-preview button[data-fp-step],.sjr-floating-preview button[data-fp-index]');
 if(!b)return;
 const f=b.closest('.sjr-floating-preview'), slides=Array.from(f.querySelectorAll('.sjr-fp-slide'));
 if(!slides.length)return;
 e.preventDefault();
 const current=Number(f.dataset.previewIndex)||0;
 const next=b.hasAttribute('data-fp-index')?Number(b.dataset.fpIndex):(current+Number(b.dataset.fpStep)+slides.length)%slides.length;
 if(!Number.isInteger(next)||!slides[next])return;
 slides.forEach((a,n)=>a.hidden=n!==next);
 f.dataset.previewIndex=String(next);
 f.querySelector('.sjr-fp-caption span').textContent='Referensi '+(next+1)+' dari '+slides.length;
 f.querySelector('.sjr-fp-open').href=slides[next].href;
 f.querySelectorAll('.sjr-fp-dot').forEach((d,n)=>d.setAttribute('aria-current',String(n===next)));
});

function sjrV55DesignerDetail(j){
 const i=j.designer_item_v55, list=Array.isArray(i.previews)?i.previews:[];
 const url=p=>'/simple-jobs/api/designer-items-v55/'+encodeURIComponent(i.item_id)+'/previews/'+encodeURIComponent(p.id);

 const previewThumb=list.length?`<figure class="sjr-v558-preview sjr-floating-preview" data-preview-index="0"><div class="sjr-fp-frame">${list.map((p,n)=>`<a class="sjr-fp-slide" ${n?'hidden':''} href="${url(p)}" target="_blank" rel="noopener" title="Buka gambar asli"><img src="${url(p)}" alt="Referensi ${n+1}: ${esc(i.item_name)}" loading="lazy"></a>`).join('')}<div class="sjr-fp-caption"><span aria-live="polite">Referensi 1 dari ${list.length}</span><a class="sjr-fp-open" href="${url(list[0])}" target="_blank" rel="noopener" title="Buka gambar asli" aria-label="Buka gambar asli"><i class="bi bi-arrows-fullscreen" aria-hidden="true"></i></a></div></div>${list.length>1?`<div class="sjr-fp-nav"><button type="button" data-fp-step="-1" aria-label="Gambar sebelumnya"><i class="bi bi-chevron-left" aria-hidden="true"></i></button>${list.map((p,n)=>`<button type="button" class="sjr-fp-dot" data-fp-index="${n}" aria-label="Referensi ${n+1}" aria-current="${n===0?'true':'false'}"><span></span></button>`).join('')}<button type="button" data-fp-step="1" aria-label="Gambar berikutnya"><i class="bi bi-chevron-right" aria-hidden="true"></i></button></div>`:''}</figure>`:'';
 const itemStatus=i.design_state||'PENDING';
 const requests=i.clarification_design_requests||[], context=requests[0];
 const changeRows=context?Object.keys(JSON.parse(context.before_json)).filter(k=>String(JSON.parse(context.before_json)[k])!==String(JSON.parse(context.after_json)[k])).map(k=>`<p>${esc(({item_name:'Nama item',dimensions:'Dimensi',dimension_unit:'Satuan',quantity:'Kuantitas'})[k]||k)}: ${esc(JSON.parse(context.before_json)[k])} → ${esc(JSON.parse(context.after_json)[k])}</p>`).join(''):'';
 const contextHtml=context?`<section class="card sjr-v553-panel"><h2>Konteks Revisi Klarifikasi Produksi</h2><div class="sjr-v554-revision-alert"><strong>Catatan Klarifikasi Produksi</strong><p>${esc(context.production_note)}</p></div><div class="sjr-v554-revision-alert sjr-v2c-marketing-note"><strong>Instruksi Revisi Marketing</strong><p>${esc(context.marketing_note)}</p></div><strong>Perubahan spesifikasi saat penugasan</strong>${changeRows||'<p>Tidak ada perubahan spesifikasi.</p>'}<p>Deadline revisi: ${esc(sjrDate(context.designer_deadline))}</p></section>`:'';
 const labels={PENDING:'Menunggu Dikerjakan',DRAFT:'Draft Desain',IN_REVIEW:'Review Marketing',REVISION_REQUESTED:'Perlu Revisi',APPROVED:'Disetujui Marketing'};
 const statusLabel=labels[itemStatus]||esc(itemStatus.replaceAll('_',' '));
 const sourceFiles=(Array.isArray(i.attachments)?i.attachments:[]);
 const docUrl=a=>'/simple-jobs/api/designer-items-v55/'+encodeURIComponent(i.item_id)+'/project-documents/'+encodeURIComponent(a.id);
 const docTable=sourceFiles.length?`<div class="sjr-v558-doc-table"><table><thead><tr><th>No.</th><th>Nama File</th><th>Tipe</th><th>Ukuran</th><th>Catatan</th><th>Aksi</th></tr></thead><tbody>${sourceFiles.map((a,n)=>{const ext=String(a.name||'').split('.').pop().toUpperCase().slice(0,5)||'FILE';return `<tr><td>${n+1}</td><td><span class="sjr-v558-file"><span class="sjr-project-file-icon" aria-hidden="true">${sjrModernTypeMeta(a.name).icon}</span><span>${esc(a.name||'Lampiran')}</span></span></td><td>${esc(ext)}</td><td>${(Number(a.size||0)/1048576).toFixed(2)} MB</td><td>${esc(a.note||'-')}</td><td><a class="sjr-v558-doc-action" href="${docUrl(a)}" target="_blank" rel="noopener" title="Unduh ${esc(a.name)}" aria-label="Unduh ${esc(a.name)}"><i class="bi bi-file-earmark-arrow-down-fill" aria-hidden="true"></i></a></td></tr>`}).join('')}</tbody></table></div>`:'<p class="sjr-v558-doc-empty">Belum ada Lampiran Dokumen Project.</p>';

 const projectInfo=[['Nama Project',i.job_title],['Nama Item',i.item_name],['Ukuran',(i.dimensions||'-')+' '+(i.dimension_unit||'')],['Kuantitas',(i.quantity||0)+' unit'],['Klien',i.client_name],['Nomor SJR',i.job_number],['Deadline Designer',sjrDate(i.designer_deadline)],['Status',statusLabel]];
 const statusText=itemStatus==='IN_REVIEW'?'Hasil desain telah dikirim; menunggu keputusan Marketing.':itemStatus==='APPROVED'?'Desain item telah disetujui Marketing.':itemStatus==='REVISION_REQUESTED'?'Marketing meminta revisi. Buat versi desain baru berdasarkan catatan review.':itemStatus==='DRAFT'?'Draft desain tersimpan, belum dikirim ke Marketing.':'Pekerjaan desain diproses khusus untuk item ini.';
 const entry=sjrV552Cache.get(i.item_id),vs=entry?.data?.versions||[];
 const reviews=entry?.data?.reviews||[];const history=[{title:'Brief item diterima Designer',note:'Tugas desain dibuat pada Project '+i.job_number,role:'Marketing',at:i.created_at}];
 requests.forEach(r=>history.push({title:'Revisi klarifikasi ditugaskan',note:r.marketing_note,role:'Marketing',at:r.created_at}));
 vs.slice().sort((a,b)=>Number(a.version)-Number(b.version)).forEach(v=>{history.push({title:'Versi '+v.version+(v.state==='DRAFT'?' disimpan sebagai draft':' dikirim ke Marketing'),note:v.note||'Tanpa catatan',role:'Designer',at:v.state==='DRAFT'?v.created_at:v.submitted_at});const rev=reviews.find(r=>Number(r.submission_id)===Number(v.id));if(rev)history.push({title:rev.decision==='APPROVED'?'Desain Versi '+v.version+' disetujui Marketing':'Revisi Versi '+v.version+' diminta Marketing',note:rev.note||'Tanpa catatan',role:'Marketing',at:rev.created_at});});
 return `<div class="sjr-detail-v44 sjr-v553-design-workspace"><div class="sjr-detail-heading"><div><div class="eyebrow">DESIGN / ${esc(i.job_number)} / ITEM ${esc(i.item_index)}</div><h1>${esc(i.item_name)}</h1><p>${esc(i.job_title)} · ${esc(i.client_name)}</p></div><div class="sjr-detail-top-actions"><button class="btn outline" id="back" type="button">← Inbox Designer</button></div></div>
 <div class="sjr-v553-topstatus"><span class="sjr-v54-chip">${statusLabel}</span><span>${context?(itemStatus==='REVISION_REQUESTED'||itemStatus==='DRAFT'?'Revisi berdasarkan klarifikasi Produksi':'Riwayat revisi klarifikasi Produksi tersedia'):'Project belum diteruskan ke Produksi'}</span></div>
 <div class="sjr-v553-grid"><div class="sjr-v553-left">
 <section class="card sjr-v553-brief"><h2><span class="sjr-v553-symbol"><i class="bi bi-file-earmark-text" aria-hidden="true"></i></span> Brief Designer</h2><div class="sjr-v558-brief-layout"><div class="sjr-v558-brief-text"><div class="sjr-v553-brief-content">${esc(i.designer_brief||'Belum ada brief khusus item ini.').replace(/\n/g,'<br>')}</div><div class="sjr-v553-deadline">◷ &nbsp; Deadline Designer: <strong>${esc(sjrDate(i.designer_deadline))}</strong></div></div>${previewThumb}</div></section>${contextHtml}
 <section class="card sjr-v553-panel"><h2><span class="sjr-v553-square"><i class="bi bi-folder2-open" aria-hidden="true"></i></span> Lampiran Dokumen Project (${sourceFiles.length})</h2>${docTable}</section>
 <section class="card sjr-v553-panel sjr-v553-result"><div class="sjr-v553-flow">DESIGNER → REVIEW MARKETING → ITEM DISETUJUI</div><h2><span class="sjr-v553-square"><i class="bi bi-view-list" aria-hidden="true"></i></span> Hasil Desain Item</h2><div class="sjr-v553-statusline">${statusText}</div>${sjrV552ResultUI(i)}</section>
 </div><aside class="sjr-v553-right"><section class="card sjr-v553-panel"><h2><span class="sjr-v553-square"><i class="bi bi-info-square-fill" aria-hidden="true"></i></span> Informasi Pekerjaan</h2><dl class="sjr-v553-info">${projectInfo.map(([k,v])=>`<div><dt>${esc(k)}</dt><dd>${esc(String(v??'-'))}</dd></div>`).join('')}</dl></section>
 <section class="card sjr-v553-panel"><h2><span class="sjr-v553-square"><i class="bi bi-clock-history" aria-hidden="true"></i></span> Riwayat Aktivitas</h2><div class="sjr-v553-timeline">${sjrActivitySortedV2(history).map(h=>`<div class="sjr-v553-event">${sjrActivityRoleV2(h.role)}<strong>${esc(h.title)}</strong><p>${esc(h.note)}</p><p><i class="bi bi-clock" aria-hidden="true"></i> ${esc(sjrActivityTime(h.at))}</p></div>`).join('')}</div><p class="sjr-v3-muted">Keputusan review Marketing per item tersedia pada tahap berikutnya.</p></section></aside></div></div>`;
}
function detail(){const j=state.jobs.find(x=>x.id===state.selected);if(!j)return listing();if(j.designer_item_v55)return sjrV55DesignerDetail(j);if(j.multi_item)return sjrMultiDetail(j);const files=j.attachments||[];const dl=a=>'/simple-jobs/api/jobs/'+encodeURIComponent(j.id)+'/attachments/'+encodeURIComponent(a.id)+'/download';const dtype=a=>sjrV3FormatType(a);const dsize=a=>((Number(a.size)||0)/1048576).toFixed(2)+' MB';const link=j.designer?'/sjr/design-workspace?sjr='+encodeURIComponent(j.code):null;const info=[['Nomor SJR',j.code],['Klien',j.client],['PIC Pelanggan',j.pic||'-'],['Kuantitas',j.qty]];return `<div class="sjr-detail-v44"><div class="sjr-detail-heading"><div><div class="eyebrow">${esc(roles[state.role])} / DETAIL PEKERJAAN / ${esc(j.code)}</div><h1>${esc(j.title)}</h1><p>${esc(j.client)} · Target ${esc(sjrDate(j.deadline))} &nbsp; ${badge(j)}</p></div><div class="sjr-detail-top-actions"><button class="btn outline" id="back">← ${state.role==='designer'?'Inbox Designer':'Job Workspace'}</button></div></div><div class="sjr-detail-grid"><div class="sjr-detail-col"><section class="card sjr-detail-card"><div class="sjr-detail-cardtitle"><span class="sjr-detail-icon">▤</span><h2>Ringkasan Pekerjaan</h2></div><div class="sjr-v3-stats">${info.map(([k,v])=>`<div class="sjr-v3-stat"><small>${esc(k)}</small><strong>${esc(v)}</strong></div>`).join('')}</div><div class="sjr-v3-brief"><h3>Detail Brief / Spesifikasi</h3><p>${esc(j.details||'-')}</p></div>${j.notes?`<div class="sjr-v3-brief"><h3>Catatan Tambahan</h3><p>${esc(j.notes)}</p></div>`:''}</section>${j.designer?`<section class="card sjr-detail-card sjr-v3-designer"><div class="sjr-v3-designer-top"><span class="sjr-detail-icon">✦</span><h2>${state.role==='designer'?'Brief & Pengerjaan Desain':'Brief Designer &amp; Hasil Desain'}</h2><span class="sjr-v3-spacer"></span>${j.status==='DESIGN_APPROVED'?'<span class="sjr-v3-approved">Disetujui</span>':''}<a href="${esc(link)}" class="sjr-v3-open sjr-design-link-icon" title="${state.role==='designer'?'Kerjakan / lanjutkan desain':'Buka Design Workspace'}" aria-label="${state.role==='designer'?'Kerjakan / lanjutkan desain':'Buka Design Workspace'}"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 4H5a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h13a2 2 0 0 0 2-2v-3"/><path d="M13 4h7v7"/><path d="M10 14 20 4"/></svg></a></div><p class="sjr-v3-designer-text">${esc(j.designer_brief||'Belum ada Brief Designer.')}</p><div class="sjr-v3-deadline"><span>◷ &nbsp; Deadline Designer</span><strong>${esc(sjrDate(j.designer_deadline))}</strong></div><hr class="sjr-v3-divider"><div class="sjr-v3-subtitle">◧ &nbsp; Hasil Desain</div><div id="sjrV3DesignResults"><p class="sjr-v3-muted">Memuat hasil desain dari database...</p></div></section>`:''}${j.technical?`<section class="card sjr-detail-card"><h2>Rencana Teknis</h2><p>${esc(j.technical)}</p></section>`:''}${!j.persisted?panel(j):''}</div><div class="sjr-detail-col"><section class="card sjr-detail-card"><div class="sjr-detail-cardtitle"><span class="sjr-detail-icon">⇧</span><h2>Lampiran Referensi <span class="sjr-detail-count">${files.length}</span></h2></div>${files.length?files.map(a=>`<div class="sjr-v3-reference"><span class="sjr-v3-fileicon${sjrV3TypeClass(dtype(a))}">${esc(dtype(a))}</span><div class="sjr-v3-fileinfo"><b>${esc(a.name)}</b><small>${esc(dtype(a))} · ${dsize(a)} · ${esc(a.attachment_note??a.note??a.notes??'-')}</small></div><a class="sjr-v3-action" href="${esc(dl(a))}" title="Unduh ${esc(a.name)}" aria-label="Unduh ${esc(a.name)}" target="_blank" rel="noopener">⇩</a></div>`).join(''):'<p class="sjr-v3-muted">Belum ada lampiran referensi.</p>'}</section><section class="card sjr-detail-card"><div class="sjr-detail-cardtitle"><span class="sjr-detail-icon"><i class="bi bi-clock-history sjr-explicit-bi" aria-hidden="true"></i></span><h2>Riwayat Aktivitas</h2></div><div class="timeline sjr-v3-history">${(j.logs||[]).slice().reverse().map(l=>`<div class="event">${esc(l.text)}<small>${esc(l.time)}</small></div>`).join('')||'<p class="sjr-v3-muted">Belum ada aktivitas.</p>'}</div></section></div></div></div>`}
function handleAction(form){const j=state.jobs.find(x=>x.id===state.selected);if(!j||j.persisted)return;const a=form.dataset.action,m=(new FormData(form).get('message')||'').toString().trim();const moves={submitDesign:['REVIEW','Designer menyerahkan desain kepada Marketing'],revision:['REVISION','Marketing meminta revisi kepada Designer'],approveDesign:['PRODUCTION','Marketing menyetujui desain final dan mengirim ke Produksi'],clarify:['CLARIFICATION','Produksi meminta klarifikasi Marketing'],replyClarification:['PRODUCTION','Marketing menjawab klarifikasi Produksi'],startTechnical:['TECHNICAL','Produksi memulai persiapan teknis'],saveTechnical:['HPP','Produksi menyelesaikan persiapan teknis'],submitHpp:['APPROVAL','Produksi mengajukan HPP ke Manager'],reviseHpp:['HPP_REVISION','Manager meminta perbaikan HPP'],approveHpp:['DONE','Manager menyetujui HPP']};if(!moves[a])return;if(a==='submitDesign')j.designResult=m;if(a==='revision')j.revision=m;if(a==='clarify')j.clarification=m;if(a==='saveTechnical')j.technical=m;if(a==='submitHpp'){const amount=Number(new FormData(form).get('hpp'));if(!amount||amount<1)return notify('Isi nominal HPP yang valid.');j.hpp=amount;j.hppFeedback=''}if(a==='reviseHpp')j.hppFeedback=m;j.status=moves[a][0];log(j,moves[a][1]+(m?' — '+m:''));notify('Simulasi berhasil. Status diperbarui tanpa mengubah database.');render()}function render(){
 // SJR_SINGLE_WORKSPACE_V1: preserve the selected detail on refresh / mark-read.
 const currentUrl=new URL(window.location.href);
 const selectedJob=state.page==='detail'?state.jobs.find(j=>j.id===state.selected):null;
 if(selectedJob&&relevant(selectedJob)){
  const previousJobId=currentUrl.searchParams.get('job_id');
  currentUrl.searchParams.set('job_id',String(selectedJob.designer_item_v55?.job_id??selectedJob.id));
  if(selectedJob.designer_item_v55)currentUrl.searchParams.set('item_id',String(selectedJob.designer_item_v55.item_id));
  else if(state.role!=='marketing'||previousJobId!==String(selectedJob.id))currentUrl.searchParams.delete('item_id');
 }else if(!state.loadError){currentUrl.searchParams.delete('job_id');currentUrl.searchParams.delete('item_id');}
 if(currentUrl.href!==window.location.href)window.history.replaceState(window.history.state,'',currentUrl);

 // SJR_SMART_BELL_V1: only authorized detail data, not background list prefetch.
 if(window.sjrSmartBellOpened){
  if(!selectedJob||!relevant(selectedJob))window.sjrSmartBellOpened(null);
  else if(selectedJob.designer_item_v55){const i=selectedJob.designer_item_v55;if(sjrV552Cache.get(i.item_id)?.data)window.sjrSmartBellOpened('designer',Number(i.job_id),Number(i.item_id));}
  else if(state.role==='marketing'&&selectedJob.multi_item&&sjrV54Cache.get(selectedJob.id)?.data){window.sjrSmartBellOpened('marketing',Number(selectedJob.id),Number(currentUrl.searchParams.get('item_id'))||null);}
 }

 nav();const main=$('main');main.innerHTML=(state.page==='detail'?detail():listing())+(state.modalOpen&&state.role==='marketing'?newJobModal():'');bindWorkspace();const resultForm=$('sjrV552Form');if(resultForm){const job=state.jobs.find(x=>x.id===state.selected);if(job?.designer_item_v55)resultForm.addEventListener('submit',event=>sjrV552Submit(event,job.designer_item_v55));}const edit555=$('sjrV555Edit');if(edit555){edit555.onclick=()=>{const j=state.jobs.find(x=>x.id===state.selected);if(j?.designer_item_v55){sjrV555Editing.add(j.designer_item_v55.item_id);render();}};}const cancel555=$('sjrV555Cancel');if(cancel555){cancel555.onclick=()=>{const j=state.jobs.find(x=>x.id===state.selected);if(j?.designer_item_v55){sjrV555Editing.delete(j.designer_item_v55.item_id);render();}};}main.querySelectorAll('[data-v556-delete]').forEach(btn=>{btn.onclick=async()=>{
 const j=state.jobs.find(x=>x.id===state.selected);const i=j?.designer_item_v55;if(!i)return;
 const fid=Number(btn.dataset.v556Delete);if(!Number.isInteger(fid)||fid<1)return;
 if(!window.confirm('Hapus file "'+(btn.dataset.v556Name||'')+'" dari Draft Aktif? Tindakan ini tidak dapat dibatalkan.'))return;
 btn.disabled=true;try{
 const res=await fetch('/simple-jobs/api/designer-items-v55/'+i.item_id+'/results/files/'+fid,{method:'DELETE',credentials:'same-origin',headers:{'Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content}});
 const data=await res.json();if(!res.ok)throw new Error(data.message||'Gagal menghapus file.');
 notify('File Draft dihapus.');sjrV552Cache.delete(i.item_id);await sjrV552Read(i.item_id,true);
 }catch(e){notify(e.message);btn.disabled=false;}
 };});const retry552=$('sjrV552Retry');if(retry552){retry552.onclick=()=>{const j=state.jobs.find(x=>x.id===state.selected);if(j?.designer_item_v55)sjrV552Read(j.designer_item_v55.item_id,true);};}const backdrop=$('sjrModalBackdrop');if(backdrop){const close=()=>{if($('sjrModalClose')?.disabled)return;state.modalOpen=false;render()};$('sjrModalClose').onclick=close;backdrop.onclick=null;setTimeout(()=>backdrop.querySelector('input[name=client]')?.focus(),0)}document.body.classList.toggle('sjr-modal-active',!!backdrop);main.querySelectorAll('[data-page]').forEach(b=>b.onclick=()=>{state.page=b.dataset.page;render()});main.querySelectorAll('[data-open]').forEach(b=>b.onclick=()=>{state.selected=Number(b.dataset.open);state.page='detail';render()});main.querySelectorAll('form[data-action]').forEach(f=>f.onsubmit=e=>{e.preventDefault();handleAction(f)});if($('back'))$('back').onclick=()=>{state.page='list';render()};if(state.page==='detail'){const job=state.jobs.find(x=>x.id===state.selected);if(job?.multi_item){sjrV54Load(job);sjrLoadWorkflowActivity(job);sjrV554Hydrate();const send560=$('sjrV560Send');if(send560)send560.onclick=()=>sjrV560Send(job.id);sjrV2dWire(job);const retry=$('sjrV54Retry');if(retry)retry.onclick=()=>{sjrV54Cache.delete(job.id);sjrV54Load(job);render()}}else if(job?.designer_item_v55){sjrV552Read(job.designer_item_v55.item_id)}else if(job?.designer)sjrV3LoadDesign(job)};const editor=$('sjrRichEditor');const hidden=$('sjrDetailsValue');
if(editor&&hidden){
 const sync=()=>{hidden.value=editor.innerText.trim();$('sjrEditorCount').textContent=hidden.value.length.toLocaleString('id-ID')+' / 10.000 karakter'};
 editor.addEventListener('input',sync);
 document.querySelectorAll('[data-editor]').forEach(b=>b.addEventListener('click',()=>{editor.focus();const cmd=b.dataset.editor;
 if(cmd==='link'){const url=prompt('Masukkan URL tautan (https://...)');if(url){if(!/^https:\/\//i.test(url)){notify('Tautan harus dimulai dengan https://');return}document.execCommand('createLink',false,url)}}
 else document.execCommand(cmd,false,null);sync()}));
 const style=$('sjrTextStyle');if(style)style.onchange=()=>{editor.focus();document.execCommand('formatBlock',false,style.value);sync()};
 sync();
 }
sjrV52Wire();const f=$('briefForm');if(f){const radios=[...f.querySelectorAll('input[name="designer"]')];const designPanel=$('sjrDesignBriefFields'),designText=$('sjrDesignerBrief'),designDate=$('sjrDesignerDeadline');const syncDesign=()=>{const yes=f.querySelector('input[name="designer"]:checked')?.value==='yes';designPanel.hidden=!yes;for(const el of [designText,designDate]){el.disabled=!yes;el.required=yes;if(!yes)el.value='';}};radios.forEach(r=>r.addEventListener('change',syncDesign));syncDesign();}let sjrQueuedAttachments=[];if(f&&f.querySelector('#sjrAttachments')){const input=$('sjrAttachments'),tbody=$('sjrFileList'),counter=$('sjrFileCount'),pending=$('sjrFilePending'),note=$('sjrAttachmentNote');let picked=null;const redraw=()=>{counter.textContent='('+sjrQueuedAttachments.length+')';tbody.replaceChildren();if(!sjrQueuedAttachments.length){const tr=document.createElement('tr'),td=document.createElement('td');td.colSpan=6;td.className='sjr-file-empty';td.textContent='Belum ada lampiran ditambahkan.';tr.append(td);tbody.append(tr);return}sjrQueuedAttachments.forEach((entry,index)=>{const tr=document.createElement('tr');[String(index+1),entry.file.name,(entry.file.name.split('.').pop()||'FILE').toUpperCase(),(entry.file.size/1024/1024).toFixed(2)+' MB',entry.note||'-'].forEach(v=>{const td=document.createElement('td');td.textContent=v;tr.append(td)});const td=document.createElement('td'),remove=document.createElement('button');remove.type='button';remove.className='sjr-remove-file';remove.setAttribute('aria-label','Hapus '+entry.file.name);remove.textContent='Hapus';remove.onclick=()=>{sjrQueuedAttachments.splice(index,1);redraw()};td.append(remove);tr.append(td);tbody.append(tr)})};const pick=()=>input.click();const area=$('sjrUploadArea');area.onclick=e=>{if(e.target!==input)pick()};area.onkeydown=e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();pick()}};input.onchange=()=>{const files=Array.from(input.files||[]);if(!files.length)return;if(files.length>1){notify('Pilih satu file per catatan. Tambahkan file lain setelah menekan Tambah Lampiran.');input.value='';return}picked=files[0];pending.textContent=picked.name+' ('+(picked.size/1024/1024).toFixed(2)+' MB) — belum ditambahkan';pending.classList.add('has-file')};$('sjrAddAttachment').onclick=()=>{if(!picked){notify('Pilih file terlebih dahulu.');return}if(sjrQueuedAttachments.length>=5){notify('Maksimal 5 lampiran per pekerjaan.');return}if(picked.size>200*1024*1024){notify('File melebihi batas 200 MB.');return}if(sjrQueuedAttachments.some(e=>e.file.name===picked.name&&e.file.size===picked.size&&e.file.lastModified===picked.lastModified)){notify('File tersebut sudah ditambahkan.');return}sjrQueuedAttachments.push({file:picked,note:note.value.trim()});picked=null;input.value='';note.value='';pending.textContent='Belum ada file dipilih.';pending.classList.remove('has-file');redraw()};redraw()};if(f)f.onsubmit=async e=>{e.preventDefault();if(editor&&hidden){hidden.value=editor.innerText.trim();if(!hidden.value){notify('Isi Detail Brief / Spesifikasi terlebih dahulu.');editor.focus();return}if(hidden.value.length>10000){notify('Maksimal 10.000 karakter pada Detail Brief.');editor.focus();return}}const btn=f.querySelector('[type=submit]');btn.disabled=true;const d=new FormData(f);d.delete('attachments[]');d.delete('attachment_notes');sjrQueuedAttachments.forEach(entry=>{d.append('attachments[]',entry.file,entry.file.name);d.append('attachment_notes[]',entry.note)});const closeBtn=$('sjrModalClose');if(closeBtn)closeBtn.disabled=true;const files=sjrQueuedAttachments.map(entry=>entry.file);if(files.length>5){notify('Maksimum 5 lampiran per pengiriman.');btn.disabled=false;if(closeBtn)closeBtn.disabled=false;return}if(files.some(file=>file.size>200*1024*1024)){notify('Maksimum ukuran per lampiran 200 MB.');btn.disabled=false;if(closeBtn)closeBtn.disabled=false;return}try{const res=await fetch('/simple-jobs/api/jobs',{method:'POST',headers:{'Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content},credentials:'same-origin',body:d});const result=await res.json();if(!res.ok){const issue=result.errors?Object.values(result.errors).flat().join(' '):(result.message||'Gagal mengirim Brief');throw new Error(issue)}await loadJobs();state.selected=result.job.id;state.modalOpen=false;state.page='detail';notify('Brief '+result.job.code+' tersimpan di database pengujian.');render()}catch(err){notify(err.message);btn.disabled=false;if(closeBtn)closeBtn.disabled=false}}}async function loadJobs(){try{const res=await fetch('/simple-jobs/api/jobs',{credentials:'same-origin',headers:{'Accept':'application/json'}});if(!res.ok)throw new Error('API SJR gagal ('+res.status+'). Periksa akun dan hak akses.');const data=await res.json();state.loadError=null;if(data.role==='designer'||data.role==='marketing'){state.role=data.role;$('role').value=data.role;}state.jobs=data.jobs.map(x=>({...x,persisted:true,logs:[{text:'Brief terkirim dan tersimpan',time:x.created_at||'-'}]}));
 if(data.role==='designer'){
  const itemResp=await fetch('/simple-jobs/api/designer-items-v55',{credentials:'same-origin',headers:{'Accept':'application/json'}});
  if(!itemResp.ok)throw new Error('Inbox item Designer gagal (HTTP '+itemResp.status+').');
  const itemData=await itemResp.json();
  for(const item of (itemData.items||[])){
   state.jobs.push({id:-Number(item.item_id),code:item.job_number+' / Item '+item.item_index,title:item.item_name,client:item.client_name,
    deadline:item.designer_deadline,qty:item.quantity,designer:true,persisted:true,status:item.design_state==='APPROVED'?'DESIGN_APPROVED':item.design_state==='REVISION_REQUESTED'?'DESIGN_REVISION':item.design_state==='IN_REVIEW'?'DESIGN_REVIEW':item.design_state==='DRAFT'?'DESIGN_IN_PROGRESS':'DESIGNER',
    designer_brief:item.designer_brief,designer_deadline:item.designer_deadline,
    designer_item_v55:item,created_at:item.created_at,logs:[],attachments:[]});
  }
 }
 if(data.role==='marketing'){
  const projects=state.jobs.filter(j=>j.multi_item);
  await Promise.all(projects.map(async j=>{
   try{
    const r=await fetch('/simple-jobs/api/jobs-v52/'+encodeURIComponent(j.id),{credentials:'same-origin',headers:{'Accept':'application/json'}});
    if(r.ok){const detail=await r.json();sjrV54Cache.set(j.id,{data:detail});}
   }catch(e){console.warn('Progress item tidak tersedia untuk '+j.code,e);}
  }));
 }
 try{const hr=await fetch('/sjr/api/design-history',{credentials:'same-origin',headers:{'Accept':'application/json'}});if(hr.ok){const history=await hr.json();for(const job of state.jobs){const events=history.jobs?.[job.code];if(Array.isArray(events)){job.logs=[{text:'Brief terkirim dan tersimpan',time:job.created_at||'-'},...events.map(e=>({text:e.message+' — '+e.by,time:e.at}))]}}}}catch(historyError){console.warn('Riwayat desain belum dapat dimuat:',historyError)}}catch(err){state.jobs=[];state.loadError=err.message;notify(err.message)}}document.addEventListener('keydown',e=>{if(e.key==='Escape'&&state.modalOpen&&!document.querySelector('dialog[open]'))e.preventDefault()});$('role').onchange=e=>{state.modalOpen=false;state.role=e.target.value;state.page='list';render()};
const sjrV52Session={items:[],documents:[],serial:0};
function sjrV52Wire(){
 const form=document.getElementById('sjrV52Form');if(!form)return;
 const area=document.getElementById('sjrV52Items'); const docs=document.getElementById('sjrV52Attachments');
 const err=document.getElementById('sjrV52Error');
 // V5.3.2: Project rich text editor; keep existing API field `details`.
 const rich=document.getElementById('sjrV52Editor'),details=document.getElementById('sjrV52Details');
 const syncRich=()=>{const plain=(rich.innerText||'').trim();details.value=plain;document.getElementById('sjrV52Count').textContent=plain.length.toLocaleString('id-ID')+' / 10.000 karakter';};
 rich.addEventListener('input',syncRich);
 const toolbar=document.getElementById('sjrV52Toolbar');
 const emojiPanel=document.getElementById('v535EmojiPanel');
 let savedSelection=null;
 const rememberSelection=()=>{const sel=window.getSelection();if(sel&&sel.rangeCount&&rich.contains(sel.anchorNode))savedSelection=sel.getRangeAt(0).cloneRange();};
 const restoreSelection=()=>{rich.focus();if(savedSelection){const sel=window.getSelection();sel.removeAllRanges();sel.addRange(savedSelection);}};
 rich.addEventListener('mouseup',rememberSelection);rich.addEventListener('keyup',rememberSelection);
 toolbar.addEventListener('mousedown',event=>{if(event.target.closest('button[data-v532-cmd]')){rememberSelection();event.preventDefault();}});
 toolbar.addEventListener('click',event=>{
   const emoji=event.target.closest('[data-v535-emoji]');
   if(emoji){restoreSelection();document.execCommand('insertText',false,emoji.dataset.v535Emoji);emojiPanel.hidden=true;syncRich();rememberSelection();return;}
   const button=event.target.closest('[data-v532-cmd]');if(!button)return;
   const cmd=button.dataset.v532Cmd;
   if(cmd==='emoji'){emojiPanel.hidden=!emojiPanel.hidden;return;}
   if(cmd==='attach'){document.getElementById('sjrV52AttachPick').click();return;}
   restoreSelection();
   if(cmd==='link'){
      const url=prompt('Masukkan tautan (https://...)');
      if(url&&/^https?:\/\//i.test(url))document.execCommand('createLink',false,url);
   }else if(cmd==='code'){
      const selection=window.getSelection();const raw=selection?selection.toString():'';
      const escaped=raw.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
      document.execCommand('insertHTML',false,'<code>'+ (escaped||'kode') +'</code>');
   }else document.execCommand(cmd,false,null);
   syncRich();rememberSelection();
 });
 document.getElementById('sjrV52TextStyle').addEventListener('change',event=>{restoreSelection();document.execCommand('formatBlock',false,event.target.value);syncRich();});
 const textColor=document.getElementById('v535TextColor');
 textColor.addEventListener('pointerdown',rememberSelection);
 textColor.addEventListener('input',()=>{document.getElementById('v535ColorDot').style.background=textColor.value;restoreSelection();document.execCommand('foreColor',false,textColor.value);syncRich();rememberSelection();});
 document.addEventListener('pointerdown',event=>{if(!toolbar.contains(event.target))emojiPanel.hidden=true;});
 rich.addEventListener('paste',event=>{event.preventDefault();const text=event.clipboardData.getData('text/plain');document.execCommand('insertText',false,text);});
 const uploadArea=document.getElementById('sjrV52UploadArea'),docPick=document.getElementById('sjrV52AttachPick'),pending=document.getElementById('sjrV52FilePending');
 uploadArea.addEventListener('click',event=>{if(event.target!==docPick)docPick.click();});
 uploadArea.addEventListener('keydown',event=>{if(event.key==='Enter'||event.key===' '){event.preventDefault();docPick.click();}});
 docPick.addEventListener('change',()=>{pending.textContent=docPick.files?.[0]?.name||'Belum ada file dipilih.';});

 form.addEventListener('invalid',event=>{const item=event.target.closest('.v52-item');if(item){item.classList.remove('v53-collapsed');item.querySelector('.v53-toggle')?.setAttribute('aria-expanded','true');}},true);
 const showError=m=>{err.hidden=false;err.textContent=m;err.scrollIntoView({block:'nearest',behavior:'smooth'})};
 const addItem=()=>{const id=++sjrV52Session.serial;sjrV52Session.items.push({id,previews:[]});const el=document.createElement('article');el.className='v52-item';el.dataset.id=String(id);el.innerHTML=`<div class="v53-item-head"><button type="button" class="v53-toggle" aria-expanded="true"><span class="v53-head-label"><strong class="v52-item-title">Item</strong><small class="v53-item-summary">Belum diisi · Qty 1</small></span><span class="v53-chevron" aria-hidden="true">⌄</span></button><button type="button" class="v52-btn v52-remove-item" aria-label="Hapus item" title="Hapus item"><i class="bi bi-trash sjr-fixed-bi" aria-hidden="true"></i></button></div><div class="v53-item-fields"><div class="v52-grid"><label>Nama Item *<input data-field="name" required maxlength="250" placeholder="Letter Sign / Panako"></label><label>Ukuran *<input data-field="dimensions" maxlength="150" required placeholder="300 × 80"></label><label>Satuan ukuran *<select data-field="unit"><option value="cm">cm</option><option value="mm">mm</option><option value="m">m</option><option value="unit">unit</option></select></label><label>Qty *<input data-field="quantity" type="number" min="1" max="1000000" value="1" required></label></div><div class="v52-preview"><div class="v533-preview-title"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg><strong>Upload Preview Item</strong></div><p class="v52-sub">Foto atau contoh visual item ini saja. Maks. 10 gambar per item, 10 MB per gambar.</p><input class="v52-file-input" type="file" accept="image/jpeg,image/png,image/webp" multiple><div class="v52-gallery"></div></div><div class="v534-designer-zone"><label class="v52-check"><input data-field="designer" type="checkbox"> Perlu Designer</label><div class="v52-design" hidden><label>Brief Designer *<textarea data-field="designer_brief" maxlength="10000" rows="2"></textarea></label><label>Deadline Designer *<input type="date" data-field="designer_deadline"></label></div></div></div>`;
 area.append(el);
 const toggle=el.querySelector('.v53-toggle');
 const setOpen=open=>{el.classList.toggle('v53-collapsed',!open);toggle.setAttribute('aria-expanded',String(open));};
 toggle.onclick=()=>setOpen(el.classList.contains('v53-collapsed'));
 if(sjrV52Session.items.length>1){area.querySelectorAll('.v52-item').forEach(other=>{if(other!==el){other.classList.add('v53-collapsed');other.querySelector('.v53-toggle')?.setAttribute('aria-expanded','false');}})}
 el.querySelectorAll('[data-field="name"],[data-field="dimensions"]').forEach(input=>input.addEventListener('input',summarize));
 el.querySelector('.v52-file-input').setAttribute('aria-label','Tambah gambar preview item');
 el.querySelector('.v52-remove-item').onclick=()=>{if(sjrV52Session.items.length<=1){showError('Minimal satu item pekerjaan.');return}const item=sjrV52Session.items.find(x=>x.id===id);item?.previews.forEach(p=>URL.revokeObjectURL(p.url));sjrV52Session.items=sjrV52Session.items.filter(x=>x.id!==id);el.remove();summarize()};
 const check=el.querySelector('[data-field="designer"]');check.onchange=()=>{const p=el.querySelector('.v52-design');p.hidden=!check.checked;p.querySelectorAll('textarea,input').forEach(x=>x.required=check.checked);summarize()};
 el.querySelector('[data-field="quantity"]').oninput=summarize;
 const redraw=()=>{const item=sjrV52Session.items.find(x=>x.id===id);const g=el.querySelector('.v52-gallery');g.replaceChildren();item.previews.forEach((p,i)=>{const card=document.createElement('div');card.className='v52-photo';const img=document.createElement('img');img.src=p.url;img.alt=p.file.name;const t=document.createElement('small');t.textContent=p.file.name;const b=document.createElement('button');b.type='button';b.textContent='Hapus';b.onclick=()=>{URL.revokeObjectURL(p.url);item.previews.splice(i,1);redraw()};card.append(img,t,b);g.append(card)})};
 el.querySelector('.v52-file-input').onchange=e=>{const item=sjrV52Session.items.find(x=>x.id===id);for(const file of Array.from(e.target.files||[])){if(item.previews.length>=10){showError('Maksimal 10 preview per item.');break}if(!['image/jpeg','image/png','image/webp'].includes(file.type)||file.size>10*1024*1024){showError('Preview harus JPG, PNG, atau WEBP maksimal 10 MB.');continue}item.previews.push({file,url:URL.createObjectURL(file)})}e.target.value='';redraw()};summarize();};
 const summarize=()=>{let qty=0,designer=0;sjrV52Session.items.forEach((item,i)=>{const el=area.querySelector(`[data-id="${item.id}"]`);if(!el)return;el.querySelector('.v52-item-title').textContent='Item '+(i+1);const nm=el.querySelector('[data-field="name"]').value.trim()||'Belum diisi';const dim=el.querySelector('[data-field="dimensions"]').value.trim();const q=el.querySelector('[data-field="quantity"]').value||'0';const ds=el.querySelector('[data-field="designer"]').checked?' · Designer':'';el.querySelector('.v53-item-summary').textContent=nm+(dim?' · '+dim:'')+' · Qty '+q+ds;qty+=Number(el.querySelector('[data-field="quantity"]').value)||0;if(el.querySelector('[data-field="designer"]').checked)designer++});document.getElementById('sjrV52Summary').textContent=`${sjrV52Session.items.length} item · ${qty} unit · ${designer} perlu Designer`};
 const redrawDocs=()=>{docs.replaceChildren();document.getElementById('sjrV52DocCount').textContent='('+sjrV52Session.documents.length+')';if(!sjrV52Session.documents.length){const tr=document.createElement('tr');const td=document.createElement('td');td.colSpan=6;td.className='sjr-file-empty';td.textContent='Belum ada lampiran ditambahkan.';tr.append(td);docs.append(tr);return;}sjrV52Session.documents.forEach((entry,i)=>{const tr=document.createElement('tr');const values=[String(i+1),entry.file.name,(entry.file.name.split('.').pop()||'FILE').toUpperCase(),(entry.file.size/1048576).toFixed(2)+' MB',entry.note||'—'];values.forEach(v=>{const td=document.createElement('td');td.textContent=v;tr.append(td)});const td=document.createElement('td');const remove=document.createElement('button');remove.type='button';remove.className='v532-remove';remove.innerHTML='<i class="bi bi-trash sjr-fixed-bi" aria-hidden="true"></i>';remove.title='Hapus lampiran';remove.setAttribute('aria-label','Hapus lampiran');remove.onclick=()=>{sjrV52Session.documents.splice(i,1);redrawDocs()};td.append(remove);tr.append(td);docs.append(tr);});};
 document.getElementById('sjrV52Add').onclick=addItem;
 
 document.getElementById('sjrV52AttachAdd').onclick=()=>{const pick=document.getElementById('sjrV52AttachPick'),file=pick.files?.[0];if(!file){showError('Pilih lampiran dokumen dahulu.');return}if(sjrV52Session.documents.length>=5||file.size>200*1024*1024){showError('Lampiran maksimal 5 file, masing-masing 200 MB.');return}sjrV52Session.documents.push({file,note:document.getElementById('sjrV52AttachNote').value.trim()});pick.value='';pending.textContent='Belum ada file dipilih.';document.getElementById('sjrV52AttachNote').value='';redrawDocs()};
 // Reset only when a modal is freshly opened; successful save renders its own receipt.
 sjrV52Session.items.forEach(x=>x.previews.forEach(p=>URL.revokeObjectURL(p.url)));sjrV52Session.items=[];sjrV52Session.documents=[];sjrV52Session.serial=0;addItem();redrawDocs();
 // SJR_NEW_JOB_MODAL_SAFETY_V1
 const snapshot=()=>JSON.stringify({fields:[...form.querySelectorAll('input,select,textarea')].map(e=>[e.type,e.type==='file'?[...e.files].map(f=>[f.name,f.size,f.lastModified]):e.value,e.type==='checkbox'||e.type==='radio'?e.checked:null]),brief:rich.innerHTML,items:sjrV52Session.items.map(i=>[i.id,i.previews.map(p=>[p.file.name,p.file.size,p.file.lastModified])]),documents:sjrV52Session.documents.map(d=>[d.file.name,d.file.size,d.file.lastModified,d.note])});
 const initialSnapshot=snapshot();
 const requestClose=()=>{
  if(document.getElementById('sjrV52Save')?.disabled||document.getElementById('sjrModalClose')?.disabled)return;
  const discard=()=>{sjrV52Session.items.forEach(i=>i.previews.forEach(p=>URL.revokeObjectURL(p.url)));sjrV52Session.items=[];sjrV52Session.documents=[];state.modalOpen=false;render();};
  if(snapshot()===initialSnapshot){discard();return;}
  if(document.getElementById('sjrDiscardNewJobDialog'))return;
  const d=document.createElement('dialog');d.id='sjrDiscardNewJobDialog';d.className='sjr-confirm-dialog';d.setAttribute('aria-labelledby','sjrDiscardNewJobTitle');
  d.innerHTML=`<div class="sjr-confirm-top"><span class="sjr-confirm-symbol"><i class="bi bi-exclamation-triangle sjr-fixed-bi" aria-hidden="true"></i></span><button type="button" class="sjr-confirm-close" aria-label="Tutup"><i class="bi bi-x-lg sjr-fixed-bi" aria-hidden="true"></i></button></div><h2 id="sjrDiscardNewJobTitle">Buang draft New Job?</h2><p>Informasi Project, item, brief dan lampiran yang belum disimpan akan hilang.</p><div class="sjr-confirm-actions"><button type="button" class="sjr-confirm-cancel">Lanjutkan Pengisian</button><button type="button" class="sjr-confirm-send" style="background:#b34444;border-color:#b34444"><i class="bi bi-trash sjr-fixed-bi" aria-hidden="true"></i> Buang Draft</button></div>`;
  const previous=document.activeElement;let finished=false;
  const finish=ok=>{if(finished)return;finished=true;if(d.open)d.close();d.remove();if(ok)discard();else if(previous?.isConnected)previous.focus({preventScroll:true});};
  d.querySelector('.sjr-confirm-close').onclick=()=>finish(false);d.querySelector('.sjr-confirm-cancel').onclick=()=>finish(false);d.querySelector('.sjr-confirm-send').onclick=()=>finish(true);
  d.addEventListener('cancel',e=>{e.preventDefault();finish(false)});d.addEventListener('close',()=>finish(false));document.body.append(d);try{d.showModal();d.querySelector('.sjr-confirm-cancel').focus();}catch(e){finish(false);}
 };
 document.getElementById('sjrModalClose').onclick=requestClose;
 document.getElementById('sjrV52Cancel').onclick=requestClose;

 form.onsubmit=async e=>{e.preventDefault();err.hidden=true;syncRich();if(!details.value.trim()){showError('Detail Brief / Spesifikasi Umum wajib diisi.');rich.focus();return;}if(details.value.length>10000){showError('Brief maksimal 10.000 karakter.');rich.focus();return;}const fd=new FormData(form);const payload=new FormData();for(const name of ['client','title','pic','deadline','details','notes'])payload.append(name,fd.get(name)||'');// V5.4.2.3: capture the actual editor markup, not the plain-text hidden field.
 const submittedBriefHtml=rich.innerHTML;
 payload.set('details_html',submittedBriefHtml);
 const encodedBriefBytes=new TextEncoder().encode(submittedBriefHtml);
 let encodedBriefBinary='';for(const byte of encodedBriefBytes)encodedBriefBinary+=String.fromCharCode(byte);
 payload.set('details_html_b64',btoa(encodedBriefBinary));
 for(let i=0;i<sjrV52Session.items.length;i++){const item=sjrV52Session.items[i],el=area.querySelector(`[data-id="${item.id}"]`);const val=k=>el.querySelector(`[data-field="${k}"]`)?.value||'';const designer=el.querySelector('[data-field="designer"]').checked;for(const key of ['name','dimensions','unit','quantity'])payload.append(`items[${i}][${key}]`,val(key));payload.append(`items[${i}][designer]`,designer?'yes':'no');if(designer){if(!val('designer_brief').trim()||!val('designer_deadline')){showError('Item '+(i+1)+': Brief dan Deadline Designer wajib.');return}payload.append(`items[${i}][designer_brief]`,val('designer_brief'));payload.append(`items[${i}][designer_deadline]`,val('designer_deadline'))}item.previews.forEach((p,j)=>payload.append(`items[${i}][previews][${j}]`,p.file,p.file.name))}
 sjrV52Session.documents.forEach((d,i)=>{payload.append(`attachments[${i}]`,d.file,d.file.name);payload.append(`attachment_notes[${i}]`,d.note)});
 const button=document.getElementById('sjrV52Save'),close=document.getElementById('sjrModalClose');button.disabled=true;if(close)close.disabled=true;button.textContent='Menyimpan…';try{const csrf=document.querySelector('meta[name="csrf-token"]')?.content||'';const response=await fetch('/simple-jobs/api/jobs-v52',{method:'POST',body:payload,credentials:'same-origin',headers:{'Accept':'application/json','X-CSRF-TOKEN':csrf}});const data=await response.json();if(!response.ok)throw new Error(data.errors?Object.values(data.errors).flat().join(' '):data.message||'Gagal menyimpan Project');const id=data.job.id;const verify=await fetch('/simple-jobs/api/jobs-v52/'+encodeURIComponent(id),{credentials:'same-origin',headers:{'Accept':'application/json'}});if(!verify.ok)throw new Error('Project tersimpan tetapi pembacaan ulang gagal. ID '+id);const record=await verify.json();
 // V5.4.2.3: confirm formatting survived Laravel storage + readback.
 // Never claim formatting is saved merely because the POST returned HTTP 201.
 const savedBriefHtml=String(record.job?.brief_details_html||'');
 const formats=[
  ['tebal',/<(?:b|strong)\b/i,/<(?:b|strong)\b/i],
  ['miring',/<(?:i|em)\b/i,/<(?:i|em)\b/i],
  ['garis bawah',/<u\b/i,/<u\b/i],
  ['warna',/<(?:font\b[^>]*\bcolor\s*=|span\b[^>]*\bstyle\s*=\s*["'][^"']*\bcolor\s*:)/i,/<span\b[^>]*\bstyle\s*=\s*["'][^"']*\bcolor\s*:/i],
  ['daftar',/<(?:ul|ol|li)\b/i,/<(?:ul|ol|li)\b/i],
  ['tautan',/<a\b/i,/<a\b/i],
 ];
 const missingFormats=formats.filter(([label,source,target])=>source.test(submittedBriefHtml)&&!target.test(savedBriefHtml)).map(x=>x[0]);
 const htmlMissing=!savedBriefHtml.trim();
 form.hidden=true;const receipt=document.getElementById('sjrV52Saved');receipt.hidden=false;const title=document.createElement('h3');title.textContent='Project '+data.job.code+' berhasil tersimpan';const note=document.createElement('p');note.textContent='Status: Menunggu Kesiapan Item. Belum dikirim ke Designer atau Produksi.';const list=document.createElement('ul');(record.items||[]).forEach(it=>{const li=document.createElement('li');li.textContent=`${it.item_name} — ${it.dimensions} ${it.dimension_unit} — Qty ${it.quantity} — ${it.previews?.length||0} preview`;list.append(li)});const exit=document.createElement('button');exit.className='v52-btn primary';exit.textContent='Kembali ke Job Workspace';exit.onclick=async()=>{state.modalOpen=false;await loadJobs();render()};receipt.replaceChildren(title,note,list,exit);
 const check=document.createElement('p');check.setAttribute('role','status');
 if(htmlMissing||missingFormats.length){
  check.style.cssText='margin-top:14px;padding:12px;border-radius:8px;background:#fff4e5;color:#854d0e;border:1px solid #f6d7a4';
  check.textContent='Project tersimpan, tetapi format Rich Text belum lengkap setelah dibaca dari database'+(missingFormats.length?' ('+missingFormats.join(', ')+')':'')+'. Jangan mengirim ulang Project; lakukan pemeriksaan sebelum melanjutkan.';
 }else{
  check.style.cssText='margin-top:14px;padding:12px;border-radius:8px;background:#e9f8f0;color:#17623b;border:1px solid #b6e3cd';
  check.textContent='Verifikasi database berhasil: isi dan format Rich Text yang digunakan telah terbaca kembali.';
 }
 receipt.append(check);
 }catch(ex){showError(ex.message||'Gagal mengirim data.');button.disabled=false;if(close)close.disabled=false;button.textContent='Simpan Project Multi-Item'}};
}
loadJobs().then(()=>{
 const q=new URLSearchParams(window.location.search), jobId=Number(q.get('job_id')), itemId=Number(q.get('item_id'));
 if(jobId>0||itemId>0){
  const job=state.jobs.find(j=>relevant(j)&&(state.role==='designer'&&itemId>0
   ? Number(j.designer_item_v55?.item_id)===itemId&&(!jobId||Number(j.designer_item_v55?.job_id)===jobId)
   : Number(j.id)===jobId));
  if(job){state.selected=job.id;state.page='detail';}
  else if(!state.loadError)notify('Pekerjaan tidak tersedia atau sudah tidak dapat diakses.');
 }
 render();
})})();

</script>

<!-- SJR_CONFIRM_LOCK_ICON_V1 -->

<style>
/* SJR_COLLAPSIBLE_PROJECT_BRIEF_V1 */
.sjr-cpb-heading{display:flex!important;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
.sjr-cpb-toggle{display:inline-flex;align-items:center;gap:6px;border:0!important;background:transparent!important;box-shadow:none!important;color:#2868c5!important;font:inherit;font-size:12px!important;font-weight:500!important;padding:5px 0!important;cursor:pointer;white-space:nowrap}
.sjr-cpb-toggle:hover{color:#174b98!important}.sjr-cpb-toggle:focus-visible{outline:2px solid #8ab4f8;outline-offset:3px;border-radius:4px}
.sjr-cpb-body{position:relative;overflow:hidden;transition:max-height 250ms ease}
.sjr-cpb-body.sjr-cpb-closed{max-height:104px!important;mask-image:linear-gradient(to bottom,#000 70%,transparent 100%)}
.sjr-cpb-toggle[hidden]{display:none!important}
@media(prefers-reduced-motion:reduce){.sjr-cpb-body{transition:none}}
/* SJR_SCROLLABLE_ACTIVITY_V2 */
.sjr-v5511-timeline,.sjr-v553-timeline,.sjr-activity-scroll{max-height:600px;overflow-y:auto;overflow-x:hidden;scrollbar-width:thin;scrollbar-color:#c4d3e5 transparent;scroll-behavior:smooth;padding:4px 8px 4px 10px!important;border:0!important;margin-left:0!important;box-sizing:border-box}
.sjr-v5511-timeline::-webkit-scrollbar,.sjr-v553-timeline::-webkit-scrollbar,.sjr-activity-scroll::-webkit-scrollbar{width:5px}
.sjr-v5511-timeline::-webkit-scrollbar-thumb,.sjr-v553-timeline::-webkit-scrollbar-thumb,.sjr-activity-scroll::-webkit-scrollbar-thumb{background:#c4d3e5;border-radius:8px}
.sjr-v5511-timeline .sjr-v5511-event,.sjr-v553-timeline .sjr-v553-event,.sjr-activity-v1 .activity-entry{position:relative;border:0!important;margin:0 0 0 6px!important;padding:0 0 18px 16px!important;overflow-wrap:anywhere}
.sjr-v5511-timeline .sjr-v5511-event::before,.sjr-v553-timeline .sjr-v553-event::before,.sjr-activity-v1 .activity-entry::before{content:"";position:absolute;left:0!important;top:8px!important;width:10px!important;height:10px!important;box-sizing:border-box;transform:translate(-50%,-50%)!important;border:1px solid white!important;border-radius:50%;background:#3479d6;box-shadow:0 0 0 1px #cbdcf2;z-index:1}
.sjr-v5511-timeline .sjr-v5511-event:not(:last-child)::after,.sjr-v553-timeline .sjr-v553-event:not(:last-child)::after,.sjr-activity-v1 .activity-entry:not(:last-child)::after{content:"";position:absolute;left:0;top:8px;bottom:-8px;width:1px;transform:translateX(-50%);background:#cbdcf2;pointer-events:none}
.sjr-v5511-event:last-child,.sjr-v553-event:last-child,.sjr-activity-v1 .activity-entry:last-child{padding-bottom:0!important}
.sjr-activity-role{display:inline-block!important;padding:2px 7px;border-radius:5px;font-size:10px;font-weight:600;line-height:1.5;margin:0 0 5px;background:#edf0f4;color:#64748b}
.sjr-activity-role[data-role="Marketing"]{background:#e9f0fc;color:#35619b}.sjr-activity-role[data-role="Designer"]{background:#eee9f8;color:#7958a5}.sjr-activity-role[data-role="Admin Produksi"]{background:#e4eff2;color:#427781}.sjr-activity-role[data-role="Asst. Manager Produksi"]{background:#e5f2eb;color:#42785b}.sjr-activity-role[data-role="Procurement"]{background:#faf0df;color:#9c783b}.sjr-activity-role[data-role="Manager Produksi"]{background:#e5edf1;color:#456579}
@media(prefers-reduced-motion:reduce){.sjr-v5511-timeline,.sjr-v553-timeline,.sjr-activity-scroll{scroll-behavior:auto}}

/* SJR_MARKETING_ITEM_WORKSPACE_V2 */
.sjr-marketing-project-detail .sjr-miw-list{display:block;min-width:0}
.sjr-miw-tabs{display:flex;gap:8px;overflow-x:auto;padding:2px 2px 8px;scrollbar-width:thin;border-bottom:1px solid #dce5f2}
.sjr-miw-tabs button{position:relative;display:flex;flex-direction:column;gap:9px;flex:1 0 145px;min-width:145px;max-width:240px;text-align:left;padding:10px 12px 12px;background:transparent!important;border:0!important;box-shadow:none!important;border-radius:8px;color:#475569;font:inherit;cursor:pointer;white-space:normal}
.sjr-miw-tabs button[aria-selected=true]{background:#edf3fc!important;color:#2868c5}
.sjr-miw-tabs button[aria-selected=true]::after{content:'';position:absolute;bottom:0;left:12px;right:12px;height:2px;background:#3479d6;border-radius:2px}
.sjr-miw-tab-top{display:flex;align-items:center;justify-content:space-between;gap:8px}
.sjr-miw-number{display:grid;place-items:center;width:24px;height:24px;border-radius:6px;background:#edf1f6;color:#64748b;font-size:12px;font-weight:600}
.sjr-miw-tabs [aria-selected=true] .sjr-miw-number{background:#3479d6;color:white}
.sjr-miw-tab-name{font-size:12px;font-weight:600;overflow-wrap:anywhere;line-height:1.45}
.sjr-miw-green{color:#397653!important}.sjr-miw-red{color:#b96161!important}.sjr-miw-blue{color:#2868c5!important}.sjr-miw-amber{color:#a47b37!important}
.sjr-miw-panel[hidden],.sjr-miw-slide[hidden]{display:none!important}
.sjr-miw-header{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:16px 0;border-bottom:1px solid #e2e8f0}
.sjr-miw-header .sjr-v541-ident strong{font-size:16px;line-height:1.4}
.sjr-miw-status{font-size:11px;font-weight:600;border-radius:6px;padding:6px 9px;text-align:center;background:#f1f5f9}
.sjr-miw-status.sjr-miw-green{background:#e8f3ec}.sjr-miw-status.sjr-miw-red{background:#faedef}.sjr-miw-status.sjr-miw-blue{background:#edf3fc}.sjr-miw-status.sjr-miw-amber{background:#faf0df}
.sjr-marketing-project-detail .sjr-miw-content{background:transparent!important;border:0!important;padding:0!important;margin:14px 0 0!important;box-shadow:none!important}
.sjr-miw-grid{display:grid;grid-template-columns:minmax(0,3fr) minmax(0,2fr);gap:18px;align-items:start}
.sjr-miw-brief,.sjr-miw-preview{min-width:0;overflow-wrap:anywhere}
.sjr-miw-preview{margin:0;max-width:100%}
.sjr-miw-preview-title{display:flex;align-items:center;justify-content:space-between;gap:6px;font-size:12px;font-weight:600;color:#334155;margin-bottom:8px}
.sjr-miw-preview-title small{font-size:11px;color:#64748b;font-weight:400}
.sjr-miw-frame{border-radius:10px;overflow:hidden;background:#f1f5f9}
.sjr-miw-slide{display:block}.sjr-miw-slide img{display:block;width:100%;height:auto;aspect-ratio:4/3;object-fit:contain;background:#f1f5f9}
.sjr-miw-caption{display:flex;align-items:center;justify-content:space-between;gap:6px;background:#243b53;color:#fff;padding:4px 10px;font-size:11px}
.sjr-miw-nav,.sjr-miw-file{display:flex;align-items:center;gap:3px;margin-top:4px}.sjr-miw-nav{justify-content:center;flex-wrap:wrap}.sjr-miw-file{justify-content:space-between;color:#64748b}.sjr-miw-file small{min-width:0;overflow-wrap:anywhere;font-size:10px}
.sjr-miw-open,.sjr-miw-download,.sjr-miw-nav button{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;flex-shrink:0;border:0!important;background:transparent!important;box-shadow:none!important;padding:0!important;color:#2868c5;cursor:pointer;text-decoration:none}
.sjr-miw-open{color:white!important}.sjr-miw-nav button[data-miw-index]{width:20px}.sjr-miw-nav button[data-miw-index] span{width:7px;height:7px;border-radius:50%;background:#cbd5e1}.sjr-miw-nav button[aria-current=true] span{background:#3479d6}
.sjr-miw-list button:focus-visible,.sjr-miw-list a:focus-visible{outline:2px solid #3479d6;outline-offset:2px}
.sjr-miw-content .sjr-v554-review-slot{margin-top:18px}
@media(max-width:900px){.sjr-miw-grid{grid-template-columns:1fr}.sjr-miw-preview{width:min(100%,340px)}.sjr-miw-header{flex-wrap:wrap}}

/* SJR_MARKETING_ITEM_WORKSPACE_V21 */
.sjr-miw-list{overflow:hidden}
.sjr-miw-toolbar{display:flex;align-items:center;justify-content:space-between;gap:10px;margin:4px 0 8px;color:#64748b;font-size:11px}
.sjr-miw-toolbar select{max-width:55%;min-width:0;border:1px solid #dce3ec;border-radius:6px;padding:5px 8px;background:#fff;color:#334155;font:inherit}
.sjr-miw-navigation{display:flex;align-items:center;gap:6px;min-width:0}
.sjr-miw-navigation .sjr-miw-tabs{flex:1;min-width:0;align-items:stretch;scrollbar-width:thin;scrollbar-color:#a8bddb #edf1f6}
.sjr-miw-navigation .sjr-miw-tabs button{flex:0 0 calc((100% - 16px)/3);min-width:125px;max-width:none;background:#f1f4f8!important;border:1px solid #dce3ec!important;color:#475569;transition:background-color 180ms,border-color 180ms,color 180ms;gap:9px}
.sjr-miw-navigation .sjr-miw-tabs button:hover{background:#eaf0fa!important}
.sjr-miw-navigation .sjr-miw-tabs button[aria-selected=true]{background:#e5eefc!important;border-color:#b4cdf3!important;color:#215eb5}
.sjr-miw-navigation .sjr-miw-tabs button[aria-selected=true]::after{height:3px}
.sjr-miw-navigation .sjr-miw-number{background:#dfe6ee;color:#475569}
.sjr-miw-navigation .sjr-miw-tab-name{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:2.9em}
.sjr-miw-navigation .sjr-miw-arrow{display:inline-flex;align-items:center;justify-content:center;flex:0 0 32px;width:32px;height:44px;padding:0!important;border:0!important;background:transparent!important;box-shadow:none!important;color:#2868c5;font-size:18px;cursor:pointer}
.sjr-miw-navigation .sjr-miw-arrow:disabled{color:#b9c4d3;cursor:default;opacity:1}
@media(prefers-reduced-motion:reduce){.sjr-miw-navigation .sjr-miw-tabs button{transition:none!important}.sjr-miw-tabs{scroll-behavior:auto!important}}

/* SJR_SMART_PROJECT_READINESS_V1 */
.sjr-marketing-project-detail .sjr-readiness-tone {
 background:var(--sjr-r-bg)!important;border-color:var(--sjr-r-border)!important;
 transition:background-color 300ms ease,border-color 300ms ease;
}
.sjr-marketing-project-detail .sjr-readiness-tone.is-ready {
 --sjr-r-bg:#edf7ef;--sjr-r-border:#c7dfce;--sjr-r-notice:#dff0e4;--sjr-r-inner:#f7fcf8;--sjr-r-text:#397653;--sjr-r-line:#d6e6db;
}
.sjr-marketing-project-detail .sjr-readiness-tone.is-pending {
 --sjr-r-bg:#fff7eb;--sjr-r-border:#efd9b9;--sjr-r-notice:#fcefd9;--sjr-r-inner:#fffbf5;--sjr-r-text:#946326;--sjr-r-line:#eddfce;
}
.sjr-marketing-project-detail .sjr-readiness-tone .sjr-detail-cardtitle .sjr-detail-icon {color:var(--sjr-r-text)!important;}
.sjr-marketing-project-detail .sjr-readiness-tone .sjr-v54-notice {background:var(--sjr-r-notice)!important;border-color:var(--sjr-r-border)!important;color:var(--sjr-r-text)!important;}
.sjr-marketing-project-detail .sjr-readiness-tone .sjr-v560-readiness {background:var(--sjr-r-inner)!important;border-color:var(--sjr-r-border)!important;}
.sjr-marketing-project-detail .sjr-readiness-tone .sjr-v560-check,
.sjr-marketing-project-detail .sjr-readiness-tone .sjr-v5511-project-progress,
.sjr-marketing-project-detail .sjr-readiness-tone .sjr-v5511-project-item {border-color:var(--sjr-r-line)!important;}
@media(prefers-reduced-motion:reduce){.sjr-marketing-project-detail .sjr-readiness-tone{transition:none!important;}}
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

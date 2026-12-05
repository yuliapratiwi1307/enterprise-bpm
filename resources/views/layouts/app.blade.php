<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>@yield('title', 'Enterprise BPM')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=ui06">
    {{-- UI-03: route-scoped visual styling for PROD-02 --}}
    @if(request()->routeIs('prod02.*'))
        <link rel="stylesheet" href="{{ asset('css/ui03_prod02.css') }}">
        <link rel="stylesheet" href="{{ asset('css/prod02_header_v1.css?v=notification-close-final') }}?v=1">
    @elseif(request()->routeIs('prod03.briefs.index'))
        <link rel="stylesheet" href="{{ asset('css/prod02_header_v1.css?v=notification-close-final') }}?v=1">
    @endif

<style id="notification-inline-backdrop-final">
/* NOTIFICATION_INLINE_BACKDROP_FINAL */

details.sms-notification[open] {
    position: relative !important;
    z-index: 10000 !important;
}

details.sms-notification[open] + .sms-notification-backdrop {
    display: block !important;
}

.sms-notification-backdrop {
    display: none;
    position: fixed !important;
    inset: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
    background: transparent !important;
    cursor: default !important;
    z-index: 9999 !important;
    pointer-events: auto !important;
}

details.sms-notification[open] .sms-notification__panel {
    position: absolute !important;
    z-index: 10001 !important;
}
</style>


<style id="app-notification-animation-v1">
@keyframes appNotificationEnter {
    from {
        opacity: 0;
        transform: translateY(-9px) scale(.985);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes appNotificationExit {
    from {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
    to {
        opacity: 0;
        transform: translateY(-7px) scale(.985);
    }
}

details.app-notification .app-notification-panel {
    transform-origin: top right;
}

details.app-notification[open] .app-notification-panel {
    animation: appNotificationEnter 220ms cubic-bezier(.2,.75,.3,1) both;
}

details.app-notification[open] .app-notification-panel.is-closing {
    animation: appNotificationExit 180ms ease-in both;
    pointer-events: none;
}

@media (prefers-reduced-motion: reduce) {
    details.app-notification[open] .app-notification-panel {
        animation: none !important;
    }
}
</style>


<!-- ENTERPRISE_BPM_BOOTSTRAP_ICONS_V1 -->
<!-- ENTERPRISE_BPM_BOOTSTRAP_ICONS_REPAIR_V2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style id="enterprise-bootstrap-icons-repair-v2">
.app-bootstrap-icon{display:inline-block!important;font-family:bootstrap-icons!important;font-style:normal!important;font-weight:normal!important;line-height:1!important;vertical-align:-.125em; speak:none}
.nav-icon .app-bootstrap-icon{font-size:1.05rem!important;min-width:1em;min-height:1em}
button .app-bootstrap-icon,a .app-bootstrap-icon{pointer-events:none}
.sjr-history-icon .app-bootstrap-icon{font-size:1.05rem!important}
</style>
<style>/* SJR_EXPLICIT_BOOTSTRAP_ICONS_V4 */
.sjr-explicit-bi{display:inline-flex!important;align-items:center;justify-content:center;font-size:16px!important;line-height:1!important;font-weight:400!important;flex-shrink:0;color:inherit;vertical-align:middle;pointer-events:none}
.app-notification>summary>.sjr-explicit-bi,.sms-header-v1__bell>.sjr-explicit-bi{font-size:19px!important}
</style>
<style>
/* SJR_SMART_BELL_V1 */
@keyframes sjrSmartBellRing {0%,40%,100%{transform:rotate(0)}5%,15%,25%,35%{transform:rotate(15deg)}10%,20%,30%{transform:rotate(-15deg)}}
.topbar .app-notification > summary,
.topbar .logout-form .workspace-logout {
    display:grid;
    place-items:center;
    width:42px;
    height:42px;
    min-height:42px;
    padding:0;
    border:0;
    background:transparent;
    box-shadow:none;
    color:#36577f;
    cursor:pointer;
}
.topbar .app-notification > summary:hover,
.topbar .logout-form .workspace-logout:hover { color:#174d91; }
.topbar .app-notification > summary > .workspace-bell { width:19px; height:19px; }
.topbar .workspace-logout > .sjr-explicit-bi { font-size:19px!important; }
.topbar .app-notification-count { top:0; right:0; }
.app-notification summary.sjr-bell-unread > .workspace-bell,.sms-notification summary.sjr-bell-unread > .bi-bell,
.app-notification summary:has(.app-notification-count) > .workspace-bell,.sms-notification summary:has(.sms-header-v1__count) > .bi-bell{display:inline-block;transform-origin:50% 12%;animation:sjrSmartBellRing 3s ease-in-out infinite;}
@media(prefers-reduced-motion:reduce){.app-notification summary > .workspace-bell,.sms-notification summary > .bi-bell{animation:none!important;}}
</style>
@auth
<script>
(()=>{
 const headers={'Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content||''};
 let revision=null,busy=false,pending=false;
 function paint(d){
  for(const [selector,cls,list,html] of [['.app-notification','app-notification-count','.app-notification-list',d.app],['.sms-notification','sms-header-v1__count','.sms-notification__list',d.sms]]){
   document.querySelectorAll(selector).forEach(el=>{
    const summary=el.querySelector('summary');if(!summary)return;
    summary.classList.toggle('sjr-bell-unread',d.count>0);
    summary.setAttribute('aria-label',`Notifikasi, ${d.count} belum dibaca`);
    let badge=summary.querySelector('.'+cls);
    if(d.count){if(!badge){badge=document.createElement('span');badge.className=cls;summary.append(badge);}badge.textContent=d.count;}else badge?.remove();
    const small=el.querySelector('.app-notification-heading small,.sms-notification__head small');if(small)small.textContent=d.count+' belum dibaca';
    const target=el.querySelector(list);if(target&&target.dataset.bellRevision!==d.revision){target.innerHTML=html;target.dataset.bellRevision=d.revision;}
   });
  }
 }
 async function refresh(){if(busy){pending=true;return;}busy=true;try{const r=await fetch('/sjr/smart-bell/status',{credentials:'same-origin',headers,cache:'no-store'});if(r.ok)paint(await r.json());}catch(e){console.warn('Notification sync unavailable',e);}finally{busy=false;if(pending){pending=false;refresh();}}}
 let last='',generation=0;
 window.sjrSmartBellOpened=async function(scope,job,item,number){
  if(!scope||(!job&&!number)){last='';generation++;return;}
  const key=[scope,job,item,number].join('|');if(key===last)return;last=key;const g=++generation;
  try{const r=await fetch('/sjr/smart-bell/opened',{method:'POST',credentials:'same-origin',headers:{...headers,'Content-Type':'application/json'},body:JSON.stringify({scope,job_id:job||null,item_id:item||null,job_number:number||null})});if(!r.ok)throw Error('HTTP '+r.status);refresh();}catch(e){if(g===generation)last='';console.warn('Notification read sync unavailable',e);}
 };
 function ready(){refresh();const q=new URLSearchParams(location.search);if(q.get('production_job'))window.sjrSmartBellOpened('production',null,null,q.get('production_job'));else if(q.get('procurement_job'))window.sjrSmartBellOpened('procurement',null,null,q.get('procurement_job'));}
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',ready,{once:true});else ready();
 setInterval(()=>{if(!document.hidden)refresh();},15000);document.addEventListener('visibilitychange',()=>{if(!document.hidden)refresh();});
})();
</script>
@endauth
</head>
<body>
<div class="app-shell">
    <aside id="sms-sidebar" class="sidebar" aria-label="Navigasi utama">
        @if(request()->routeIs('dashboard'))<div class="workspace-sidebar-heading">@endif
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><rect x="2" y="2" width="12" height="12" rx="3" fill="currentColor" opacity=".95"/><rect x="18" y="2" width="12" height="12" rx="3" fill="currentColor" opacity=".52"/><rect x="2" y="18" width="12" height="12" rx="3" fill="currentColor" opacity=".52"/><rect x="18" y="18" width="12" height="12" rx="3" fill="currentColor" opacity=".95"/></svg></span>
            <span>
                <span class="brand-name">Enterprise BPM</span>
                <span class="brand-caption">Operations Workspace</span>
            </span>
        </a>
            @if(request()->routeIs('dashboard'))
                <button class="workspace-sidebar-toggle" type="button" data-preserve-svg aria-controls="sms-sidebar" aria-expanded="true"
                    aria-label="Ringkas menu utama" title="Ringkas menu utama">
                    <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg>
                </button>
            </div>
            @endif

        <nav aria-label="Modul">
            <p class="nav-label">MENU UTAMA</p>
            <div class="side-nav">
                <a class="nav-link" href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                    <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg></span>
                    <span>Dashboard</span>
                </a>
                @if(auth()->user()?->roles()->whereIn('code', ['ADMIN_BPM', 'PROCUREMENT'])->exists())
                    <div class="mm05-nav-group">
                        <a class="nav-link mm05-nav-parent @if(request()->is('material-master*')) mm05-nav-parent-active @endif" href="{{ route('mm05.materials.index') }}">
                            <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h18M5 7V4h14v3M5 7v13h14V7M9 11h6M9 15h6"/></svg></span>
                            <span>Master Material</span>
                        </a>
                        <div class="mm05-subnav" role="group" aria-label="Menu Master Material">
                            <a class="nav-link mm05-subnav-link" href="{{ route('mm05.materials.index') }}"@if(request()->is('material-master') || request()->is('material-master/materials*') || request()->is('material-master/variants*')) aria-current="page"@endif>
                                <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="m4.5 7.8 7.5 4.3 7.5-4.3M12 12v9"/></svg></span>
                                <span>Material</span>
                            </a>
                            <a class="nav-link mm05-subnav-link" href="{{ route('mm05.categories.index') }}"@if(request()->is('material-master/categories*')) aria-current="page"@endif>
                                <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h7l2 2h9v10H3z"/><path d="M3 8V5a1 1 0 0 1 1-1h6l2 2"/></svg></span>
                                <span>Kategori</span>
                            </a>
                            <a class="nav-link mm05-subnav-link" href="{{ route('mm05.templates.index') }}"@if(request()->is('material-master/specification-templates*')) aria-current="page"@endif>
                                <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6.5h16M4 12h10M4 17.5h16"/><path d="M18 12h2v5.5h-2z"/></svg></span>
                                <span>Template</span>
                            </a>
                            <a class="nav-link mm05-subnav-link" href="{{ route('mm05.units.index') }}"@if(request()->is('material-master/units*')) aria-current="page"@endif>
                                <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h18v10H3z"/><path d="M7 7v4M11 7v3M15 7v4M19 7v3"/></svg></span>
                                <span>Satuan</span>
                            </a>
                            <a class="nav-link mm05-subnav-link" href="{{ route('mm05.suppliers.index') }}"@if(request()->is('material-master/suppliers*')) aria-current="page"@endif>
                                <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21V8l9-5 9 5v13H3Z"/><path d="M8 21v-6h8v6M8 10h.01M12 10h.01M16 10h.01"/></svg></span>
                                <span>Supplier</span>
                            </a>
                            <a class="nav-link mm05-subnav-link" href="{{ route('mm05.prices.index') }}"@if(request()->is('material-master/material-prices*') || request()->is('material-master/supplier-quotes*')) aria-current="page"@endif>
                                <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13 12 21 3 12V4h8l9 9Z"/><circle cx="7.5" cy="8.5" r="1"/></svg></span>
                                <span>Harga Material</span>
                            </a>
                        </div>
                    </div>
                @endif
                @if(auth()->user()?->roles()->where('code','PROCUREMENT')->exists())
                    <a class="nav-link" href="{{ route('dashboard',['workspace'=>'procurement']) }}" @if(request()->query('workspace')==='procurement') aria-current="page" @endif><span class="nav-icon" aria-hidden="true"><i class="bi bi-briefcase"></i></span><span>Job Workspace</span></a>
                @endif
                {{-- SJR_UNIFIED_PRODUCTION_V3 --}}
                @if(auth()->user()?->roles()->whereIn('code', \App\Http\Controllers\SjrMultiItemHandoffController::PRODUCTION_ROLES)->exists())
                    <a class="nav-link" href="{{ route('dashboard', ['workspace' => 'production']) }}" @if(request()->routeIs('dashboard') && (request()->query('workspace') === 'production' || request()->has('production_job') || !auth()->user()->roles()->whereIn('code', ['MARKETING','DESIGNER'])->exists())) aria-current="page" @endif>
                        <span class="nav-icon" aria-hidden="true"><i class="bi bi-briefcase sjr-explicit-bi" aria-hidden="true"></i></span>
                        <span>{{ auth()->user()->roles()->whereIn('code', ['MARKETING','DESIGNER'])->exists() ? 'Job Workspace Produksi' : 'Job Workspace' }}</span>
                    </a>
                @endif
                @if ($canAccessProd03Briefs ?? false)
                    <a class="nav-link" href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                        <span class="nav-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="7" width="18" height="13" rx="2"/>
                                <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18M10 12v2h4v-2"/>
                            </svg>
                        </span>
                        <span>Job Workspace</span>
                    </a>
                @endif

                @if ($canAccessProd03TaskPool ?? false)
                    <a class="nav-link" href="{{ route('prod03.task-pool.index') }}" @if(request()->routeIs('prod03.task-pool.*') || (request()->routeIs('prod03.design-requests.*') && ($canAccessProd03TaskPool ?? false))) aria-current="page" @endif>
                        <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m3 17 12-12 4 4L7 21H3zM13 7l4 4M15 19h6"/></svg></span>
                        <span>Task Pool Desain</span>
                    </a>
                @endif
            </div>
        </nav>

        <div class="sidebar-note">
            <span class="workspace-indicator" aria-hidden="true"></span>
            <div><strong>Workspace aktif</strong><span>Enterprise BPM · Production</span></div>
        </div>
    </aside>
    @if(request()->routeIs('dashboard'))
        <script>
            (() => {
                const sidebar = document.getElementById('sms-sidebar');
                const button = sidebar.querySelector('.workspace-sidebar-toggle');
                for (const link of sidebar.querySelectorAll('.brand, .nav-link')) {
                    const label = link.classList.contains('brand') ? 'Enterprise BPM' : link.textContent.trim();
                    if (label) {
                        link.setAttribute('aria-label', label);
                        link.title = label;
                    }
                }
                button.addEventListener('click', () => {
                    const collapsed = sidebar.closest('.app-shell').classList.toggle('workspace-sidebar-collapsed');
                    const label = collapsed ? 'Perluas menu utama' : 'Ringkas menu utama';
                    button.setAttribute('aria-expanded', String(!collapsed));
                    button.setAttribute('aria-label', label);
                    button.title = label;
                });
            })();
        </script>
    @endif

    <div class="workspace">
            {{-- SMS_PROD02_HEADER_V1: isolated PROD-02 two-tier header --}}
            @if(request()->routeIs('prod02.*') || request()->routeIs('prod03.briefs.index'))
            <header class="sms-header-v1" aria-label="Header {{ request()->routeIs('prod03.briefs.index') ? 'Brief Marketing' : 'Permintaan Klien' }}">
                <div class="sms-header-v1__top">
                    <button class="sms-header-v1__menu" type="button" aria-label="Tampilkan atau sembunyikan menu utama" aria-expanded="true" aria-controls="sms-sidebar" onclick="(function(btn){var sidebar=document.getElementById('sms-sidebar'); if(!sidebar)return; var hidden=sidebar.classList.toggle('sms-sidebar-collapsed'); sidebar.closest('.app-shell').classList.toggle('sms-app-expanded',hidden); btn.setAttribute('aria-expanded',String(!hidden));})(this)">
                        <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                    </button>
                    <a class="sms-header-v1__directory" href="{{ request()->routeIs('prod03.briefs.index') ? route('prod03.briefs.index') : route('prod02.index') }}" title="Buka daftar {{ request()->routeIs('prod03.briefs.index') ? 'Brief Marketing' : 'permintaan klien' }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m16 16 5 5"/></svg>
                        <span>{{ request()->routeIs('prod03.briefs.index') ? 'Buka daftar Brief Marketing' : 'Buka daftar permintaan klien' }}</span>
                    </a>
                    <div class="sms-header-v1__right">
                        
@if (auth()->check())
<details class="sms-notification">
    <summary class="sms-header-v1__bell"
        aria-label="Notifikasi"
        title="Notifikasi">
        <i class="bi bi-bell sjr-explicit-bi" aria-hidden="true"></i>
        @if(($prod03UnreadNotificationCount ?? 0) > 0)
            <span class="sms-header-v1__count">
                {{ $prod03UnreadNotificationCount }}
            </span>
        @endif
    </summary>

    <div class="sms-notification__panel">
        <div class="sms-notification__head">
            <div>
                <strong>Notifications</strong>
                <small>
                    {{ (int) ($prod03UnreadNotificationCount ?? 0) }}
                    belum dibaca
                </small>
            </div>
            <span class="sms-notification__bell-icon">♧</span>
        </div>

        <div class="sms-notification__list">
@include('sjr.partials.smart-bell-sms')

        </div>

        
    </div>
</details>
<button
    type="button"
    class="sms-notification-backdrop"
    aria-label="Tutup panel notifikasi"
    onclick="this.previousElementSibling.open = false;">
</button>
@endif

                        <details class="sms-header-v1__account">
                            <summary>
                                <span class="sms-header-v1__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                                <span class="sms-header-v1__identity"><strong>{{ auth()->user()->name }}</strong><small>@if($canAccessProd03TaskPool ?? false)Designer @elseif($canAccessProd03Briefs ?? false)Marketing @elseif($canAccessProd04 ?? false)Produksi @else Workspace aktif @endif</small></span>
                                <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m6 9 6 6 6-6"/></svg>
                            </summary>
                            <div class="sms-header-v1__account-menu">
                                <span>Akun masuk</span>
                                <strong>{{ auth()->user()->name }}</strong>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit">Keluar</button>
                                </form>
                            </div>
                        </details>
                    </div>
                </div>
                <div class="sms-header-v1__page">
                    <div class="sms-header-v1__heading">
                        <p class="sms-header-v1__crumb"><a href="{{ request()->routeIs('prod03.briefs.index') ? route('prod03.briefs.index') : route('prod02.index') }}">{{ request()->routeIs('prod03.briefs.index') ? 'Brief Marketing' : 'Permintaan Klien' }}</a><span aria-hidden="true">›</span><span>@yield('page-title', 'Permintaan Klien')</span></p>
                        <h1>@yield('page-title', 'Permintaan Klien')</h1>
                        @hasSection('page-description')<p class="sms-header-v1__desc">@yield('page-description')</p>@endif
                    </div>
                    @if (request()->routeIs('prod03.briefs.index'))
                        <a class="sms-header-v1__back" href="{{ route('prod03.briefs.index', ['tab' => 'incoming']) }}"><span aria-hidden="true">→</span> Permintaan Masuk</a>
                    @elseif (request()->is('production/briefs'))
                        <a class="sms-header-v1__back" href="{{ route('prod02.create') }}"><span aria-hidden="true">+</span> Permintaan Baru</a>
                    @else
                        <a class="sms-header-v1__back" href="{{ route('prod02.index') }}"><span aria-hidden="true">←</span> Kembali ke Daftar Permintaan</a>
                    @endif
                </div>
            </header>
            @else
        <header class="topbar @if(request()->routeIs('dashboard')) workspace-dashboard-header @endif">
            <div class="topbar-title">
                <p class="eyebrow"><span class="crumb-root">Enterprise BPM</span><span class="crumb-separator" aria-hidden="true">/</span>@yield('eyebrow', 'Workspace')</p>
                <h1 class="page-title">@yield('page-title', 'Workspace')</h1>
                @hasSection('page-description')
                    <p class="page-description">@yield('page-description')</p>
                @endif
            </div>

            {{-- APP_DASHBOARD_NOTIFICATION_V1 --}}
            @if (auth()->check())
                <details class="app-notification">
                    <summary aria-label="Notifikasi, {{ (int) ($prod03UnreadNotificationCount ?? 0) }} belum dibaca"
                             title="Notifikasi">
                        <svg class="workspace-bell" viewBox="0 0 24 24" aria-hidden="true" data-preserve-svg
                            fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21a2 2 0 0 0 4 0"/>
                        </svg>
                        @if(($prod03UnreadNotificationCount ?? 0) > 0)
                            <span class="app-notification-count">
                                {{ $prod03UnreadNotificationCount }}
                            </span>
                        @endif
                    </summary>

                    <div class="app-notification-panel">
                        <div class="app-notification-heading">
                            <div>
                                <strong>Notifikasi</strong>
                                <small>{{ (int) ($prod03UnreadNotificationCount ?? 0) }} belum dibaca</small>
                            </div>
                            <span>♧</span>
                        </div>

                        <div class="app-notification-list">
@include('sjr.partials.smart-bell-app')

                        </div>

                        
                    </div>
                </details>
            @endif

            <div class="user-menu" aria-label="Informasi pengguna">
                <span class="user-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="user-meta">
                    <span class="user-name">{{ auth()->user()->name }}</span>
                    <span class="user-role">@if($canAccessProd03TaskPool ?? false)Designer @elseif($canAccessProd03Briefs ?? false)Marketing @elseif($canAccessProd04 ?? false)Produksi @else Workspace aktif @endif</span>
                </span>
                <form class="logout-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="workspace-logout" type="submit" aria-label="Logout" title="Logout">
                        <i class="bi bi-door-closed-fill sjr-explicit-bi" aria-hidden="true"></i>
                    </button>
                </form>
            </div>
        </header>
            @endif

        <main class="page-content">
            @yield('content')
        </main>
    </div>
</div>














<!-- NOTIFICATION_OUTSIDE_CLICK_FIX_V1 -->
<script>
(function () {
    'use strict';

    function closeNotificationOutside(event) {
        document.querySelectorAll('details.sms-notification[open]')
            .forEach(function (notification) {
                if (!notification.contains(event.target)) {
                    notification.removeAttribute('open');
                }
            });
    }

    document.addEventListener(
        'pointerdown',
        closeNotificationOutside,
        true
    );

    document.addEventListener(
        'click',
        closeNotificationOutside,
        true
    );

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('details.sms-notification[open]')
                .forEach(function (notification) {
                    notification.removeAttribute('open');
                });
        }
    }, true);
})();
</script>



<script id="app-notification-animation-script-v1">
(function () {
    'use strict';

    if (window.__appNotificationAnimationV1) return;
    window.__appNotificationAnimationV1 = true;

    var selector = 'details.app-notification';
    var duration = 190;
    var timers = new WeakMap();

    function closeAnimated(el) {
        if (!el || !el.open || el.dataset.closing === '1') return;

        var panel = el.querySelector('.app-notification-panel');

        if (!panel) {
            el.removeAttribute('open');
            return;
        }

        el.dataset.closing = '1';
        panel.classList.add('is-closing');

        timers.set(el, window.setTimeout(function () {
            el.removeAttribute('open');
            panel.classList.remove('is-closing');
            delete el.dataset.closing;
            timers.delete(el);
        }, duration));
    }

    document.addEventListener('click', function (event) {
        var summary = event.target.closest &&
            event.target.closest(selector + ' > summary');

        if (summary) {
            var el = summary.parentElement;

            if (el.open) {
                event.preventDefault();
                closeAnimated(el);
            }
            return;
        }

        document.querySelectorAll(selector + '[open]').forEach(function (el) {
            if (!el.contains(event.target)) {
                closeAnimated(el);
            }
        });
    }, true);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll(selector + '[open]').forEach(closeAnimated);
        }
    });
})();
</script>



<!-- BPM_NOTIFICATION_AUTO_READ_V1 disabled: notifications must be read through explicit user action. -->

<script id="enterprise-bootstrap-icons-v1">
(function(){
 if(window.__enterpriseBootstrapIconsV1)return;window.__enterpriseBootstrapIconsV1=true;
 const classMap={'icon-tabler-history':'clock-history','icon-tabler-file-type-pdf':'file-earmark-pdf','icon-tabler-file-zip':'file-earmark-zip','icon-tabler-file-text':'file-earmark-text','icon-tabler-table':'file-earmark-spreadsheet','icon-tabler-presentation':'file-earmark-ppt','icon-tabler-photo':'file-earmark-image','icon-tabler-palette':'palette','icon-tabler-layers-intersect':'layers','icon-tabler-file':'file-earmark'};
 const rules=[[/dashboard|beranda|workspace/i,'grid-1x2'],[/material|bahan/i,'box-seam'],[/kategori|category/i,'folder2'],[/template/i,'files'],[/satuan|unit/i,'rulers'],[/supplier|vendor/i,'truck'],[/harga|price|biaya/i,'tag'],[/production|produksi/i,'gear'],[/brief|dokumen/i,'file-earmark-text'],[/job|pekerjaan|task/i,'briefcase'],[/notifikasi|notification|bell/i,'bell'],[/desain|design|preview|gambar|image/i,'image'],[/upload|unggah|lampiran|attachment/i,'cloud-arrow-up'],[/download|unduh/i,'download'],[/hapus|delete|remove/i,'trash3'],[/edit|ubah|revisi/i,'pencil-square'],[/simpan|save|draft/i,'floppy'],[/kirim|send|submit/i,'send'],[/search|cari/i,'search'],[/filter/i,'funnel'],[/history|riwayat|aktivitas/i,'clock-history'],[/user|pengguna|profile|akun/i,'person-circle'],[/logout|keluar/i,'box-arrow-right'],[/calendar|tanggal|deadline/i,'calendar3'],[/check|setuju|approved|selesai/i,'check-circle'],[/warning|peringatan|risiko/i,'exclamation-triangle'],[/lock|akses|security/i,'shield-lock'],[/email|mail/i,'envelope'],[/phone|telepon/i,'telephone'],[/home/i,'house'],[/menu|sidebar/i,'list'],[/plus|tambah|new/i,'plus-circle'],[/close|tutup|cancel/i,'x-circle']];
 function contextText(el){
  let parts=[];let node=el;
  for(let depth=0;node&&depth<6;depth++,node=node.parentElement){
    if(node.textContent)parts.push(node.textContent);
    for(const attr of ['aria-label','title','data-bs-title','data-tooltip','class']){
      const value=node.getAttribute&&node.getAttribute(attr);if(value)parts.push(value);
    }
    if(node.matches&&node.matches('a,button,[role="button"],.nav-link,.dropdown-item'))break;
  }
  return parts.join(' ').toLowerCase().replace(/\s+/g,' ');
}
function choose(svg){
  for(const c of Array.from(svg.classList||[])){if(classMap[c])return classMap[c];}
  const ctx=contextText(svg);
  const semantic=[
    [/dashboard|beranda|home|utama/,'grid-1x2'],[/production|produksi/,'gear-wide-connected'],
    [/task pool|pekerjaan|job workspace|job|tugas/,'briefcase'],[/notifikasi|notification|bell/,'bell'],
    [/brief marketing|brief|dokumen|lampiran/,'file-earmark-text'],[/distribusi|kirim brief/,'send'],
    [/material|bahan/,'box-seam'],[/kategori|category/,'folder2-open'],[/template/,'files'],
    [/satuan|unit/,'rulers'],[/supplier|vendor/,'truck'],[/harga|price|biaya/,'tag'],
    [/desain|design|preview|gambar|image/,'image'],[/upload|unggah|attach|attachment/,'paperclip'],
    [/download|unduh/,'download'],[/hapus|delete|remove/,'trash3'],[/edit|ubah|revisi/,'pencil-square'],
    [/simpan|save|draft/,'floppy'],[/kirim|send|submit/,'send'],[/search|cari/,'search'],
    [/filter/,'funnel'],[/history|riwayat|aktivitas/,'clock-history'],[/user|pengguna|profile|akun/,'person-circle'],
    [/logout|keluar/,'box-arrow-right'],[/calendar|tanggal|deadline/,'calendar3'],
    [/check|setuju|approved|selesai/,'check-circle'],[/warning|peringatan|risiko/,'exclamation-triangle'],
    [/lock|akses|security/,'shield-lock'],[/email|mail/,'envelope'],[/phone|telepon/,'telephone'],
    [/plus|tambah|new|buat/,'plus-circle'],[/close|tutup|cancel/,'x-lg'],[/open|buka|detail/,'box-arrow-up-right'],
    [/setting|pengaturan/,'gear'],[/sort|urutkan/,'sort-down'],[/clock|waktu/,'clock'],
    [/preview/,'eye'],[/approve|approval|setujui/,'check2-circle']
  ];
  for(const [rx,name] of semantic){if(rx.test(ctx))return name;}
  return 'file-earmark';
}
 function convert(root){
  const scope=root&&root.querySelectorAll?root:document;
  scope.querySelectorAll('svg[viewBox="0 0 24 24"]').forEach(svg=>{
    if(svg.closest('.brand-mark,.logo,[data-preserve-svg],.chart,.diagram,.signature,.preview-art'))return;
    if(svg.dataset.biConverted)return;
    if(svg.querySelector('image,linearGradient,radialGradient,filter,mask,foreignObject'))return;
    const i=document.createElement('i');i.className='bi bi-'+choose(svg)+' app-bootstrap-icon';i.setAttribute('aria-hidden','true');
    svg.dataset.biConverted='1';svg.replaceWith(i);
  });
  scope.querySelectorAll('i.app-bootstrap-icon.bi-circle, i.app-bootstrap-icon.bi-question-circle').forEach(icon=>{
    const name=choose(icon);icon.className='bi bi-'+name+' app-bootstrap-icon';
  });
}
 convert(document);new MutationObserver(records=>records.forEach(r=>r.addedNodes.forEach(n=>{if(n.nodeType===1){if(n.matches&&n.matches('svg[viewBox="0 0 24 24"]'))convert(n.parentElement||document);else convert(n);}}))).observe(document.documentElement,{childList:true,subtree:true});
})();
</script>
<style id="enterprise-bootstrap-icons-style-v1">.app-bootstrap-icon{display:inline-block;line-height:1;vertical-align:-.125em;font-size:1em;font-style:normal}.nav-icon .app-bootstrap-icon{font-size:1.05rem}button .app-bootstrap-icon,a .app-bootstrap-icon{pointer-events:none}.sjr-history-icon .app-bootstrap-icon{font-size:1.05rem}.sjr-v556-type .app-bootstrap-icon,.sjr-modern-icon .app-bootstrap-icon{font-size:1.1rem}</style>

<!-- SJR_NOTIFICATION_ROW_CLICK_V1 -->
<style>
.app-notification-item:has(button[name="open_job"]),
.sms-notification__item:has(button[name="open_job"]),
tr:has(button[name="open_job"]) { cursor: pointer; }
</style>
<script>
(() => {
 const selector = '.app-notification-item, .sms-notification__item, tr';
 document.addEventListener('click', event => {
   if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
   const target = event.target;
   if (!(target instanceof Element) || target.closest('a,button,input,select,textarea,label,summary,details.sms-notification__actions,[contenteditable=true]')) return;
   const row = target.closest(selector);
   if (!row) return;
   const button = row.querySelector('button[name="open_job"][value="1"]');
   if (!button || !button.form || button.disabled || row.dataset.sjrOpening === '1') return;
   if (window.getSelection()?.toString()) return;
   event.preventDefault();
   row.dataset.sjrOpening = '1';
   try { button.form.requestSubmit(button); }
   catch (error) { delete row.dataset.sjrOpening; throw error; }
 });
 window.addEventListener('pageshow', () => document.querySelectorAll('[data-sjr-opening]').forEach(row => delete row.dataset.sjrOpening));
})();
</script>
</body>
</html>

{{-- SJR_SINGLE_WORKSPACE_V1 --}}

{{-- ENTERPRISE_LEGACY_CLEANUP_V1 --}}

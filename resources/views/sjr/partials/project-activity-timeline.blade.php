<style>
.sjr-activity-v1{margin-top:12px}/* SJR_TIMELINE_AXIS_V2 */
.sjr-activity-v1 .activity-entry{position:relative;border-left:0;margin-left:8px;padding:0 0 16px 16px;overflow-wrap:anywhere}
.sjr-activity-v1 .activity-entry:last-child{padding-bottom:0}
.sjr-activity-v1 .activity-entry:not(:last-child)::after{content:"";position:absolute;left:0;top:8px;bottom:-8px;width:1px;transform:translateX(-50%);background:#cbdcf2;pointer-events:none;z-index:0}
.sjr-activity-v1 .activity-entry::before{content:"";position:absolute;left:0;top:8px;width:10px;height:10px;box-sizing:border-box;transform:translate(-50%,-50%);border-radius:50%;background:#3479d6;border:1px solid white;box-shadow:0 0 0 1px #cbdcf2;pointer-events:none;z-index:1}
.sjr-activity-v1 b{display:block;font-size:12px;color:#19375c}.sjr-activity-v1 small{display:block;color:#64748b;font-size:11px;margin-top:4px}.sjr-activity-v1 details{margin-top:14px}.sjr-activity-v1 summary{cursor:pointer;color:#245eaa;font-weight:600;font-size:12px}.sjr-activity-v1 details .activity-more{margin-top:14px}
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
</style>
<div class="sjr-activity-v1">
<p class="muted">{{ count($projectActivity) }} aktivitas tercatat</p>
<?php if (!$projectActivity): ?><p class="muted">Belum ada aktivitas tercatat.</p><?php endif; ?>
<div class="sjr-activity-scroll" tabindex="0" aria-label="Riwayat aktivitas">
<?php foreach ($projectActivity as $activity): ?>
<div class="activity-entry"><?php
$key = (string) ($activity['key'] ?? '');
$role = match (true) {
$key === 'project', $key === 'handoff', str_starts_with($key, 'clarification-revision:'), str_starts_with($key, 'brief:'), str_starts_with($key, 'review:') => 'Marketing',
str_starts_with($key, 'design:') => 'Designer',
str_starts_with($key, 'production-review:'), str_starts_with($key, 'draft:'), $key === 'finalization' => 'Asst. Manager Produksi',
str_starts_with($key, 'procurement:') => 'Procurement',
default => 'Pengguna',
}; ?>
<span class="sjr-activity-role" data-role="{{ $role }}">{{ $role }}</span><b>{{ $activity['title'] }}</b><?php if ($activity['detail']!==''): ?><small>{{ $activity['detail'] }}</small><?php endif; ?><small>{{ $activity['actor'] }}</small><small><i class="bi bi-clock" aria-hidden="true"></i> {{ $activity['time'] }}</small></div>
<?php endforeach; ?>
</div>
</div>

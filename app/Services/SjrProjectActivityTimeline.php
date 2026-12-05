<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;

/** Read-only projection of persisted SJR events. Call only after project authorization. */
final class SjrProjectActivityTimeline
{
    public static function forAuthorizedHandoff(int $handoffId): array
    {
        $h = DB::table('sjr_multi_item_handoffs as h')->join('sjr_jobs as j','j.id','=','h.sjr_job_id')
            ->where('h.id',$handoffId)->select('h.*','j.marketing_user_id','j.created_at as project_created_at')->first();
        if (!$h) return [];
        $events = [];
        $add = static function(string $key, string $title, $date, $actor, string $detail = '') use (&$events): void {
            $events[$key] = ['key'=>$key,'title'=>$title,'at'=>$date ? Carbon::parse($date,config('app.timezone','UTC'))->utc()->toIso8601String():null,'actor_id'=>$actor,'detail'=>$detail];
        };
        $add('project','Project dibuat oleh Marketing',$h->project_created_at,$h->marketing_user_id);
        $items = DB::table('sjr_job_items')->where('sjr_job_id',$h->sjr_job_id)->get()->keyBy('id');
        $label = static fn($id) => isset($items[$id]) ? 'Item '.$items[$id]->item_index.' - '.$items[$id]->item_name : 'Item';
        foreach ($items as $i) {
            if ($i->requires_designer && trim((string)$i->designer_brief)!=='')
                $add('brief:'.$i->id,'Brief Designer tersedia',$i->created_at,$h->marketing_user_id,$label($i->id));
        }
        $submissions = DB::table('sjr_item_design_submissions')->whereIn('sjr_job_item_id',$items->keys())->whereNotNull('submitted_at')->get()->keyBy('id');
        foreach ($submissions as $s) $add('design:'.$s->id,'Desain Versi '.$s->version.' dikirim',$s->submitted_at,$s->designer_user_id,$label($s->sjr_job_item_id));
        foreach (DB::table('sjr_item_design_reviews')->whereIn('sjr_job_item_id',$items->keys())->whereIn('submission_id',$submissions->keys())->get() as $r) {
            $s=$submissions[$r->submission_id];
            if ((int)$s->sjr_job_item_id !== (int)$r->sjr_job_item_id) continue;
            $decision=match($r->decision){'APPROVED'=>'disetujui Marketing','REVISION_REQUESTED'=>'diminta revisi',default=>null};
            if ($decision) $add('review:'.$r->id,'Desain Versi '.$s->version.' '.$decision,$r->created_at,$r->reviewer_user_id,$label($r->sjr_job_item_id));
        }
        $add('handoff','Project pertama kali dikirim ke Produksi',$h->created_at,$h->sent_by);
        foreach (DB::table('sjr_multi_item_brief_review_events')->where('handoff_id',$handoffId)->get() as $r) {
            $title=match($r->decision){'CLEAR'=>'Brief Cukup Jelas','CLARIFICATION'=>'Minta Klarifikasi',default=>null};
            if ($title) $add('production-review:'.$r->id,$title,$r->reviewed_at,$r->reviewed_by);
        }
        if (\Illuminate\Support\Facades\Schema::hasTable('sjr_clarification_revisions')) foreach (DB::table('sjr_clarification_revisions')->where('handoff_id',$handoffId)->get() as $r)
            $add('clarification-revision:'.$r->id,'Klarifikasi revisi '.$r->revision.' dikirim ulang',$r->created_at,$r->sent_by,$r->answer);
        foreach (DB::table('sjr_multi_item_technical_drafts')->where('handoff_id',$handoffId)->whereIn('sjr_job_item_id',$items->keys())->get() as $d)
            $add('draft:'.$d->sjr_job_item_id,'Draft Persiapan Teknis terakhir disimpan',$d->saved_at,$d->saved_by,$label($d->sjr_job_item_id));
        $f=DB::table('sjr_multi_item_technical_finalizations')->where('handoff_id',$handoffId)->first();
        if ($f) {
            $title = in_array($f->state, ['PENDING_PROCUREMENT', 'PRODUCTION_REVIEW', 'HPP_SENT_TO_MARKETING'], true)
                ? 'Project dikirim ke Procurement' : 'Persiapan Teknis difinalisasi';
            $add('finalization', $title, $f->finalized_at, $f->finalized_by);
            if (Schema::hasTable('sjr_final_costs')) {
                $finalCost = DB::table('sjr_final_costs')->where('finalization_id', $f->id)->first();
                if ($finalCost) {
                    $add('production-review:hpp', 'HPP final disetujui dan dikirim ke Marketing', $finalCost->approved_at, $finalCost->approved_by);
                }
            }
            $snapshot = collect(json_decode($f->technical_snapshot_json ?? '[]', true) ?: [])->keyBy('item_id');
            $materialRows = [];
            foreach ($snapshot as $item) {
                foreach ($item['materials'] ?? [] as $material) {
                    $materialRows[] = [$item['item_id'], $material];
                }
            }
            $materialDetail = static function (int $row) use ($materialRows, $label): string {
                [$id, $material] = $materialRows[$row - 1] ?? [null, []];
                return $label($id).' · '.($material['name'] ?? 'Material');
            };

            if (Schema::hasTable('sjr_procurement_material_verifications')) {
                foreach (DB::table('sjr_procurement_material_verifications')->where('finalization_id', $f->id)->get() as $verification) {
                    $title = $verification->availability === 'unavailable'
                        ? 'Material ditandai tidak tersedia' : 'Verifikasi material terakhir disimpan';
                    $add('procurement:material:'.$verification->id, $title, $verification->updated_at, $verification->verified_by, $materialDetail($verification->row_number));
                }
            }
            if (Schema::hasTable('sjr_alternative_material_proposals')) {
                foreach (DB::table('sjr_alternative_material_proposals')->where('finalization_id', $f->id)->get() as $proposal) {
                    $material = $materialRows[$proposal->row_number - 1][1] ?? [];
                    $title = ($material['source_type'] ?? null) === 'new_material_request'
                        ? 'Penawaran material baru disimpan' : 'Usulan material alternatif disimpan';
                    $add('procurement:proposal:'.$proposal->id, $title, $proposal->proposed_at, $proposal->proposed_by, $materialDetail($proposal->row_number));
                }
            }
            if (Schema::hasTable('sjr_procurement_process_verifications')) {
                foreach (DB::table('sjr_procurement_process_verifications')->where('finalization_id', $f->id)->get() as $verification) {
                    $process = $snapshot->get($verification->item_id)['processes'][$verification->process_index] ?? [];
                    $detail = $label($verification->item_id).' · '.($process['name'] ?? 'Proses / Jasa');
                    $add('procurement:process:'.$verification->id, 'Konfirmasi tarif Proses / Jasa disimpan', $verification->created_at, $verification->verified_by, $detail);
                }
            }
            if (Schema::hasTable(SjrProcurementItemReview::TABLE)) {
                foreach (DB::table(SjrProcurementItemReview::TABLE)->where('finalization_id', $f->id)->get() as $submission) {
                    $add('procurement:sent:'.$submission->id, 'Hasil verifikasi dikirim ke Production', $submission->sent_at, $submission->sent_by, $label($submission->item_id));
                }
            }
        }
        $actors=DB::table('users')->whereIn('id',array_values(array_unique(array_filter(array_column($events,'actor_id')))))->pluck('name','id');
        foreach ($events as &$e) {
            $e['actor']=$actors[$e['actor_id']]??'Pengguna tidak tersedia';
            $e['time']=$e['at']?Carbon::parse($e['at'])->timezone('Asia/Jakarta')->format('d/m/Y H:i').' WIB':'Waktu tidak tersedia';
        }
        unset($e);
        // Stable ordering, including events sharing a timestamp.
        $events=array_reverse(array_values($events));
        usort($events,static fn($a,$b)=>strcmp($b['at']??'', $a['at']??''));
        return $events;
    }
}

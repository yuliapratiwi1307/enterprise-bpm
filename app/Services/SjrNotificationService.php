<?php
namespace App\Services;

use App\Models\User;
use App\Notifications\ProductionWorkflowNotification;
use Illuminate\Support\Facades\DB;

/** SJR notifications use the existing database inbox; writes share the business transaction. */
final class SjrNotificationService
{
    public const PRODUCTION = ['PRODUCTION','PRODUCTION_ADMIN','PRODUCTION_MANAGER','ADMIN_PRODUKSI','MANAGER_PRODUKSI','ASST_MANAGER_PRODUKSI','ASSISTANT_MANAGER_PRODUKSI','PRODUKSI'];

    public static function emit(string $event, string $message, string $key, int|string $jobRef, string $audience, ?int $item = null, ?int $recipient = null): void
    {
        $job = DB::table('sjr_jobs')->where(is_int($jobRef) ? 'id' : 'job_number', $jobRef)->first();
        if (!$job) return;
        $query = User::query();
        $roles = match ($audience) {
            'production' => self::PRODUCTION,
            'designer' => ['DESIGNER'],
            'procurement' => ['PROCUREMENT'],
            default => ['MARKETING'],
        };
        $query->whereHas('roles', fn($q) => $q->whereIn('code', $roles));
        if ($audience === 'marketing') $query->whereKey($job->marketing_user_id);
        if ($recipient !== null) $query->whereKey($recipient);
        $multi = in_array($job->status, ['MULTI_ITEM_PENDING','MULTI_ITEM_SENT'], true) || DB::table('sjr_multi_item_handoffs')->where('sjr_job_id',$job->id)->exists();
        $destination = $audience === 'procurement' ? 'procurement' : ($audience === 'production' ? ($multi ? 'multi' : 'technical') : 'workspace');
        foreach ($query->get() as $user) {
            // Deterministic primary key: retries and scheduler overlap cannot duplicate an event.
            $hash = hash('sha256', 'sjr|'.$job->id.'|'.$event.'|'.$key.'|'.$user->id.'|'.$audience);
            $uuid = substr($hash,0,8).'-'.substr($hash,8,4).'-5'.substr($hash,13,3).'-a'.substr($hash,17,3).'-'.substr($hash,20,12);
            $details = ['module'=>'SJR','job_id'=>$job->id,'job_number'=>$job->job_number,'item_id'=>$item,'destination'=>$destination,'audience'=>$audience];
            $notification = new ProductionWorkflowNotification('SJR_'.$event, $job->job_number.' · '.$message, $details);
            DB::table('notifications')->insertOrIgnore([
                'id'=>$uuid,'type'=>ProductionWorkflowNotification::class,'notifiable_type'=>$user->getMorphClass(),
                'notifiable_id'=>$user->id,'data'=>json_encode($notification->toDatabase($user), JSON_THROW_ON_ERROR),
                'read_at'=>null,'created_at'=>now(),'updated_at'=>now(),
            ]);
        }
    }

    public static function item(string $event, string $message, string $key, int $item, string $audience, ?int $recipient = null): void
    {
        $job = DB::table('sjr_job_items')->where('id',$item)->value('sjr_job_id');
        if ($job) self::emit($event,$message,$item.'-'.$key,(int)$job,$audience,$item,$recipient);
    }
}

<?php
namespace App\Console\Commands;

use App\Services\SjrNotificationService as Notify;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SendSjrDeadlineReminders extends Command
{
    protected $signature = 'sjr:send-deadline-reminders';
    protected $description = 'Notify active SJR design deadlines once per deadline and event';

    public function handle(): int
    {
        if (!\App\Services\OperationalDatabaseGuard::allows()) {
            $this->error('Koneksi database SJR tidak diizinkan.');
            return self::FAILURE;
        }
        if (!Schema::hasTable('sjr_job_items') || !Schema::hasTable('notifications')) return self::SUCCESS;
        $today = today()->toDateString();
        $tomorrow = today()->addDay()->toDateString();
        $send = function ($row, $item = null) use ($today) {
            $date = substr((string)$row->designer_deadline,0,10);
            $event = $date < $today ? 'DESIGN_OVERDUE' : 'DESIGN_DEADLINE';
            $message = ($event === 'DESIGN_OVERDUE' ? 'Deadline desain terlewati: ' : 'Deadline desain mendekat: ').$date;
            foreach (['designer','marketing'] as $audience) {
                Notify::emit($event,$message,($item ?? 'job').'-'.$date,(int)$row->job_id,$audience,$item);
            }
        };
        DB::table('sjr_job_items as i')->join('sjr_jobs as j','j.id','=','i.sjr_job_id')
            ->where('j.status','MULTI_ITEM_PENDING')->where('i.requires_designer',true)
            ->whereIn('i.design_state',['PENDING','DRAFT','REVISION_REQUESTED'])
            ->whereNotNull('i.designer_deadline')->whereDate('i.designer_deadline','<=',$tomorrow)
            ->select('i.id','i.designer_deadline','j.id as job_id')->orderBy('i.id')->chunk(100,function($rows) use($send){foreach($rows as $row) $send($row,(int)$row->id);});
        DB::table('sjr_jobs')->whereIn('status',['AWAITING_DESIGNER','DESIGN_IN_PROGRESS','DESIGN_REVISION'])
            ->whereNotNull('designer_deadline')->whereDate('designer_deadline','<=',$tomorrow)
            ->select('id as job_id','designer_deadline')->orderBy('id')->chunk(100,function($rows) use($send){foreach($rows as $row) $send($row);});
        return self::SUCCESS;
    }
}

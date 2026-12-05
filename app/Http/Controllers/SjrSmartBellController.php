<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\SjrNotificationService;
final class SjrSmartBellController extends Controller {
 public function status(Request $request) {
  $user=$request->user();
  $rows=$user->notifications()->latest()->get();
  return response()->json(['count'=>$rows->whereNull('read_at')->count(),
   'revision'=>hash('sha256',$rows->map(fn($n)=>$n->id.':'.($n->read_at?->toISOString()??''))->implode('|')),
   'app'=>view('sjr.partials.smart-bell-app',['prod03RecentNotifications'=>$rows])->render(),
   'sms'=>view('sjr.partials.smart-bell-sms',['prod03RecentNotifications'=>$rows])->render()])->header('Cache-Control','private, no-store');
 }
 public function opened(Request $request) {
  abort_unless(\App\Services\OperationalDatabaseGuard::allows(),403);
  $d=$request->validate(['scope'=>'required|in:marketing,designer,production,procurement','job_id'=>'nullable|integer|min:1','job_number'=>'nullable|string|max:100','item_id'=>'nullable|integer|min:1']);
  $scope=$d['scope']; $user=$request->user();
  $roles=match($scope){'marketing'=>['MARKETING'],'designer'=>['DESIGNER'],'production'=>SjrNotificationService::PRODUCTION,'procurement'=>['PROCUREMENT']};
  abort_unless($user->roles()->whereIn('code',$roles)->exists(),403);
  $job=DB::table('sjr_jobs')->where(isset($d['job_id'])?'id':'job_number',$d['job_id']??$d['job_number']??'')->first();
  abort_unless($job,404); $item=$d['item_id']??null;
  if($scope==='marketing') abort_unless((int)$job->marketing_user_id===(int)$user->id,403);
  if($item) abort_unless(DB::table('sjr_job_items')->where('sjr_job_id',$job->id)->where('id',$item)->exists(),404);
  if($scope==='designer') abort_unless($item && $job->status==='MULTI_ITEM_PENDING' && DB::table('sjr_job_items')->where('sjr_job_id',$job->id)->where('id',$item)->where('requires_designer',true)->exists(),403);
  if(in_array($scope,['production','procurement'],true)) {
   $handoff=DB::table('sjr_multi_item_handoffs')->where('sjr_job_id',$job->id)->first();
   abort_unless($handoff,404);
   if($scope==='procurement') abort_unless(DB::table('sjr_multi_item_technical_finalizations')->where('handoff_id',$handoff->id)->where('state','PENDING_PROCUREMENT')->exists(),403);
  }
  $ids=$user->unreadNotifications()->get()->filter(function($n)use($job,$scope,$item){
   $x=$n->data['details']??[];
   if(($x['module']??null)!=='SJR'||($x['audience']??null)!==$scope||(int)($x['job_id']??0)!==(int)$job->id)return false;
   return !$item || (isset($x['item_id']) && (int)$x['item_id']===(int)$item);
  })->pluck('id');
  if($ids->isNotEmpty())$user->unreadNotifications()->whereIn('id',$ids)->update(['read_at'=>now(),'updated_at'=>now()]);
  return response()->json(['ok'=>true]);
 }
}

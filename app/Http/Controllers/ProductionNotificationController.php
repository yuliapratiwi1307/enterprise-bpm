<?php

namespace App\Http\Controllers;

use App\Services\BpmRoleAuthorization;
use Illuminate\Http\Request;

class ProductionNotificationController extends Controller
{
    public function markRead(Request $request, string $notification, BpmRoleAuthorization $roles)
    {
        $record = $request->user()->notifications()->whereKey($notification)->firstOrFail();
        $record->markAsRead();
        // SJR_SINGLE_WORKSPACE_V1: reading is independent from opening.
        if (!$request->boolean('open_job')) {
            return back()->with('message', 'Notifikasi ditandai telah dibaca.');
        }
        $details = $record->data['details'] ?? [];
        if (($details['module'] ?? null) === 'SJR') {
            $destination = $details['destination'] ?? '';
            $job = $details['job_number'] ?? '';
            if (($record->data['event'] ?? null) === 'SJR_HPP_SENT_TO_MARKETING' && $job) {
                return redirect()->route('sjr.marketing.hpp.show', ['jobNumber' => $job]);
            }
            if ($destination === 'procurement') return redirect()->route('dashboard',['workspace'=>'procurement','procurement_job'=>$job]);
            if ($destination === 'multi') return redirect()->route('sjr.production.multi.show', $job);
            if ($destination === 'technical') return redirect()->route('sjr.production.technical.show', $job);
            if ($destination === 'workspace') return redirect()->route('dashboard', array_filter(['job_id'=>$details['job_id'] ?? null, 'item_id'=>$details['item_id'] ?? null]));
        }
        $designRequestId = $record->data['details']['design_request_id'] ?? null;

        return $designRequestId
            ? redirect()->route('prod03.design-requests.show', $designRequestId)
            : back()->with('message', 'Notifikasi ditandai telah dibaca.');
    }

    public function markAllRead(Request $request)
    {
        $request->user()->unreadNotifications()->update(['read_at'=>now()]);
        return back()->with('message', 'Semua notifikasi ditandai dibaca.');
    }
}

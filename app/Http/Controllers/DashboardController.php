<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        // Procurement-only users land in their authorized workspace.
        // Preserve existing routing for users with multiple roles.
        $roles = $request->user()->roles()->pluck('code')->unique()->values()->all();
        if ($request->query('workspace') === 'procurement' || $request->has('procurement_job')) {
            return app(SjrProcurementHandoverController::class)->index($request);
        }
        if ($roles === ['PROCUREMENT']) {
            return redirect()->route('mm05.workspace');
        }

        // Production users use the authorized multi-item handoff inbox.
        // Preserve Marketing and Designer routing for multi-role accounts.
        // SJR_UNIFIED_PRODUCTION_V3: same dashboard, authorized production data.
        $productionRoles = SjrMultiItemHandoffController::PRODUCTION_ROLES;
        $hasProductionRole = (bool) array_intersect($roles, $productionRoles);
        $productionSelected = $request->query('workspace') === 'production' || $request->has('production_job');
        if ($productionSelected) {
            abort_unless($hasProductionRole, 403);
        }
        if ($hasProductionRole && ($productionSelected || !array_intersect($roles, ['MARKETING', 'DESIGNER']))) {
            $handoff = app(SjrMultiItemHandoffController::class);
            if ($request->has('production_job')) {
                $number = $request->query('production_job');
                abort_unless(is_string($number) && $number !== '' && strlen($number) <= 100, 404);
                return $handoff->show($request, $number);
            }
            return $handoff->inbox($request);
        }

        $canAccessProduction = DB::table('bpm_role_user as ru')
            ->join('bpm_roles as r', 'r.id', '=', 'ru.bpm_role_id')
            ->where('ru.user_id', $request->user()->id)
            ->where('r.code', 'MARKETING')
            ->exists();

        return view('dashboard', compact('canAccessProduction'));
    }
}

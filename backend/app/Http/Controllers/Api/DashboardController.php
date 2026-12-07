<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Acquisition;
use App\Models\Institution;
use App\Models\ProductTarget;
use App\Models\Satker;
use App\Models\Vendor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $periode = $request->query('periode', '2026-11');

        $satkers = Satker::with('institution')->get();
        $totalPersonel = $satkers->sum('jumlah_personel');
        $existingPayroll = $satkers->where('giv_available', true)->sum('existing_payroll');
        $potensiPayrollBaru = max(0, $totalPersonel - $existingPayroll);

        $satkerDpk = (float) $satkers->sum('estimasi_dpk_miliar');
        $vendorDpk = (float) Vendor::sum('estimasi_dpk_miliar');
        $totalPotensiDpk = round($satkerDpk + $vendorDpk, 1);

        $totalLeads = Acquisition::count();
        $convertedLeads = Acquisition::where('status', 'Converted')->count();
        $conversionRate = $totalLeads > 0 ? round(($convertedLeads / $totalLeads) * 100, 1) : 0;

        $productTargets = ProductTarget::with('product')
            ->where('periode', $periode)
            ->get()
            ->map(function ($pt) {
                $pct = $pt->target_value > 0
                    ? round(($pt->actual_value / $pt->target_value) * 100, 1)
                    : 0;
                return [
                    'code' => $pt->product->code,
                    'name' => $pt->product->name,
                    'unit_type' => $pt->product->unit_type,
                    'target' => (float) $pt->target_value,
                    'actual' => (float) $pt->actual_value,
                    'achievement_pct' => $pct,
                ];
            });

        $institutions = Institution::with('satkers')->get()->map(function ($inst) {
            $s = $inst->satkers;
            $pers = $s->sum('jumlah_personel');
            $exist = $s->where('giv_available', true)->sum('existing_payroll');
            $pen = $pers > 0 ? round(($exist / $pers) * 100, 1) : 0;
            return [
                'id' => $inst->id,
                'code' => $inst->code,
                'name' => $inst->name,
                'strategy_focus' => $inst->strategy_focus,
                'total_satker' => $s->count(),
                'total_personel' => $pers,
                'existing_payroll' => $exist,
                'penetrasi_pct' => $pen,
                'potensi_payroll_baru' => max(0, $pers - $exist),
                'potensi_dpk_miliar' => round((float) $s->sum('estimasi_dpk_miliar'), 1),
            ];
        });

        $priorities = Acquisition::with('picMandiri')
            ->where('status', '!=', 'Converted')
            ->orderByRaw("FIELD(prioritas, 'High', 'Medium', 'Low')")
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        return response()->json([
            'is_simulation' => true,
            'kpis' => [
                'estimasi_melesat_pct' => 78.4,
                'potensi_payroll_baru' => $potensiPayrollBaru,
                'total_potensi_dpk_miliar' => $totalPotensiDpk,
                'realisasi_akuisisi' => $convertedLeads,
                'total_leads' => $totalLeads,
                'conversion_rate_pct' => $conversionRate,
            ],
            'product_performance' => $productTargets,
            'institutions' => $institutions,
            'priorities' => $priorities,
        ]);
    }
}

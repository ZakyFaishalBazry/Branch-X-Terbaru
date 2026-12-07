<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Satker;
use Illuminate\Http\Request;

class BusinessLogicService
{
    /**
     * Hitung penetrasi payroll secara aman (mencegah division by zero & GIV unavailable).
     */
    public static function calculatePayrollPenetration(?int $existing, int $totalPersonnel, bool $givAvailable = true): ?float
    {
        if (!$givAvailable || $existing === null || $totalPersonnel <= 0) {
            return null;
        }
        return round(($existing / $totalPersonnel) * 100, 1);
    }

    /**
     * Hitung skor prioritas peluang (bukan kelayakan kredit resmi).
     */
    public static function calculateOpportunityScore(Satker $satker): int
    {
        $gap = $satker->gap_payroll ?? 0;
        $gapScore = min(40, (int) round($gap / 100));
        $dpkScore = min(30, (int) round($satker->estimasi_dpk_miliar * 2));
        $priorityBonus = match ($satker->prioritas) {
            'High' => 30,
            'Medium' => 20,
            default => 10,
        };
        return min(100, $gapScore + $dpkScore + $priorityBonus);
    }

    public static function logAudit(Request $request, string $action, string $entityType, ?int $entityId = null, array $changes = []): void
    {
        AuditLog::create([
            'user_id' => $request->user()?->id,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'changes' => $changes,
            'ip_address' => $request->ip(),
        ]);
    }
}

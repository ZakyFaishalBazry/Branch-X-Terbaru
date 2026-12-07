<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Product;
use App\Models\ProductTarget;
use App\Models\ProductWeight;
use App\Models\User;
use App\Services\BusinessLogicService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function users(): JsonResponse
    {
        return response()->json(User::with('role')->get());
    }

    public function products(): JsonResponse
    {
        $products = Product::where('is_active', true)->get()->map(function ($p) {
            $target = ProductTarget::where('product_id', $p->id)->latest('periode')->first();
            $weight = ProductWeight::where('product_id', $p->id)->first();
            return [
                'id' => $p->id,
                'code' => $p->code,
                'name' => $p->name,
                'unit_type' => $p->unit_type,
                'is_credit_product' => $p->is_credit_product,
                'target_value' => $target?->target_value ?? 0,
                'weight_percent' => $weight?->weight_percent ?? 0,
                'requires_internal_validation' => $weight?->requires_internal_validation ?? false,
            ];
        });

        return response()->json($products);
    }

    public function updateProductConfig(Request $request, int $productId): JsonResponse
    {
        $validated = $request->validate([
            'target_value' => ['required', 'numeric', 'min:0'],
            'weight_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'periode' => ['required', 'string', 'max:20'],
        ]);

        ProductTarget::updateOrCreate(
            ['product_id' => $productId, 'periode' => $validated['periode']],
            ['target_value' => $validated['target_value']]
        );

        ProductWeight::updateOrCreate(
            ['product_id' => $productId],
            [
                'weight_percent' => $validated['weight_percent'],
                'requires_internal_validation' => true,
            ]
        );

        BusinessLogicService::logAudit($request, 'UPDATE_PRODUCT_CONFIG', 'Product', $productId, $validated);

        return response()->json(['message' => 'Konfigurasi produk berhasil diperbarui.']);
    }

    public function auditLogs(): JsonResponse
    {
        return response()->json(AuditLog::orderByDesc('created_at')->limit(50)->get());
    }
}

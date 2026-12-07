<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Acquisition;
use App\Models\Activity;
use App\Models\BusinessArea;
use App\Models\Vendor;
use App\Services\BusinessLogicService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EcosystemController extends Controller
{
    public function vendors(Request $request): JsonResponse
    {
        $query = Vendor::with(['institution', 'satker', 'picMandiri']);
        if ($request->filled('institution')) {
            $query->whereHas('institution', fn ($q) => $q->where('code', $request->institution));
        }
        if ($request->filled('level')) {
            $query->where('level_vendor', $request->level);
        }
        if ($request->filled('jenis_belanja')) {
            $query->where('jenis_belanja', $request->jenis_belanja);
        }
        if ($request->filled('status')) {
            $query->where('status_akuisisi', $request->status);
        }
        return response()->json($query->get());
    }

    public function businessAreas(Request $request): JsonResponse
    {
        $query = BusinessArea::with('picMandiri');
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        return response()->json($query->get());
    }

    public function acquisitions(Request $request): JsonResponse
    {
        return response()->json(Acquisition::with('picMandiri')->orderBy('due_date')->get());
    }

    public function updateAcquisition(Request $request, int $id): JsonResponse
    {
        $acq = Acquisition::findOrFail($id);
        $validated = $request->validate([
            'stage' => ['sometimes', 'in:Identifikasi,Pendekatan,Penawaran,Negosiasi,Realisasi'],
            'status' => ['sometimes', 'in:On Track,On Progress,Follow Up,Blocked,Converted'],
            'pic_mandiri_id' => ['nullable', 'exists:users,id'],
            'next_action' => ['sometimes', 'string'],
            'kendala' => ['nullable', 'string'],
        ]);
        $acq->update($validated);
        BusinessLogicService::logAudit($request, 'UPDATE_ACQUISITION', 'Acquisition', $acq->id, $validated);
        return response()->json($acq->fresh('picMandiri'));
    }

    public function activities(): JsonResponse
    {
        return response()->json(Activity::with(['picMandiri', 'satker'])->orderByDesc('tanggal')->get());
    }

    public function storeActivity(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'satker_id' => ['nullable', 'exists:satkers,id'],
            'pic_mandiri_id' => ['required', 'exists:users,id'],
            'tanggal' => ['required', 'date'],
            'jenis_aktivitas' => ['required', 'in:Meeting,Canvassing,Kunjungan,Penawaran Produk,Follow Up,Negosiasi'],
            'target_nama' => ['required', 'string', 'max:180'],
            'hasil_pertemuan' => ['nullable', 'string'],
            'kendala' => ['nullable', 'string'],
            'next_action' => ['nullable', 'string'],
            'due_date' => ['nullable', 'date'],
            'status' => ['required', 'in:Terjadwal,Selesai,Overdue'],
        ]);

        $activity = Activity::create($validated);
        BusinessLogicService::logAudit($request, 'CREATE_ACTIVITY', 'Activity', $activity->id, $validated);
        return response()->json($activity->load('picMandiri'), 201);
    }
}

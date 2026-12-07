<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Satker;
use App\Services\BusinessLogicService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SatkerController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Satker::with(['institution', 'picMandiri', 'contact']);

        if ($request->filled('institution')) {
            $query->whereHas('institution', fn ($q) => $q->where('code', $request->institution));
        }
        if ($request->filled('status')) {
            $query->where('status_akuisisi', $request->status);
        }
        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }
        if ($request->filled('pic_id')) {
            $query->where('pic_mandiri_id', $request->pic_id);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('nama_satker', 'like', "%{$s}%")->orWhere('kode_satker', 'like', "%{$s}%"));
        }

        $sortBy = $request->query('sort_by', 'nama_satker');
        $sortDir = $request->query('sort_dir', 'asc') === 'desc' ? 'desc' : 'asc';
        $allowedSorts = ['nama_satker', 'jumlah_personel', 'existing_payroll', 'prioritas', 'status_akuisisi'];
        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDir);
        }

        return response()->json($query->paginate($request->integer('per_page', 10)));
    }

    public function show(int $id): JsonResponse
    {
        $satker = Satker::with([
            'institution',
            'picMandiri',
            'contact',
            'productOpportunities.product',
            'activities.picMandiri',
            'vendors',
        ])->findOrFail($id);

        return response()->json($satker);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'institution_id' => ['required', 'exists:institutions,id'],
            'pic_mandiri_id' => ['nullable', 'exists:users,id'],
            'kode_satker' => ['required', 'string', 'max:40', 'unique:satkers,kode_satker'],
            'nama_satker' => ['required', 'string', 'max:180'],
            'jenis_satker' => ['required', 'string', 'max:80'],
            'jumlah_personel' => ['required', 'integer', 'min:0'],
            'existing_payroll' => ['nullable', 'integer', 'min:0'],
            'giv_available' => ['boolean'],
            'prioritas' => ['required', 'in:High,Medium,Low'],
            'status_akuisisi' => ['required', 'in:On Track,On Progress,Follow Up,Blocked,Closed'],
            'estimasi_dpk_miliar' => ['numeric', 'min:0'],
            'next_action' => ['nullable', 'string'],
        ]);

        $satker = Satker::create($validated);
        BusinessLogicService::logAudit($request, 'CREATE_SATKER', 'Satker', $satker->id, $validated);

        return response()->json($satker->load(['institution', 'picMandiri']), 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $satker = Satker::findOrFail($id);
        $validated = $request->validate([
            'pic_mandiri_id' => ['nullable', 'exists:users,id'],
            'jumlah_personel' => ['sometimes', 'integer', 'min:0'],
            'existing_payroll' => ['nullable', 'integer', 'min:0'],
            'giv_available' => ['boolean'],
            'prioritas' => ['sometimes', 'in:High,Medium,Low'],
            'status_akuisisi' => ['sometimes', 'in:On Track,On Progress,Follow Up,Blocked,Closed'],
            'next_action' => ['nullable', 'string'],
        ]);

        $satker->update($validated);
        BusinessLogicService::logAudit($request, 'UPDATE_SATKER', 'Satker', $satker->id, $validated);

        return response()->json($satker->fresh(['institution', 'picMandiri', 'contact']));
    }
}

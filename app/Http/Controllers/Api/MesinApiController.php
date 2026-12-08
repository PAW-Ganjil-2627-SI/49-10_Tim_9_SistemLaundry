<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveMesinRequest;
use App\Models\Mesin;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MesinApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'merek' => ['nullable', 'string', 'max:100'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $query = Mesin::query()->latest();

        if ($request->filled('merek')) {
            $query->where('merek', 'like', '%'.$request->string('merek')->trim().'%');
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('kode_mesin', 'like', "%{$search}%")
                    ->orWhere('merek', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%");
            });
        }

        $mesins = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar data mesin berhasil diambil.',
            'data' => $mesins,
        ], Response::HTTP_OK);
    }

    public function store(SaveMesinRequest $request): JsonResponse
    {
        $mesin = Mesin::query()->create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Data mesin berhasil ditambahkan.',
            'data' => $mesin,
        ], Response::HTTP_CREATED);
    }

    public function show(Mesin $mesin): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail data mesin berhasil diambil.',
            'data' => $mesin,
        ], Response::HTTP_OK);
    }

    public function update(SaveMesinRequest $request, Mesin $mesin): JsonResponse
    {
        $mesin->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Data mesin berhasil diperbarui.',
            'data' => $mesin->fresh(),
        ], Response::HTTP_OK);
    }

    public function destroy(Mesin $mesin): JsonResponse
    {
        $mesin->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data mesin berhasil dihapus.',
        ], Response::HTTP_OK);
    }
}

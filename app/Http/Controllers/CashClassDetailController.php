<?php

namespace App\Http\Controllers;

use App\Models\CashClassDetail;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CashClassDetailController extends Controller
{
    public function index(): JsonResponse
    {
        $cashClassDetails = CashClassDetail::with(['cashClass', 'user'])->get();

        return response()->json([
            'success' => true,
            'data' => $cashClassDetails
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'cash_class_id' => 'required|exists:cash_classes,id',
            'user_id' => 'nullable|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $cashClassDetail = CashClassDetail::create($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Cash class detail created successfully.',
            'data' => $cashClassDetail
        ], 201);
    }

    public function show(CashClassDetail $cashClassDetail): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $cashClassDetail
        ], 200);
    }

    public function update(Request $request, CashClassDetail $cashClassDetail): JsonResponse
    {
        $validatedData = $request->validate([
            'amount' => 'sometimes|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $cashClassDetail->update($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Cash class detail updated successfully.',
            'data' => $cashClassDetail
        ], 200);
    }

    public function destroy(CashClassDetail $cashClassDetail): JsonResponse
    {
        $cashClassDetail->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cash class detail deleted successfully.'
        ], 200);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\CashClass;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class CashClassController extends Controller
{
    public function index(): JsonResponse
    {
        $cashClasses = CashClass::with('classList')->get();

        return response()->json([
            'success' => true,
            'data' => $cashClasses
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'class_id' => 'required|exists:class_lists,id',
            'date' => 'required|date',
            'type' => ['required', Rule::in(['income', 'expense'])],
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $cashClass = CashClass::create($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Cash class record created successfully.',
            'data' => $cashClass
        ], 201);
    }

    public function show(CashClass $cashClass): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $cashClass
        ], 200);
    }

    public function update(Request $request, CashClass $cashClass): JsonResponse
    {
        $validatedData = $request->validate([
            'class_id' => 'sometimes|exists:class_lists,id',
            'date' => 'sometimes|date',
            'type' => ['sometimes', Rule::in(['income', 'expense'])],
            'amount' => 'sometimes|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $cashClass->update($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Cash class record updated successfully.',
            'data' => $cashClass
        ], 200);
    }

    public function destroy(CashClass $cashClass): JsonResponse
    {
        $cashClass->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cash class record deleted successfully.'
        ], 200);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ClassList;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ClassListController extends Controller
{   
    public function index(): JsonResponse
    {
        $classes = ClassList::all();
        return response()->json([
            'success' => true,
            'data' => $classes
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'treasurer_id' => 'nullable|uuid',
        ]);

        $classList = ClassList::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Class list created successfully.',
            'data' => $classList
        ], 201);
    }

    public function show(ClassList $classList): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $classList
        ], 200);
    }

    public function update(Request $request, ClassList $classList): JsonResponse
    {
        $request->validate([
            'name' => 'string|max:255',
            'treasurer_id' => 'nullable|uuid',
        ]);

        $classList->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Class list updated successfully.',
            'data' => $classList
        ], 200);
    }
    public function destroy(ClassList $classList): JsonResponse
    {
        $classList->delete();

        return response()->json([
            'success' => true,
            'message' => 'Class list deleted successfully.'
        ], 200);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\CashClassReport;
use App\Models\CashClass;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class CashClassReportController extends Controller
{
    public function index(): JsonResponse
    {
        $reports = CashClassReport::with('classList')->get();
        return response()->json([
            'success' => true,
            'data' => $reports
        ], 200);
    }

    public function generateReport(Request $request): JsonResponse
    {
        $request->validate([
            'class_id' => 'required|exists:class_lists,id',
            'year' => 'nullable|required|integer',
            'month' => 'nullable|min:1|max:12',
        ]);

        $query = CashClass::where('class_id', $request->class_id);

        if ($request->year) {
            $query->whereYear('date', $request->year);
        }

        if ($request->month) {
            $query->whereMonth('date', $request->month);
        }

        $totalIncome = $query->where('type', 'income')->sum('amount');
        $totalExpense = $query->where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        $report = CashClassReport::updateOrCreate(
            [
                'class_id' => $request->class_id,
                'year' => $request->year,
                'month' => $request->month,
            ],
            [
                'total_income' => $totalIncome,
                'total_expense' => $totalExpense,
                'balance' => $balance,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Cash class report generated successfully.',
            'data' => $report
        ], 200);
    }
}

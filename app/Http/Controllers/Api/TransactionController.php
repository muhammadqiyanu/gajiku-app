<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = $request->user()->transactions()->with('category');

        if ($request->filled('month')) {
            $query->whereMonth('transaction_date', $request->month);
        }

        if ($request->filled('year')) {
            $query->whereYear('transaction_date', $request->year);
        }

        if ($request->filled('type') && in_array($request->type, ['income', 'expense'])) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('type', $request->type);
            });
        }

        $transactions = $query->orderByDesc('transaction_date')
                              ->orderByDesc('id')
                              ->get();

        return response()->json([
            'status' => 'success',
            'data'   => $transactions,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id'      => 'required|integer',
            'amount'           => 'required|numeric|min:1',
            'description'      => 'nullable|string|max:255',
            'transaction_date' => 'required|date',
        ]);

        $category = $request->user()->categories()->findOrFail($validated['category_id']);

        $transaction = $request->user()->transactions()->create([
            'category_id'      => $category->id,
            'amount'           => $validated['amount'],
            'description'      => $validated['description'] ?? null,
            'transaction_date' => $validated['transaction_date'],
        ]);

        $transaction->load('category');

        return response()->json([
            'status'  => 'success',
            'message' => $category->type === 'income'
                ? 'Pemasukan / Gaji berhasil dicatat.'
                : 'Pengeluaran berhasil dicatat.',
            'data'    => $transaction,
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $transaction = $request->user()->transactions()->findOrFail($id);

        $validated = $request->validate([
            'category_id'      => 'sometimes|integer',
            'amount'           => 'sometimes|numeric|min:1',
            'description'      => 'nullable|string|max:255',
            'transaction_date' => 'sometimes|date',
        ]);

        if (isset($validated['category_id'])) {
            $request->user()->categories()->findOrFail($validated['category_id']);
        }

        $transaction->update($validated);
        $transaction->load('category');

        return response()->json([
            'status'  => 'success',
            'message' => 'Transaksi berhasil diperbarui.',
            'data'    => $transaction,
        ]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $transaction = $request->user()->transactions()->findOrFail($id);
        $transaction->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Transaksi berhasil dihapus.',
        ]);
    }

    public function summary(Request $request): JsonResponse
    {
        $month = (int) ($request->month ?? date('m'));
        $year  = (int) ($request->year ?? date('Y'));
        $user  = $request->user();

        $totalIncome = (float) $user->transactions()
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->whereHas('category', fn($q) => $q->where('type', 'income'))
            ->sum('amount');

        $totalExpense = (float) $user->transactions()
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->whereHas('category', fn($q) => $q->where('type', 'expense'))
            ->sum('amount');

        $breakdown = $user->transactions()
            ->join('categories', 'transactions.category_id', '=', 'categories.id')
            ->where('transactions.user_id', $user->id)
            ->whereMonth('transactions.transaction_date', $month)
            ->whereYear('transactions.transaction_date', $year)
            ->select(
                'categories.id as category_id',
                'categories.name as category_name',
                'categories.type as category_type',
                DB::raw('SUM(transactions.amount) as total_amount')
            )
            ->groupBy('categories.id', 'categories.name', 'categories.type')
            ->orderByDesc('total_amount')
            ->get();

        return response()->json([
            'status' => 'success',
            'period' => [
                'month' => $month,
                'year'  => $year,
            ],
            'summary' => [
                'total_income'      => $totalIncome,
                'total_expense'     => $totalExpense,
                'remaining_balance' => $totalIncome - $totalExpense,
            ],
            'breakdown_by_category' => $breakdown,
        ]);
    }
}
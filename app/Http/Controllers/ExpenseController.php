<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ExpenseController extends Controller
{
    /**
     * GET /api/expenses
     * Optional filters:
     * ?start_date=YYYY-MM-DD
     * ?end_date=YYYY-MM-DD
     * ?category_id=UUID
     */
    public function index(Request $request)
    {
        $query = $request->user()
            ->expenses()
            ->with('category');

        if ($request->filled('start_date')) {
            $query->where('logged_at', '>=', $request->start_date . ' 00:00:00');
        }

        if ($request->filled('end_date')) {
            $query->where('logged_at', '<=', $request->end_date . ' 23:59:59');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $expenses = $query->orderBy('logged_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $expenses,
            'count' => $expenses->count()
        ]);
    }

    /**
     * POST /api/expenses
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount'      => 'required|numeric|min:0.01|max:999999.99',
            'category_id' => 'required|uuid|exists:categories,id',
            'logged_at'   => 'required|date',
            'note'        => 'nullable|string|max:500',
        ]);

        // Ensure category belongs to the authenticated user
        $category = $request->user()
            ->categories()
            ->find($validated['category_id']);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found or does not belong to you.'
            ], 422);
        }

        $expense = $request->user()
            ->expenses()
            ->create($validated);

        // Record streak day (no duplicates)
        $request->user()->streakDays()->firstOrCreate([
            'date' => Carbon::parse($validated['logged_at'])->toDateString(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Expense saved',
            'data' => $expense->load('category')
        ], 201);
    }

    /**
     * GET /api/expenses/{expense}
     */
    public function show(Request $request, Expense $expense)
    {
        $this->authorizeExpense($request, $expense);

        return response()->json([
            'success' => true,
            'data' => $expense->load('category')
        ]);
    }

    /**
     * PUT /api/expenses/{expense}
     */
    public function update(Request $request, Expense $expense)
    {
        $this->authorizeExpense($request, $expense);

        $validated = $request->validate([
            'amount'      => 'sometimes|numeric|min:0.01|max:999999.99',
            'category_id' => 'sometimes|uuid|exists:categories,id',
            'logged_at'   => 'sometimes|date',
            'note'        => 'nullable|string|max:500',
        ]);

        // If category is being updated, verify ownership
        if (isset($validated['category_id'])) {
            $category = $request->user()
                ->categories()
                ->find($validated['category_id']);

            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Category not found.'
                ], 422);
            }
        }

        $expense->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Expense updated',
            'data' => $expense->fresh()->load('category')
        ]);
    }

    /**
     * DELETE /api/expenses/{expense}
     */
    public function destroy(Request $request, Expense $expense)
    {
        $this->authorizeExpense($request, $expense);

        $expense->delete();

        return response()->json([
            'success' => true,
            'message' => 'Expense deleted'
        ]);
    }

    /**
     * Authorization check
     */
    private function authorizeExpense(Request $request, Expense $expense): void
    {
        if ($expense->user_id !== $request->user()->id) {
            abort(403, 'This expense does not belong to you.');
        }
    }
}
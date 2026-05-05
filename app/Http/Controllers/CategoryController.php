<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = $request->user()
            ->categories()
            ->orderBy('order')
            ->get();

        return response()->json(['success' => true, 'data' => $categories]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:50',
            'icon'  => 'required|string|max:10',
            'color' => ['required', 'string', 'size:7', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'type'  => 'required|in:expense,income',
            'order' => 'nullable|integer|min:0',
        ]);

        $category = $request->user()->categories()->create([
            ...$validated,
            'is_default' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Category created',
            'data' => $category
        ], 201);
    }

    public function show(Request $request, Category $category)
    {
        $this->authorizeCategory($request, $category);

        return response()->json(['success' => true, 'data' => $category]);
    }

    public function update(Request $request, Category $category)
    {
        $this->authorizeCategory($request, $category);

        $validated = $request->validate([
            'name'  => 'sometimes|string|max:50',
            'icon'  => 'sometimes|string|max:10',
            'color' => ['sometimes', 'string', 'size:7', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'order' => 'sometimes|integer|min:0',
        ]);

        $category->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Category updated',
            'data' => $category->fresh()
        ]);
    }

    public function destroy(Request $request, Category $category)
    {
        $this->authorizeCategory($request, $category);

        if ($category->is_default) {
            return response()->json([
                'success' => false,
                'message' => 'Default categories cannot be deleted.'
            ], 422);
        }

        if ($category->expenses()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Re-assign all expenses first.'
            ], 422);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted'
        ]);
    }

    private function authorizeCategory(Request $request, Category $category): void
    {
        if ($category->user_id !== $request->user()->id) {
            abort(403, 'This category does not belong to you.');
        }
    }
}
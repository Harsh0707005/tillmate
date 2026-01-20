<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class ExpenseController extends Controller
{
    public function expenseData(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('expenses-index')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $page = (int) $request->input('page', 1);
            $perPage = (int) $request->input('per_page', 20);
            $search = $request->input('search', '');
            $sortBy = $request->input('sort_by', 'id');
            $sortOrder = $request->input('sort_order', 'desc');

            $query = Expense::query();

            if (!empty($search)) {
                $query->where('reference_no', 'like', "%{$search}%");
            }

            $total = $query->count();

            $expenses = $query->orderBy($sortBy, $sortOrder)
                ->skip(($page - 1) * $perPage)
                ->take($perPage)
                ->get();

            $formattedData = $expenses->map(function ($expense) {
                $category = ExpenseCategory::find($expense->expense_category_id);

                return [
                    'id' => $expense->id,
                    'reference_no' => $expense->reference_no,
                    'expense_category_id' => $expense->expense_category_id,
                    'category_name' => $category ? $category->name : null,
                    'amount' => $expense->amount,
                    'note' => $expense->note,
                    'created_at' => $expense->created_at ? $expense->created_at->toISOString() : null,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedData,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $perPage,
                    'total' => $total,
                    'last_page' => ceil($total / $perPage),
                    'from' => ($page - 1) * $perPage + 1,
                    'to' => min($page * $perPage, $total),
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Expense data fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch expense data'
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('expenses-index')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $expense = Expense::findOrFail($id);
            $category = ExpenseCategory::find($expense->expense_category_id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $expense->id,
                    'reference_no' => $expense->reference_no,
                    'expense_category_id' => $expense->expense_category_id,
                    'category_name' => $category ? $category->name : null,
                    'amount' => $expense->amount,
                    'note' => $expense->note,
                    'created_at' => $expense->created_at ? $expense->created_at->toISOString() : null,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Expense show error', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Expense not found'
            ], 404);
        }
    }
}

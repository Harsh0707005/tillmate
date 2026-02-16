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

    public function destroy($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('expenses-index')) {
                return response()->json(['success' => false, 'message' => 'Permission denied'], 403);
            }

            $expense = Expense::findOrFail($id);
            $expense->delete();

            return response()->json(['success' => true, 'message' => 'Expense deleted successfully']);
        } catch (\Exception $e) {
            Log::error('Expense delete error', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to delete expense'], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('expenses-add')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $request->validate([
                'expense_category_id' => 'required|exists:expense_categories,id',
                'warehouse_id' => 'required|exists:warehouses,id',
                'account_id' => 'required|exists:accounts,id',
                'amount' => 'required|numeric|min:0',
                'note' => 'nullable|string',
            ]);

            $data = $request->all();
            if (isset($data['created_at']))
                $data['created_at'] = date("Y-m-d H:i:s", strtotime($data['created_at']));
            else
                $data['created_at'] = date("Y-m-d H:i:s");

            $data['reference_no'] = 'er-' . date("Ymd") . '-' . date("his"); // Changed to er- for expense return or similar, actually standard is er-
            $data['user_id'] = $user->id;

            // Simplified cash register logic for mobile
            $cash_register_data = \App\Models\CashRegister::where([
                ['user_id', $user->id],
                ['warehouse_id', $data['warehouse_id']],
                ['status', true]
            ])->first();

            if ($cash_register_data)
                $data['cash_register_id'] = $cash_register_data->id;

            $expense = Expense::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Expense created successfully',
                'data' => $expense
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Expense create error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create expense: ' . $e->getMessage()
            ], 500);
        }
    }
}

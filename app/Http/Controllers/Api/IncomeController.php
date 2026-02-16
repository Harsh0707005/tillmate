<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Income;
use App\Models\IncomeCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class IncomeController extends Controller
{
    public function incomeData(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('incomes-index')) {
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

            $query = Income::query();

            if (!empty($search)) {
                $query->where('reference_no', 'like', "%{$search}%");
            }

            $total = $query->count();

            $incomes = $query->orderBy($sortBy, $sortOrder)
                ->skip(($page - 1) * $perPage)
                ->take($perPage)
                ->get();

            $formattedData = $incomes->map(function ($income) {
                $category = IncomeCategory::find($income->income_category_id);

                return [
                    'id' => $income->id,
                    'reference_no' => $income->reference_no,
                    'income_category_id' => $income->income_category_id,
                    'category_name' => $category ? $category->name : null,
                    'amount' => $income->amount,
                    'note' => $income->note,
                    'created_at' => $income->created_at ? $income->created_at->toISOString() : null,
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
            Log::error('Income data fetch error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch income data'
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('incomes-index')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $income = Income::findOrFail($id);
            $category = IncomeCategory::find($income->income_category_id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $income->id,
                    'reference_no' => $income->reference_no,
                    'income_category_id' => $income->income_category_id,
                    'category_name' => $category ? $category->name : null,
                    'amount' => $income->amount,
                    'note' => $income->note,
                    'created_at' => $income->created_at ? $income->created_at->toISOString() : null,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Income show error', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Income not found'
            ], 404);
        }
    }

    public function destroy($id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('incomes-index')) {
                return response()->json(['success' => false, 'message' => 'Permission denied'], 403);
            }

            $income = Income::findOrFail($id);
            $income->delete();

            return response()->json(['success' => true, 'message' => 'Income deleted successfully']);
        } catch (\Exception $e) {
            Log::error('Income delete error', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to delete income'], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('incomes-add')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $request->validate([
                'income_category_id' => 'required|exists:income_categories,id',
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

            $data['reference_no'] = 'ir-' . date("Ymd") . '-' . date("his");
            $data['user_id'] = $user->id;

            // Simplified cash register logic for mobile (or could fetch active register)
            // For now, mirroring web logic but handling possible nulls
            $cash_register_data = \App\Models\CashRegister::where([
                ['user_id', $user->id],
                ['warehouse_id', $data['warehouse_id']],
                ['status', true]
            ])->first();

            if ($cash_register_data)
                $data['cash_register_id'] = $cash_register_data->id;

            $income = Income::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Income created successfully',
                'data' => $income
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Income create error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create income: ' . $e->getMessage()
            ], 500);
        }
    }
}

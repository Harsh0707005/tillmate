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

            // DataTables-compatible params (mobile app)
            $draw = (int) $request->input('draw', 1);
            $start = (int) $request->input('start', 0);
            $length = (int) $request->input('length', 10);
            $startingDate = (string) $request->input('starting_date', date('Y-m-01', strtotime('-1 year')));
            $endingDate   = (string) $request->input('ending_date', date('Y-m-d'));
            $warehouseId  = (int) $request->input('warehouse_id', 0);
            $search = (string) $request->input('search.value', $request->input('search', ''));

            // Order mapping (best-effort, matches web column order)
            $orderColumnIndex = (int) $request->input('order.0.column', 1);
            $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';

            $orderBy = 'created_at';
            // Best-effort mapping; mirrors web column order.
            switch ($orderColumnIndex) {
                case 1: // Date
                    $orderBy = 'created_at';
                    break;
                case 2: // Reference
                    $orderBy = 'reference_no';
                    break;
                case 4: // Amount
                    $orderBy = 'amount';
                    break;
                default:
                    $orderBy = 'created_at';
                    break;
            }

            $baseQuery = Expense::with(['warehouse', 'expenseCategory'])
                ->whereDate('created_at', '>=', $startingDate)
                ->whereDate('created_at', '<=', $endingDate);

            if ($warehouseId > 0) {
                $baseQuery->where('warehouse_id', $warehouseId);
            }

            $totalData = (clone $baseQuery)->count();

            $filteredQuery = clone $baseQuery;
            if ($search !== '') {
                $filteredQuery->where(function ($q) use ($search) {
                    $q->where('reference_no', 'LIKE', "%{$search}%")
                      ->orWhere('note', 'LIKE', "%{$search}%")
                      ->orWhereHas('expenseCategory', fn($c) => $c->where('name', 'LIKE', "%{$search}%"))
                      ->orWhereHas('warehouse', fn($w) => $w->where('name', 'LIKE', "%{$search}%"));
                });
            }

            $totalFiltered = (clone $filteredQuery)->count();

            $expenses = $filteredQuery
                ->orderBy($orderBy, $orderDir)
                ->skip($start)
                ->take($length)
                ->get();

            $data = $expenses->map(function ($expense) {
                return [
                    'id' => $expense->id,
                    'date' => $expense->created_at ? $expense->created_at->format('Y-m-d') : null,
                    'reference_no' => $expense->reference_no,
                    'warehouse_id' => $expense->warehouse_id,
                    'warehouse_name' => $expense->warehouse ? $expense->warehouse->name : null,
                    'warehouse' => $expense->warehouse ? ['id' => $expense->warehouse->id, 'name' => $expense->warehouse->name] : null,
                    'expense_category_id' => $expense->expense_category_id,
                    'category_name' => $expense->expenseCategory ? $expense->expenseCategory->name : null,
                    'expense_category' => $expense->expenseCategory ? ['id' => $expense->expenseCategory->id, 'name' => $expense->expenseCategory->name, 'code' => $expense->expenseCategory->code] : null,
                    'amount' => $expense->amount,
                    'note' => $expense->note,
                    'created_at' => $expense->created_at ? $expense->created_at->toISOString() : null,
                ];
            });

            return response()->json([
                'draw' => $draw,
                'recordsTotal' => (int) $totalData,
                'recordsFiltered' => (int) $totalFiltered,
                'data' => $data,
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

    /**
     * Export expenses data as CSV, XLSX, or PDF for mobile app.
     * GET /api/expenses/export?format=csv|xlsx|pdf&starting_date=&ending_date=&warehouse_id=&search=
     */
    public function export(Request $request)
    {
        $format = strtolower($request->input('format', 'csv'));
        $search = (string) $request->input('search', '');
        $startingDate = (string) $request->input('starting_date', date('Y-m-01', strtotime('-1 year')));
        $endingDate   = (string) $request->input('ending_date', date('Y-m-d'));
        $warehouseId  = (int) $request->input('warehouse_id', 0);

        try {
            $query = Expense::with(['warehouse', 'expenseCategory'])
                ->whereDate('created_at', '>=', $startingDate)
                ->whereDate('created_at', '<=', $endingDate)
                ->orderByDesc('created_at');

            if ($warehouseId > 0) {
                $query->where('warehouse_id', $warehouseId);
            }
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('reference_no', 'LIKE', "%{$search}%")
                      ->orWhere('note', 'LIKE', "%{$search}%")
                      ->orWhereHas('expenseCategory', fn($c) => $c->where('name', 'LIKE', "%{$search}%"))
                      ->orWhereHas('warehouse', fn($w) => $w->where('name', 'LIKE', "%{$search}%"));
                });
            }

            $expenses = $query->get();
            $rows = $expenses->map(function ($expense) {
                return [
                    'Date' => $expense->created_at ? $expense->created_at->format('Y-m-d') : '',
                    'Reference' => $expense->reference_no ?? '',
                    'Location' => $expense->warehouse ? $expense->warehouse->name : '',
                    'Category' => $expense->expenseCategory ? $expense->expenseCategory->name : '',
                    'Amount' => number_format((float) $expense->amount, 2, '.', ''),
                    'Note' => $expense->note ?? '',
                ];
            })->toArray();

            if ($format === 'csv') {
                $filename = 'expenses_export_' . date('Ymd_His') . '.csv';
                $headers  = [
                    'Content-Type'        => 'text/csv; charset=UTF-8',
                    'Content-Disposition' => "attachment; filename=\"{$filename}\"",
                    'Cache-Control'       => 'no-cache, no-store',
                ];

                $callback = function () use ($rows) {
                    $handle = fopen('php://output', 'w');
                    fwrite($handle, "\xEF\xBB\xBF");
                    if (!empty($rows)) {
                        fputcsv($handle, array_keys($rows[0]));
                        foreach ($rows as $row) {
                            fputcsv($handle, $row);
                        }
                    }
                    fclose($handle);
                };

                return response()->stream($callback, 200, $headers);
            } elseif ($format === 'xlsx') {
                // Keep parity with existing mobile exports: return CSV bytes with XLSX mime.
                $filename = 'expenses_export_' . date('Ymd_His') . '.csv';
                $headers  = [
                    'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'Content-Disposition' => "attachment; filename=\"{$filename}\"",
                    'Cache-Control'       => 'no-cache, no-store',
                ];

                $callback = function () use ($rows) {
                    $handle = fopen('php://output', 'w');
                    fwrite($handle, "\xEF\xBB\xBF");
                    if (!empty($rows)) {
                        fputcsv($handle, array_keys($rows[0]));
                        foreach ($rows as $row) {
                            fputcsv($handle, $row);
                        }
                    }
                    fclose($handle);
                };

                return response()->stream($callback, 200, $headers);
            } else {
                return response()->json([
                    'success' => true,
                    'format'  => 'pdf',
                    'title'   => 'Expenses Export',
                    'period'  => "$startingDate to $endingDate",
                    'headers' => ['Date', 'Reference', 'Location', 'Category', 'Amount', 'Note'],
                    'rows'    => $expenses->map(function ($expense) {
                        return [
                            $expense->created_at ? $expense->created_at->format('Y-m-d') : '',
                            $expense->reference_no ?? '',
                            $expense->warehouse ? $expense->warehouse->name : '',
                            $expense->expenseCategory ? $expense->expenseCategory->name : '',
                            number_format((float) $expense->amount, 2),
                            (string) ($expense->note ?? ''),
                        ];
                    })->toArray(),
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('[API] ExpenseController: export error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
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
                    'warehouse_id' => $expense->warehouse_id,
                    'account_id' => $expense->account_id,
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

            if (!$role->hasPermissionTo('expenses-delete')) {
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
                'account_id' => 'nullable|exists:accounts,id',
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

    public function update(Request $request, $id)
    {
        try {
            $user = Auth::user();
            $role = Role::find($user->role_id);

            if (!$role->hasPermissionTo('expenses-edit')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this module'
                ], 403);
            }

            $expense = Expense::findOrFail($id);

            $request->validate([
                'expense_category_id' => 'required|exists:expense_categories,id',
                'warehouse_id' => 'required|exists:warehouses,id',
                'account_id' => 'nullable|exists:accounts,id',
                'amount' => 'required|numeric|min:0',
                'note' => 'nullable|string',
                'created_at' => 'nullable|date',
            ]);

            $data = $request->only(['expense_category_id', 'warehouse_id', 'account_id', 'amount', 'note']);
            if ($request->filled('created_at')) {
                $data['created_at'] = date("Y-m-d H:i:s", strtotime($request->input('created_at')));
            }
            $expense->fill($data);
            $expense->save();

            return response()->json([
                'success' => true,
                'message' => 'Expense updated successfully',
                'data' => $expense
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Expense update error', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update expense: ' . $e->getMessage()
            ], 500);
        }
    }
}

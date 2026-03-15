<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Income;
use App\Models\IncomeCategory;
use App\Models\Warehouse;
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

            // DataTables params (mobile app uses server-side)
            $draw = (int) $request->input('draw', 1);
            $start = (int) $request->input('start', 0);
            $length = (int) $request->input('length', 10);
            $startingDate = (string) $request->input('starting_date', date('Y-m-01', strtotime('-1 year')));
            $endingDate   = (string) $request->input('ending_date', date('Y-m-d'));
            $warehouseId  = (int) $request->input('warehouse_id', 0);
            $search = (string) $request->input('search.value', '');

            // Order columns: 1 date, 2 reference
            $orderColumnIndex = (int) $request->input('order.0.column', 1);
            $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
            $orderColumn = $orderColumnIndex === 2 ? 'reference_no' : 'created_at';

            $baseQuery = Income::with(['warehouse', 'incomeCategory'])
                ->whereDate('created_at', '>=', $startingDate)
                ->whereDate('created_at', '<=', $endingDate);

            if ($warehouseId > 0) {
                $baseQuery->where('warehouse_id', $warehouseId);
            }

            $totalData = (clone $baseQuery)->count();

            if ($search !== '') {
                $baseQuery->where(function ($q) use ($search) {
                    $q->where('reference_no', 'LIKE', "%{$search}%")
                      ->orWhereHas('incomeCategory', fn($c) => $c->where('name', 'LIKE', "%{$search}%"))
                      ->orWhereHas('warehouse', fn($w) => $w->where('name', 'LIKE', "%{$search}%"));
                });
            }

            $totalFiltered = (clone $baseQuery)->count();

            $incomes = $baseQuery
                ->orderBy($orderColumn, $orderDir)
                ->offset($start)
                ->limit($length === -1 ? $totalFiltered : $length)
                ->get();

            $data = [];
            foreach ($incomes as $key => $income) {
                $data[] = [
                    'id' => $income->id,
                    'key' => $key,
                    'date' => $income->created_at ? $income->created_at->format(config('date_format', 'Y-m-d')) : '',
                    'reference_no' => $income->reference_no,
                    'warehouse' => $income->warehouse ? $income->warehouse->name : '',
                    'category_name' => $income->incomeCategory ? $income->incomeCategory->name : '',
                    'amount' => number_format((float) $income->amount, (int) config('decimal', 2)),
                    'note' => $income->note,
                    'options' => '',
                ];
            }

            return response()->json([
                'draw' => $draw,
                'recordsTotal' => (int) $totalData,
                'recordsFiltered' => (int) $totalFiltered,
                'data' => $data,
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

    /**
     * Export incomes data as CSV, XLSX, or PDF for mobile app.
     * GET /api/incomes/export?format=csv|xlsx|pdf&starting_date=&ending_date=&warehouse_id=&search=
     */
    public function export(Request $request)
    {
        $format = strtolower($request->input('format', 'csv'));
        $search = (string) $request->input('search', '');
        $startingDate = (string) $request->input('starting_date', date('Y-m-01', strtotime('-1 year')));
        $endingDate   = (string) $request->input('ending_date', date('Y-m-d'));
        $warehouseId  = (int) $request->input('warehouse_id', 0);

        try {
            $query = Income::with(['warehouse', 'incomeCategory'])
                ->whereDate('created_at', '>=', $startingDate)
                ->whereDate('created_at', '<=', $endingDate)
                ->orderByDesc('created_at');

            if ($warehouseId > 0) {
                $query->where('warehouse_id', $warehouseId);
            }
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('reference_no', 'LIKE', "%{$search}%")
                      ->orWhereHas('incomeCategory', fn($c) => $c->where('name', 'LIKE', "%{$search}%"))
                      ->orWhereHas('warehouse', fn($w) => $w->where('name', 'LIKE', "%{$search}%"));
                });
            }

            $incomes = $query->get();
            $rows = $incomes->map(function ($income) {
                return [
                    'Date' => $income->created_at ? $income->created_at->format('Y-m-d') : '',
                    'Reference' => $income->reference_no ?? '',
                    'Location' => $income->warehouse ? $income->warehouse->name : '',
                    'Category' => $income->incomeCategory ? $income->incomeCategory->name : '',
                    'Amount' => number_format((float) $income->amount, 2, '.', ''),
                    'Note' => $income->note ?? '',
                ];
            })->toArray();

            if ($format === 'csv') {
                $filename = 'incomes_export_' . date('Ymd_His') . '.csv';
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
                $filename = 'incomes_export_' . date('Ymd_His') . '.csv';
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
                    'title'   => 'Incomes Export',
                    'period'  => "$startingDate to $endingDate",
                    'headers' => ['Date', 'Reference', 'Location', 'Category', 'Amount', 'Note'],
                    'rows'    => $incomes->map(function ($income) {
                        return [
                            $income->created_at ? $income->created_at->format('Y-m-d') : '',
                            $income->reference_no ?? '',
                            $income->warehouse ? $income->warehouse->name : '',
                            $income->incomeCategory ? $income->incomeCategory->name : '',
                            number_format((float) $income->amount, 2),
                            (string) ($income->note ?? ''),
                        ];
                    })->toArray(),
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('[API] IncomeController: export error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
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
                'account_id' => 'nullable|exists:accounts,id',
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

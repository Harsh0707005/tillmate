<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    /**
     * Display a listing of suppliers (DataTables format)
     */
    public function index(Request $request)
    {
        $columns = array(
            1 => 'name',
            2 => 'company_name',
            3 => 'email',
            4 => 'phone_number',
        );
        
        $totalData = Supplier::where('is_active', true)->count();
        $totalFiltered = $totalData;
        
        $limit = $request->input('length') != -1 ? $request->input('length') : $totalData;
        $start = $request->input('start') ?? 0;
        $orderColumnIndex = $request->input('order.0.column') ?? 1;
        $orderColumn = $columns[$orderColumnIndex] ?? 'name';
        $dir = $request->input('order.0.dir') ?? 'asc';
        
        $search = $request->input('search.value');
        
        if(empty($search)) {
            $suppliers = Supplier::where('is_active', true)
                ->offset($start)
                ->limit($limit)
                ->orderBy($orderColumn, $dir)
                ->get();
        } else {
            $suppliers = Supplier::where('is_active', true)
                ->where(function($query) use ($search) {
                    $query->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('company_name', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%")
                        ->orWhere('phone_number', 'LIKE', "%{$search}%");
                })
                ->offset($start)
                ->limit($limit)
                ->orderBy($orderColumn, $dir)
                ->get();
            
            $totalFiltered = Supplier::where('is_active', true)
                ->where(function($query) use ($search) {
                    $query->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('company_name', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%")
                        ->orWhere('phone_number', 'LIKE', "%{$search}%");
                })
                ->count();
        }
        
        $data = array();
        foreach($suppliers as $key => $supplier) {
            $nestedData['id'] = $supplier->id;
            $nestedData['key'] = $key;
            $nestedData['image'] = $supplier->image ?? null; // Include image field
            $nestedData['name'] = $supplier->name;
            $nestedData['company_name'] = $supplier->company_name ?? '';
            $nestedData['email'] = $supplier->email ?? '';
            $nestedData['phone_number'] = $supplier->phone_number ?? '';
            $nestedData['address'] = $supplier->address ?? '';
            $nestedData['city'] = $supplier->city ?? '';
            $nestedData['state'] = $supplier->state ?? '';
            $nestedData['postal_code'] = $supplier->postal_code ?? '';
            $nestedData['country'] = $supplier->country ?? '';
            $data[] = $nestedData;
        }
        
        $json_data = array(
            "draw" => intval($request->input('draw') ?? 1),
            "recordsTotal" => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data
        );
        
        return response()->json($json_data);
    }

    public function store(Request $request)
    {
        return response()->json([
            'success' => false,
            'message' => 'Not implemented yet'
        ], 501);
    }

    public function show($id)
    {
        return response()->json([
            'success' => false,
            'message' => 'Not implemented yet'
        ], 501);
    }

    public function update(Request $request, $id)
    {
        return response()->json([
            'success' => false,
            'message' => 'Not implemented yet'
        ], 501);
    }

    public function destroy($id)
    {
        return response()->json([
            'success' => false,
            'message' => 'Not implemented yet'
        ], 501);
    }
}


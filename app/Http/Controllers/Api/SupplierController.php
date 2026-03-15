<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Customer;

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

        $length = $request->input('length');
        $limit = ($length && $length != -1) ? $length : $totalData;
        $start = $request->input('start') ?? 0;
        $orderColumnIndex = $request->input('order.0.column') ?? 1;
        $orderColumn = $columns[$orderColumnIndex] ?? 'name';
        $dir = $request->input('order.0.dir') ?? 'asc';

        $search = $request->input('search.value');

        // Handle non-paginated request (e.g. for dropdowns)
        if ($request->input('paginate') === 'false') {
            $suppliers = Supplier::where('is_active', true)
                ->orderBy('name', 'asc')
                ->get();
        } else if (empty($search)) {
            $suppliers = Supplier::where('is_active', true)
                ->offset($start)
                ->limit($limit)
                ->orderBy($orderColumn, $dir)
                ->get();
        } else {
            $suppliers = Supplier::where('is_active', true)
                ->where(function ($query) use ($search) {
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
                ->where(function ($query) use ($search) {
                    $query->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('company_name', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%")
                        ->orWhere('phone_number', 'LIKE', "%{$search}%");
                })
                ->count();
        }

        $data = array();
        foreach ($suppliers as $key => $supplier) {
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
        $this->validate($request, [
            'company_name' => [
                'required',
                'max:255',
                Rule::unique('suppliers')->where(function ($query) {
                    return $query->where('is_active', 1);
                }),
            ],
            'email' => [
                'required',
                'max:255',
                Rule::unique('suppliers')->where(function ($query) {
                    return $query->where('is_active', 1);
                }),
            ],
            'name' => 'required',
            'phone_number' => 'required',
            'address' => 'required',
            'city' => 'required',
            'image' => 'image|mimes:jpg,jpeg,png,gif|max:100000',
        ]);

        try {
            $lims_supplier_data = $request->except('image');
            $lims_supplier_data['is_active'] = true;
            $lims_supplier_data['user_id'] = $request->user()->id ?? null;

            // Handle image upload if present
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $ext = $image->getClientOriginalExtension();
                $imageName = preg_replace('/[^a-zA-Z0-9]/', '', $request['company_name']);
                $imageName = $imageName . '.' . $ext;
                $image->move(public_path('images/supplier'), $imageName);
                $lims_supplier_data['image'] = $imageName;
            }

            $supplier = Supplier::create($lims_supplier_data);

            // Handle "Both Customer and Supplier" logic if needed (simplified)
            if (isset($request->both) && $request->both == 1) {
                // Validation for customer phone
                $this->validate($request, [
                    'phone_number' => [
                        'max:255',
                        Rule::unique('customers')->where(function ($query) {
                            return $query->where('is_active', 1);
                        }),
                    ],
                ]);
                Customer::create($lims_supplier_data);
            }

            // Send email logic (omitted for simple mobile implementation, can be added if needed)

            return response()->json([
                'success' => true,
                'message' => 'Supplier created successfully',
                'data' => $supplier
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create supplier: ' . $e->getMessage()
            ], 500);
        }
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


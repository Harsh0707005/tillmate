<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\CustomerController as WebCustomerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Support\Facades\Log;
use App\Models\CustomerGroup;

class CustomerController extends Controller
{
    /**
     * Prepare request with required data for web controller
     */
    private function prepareRequest(Request $request)
    {
        // Convert GET request to POST format expected by customerData
        if ($request->isMethod('get')) {
            if (!$request->has('draw')) {
                $request->merge(['draw' => 1]);
            }
            if (!$request->has('start')) {
                $request->merge(['start' => 0]);
            }
            if (!$request->has('length')) {
                $request->merge(['length' => 10]);
            }
            if (!$request->has('order.0.column')) {
                $request->merge(['order' => [['column' => 0, 'dir' => 'desc']]]);
            }
        }

        // Add all_permission array if not present (required by web controller)
        if (!$request->has('all_permission') || !is_array($request->input('all_permission'))) {
            $all_permission = [];
            if (Auth::check() && Auth::user()->role_id) {
                $role = Role::find(Auth::user()->role_id);
                if ($role) {
                    // Get permissions directly from the role model
                    $permissions = $role->permissions;
                    foreach ($permissions as $permission) {
                        $all_permission[] = $permission->name;
                    }
                }
            }
            if (empty($all_permission)) {
                $all_permission[] = 'dummy text';
            }
            $request->merge(['all_permission' => $all_permission]);
        }

        return $request;
    }

    /**
     * Search customers for autocomplete (mobile POS)
     * Returns simple id, name, phone_number, email format
     */
    public function search(Request $request)
    {
        $query = $request->input('search', '');
        $query = trim($query);

        if (strlen($query) < 1) {
            return response()->json(['data' => []]);
        }

        $customers = Customer::where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('company_name', 'LIKE', "%{$query}%")
                    ->orWhere('phone_number', 'LIKE', "%{$query}%")
                    ->orWhere('email', 'LIKE', "%{$query}%");
            })
            ->limit(20)
            ->get(['id', 'name', 'phone_number', 'email']);

        return response()->json(['data' => $customers]);
    }

    /**
     * Display a listing of customers (DataTables format)
     */
    public function index(Request $request)
    {
        // Mobile app sometimes needs a simple list for dropdowns.
        // When paginate=false is provided, return a lightweight list instead of DataTables rows.
        $paginateParam = $request->query('paginate');
        $paginateIsExplicitlyFalse = $paginateParam !== null
            && filter_var($paginateParam, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) === false;

        if ($paginateIsExplicitlyFalse) {
            $customers = Customer::where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'phone_number', 'email']);

            return response()->json([
                'success' => true,
                'data' => $customers,
            ]);
        }

        $request = $this->prepareRequest($request);

        // Delegate to web controller's customerData method
        $webController = new WebCustomerController();
        return $webController->customerData($request);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'customer_name' => 'required',
            'customer_group_id' => 'required',
            'phone_number' => [
                'required',
                'max:255',
                Rule::unique('customers')->where(function ($query) {
                    return $query->where('is_active', 1);
                }),
            ],
        ], [
            'phone_number.unique' => 'This phone number is already registered.',
        ]);

        try {
            $data = $request->all();
            $data['is_active'] = true;
            $data['name'] = $data['customer_name'];

            // Handle user creation if needed (simplified for mobile, assuming mainly customer creation)
            if (isset($data['user'])) {
                $this->validate($request, [
                    'name' => [
                        'max:255',
                        Rule::unique('users')->where(function ($query) {
                            return $query->where('is_deleted', false);
                        }),
                    ],
                    'email' => [
                        'email',
                        'max:255',
                        Rule::unique('users')->where(function ($query) {
                            return $query->where('is_deleted', false);
                        }),
                    ],
                    'password' => 'required|min:4',
                ]);

                $data['phone'] = $data['phone_number'];
                $data['role_id'] = 5; // Customer role
                $data['is_deleted'] = false;
                $data['password'] = bcrypt($data['password']);
                $user = User::create($data);
                $data['user_id'] = $user->id;
            }

            $customer = Customer::create($data);

            // Handle custom fields if any (simplified)

            return response()->json([
                'success' => true,
                'message' => 'Customer created successfully',
                'data' => $customer
            ], 201);

        } catch (\Exception $e) {
            Log::error('Customer create error', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to create customer: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getCustomerGroups()
    {
        try {
            $groups = CustomerGroup::where('is_active', true)
                ->select('id', 'name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $groups
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch customer groups'
            ], 500);
        }
    }

    public function show($id)
    {
        $customer = Customer::find($id);
        if (!$customer) {
            return response()->json(['success' => false, 'message' => 'Customer not found'], 404);
        }
        return response()->json(['success' => true, 'data' => $customer]);
    }
}


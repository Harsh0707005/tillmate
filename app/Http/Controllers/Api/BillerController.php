<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Biller;
use Illuminate\Http\Request;

class BillerController extends Controller
{
    /**
     * Return billers list for mobile dropdowns and basic API usage.
     * Supports paginate=false to return full list without DataTables formatting.
     */
    public function index(Request $request)
    {
        $paginateParam = $request->query('paginate');
        $paginateIsExplicitlyFalse = $paginateParam !== null
            && filter_var($paginateParam, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) === false;

        if ($paginateIsExplicitlyFalse) {
            $billers = Biller::where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'company_name', 'email', 'phone_number']);

            return response()->json([
                'success' => true,
                'data' => $billers,
            ]);
        }

        // Default: same as paginate=false for now (mobile use case)
        $billers = Biller::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'company_name', 'email', 'phone_number']);

        return response()->json([
            'success' => true,
            'data' => $billers,
        ]);
    }
}


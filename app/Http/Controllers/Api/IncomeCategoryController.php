<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IncomeCategory;
use Illuminate\Http\Request;

class IncomeCategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = IncomeCategory::where('is_active', true)->get();

        $data = [];
        foreach ($categories as $category) {
            $data[] = [
                'id' => $category->id,
                'name' => $category->name,
                'code' => $category->code,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}

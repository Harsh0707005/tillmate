<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PosSetting;
use App\Models\GeneralSetting;

class SettingController extends Controller
{
    public function posSetting()
    {
        $lims_pos_setting_data = PosSetting::latest()->first();
        return response()->json([
            'success' => true,
            'data' => $lims_pos_setting_data
        ]);
    }

    public function posSettingStore(Request $request)
    {
        $data = $request->all();
        $pos_setting = PosSetting::firstOrNew(['id' => 1]);
        $pos_setting->id = 1;
        $pos_setting->customer_id = $data['customer_id'];
        $pos_setting->warehouse_id = $data['warehouse_id'];
        $pos_setting->biller_id = $data['biller_id'];
        $pos_setting->product_number = $data['product_number'];
        $pos_setting->payment_options = $data['payment_options'] ?? 'Cash';
        $pos_setting->save();

        return response()->json(['message' => 'POS setting updated successfully']);
    }

    public function generalSettingStore(Request $request)
    {
        // Implementation for general setting store if needed
        return response()->json(['message' => 'General setting updated successfully']);
    }
}

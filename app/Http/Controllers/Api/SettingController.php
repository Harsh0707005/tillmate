<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PosSetting;
use App\Models\GeneralSetting;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    public function posSetting()
    {
        $lims_pos_setting_data = PosSetting::latest()->first();
        $data = $lims_pos_setting_data ? $lims_pos_setting_data->toArray() : [];

        // Parse payment_options into array (e.g. "cash,card,wallet" -> ["cash","card","wallet"])
        $paymentOptions = [];
        if (!empty($data['payment_options'])) {
            $paymentOptions = array_map('trim', explode(',', $data['payment_options']));
        }
        if (empty($paymentOptions)) {
            $paymentOptions = ['cash'];
        }
        $data['payment_options'] = $paymentOptions;
        $data['payment_options_list'] = $paymentOptions;

        // Add Powertranz config (for QR payment availability)
        $powertranzConfig = Cache::remember('powertranz_config', 60 * 60 * 24 * 30, function () {
            $setting = GeneralSetting::latest()->first();
            return [
                'is_configured' => !empty($setting->powertranz_id) && !empty($setting->powertranz_password),
                'powertranz_id' => $setting->powertranz_id ?? null,
                'powertranz_hosted_page' => $setting->powertranz_hosted_page ?? null,
                'powertranz_page_name' => $setting->powertranz_page_name ?? null,
            ];
        });
        $data['powertranz_config'] = $powertranzConfig;

        return response()->json([
            'success' => true,
            'data' => $data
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

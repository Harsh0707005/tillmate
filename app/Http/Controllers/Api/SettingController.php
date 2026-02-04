<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PosSetting;
use App\Models\GeneralSetting;
use App\Models\MailSetting;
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

    /**
     * Store mail settings (for mobile app). Accepts JSON.
     * When password is empty and record exists, keeps existing password.
     * Password is required when creating new settings.
     */
    public function mailSettingStore(Request $request)
    {
        $mail_setting = MailSetting::latest()->first();
        $isNew = !$mail_setting;
        if (!$mail_setting) {
            $mail_setting = new MailSetting;
        }

        $rules = [
            'driver' => 'required|string|max:50',
            'host' => 'required|string|max:255',
            'port' => 'required|string|max:20',
            'from_address' => 'required|email',
            'from_name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'encryption' => 'required|string|max:50',
        ];
        if ($isNew) {
            $rules['password'] = 'required|string|min:1';
        }
        $request->validate($rules);

        $mail_setting->driver = $request->driver;
        $mail_setting->host = $request->host;
        $mail_setting->port = $request->port;
        $mail_setting->from_address = $request->from_address;
        $mail_setting->from_name = $request->from_name;
        $mail_setting->username = $request->username;
        $mail_setting->encryption = $request->encryption;

        $password = $request->input('password');
        if (!empty(trim((string) $password))) {
            $mail_setting->password = trim($password);
        }

        $mail_setting->save();

        return response()->json([
            'success' => true,
            'message' => 'Mail settings updated successfully',
        ]);
    }
}

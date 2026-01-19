<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\CustomerGroup;
use App\Models\Warehouse;
use App\Models\Biller;
use App\Models\Account;
use App\Models\Currency;
use App\Models\Tax;
use App\Models\ExternalService;
use App\Models\PosSetting;
use App\Models\MailSetting;
use App\Models\GeneralSetting;
use App\Models\HrmSetting;
use App\Models\RewardPointSetting;
use App\Models\SmsTemplate;
use App\Services\SmsService;
use Session;
use DB;
use ZipArchive;
use Twilio\Rest\Client;
use Clickatell\Rest;
use Clickatell\ClickatellException;
use Spatie\Permission\Models\Role;
use Auth;

class SettingController extends Controller
{
    use \App\Traits\CacheForget;
    use \App\Traits\TenantInfo;
    private $_smsService;

    public function __construct(SmsService $smsService)
    {
        $this->_smsService = $smsService;
    }

    public function superadminGeneralSetting()
    {
        $lims_general_setting_data = GeneralSetting::latest()->first();
        $payment_gateways = DB::table('external_services')->where('type', 'payment')->get();
        return view('landlord.general_setting', compact('lims_general_setting_data', 'payment_gateways'));
    }

    public function superadminGeneralSettingStore(Request $request)
    {
        if(!env('USER_VERIFIED'))
            return redirect()->back()->with('not_permitted', __('db.This feature is disable for demo!'));

        $this->validate($request, [
            'site_logo' => 'image|mimes:jpg,jpeg,png,gif|max:100000',
            'og_image' => 'image|mimes:jpg,jpeg,png|max:100000',
        ]);

        $data = $request->except('site_logo');
        if (isset($data['is_rtl']))
            $data['is_rtl'] = true;
        else
            $data['is_rtl'] = false;

        if(!isset($data['disable_frontend_signup'])){
            $data['disable_frontend_signup'] = 0;
        }

        $general_setting = GeneralSetting::latest()->first();
        $general_setting->id = 1;
        $general_setting->site_title = $data['site_title'];
        $general_setting->is_rtl = $data['is_rtl'];
        $general_setting->phone = $data['phone'];
        $general_setting->email = $data['email'];
        $general_setting->free_trial_limit = $data['free_trial_limit'];
        $general_setting->date_format = $data['date_format'];
        $general_setting->dedicated_ip = $data['dedicated_ip'];
        $general_setting->currency = $data['currency'];
        $general_setting->disable_frontend_signup = $data['disable_frontend_signup'];
        $general_setting->theme_color = $data['theme_color'];
        $general_setting->developed_by = $data['developed_by'];
        $logo = $request->site_logo;
        $general_setting->meta_title = $data['meta_title'];
        $general_setting->meta_description = $data['meta_description'];
        $general_setting->og_title = $data['og_title'];
        $general_setting->og_description = $data['og_description'];
        $general_setting->chat_script = $data['chat_script'];
        $general_setting->ga_script = $data['ga_script'];
        $general_setting->fb_pixel_script = $data['fb_pixel_script'];
        $og_image = $request->og_image;
        if ($logo) {
            $this->fileDelete('landlord/images/logo/', $general_setting->site_logo);

            $ext = pathinfo($logo->getClientOriginalName(), PATHINFO_EXTENSION);
            $logoName = date("Ymdhis") . '.' . $ext;
            $logo->move(public_path('landlord/images/logo'), $logoName);
            $general_setting->site_logo = $logoName;
        }
        if ($og_image) {
            $this->fileDelete('landlord/images/og-image/', $general_setting->og_image);

            $ext = pathinfo($og_image->getClientOriginalName(), PATHINFO_EXTENSION);
            $og_image_name = date("Ymdhis") . '.' . $ext;
            $og_image->move(public_path('landlord/images/og-image/'), $og_image_name);
            $general_setting->og_image = $og_image_name;
        }
        $this->cacheForget('general_setting');
        $general_setting->save();

        /////////////////////////Start payment gateway saved in landlord external_services table////////////////////
        // Fetch all payment gateways from the database
        $gateways = DB::table('external_services')->where('type', 'payment')->get();

        // Get inputs
        $pgs = $request->input('pg_name', []); // Payment gateway names
        $actives = $request->input('active', []); // Active status for each gateway

        foreach ($pgs as $index => $pg) {
            $gateway = $gateways->where('name', $pg)->first();

            if (!$gateway) {
                continue; // Skip if gateway not found
            }

            // Update the `details` field
            $lines = explode(';', $gateway->details);
            $keys = explode(',', $lines[0]);
            $vals = [];
            foreach ($keys as $key) {
                $para = $pg . '_' . str_replace(' ', '_', $key);
                $val = $request->$para ?? ''; // Default to empty string if null
                array_push($vals, $val);
            }
            $lines[1] = implode(',', $vals);
            $details = $lines[0] . ';' . $lines[1];

            // Update the gateway in the database
            DB::table('external_services')
                ->where('name', $pg)
                ->update([
                    'details' => $details,
                    'active' => $actives[$index] ?? 1,
                ]);
        }
        /////////////////////////End payment gateway saved in external_services table////////////////////

        return redirect()->back()->with('message', __('db.Data updated successfully'));
    }

    public function superadminMailSetting()
    {
        $mail_setting_data = MailSetting::latest()->first();
        return view('landlord.mail_setting', compact('mail_setting_data'));
    }

    public function superadminMailSettingStore(Request $request)
    {
        if(!env('USER_VERIFIED'))
            return redirect()->back()->with('not_permitted', __('db.This feature is disable for demo!'));

        $data = $request->all();
        $mail_setting = MailSetting::latest()->first();
        if(!$mail_setting)
            $mail_setting = new MailSetting;
        $mail_setting->driver = $data['driver'];
        $mail_setting->host = $data['host'];
        $mail_setting->port = $data['port'];
        $mail_setting->from_address = $data['from_address'];
        $mail_setting->from_name = $data['from_name'];
        $mail_setting->username = $data['username'];
        $mail_setting->password = trim($data['password']);
        $mail_setting->encryption = $data['encryption'];
        $mail_setting->save();
        return redirect()->back()->with('message', __('db.Data updated successfully'));
    }

    public function emptyDatabase()
    {
        if(!env('USER_VERIFIED'))
            return redirect()->back()->with('not_permitted', __('db.This feature is disable for demo!'));
        //clearing all the cached queries
        $this->cacheForget('biller_list');
        $this->cacheForget('brand_list');
        $this->cacheForget('category_list');
        $this->cacheForget('coupon_list');
        $this->cacheForget('customer_list');
        $this->cacheForget('customer_group_list');
        $this->cacheForget('product_list');
        $this->cacheForget('product_list_with_variant');
        $this->cacheForget('warehouse_list');
        $this->cacheForget('tax_list');
        $this->cacheForget('currency');
        $this->cacheForget('general_setting');
        $this->cacheForget('pos_setting');
        $this->cacheForget('user_role');
        $this->cacheForget('permissions');
        $this->cacheForget('role_has_permissions');
        $this->cacheForget('role_has_permissions_list');

        $tables = DB::select('SHOW TABLES');
        if(!config('database.connections.saleprosaas_landlord'))
            $database_name = env('DB_DATABASE');
        else
            $database_name = env('DB_PREFIX').$this->getTenantId();
        $str = 'Tables_in_'.$database_name;
        foreach ($tables as $table) {
            if($table->$str != 'accounts' && $table->$str != 'general_settings' && $table->$str != 'hrm_settings' && $table->$str != 'languages' && $table->$str != 'migrations' && $table->$str != 'password_resets' && $table->$str != 'permissions' && $table->$str != 'pos_setting' && $table->$str != 'roles' && $table->$str != 'role_has_permissions' && $table->$str != 'users' && $table->$str != 'currencies' && $table->$str != 'reward_point_settings' && $table->$str != 'ecommerce_settings' && $table->$str != 'external_services' && $table->$str != 'translations' && $table->$str != 'invoice_settings') {
                DB::table($table->$str)->truncate();
            }
        }
        return redirect()->back()->with('message', __('db.Database cleared successfully'));
    }

    public function generalSetting()
    {
        $lims_general_setting_data = GeneralSetting::latest()->first();
        $lims_account_list = Account::where('is_active', true)->get();
        $lims_currency_list = Currency::get();
        $zones_array = array();
        $timestamp = time();

        if(!config('database.connections.saleprosaas_landlord'))
            $installUrl = config('app.url');
        else
            $installUrl = "https://" .$this->getTenantId().'.'.env('CENTRAL_DOMAIN');

        foreach(timezone_identifiers_list() as $key => $zone) {
            date_default_timezone_set($zone);
            $zones_array[$key]['zone'] = $zone;
            $zones_array[$key]['diff_from_GMT'] = 'UTC/GMT ' . date('P', $timestamp);
        }
        return view('backend.setting.general_setting', compact('installUrl','lims_general_setting_data', 'lims_account_list', 'zones_array', 'lims_currency_list'));
    }

    public function generalSettingStore(Request $request)
    {
        if(!env('USER_VERIFIED'))
            return redirect()->back()->with('not_permitted', __('db.This feature is disable for demo!'));

        $this->validate($request, [
            'site_logo' => 'image|mimes:jpg,jpeg,png,gif|max:100000',
        ]);

        $data = $request->except('site_logo');
        // return $data;
        //writting timezone info in .env file
        $path = app()->environmentFilePath();
        $searchArray = array('APP_TIMEZONE='.env('APP_TIMEZONE'));
        $replaceArray = array('APP_TIMEZONE='.$data['timezone']);

        file_put_contents($path, str_replace($searchArray, $replaceArray, file_get_contents($path)));

        if(isset($data['is_rtl']))
            $data['is_rtl'] = true;
        else
            $data['is_rtl'] = false;

        $general_setting = GeneralSetting::latest()->first();
        $general_setting->id = 1;
        $general_setting->site_title = $data['site_title'];
        $general_setting->is_rtl = $data['is_rtl'];
        if(isset($data['is_zatca'])) {
            $general_setting->is_zatca = true;
        }
        else
            $general_setting->is_zatca = false;
        $general_setting->company_name = $data['company_name'];
        $general_setting->vat_registration_number = $data['vat_registration_number'];
        $general_setting->currency = $data['currency'];
        $general_setting->currency_position = $data['currency_position'];
        $general_setting->decimal = $data['decimal'];
        $general_setting->staff_access = $data['staff_access'];
        $general_setting->without_stock = $data['without_stock'];
        $general_setting->is_packing_slip = $data['is_packing_slip'];
        $general_setting->date_format = $data['date_format'];
        $general_setting->developed_by = $data['developed_by'];
        $general_setting->invoice_format = $data['invoice_format'];
        $general_setting->state = $data['state'] ?? null;
        $general_setting->expiry_type = $data['expiry_type'];
        $general_setting->expiry_value = $data['expiry_value'];
        $general_setting->app_key = $data['app_key'];
        $general_setting->powertranz_id = $data['powertranz_id'] ?? null;
        $general_setting->powertranz_password = $data['powertranz_password'] ?? null;
        $general_setting->powertranz_hosted_page = $data['powertranz_hosted_page'] ?? null;
        $general_setting->powertranz_page_name = $data['powertranz_page_name'] ?? null;
        $general_setting->powertranz_details = $data['powertranz_details'] ?? null;
        $general_setting->default_tax_rate = $data['default_tax_rate'] ?? 0;
        $general_setting->default_discount_type = $data['default_discount_type'] ?? 'Flat';
        $general_setting->default_discount_value = $data['default_discount_value'] ?? 0;

        $logo = $request->site_logo;
        if ($logo) {
            $this->fileDelete('logo/', $general_setting->site_logo);

            $ext = pathinfo($logo->getClientOriginalName(), PATHINFO_EXTENSION);
            $logoName = date("Ymdhis") . '.' . $ext;
            $logo->move(public_path('logo'), $logoName);
            $general_setting->site_logo = $logoName;
        }
        $general_setting->save();
        cache()->forget('general_setting');
        cache()->forget('powertranz_config'); // Clear Powertranz config cache when settings are updated

        return redirect()->back()->with('message', __('db.Data updated successfully'));
    }

    public function rewardPointSetting()
    {
        $lims_reward_point_setting_data = RewardPointSetting::latest()->first();
        return view('backend.setting.reward_point_setting', compact('lims_reward_point_setting_data'));
    }

    public function rewardPointSettingStore(Request $request)
    {
        $data = $request->all();
        if(isset($data['is_active']))
            $data['is_active'] = true;
        else
            $data['is_active'] = false;
        $lims_reward_point_data = RewardPointSetting::latest()->first();
        if($lims_reward_point_data)
            $lims_reward_point_data->update($data);
        else
            RewardPointSetting::create($data);
        return redirect()->back()->with('message', __('db.Reward point setting updated successfully'));
    }

    public function backup()
    {
        if(!env('USER_VERIFIED'))
            return redirect()->back()->with('not_permitted', __('db.This feature is disable for demo!'));

        // Database configuration
        $host = env('DB_HOST');
        $username = env('DB_USERNAME');
        $password = env('DB_PASSWORD');
        if(!config('database.connections.saleprosaas_landlord'))
            $database_name = env('DB_DATABASE');
        else
            $database_name = env('DB_PREFIX').$this->getTenantId();

        // Get connection object and set the charset
        $conn = mysqli_connect($host, $username, $password, $database_name);
        $conn->set_charset("utf8");


        // Get All Table Names From the Database
        $tables = array();
        $sql = "SHOW TABLES";
        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_row($result)) {
            $tables[] = $row[0];
        }

        $sqlScript = "";
        foreach ($tables as $table) {

            // Prepare SQLscript for creating table structure
            $query = "SHOW CREATE TABLE $table";
            $result = mysqli_query($conn, $query);
            $row = mysqli_fetch_row($result);

            $sqlScript .= "\n\n" . $row[1] . ";\n\n";


            $query = "SELECT * FROM $table";
            $result = mysqli_query($conn, $query);

            $columnCount = mysqli_num_fields($result);

            // Prepare SQLscript for dumping data for each table
            for ($i = 0; $i < $columnCount; $i ++) {
                while ($row = mysqli_fetch_row($result)) {
                    $sqlScript .= "INSERT INTO $table VALUES(";
                    for ($j = 0; $j < $columnCount; $j ++) {
                        if (isset($row[$j])) {
                            $sqlScript .= '"' . $row[$j] . '"';
                        } else {
                            $sqlScript .= '""';
                        }
                        if ($j < ($columnCount - 1)) {
                            $sqlScript .= ',';
                        }
                    }
                    $sqlScript .= ");\n";
                }
            }

            $sqlScript .= "\n";
        }

        if(!empty($sqlScript))
        {
            // Save the SQL script to a backup file
            $backup_file_name = public_path().'/'.$database_name . '_backup_' . time() . '.sql';
            //return $backup_file_name;
            $fileHandler = fopen($backup_file_name, 'w+');
            $number_of_lines = fwrite($fileHandler, $sqlScript);
            fclose($fileHandler);

            $zip = new ZipArchive();
            $zipFileName = $database_name . '_backup_' . time() . '.zip';
            $zip->open(public_path() . '/' . $zipFileName, ZipArchive::CREATE);
            $zip->addFile($backup_file_name, $database_name . '_backup_' . time() . '.sql');
            $zip->close();

            // Download the SQL backup file to the browser
            /*header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename=' . basename($backup_file_name));
            header('Content-Transfer-Encoding: binary');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($backup_file_name));
            ob_clean();
            flush();
            readfile($backup_file_name);
            exec('rm ' . $backup_file_name); */
        }
        return redirect('' . $zipFileName);
    }

    public function changeTheme($theme)
    {
        $lims_general_setting_data = GeneralSetting::latest()->first();
        $lims_general_setting_data->theme = $theme;
        $lims_general_setting_data->save();
    }

    public function mailSetting()
    {
        $mail_setting_data = MailSetting::latest()->first();
        return view('backend.setting.mail_setting', compact('mail_setting_data'));
    }

    public function mailSettingStore(Request $request)
    {
        if(!env('USER_VERIFIED'))
            return redirect()->back()->with('not_permitted', __('db.This feature is disable for demo!'));

        $data = $request->all();
        $mail_setting = MailSetting::latest()->first();
        if(!$mail_setting)
            $mail_setting = new MailSetting;
        $mail_setting->driver = $data['driver'];
        $mail_setting->host = $data['host'];
        $mail_setting->port = $data['port'];
        $mail_setting->from_address = $data['from_address'];
        $mail_setting->from_name = $data['from_name'];
        $mail_setting->username = $data['username'];
        $mail_setting->password = trim($data['password']);
        $mail_setting->encryption = $data['encryption'];
        $mail_setting->save();
        return redirect()->back()->with('message', __('db.Data updated successfully'));
    }

    public function smsSetting()
    {
        $settings = ExternalService::all();
        $tonkra = [];
        $revesms = [];
        $bdbulksms = [];
        $twilio = [];
        $clickatell = [];

        foreach($settings as $setting)
        {
                if($setting->name == 'tonkra'){
                    $tonkra['sms_id'] = $setting->id ?? '';
                    $tonkra['active'] = $setting->active ?? '';
                    $tonkra['details'] = json_decode($setting->details) ?? '';
                }

                if($setting->name == 'revesms'){
                    $revesms['sms_id'] = $setting->id ?? '';
                    $revesms['active'] = $setting->active ?? '';
                    $revesms['details'] = json_decode($setting->details) ?? '';
                }

                if($setting->name == 'bdbulksms'){
                    $bdbulksms['sms_id'] = $setting->id ?? '';
                    $bdbulksms['active'] = $setting->active ?? '';
                    $bdbulksms['details'] = json_decode($setting->details) ?? '';
                }

                if($setting->name == 'twilio'){
                    $twilio['sms_id'] = $setting->id ?? '';
                    $twilio['active'] = $setting->active ?? '';
                    $twilio['details'] = json_decode($setting->details) ?? '';
                }

                if($setting->name == 'clickatell'){
                    $clickatell['sms_id'] = $setting->id ?? '';
                    $clickatell['active'] = $setting->active ?? '';
                    $clickatell['details'] = json_decode($setting->details) ?? '';
                }

        }

        $tonkra['sms_id']       = $tonkra['sms_id'] ?? '';
        $tonkra['active']       = $tonkra['active'] ?? '';
        $tonkra['api_token']    = $tonkra['details']->api_token  ?? '';
        $tonkra['recipent']     = $tonkra['details']->recipent  ?? '';
        $tonkra['sender_id']    = $tonkra['details']->sender_id  ?? '';

        $revesms['sms_id']      = $revesms['sms_id'] ?? '';
        $revesms['active']      = $revesms['active'] ?? '';
        $revesms['apikey']      = $revesms['details']->apikey  ?? '';
        $revesms['secretkey']   = $revesms['details']->secretkey  ?? '';
        $revesms['callerID']    = $revesms['details']->callerID  ?? '';

        $bdbulksms['sms_id']    = $bdbulksms['sms_id'] ?? '';
        $bdbulksms['active']    = $bdbulksms['active'] ?? '';
        $bdbulksms['token']     = $bdbulksms['details']->token   ?? '';

        $twilio['sms_id']       = $twilio['sms_id'] ?? '';
        $twilio['active']       = $twilio['active'] ?? '';
        $twilio['account_sid']  = $twilio['details']->account_sid  ?? '';
        $twilio['auth_token']   = $twilio['details']->auth_token  ?? '';
        $twilio['twilio_number']= $twilio['details']->twilio_number  ?? '';

        $clickatell['sms_id']   = $clickatell['sms_id'] ?? '';
        $clickatell['active']   = $clickatell['active'] ?? '';
        $clickatell['api_key']  = $clickatell['details']->api_key ?? '';

        return view('backend.setting.sms_setting',compact('tonkra','twilio','clickatell','revesms','bdbulksms'));
    }

    public function smsSettingStore(Request $request)
    {
        if(!env('USER_VERIFIED'))
            return redirect()->back()->with('not_permitted', __('db.This feature is disable for demo!'));

        $data = $request->all();

        $data['active'] = $data['active'] ?? 0;
        $tonkra = [];
        $revesms = [];
        $bdbulksms = [];
        $twilio = [];
        $clickatell = [];

        if($data['gateway'] == 'revesms'){
            $revesms['apikey'] = $data['apikey'] ;
            $revesms['secretkey'] = $data['secretkey'] ;
            $revesms['callerID'] = $data['callerID'];
            $data['details'] = json_encode($revesms);
        }

        if($data['gateway'] == 'bdbulksms'){
            $bdbulksms['token'] = $data['token'] ;
            $data['details'] = json_encode($bdbulksms);
        }

        if($data['gateway'] == 'twilio'){
            $twilio['account_sid'] = $data['account_sid'] ;
            $twilio['auth_token'] = $data['auth_token'] ;
            $twilio['twilio_number'] = $data['twilio_number'] ;
            $data['details'] = json_encode($twilio);
        }

        if($data['gateway'] == 'tonkra'){
            $tonkra['api_token'] = $data['api_token'];
            $tonkra['sender_id'] = $data['sender_id'];
            $data['details'] = json_encode($tonkra);
        }

        if($data['gateway'] == 'clickatell'){
            $clickatell['api_key'] = $data['api_key'];
            $data['details'] = json_encode($clickatell);
        }
        if (isset($data['active']) && $data['active'] == true) {
            ExternalService::where('type','sms')
                            ->where('active', true)
                            ->update(['active' => false]);
        }
        ExternalService::updateOrCreate(
            [
                'name' => $data['gateway']
            ],
            [
            'name' => $data['gateway'],
            'type' => $data['type'],
            'details' => $data['details'],
            'active' => $data['active']
            ]
        );

        return redirect()->back()->with('message', __('db.Data updated successfully'));
    }

    public function createSms()
    {
        $lims_customer_list = Customer::where('is_active', true)->get();
        $smsTemplates = SmsTemplate::all();
        // dd($smsTemplates);
        return view('backend.setting.create_sms', compact('lims_customer_list','smsTemplates'));
    }

    public function sendSms(Request $request)
    {
        $data = $request->all();

        $smsProvider = ExternalService::where('active',true)->where('type','sms')->first();

        $smsData['sms_provider_name'] = $smsProvider->name;
        $smsData['details'] = $smsProvider->details;
        $smsData['message'] = $data['message'];
        $smsData['recipent'] = $data['mobile'];
        $numbers = explode(",", $data['mobile']);
        $smsData['numbers'] = $numbers;

        $this->_smsService->initialize($smsData);

        return redirect()->back()->with('message', __('db.SMS sent successfully'));

    }

    public function processSmsData($templateId, $customerId, $referenceNo)
    {
        $smsData = [];

        $smsTemplate = SmsTemplate::find($templateId);
        $template = $smsTemplate['content'];

        $customer = Customer::find($customerId);
        $customerName = $customer['name'];

        $smsData['message'] = $this->replacePlaceholders($template, $customerName, $referenceNo);

        $smsProvider = ExternalService::where('active',true)->where('type','sms')->first();
        $smsData['sms_provider_name'] = $smsProvider->name;
        $smsData['details'] = $smsProvider->details;

        return $smsData;
    }

    public function replacePlaceholders($template, $customerName, $referenceNo) {
        // Check for the presence of the [customer] placeholder in the template
        if (strpos($template, '[customer]') !== false) {
            // Replace [customer] with the value of $customerName
            $template = str_replace('[customer]', $customerName, $template);
        }

        // Check for the presence of the [reference] placeholder in the template
        if (strpos($template, '[reference]') !== false) {
            // Replace [reference] with the value of $referenceNo
            $template = str_replace('[reference]', $referenceNo, $template);
        }

        // Return the modified template with the placeholders replaced (if found)
        return $template;
    }

    public function gateway()
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('payment_gateway_setting')) {
            return redirect('/dashboard')
                ->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $payment_gateways = DB::table('external_services')->where('type','payment')->get();

        return view ('backend.setting.payment-gateways', compact('payment_gateways'));
    }

    public function gatewayUpdate(Request $request)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('payment_gateway_setting')) {
            return redirect('/dashboard')
                ->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        if (!env('USER_VERIFIED')) {
            Session::flash('message', 'This feature is disabled for demo!');
            Session::flash('type', 'error');
            return redirect()->back();
        }

        // Fetch all payment gateways from the database
        $gateways = DB::table('external_services')->where('type', 'payment')->get();

        // Define all possible modules (e.g., "pos", "ecommerce")
        $allModules = ['pos', 'ecommerce'];

        // Get inputs
        $pgs = $request->input('pg_name', []); // Payment gateway names
        $actives = $request->input('active', []); // Active status for each gateway
        $moduleStatuses = $request->input('module_status', []); // Module status (multi-select)

        foreach ($pgs as $index => $pg) {
            $gateway = $gateways->where('name', $pg)->first();

            if (!$gateway) {
                continue; // Skip if gateway not found
            }

            // Update the `details` field
            $lines = explode(';', $gateway->details);
            $keys = explode(',', $lines[0]);
            $vals = [];
            foreach ($keys as $key) {
                $para = $pg . '_' . str_replace(' ', '_', $key);
                $val = $request->$para ?? ''; // Default to empty string if null
                array_push($vals, $val);
            }
            $lines[1] = implode(',', $vals);
            $details = $lines[0] . ';' . $lines[1];

            // Update `module_status` field
            $selectedModules = $moduleStatuses[$index] ?? []; // Selected modules for this gateway
            $selectedModules = is_array($selectedModules) ? $selectedModules : [$selectedModules];

            // Create a status array with all modules
            $moduleStatusArray = [];
            foreach ($allModules as $module) {
                $moduleStatusArray[$module] = in_array($module, $selectedModules);
            }

            $moduleStatusJson = json_encode($moduleStatusArray);

            // Update the gateway in the database
            DB::table('external_services')
                ->where('name', $pg)
                ->update([
                    'details' => $details,
                    'module_status' => $moduleStatusJson,
                    'active' => $actives[$index] ?? 1, // Default to active if not set
                ]);
        }

        Session::flash('message', 'Payment gateways updated successfully.');
        Session::flash('type', 'success');

        return redirect()->back();
    }

    public function hrmSetting()
    {
        $lims_hrm_setting_data = HrmSetting::latest()->first();
        return view('backend.setting.hrm_setting', compact('lims_hrm_setting_data'));
    }

    public function hrmSettingStore(Request $request)
    {
        $data = $request->all();
        $lims_hrm_setting_data = HrmSetting::firstOrNew(['id' => 1]);
        $lims_hrm_setting_data->checkin = $data['checkin'];
        $lims_hrm_setting_data->checkout = $data['checkout'];
        $lims_hrm_setting_data->save();
        return redirect()->back()->with('message', __('db.Data updated successfully'));

    }
    public function posSetting()
    {
        $lims_customer_list = Customer::where('is_active', true)->get();
        $lims_warehouse_list = Warehouse::where('is_active', true)->get();
        $lims_biller_list = Biller::where('is_active', true)->get();
        $lims_pos_setting_data = PosSetting::latest()->first();

        if($lims_pos_setting_data)
            $options = explode(',', $lims_pos_setting_data->payment_options);
        else
            $options = [];

        return view('backend.setting.pos_setting', compact('lims_customer_list', 'lims_warehouse_list', 'lims_biller_list', 'lims_pos_setting_data','options'));
    }

    public function posSettingStore(Request $request)
    {
        if(!env('USER_VERIFIED'))
            return redirect()->back()->with('not_permitted', __('db.This feature is disable for demo!'));

        $data = $request->all();

        // Check if 'options' is set and validate its uniqueness
        if (isset($data['options'])) {
            // Remove duplicates from the input array
            $uniqueOptions = array_unique($data['options']);

            if (count($uniqueOptions) !== count($data['options'])) {
                return redirect()->back()->with('not_permitted', __('db.Payment options must be unique'));
            }

            $options = implode(',', $uniqueOptions);
        } else {
            $options = '"none"';
        }

        $pos_setting = PosSetting::firstOrNew(['id' => 1]);
        $pos_setting->id = 1;
        $pos_setting->customer_id = $data['customer_id'] ?? null;
        $pos_setting->warehouse_id = $data['warehouse_id'] ?? null;
        $pos_setting->biller_id = $data['biller_id'] ?? null;
        $pos_setting->product_number = $data['product_number'] ?? null;
        $pos_setting->payment_options = $options;
        // Use existing values if not provided (for backward compatibility)
        $pos_setting->invoice_option = $data['invoice_size'] ?? $pos_setting->invoice_option ?? 'A4';
        $pos_setting->thermal_invoice_size = $data['thermal_invoice_size'] ?? $pos_setting->thermal_invoice_size ?? null;

        if(!isset($data['keybord_active']))
            $pos_setting->keybord_active = false;
        else
            $pos_setting->keybord_active = true;
        if(!isset($data['is_table']))
            $pos_setting->is_table = false;
        else
            $pos_setting->is_table = true;
        if(!isset($data['send_sms']))
            $pos_setting->send_sms = false;
        else
            $pos_setting->send_sms = true;
        $pos_setting->save();
        cache()->forget('pos_setting');
        return redirect()->back()->with('message', __('db.POS setting updated successfully'));
    }

    public function accountSetting()
    {
        $lims_general_setting_data = GeneralSetting::latest()->first();
        $lims_account_list = Account::where('is_active', true)->get();
        $lims_currency_list = Currency::get();
        $zones_array = array();
        $timestamp = time();

        if(!config('database.connections.saleprosaas_landlord'))
            $installUrl = config('app.url');
        else
            $installUrl = "https://" .$this->getTenantId().'.'.env('CENTRAL_DOMAIN');

        foreach(timezone_identifiers_list() as $key => $zone) {
            date_default_timezone_set($zone);
            $zones_array[$key]['zone'] = $zone;
            $zones_array[$key]['diff_from_GMT'] = 'UTC/GMT ' . date('P', $timestamp);
        }

        // Get tenant subscription data for trial/subscription status
        $tenant = null;
        $package = null;
        $isOnTrial = false;
        $trialDaysRemaining = null;
        $trialEndsAt = null;
        $hasActiveSubscription = false;
        $availablePackages = collect();

        if(config('database.connections.saleprosaas_landlord') && function_exists('tenant') && tenant()) {
            try {
                $tenant = tenant();

                // Get package information
                $packageId = $tenant->package_id ?? $lims_general_setting_data->package_id ?? null;
                if ($packageId) {
                    $package = \App\Models\landlord\Package::on('saleprosaas_landlord')->find($packageId);

                    // Determine trial status:
                    // 1) Package marked as free trial, OR
                    // 2) Tenant has a future expiry date and no paid subscription yet
                    if ($tenant->expiry_date) {
                        $expiryDate = \Carbon\Carbon::parse($tenant->expiry_date);
                        $now = \Carbon\Carbon::now();

                        if ($expiryDate->isFuture()) {
                            $trialDaysRemaining = max(0, $now->diffInDays($expiryDate, false));
                            $trialEndsAt = $expiryDate;
                        }
                    }

                    if (
                        ($package && $package->is_free_trial && ($trialDaysRemaining === null || $trialDaysRemaining >= 0))
                        || (
                            isset($trialDaysRemaining) && $trialDaysRemaining !== null && $trialDaysRemaining >= 0
                            && (empty($tenant->stripe_subscription_id) || empty($tenant->stripe_status) || $tenant->stripe_status === 'trialing')
                        )
                    ) {
                        $isOnTrial = true;
                    }
                }

                // Check if has active Stripe subscription
                if ($tenant->stripe_subscription_id && in_array($tenant->stripe_status, ['active', 'trialing'])) {
                    $hasActiveSubscription = true;
                    $isOnTrial = false; // If they have active subscription, they're not on trial
                }

                // Get all available packages for upgrade selection (show all active packages for trial users)
                $availablePackages = \App\Models\landlord\Package::on('saleprosaas_landlord')
                    ->where('is_active', true)
                    ->orderBy('monthly_fee', 'asc')
                    ->get();

            } catch (\Exception $e) {
                \Log::error('Error fetching tenant subscription data: ' . $e->getMessage());
            }
        }

        return view('backend.setting.account_setting', compact(
            'installUrl',
            'lims_general_setting_data',
            'lims_account_list',
            'zones_array',
            'lims_currency_list',
            'tenant',
            'package',
            'isOnTrial',
            'trialDaysRemaining',
            'trialEndsAt',
            'hasActiveSubscription',
            'availablePackages'
        ));
    }

    /**
     * Check subscription status - used for polling after payment
     */
    public function checkSubscriptionStatus(Request $request)
    {
        try {
            if (!config('database.connections.saleprosaas_landlord') || !function_exists('tenant') || !tenant()) {
                return response()->json([
                    'hasActiveSubscription' => false,
                    'isOnTrial' => false,
                    'stripe_status' => null,
                ]);
            }

            $tenant = tenant();
            
            $hasActiveSubscription = false;
            $isOnTrial = false;
            
            // Check if has active Stripe subscription
            if ($tenant->stripe_subscription_id && in_array($tenant->stripe_status, ['active', 'trialing'])) {
                $hasActiveSubscription = true;
                if ($tenant->stripe_status === 'trialing') {
                    $isOnTrial = true;
                }
            }

            return response()->json([
                'hasActiveSubscription' => $hasActiveSubscription,
                'isOnTrial' => $isOnTrial,
                'stripe_status' => $tenant->stripe_status,
                'stripe_subscription_id' => $tenant->stripe_subscription_id,
                'package_id' => $tenant->package_id,
                'subscription_type' => $tenant->subscription_type,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error checking subscription status: ' . $e->getMessage());
            return response()->json([
                'hasActiveSubscription' => false,
                'isOnTrial' => false,
                'stripe_status' => null,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function businessSettings()
    {
        $lims_warehouse_all = Warehouse::where('is_active', true)->get();
        $currencies = Currency::where('is_active', true)->get();
        $general_setting = GeneralSetting::latest()->first();
        $taxes = Tax::where('is_active', true)->get();
        return view('backend.setting.business_setting', compact('lims_warehouse_all', 'currencies', 'general_setting', 'taxes'));
    }

    public function getStripeCardDetails(Request $request)
    {
        try {
            if(!config('database.connections.saleprosaas_landlord')) {
                return response()->json([
                    'error' => 'This feature is only available for SaaS tenants'
                ], 400);
            }

            // Get tenant information
            $tenantId = $this->getTenantId();
            $tenant = \App\Models\landlord\Tenant::find($tenantId);

            if (!$tenant || !$tenant->stripe_customer_id) {
                return response()->json([
                    'error' => 'No Stripe customer found for this tenant'
                ], 404);
            }

            // Initialize Stripe
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

            // Get customer's payment methods
            $paymentMethods = \Stripe\PaymentMethod::all([
                'customer' => $tenant->stripe_customer_id,
                'type' => 'card',
            ]);

            // Get the default payment method from customer
            $customer = \Stripe\Customer::retrieve($tenant->stripe_customer_id);
            $defaultPaymentMethodId = $customer->invoice_settings->default_payment_method ?? null;

            // Find the default payment method or use the first one
            $defaultCard = null;
            foreach ($paymentMethods->data as $pm) {
                if ($pm->id === $defaultPaymentMethodId || !$defaultCard) {
                    $defaultCard = $pm;
                    if ($pm->id === $defaultPaymentMethodId) {
                        break;
                    }
                }
            }

            if (!$defaultCard) {
                return response()->json([
                    'error' => 'No payment method found'
                ], 404);
            }

            // Return card details
            return response()->json([
                'brand' => $defaultCard->card->brand,
                'last4' => $defaultCard->card->last4,
                'exp_month' => $defaultCard->card->exp_month,
                'exp_year' => $defaultCard->card->exp_year,
                'is_default' => $defaultCard->id === $defaultPaymentMethodId,
            ]);

        } catch (\Stripe\Exception\ApiErrorException $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function listPaymentMethods(Request $request)
    {
        try {
            if(!config('database.connections.saleprosaas_landlord')) {
                return response()->json([
                    'error' => 'This feature is only available for SaaS tenants'
                ], 400);
            }

            // Get tenant information
            $tenantId = $this->getTenantId();
            $tenant = \App\Models\landlord\Tenant::find($tenantId);

            if (!$tenant || !$tenant->stripe_customer_id) {
                return response()->json([
                    'error' => 'No Stripe customer found for this tenant'
                ], 404);
            }

            // Initialize Stripe
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

            // Get all payment methods
            $paymentMethods = \Stripe\PaymentMethod::all([
                'customer' => $tenant->stripe_customer_id,
                'type' => 'card',
            ]);

            // Get the default payment method from customer
            $customer = \Stripe\Customer::retrieve($tenant->stripe_customer_id);
            $defaultPaymentMethodId = $customer->invoice_settings->default_payment_method ?? null;

            return response()->json([
                'payment_methods' => $paymentMethods->data,
                'default_payment_method_id' => $defaultPaymentMethodId,
            ]);

        } catch (\Stripe\Exception\ApiErrorException $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function addPaymentMethod(Request $request)
    {
        try {
            $validated = $request->validate([
                'payment_method_id' => 'required|string',
                'set_as_default' => 'boolean',
            ]);

            if(!config('database.connections.saleprosaas_landlord')) {
                return response()->json([
                    'error' => 'This feature is only available for SaaS tenants'
                ], 400);
            }

            // Get tenant information
            $tenantId = $this->getTenantId();
            $tenant = \App\Models\landlord\Tenant::find($tenantId);

            if (!$tenant) {
                return response()->json([
                    'error' => 'Tenant not found'
                ], 404);
            }

            // Initialize Stripe
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

            // Create Stripe customer if one doesn't exist
            if (!$tenant->stripe_customer_id) {
                // Get user email from authenticated user or tenant
                $userEmail = null;
                if (Auth::check()) {
                    $userEmail = Auth::user()->email;
                }
                
                // If no email from auth, try tenant email
                if (!$userEmail && $tenant->email) {
                    $userEmail = $tenant->email;
                }
                
                // If still no email, try to get from tenant's first user
                if (!$userEmail) {
                    $tenant->run(function () use (&$userEmail) {
                        $firstUser = DB::table('users')->orderBy('id', 'asc')->first();
                        if ($firstUser && !empty($firstUser->email)) {
                            $userEmail = $firstUser->email;
                        }
                    });
                }

                if (!$userEmail) {
                    return response()->json([
                        'error' => 'Unable to create Stripe customer: No email found for this tenant'
                    ], 400);
                }

                // Create Stripe customer
                $customer = \Stripe\Customer::create([
                    'email' => $userEmail,
                    'metadata' => [
                        'tenant_id' => $tenant->id,
                    ]
                ]);

                // Save customer ID to tenant
                $tenant->update([
                    'stripe_customer_id' => $customer->id
                ]);
                
                // Refresh tenant object to get updated stripe_customer_id
                $tenant->refresh();
            } else {
                // Verify existing customer still exists in Stripe
                try {
                    \Stripe\Customer::retrieve($tenant->stripe_customer_id);
                } catch (\Stripe\Exception\InvalidRequestException $e) {
                    // Customer might have been deleted in Stripe, create a new one
                    \Log::warning('Stripe customer not found, creating new one', [
                        'tenant_id' => $tenant->id,
                        'old_customer_id' => $tenant->stripe_customer_id,
                        'error' => $e->getMessage(),
                    ]);
                    
                    // Get email for new customer
                    $userEmail = null;
                    if (Auth::check()) {
                        $userEmail = Auth::user()->email;
                    }
                    if (!$userEmail && $tenant->email) {
                        $userEmail = $tenant->email;
                    }
                    if (!$userEmail) {
                        $tenant->run(function () use (&$userEmail) {
                            $firstUser = DB::table('users')->orderBy('id', 'asc')->first();
                            if ($firstUser && !empty($firstUser->email)) {
                                $userEmail = $firstUser->email;
                            }
                        });
                    }
                    
                    if (!$userEmail) {
                        return response()->json([
                            'error' => 'Unable to create Stripe customer: No email found for this tenant'
                        ], 400);
                    }
                    
                    $customer = \Stripe\Customer::create([
                        'email' => $userEmail,
                        'metadata' => [
                            'tenant_id' => $tenant->id,
                        ],
                    ]);
                    
                    $tenant->update([
                        'stripe_customer_id' => $customer->id,
                    ]);
                    $tenant->refresh();
                }
            }

            // Attach payment method to customer
            $paymentMethod = \Stripe\PaymentMethod::retrieve($request->payment_method_id);
            $paymentMethod->attach(['customer' => $tenant->stripe_customer_id]);

            // Set as default if requested
            if ($request->set_as_default) {
                \Stripe\Customer::update($tenant->stripe_customer_id, [
                    'invoice_settings' => [
                        'default_payment_method' => $request->payment_method_id,
                    ],
                ]);

                // Also update subscription's default payment method if subscription exists
                if ($tenant->stripe_subscription_id) {
                    \Stripe\Subscription::update($tenant->stripe_subscription_id, [
                        'default_payment_method' => $request->payment_method_id,
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Payment method added successfully',
            ]);

        } catch (\Stripe\Exception\ApiErrorException $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function setDefaultPaymentMethod(Request $request)
    {
        try {
            $validated = $request->validate([
                'payment_method_id' => 'required|string',
            ]);

            if(!config('database.connections.saleprosaas_landlord')) {
                return response()->json([
                    'error' => 'This feature is only available for SaaS tenants'
                ], 400);
            }

            // Get tenant information
            $tenantId = $this->getTenantId();
            $tenant = \App\Models\landlord\Tenant::find($tenantId);

            if (!$tenant || !$tenant->stripe_customer_id) {
                return response()->json([
                    'error' => 'No Stripe customer found for this tenant'
                ], 404);
            }

            // Initialize Stripe
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

            // Verify payment method exists and is attached to customer
            try {
                $paymentMethod = \Stripe\PaymentMethod::retrieve($request->payment_method_id);
                
                // Ensure payment method is attached to this customer
                if (empty($paymentMethod->customer) || $paymentMethod->customer !== $tenant->stripe_customer_id) {
                    // Attach payment method to customer
                    $paymentMethod->attach(['customer' => $tenant->stripe_customer_id]);
                    \Log::info('Attached payment method to customer when setting as default', [
                        'payment_method_id' => $request->payment_method_id,
                        'customer_id' => $tenant->stripe_customer_id,
            ]);
                }
            } catch (\Stripe\Exception\ApiErrorException $e) {
                return response()->json([
                    'error' => 'Invalid payment method: ' . $e->getMessage()
                ], 400);
            }

            // Update subscription's default payment method FIRST (most critical for auto-renewal)
            if ($tenant->stripe_subscription_id) {
                try {
                \Stripe\Subscription::update($tenant->stripe_subscription_id, [
                    'default_payment_method' => $request->payment_method_id,
                ]);
                    \Log::info('Updated subscription default payment method', [
                        'subscription_id' => $tenant->stripe_subscription_id,
                        'payment_method_id' => $request->payment_method_id,
                    ]);
                } catch (\Stripe\Exception\ApiErrorException $e) {
                    \Log::error('Failed to update subscription default payment method', [
                        'subscription_id' => $tenant->stripe_subscription_id,
                        'error' => $e->getMessage(),
                    ]);
                    // Continue to update customer anyway
                }
            }

            // Update customer's default payment method (for future invoices and new subscriptions)
            \Stripe\Customer::update($tenant->stripe_customer_id, [
                'invoice_settings' => [
                    'default_payment_method' => $request->payment_method_id,
                ],
            ]);

            \Log::info('Default payment method updated successfully', [
                'tenant_id' => $tenant->id,
                'payment_method_id' => $request->payment_method_id,
                'subscription_id' => $tenant->stripe_subscription_id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Default payment method updated successfully',
            ]);

        } catch (\Stripe\Exception\ApiErrorException $e) {
            \Log::error('Stripe API error in setDefaultPaymentMethod', [
                'error' => $e->getMessage(),
                'payment_method_id' => $request->payment_method_id ?? 'unknown',
            ]);
            return response()->json([
                'error' => $e->getMessage()
            ], 400);
        } catch (\Exception $e) {
            \Log::error('Error in setDefaultPaymentMethod', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function removePaymentMethod(Request $request)
    {
        try {
            $validated = $request->validate([
                'payment_method_id' => 'required|string',
            ]);

            if(!config('database.connections.saleprosaas_landlord')) {
                return response()->json([
                    'error' => 'This feature is only available for SaaS tenants'
                ], 400);
            }

            // Get tenant information
            $tenantId = $this->getTenantId();
            $tenant = \App\Models\landlord\Tenant::find($tenantId);

            if (!$tenant || !$tenant->stripe_customer_id) {
                return response()->json([
                    'error' => 'No Stripe customer found for this tenant'
                ], 404);
            }

            // Initialize Stripe
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

            // Get customer to check if this is the default payment method
            $customer = \Stripe\Customer::retrieve($tenant->stripe_customer_id);
            $defaultPaymentMethodId = $customer->invoice_settings->default_payment_method ?? null;

            if ($defaultPaymentMethodId === $request->payment_method_id) {
                return response()->json([
                    'error' => 'Cannot remove the default payment method. Please set another card as default first.'
                ], 400);
            }

            // Detach payment method
            $paymentMethod = \Stripe\PaymentMethod::retrieve($request->payment_method_id);
            $paymentMethod->detach();

            return response()->json([
                'success' => true,
                'message' => 'Payment method removed successfully',
            ]);

        } catch (\Stripe\Exception\ApiErrorException $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }
}

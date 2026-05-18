<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Mail\UserDetails;
use App\Models\Employee;
use App\Models\landlord\Tenant;
use App\Models\MailSetting;
use App\Models\User;
use App\Traits\MailInfo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;

class AlisonUserSetup
{
    use MailInfo;

    public function run(bool $sendEmail): void
    {
        $tenantId = 'applekingsja';
        $password = 'Abc123pqr';
        $loginUrl = 'https://applekingsja.usetillmate.com/login';
        $username = 'Alison Nairne';

        $tenant = Tenant::find($tenantId);
        if (!$tenant) {
            throw new RuntimeException("Tenant {$tenantId} not found");
        }

        tenancy()->initialize($tenant);

        $employee = Employee::find(1);
        if (!$employee) {
            throw new RuntimeException('Employee Alison Nairne (id=1) not found');
        }

        $emailData = [
            'name' => $username,
            'email' => $employee->email,
            'password' => $password,
            'phone' => $employee->phone_number,
            'login_url' => $loginUrl,
        ];

        $previewPath = '/tmp/alison_credentials_email_preview.html';
        $html = View::make('backend.mail.user_details', ['user_data' => $emailData])->render();
        file_put_contents($previewPath, $html);

        echo "=== EMAIL PREVIEW SAVED: {$previewPath} ===\n\n";
        echo strip_tags(str_replace(['</p>', '</tr>', '<br>', '<br/>', '<br />'], "\n", $html));
        echo "\n\n";

        if (User::where('email', $employee->email)->where('is_deleted', false)->exists()) {
            $user = User::where('email', $employee->email)->where('is_deleted', false)->first();
            echo "User already exists (id={$user->id}). Updating password and link.\n";
            $user->password = bcrypt($password);
            $user->name = $username;
            $user->role_id = 6;
            $user->phone = $employee->phone_number;
            $user->is_active = true;
            $user->save();
        } else {
            $user = User::create([
                'name' => $username,
                'email' => $employee->email,
                'password' => bcrypt($password),
                'phone' => $employee->phone_number,
                'company_name' => 'applekingsja',
                'role_id' => 6,
                'is_active' => true,
                'is_deleted' => false,
                'onboarding_completed' => false,
            ]);
            echo "Created user id={$user->id}\n";
        }

        $employee->user_id = $user->id;
        $employee->save();
        echo "Linked employee id=1 to user id={$user->id}\n";

        if (!$sendEmail) {
            echo "Email not sent (--preview-only).\n";
            return;
        }

        $mailSettingData = DB::connection('saleprosaas_landlord')
            ->table('mail_settings')
            ->latest()
            ->first();

        if (!$mailSettingData) {
            throw new RuntimeException('Superadmin mail settings not configured');
        }

        $mailSetting = new MailSetting();
        foreach ((array) $mailSettingData as $key => $value) {
            $mailSetting->{$key} = $value;
        }

        $this->setMailInfo($mailSetting);

        $recipients = array_values(array_unique(array_filter([
            $employee->email,
            'harshmaster07705@gmail.com',
        ])));

        foreach ($recipients as $recipient) {
            Mail::to($recipient)->send(new UserDetails($emailData));
            echo "Email sent to {$recipient}\n";
        }
    }
}

$send = in_array('--send', $argv ?? [], true);
(new AlisonUserSetup())->run($send);

<?php
namespace App\Traits;

use App\Models\MailSetting;
use Illuminate\Support\Facades\DB;

trait MailInfo {

    public function setMailInfo($mail_setting)
    {
        config()->set('mail.driver', $mail_setting->driver ?: 'smtp');
        config()->set('mail.host', $mail_setting->host);
        config()->set('mail.port', $mail_setting->port);
        config()->set('mail.from.address', $mail_setting->from_address);
        config()->set('mail.from.name', $mail_setting->from_name);
        config()->set('mail.username', $mail_setting->username);
        config()->set('mail.password', $mail_setting->password);
        config()->set('mail.encryption', $mail_setting->encryption);

        $this->purgeMailManager();
    }

    protected function resolveMailSetting(): ?MailSetting
    {
        if (config('database.connections.saleprosaas_landlord')) {
            $mail_setting_data = DB::connection('saleprosaas_landlord')
                ->table('mail_settings')
                ->latest()
                ->first();

            if ($mail_setting_data) {
                $mail_setting = new MailSetting();
                foreach ([
                    'driver', 'host', 'port', 'from_address', 'from_name', 'username', 'password', 'encryption',
                ] as $key) {
                    $mail_setting->$key = $mail_setting_data->$key;
                }

                return $mail_setting;
            }
        }

        return MailSetting::latest()->first();
    }

    protected function purgeMailManager(): void
    {
        if (!app()->bound('mail.manager')) {
            return;
        }

        $manager = app('mail.manager');
        $manager->purge($manager->getDefaultDriver());
        $manager->purge('sendmail');
        $manager->purge('smtp');
    }
}

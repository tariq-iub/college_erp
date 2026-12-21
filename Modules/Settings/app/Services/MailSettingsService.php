<?php
namespace Modules\Settings\Services;

use Illuminate\Support\Facades\Crypt;

class MailSettingsService
{
    public function apply(): void
    {
        $settings = app(SettingsService::class);
        $mailer = $settings->get('mail_mailer');
        if (in_array($mailer, ['smtp', 'sendmail', 'log'], true)) config(['mail.default' => $mailer]);
        foreach (['mail_host' => 'host', 'mail_port' => 'port', 'mail_username' => 'username'] as $key => $field) {
            if (filled($value = $settings->get($key))) config(['mail.mailers.smtp.'.$field => $field === 'port' ? (int) $value : $value]);
        }
        if (filled($value = $settings->get('mail_encryption'))) {
            config(['mail.mailers.smtp.scheme' => $value === 'ssl' ? 'smtps' : 'smtp', 'mail.mailers.smtp.auto_tls' => $value !== 'none', 'mail.mailers.smtp.url' => null]);
        }
        if ($encrypted = $settings->get('mail_password')) {
            try { config(['mail.mailers.smtp.password' => Crypt::decryptString($encrypted)]); }
            catch (\Throwable $e) { report($e); }
        }
        if (filled($value = $settings->get('mail_from_address'))) config(['mail.from.address' => $value]);
        if (filled($value = $settings->get('mail_from_name'))) config(['mail.from.name' => $value]);
    }
}

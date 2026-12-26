<?php

namespace Modules\Alerts\Models;

use Illuminate\Database\Eloquent\Model;

/** The one row of provider settings. */
class AlertSettings extends Model
{
    public const SMS_DRIVERS = ['off' => 'Off', 'test' => 'Test Mode (Nothing Is Sent)', 'twilio' => 'Twilio', 'http' => 'Other SMS Company'];

    public const WHATSAPP_DRIVERS = ['off' => 'Off', 'test' => 'Test Mode (Nothing Is Sent)', 'twilio' => 'Twilio'];

    protected $table = 'alert_settings';

    protected $fillable = ['sms_driver', 'whatsapp_driver', 'twilio_sid', 'twilio_token', 'twilio_sms_from', 'twilio_whatsapp_from', 'http_url', 'http_number_field', 'http_message_field', 'http_parameters', 'http_success_text'];

    protected $hidden = ['twilio_token', 'http_parameters'];

    protected function casts(): array
    {
        return ['twilio_token' => 'encrypted', 'http_parameters' => 'encrypted'];
    }

    public static function current(): self
    {
        return self::firstOrCreate([]);
    }

    public function driver(string $channel): string
    {
        return $this->{$channel.'_driver'} ?? 'test';
    }

    /** @return array<string, string> Fixed fields that the SMS company needs, such as an account name and password. */
    public function httpFields(): array
    {
        $fields = [];
        foreach (preg_split('/\R/', (string) $this->http_parameters, -1, PREG_SPLIT_NO_EMPTY) as $line) {
            [$name, $value] = array_pad(explode('=', $line, 2), 2, '');
            if (trim($name) !== '') $fields[trim($name)] = trim($value);
        }

        return $fields;
    }
}

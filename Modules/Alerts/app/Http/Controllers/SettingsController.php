<?php

namespace Modules\Alerts\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Alerts\Models\AlertSettings;
use Modules\Alerts\Models\AlertTemplate;
use Modules\IdentityAccess\Services\AuditService;

class SettingsController extends Controller
{
    public function index(): View
    {
        return view('alerts::settings.index', ['settings' => AlertSettings::current(), 'templates' => AlertTemplate::orderBy('id')->get()]);
    }

    public function update(Request $request, AuditService $audit): RedirectResponse
    {
        $field = ['nullable', 'string', 'max:50', 'regex:/^[A-Za-z0-9_.\-]+$/'];
        $data = $request->validate([
            'sms_driver' => ['required', Rule::in(array_keys(AlertSettings::SMS_DRIVERS))], 'whatsapp_driver' => ['required', Rule::in(array_keys(AlertSettings::WHATSAPP_DRIVERS))],
            'twilio_sid' => ['nullable', 'regex:/^AC[a-f0-9]{32}$/i'], 'twilio_token' => ['nullable', 'string', 'max:200'],
            'twilio_sms_from' => ['nullable', 'regex:/^(\+\d{8,15}|MG[a-f0-9]{32}|[A-Za-z0-9 ]{1,11})$/i'], 'twilio_whatsapp_from' => ['nullable', 'regex:/^\+\d{8,15}$/'],
            'http_url' => ['nullable', 'url:https', 'max:255', function (string $attribute, mixed $value, \Closure $fail) {
                // Messages carry personal details, so they may only go to a public address.
                $host = trim((string) parse_url((string) $value, PHP_URL_HOST), '[]');
                if (! str_contains($host, '.') || str_ends_with($host, '.local') || (filter_var($host, FILTER_VALIDATE_IP) && ! filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE))) $fail('Enter the public web address of the SMS company.');
            }],
            'http_number_field' => $field, 'http_message_field' => $field, 'http_parameters' => ['nullable', 'string', 'max:2000'], 'http_success_text' => ['nullable', 'string', 'max:100'],
        ], ['twilio_sid.regex' => 'The account SID starts with AC and has 34 characters.', 'twilio_whatsapp_from.regex' => 'Enter the number in international form, such as +14155238886.']);
        // Secrets are never shown again, so an empty box keeps the saved value.
        foreach (['twilio_token', 'http_parameters'] as $secret) if (blank($data[$secret] ?? null)) unset($data[$secret]);
        $settings = AlertSettings::current();
        $settings->update($data);
        $audit->log('alerts.settings', 'Alert settings changed.', $settings, ['sms' => $settings->sms_driver, 'whatsapp' => $settings->whatsapp_driver, 'secrets_changed' => array_values(array_intersect(['twilio_token', 'http_parameters'], array_keys($data)))]);

        return back()->with('success', 'Alert settings saved.');
    }

    public function template(Request $request, int $template): RedirectResponse
    {
        $template = AlertTemplate::findOrFail($template);
        $data = $request->validateWithBag('template', [
            'body' => ['required', 'string', 'max:1000', function (string $attribute, mixed $value, \Closure $fail) use ($template) {
                if ($unknown = array_diff(AlertTemplate::placeholders((string) $value), $template->allowed())) $fail('These placeholders are not available here: '.implode(', ', $unknown).'.');
            }],
            'whatsapp_template' => ['nullable', 'regex:/^HX[a-f0-9]{32}$/i'],
        ], ['whatsapp_template.regex' => 'The WhatsApp template ID starts with HX and has 34 characters.']);
        $template->update($data + ['whatsapp_template' => null]);

        return back()->with('success', 'Message wording saved.');
    }
}

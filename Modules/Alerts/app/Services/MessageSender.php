<?php

namespace Modules\Alerts\Services;

use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Modules\Alerts\Models\AlertMessage;
use Modules\Alerts\Models\AlertSettings;
use Modules\Alerts\Models\AlertTemplate;

/** The only place that calls a messaging provider. */
class MessageSender
{
    /** Messages sent to the provider side by side. */
    public const AT_ONCE = 10;

    /** @return string|null What is missing before messages can be sent through the channel. */
    public function problem(AlertSettings $settings, string $channel, string $kind): ?string
    {
        $driver = $settings->driver($channel);
        if ($driver === 'off') return 'This channel is off. Turn it on in Alert Settings.';
        $needed = match ([$channel, $driver]) {
            ['sms', 'twilio'] => ['twilio_sid', 'twilio_token', 'twilio_sms_from'],
            ['whatsapp', 'twilio'] => ['twilio_sid', 'twilio_token', 'twilio_whatsapp_from'],
            ['sms', 'http'] => ['http_url', 'http_number_field', 'http_message_field'],
            default => [],
        };
        foreach ($needed as $field) if (blank($settings->$field)) return 'The provider details are incomplete. Complete them in Alert Settings.';
        if ($channel === 'whatsapp' && $driver === 'twilio' && blank(AlertTemplate::where('kind', $kind)->value('whatsapp_template'))) return 'WhatsApp needs an approved template for this alert. Add its ID in Alert Settings.';

        return null;
    }

    /**
     * @param  Collection<int, AlertMessage>  $messages
     * @return array<int, array{status: string, reference?: ?string, error?: ?string}> Results keyed by message ID.
     */
    public function send(Collection $messages, AlertSettings $settings, string $channel, string $kind): array
    {
        $driver = $settings->driver($channel);
        if ($driver === 'test') return $messages->mapWithKeys(fn ($message) => [$message->id => ['status' => 'tested']])->all();
        $template = $channel === 'whatsapp' ? AlertTemplate::where('kind', $kind)->value('whatsapp_template') : null;
        $results = [];
        foreach ($messages->chunk(self::AT_ONCE) as $chunk) {
            $responses = Http::pool(fn (Pool $pool) => $chunk->map(function ($message) use ($pool, $settings, $driver, $channel, $template) {
                $request = $pool->as((string) $message->id)->asForm()->acceptJson()->timeout(15)->connectTimeout(5)->withoutRedirecting();

                return $driver === 'twilio'
                    ? $request->withBasicAuth($settings->twilio_sid, $settings->twilio_token)->post("https://api.twilio.com/2010-04-01/Accounts/{$settings->twilio_sid}/Messages.json", $this->twilio($message, $settings, $channel, $template))
                    : $request->post($settings->http_url, [...$settings->httpFields(), $settings->http_number_field => ltrim($message->phone, '+'), $settings->http_message_field => $message->body]);
            })->all());
            foreach ($chunk as $message) $results[$message->id] = $this->result($responses[(string) $message->id] ?? null, $settings, $driver);
        }

        return $results;
    }

    private function twilio(AlertMessage $message, AlertSettings $settings, string $channel, ?string $template): array
    {
        if ($channel === 'whatsapp') return ['To' => 'whatsapp:'.$message->phone, 'From' => 'whatsapp:'.$settings->twilio_whatsapp_from, 'ContentSid' => $template, 'ContentVariables' => json_encode((object) $message->variables, JSON_UNESCAPED_UNICODE)];
        $from = $settings->twilio_sms_from;

        return ['To' => $message->phone, 'Body' => $message->body, str_starts_with($from, 'MG') ? 'MessagingServiceSid' : 'From' => $from];
    }

    /** Without a clear answer the message may have been sent, so it is not marked as failed. */
    private function result(mixed $response, AlertSettings $settings, string $driver): array
    {
        if (! $response instanceof Response) return ['status' => 'unknown', 'error' => 'The provider did not answer.'];
        if ($response->serverError()) return ['status' => 'unknown', 'error' => 'The provider had a problem ('.$response->status().').'];
        if ($driver === 'twilio') {
            return $response->successful() && $response->json('sid') ? ['status' => 'sent', 'reference' => mb_substr((string) $response->json('sid'), 0, 100)]
                : ['status' => 'failed', 'error' => $this->clean($response->json('message') ?: 'Refused ('.$response->status().').', $settings)];
        }
        $text = trim(strip_tags($response->body()));
        $accepted = $response->successful() && (blank($settings->http_success_text) || mb_stripos($text, $settings->http_success_text) !== false);

        return $accepted ? ['status' => 'sent', 'reference' => $this->clean($text, $settings, 100)] : ['status' => 'failed', 'error' => $this->clean($text ?: 'Refused ('.$response->status().').', $settings)];
    }

    /** Provider answers are shown to staff, so secrets that they repeat are removed. */
    private function clean(string $text, AlertSettings $settings, int $length = 250): ?string
    {
        $secrets = array_filter([$settings->twilio_token, ...array_values($settings->httpFields())], fn ($value) => mb_strlen((string) $value) > 3);

        return mb_substr(str_replace($secrets, '***', mb_scrub($text)), 0, $length) ?: null;
    }
}

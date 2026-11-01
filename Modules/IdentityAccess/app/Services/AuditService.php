<?php

namespace Modules\IdentityAccess\Services;

use Illuminate\Database\Eloquent\Model;

class AuditService
{
    private const SENSITIVE = [
        'password', 'password_confirmation', 'remember_token',
        'token', 'api_token', 'secret', 'client_secret',
    ];

    public function log(string $event, string $description, ?Model $subject = null, array $properties = []): void
    {
        $properties = $this->sanitize($properties);
        $properties['request'] = [
            'ip' => request()?->ip(),
            'url' => request()?->fullUrl(),
            'method' => request()?->method(),
            'user_agent' => request()?->userAgent(),
        ];

        $logger = activity('security')
            ->event($event)
            ->withProperties($properties);

        if (auth()->check()) $logger->causedBy(auth()->user());
        if ($subject) $logger->performedOn($subject);

        $logger->log($description);
    }

    private function sanitize(array $values): array
    {
        array_walk_recursive($values, function (&$value, $key) {
            if (in_array(strtolower((string) $key), self::SENSITIVE, true)) {
                $value = '[REDACTED]';
            }
        });
        return $values;
    }
}

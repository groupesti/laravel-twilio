<?php

declare(strict_types=1);

namespace Twilio\Actions;

use Twilio\Models\TwilioStatus;

final class EnsureTwilioStatusAction
{
    public function handle(string $type, ?string $code): ?TwilioStatus
    {
        if ($code === null || trim($code) === '') {
            return null;
        }

        $code = trim($code);

        return TwilioStatus::firstOrCreate(
            [
                'type' => $type,
                'code' => $code,
            ],
            [
                'label_key' => $this->labelKey($code),
                'color' => $this->color($type, $code),
                'is_terminal' => $this->isTerminal($type, $code),
                'sort_order' => 999,
            ],
        );
    }

    private function labelKey(string $code): string
    {
        $key = str_replace('-', '_', $code);

        return "twilio_admin.statuses.{$key}";
    }

    private function color(string $type, string $code): string
    {
        return match ($code) {
            'delivered', 'completed', 'received', 'sent', 'verified' => 'success',
            'failed', 'canceled', 'undelivered', 'expired' => 'danger',
            'busy', 'no-answer' => 'warning',
            'queued', 'accepted', 'generated' => 'secondary',
            default => $type === 'call' ? 'primary' : 'info',
        };
    }

    private function isTerminal(string $type, string $code): bool
    {
        return in_array($code, match ($type) {
            'call' => ['completed', 'failed', 'busy', 'no-answer', 'canceled'],
            'totp' => ['verified', 'expired'],
            default => ['delivered', 'undelivered', 'failed', 'received'],
        }, true);
    }
}

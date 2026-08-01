<?php

declare(strict_types=1);

namespace Twilio\Actions;

use Illuminate\Support\Facades\Hash;
use Twilio\Models\TwilioTotp;

final class VerifyTwilioTotpAction
{
    public function __construct(
        private readonly EnsureTwilioStatusAction $ensureStatus,
        private readonly AuditTwilioEventAction $audit,
    ) {}

    public function handle(string $phone, string $code): ?TwilioTotp
    {
        $totp = TwilioTotp::query()
            ->where('phone', $phone)
            ->whereIn('status', ['generated', 'sent'])
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if ($totp === null || ! Hash::check($code, $totp->code_hash)) {
            $this->audit->handle('totp.verify_failed', [
                'source' => 'application',
                'level' => 'warning',
                'payload' => ['phone' => $phone],
            ]);

            return null;
        }

        $totp->update([
            'status' => 'verified',
            'verified_at' => now(),
        ]);
        $this->ensureStatus->handle('totp', 'verified');

        $this->audit->handle('totp.verified', [
            'source' => 'application',
            'auditable' => $totp,
            'status' => 'verified',
            'payload' => ['phone' => $phone],
        ]);

        return $totp->refresh();
    }
}

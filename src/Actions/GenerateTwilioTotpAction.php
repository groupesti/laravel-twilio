<?php

declare(strict_types=1);

namespace Twilio\Actions;

use Illuminate\Support\Facades\Hash;
use Twilio\DTOs\GenerateTotpData;
use Twilio\DTOs\SendMessageData;
use Twilio\Models\TwilioTotp;
use Twilio\Services\TwilioConfigResolver;

final class GenerateTwilioTotpAction
{
    public function __construct(
        private readonly TwilioConfigResolver $config,
        private readonly SendTwilioMessageAction $sendMessage,
        private readonly EnsureTwilioStatusAction $ensureStatus,
        private readonly AuditTwilioEventAction $audit,
    ) {}

    /**
     * @return array{totp: TwilioTotp, code: string}
     */
    public function handle(GenerateTotpData $data): array
    {
        $length = $this->config->totpLength();
        $code = $this->code($length);
        $activeConfig = $this->config->active();
        $this->ensureStatus->handle('totp', $data->send ? 'sending' : 'generated');

        $totp = TwilioTotp::create([
            'twilio_config_id' => $activeConfig?->id,
            'phone' => $data->phone,
            'code_hash' => Hash::make($code),
            'length' => $length,
            'channel' => $data->channel,
            'status' => $data->send ? 'sending' : 'generated',
            'expires_at' => now()->addMinutes($this->config->totpExpiresInMinutes()),
        ]);

        $this->audit->handle('totp.generated', [
            'source' => 'application',
            'auditable' => $totp,
            'status' => $totp->status,
            'payload' => [
                'phone' => $data->phone,
                'length' => $length,
                'channel' => $data->channel,
                'send' => $data->send,
            ],
        ]);

        if ($data->send) {
            $this->sendMessage->handle(new SendMessageData(
                to: $data->phone,
                body: __(config('twilio.totp.message_key'), ['code' => $code]),
            ));
            $this->ensureStatus->handle('totp', 'sent');

            $totp->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);

            $this->audit->handle('totp.sent', [
                'source' => 'application',
                'auditable' => $totp,
                'status' => 'sent',
                'payload' => [
                    'phone' => $data->phone,
                    'channel' => $data->channel,
                ],
            ]);
        }

        return [
            'totp' => $totp->refresh(),
            'code' => $code,
        ];
    }

    private function code(int $length): string
    {
        $max = (10 ** $length) - 1;

        return str_pad((string) random_int(0, $max), $length, '0', STR_PAD_LEFT);
    }
}

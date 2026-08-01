<?php

declare(strict_types=1);

namespace Twilio\Actions;

use Twilio\Models\TwilioConfig;

final class UpdateTwilioConfigAction
{
    public function __construct(
        private readonly AuditTwilioEventAction $audit,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(array $data, ?TwilioConfig $config = null): TwilioConfig
    {
        $config ??= TwilioConfig::active() ?? new TwilioConfig;

        if (($data['is_active'] ?? false) === true) {
            TwilioConfig::query()
                ->when($config->exists, fn ($query) => $query->whereKeyNot($config->id))
                ->update(['is_active' => false]);
        }

        if (($data['auth_token'] ?? null) === null || $data['auth_token'] === '') {
            unset($data['auth_token']);
        }

        $config->fill($data);
        $config->validate_signature = (bool) ($data['validate_signature'] ?? false);
        $config->enable_recording = (bool) ($data['enable_recording'] ?? false);
        $config->enable_conference = (bool) ($data['enable_conference'] ?? false);
        $config->is_active = (bool) ($data['is_active'] ?? true);
        $config->save();

        $this->audit->handle('config.updated', [
            'source' => 'application',
            'auditable' => $config,
            'payload' => $data,
        ]);

        return $config->refresh();
    }
}

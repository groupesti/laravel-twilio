<?php

declare(strict_types=1);

namespace Twilio\Support;

use Twilio\Services\TwilioConfigResolver;

class TwilioWebhookUrl
{
    public function __construct(
        private readonly TwilioConfigResolver $config,
    ) {}

    public function route(string $name): string
    {
        $path = route($name, absolute: false);
        $baseUrl = $this->config->webhookBaseUrl();

        if (! is_string($baseUrl) || $baseUrl === '') {
            return url($path);
        }

        return rtrim($baseUrl, '/').$path;
    }
}

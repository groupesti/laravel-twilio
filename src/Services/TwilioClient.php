<?php

declare(strict_types=1);

namespace Twilio\Services;

use Twilio\Exceptions\TwilioConfigurationException;
use Twilio\Interfaces\TwilioClientInterface;
use Twilio\Rest\Client;

final class TwilioClient implements TwilioClientInterface
{
    public function __construct(
        private readonly TwilioConfigResolver $config,
    ) {}

    public function client(): Client
    {
        $sid = $this->config->accountSid();
        $token = $this->config->authToken();

        if (! is_string($sid) || $sid === '' || ! is_string($token) || $token === '') {
            throw TwilioConfigurationException::missingCredentials();
        }

        return new Client($sid, $token);
    }
}

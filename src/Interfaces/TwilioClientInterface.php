<?php

declare(strict_types=1);

namespace Twilio\Interfaces;

use Twilio\Rest\Client;

interface TwilioClientInterface
{
    public function client(): Client;
}

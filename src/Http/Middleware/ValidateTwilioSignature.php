<?php

declare(strict_types=1);

namespace Twilio\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Twilio\Exceptions\TwilioConfigurationException;
use Twilio\Exceptions\TwilioWebhookException;
use Twilio\Security\RequestValidator;
use Twilio\Services\TwilioConfigResolver;

class ValidateTwilioSignature
{
    public function __construct(
        private readonly TwilioConfigResolver $config,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->config->validateSignature()) {
            return $next($request);
        }

        $token = $this->config->authToken();

        if (! is_string($token) || $token === '') {
            throw TwilioConfigurationException::missingCredentials();
        }

        $signature = (string) $request->header('X-Twilio-Signature', '');
        $url = $this->validationUrl($request);

        if (! (new RequestValidator($token))->validate($signature, $url, $request->post())) {
            throw TwilioWebhookException::invalidSignature();
        }

        return $next($request);
    }

    private function validationUrl(Request $request): string
    {
        $baseUrl = $this->config->webhookBaseUrl();

        if (! is_string($baseUrl) || $baseUrl === '') {
            return $request->fullUrl();
        }

        return rtrim($baseUrl, '/').'/'.$request->path();
    }
}

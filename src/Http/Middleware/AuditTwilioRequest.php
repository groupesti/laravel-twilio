<?php

declare(strict_types=1);

namespace Twilio\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;
use Twilio\Actions\AuditTwilioEventAction;

class AuditTwilioRequest
{
    public function __construct(
        private readonly AuditTwilioEventAction $audit,
    ) {}

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $response = $next($request);

            $this->audit->handle('http.request', [
                'source' => str_starts_with($request->path(), 'v1/twilio') ? 'ajax' : 'webhook',
                'level' => $response->getStatusCode() >= 400 ? 'warning' : 'info',
                'status' => (string) $response->getStatusCode(),
                'request_method' => $request->method(),
                'request_path' => $request->path(),
                'ip_address' => $request->ip(),
                'payload' => $request->except(['password', 'auth_token', 'token']),
                'response' => ['status' => $response->getStatusCode()],
            ]);

            return $response;
        } catch (Throwable $exception) {
            $this->audit->handle('http.exception', [
                'source' => str_starts_with($request->path(), 'v1/twilio') ? 'ajax' : 'webhook',
                'request_method' => $request->method(),
                'request_path' => $request->path(),
                'ip_address' => $request->ip(),
                'payload' => $request->except(['password', 'auth_token', 'token']),
                'exception' => $exception,
            ]);

            throw $exception;
        }
    }
}

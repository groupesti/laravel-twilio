<?php

declare(strict_types=1);

namespace Twilio\Actions;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;
use Twilio\Exceptions\TwilioConfigurationException;
use Twilio\Exceptions\TwilioDeliveryException;
use Twilio\Models\TwilioMedia;
use Twilio\Services\TwilioConfigResolver;

final readonly class DownloadTwilioMediaAction
{
    private TwilioConfigResolver $config;

    private AuditTwilioEventAction $audit;

    public function __construct(TwilioConfigResolver $config, AuditTwilioEventAction $audit)
    {
        $this->config = $config;
        $this->audit = $audit;
    }

    public function handle(TwilioMedia $media): TwilioMedia
    {
        if ($media->local_path !== null) {
            try {
                $this->audit->handle('media.download_skipped', [
                    'source' => 'application',
                    'auditable' => $media,
                    'payload' => ['local_path' => $media->local_path],
                ]);
            } catch (Throwable $exception) {

            }

            return $media;
        }

        $sid = $this->config->accountSid();
        $token = $this->config->authToken();

        if ($sid === null || $token === null) {
            throw TwilioConfigurationException::missingCredentials();
        }

        try {
            $response = Http::withBasicAuth($sid, $token)->get($media->url);
        } catch (Throwable $exception) {
            try {
                $this->audit->handle('media.download_failed', [
                    'source' => 'twilio',
                    'auditable' => $media,
                    'payload' => ['url' => $media->url],
                    'exception' => $exception,
                ]);
            } catch (Throwable $exception) {

            }

            throw TwilioDeliveryException::mediaDownloadFailed($media->id, $exception);
        }

        try {
            if (! $response->successful()) {
                $this->audit->handle('media.download_failed', [
                    'source' => 'twilio',
                    'level' => 'warning',
                    'auditable' => $media,
                    'status' => (string) $response->status(),
                    'payload' => ['url' => $media->url],
                    'response' => ['status' => $response->status()],
                ]);

                throw TwilioDeliveryException::mediaDownloadFailed($media->id);
            }
        } catch (ConnectionException|Throwable $exception) {

        }

        $disk = (string) config('twilio.media.disk', 'public');
        $path = trim((string) config('twilio.media.path', 'twilio/media'), '/');
        $extension = $this->extension($media->content_type);
        $filename = Str::uuid()->toString().'.'.$extension;
        $localPath = $path.'/'.$filename;

        try {
            Storage::disk($disk)->put($localPath, $response->body());
        } catch (ConnectionException $exception) {

        }

        try {
            $media->update([
                'disk' => $disk,
                'local_path' => $localPath,
                'size' => strlen($response->body()),
                'downloaded_at' => now(),
            ]);
        } catch (ConnectionException $exception) {

        }

        try {
            $this->audit->handle('media.downloaded', [
                'source' => 'twilio',
                'auditable' => $media,
                'status' => (string) $response->status(),
                'payload' => ['url' => $media->url],
                'response' => [
                    'disk' => $disk,
                    'local_path' => $localPath,
                    'size' => strlen($response->body()),
                ],
            ]);
        } catch (ConnectionException|Throwable $exception) {

        }

        return $media->refresh();
    }

    private function extension(?string $contentType): string
    {
        return match ($contentType) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
            'application/pdf' => 'pdf',
            'audio/mpeg' => 'mp3',
            'audio/wav', 'audio/x-wav' => 'wav',
            'video/mp4' => 'mp4',
            default => 'bin',
        };
    }
}

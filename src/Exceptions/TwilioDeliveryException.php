<?php

declare(strict_types=1);

namespace Twilio\Exceptions;

use Throwable;

final class TwilioDeliveryException extends TwilioModuleException
{
    public static function messageFailed(Throwable $previous): self
    {
        return new self('Twilio message send failed.', 'twilio.errors.message_failed', 502, $previous);
    }

    public static function callFailed(Throwable $previous): self
    {
        return new self('Twilio call failed.', 'twilio.errors.call_failed', 502, $previous);
    }

    public static function mediaDownloadFailed(int $mediaId, ?Throwable $previous = null): self
    {
        return new self("Unable to download Twilio media {$mediaId}.", 'twilio.errors.media_download_failed', 502, $previous);
    }
}

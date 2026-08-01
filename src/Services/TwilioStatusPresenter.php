<?php

declare(strict_types=1);

namespace Twilio\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Lang;
use Twilio\Models\TwilioStatus;

final class TwilioStatusPresenter
{
    /**
     * @var Collection<string, TwilioStatus>|null
     */
    private ?Collection $statuses = null;

    /**
     * @return array{label: string, color: string, is_terminal: bool}
     */
    public function present(string $type, ?string $code): array
    {
        if ($code === null || $code === '') {
            return [
                'label' => __('twilio_admin.statuses.unknown'),
                'color' => 'secondary',
                'is_terminal' => false,
            ];
        }

        $status = $this->statuses()->get($type.':'.$code);

        if ($status === null) {
            $translationKey = "twilio_admin.statuses.{$this->translationKey($code)}";

            return [
                'label' => Lang::has($translationKey)
                    ? __($translationKey)
                    : $code,
                'color' => 'secondary',
                'is_terminal' => false,
            ];
        }

        return [
            'label' => $status->label(),
            'color' => $status->color,
            'is_terminal' => $status->is_terminal,
        ];
    }

    /**
     * @return Collection<string, TwilioStatus>
     */
    private function statuses(): Collection
    {
        if ($this->statuses === null) {
            $this->statuses = TwilioStatus::query()
                ->orderBy('sort_order')
                ->get()
                ->keyBy(fn (TwilioStatus $status): string => $status->type.':'.$status->code);
        }

        return $this->statuses;
    }

    private function translationKey(string $code): string
    {
        return str_replace('-', '_', $code);
    }
}

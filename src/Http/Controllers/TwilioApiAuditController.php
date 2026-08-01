<?php

declare(strict_types=1);

namespace Twilio\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Twilio\Models\TwilioAudit;

class TwilioApiAuditController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $audits = TwilioAudit::latest()->paginate(50);

        return response()->json([
            'data' => $audits->getCollection()
                ->map(fn (TwilioAudit $audit): array => [
                    'id' => $audit->id,
                    'event' => $audit->event,
                    'level' => $audit->level,
                    'source' => $audit->source,
                    'twilio_sid' => $audit->twilio_sid,
                    'status' => $audit->status,
                    'request_method' => $audit->request_method,
                    'request_path' => $audit->request_path,
                    'exception_class' => $audit->exception_class,
                    'exception_message' => $audit->exception_message,
                    'created_at' => $audit->created_at?->toDateTimeString(),
                ])
                ->values(),
            'meta' => [
                'current_page' => $audits->currentPage(),
                'last_page' => $audits->lastPage(),
                'total' => $audits->total(),
            ],
        ]);
    }
}

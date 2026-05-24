<?php

namespace App\Jobs;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendLeadSmsNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public array $backoff = [30, 120, 300];

    public function __construct(public readonly int $leadId) {}

    public function handle(): void
    {
        $lead = Lead::with(['property.user', 'user', 'candidates'])->find($this->leadId);
        if (!$lead) {
            Log::warning("SMS skipped: lead #{$this->leadId} not found.");
            return;
        }

        // Resolve a target agent that actually has a phone number.  Order
        // of preference: assigned agent → listing owner → first candidate
        // with a phone.  Skips anyone whose phone is blank.
        $reachable = function ($u) { return $u && !empty($u->phone) ? $u : null; };

        $agent = $reachable($lead->user)
              ?? $reachable($lead->property?->user)
              ?? $lead->candidates->first(fn ($u) => !empty($u->phone));

        if (!$agent || empty($agent->phone)) {
            Log::info("SMS skipped: lead #{$lead->id} has no candidate with a phone number.");
            return;
        }

        $phone = $agent->phone;

        $message = sprintf(
            "PropEstate: New lead from %s for '%s'. Phone: %s. Login to follow up.",
            $lead->buyer_name,
            $lead->property?->title ?? 'a property',
            $lead->buyer_phone
        );

        $enabled = (bool) config('services.twilio.enabled');
        $sid     = config('services.twilio.sid');
        $token   = config('services.twilio.token');
        $from    = config('services.twilio.from');

        if (!$enabled || !$sid || !$token || !$from) {
            Log::info("SMS (dev mode) → {$phone}: {$message}");
            return;
        }

        $response = Http::asForm()
            ->withBasicAuth($sid, $token)
            ->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                'From' => $from,
                'To'   => $phone,
                'Body' => $message,
            ]);

        if (!$response->successful()) {
            Log::warning("Twilio SMS failed (lead #{$this->leadId}): " . $response->body());
            throw new \RuntimeException('Twilio SMS request failed.');
        }
    }
}

<?php

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LeadNotificationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [30, 120, 300];

    public function __construct(public readonly Lead $lead) {}

    public function build()
    {
        return $this->subject('New Lead for ' . $this->lead->property->title . ' — PropEstate')
                    ->markdown('emails.lead-notification')
                    ->with([
                        'lead'         => $this->lead,
                        'property'     => $this->lead->property,
                        'buyerName'    => $this->lead->buyer_name,
                        'buyerEmail'   => $this->lead->buyer_email,
                        'buyerPhone'   => $this->lead->buyer_phone,
                        'offeredPrice' => $this->lead->offered_price,
                    ]);
    }
}

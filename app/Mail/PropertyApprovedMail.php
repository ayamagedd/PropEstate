<?php

namespace App\Mail;

use App\Models\Property;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PropertyApprovedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [30, 120, 300];

    public function __construct(public readonly Property $property) {}

    public function build()
    {
        return $this->subject('Your Property Has Been Approved — PropEstate')
                    ->markdown('emails.property-approved')
                    ->with([
                        'propertyTitle' => $this->property->title,
                        'propertyUrl'   => route('properties.show', $this->property->id),
                    ]);
    }
}

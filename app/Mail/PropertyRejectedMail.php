<?php

namespace App\Mail;

use App\Models\Property;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PropertyRejectedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [30, 120, 300];

    public function __construct(public readonly Property $property) {}

    public function build()
    {
        return $this->subject('Your Property Submission Needs Attention — PropEstate')
                    ->markdown('emails.property-rejected')
                    ->with([
                        'propertyTitle'  => $this->property->title,
                        'rejectionNotes' => $this->property->rejection_notes,
                    ]);
    }
}

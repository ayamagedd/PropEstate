@component('mail::message')
# Your Property Submission Needs Attention

Unfortunately your listing **{{ $propertyTitle }}** could not be approved at this time.

**Reviewer Notes:**
> {{ $rejectionNotes }}

Please update your listing to address the feedback and resubmit for approval.

Thanks,<br>
**{{ config('app.name') }} Team**
@endcomponent

@component('mail::message')
# 🎉 Your Property Has Been Approved!

Great news! Your listing **{{ $propertyTitle }}** has been approved and is now live on PropEstate.

@component('mail::button', ['url' => $propertyUrl])
View Your Listing
@endcomponent

Buyers can now discover and inquire about your property. You'll be notified by email when new leads arrive.

Thanks,<br>
**{{ config('app.name') }} Team**
@endcomponent

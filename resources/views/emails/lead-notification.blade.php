@component('mail::message')
# New Lead for {{ $property->title }}

A buyer has enquired about your property.

| Field | Value |
|-------|-------|
| Name | {{ $buyerName }} |
| Email | {{ $buyerEmail }} |
| Phone | {{ $buyerPhone }} |
| Offered Price | ${{ number_format($offeredPrice, 2) }} |

@component('mail::button', ['url' => route('leads.show', $lead->id)])
View Lead Details
@endcomponent

Thanks,<br>
**{{ config('app.name') }} Team**
@endcomponent

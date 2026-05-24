<?php $__env->startComponent('mail::message'); ?>
# New Lead for <?php echo new \Illuminate\Support\EncodedHtmlString($property->title); ?>


A buyer has enquired about your property.

| Field | Value |
|-------|-------|
| Name | <?php echo new \Illuminate\Support\EncodedHtmlString($buyerName); ?> |
| Email | <?php echo new \Illuminate\Support\EncodedHtmlString($buyerEmail); ?> |
| Phone | <?php echo new \Illuminate\Support\EncodedHtmlString($buyerPhone); ?> |
| Offered Price | $<?php echo new \Illuminate\Support\EncodedHtmlString(number_format($offeredPrice, 2)); ?> |

<?php $__env->startComponent('mail::button', ['url' => route('leads.show', $lead->id)]); ?>
View Lead Details
<?php echo $__env->renderComponent(); ?>

Thanks,<br>
**<?php echo new \Illuminate\Support\EncodedHtmlString(config('app.name')); ?> Team**
<?php echo $__env->renderComponent(); ?>
<?php /**PATH C:\Users\Win11\Downloads\propestate_enhanced\propestate\resources\views/emails/lead-notification.blade.php ENDPATH**/ ?>
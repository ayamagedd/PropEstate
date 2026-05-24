<?php

namespace App\Observers;

use App\Models\Property;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\PropertyApprovedMail;
use App\Mail\PropertyRejectedMail;
use App\Events\PropertyApproved;
use App\Services\PropertySearchIndex;

class PropertyObserver
{
    /**
     * Called after a property is saved.
     * Invalidates the listing cache whenever a property changes.
     */
    public function saved(Property $property): void
    {
        Cache::forget("property_{$property->id}");
        Cache::forget("similar_{$property->id}");
        Cache::forget('all_amenities');

        // The public listings page caches by `properties_v{N}_{md5(url)}`.
        // We can't enumerate those keys on the file driver, so we bump a
        // version counter that the listing key embeds — old keys are
        // orphaned and the next page render produces fresh data.
        $version = (int) Cache::get('properties_index_version', 1);
        Cache::forever('properties_index_version', $version + 1);

        Log::info("PropertyObserver: property #{$property->id} saved — cache cleared.");
    }

    /**
     * After a property is approved: notify the owner via email.
     */
    public function updated(Property $property): void
    {
        if ($property->wasChanged('status')) {
            $owner = $property->user;

            if ($property->status === 'approved' && $owner) {
                try {
                    Mail::to($owner->email)->send(new PropertyApprovedMail($property));
                } catch (\Exception $e) {
                    Log::error("Could not send approval email: " . $e->getMessage());
                }

                // Update the searchable index and broadcast the domain event.
                try {
                    app(PropertySearchIndex::class)->index($property->fresh('amenities'));
                } catch (\Exception $e) {
                    Log::warning("Search index update failed: " . $e->getMessage());
                }
                PropertyApproved::dispatch($property);
            }

            if ($property->status === 'rejected' && $owner) {
                try {
                    Mail::to($owner->email)->send(new PropertyRejectedMail($property));
                } catch (\Exception $e) {
                    Log::error("Could not send rejection email: " . $e->getMessage());
                }
            }
        }
    }

    public function deleted(Property $property): void
    {
        Cache::forget("property_{$property->id}");
        Cache::forget("similar_{$property->id}");

        try {
            app(PropertySearchIndex::class)->remove($property->id);
        } catch (\Exception $e) {
            Log::warning("Search index removal failed: " . $e->getMessage());
        }
    }
}

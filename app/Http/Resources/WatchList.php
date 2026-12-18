<?php

namespace App\Http\Resources;

use App\Services\VideoEntitlementService;
use Illuminate\Http\Resources\Json\JsonResource;

class WatchList extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $video = $this->video ?: optional($this->cart)->video;
        if (! $video) {
            return [];
        }

        $data = (new VideoSummaryResource($video))->toArray($request);
        $purchaseType = $this->resource->purchaseType();
        $eligible = app(VideoEntitlementService::class)->isEligibleOrder($this->resource);
        $rentalExpiry = $purchaseType === 'rent' ? $this->video_rent_expires : null;

        return array_merge($data, [
            'order_id' => $this->id,
            'purchase_type' => $purchaseType,
            'is_purchased' => $eligible && $purchaseType === 'buy',
            'is_rented' => $eligible && (bool) optional($rentalExpiry)->isFuture(),
            'rent_expires_at' => optional($rentalExpiry)->toIso8601String(),
        ]);
    }
}

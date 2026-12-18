<?php

namespace App\Services;

use App\Order;
use App\User;
use App\Video;

class VideoEntitlementService
{
    public function access(?User $user, Video $video)
    {
        if ($video->is_free || $video->access_type === 'is_free') {
            return [
                'allowed' => true,
                'type' => 'free',
                'order' => null,
            ];
        }

        if (! $user) {
            return ['allowed' => false, 'type' => null, 'order' => null];
        }

        return $this->fromOrders($user->movies()
            ->with('cart')
            ->where('video_id', $video->id)
            ->get());
    }

    public function fromOrders(iterable $orders): array
    {
        $rental = null;
        $expiredRental = null;
        foreach ($orders as $order) {
            if (! $this->isEligibleOrder($order)) {
                continue;
            }

            $type = $order->purchaseType();
            if ($type === 'buy') {
                return ['allowed' => true, 'type' => 'buy', 'order' => $order];
            }

            if ($type === 'rent') {
                if (optional($order->video_rent_expires)->isFuture()) {
                    if (! $rental || $order->video_rent_expires->gt($rental->video_rent_expires)) {
                        $rental = $order;
                    }
                } else {
                    $expiredRental = $expiredRental ?: $order;
                }
            }
        }

        if ($rental) {
            return ['allowed' => true, 'type' => 'rent', 'order' => $rental];
        }

        return ['allowed' => false, 'type' => $expiredRental ? 'rent' : null, 'order' => $expiredRental];
    }

    public function isEligibleOrder(Order $order): bool
    {
        $invalid = ['refunded', 'cancelled', 'canceled', 'pending', 'failed'];
        $cart = $order->cart;

        return ! $order->deleted_at && ! optional($cart)->deleted_at
            && ! in_array(strtolower(trim((string) $order->status)), $invalid, true)
            && ! in_array(strtolower(trim((string) optional($cart)->status)), $invalid, true);
    }
}

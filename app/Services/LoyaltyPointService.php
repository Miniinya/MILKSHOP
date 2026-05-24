<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PointTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class LoyaltyPointService
{
    public const EARN_PER_VND = 10000;
    public const REDEEM_VALUE_VND = 100;
    public const MAX_REDEEM_PERCENT = 30;

    /**
     * @return array{points_used:int,discount:int}
     */
    public function resolveRedeem(int $requestedPoints, int $availablePoints, int $subtotal): array
    {
        $requestedPoints = max(0, $requestedPoints);
        $availablePoints = max(0, $availablePoints);
        $maxBySubtotal = intdiv($this->maxRedeemDiscount($subtotal), self::REDEEM_VALUE_VND);

        $pointsUsed = min($requestedPoints, $availablePoints, $maxBySubtotal);
        $discount = $pointsUsed * self::REDEEM_VALUE_VND;

        return [
            'points_used' => $pointsUsed,
            'discount' => $discount,
        ];
    }

    public function maxRedeemDiscount(int $subtotal): int
    {
        $subtotal = max(0, $subtotal);
        return (int) floor($subtotal * self::MAX_REDEEM_PERCENT / 100);
    }

    public function calculateEarnPoints(int $netOrderValue): int
    {
        $netOrderValue = max(0, $netOrderValue);
        return (int) floor($netOrderValue / self::EARN_PER_VND);
    }

    public function redeemForOrder(Order $order): void
    {
        $pointsUsed = (int) $order->points_used;
        if ($pointsUsed <= 0) {
            return;
        }

        DB::transaction(function () use ($order, $pointsUsed) {
            $exists = PointTransaction::query()
                ->where('user_id', $order->user_id)
                ->where('order_id', $order->id)
                ->where('type', 'redeem')
                ->exists();

            if ($exists) {
                return;
            }

            $user = User::query()->whereKey($order->user_id)->lockForUpdate()->firstOrFail();

            if ((int) $user->loyalty_points < $pointsUsed) {
                throw new \RuntimeException('So diem hien tai khong du de ap dung cho don hang nay.');
            }

            $user->decrement('loyalty_points', $pointsUsed);
            $user->refresh();

            PointTransaction::create([
                'user_id' => $user->id,
                'order_id' => $order->id,
                'type' => 'redeem',
                'points' => -$pointsUsed,
                'balance_after' => (int) $user->loyalty_points,
                'description' => 'Su dung diem cho don ' . $order->order_code,
            ]);
        });
    }

    public function earnForOrder(Order $order): void
    {
        $pointsEarned = (int) $order->points_earned;
        if ($pointsEarned <= 0) {
            return;
        }

        DB::transaction(function () use ($order, $pointsEarned) {
            $exists = PointTransaction::query()
                ->where('user_id', $order->user_id)
                ->where('order_id', $order->id)
                ->where('type', 'earn')
                ->exists();

            if ($exists) {
                return;
            }

            $user = User::query()->whereKey($order->user_id)->lockForUpdate()->firstOrFail();
            $user->increment('loyalty_points', $pointsEarned);
            $user->refresh();

            PointTransaction::create([
                'user_id' => $user->id,
                'order_id' => $order->id,
                'type' => 'earn',
                'points' => $pointsEarned,
                'balance_after' => (int) $user->loyalty_points,
                'description' => 'Cong diem cho don ' . $order->order_code,
            ]);
        });
    }

    public function refundRedeemForOrder(Order $order): void
    {
        $pointsUsed = (int) $order->points_used;
        if ($pointsUsed <= 0) {
            return;
        }

        DB::transaction(function () use ($order, $pointsUsed) {
            $redeemExists = PointTransaction::query()
                ->where('user_id', $order->user_id)
                ->where('order_id', $order->id)
                ->where('type', 'redeem')
                ->exists();

            if (!$redeemExists) {
                return;
            }

            $refundExists = PointTransaction::query()
                ->where('user_id', $order->user_id)
                ->where('order_id', $order->id)
                ->where('type', 'refund')
                ->exists();

            if ($refundExists) {
                return;
            }

            $user = User::query()->whereKey($order->user_id)->lockForUpdate()->firstOrFail();
            $user->increment('loyalty_points', $pointsUsed);
            $user->refresh();

            PointTransaction::create([
                'user_id' => $user->id,
                'order_id' => $order->id,
                'type' => 'refund',
                'points' => $pointsUsed,
                'balance_after' => (int) $user->loyalty_points,
                'description' => 'Hoan diem do don ' . $order->order_code . ' that bai/huy',
            ]);
        });
    }
}

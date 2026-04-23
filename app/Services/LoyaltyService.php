<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Customer;

class LoyaltyService
{
    private int $pointsPerDollar = 1;
    private int $pointsForRedemption = 100;
    private float $redemptionValue = 5.00;

    public function awardPointsForPayment(Payment $payment): void
    {
        $customer = $payment->customer;

        if (!$customer->is_loyalty_member) return;

        $points = (int) floor($payment->total_amount * $this->pointsPerDollar);

        if ($points > 0) {
            $customer->addLoyaltyPoints(
                $points,
                "Points earned from payment {$payment->invoice_number}",
                Payment::class,
                $payment->id
            );
        }
    }

    public function redeemPoints(Customer $customer, int $points): float
    {
        if ($points < $this->pointsForRedemption) {
            throw new \InvalidArgumentException("Minimum {$this->pointsForRedemption} points required for redemption.");
        }

        $discount = floor($points / $this->pointsForRedemption) * $this->redemptionValue;

        $customer->redeemLoyaltyPoints($points, "Redeemed {$points} points for \${$discount} discount");

        return $discount;
    }

    public function getCustomerTier(Customer $customer): string
    {
        return match (true) {
            $customer->loyalty_points >= 1000 => 'Platinum',
            $customer->loyalty_points >= 500 => 'Gold',
            $customer->loyalty_points >= 100 => 'Silver',
            default => 'Bronze',
        };
    }
}
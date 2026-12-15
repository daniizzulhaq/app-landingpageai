<?php

namespace App\Enums;

enum OrderStatus: string
{
    case AwaitingPayment = 'awaiting_payment';
    case AwaitingVerification = 'awaiting_verification';
    case Paid = 'paid';
    case Completed = 'completed';
    case Rejected = 'rejected';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::AwaitingPayment => __('Awaiting payment'),
            self::AwaitingVerification => __('Awaiting verification'),
            self::Paid => __('Paid'),
            self::Completed => __('Completed'),
            self::Rejected => __('Rejected'),
            self::Expired => __('Expired'),
        };
    }

    /** Variant for <x-badge>. */
    public function badge(): string
    {
        return match ($this) {
            self::AwaitingPayment, self::AwaitingVerification => 'warning',
            self::Paid, self::Completed => 'success',
            self::Rejected => 'danger',
            self::Expired => 'neutral',
        };
    }

    /** Position on the 4-step stepper (0-based). */
    public function step(): int
    {
        return match ($this) {
            self::AwaitingPayment, self::Expired => 0,
            self::AwaitingVerification, self::Rejected => 1,
            self::Paid => 2,
            self::Completed => 3,
        };
    }

    /** Statuses in which the buyer may (re)submit a payment proof. */
    public function acceptsProof(): bool
    {
        return in_array($this, [self::AwaitingPayment, self::Rejected], true);
    }

    /** Orders that count as sold (stats, recent orders, sold counts). */
    public static function settled(): array
    {
        return [self::Paid, self::Completed];
    }
}

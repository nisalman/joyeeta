<?php

namespace App;

use App\Concerns\BelongsToLocation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use BelongsToLocation;

    /** Sale amount in SQL. The oldest rows have no receiveable_payment. */
    public const AMOUNT_SQL = 'COALESCE(receiveable_payment, final_payable)';

    protected $casts = [
        'dateTime' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function card()
    {
        return $this->belongsTo(Card::class, 'cardType');
    }

    public function scopeNotCancelled(Builder $query): void
    {
        $query->where('is_cancelled', '0');
    }

    /** Sales that still have to be paid out to the store. */
    public function scopePending(Builder $query): void
    {
        $query->notCancelled()->where('is_disburse', '0');
    }

    public function amount(): float
    {
        return (float) ($this->receiveable_payment ?? $this->final_payable);
    }

    public function chargeIsOnCustomer(): bool
    {
        return $this->card_charge_carrier == Card::PAID_BY_CUSTOMER;
    }

    /** What the customer paid. A charge carried by the shop is not theirs. */
    public function customerTotal(): float
    {
        return $this->chargeIsOnCustomer() ? (float) $this->final_payable : $this->amount();
    }
}

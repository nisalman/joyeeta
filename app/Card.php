<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    public const PAID_BY_CUSTOMER = 1;

    public const PAID_BY_SHOP = 2;

    public const CARRIERS = [
        self::PAID_BY_CUSTOMER => 'Customer',
        self::PAID_BY_SHOP => 'Shop owner',
    ];

    /**
     * What is settled for a sale: the charge is added when the customer
     * carries it and taken off when the shop does.
     */
    public function payableFor(float $amount): float
    {
        $charge = $amount * (float) $this->charge / 100;

        return round($this->paid_person == self::PAID_BY_CUSTOMER ? $amount + $charge : $amount - $charge, 2);
    }
}

<?php

namespace App;

use App\Concerns\BelongsToLocation;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    use BelongsToLocation;

    public const PAYMENT_METHODS = [1 => 'Bank', 2 => 'MFS'];

    public function disbursement()
    {
        return $this->hasMany(Disbursement::class);
    }

    public function transaction()
    {
        return $this->hasMany(Transaction::class);
    }
}

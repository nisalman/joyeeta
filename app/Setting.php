<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /** The application keeps a single settings row. */
    public static function current(): self
    {
        return static::orderBy('id')->first()
            ?? (new static())->forceFill(['vat' => 0, 'tax' => 0, 'commission' => 0]);
    }
}

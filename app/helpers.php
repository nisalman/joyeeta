<?php

use App\Store;
use App\Support\Toaster;

function paymentName($type): string
{
    return Store::PAYMENT_METHODS[(int) $type] ?? 'MFS';
}

function money($amount): string
{
    return '৳'.number_format((float) $amount, 2);
}

function toastr(): Toaster
{
    return new Toaster();
}

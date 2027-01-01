<?php

namespace Database\Seeders;

use App\Card;
use App\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::forceCreate(['vat' => 2, 'tax' => 3, 'commission' => 5]);

        Card::forceCreate(['name' => 'Amex', 'charge' => '2', 'paid_person' => Card::PAID_BY_CUSTOMER]);
        Card::forceCreate(['name' => 'Visa', 'charge' => '1.5', 'paid_person' => Card::PAID_BY_SHOP]);
        Card::forceCreate(['name' => 'Master', 'charge' => '1.5', 'paid_person' => Card::PAID_BY_CUSTOMER]);
    }
}

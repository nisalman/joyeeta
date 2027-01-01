<?php

namespace Database\Seeders;

use App\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Ashraf Ali', 'Rubel Mia', 'Salma Khatun', 'Noman Ali', 'Farzana Islam'] as $i => $name) {
            Customer::forceCreate([
                'name' => $name,
                'mobile' => '0171000000'.$i,
                'address' => 'Dhaka',
            ]);
        }
    }
}

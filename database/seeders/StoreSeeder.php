<?php

namespace Database\Seeders;

use App\location;
use App\Store;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $stores = [
            ['Adil Store', 'DM', 1, 'City Bank'],
            ['Tom Creation', 'DM', 2, 'bKash'],
            ['Nokshi Kantha Ghor', 'DM', 1, 'DBBL'],
            ['ABC Mart', 'MD', 1, 'Islami Bank'],
            ['Taher Store', 'MD', 2, 'Nagad'],
        ];

        foreach ($stores as $i => [$name, $prefix, $method, $bank]) {
            Store::forceCreate([
                'name' => $name,
                'number' => (string) (1001 + $i),
                'contact_name' => "$name Owner",
                'contact_number' => '0190000000'.$i,
                'location_id' => location::where('prefix', $prefix)->value('id'),
                'payment_method' => $method,
                'bank_mfs_name' => $bank,
                'account_number' => '10020030'.$i,
                'payment_details' => 'Main branch',
                'is_active' => 1,
                'user_id' => 1,
            ]);
        }
    }
}

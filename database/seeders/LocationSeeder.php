<?php

namespace Database\Seeders;

use App\location;
use App\User;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('user_role_id', User::ADMIN)->value('id');
        $operator = User::where('user_role_id', User::OPERATOR)->value('id');

        foreach ([['Dhanmondi', 'DM'], ['Mohammadpur', 'MD']] as [$name, $prefix]) {
            location::forceCreate([
                'name' => $name,
                'prefix' => $prefix,
                'contact_person' => "$name Manager",
                'contact_number' => '01800000000',
                'address' => "$name, Dhaka",
                'admin_id' => $admin,
                'operator_id' => $operator,
            ]);
        }
    }
}

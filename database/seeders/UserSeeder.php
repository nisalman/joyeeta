<?php

namespace Database\Seeders;

use App\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['Super Admin', '01700000000', 'admin@admin.com', User::SUPER_ADMIN],
            ['Location Admin', '01600000000', 'ladmin@gmail.com', User::ADMIN],
            ['Operator', '01500000000', 'operator@ekshop.com', User::OPERATOR],
        ];

        foreach ($users as [$name, $mobile, $email, $role]) {
            User::forceCreate([
                'name' => $name,
                'mobile' => $mobile,
                'email' => $email,
                'address' => 'Dhaka',
                'user_role_id' => $role,
                'role_name' => User::ROLES[$role],
                'password' => bcrypt('123456'),
                'status' => 1,
            ]);
        }
    }
}

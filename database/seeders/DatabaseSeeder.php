<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Demo data for local development. The accounts use a well known password, so
 * this refuses to run in production.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('The demo seeder must not run in production.');
        }

        $this->call([
            UserSeeder::class,
            SettingSeeder::class,
            LocationSeeder::class,
            StoreSeeder::class,
            CustomerSeeder::class,
            TransactionSeeder::class,
        ]);
    }
}

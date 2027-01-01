<?php

namespace Tests;

use App\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected string $seeder = DatabaseSeeder::class;

    /**
     * The tests wipe their database, so they only ever run on the in-memory one.
     */
    protected function beforeRefreshingDatabase(): void
    {
        $connection = config('database.default');

        if (config("database.connections.$connection.database") !== ':memory:') {
            throw new RuntimeException("Refusing to run tests on the [$connection] database.");
        }
    }

    protected function user(int $role): User
    {
        return User::where('user_role_id', $role)->firstOrFail();
    }
}

<?php

namespace Tests\Feature;

use App\location;
use App\Store;
use App\Transaction;
use App\User;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AccessTest extends TestCase
{
    private const SHARED = ['dashboard', 'transaction', 'transaction/create', 'customers/search?mobile=017'];

    private const STORES = ['store', 'store/create', 'store/1/edit'];

    private const SUPER = [
        'location', 'location/create', 'location/1/edit', 'user', 'user/create', 'user/2/edit', 'disbursement', 'disbursement/create',
        'disbursement/create?location=1&store=1', 'disbursements/batchList', 'report', 'card', 'setting', 'logActivity',
    ];

    public function test_guests_only_reach_the_login_page(): void
    {
        $this->get('/login')->assertOk();

        foreach ([...self::SHARED, ...self::STORES, ...self::SUPER, 'transaction/1', 'transaction/1/invoice'] as $page) {
            $this->get("/admin/$page")->assertRedirect('/login');
        }

        foreach (['/test', '/toast', '/autocomplete?query=017', '/check-number', '/register'] as $removed) {
            $this->get($removed)->assertNotFound();
        }
    }

    #[DataProvider('roles')]
    public function test_each_role_opens_only_its_pages(int $role, array $allowed, array $denied): void
    {
        $this->actingAs($this->user($role));

        foreach ($allowed as $page) {
            $this->assertSame(200, $this->get("/admin/$page")->status(), $page);
        }
        foreach ($denied as $page) {
            $this->assertSame(403, $this->get("/admin/$page")->status(), $page);
        }
    }

    public static function roles(): array
    {
        return [
            'super admin' => [User::SUPER_ADMIN, [...self::SHARED, ...self::STORES, ...self::SUPER], []],
            'admin' => [User::ADMIN, [...self::SHARED, ...self::STORES], self::SUPER],
            'operator' => [User::OPERATOR, self::SHARED, [...self::STORES, ...self::SUPER]],
        ];
    }

    public function test_staff_cannot_touch_another_location(): void
    {
        $other = location::where('prefix', 'MD')->first();
        $other->admin_id = 999;
        $other->save();
        $store = Store::where('location_id', $other->id)->first();
        $sale = Transaction::where('location_id', $other->id)->notCancelled()->first();

        $this->actingAs($this->user(User::ADMIN));

        $this->get("/admin/transaction/$sale->id")->assertNotFound();
        $this->get("/admin/transaction/$sale->id/invoice")->assertNotFound();
        $this->patch("/admin/transaction/$sale->id/cancel")->assertNotFound();
        $this->get("/admin/store/$store->id/edit")->assertNotFound();
        $this->patch("/admin/store/$store->id/deactivate")->assertNotFound();
        $this->get("/admin/getStores/$other->id")->assertExactJson([]);
        $this->get('/admin/transaction')->assertDontSee($sale->transactionID);
        $this->assertEquals('0', $sale->fresh()->is_cancelled);
    }

    public function test_login_is_limited_to_active_accounts(): void
    {
        $operator = $this->user(User::OPERATOR);
        $login = ['email' => $operator->email, 'password' => '123456'];

        $this->post('/login', $login)->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();

        // Deactivating ends the running session
        $operator->status = 0;
        $operator->save();
        $this->app['auth']->forgetGuards();
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->assertGuest();

        $this->post('/login', $login)->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_repeated_wrong_passwords_are_locked_out(): void
    {
        foreach (range(1, 5) as $ignored) {
            $this->post('/login', ['email' => 'admin@admin.com', 'password' => 'wrong']);
        }

        $this->post('/login', ['email' => 'admin@admin.com', 'password' => '123456']);
        $this->assertGuest();
    }
}

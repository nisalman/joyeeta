<?php

namespace Tests\Feature;

use App\Card;
use App\location;
use App\Setting;
use App\Store;
use App\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ManageTest extends TestCase
{
    private array $store = [
        'storeName' => 'New Store', 'storeNumber' => '77', 'locationAdmin' => 2, 'contactName' => 'Rina', 'contactNumber' => '01711',
        'paymenMethod' => 2, 'bank_mfs_name' => 'bKash', 'acNumber' => '0171', 'paymentDetails' => '',
    ];

    public function test_super_admin_creates_a_store_in_the_chosen_location(): void
    {
        $this->actingAs($this->user(User::SUPER_ADMIN))->post('/admin/store', $this->store)->assertRedirect('/admin/store');

        $this->assertEquals(2, Store::where('name', 'New Store')->sole()->location_id);
    }

    public function test_store_payment_method_can_be_changed(): void
    {
        $this->actingAs($this->user(User::ADMIN));
        $this->assertEquals(1, Store::find(1)->payment_method);
        $this->put('/admin/store/1', $this->store)->assertRedirect('/admin/store');
        $this->assertEquals(2, Store::find(1)->payment_method);
        $this->put('/admin/store/1', ['storeName' => ''] + $this->store)->assertSessionHasErrors('storeName');
    }

    public function test_store_with_unpaid_sales_stays_active(): void
    {
        $this->actingAs($this->user(User::ADMIN))->patch('/admin/store/1/deactivate');
        $this->assertEquals(1, Store::find(1)->is_active);
    }

    public function test_user_edit_keeps_password_and_super_admin_role(): void
    {
        $admin = $this->user(User::SUPER_ADMIN);
        $form = ['name' => 'Boss', 'number' => '017', 'email' => $admin->email, 'address' => 'Dhaka', 'password' => '', 'userType' => User::OPERATOR];

        $this->actingAs($admin)->put("/admin/user/$admin->id", $form)->assertRedirect('/admin/user');
        $admin->refresh();
        $this->assertSame('Boss', $admin->name);
        $this->assertTrue($admin->isSuperAdmin());
        $this->assertTrue(Hash::check('123456', $admin->password));

        $this->put('/admin/user/2', $form)->assertSessionHasErrors('email');
        $this->patch("/admin/user/$admin->id/deactivated");
        $this->assertTrue($admin->fresh()->isActive());
    }

    public function test_user_type_cannot_be_super_admin(): void
    {
        $this->actingAs($this->user(User::SUPER_ADMIN))->post('/admin/user', [
            'name' => 'X', 'number' => '017', 'email' => 'x@example.com', 'address' => 'Dhaka', 'password' => 'password1', 'userType' => User::SUPER_ADMIN,
        ])->assertSessionHasErrors('userType');
    }

    public function test_cards_keep_their_own_carrier(): void
    {
        $this->actingAs($this->user(User::SUPER_ADMIN))->put('/admin/card', ['cards' => [
            1 => ['charge' => '2.5', 'paid_person' => 2], 2 => ['charge' => '1', 'paid_person' => 1],
        ]])->assertRedirect('/admin/card');

        $this->assertEquals([2.5, 2], [Card::find(1)->charge, Card::find(1)->paid_person]);
        $this->assertEquals([1, 1], [Card::find(2)->charge, Card::find(2)->paid_person]);
    }

    public function test_settings_and_location_are_saved(): void
    {
        $this->actingAs($this->user(User::SUPER_ADMIN));
        $this->put('/admin/setting', ['vat' => 1, 'tax' => 2, 'commission' => 7]);
        $this->assertEquals(7, Setting::current()->commission);

        $this->post('/admin/location', [
            'store_name' => 'Uttara', 'slug' => 'UT', 'contactPerson' => 'Rina', 'contactNumber' => '017', 'address' => 'Dhaka',
            'locationAdmin' => $this->user(User::ADMIN)->id, 'locationOperator' => $this->user(User::OPERATOR)->id,
        ])->assertRedirect('/admin/location');
        $this->assertTrue(location::where('prefix', 'UT')->exists());
    }
}

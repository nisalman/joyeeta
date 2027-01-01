<?php

namespace Tests\Feature;

use App\Card;
use App\Customer;
use App\Store;
use App\Transaction;
use App\User;
use Tests\TestCase;

class SaleTest extends TestCase
{
    private function sale(array $changes = []): array
    {
        $store = Store::first();

        return $changes + [
            'storeLocation' => $store->location_id,
            'store_id' => $store->id,
            'customer_number' => '01999888777',
            'customerName' => 'New Customer',
            'customerAddress' => 'Dhaka',
            'receiveable_payment' => '1000',
            'cardNo' => '41111234',
            'cardType' => Card::where('name', 'Master')->value('id'),
            'apprCode' => 'AP1',
            'dateTime' => '2027-01-01T10:37',
        ];
    }

    public function test_customer_carried_charge_is_added(): void
    {
        $this->actingAs($this->user(User::OPERATOR));
        $response = $this->post('/admin/transaction', $this->sale(['pr' => 'pr']));
        $sale = Transaction::latest('id')->first();

        $response->assertRedirect("/admin/transaction/$sale->id/invoice");
        $this->assertEquals(1015, $sale->final_payable);
        $this->assertSame('Master', $sale->card->name);
        $this->assertSame('New Customer', $sale->customer->name);
        $this->get("/admin/transaction/$sale->id/invoice")->assertSee('10:37 AM')->assertSee('৳1,015.00');
        $this->get("/admin/transaction/$sale->id")->assertJson(['card' => 'Master', 'dateTime' => '01 Jan 2027, 10:37 AM']);
    }

    public function test_shop_carried_charge_does_not_change_the_customer_total(): void
    {
        $this->actingAs($this->user(User::OPERATOR));
        $this->post('/admin/transaction', $this->sale(['cardType' => Card::where('name', 'Visa')->value('id')]));
        $sale = Transaction::latest('id')->first();

        $this->assertEquals(985, $sale->final_payable);
        $this->assertEquals(1000, $sale->customerTotal());
    }

    public function test_known_customer_is_reused(): void
    {
        $customer = Customer::first();
        $count = Customer::count();

        $this->actingAs($this->user(User::OPERATOR))->post('/admin/transaction', $this->sale(['customer_number' => $customer->mobile]));

        $this->assertSame($count, Customer::count());
        $this->assertEquals($customer->id, Transaction::latest('id')->value('customer_id'));
    }

    public function test_bad_input_is_rejected(): void
    {
        $count = Transaction::count();
        $otherStore = Store::where('location_id', '!=', Store::first()->location_id)->first();
        $inactive = Store::skip(1)->first();
        $inactive->is_active = 0;
        $inactive->save();

        $this->actingAs($this->user(User::OPERATOR));
        $this->post('/admin/transaction', $this->sale(['receiveable_payment' => '-5']))->assertSessionHasErrors('receiveable_payment');
        $this->post('/admin/transaction', $this->sale(['store_id' => $otherStore->id]))->assertSessionHasErrors('store_id');
        $this->post('/admin/transaction', $this->sale(['store_id' => $inactive->id]))->assertSessionHasErrors('store_id');
        $this->assertSame($count, Transaction::count());
    }

    public function test_list_filters(): void
    {
        $this->actingAs($this->user(User::SUPER_ADMIN));
        $cancelled = Transaction::where('is_cancelled', '1')->latest('id')->first();
        $active = Transaction::notCancelled()->latest('id')->first();

        $this->followingRedirects()->get('/admin/transaction/cancelled_list')->assertOk()
            ->assertSee($cancelled->transactionID)->assertDontSee($active->transactionID);
        $this->get('/admin/transaction?q='.$active->transactionID)->assertSee($active->transactionID)->assertDontSee($cancelled->transactionID);
    }

    public function test_dashboard_totals_leave_cancelled_sales_out(): void
    {
        $expected = Transaction::notCancelled()->where('created_at', '>=', today()->subDays(29))->get()->sum(fn ($sale) => $sale->amount());

        $response = $this->actingAs($this->user(User::SUPER_ADMIN))->get('/admin/dashboard');

        $this->assertEquals($expected, $response->viewData('sales'));
        $this->assertCount(30, $response->viewData('chart'));
    }
}

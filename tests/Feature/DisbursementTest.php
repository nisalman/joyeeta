<?php

namespace Tests\Feature;

use App\Disbursement;
use App\EkshopCommission;
use App\Store;
use App\Transaction;
use App\User;
use Tests\TestCase;

class DisbursementTest extends TestCase
{
    private Store $store;

    protected function setUp(): void
    {
        parent::setUp();
        $this->store = Store::first();
        $this->actingAs($this->user(User::SUPER_ADMIN));
    }

    /** @return array{string, \Illuminate\Support\Collection} */
    private function batch(int $size = 3): array
    {
        $sales = Transaction::where('store_id', $this->store->id)->pending()->whereNull('batch_id')->limit($size)->get();
        $this->post('/admin/disbursements/batch', ['storeID' => $this->store->id, 'transID' => $sales->modelKeys()])
            ->assertRedirect('/admin/disbursements/batchList');

        return [$sales->first()->fresh()->batch_id, $sales];
    }

    public function test_batch_is_paid_once_with_totals_from_the_server(): void
    {
        [$batch, $sales] = $this->batch();
        $total = round($sales->sum('final_payable'), 2);
        $commission = round($total * 0.05, 2);
        $pay = ['expected' => round($total - $commission, 2), 'comment' => 'ok', 'totalAmount' => 1, 'commissionAmount' => 0];

        $this->get('/admin/disbursements/batchList')->assertSee($batch);
        $this->get("/admin/disbursements/batch/$batch")->assertOk();
        $this->get("/admin/disbursements/batch/$batch/payment")->assertOk()->assertSee(money($total - $commission));
        $this->post("/admin/disbursements/batch/$batch/payment", $pay)->assertRedirect('/admin/disbursement');
        $this->post("/admin/disbursements/batch/$batch/payment", $pay)->assertRedirect('/admin/disbursements/batchList');

        $this->assertSame(1, Disbursement::where('disburse_id', $batch)->count());
        $this->assertEquals($total, Disbursement::first()->net_payable);
        $this->assertEquals($commission, EkshopCommission::sole()->amount);
        $this->assertSame(3, Transaction::where('batch_id', $batch)->where('is_disburse', '1')->count());
        $this->get('/admin/disbursement')->assertSee($batch);
        $this->get('/admin/report')->assertSee($batch);

        // Paid sales stay paid
        $this->patch("/admin/transaction/{$sales->first()->id}/cancel");
        $this->assertEquals('0', $sales->first()->fresh()->is_cancelled);
        $this->delete("/admin/disbursements/batch/$batch")->assertNotFound();
    }

    public function test_payout_stops_when_the_total_changed(): void
    {
        [$batch, $sales] = $this->batch();
        $seen = round($sales->sum('final_payable') * 0.95, 2);
        $this->patch("/admin/transaction/{$sales->first()->id}/cancel");

        $this->post("/admin/disbursements/batch/$batch/payment", ['expected' => $seen])->assertRedirect("/admin/disbursements/batch/$batch/payment");

        $this->assertSame(0, Disbursement::count());
        $this->assertNull($sales->first()->fresh()->batch_id);
    }

    public function test_batch_needs_free_sales_of_one_store(): void
    {
        $this->post('/admin/disbursements/batch', ['storeID' => $this->store->id])->assertSessionHasErrors('transID');

        $other = Transaction::where('store_id', '!=', $this->store->id)->pending()->first();
        $this->post('/admin/disbursements/batch', ['storeID' => $this->store->id, 'transID' => [$other->id]]);
        $this->assertNull($other->fresh()->batch_id);

        [$batch, $sales] = $this->batch();
        $this->post('/admin/disbursements/batch', ['storeID' => $this->store->id, 'transID' => $sales->modelKeys()]);
        $this->assertSame($batch, $sales->first()->fresh()->batch_id);
    }

    public function test_deleting_a_batch_frees_its_sales(): void
    {
        [$batch, $sales] = $this->batch();
        $this->delete("/admin/disbursements/batch/$batch")->assertRedirect('/admin/disbursements/batchList');
        $this->assertNull($sales->first()->fresh()->batch_id);
    }
}

<?php

namespace Database\Seeders;

use App\Card;
use App\Customer;
use App\Store;
use App\Transaction;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(42);

        $stores = Store::with('location')->get();
        $cards = Card::all();
        $customers = Customer::pluck('id');

        // Oldest first, like real sales
        $dates = collect(range(1, 160))
            ->map(fn () => now()->subDays(mt_rand(0, 75))->setTime(mt_rand(10, 20), mt_rand(0, 59)))
            ->sort()->values();

        foreach ($dates as $i => $soldAt) {
            $store = $stores[min(mt_rand(0, 4), mt_rand(0, 4))];
            $card = $cards->random();
            $amount = mt_rand(5, 120) * 50;

            Transaction::forceCreate([
                'transactionID' => $store->location->prefix.'-'.(1000000000 + $i),
                'invoice_no' => $store->location_id.$soldAt->format('ydmHis').$i,
                'store_id' => $store->id,
                'location_id' => $store->location_id,
                'customer_id' => $customers[$i % $customers->count()],
                'receiveable_payment' => $amount,
                'card_charge' => $card->charge,
                'card_charge_carrier' => $card->paid_person,
                'final_payable' => $card->payableFor($amount),
                'cardNo' => '4111'.mt_rand(1000, 9999),
                'cardType' => $card->id,
                'apprCode' => 'AP'.mt_rand(1000, 9999),
                'dateTime' => $soldAt,
                'is_disburse' => '0',
                'is_cancelled' => $i % 23 === 0 ? '1' : '0',
                'created_at' => min($soldAt, now()),
                'updated_at' => min($soldAt, now()),
            ]);
        }
    }
}

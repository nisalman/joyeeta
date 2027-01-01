<?php

namespace App\Http\Controllers;

use App\Card;
use App\Customer;
use App\Http\Requests\TransactionFormRequest;
use App\location;
use App\Store;
use App\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'store' => 'nullable|integer',
            'status' => 'nullable|in:pending,disbursed,cancelled',
            'from' => 'nullable|date',
            'to' => 'nullable|date',
        ]);

        $transactions = Transaction::visibleTo($request->user())
            ->with(['store', 'location', 'customer'])
            ->when($filters['q'] ?? null, fn ($query, $q) => $query->where(
                fn ($query) => $query->where('transactionID', 'like', "%{$q}%")
                    ->orWhere('invoice_no', 'like', "%{$q}%")
                    ->orWhereHas('customer', fn ($query) => $query
                        ->where('mobile', 'like', "%{$q}%")
                        ->orWhere('name', 'like', "%{$q}%"))
            ))
            ->when($filters['store'] ?? null, fn ($query, $store) => $query->where('store_id', $store))
            ->when($filters['status'] ?? null, fn ($query, $status) => match ($status) {
                'pending' => $query->pending(),
                'disbursed' => $query->where('is_disburse', '1'),
                'cancelled' => $query->where('is_cancelled', '1'),
            })
            ->when($filters['from'] ?? null, fn ($query, $from) => $query->whereDate('created_at', '>=', $from))
            ->when($filters['to'] ?? null, fn ($query, $to) => $query->whereDate('created_at', '<=', $to))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $stores = Store::visibleTo($request->user())->orderBy('name')->pluck('name', 'id');

        return view('transaction.view', compact('transactions', 'stores', 'filters'));
    }

    public function create(Request $request)
    {
        $locations = $request->user()->locations()->orderBy('name')->pluck('name', 'id');

        if ($locations->isEmpty()) {
            toastr()->error('No location is assigned to your account yet.', 'Cannot create a transaction');

            return redirect()->route('admin.home');
        }

        $locationId = old('storeLocation', $locations->count() === 1 ? $locations->keys()->first() : null);
        $stores = Store::visibleTo($request->user())
            ->where('location_id', $locationId)
            ->where('is_active', 1)
            ->orderBy('name')
            ->pluck('name', 'id');
        $cards = Card::orderBy('name')->get();

        return view('transaction.create', compact('locations', 'locationId', 'stores', 'cards'));
    }

    public function store(TransactionFormRequest $request)
    {
        $transaction = DB::transaction(function () use ($request) {
            $customer = Customer::where('mobile', $request->customer_number)->first();

            if (! $customer) {
                $customer = new Customer();
                $customer->mobile = $request->customer_number;
                $customer->name = $request->customerName;
                $customer->address = $request->customerAddress;
                $customer->save();
            }

            $card = Card::findOrFail($request->cardType);

            $transaction = new Transaction();
            $transaction->transactionID = $this->newTransactionId($request->storeLocation);
            $transaction->invoice_no = $request->storeLocation.now()->format('ydmHis');
            $transaction->store_id = $request->store_id;
            $transaction->location_id = $request->storeLocation;
            $transaction->customer_id = $customer->id;
            $transaction->receiveable_payment = $request->receiveable_payment;
            $transaction->final_payable = $card->payableFor((float) $request->receiveable_payment);
            $transaction->card_charge = $card->charge;
            $transaction->card_charge_carrier = $card->paid_person;
            $transaction->cardType = $card->id;
            $transaction->cardNo = $request->cardNo;
            $transaction->apprCode = $request->apprCode;
            $transaction->dateTime = $request->dateTime;
            $transaction->save();

            return $transaction;
        });

        // Redirecting keeps a page refresh from saving the sale twice
        return $request->has('pr')
            ? redirect()->route('transaction.invoice', $transaction)
            : redirect()->route('transaction.create')->with('successMsg', 'Transaction Successfully created');
    }

    public function show(Request $request, $id)
    {
        $transaction = $this->find($request, $id);

        return response()->json([
            'transactionID' => $transaction->transactionID,
            'invoice_no' => $transaction->invoice_no,
            'location' => $transaction->location?->name,
            'store' => $transaction->store?->name,
            'customer' => $transaction->customer?->name,
            'mobile' => $transaction->customer?->mobile,
            'address' => $transaction->customer?->address,
            'amount' => money($transaction->amount()),
            'charge' => (float) $transaction->card_charge.'% ('.(Card::CARRIERS[(int) $transaction->card_charge_carrier] ?? 'n/a').')',
            'payable' => money($transaction->final_payable),
            'card' => $transaction->card?->name,
            'cardNo' => $transaction->cardNo,
            'apprCode' => $transaction->apprCode,
            'dateTime' => $transaction->dateTime?->format('d M Y, h:i A'),
            'batch' => $transaction->batch_id,
            'invoiceUrl' => route('transaction.invoice', $transaction),
        ]);
    }

    public function invoice(Request $request, $id)
    {
        return view('print', ['transaction' => $this->find($request, $id)]);
    }

    public function cancel(Request $request, $id)
    {
        $transaction = $this->find($request, $id);

        // The condition is part of the update so a payout at the same moment wins.
        // A cancelled sale also leaves its batch, otherwise it would be paid out.
        $cancelled = Transaction::whereKey($transaction->id)
            ->where('is_disburse', '0')
            ->update(['is_cancelled' => '1', 'batch_id' => null]);

        if (! $cancelled) {
            toastr()->error('It has already been disbursed.', 'Transaction cannot be cancelled');

            return redirect()->back();
        }

        return redirect()->back()->with('successMsg', 'Transaction Successfully cancelled');
    }

    public function active(Request $request, $id)
    {
        $transaction = $this->find($request, $id);

        // Its old batch may be paid out by now, so it starts without one
        Transaction::whereKey($transaction->id)
            ->where('is_cancelled', '1')
            ->update(['is_cancelled' => '0', 'batch_id' => null]);

        return redirect()->back()->with('successMsg', 'Transaction Successfully reactivated');
    }

    private function find(Request $request, $id): Transaction
    {
        return Transaction::visibleTo($request->user())
            ->with(['store', 'location', 'customer', 'card'])
            ->findOrFail($id);
    }

    private function newTransactionId($locationId): string
    {
        $prefix = location::findOrFail($locationId)->prefix;

        do {
            $id = $prefix.'-'.random_int(1000000000, 9999999999);
        } while (Transaction::where('transactionID', $id)->exists());

        return $id;
    }
}

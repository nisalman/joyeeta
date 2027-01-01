<?php

namespace App\Http\Controllers;

use App\Disbursement;
use App\EkshopCommission;
use App\location;
use App\Setting;
use App\Store;
use App\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DisbursementController extends Controller
{
    public function index()
    {
        $disbursements = Disbursement::with('store')->where('is_disbursement', '1')->latest('id')->get();

        return view('disbursement.view', compact('disbursements'));
    }

    /**
     * Pick a store and a period, then the sales to put in a batch.
     */
    public function create(Request $request)
    {
        $filters = $request->validate([
            'location' => 'nullable|integer',
            'store' => 'nullable|required_with:location|integer|exists:stores,id',
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ], [
            'store.required_with' => 'Select a store',
        ]);

        $store = isset($filters['store']) ? Store::with('location')->find($filters['store']) : null;
        $transactions = $store
            ? Transaction::with('customer')
                ->where('store_id', $store->id)
                ->pending()
                ->whereNull('batch_id')
                ->when($filters['from'] ?? null, fn ($query, $from) => $query->whereDate('created_at', '>=', $from))
                ->when($filters['to'] ?? null, fn ($query, $to) => $query->whereDate('created_at', '<=', $to))
                ->orderBy('id')
                ->get()
            : collect();

        return view('disbursement.create', [
            'store' => $store,
            'transactions' => $transactions,
            'filters' => $filters,
            'locations' => location::orderBy('name')->pluck('name', 'id'),
            'stores' => $store ? Store::where('location_id', $store->location_id)->orderBy('name')->pluck('name', 'id') : collect(),
        ]);
    }

    public function batchDisburse(Request $request)
    {
        $data = $request->validate([
            'storeID' => 'required|integer|exists:stores,id',
            'transID' => 'required|array|min:1',
            'transID.*' => 'integer',
        ], [
            'transID.required' => 'Select at least one transaction',
        ]);

        $ids = array_unique($data['transID']);
        $batchId = $this->newBatchId(Store::findOrFail($data['storeID']));

        $added = DB::transaction(function () use ($ids, $data, $batchId) {
            $available = Transaction::whereIn('id', $ids)
                ->where('store_id', $data['storeID'])
                ->pending()
                ->whereNull('batch_id')
                ->lockForUpdate()
                ->pluck('id');

            if ($available->count() !== count($ids)) {
                return false;
            }

            Transaction::whereIn('id', $available)->update(['batch_id' => $batchId]);

            return true;
        });

        if (! $added) {
            toastr()->warning('Some of these transactions were changed or batched by someone else. Search again.', 'Batch not created');

            return redirect()->back();
        }

        return redirect()->route('disbursement.batchList')->with('successMsg', 'Batch Successfully created');
    }

    public function batchList()
    {
        $batches = Transaction::with('store.location')
            ->whereNotNull('batch_id')
            ->pending()
            ->latest('id')
            ->get()
            ->groupBy('batch_id')
            ->map(fn (Collection $transactions) => $this->totals($transactions) + [
                'store' => $transactions->first()->store,
                'count' => $transactions->count(),
                'from' => $transactions->min('created_at'),
                'to' => $transactions->max('created_at'),
            ]);

        return view('disbursement.batchList', compact('batches'));
    }

    public function batchDetail($batch)
    {
        $transactions = Transaction::with(['store.location', 'customer'])->where('batch_id', $batch)->orderBy('id')->get();
        abort_if($transactions->isEmpty(), 404);

        return view('disbursement.batch_detail', compact('batch', 'transactions'));
    }

    public function batchDelete($batch)
    {
        $deleted = Transaction::where('batch_id', $batch)->where('is_disburse', '0')->update(['batch_id' => null]);
        abort_if($deleted === 0, 404);

        return redirect()->route('disbursement.batchList')->with('successMsg', 'Disbursement batch Successfully Deleted');
    }

    public function batchPayment($batch)
    {
        $transactions = Transaction::with('store.location')->where('batch_id', $batch)->pending()->get();

        if ($transactions->isEmpty()) {
            return $this->nothingToPay();
        }

        return view('disbursement.final_disbursement', $this->totals($transactions) + [
            'batch' => $batch,
            'store' => $transactions->first()->store,
            'count' => $transactions->count(),
        ]);
    }

    public function confirmDisburse(Request $request, $batch)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,jpg,bmp,png|max:5120',
            'comment' => 'nullable|string|max:255',
            'expected' => 'required|numeric',
        ]);

        $result = DB::transaction(function () use ($request, $batch) {
            // Locked so that two confirmations cannot both pay the batch
            $transactions = Transaction::where('batch_id', $batch)->pending()->lockForUpdate()->get();

            if ($transactions->isEmpty()) {
                return 'empty';
            }

            $totals = $this->totals($transactions);

            // Someone cancelled a sale or changed the commission after the page was opened
            if (abs($totals['payable'] - (float) $request->expected) >= 0.01) {
                return 'changed';
            }

            $disbursement = new Disbursement();
            $disbursement->disburse_id = $batch;
            $disbursement->store_id = $transactions->first()->store_id;
            $disbursement->is_disbursement = '1';
            $disbursement->net_payable = $totals['total']; // holds the total before commission
            $disbursement->commission_amount = $totals['commission'];
            $disbursement->comment = $request->comment;
            $disbursement->image = $this->saveImage($request, $batch);
            $disbursement->save();

            $commission = new EkshopCommission();
            $commission->batch_id = $batch;
            $commission->amount = $totals['commission'];
            $commission->save();

            Transaction::whereKey($transactions->modelKeys())->update(['is_disburse' => '1']);

            return 'paid';
        });

        if ($result === 'empty') {
            return $this->nothingToPay();
        }

        if ($result === 'changed') {
            toastr()->warning('The batch total changed. Check the new amount and confirm again.', 'Not disbursed');

            return redirect()->route('disbursement.payment', $batch);
        }

        return redirect()->route('disbursement.index')->with('successMsg', 'Batch Successfully disbursed');
    }

    /**
     * @return array{total: float, commission: float, payable: float, rate: int}
     */
    private function totals(Collection $transactions): array
    {
        $rate = (int) Setting::current()->commission;
        $total = round((float) $transactions->sum('final_payable'), 2);
        $commission = round($total * $rate / 100, 2);

        return ['total' => $total, 'commission' => $commission, 'payable' => round($total - $commission, 2), 'rate' => $rate];
    }

    private function newBatchId(Store $store): string
    {
        do {
            $id = $store->location->prefix.'-'.random_int(100000, 999999);
        } while (Transaction::where('batch_id', $id)->exists() || Disbursement::where('disburse_id', $id)->exists());

        return $id;
    }

    private function saveImage(Request $request, string $batch): ?string
    {
        $image = $request->file('image');

        if (! $image) {
            return null;
        }

        $name = preg_replace('/[^A-Za-z0-9-]/', '', $batch).'-'.now()->toDateString().'-'.uniqid().'.'.$image->extension();
        $image->move(public_path('uploads'), $name);

        return $name;
    }

    private function nothingToPay()
    {
        toastr()->warning('This batch has already been disbursed or deleted.');

        return redirect()->route('disbursement.batchList');
    }
}

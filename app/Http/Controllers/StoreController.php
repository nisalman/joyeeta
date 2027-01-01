<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFormRequest;
use App\Store;
use App\Transaction;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        $stores = Store::visibleTo($request->user())->with('location')->orderBy('name')->get();

        return view('store.view', compact('stores'));
    }

    public function create(Request $request)
    {
        $locations = $this->locations($request);

        if ($locations->isEmpty()) {
            toastr()->error('A store needs a location. None is available to you yet.', 'Cannot create a store');

            return redirect()->route('store.index');
        }

        return view('store.form', ['store' => new Store(), 'locations' => $locations]);
    }

    public function store(StoreFormRequest $request)
    {
        $store = new Store();
        $store->user_id = $request->user()->id;
        $this->fill($store, $request)->save();

        return redirect()->route('store.index')->with('successMsg', 'Store Successfully created');
    }

    public function edit(Request $request, $id)
    {
        return view('store.form', ['store' => $this->find($request, $id), 'locations' => $this->locations($request)]);
    }

    public function update(StoreFormRequest $request, $id)
    {
        $this->fill($this->find($request, $id), $request)->save();

        return redirect()->route('store.index')->with('successMsg', 'Store Successfully Updated');
    }

    public function active(Request $request, $id)
    {
        $store = $this->find($request, $id);
        $store->is_active = 1;
        $store->save();

        return redirect()->back()->with('successMsg', 'Store Successfully reactivated');
    }

    public function deactivate(Request $request, $id)
    {
        $store = $this->find($request, $id);

        if (Transaction::where('store_id', $store->id)->pending()->exists()) {
            toastr()->error('This store has pending disbursements', 'Store can not be deactivated');

            return redirect()->back();
        }

        $store->is_active = 0;
        $store->save();

        return redirect()->back()->with('successMsg', 'Store Successfully deactivated');
    }

    /**
     * Active stores of a location, for the dependent dropdowns.
     */
    public function byLocation(Request $request, $location)
    {
        return Store::visibleTo($request->user())
            ->where('location_id', $location)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    private function find(Request $request, $id): Store
    {
        return Store::visibleTo($request->user())->findOrFail($id);
    }

    private function locations(Request $request)
    {
        return $request->user()->locations()->orderBy('name')->get();
    }

    private function fill(Store $store, StoreFormRequest $request): Store
    {
        $store->name = $request->storeName;
        $store->number = $request->storeNumber;
        $store->location_id = $request->locationAdmin;
        $store->contact_name = $request->contactName;
        $store->contact_number = $request->contactNumber;
        $store->payment_method = $request->paymenMethod;
        $store->bank_mfs_name = $request->bank_mfs_name;
        $store->account_number = $request->acNumber;
        $store->payment_details = $request->paymentDetails ?? '';

        return $store;
    }
}

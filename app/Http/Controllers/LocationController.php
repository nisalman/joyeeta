<?php

namespace App\Http\Controllers;

use App\Http\Requests\LocationFormRequest;
use App\location;
use App\User;

class LocationController extends Controller
{
    public function index()
    {
        $locations = location::with(['admin', 'operator'])->withCount('store')->orderBy('name')->get();

        return view('location.view', compact('locations'));
    }

    public function create()
    {
        return $this->form(new location());
    }

    public function store(LocationFormRequest $request)
    {
        $this->fill(new location(), $request)->save();

        return redirect()->route('location.index')->with('successMsg', 'Location Successfully Saved');
    }

    public function edit($id)
    {
        return $this->form(location::findOrFail($id));
    }

    public function update(LocationFormRequest $request, $id)
    {
        $this->fill(location::findOrFail($id), $request)->save();

        return redirect()->route('location.index')->with('successMsg', 'Location Successfully Updated');
    }

    private function form(location $location)
    {
        return view('location.form', [
            'location' => $location,
            'admins' => User::where('user_role_id', User::ADMIN)->orderBy('name')->pluck('name', 'id'),
            'operators' => User::where('user_role_id', User::OPERATOR)->orderBy('name')->pluck('name', 'id'),
        ]);
    }

    private function fill(location $location, LocationFormRequest $request): location
    {
        $location->name = $request->store_name;
        $location->prefix = $request->slug;
        $location->contact_person = $request->contactPerson;
        $location->contact_number = $request->contactNumber;
        $location->address = $request->address;
        $location->admin_id = $request->locationAdmin;
        $location->operator_id = $request->locationOperator;

        return $location;
    }
}

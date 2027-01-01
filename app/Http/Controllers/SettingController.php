<?php

namespace App\Http\Controllers;

use App\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        return view('setting.view', ['settings' => Setting::current()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'vat' => 'required|integer|between:0,100',
            'tax' => 'required|integer|between:0,100',
            'commission' => 'required|integer|between:0,100',
        ]);

        Setting::current()->forceFill($data)->save();

        return redirect()->route('setting.index')->with('successMsg', 'Settings Successfully Updated');
    }
}

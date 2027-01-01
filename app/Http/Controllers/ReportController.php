<?php

namespace App\Http\Controllers;

use App\EkshopCommission;

class ReportController extends Controller
{
    public function index()
    {
        return view('report.view', ['commissions' => EkshopCommission::latest('id')->get()]);
    }
}

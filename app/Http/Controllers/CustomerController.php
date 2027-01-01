<?php

namespace App\Http\Controllers;

use App\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Suggestions for the sale form while a mobile number is typed.
     */
    public function search(Request $request)
    {
        $mobile = preg_replace('/\D/', '', (string) $request->query('mobile'));

        if (strlen($mobile) < 3) {
            return response()->json([]);
        }

        return Customer::where('mobile', 'like', "%{$mobile}%")
            ->orderBy('mobile')
            ->limit(8)
            ->get(['name', 'mobile', 'address']);
    }
}

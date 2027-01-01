<?php

namespace App\Http\Controllers;

use App\Helpers\LogActivity;
use App\Store;
use App\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    private const RANGES = [7, 30, 90];

    public function index(Request $request)
    {
        $user = $request->user();
        $days = in_array($request->integer('days'), self::RANGES) ? $request->integer('days') : 30;
        $from = today()->subDays($days - 1);

        $visible = fn () => Transaction::visibleTo($user);
        $sold = fn () => $visible()->notCancelled()->where('transactions.created_at', '>=', $from);
        $sum = DB::raw(Transaction::AMOUNT_SQL);

        $perDay = $sold()
            ->selectRaw('DATE(created_at) as day, SUM('.Transaction::AMOUNT_SQL.') as total, COUNT(*) as sales')
            ->groupByRaw('DATE(created_at)')
            ->get()
            ->keyBy('day');

        $chart = collect(range(0, $days - 1))->map(function ($i) use ($from, $perDay) {
            $date = $from->copy()->addDays($i);
            $row = $perDay->get($date->toDateString());

            return ['date' => $date->format('d M Y'), 'total' => (float) ($row->total ?? 0), 'sales' => (int) ($row->sales ?? 0)];
        });

        $previous = (float) $visible()->notCancelled()
            ->where('created_at', '>=', $from->copy()->subDays($days))
            ->where('created_at', '<', $from)
            ->sum($sum);
        $sales = $chart->sum('total');

        $topStores = $sold()
            ->join('stores', 'stores.id', '=', 'transactions.store_id')
            ->selectRaw('stores.name, SUM('.Transaction::AMOUNT_SQL.') as total')
            ->groupBy('stores.id', 'stores.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return view('admin.home', [
            'days' => $days,
            'ranges' => self::RANGES,
            'chart' => $chart,
            'sales' => $sales,
            'change' => $previous > 0 ? ($sales - $previous) / $previous * 100 : null,
            'salesCount' => $chart->sum('sales'),
            'pending' => (float) $visible()->pending()->sum('final_payable'),
            'pendingCount' => $visible()->pending()->count(),
            'activeStores' => Store::visibleTo($user)->where('is_active', 1)->count(),
            'locationCount' => $user->locations()->count(),
            'topStores' => $topStores,
            'recent' => $visible()->with(['store', 'customer'])->latest('id')->limit(6)->get(),
        ]);
    }

    public function logActivity()
    {
        return view('logActivity', ['logs' => LogActivity::logActivityLists()]);
    }
}

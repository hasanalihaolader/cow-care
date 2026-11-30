<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\ReportService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(ReportService $reports): View
    {
        $start = now()->startOfMonth()->toDateString();
        $end = now()->endOfMonth()->toDateString();

        return view('dashboard', [
            'balance' => $reports->totalBalance(),
            'month' => $reports->totals($start, $end),
            'lifetime' => $reports->totals(),
            'trend' => $reports->lastMonths(6),
            'balances' => $reports->accountBalances(),
            'recent' => Transaction::with(['category', 'account'])->latest('date')->latest('id')->limit(8)->get(),
            'topExpenses' => $reports->byCategory(Transaction::EXPENSE, $start, $end)->take(5),
        ]);
    }
}

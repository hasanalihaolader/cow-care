<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Transaction;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(private ReportService $reports) {}

    public function summary(Request $request): View
    {
        [$from, $to] = $this->range($request);

        return view('reports.summary', [
            'from' => $from,
            'to' => $to,
            'totals' => $this->reports->totals($from, $to),
            'income' => $this->reports->byCategory(Transaction::INCOME, $from, $to),
            'expense' => $this->reports->byCategory(Transaction::EXPENSE, $from, $to),
            'balances' => $this->reports->accountBalances(),
        ]);
    }

    public function monthly(Request $request): View
    {
        $year = (int) $request->query('year', now()->year);
        $months = $this->reports->monthly($year);

        return view('reports.monthly', [
            'year' => $year,
            'months' => $months,
            'totalIncome' => $months->sum('income'),
            'totalExpense' => $months->sum('expense'),
        ]);
    }

    public function categories(Request $request): View
    {
        $mode = in_array($request->query('mode'), ['monthly', 'yearly', 'all']) ? $request->query('mode') : 'monthly';
        $year = (int) $request->query('year', now()->year);
        $month = min(12, max(1, (int) $request->query('month', now()->month)));

        [$from, $to, $title] = match ($mode) {
            'monthly' => [
                Carbon::create($year, $month, 1)->toDateString(),
                Carbon::create($year, $month, 1)->endOfMonth()->toDateString(),
                \App\Support\Money::digits(Carbon::create($year, $month, 1)->translatedFormat('F Y')),
            ],
            'yearly' => ["{$year}-01-01", "{$year}-12-31", (string) $year],
            'all' => [null, null, __('All time')],
        };

        $breakdown = $this->reports->categoryBreakdown($from, $to);

        return view('reports.categories', [
            'mode' => $mode,
            'year' => $year,
            'month' => $month,
            'title' => $title,
            'breakdown' => $breakdown,
            'net' => $breakdown['income']['sum'] - $breakdown['expense']['sum'],
            'matrix' => $mode === 'yearly' ? $this->reports->categoryMonthly($year) : null,
        ]);
    }

    public function ledger(Request $request): View|StreamedResponse
    {
        [$from, $to] = $this->range($request);
        $accountId = $request->integer('account_id') ?: null;
        $ledger = $this->reports->ledger($from, $to, $accountId);

        if ($request->query('export') === 'csv') {
            return $this->csv($ledger, $from, $to);
        }

        return view('reports.ledger', [
            'from' => $from,
            'to' => $to,
            'accountId' => $accountId,
            'accounts' => Account::orderBy('name')->get(),
            'ledger' => $ledger,
        ]);
    }

    private function range(Request $request): array
    {
        $from = $this->date($request->query('from')) ?? now()->startOfMonth()->toDateString();
        $to = $this->date($request->query('to')) ?? now()->endOfMonth()->toDateString();

        return $from > $to ? [$to, $from] : [$from, $to];
    }

    private function date(?string $value): ?string
    {
        try {
            return $value ? Carbon::parse($value)->toDateString() : null;
        } catch (\Throwable) {
            return null;
        }
    }

    private function csv(array $ledger, string $from, string $to): StreamedResponse
    {
        return response()->streamDownload(function () use ($ledger) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Date', 'Type', 'Category', 'Account', 'Party', 'Reference', 'Note', 'Income', 'Expense', 'Balance']);
            fputcsv($out, ['', '', '', '', '', '', 'Opening balance', '', '', $ledger['opening']]);

            foreach ($ledger['rows'] as $row) {
                $t = $row['transaction'];
                fputcsv($out, [
                    $t->date->toDateString(),
                    $t->type,
                    $t->category->name,
                    $t->account->name,
                    $t->party,
                    $t->reference,
                    $t->note,
                    $t->isIncome() ? $t->amount : '',
                    $t->isIncome() ? '' : $t->amount,
                    $row['balance'],
                ]);
            }

            fputcsv($out, ['', '', '', '', '', '', 'Closing balance', '', '', $ledger['closing']]);
            fclose($out);
        }, "cowcare-ledger-{$from}-to-{$to}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}

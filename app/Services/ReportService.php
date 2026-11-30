<?php

namespace App\Services;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class ReportService
{
    public function totals(?string $from = null, ?string $to = null, ?int $accountId = null): array
    {
        $rows = Transaction::query()
            ->between($from, $to)
            ->when($accountId, fn ($q) => $q->where('account_id', $accountId))
            ->selectRaw('type, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('type')
            ->get()
            ->keyBy('type');

        $income = (float) ($rows[Transaction::INCOME]->total ?? 0);
        $expense = (float) ($rows[Transaction::EXPENSE]->total ?? 0);

        return [
            'income' => $income,
            'expense' => $expense,
            'net' => $income - $expense,
            'count' => (int) $rows->sum('count'),
        ];
    }

    public function byCategory(string $type, ?string $from, ?string $to): Collection
    {
        $rows = Transaction::query()
            ->where('type', $type)
            ->between($from, $to)
            ->with('category')
            ->selectRaw('category_id, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('category_id')
            ->orderByDesc('total')
            ->get();

        $sum = (float) $rows->sum('total');

        return $rows->map(fn ($row) => [
            'name' => $row->category->label(),
            'total' => (float) $row->total,
            'count' => (int) $row->count,
            'percent' => $sum > 0 ? round($row->total / $sum * 100, 1) : 0,
        ]);
    }

    public function categoryBreakdown(?string $from, ?string $to): array
    {
        $totals = Transaction::query()
            ->between($from, $to)
            ->selectRaw('category_id, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('category_id')
            ->get()
            ->keyBy('category_id');

        $result = [];

        foreach ([Transaction::INCOME, Transaction::EXPENSE] as $type) {
            $categories = Category::where('type', $type)->orderBy('name')->get();
            $sum = (float) $categories->sum(fn ($c) => $totals[$c->id]->total ?? 0);

            $result[$type] = [
                'sum' => $sum,
                'count' => (int) $categories->sum(fn ($c) => $totals[$c->id]->count ?? 0),
                'rows' => $categories->map(fn ($c) => [
                    'name' => $c->label(),
                    'total' => (float) ($totals[$c->id]->total ?? 0),
                    'count' => (int) ($totals[$c->id]->count ?? 0),
                    'percent' => $sum > 0 ? round(($totals[$c->id]->total ?? 0) / $sum * 100, 1) : 0,
                ])->sortByDesc('total')->values(),
            ];
        }

        return $result;
    }

    public function categoryMonthly(int $year): array
    {
        $transactions = Transaction::query()->whereYear('date', $year)->get(['category_id', 'date', 'amount']);

        $result = [];

        foreach ([Transaction::INCOME, Transaction::EXPENSE] as $type) {
            $result[$type] = Category::where('type', $type)->orderBy('name')->get()->map(function ($c) use ($transactions) {
                $mine = $transactions->where('category_id', $c->id);
                $months = collect(range(1, 12))->map(fn ($m) => (float) $mine->filter(fn ($t) => (int) $t->date->format('n') === $m)->sum('amount'));

                return ['name' => $c->label(), 'months' => $months, 'total' => (float) $months->sum()];
            });
        }

        return $result;
    }

    public function monthly(int $year): Collection
    {
        $transactions = Transaction::query()
            ->whereYear('date', $year)
            ->get(['type', 'date', 'amount']);

        return collect(range(1, 12))->map(function (int $month) use ($transactions, $year) {
            $inMonth = $transactions->filter(fn ($t) => (int) $t->date->format('n') === $month);
            $income = (float) $inMonth->where('type', Transaction::INCOME)->sum('amount');
            $expense = (float) $inMonth->where('type', Transaction::EXPENSE)->sum('amount');

            return [
                'label' => Carbon::create($year, $month, 1)->translatedFormat('F'),
                'income' => $income,
                'expense' => $expense,
                'net' => $income - $expense,
            ];
        });
    }

    public function lastMonths(int $count): Collection
    {
        $start = now()->startOfMonth()->subMonths($count - 1);

        $transactions = Transaction::query()
            ->where('date', '>=', $start->toDateString())
            ->get(['type', 'date', 'amount']);

        return collect(range(0, $count - 1))->map(function (int $offset) use ($start, $transactions) {
            $month = $start->copy()->addMonths($offset);
            $inMonth = $transactions->filter(fn ($t) => $t->date->isSameMonth($month));
            $income = (float) $inMonth->where('type', Transaction::INCOME)->sum('amount');
            $expense = (float) $inMonth->where('type', Transaction::EXPENSE)->sum('amount');

            return [
                'label' => $month->translatedFormat('M'),
                'income' => $income,
                'expense' => $expense,
                'net' => $income - $expense,
            ];
        });
    }

    public function accountBalances(): Collection
    {
        return Account::orderBy('name')->get()->map(fn (Account $a) => [
            'account' => $a,
            'balance' => $a->balance(),
        ]);
    }

    public function totalBalance(): float
    {
        return (float) $this->accountBalances()->sum('balance');
    }

    public function ledger(string $from, string $to, ?int $accountId): array
    {
        $accounts = Account::query()->when($accountId, fn ($q) => $q->whereKey($accountId))->get();

        $opening = (float) $accounts->sum('opening_balance');

        $before = Transaction::query()
            ->whereDate('date', '<', $from)
            ->when($accountId, fn ($q) => $q->where('account_id', $accountId))
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE -amount END), 0) as net")
            ->value('net');

        $opening += (float) $before;

        $running = $opening;

        $rows = Transaction::query()
            ->with(['category', 'account'])
            ->between($from, $to)
            ->when($accountId, fn ($q) => $q->where('account_id', $accountId))
            ->orderBy('date')
            ->orderBy('id')
            ->get()
            ->map(function (Transaction $t) use (&$running) {
                $running += $t->isIncome() ? (float) $t->amount : -(float) $t->amount;

                return ['transaction' => $t, 'balance' => $running];
            });

        return ['opening' => $opening, 'rows' => $rows, 'closing' => $running];
    }
}

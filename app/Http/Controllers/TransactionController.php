<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use App\Services\ReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request, ReportService $reports): View
    {
        $query = $this->filtered($request);

        $totals = [
            'income' => (float) (clone $query)->where('type', Transaction::INCOME)->sum('amount'),
            'expense' => (float) (clone $query)->where('type', Transaction::EXPENSE)->sum('amount'),
        ];

        return view('transactions.index', [
            'transactions' => $query->with(['category', 'account'])->latest('date')->latest('id')->paginate(20)->withQueryString(),
            'totals' => $totals,
            'categories' => Category::orderBy('type')->orderBy('name')->get(),
            'accounts' => Account::orderBy('name')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $type = $request->query('type') === Transaction::EXPENSE ? Transaction::EXPENSE : Transaction::INCOME;

        return view('transactions.form', [
            'transaction' => new Transaction(['type' => $type, 'date' => now()]),
            ...$this->formData($type),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Transaction::create($this->validated($request) + ['user_id' => $request->user()->id]);

        return redirect()->route('transactions.index')->with('status', __('Entry saved.'));
    }

    public function edit(Transaction $transaction): View
    {
        return view('transactions.form', [
            'transaction' => $transaction,
            ...$this->formData($transaction->type),
        ]);
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $transaction->update($this->validated($request));

        return redirect()->route('transactions.index')->with('status', __('Entry updated.'));
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $transaction->delete();

        return redirect()->route('transactions.index')->with('status', __('Entry deleted.'));
    }

    private function filtered(Request $request)
    {
        return Transaction::query()
            ->when($request->query('type'), fn ($q, $v) => $q->where('type', $v))
            ->when($request->query('category_id'), fn ($q, $v) => $q->where('category_id', $v))
            ->when($request->query('account_id'), fn ($q, $v) => $q->where('account_id', $v))
            ->between($request->query('from'), $request->query('to'))
            ->when($request->query('q'), function ($q, $term) {
                $q->where(fn ($w) => $w
                    ->where('party', 'like', "%{$term}%")
                    ->orWhere('note', 'like', "%{$term}%")
                    ->orWhere('reference', 'like', "%{$term}%"));
            });
    }

    private function formData(string $type): array
    {
        return [
            'categories' => Category::where('type', $type)->orderBy('name')->get(),
            'accounts' => Account::orderBy('name')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        $type = $request->input('type');

        return $request->validate([
            'type' => ['required', Rule::in([Transaction::INCOME, Transaction::EXPENSE])],
            'date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'category_id' => ['required', Rule::exists('categories', 'id')->where('type', $type)],
            'account_id' => ['required', 'exists:accounts,id'],
            'party' => ['nullable', 'string', 'max:255'],
            'reference' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}

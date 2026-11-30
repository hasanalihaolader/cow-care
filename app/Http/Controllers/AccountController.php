<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(): View
    {
        return view('accounts.index', ['accounts' => Account::withCount('transactions')->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Account::create($this->validated($request));

        return back()->with('status', __('Account added.'));
    }

    public function update(Request $request, Account $account): RedirectResponse
    {
        $account->update($this->validated($request));

        return back()->with('status', __('Account updated.'));
    }

    public function destroy(Account $account): RedirectResponse
    {
        if ($account->transactions()->exists()) {
            return back()->withErrors(['account' => __('This account has entries and cannot be deleted.')]);
        }

        $account->delete();

        return back()->with('status', __('Account deleted.'));
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'opening_balance' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
        ]);

        $data['opening_balance'] ??= 0;

        return $data;
    }
}

@use('App\Support\Money')
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Income & Expense') }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('transactions.create', ['type' => 'income']) }}" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">+ {{ __('Add Income') }}</a>
                <a href="{{ route('transactions.create', ['type' => 'expense']) }}" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-md text-sm font-semibold">+ {{ __('Add Expense') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <x-flash />

            <form method="GET" class="bg-white p-4 shadow-sm sm:rounded-lg grid gap-3 sm:grid-cols-3 lg:grid-cols-7 text-sm">
                <select name="type" class="rounded-md border-gray-300">
                    <option value="">{{ __('All types') }}</option>
                    <option value="income" @selected(request('type') === 'income')>{{ __('Income') }}</option>
                    <option value="expense" @selected(request('type') === 'expense')>{{ __('Expense') }}</option>
                </select>
                <select name="category_id" class="rounded-md border-gray-300">
                    <option value="">{{ __('All categories') }}</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->label() }} ({{ __(ucfirst($c->type)) }})</option>
                    @endforeach
                </select>
                <select name="account_id" class="rounded-md border-gray-300">
                    <option value="">{{ __('All accounts') }}</option>
                    @foreach ($accounts as $a)
                        <option value="{{ $a->id }}" @selected(request('account_id') == $a->id)>{{ __($a->name) }}</option>
                    @endforeach
                </select>
                <input type="date" name="from" value="{{ request('from') }}" class="rounded-md border-gray-300" title="{{ __('From') }}">
                <input type="date" name="to" value="{{ request('to') }}" class="rounded-md border-gray-300" title="{{ __('To') }}">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Search party, note, reference') }}" class="rounded-md border-gray-300">
                <div class="flex gap-2">
                    <x-primary-button>{{ __('Filter') }}</x-primary-button>
                    <a href="{{ route('transactions.index') }}" class="self-center text-gray-600 hover:underline">{{ __('Reset') }}</a>
                </div>
            </form>

            <div class="grid gap-4 sm:grid-cols-3">
                <x-stat :label="__('Income')" :value="Money::format($totals['income'])" tone="green" />
                <x-stat :label="__('Expense')" :value="Money::format($totals['expense'])" tone="red" />
                <x-stat :label="__('Net')" :value="Money::format($totals['income'] - $totals['expense'])" :tone="$totals['income'] >= $totals['expense'] ? 'green' : 'red'" />
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                @include('transactions._table', ['transactions' => $transactions, 'actions' => true])
            </div>

            {{ $transactions->links() }}
        </div>
    </div>
</x-app-layout>

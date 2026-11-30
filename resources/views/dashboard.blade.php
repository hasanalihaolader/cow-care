@use('App\Support\Money')
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Dashboard') }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('transactions.create', ['type' => 'income']) }}" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">+ {{ __('Add Income') }}</a>
                <a href="{{ route('transactions.create', ['type' => 'expense']) }}" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-md text-sm font-semibold">+ {{ __('Add Expense') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <x-stat :label="__('Farm Balance')" :value="Money::format($balance)" :tone="$balance >= 0 ? 'green' : 'red'" />
                <x-stat :label="__('This Month Income')" :value="Money::format($month['income'])" tone="green" />
                <x-stat :label="__('This Month Expense')" :value="Money::format($month['expense'])" tone="red" />
                <x-stat :label="__('This Month Profit')" :value="Money::format($month['net'])" :tone="$month['net'] >= 0 ? 'green' : 'red'" />
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 bg-white p-6 shadow-sm sm:rounded-lg">
                    <h3 class="font-semibold text-gray-800 mb-4">{{ __('Last 6 months') }}</h3>
                    <x-bar-chart :data="$trend" />
                </div>

                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <h3 class="font-semibold text-gray-800 mb-4">{{ __('Account Balances') }}</h3>
                    <ul class="divide-y divide-gray-100 text-sm">
                        @foreach ($balances as $row)
                            <li class="flex justify-between py-2">
                                <span>{{ __($row['account']->name) }}</span>
                                <span class="font-medium">{{ Money::format($row['balance']) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                    <div class="flex items-center justify-between p-6 pb-3">
                        <h3 class="font-semibold text-gray-800">{{ __('Recent Entries') }}</h3>
                        <a href="{{ route('transactions.index') }}" class="text-sm text-brand-700 hover:underline">{{ __('View all') }}</a>
                    </div>
                    @include('transactions._table', ['transactions' => $recent, 'actions' => false])
                </div>

                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <h3 class="font-semibold text-gray-800 mb-4">{{ __('Top expenses this month') }}</h3>
                    @forelse ($topExpenses as $row)
                        <div class="mb-3">
                            <div class="flex justify-between text-sm"><span>{{ $row['name'] }}</span><span>{{ Money::format($row['total']) }}</span></div>
                            <div class="h-2 bg-gray-100 rounded mt-1"><div class="h-2 bg-red-400 rounded" style="width: {{ $row['percent'] }}%"></div></div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">{{ __('No entries yet.') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

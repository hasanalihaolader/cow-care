@use('App\Support\Money')
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Reports') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @include('reports._tabs')
            @include('reports._range', ['from' => $from, 'to' => $to, 'extra' => view('reports._account-filter', ['accounts' => $accounts, 'accountId' => $accountId])])

            <div class="flex items-center justify-between print:hidden">
                <p class="text-sm text-gray-600">{{ __('Day-by-day statement with running balance.') }}</p>
                <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="text-sm text-brand-700 hover:underline">{{ __('Download CSV') }}</a>
            </div>

            <div class="hidden print:block statement-head">
                <h1>{{ __('Ledger / Statement') }}</h1>
                <p class="company">{{ config('app.name') }}</p>
                <p>
                    {{ \App\Support\Money::digits(\Illuminate\Support\Carbon::parse($from)->translatedFormat('d M Y')) }} – {{ \App\Support\Money::digits(\Illuminate\Support\Carbon::parse($to)->translatedFormat('d M Y')) }}
                    · {{ $accountId ? __($accounts->firstWhere('id', $accountId)?->name) : __('All accounts') }}
                </p>
            </div>

            <div class="statement bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 text-start font-medium">{{ __('Date') }}</th>
                            <th class="px-4 py-3 text-start font-medium">{{ __('Category') }}</th>
                            <th class="px-4 py-3 text-start font-medium">{{ __('Party / Note') }}</th>
                            <th class="px-4 py-3 text-end font-medium">{{ __('Income') }}</th>
                            <th class="px-4 py-3 text-end font-medium">{{ __('Expense') }}</th>
                            <th class="px-4 py-3 text-end font-medium">{{ __('Balance') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr class="bg-gray-50 font-medium opening-row">
                            <td colspan="5" class="px-4 py-2">{{ __('Opening balance') }}</td>
                            <td class="px-4 py-2 text-end">{{ Money::format($ledger['opening']) }}</td>
                        </tr>
                        @foreach ($ledger['rows'] as $row)
                            @php($t = $row['transaction'])
                            <tr>
                                <td class="px-4 py-2 whitespace-nowrap">{{ \App\Support\Money::digits($t->date->translatedFormat('d M Y')) }}</td>
                                <td class="px-4 py-2">{{ $t->category->label() }}</td>
                                <td class="px-4 py-2">{{ $t->party }} <span class="text-xs text-gray-500">{{ $t->note }}</span></td>
                                <td class="px-4 py-2 text-end text-brand-700">{{ $t->isIncome() ? Money::format($t->amount) : '' }}</td>
                                <td class="px-4 py-2 text-end text-red-600">{{ $t->isIncome() ? '' : Money::format($t->amount) }}</td>
                                <td class="px-4 py-2 text-end">{{ Money::format($row['balance']) }}</td>
                            </tr>
                        @endforeach
                        <tr class="bg-gray-50 font-semibold total-row">
                            <td colspan="3" class="px-4 py-3">{{ __('Total') }}</td>
                            <td class="px-4 py-3 text-end">{{ Money::format($ledger['rows']->filter(fn ($r) => $r['transaction']->isIncome())->sum(fn ($r) => $r['transaction']->amount)) }}</td>
                            <td class="px-4 py-3 text-end">{{ Money::format($ledger['rows']->reject(fn ($r) => $r['transaction']->isIncome())->sum(fn ($r) => $r['transaction']->amount)) }}</td>
                            <td class="px-4 py-3"></td>
                        </tr>
                        <tr class="bg-gray-50 font-semibold grand-row">
                            <td colspan="5" class="px-4 py-3">{{ __('Closing balance') }}</td>
                            <td class="px-4 py-3 text-end">{{ Money::format($ledger['closing']) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

@use('App\Support\Money')
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Reports') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @include('reports._tabs')

            <form method="GET" class="flex items-center gap-2 text-sm print:hidden">
                <label>{{ __('Year') }}</label>
                <select name="year" onchange="this.form.submit()" class="rounded-md border-gray-300">
                    @foreach (range(now()->year + 1, now()->year - 6) as $y)
                        <option value="{{ $y }}" @selected($y === $year)>{{ Money::digits($y) }}</option>
                    @endforeach
                </select>
                <button type="button" onclick="window.print()" class="ms-auto text-gray-700 hover:underline">{{ __('Print') }}</button>
            </form>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <x-bar-chart :data="$months" />
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 text-start font-medium">{{ __('Month') }}</th>
                            <th class="px-4 py-3 text-end font-medium">{{ __('Income') }}</th>
                            <th class="px-4 py-3 text-end font-medium">{{ __('Expense') }}</th>
                            <th class="px-4 py-3 text-end font-medium">{{ __('Profit / Loss') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($months as $m)
                            <tr>
                                <td class="px-4 py-2">{{ $m['label'] }}</td>
                                <td class="px-4 py-2 text-end text-brand-700">{{ Money::format($m['income']) }}</td>
                                <td class="px-4 py-2 text-end text-red-600">{{ Money::format($m['expense']) }}</td>
                                <td class="px-4 py-2 text-end font-medium {{ $m['net'] >= 0 ? 'text-brand-700' : 'text-red-600' }}">{{ Money::format($m['net']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50 font-semibold">
                        <tr>
                            <td class="px-4 py-3">{{ __('Total') }}</td>
                            <td class="px-4 py-3 text-end">{{ Money::format($totalIncome) }}</td>
                            <td class="px-4 py-3 text-end">{{ Money::format($totalExpense) }}</td>
                            <td class="px-4 py-3 text-end">{{ Money::format($totalIncome - $totalExpense) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

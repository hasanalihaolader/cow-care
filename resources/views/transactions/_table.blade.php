@use('App\Support\Money')

<table class="min-w-full divide-y divide-gray-200 text-sm">
    <thead class="bg-gray-50 text-gray-600">
        <tr>
            <th class="px-4 py-3 text-start font-medium">{{ __('Date') }}</th>
            <th class="px-4 py-3 text-start font-medium">{{ __('Category') }}</th>
            <th class="px-4 py-3 text-start font-medium">{{ __('Party / Note') }}</th>
            <th class="px-4 py-3 text-start font-medium">{{ __('Account') }}</th>
            <th class="px-4 py-3 text-end font-medium">{{ __('Amount') }}</th>
            @if ($actions)<th class="px-4 py-3"></th>@endif
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-100">
        @forelse ($transactions as $t)
            <tr>
                <td class="px-4 py-3 whitespace-nowrap">{{ \App\Support\Money::digits($t->date->translatedFormat('d M Y')) }}</td>
                <td class="px-4 py-3">{{ $t->category->label() }}</td>
                <td class="px-4 py-3">
                    {{ $t->party }}
                    @if ($t->note)<span class="block text-xs text-gray-500">{{ \Illuminate\Support\Str::limit($t->note, 60) }}</span>@endif
                </td>
                <td class="px-4 py-3">{{ __($t->account->name) }}</td>
                <td class="px-4 py-3 text-end font-medium whitespace-nowrap {{ $t->isIncome() ? 'text-brand-700' : 'text-red-600' }}">
                    {{ $t->isIncome() ? '+' : '−' }} {{ Money::format($t->amount) }}
                </td>
                @if ($actions)
                    <td class="px-4 py-3 text-end whitespace-nowrap">
                        <a href="{{ route('transactions.edit', $t) }}" class="text-brand-700 hover:underline">{{ __('Edit') }}</a>
                        <form method="POST" action="{{ route('transactions.destroy', $t) }}" class="inline ms-3" onsubmit="return confirm('{{ __('Delete this entry?') }}')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">{{ __('Delete') }}</button>
                        </form>
                    </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">{{ __('No entries yet.') }}</td></tr>
        @endforelse
    </tbody>
</table>

@use('App\Support\Money')
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Accounts') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <x-flash />
            <p class="text-sm text-gray-600">{{ __('Accounts are where your money is kept: cash in hand, bank, bKash. Set the opening balance you already have.') }}</p>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <table class="min-w-full text-sm">
                    <thead class="text-gray-600">
                        <tr>
                            <th class="pb-2 text-start font-medium">{{ __('Name') }}</th>
                            <th class="pb-2 text-start font-medium">{{ __('Opening Balance') }}</th>
                            <th class="pb-2 text-end font-medium">{{ __('Current Balance') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($accounts as $a)
                            <tr>
                                <td colspan="2" class="py-2 pe-2">
                                    <form method="POST" action="{{ route('accounts.update', $a) }}" class="flex gap-2">
                                        @csrf @method('PUT')
                                        <input name="name" value="{{ __($a->name) }}" class="flex-1 rounded-md border-gray-300 text-sm py-1" required>
                                        <input name="opening_balance" type="number" step="0.01" min="0" value="{{ $a->opening_balance }}" class="w-32 rounded-md border-gray-300 text-sm py-1">
                                        <button class="text-brand-700 hover:underline">{{ __('Save') }}</button>
                                    </form>
                                </td>
                                <td class="py-2 text-end font-medium whitespace-nowrap">{{ Money::format($a->balance()) }}</td>
                                <td class="py-2 text-end ps-3">
                                    <form method="POST" action="{{ route('accounts.destroy', $a) }}" onsubmit="return confirm('{{ __('Delete this account?') }}')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:underline">{{ __('Delete') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <form method="POST" action="{{ route('accounts.store') }}" class="mt-6 flex flex-wrap gap-2">
                    @csrf
                    <input name="name" placeholder="{{ __('New account name') }}" class="flex-1 rounded-md border-gray-300 text-sm" required>
                    <input name="opening_balance" type="number" step="0.01" min="0" placeholder="{{ __('Opening Balance') }}" class="w-40 rounded-md border-gray-300 text-sm">
                    <x-primary-button>{{ __('Add') }}</x-primary-button>
                </form>
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                <x-input-error :messages="$errors->get('opening_balance')" class="mt-2" />
            </div>
        </div>
    </div>
</x-app-layout>

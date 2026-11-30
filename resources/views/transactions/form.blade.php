@php($isIncome = $transaction->type === 'income')
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $transaction->exists ? __('Edit Entry') : ($isIncome ? __('Add Income') : __('Add Expense')) }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ $transaction->exists ? route('transactions.update', $transaction) : route('transactions.store') }}" class="bg-white p-6 shadow-sm sm:rounded-lg space-y-4 border-t-4 {{ $isIncome ? 'border-brand-500' : 'border-red-400' }}">
                @csrf
                @if ($transaction->exists) @method('PUT') @endif
                <input type="hidden" name="type" value="{{ $transaction->type }}">

                <div>
                    <x-input-label for="date" :value="__('Date')" />
                    <x-text-input id="date" name="date" type="date" class="mt-1 block w-full" :value="old('date', $transaction->date?->toDateString())" required />
                    <x-input-error :messages="$errors->get('date')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="amount" :value="__('Amount')" />
                    <x-text-input id="amount" name="amount" type="number" step="0.01" min="0.01" class="mt-1 block w-full" :value="old('amount', $transaction->amount)" required autofocus />
                    <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="category_id" :value="__('Category')" />
                    <select id="category_id" name="category_id" class="mt-1 block w-full rounded-md border-gray-300" required>
                        <option value="">—</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}" @selected(old('category_id', $transaction->category_id) == $c->id)>{{ $c->label() }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="account_id" :value="__('Account')" />
                    <select id="account_id" name="account_id" class="mt-1 block w-full rounded-md border-gray-300" required>
                        @foreach ($accounts as $a)
                            <option value="{{ $a->id }}" @selected(old('account_id', $transaction->account_id) == $a->id)>{{ __($a->name) }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('account_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="party" :value="$isIncome ? __('Received from') : __('Paid to')" />
                    <x-text-input id="party" name="party" type="text" class="mt-1 block w-full" :value="old('party', $transaction->party)" />
                    <x-input-error :messages="$errors->get('party')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="reference" :value="__('Reference / Memo no.')" />
                    <x-text-input id="reference" name="reference" type="text" class="mt-1 block w-full" :value="old('reference', $transaction->reference)" />
                </div>

                <div>
                    <x-input-label for="note" :value="__('Note')" />
                    <textarea id="note" name="note" rows="3" class="mt-1 block w-full rounded-md border-gray-300">{{ old('note', $transaction->note) }}</textarea>
                </div>

                <div class="flex items-center gap-3">
                    <x-primary-button>{{ __('Save') }}</x-primary-button>
                    <a href="{{ route('transactions.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

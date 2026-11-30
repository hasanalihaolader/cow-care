<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Categories') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <div class="grid gap-6 md:grid-cols-2">
                @foreach (['income' => $income, 'expense' => $expense] as $type => $items)
                    <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                        <h3 class="font-semibold mb-4 {{ $type === 'income' ? 'text-brand-700' : 'text-red-600' }}">{{ $type === 'income' ? __('Income Categories') : __('Expense Categories') }}</h3>

                        <ul class="divide-y divide-gray-100 text-sm">
                            @foreach ($items as $c)
                                <li class="py-2 flex items-center gap-2">
                                    <form method="POST" action="{{ route('categories.update', $c) }}" class="flex-1 flex gap-2">
                                        @csrf @method('PUT')
                                        <input name="name" value="{{ __($c->name) }}" class="flex-1 rounded-md border-gray-300 text-sm py-1" required>
                                        <button class="text-brand-700 hover:underline">{{ __('Save') }}</button>
                                    </form>
                                    <span class="text-xs text-gray-400">{{ \App\Support\Money::digits($c->transactions_count) }}</span>
                                    <form method="POST" action="{{ route('categories.destroy', $c) }}" onsubmit="return confirm('{{ __('Delete this category?') }}')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:underline">{{ __('Delete') }}</button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>

                        <form method="POST" action="{{ route('categories.store') }}" class="mt-4 flex gap-2">
                            @csrf
                            <input type="hidden" name="type" value="{{ $type }}">
                            <input name="name" placeholder="{{ __('New category') }}" class="flex-1 rounded-md border-gray-300 text-sm" required>
                            <x-primary-button>{{ __('Add') }}</x-primary-button>
                        </form>
                    </div>
                @endforeach
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-4" />
        </div>
    </div>
</x-app-layout>

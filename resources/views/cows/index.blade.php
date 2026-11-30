@use('App\Support\Money')
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Cows') }}</h2>
            <a href="{{ route('cows.create') }}" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">+ {{ __('Add Cow') }}</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <x-flash />

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <x-stat :label="__('Active cattle')" :value="Money::digits($stats['total'])" tone="green" />
                <x-stat :label="__('Cows (female)')" :value="Money::digits($stats['female'])" />
                <x-stat :label="__('Bulls / Calves (male)')" :value="Money::digits($stats['male'])" />
                <x-stat :label="__('Total weight')" :value="Money::digits(number_format($stats['weight'])).' '.__('kg')" />
            </div>

            <form method="GET" class="bg-white p-4 shadow-sm sm:rounded-lg grid gap-3 sm:grid-cols-2 lg:grid-cols-5 text-sm">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Search name or number') }}" class="rounded-md border-gray-300">
                <select name="breed" class="rounded-md border-gray-300">
                    <option value="">{{ __('All breeds') }}</option>
                    @foreach (config('cows.breeds') as $b)
                        <option value="{{ $b }}" @selected(request('breed') === $b)>{{ __($b) }}</option>
                    @endforeach
                </select>
                <select name="gender" class="rounded-md border-gray-300">
                    <option value="">{{ __('All genders') }}</option>
                    <option value="female" @selected(request('gender') === 'female')>{{ __('Female') }}</option>
                    <option value="male" @selected(request('gender') === 'male')>{{ __('Male') }}</option>
                </select>
                <select name="status" class="rounded-md border-gray-300">
                    <option value="">{{ __('All statuses') }}</option>
                    @foreach (['active', 'sold', 'dead'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ __(ucfirst($s)) }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <x-primary-button>{{ __('Filter') }}</x-primary-button>
                    <a href="{{ route('cows.index') }}" class="self-center text-gray-600 hover:underline">{{ __('Reset') }}</a>
                </div>
            </form>

            @if ($cows->isEmpty())
                <div class="bg-white p-10 text-center shadow-sm sm:rounded-lg">
                    <x-cow-line class="w-48 mx-auto text-gray-300" />
                    <p class="mt-4 text-gray-600">{{ __('No cows yet.') }}</p>
                    <a href="{{ route('cows.create') }}" class="mt-3 inline-block text-brand-700 hover:underline">{{ __('Add your first cow') }}</a>
                </div>
            @else
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($cows as $cow)
                        <a href="{{ route('cows.show', $cow) }}" class="group bg-white shadow-sm sm:rounded-lg overflow-hidden hover:ring-2 hover:ring-brand-400">
                            @if ($cow->photo)
                                <img src="{{ $cow->photoUrl() }}" alt="{{ $cow->name }}" class="h-36 w-full object-cover" loading="lazy">
                            @else
                                <div class="bg-gray-50 px-6 pt-4 pb-2 text-black">
                                    <x-cow-line class="h-28 mx-auto" />
                                </div>
                            @endif
                            <div class="p-4">
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="font-semibold text-gray-900 truncate">{{ $cow->name }}</h3>
                                    <span class="shrink-0 text-xs font-mono bg-brand-50 text-brand-800 px-2 py-0.5 rounded">{{ $cow->displayNumber() }}</span>
                                </div>
                                <p class="mt-1 text-sm text-gray-600">{{ __($cow->breed) }} · {{ $cow->isFemale() ? __('Female') : __('Male') }}</p>
                                <div class="mt-2 flex justify-between text-sm text-gray-500">
                                    <span>{{ $cow->ageLabel() }}</span>
                                    <span class="font-medium text-gray-800">{{ Money::digits($cow->current_weight + 0) }} {{ __('kg') }}</span>
                                </div>
                                @if ($cow->status !== 'active')
                                    <span class="mt-2 inline-block text-xs px-2 py-0.5 rounded bg-gray-200 text-gray-700">{{ __(ucfirst($cow->status)) }}</span>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>

                {{ $cows->links() }}
            @endif
        </div>
    </div>
</x-app-layout>

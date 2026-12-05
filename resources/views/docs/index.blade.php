<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Docs') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-4 sm:grid-cols-2">
                <a href="{{ route('docs.cow-age') }}" class="bg-white p-6 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <x-teeth :permanent="4" class="h-24 max-w-xs mx-auto" />
                    <h3 class="mt-4 font-semibold text-gray-900">{{ __('How to find a cow\'s age from its teeth') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('A picture guide for when the birth date is not known.') }}</p>
                </a>
                <a href="{{ route('docs.cow-weight') }}" class="bg-white p-6 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <div class="h-24 flex items-center justify-center text-black"><x-cow-line class="h-24" /></div>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ __('How to find a cow\'s weight with a tape') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('Measure the chest and length, then use the formula or the calculator.') }}</p>
                </a>
                <a href="{{ route('docs.cow-deworming') }}" class="bg-white p-6 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <div class="h-24 flex items-center justify-center text-5xl">💊</div>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ __('Worms (krimi) in cattle and how to treat them') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('Signs, schedule, medicines and safe use, with pictures.') }}</p>
                </a>
                <a href="{{ route('docs.cow-liver-zinc') }}" class="bg-white p-6 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <div class="h-24 flex items-center justify-center text-5xl">🧪</div>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ __('Liver tonic and zinc for cattle: when to give') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('Liver tonic and zinc: what they do, when to use them, and how much zinc is safe.') }}</p>
                </a>
                <a href="{{ route('docs.cow-vaccination') }}" class="bg-white p-6 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <div class="h-24 flex items-center justify-center text-5xl">💉</div>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ __('Vaccination (tika) for cattle') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('Vaccination (tika) cattle: which vaccines, when to give, and how to give safely.') }}</p>
                </a>
                <a href="{{ route('docs.treatment') }}" class="bg-white p-6 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <div class="h-24 flex items-center justify-center text-5xl">🩺</div>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ __('Treatment (chikitsha)') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('What to do for a sick animal, disease by disease. Starts with FMD.') }}</p>
                </a>
                <a href="{{ route('docs.farm-flies') }}" class="bg-white p-6 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <div class="h-24 flex items-center justify-center text-5xl">🪰</div>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ __('Flies and mosquitoes on the farm') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('3 ways to drive them away, and how to keep them from coming back.') }}</p>
                </a>
                <a href="{{ route('docs.cow-care') }}" class="bg-white p-6 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <div class="h-24 flex items-center justify-center text-5xl">🐄</div>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ __('Care of the dairy cow (gabi)') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('Look after the udder, the body, and each month of pregnancy.') }}</p>
                </a>
                <a href="{{ route('docs.cow-dry-period') }}" class="bg-white p-6 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <div class="h-24 flex items-center justify-center text-5xl">😴</div>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ __('Rules for stopping milk of a cow') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('How to stop the milk before calving, and how to check the udder.') }}</p>
                </a>
                <a href="{{ route('docs.cow-feed') }}" class="bg-white p-6 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <div class="h-24 flex items-center justify-center text-5xl">🌾</div>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ __('Regular feed for cattle (khabar)') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('The four parts of daily feed, a rough guide for amounts, and feed rules.') }}</p>
                </a>
                <a href="{{ route('docs.cow-concentrate') }}" class="bg-white p-6 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <div class="h-24 flex items-center justify-center text-5xl">🌽</div>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ __('Make concentrate feed (dana) on the farm') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('Concentrate feed (dana): a recipe for 10 kg and how to mix it.') }}</p>
                </a>
                <a href="{{ route('docs.dairy-farm') }}" class="bg-white p-6 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <div class="h-24 flex items-center justify-center text-5xl">🏠</div>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ __('Build a dairy farm to the right size') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('Place, direction, stall, manger, lanes, roof, floor and drain sizes.') }}</p>
                </a>
                <a href="{{ route('docs.farm-biosecurity') }}" class="bg-white p-6 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <div class="h-24 flex items-center justify-center text-5xl">🛡️</div>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ __('Farm cleanliness and biosecurity') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('Keep the farm clean, quarantine new cattle, and control visitors.') }}</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>

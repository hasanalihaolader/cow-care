<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <a href="{{ route('docs.index') }}" class="text-gray-400 hover:text-gray-600">{{ __('Docs') }}</a>
            <span class="text-gray-300 mx-1">/</span>{{ __('Treatment (chikitsha)') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h1 class="text-2xl font-bold text-gray-900">{{ __('Treatment (chikitsha)') }}</h1>
<x-doc-motion :emojis="['💊','🩺','🐄']" />
                <p class="mt-3 text-gray-700">{{ __('Pick a disease to read how to care for a sick animal. These guides help you act in the first hours. They do not replace the vet.') }}</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <a href="{{ route('docs.treatment-fmd') }}" class="bg-white p-6 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <div class="h-24 flex items-center justify-center text-5xl">🦶</div>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ __('FMD (kurarog)') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('Treatment and care: mouth, hooves, feeding, and how to stop it spreading.') }}</p>
                </a>
                <a href="{{ route('docs.treatment-fever') }}" class="bg-white p-6 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <div class="h-24 flex items-center justify-center text-5xl">🌡️</div>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ __('Fever (jor)') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('Check the temperature, cool the cow, find the cause, and when to call the vet.') }}</p>
                </a>
                <a href="{{ route('docs.treatment-cold') }}" class="bg-white p-6 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <div class="h-24 flex items-center justify-center text-5xl">🤧</div>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ __('Cold and cough (shordi)') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('Signs, care at home, medicines and doses from the label, and when to call the vet.') }}</p>
                </a>
                <a href="{{ route('docs.treatment-diarrhea') }}" class="bg-white p-6 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <div class="h-24 flex items-center justify-center text-5xl">💧</div>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ __('Loose motion (patla paikhana)') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('Signs, vet saline, the medicine step by step with doses, and when to call the vet.') }}</p>
                </a>
                <a href="{{ route('docs.treatment-bloat') }}" class="bg-white p-6 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <div class="h-24 flex items-center justify-center text-5xl">🎈</div>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ __('Gas and bloat (pet fapha)') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('No appetite, indigestion, soft thin dung, bad smell.') }}</p>
                </a>
                <a href="{{ route('docs.treatment-mastitis') }}" class="bg-white p-6 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <div class="h-24 flex items-center justify-center text-5xl">🥛</div>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ __('Mastitis (olan fola)') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('Signs, what to do at once, how to prevent it, and when to call the vet.') }}</p>
                </a>
                <a href="{{ route('docs.cow-deworming') }}" class="bg-white p-6 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-brand-400">
                    <div class="h-24 flex items-center justify-center text-5xl">💊</div>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ __('Worms (krimi) in cattle and how to treat them') }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ __('Signs, schedule, medicines and safe use, with pictures.') }}</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>

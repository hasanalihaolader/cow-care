@php
    $label = $cow->name.' - '.$cow->displayNumber();
    $oldDiseases = old('diseases', [['name' => '', 'date' => '', 'note' => '']]);
    $total = 5;
    $diseaseErrors = collect($errors->getBag('default')->toArray())->filter(fn ($messages, $key) => str_starts_with($key, 'diseases'))->flatten()->unique();
    $startStep = match (true) {
        $errors->hasAny(['source', 'purchase_date', 'purchase_price']) => 1,
        $errors->hasAny(['dam_id', 'sire_id']) => 2,
        $errors->hasAny(['dam_milk_avg', 'sire_milk_avg']) => 3,
        $errors->hasAny(['dewormed', 'deworm_date']) => 4,
        $errors->has('has_disease') || $diseaseErrors->isNotEmpty() => 5,
        default => 1,
    };
@endphp

<div x-data="{
        open: {{ ($autoOpen ?? true) ? 'true' : 'false' }},
        step: {{ $startStep }},
        source: '{{ old('source', $cow->source ?: 'born') }}',
        dewormed: '{{ old('dewormed', 'no') }}',
        hasDisease: '{{ old('has_disease', 'no') }}',
        diseases: @js($oldDiseases),
    }"
    x-show="open" x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4"
    @keydown.escape.window="open = false"
    @open-onboarding.window="step = $event.detail?.step ?? 1; open = true">
    <form method="POST" action="{{ route('cows.onboarding', $cow) }}" class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-xl bg-white shadow-xl">
        @csrf

        <div class="px-6 pt-6">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-brand-700">{{ $label }}</p>
                <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600" aria-label="{{ __('Close') }}">✕</button>
            </div>
            <div class="mt-3 flex gap-2">
                @foreach (range(1, $total) as $n)
                    <div class="h-1.5 flex-1 rounded-full" :class="step >= {{ $n }} ? 'bg-brand-500' : 'bg-gray-200'"></div>
                @endforeach
            </div>
            <p class="mt-2 text-xs text-gray-500">{{ __('Step') }} <span x-text="step"></span> / {{ $total }}</p>
        </div>

        <div class="px-6 py-5">
            <div x-show="step === 1" class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-900">{{ __('Where did :cow come from?', ['cow' => $label]) }}</h3>
                <div class="flex gap-6 text-sm">
                    <label class="inline-flex items-center gap-2"><input type="radio" name="source" value="born" x-model="source" class="text-brand-600 focus:ring-brand-500"> {{ __('Born on the farm') }}</label>
                    <label class="inline-flex items-center gap-2"><input type="radio" name="source" value="purchased" x-model="source" class="text-brand-600 focus:ring-brand-500"> {{ __('Purchased') }}</label>
                </div>
                <div x-show="source === 'purchased'" x-cloak class="space-y-3">
                    <div>
                        <x-input-label for="purchase_date" :value="__('Purchase date')" />
                        <x-text-input id="purchase_date" name="purchase_date" type="date" class="mt-1 block w-full" :value="old('purchase_date', $cow->purchase_date?->toDateString())" max="{{ now()->toDateString() }}" />
                        <x-input-error :messages="$errors->get('purchase_date')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="purchase_price" :value="__('Purchase price (৳)')" />
                        <x-text-input id="purchase_price" name="purchase_price" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('purchase_price', $cow->purchase_price)" />
                        <x-input-error :messages="$errors->get('purchase_price')" class="mt-1" />
                    </div>
                </div>
            </div>

            <div x-show="step === 2" x-cloak class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-900">{{ __('Who are the parents of :cow on this farm?', ['cow' => $label]) }}</h3>
                <p class="text-sm text-gray-500">{{ __('Choose them only if they are on this farm. Otherwise leave it as it is.') }}</p>
                <div>
                    <x-input-label for="dam_id" :value="__('Mother (dam) on this farm')" />
                    <select id="dam_id" name="dam_id" class="mt-1 block w-full rounded-md border-gray-300">
                        <option value="">{{ __('Not on farm / unknown') }}</option>
                        @foreach ($dams as $d)
                            <option value="{{ $d->id }}" @selected(old('dam_id', $cow->dam_id) == $d->id)>{{ $d->name }} - {{ $d->displayNumber() }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('dam_id')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="sire_id" :value="__('Father (sire) on this farm')" />
                    <select id="sire_id" name="sire_id" class="mt-1 block w-full rounded-md border-gray-300">
                        <option value="">{{ __('Not on farm / unknown') }}</option>
                        @foreach ($sires as $d)
                            <option value="{{ $d->id }}" @selected(old('sire_id', $cow->sire_id) == $d->id)>{{ $d->name }} - {{ $d->displayNumber() }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('sire_id')" class="mt-1" />
                </div>
            </div>

            <div x-show="step === 3" x-cloak class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-900">{{ __('How much milk did the parents give on average?') }}</h3>
                <p class="text-sm text-gray-500">{{ __('Average liters per day. Leave blank if you do not know.') }}</p>
                <div>
                    <x-input-label for="dam_milk_avg" :value="__('Mother (dam) — liters per day')" />
                    <x-text-input id="dam_milk_avg" name="dam_milk_avg" type="number" step="0.1" min="0" class="mt-1 block w-full" :value="old('dam_milk_avg', $cow->dam_milk_avg ? $cow->dam_milk_avg + 0 : null)" />
                    <x-input-error :messages="$errors->get('dam_milk_avg')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="sire_milk_avg" :value="__('Father (sire) — his mother\'s liters per day')" />
                    <x-text-input id="sire_milk_avg" name="sire_milk_avg" type="number" step="0.1" min="0" class="mt-1 block w-full" :value="old('sire_milk_avg', $cow->sire_milk_avg ? $cow->sire_milk_avg + 0 : null)" />
                    <x-input-error :messages="$errors->get('sire_milk_avg')" class="mt-1" />
                </div>
            </div>

            <div x-show="step === 4" x-cloak class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-900">{{ __('When was :cow last given a dewormer?', ['cow' => $label]) }}</h3>
                <a href="{{ route('docs.cow-deworming') }}" target="_blank" rel="noopener" class="inline-block text-sm text-gray-600 hover:text-brand-700 hover:underline">💊 {{ __('About deworming') }} ↗</a>
                <div class="flex gap-6 text-sm">
                    <label class="inline-flex items-center gap-2"><input type="radio" name="dewormed" value="yes" x-model="dewormed" class="text-brand-600 focus:ring-brand-500"> {{ __('Yes, it was given') }}</label>
                    <label class="inline-flex items-center gap-2"><input type="radio" name="dewormed" value="no" x-model="dewormed" class="text-brand-600 focus:ring-brand-500"> {{ __('Never / not known') }}</label>
                </div>
                <div x-show="dewormed === 'yes'" class="space-y-3">
                    <div>
                        <x-input-label for="deworm_date" :value="__('Date given')" />
                        <x-text-input id="deworm_date" name="deworm_date" type="date" class="mt-1 block w-full" :value="old('deworm_date')" max="{{ now()->toDateString() }}" />
                        <x-input-error :messages="$errors->get('deworm_date')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="deworm_medicine" :value="__('Medicine name (optional)')" />
                        <x-text-input id="deworm_medicine" name="deworm_medicine" type="text" class="mt-1 block w-full" :value="old('deworm_medicine')" />
                    </div>
                    <p class="text-xs text-gray-500">{{ __('The next dewormer will be due in :months months.', ['months' => \App\Support\Money::digits(config('cows.deworming_interval_months'))]) }}</p>
                </div>
            </div>

            <div x-show="step === 5" x-cloak class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-900">{{ __('Has :cow had any disease so far?', ['cow' => $label]) }}</h3>
                <div class="flex gap-6 text-sm">
                    <label class="inline-flex items-center gap-2"><input type="radio" name="has_disease" value="no" x-model="hasDisease" class="text-brand-600 focus:ring-brand-500"> {{ __('No disease') }}</label>
                    <label class="inline-flex items-center gap-2"><input type="radio" name="has_disease" value="yes" x-model="hasDisease" class="text-brand-600 focus:ring-brand-500"> {{ __('Yes, it had') }}</label>
                </div>
                <div x-show="hasDisease === 'yes'" class="space-y-3">
                    <template x-for="(d, i) in diseases" :key="i">
                        <div class="rounded-lg border border-gray-200 p-3 space-y-2">
                            <div class="flex gap-2">
                                <input type="text" :name="`diseases[${i}][name]`" x-model="d.name" placeholder="{{ __('Disease name') }}" class="flex-1 rounded-md border-gray-300 text-sm" :required="hasDisease === 'yes'" :disabled="hasDisease !== 'yes'">
                                <input type="date" :name="`diseases[${i}][date]`" x-model="d.date" max="{{ now()->toDateString() }}" class="rounded-md border-gray-300 text-sm" :disabled="hasDisease !== 'yes'">
                            </div>
                            <input type="text" :name="`diseases[${i}][note]`" x-model="d.note" placeholder="{{ __('Treatment / note (optional)') }}" class="w-full rounded-md border-gray-300 text-sm" :disabled="hasDisease !== 'yes'">
                            <button type="button" x-show="diseases.length > 1" @click="diseases.splice(i, 1)" class="text-xs text-red-600 hover:underline">{{ __('Remove') }}</button>
                        </div>
                    </template>
                    <button type="button" @click="diseases.push({name: '', date: '', note: ''})" class="text-sm text-brand-700 hover:underline">+ {{ __('Add another disease') }}</button>
                    <x-input-error :messages="$diseaseErrors->all()" class="mt-1" />
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between border-t px-6 py-4 bg-gray-50 rounded-b-xl">
            <button type="button" x-show="step > 1" @click="step--" class="text-sm text-gray-600 hover:text-gray-900">← {{ __('Back') }}</button>
            <button type="button" x-show="step === 1" @click="open = false" class="text-sm text-gray-500 hover:text-gray-700">{{ __('Skip for now') }}</button>
            <div class="ms-auto">
                <button type="button" x-show="step < {{ $total }}" @click="step++" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">{{ __('Next') }} →</button>
                <button type="submit" x-show="step === {{ $total }}" x-cloak class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">{{ __('Save') }}</button>
            </div>
        </div>
    </form>
</div>

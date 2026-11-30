@use('App\Support\Money')
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <a href="{{ route('cows.index') }}" class="text-gray-400 hover:text-gray-600">{{ __('Cows') }}</a>
                <span class="text-gray-300 mx-1">/</span>{{ $cow->name }} - {{ $cow->displayNumber() }}
            </h2>
            <div class="flex gap-3 text-sm">
                <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-onboarding', {detail: {step: 1}}))" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-md font-semibold">{{ __('Fill in details step by step') }}</button>
                <a href="{{ route('cows.edit', $cow) }}" class="px-4 py-2 bg-white border border-gray-300 rounded-md hover:bg-gray-50">{{ __('Edit') }}</a>
                <form method="POST" action="{{ route('cows.destroy', $cow) }}" onsubmit="return confirm('{{ __('Delete this cow and all its records?') }}')">
                    @csrf @method('DELETE')
                    <button class="px-4 py-2 border border-red-300 text-red-600 rounded-md hover:bg-red-50">{{ __('Delete') }}</button>
                </form>
            </div>
        </div>
    </x-slot>

    @php($autoOpen = session('onboarding') || $errors->hasAny(['source', 'purchase_date', 'purchase_price', 'dam_id', 'sire_id', 'dam_milk_avg', 'sire_milk_avg', 'dewormed', 'deworm_date', 'has_disease']) || collect($errors->keys())->contains(fn ($k) => str_starts_with($k, 'diseases')))
    @include('cows._onboarding', ['autoOpen' => $autoOpen])

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                    @if ($cow->photo)
                        <img src="{{ $cow->photoUrl() }}" alt="{{ $cow->name }}" class="h-64 w-full object-cover">
                    @else
                        <div class="bg-gray-50 px-8 pt-6 pb-3 text-black"><x-cow-line class="h-36 mx-auto" /></div>
                    @endif
                    <div class="flex flex-wrap items-center gap-3 border-b border-gray-100 px-6 py-3 text-sm" x-data="{ busy: false }">
                        <form x-ref="photoForm" method="POST" action="{{ route('cows.photo.store', $cow) }}" enctype="multipart/form-data">
                            @csrf
                            <input id="cow_photo_file" type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="hidden"
                                @change="busy = true; await window.compressImageInput($event.target); $refs.photoForm.submit()">
                            <label for="cow_photo_file" class="inline-flex cursor-pointer items-center rounded-md bg-brand-600 px-3 py-2 font-semibold text-white hover:bg-brand-700" :class="busy ? 'opacity-60 pointer-events-none' : ''">
                                📷 <span class="ms-2" x-text="busy ? @js(__('Uploading...')) : @js($cow->photo ? __('Change photo') : __('Add photo'))"></span>
                            </label>
                        </form>
                        @if ($cow->photo)
                            <form method="POST" action="{{ route('cows.photo.destroy', $cow) }}" onsubmit="return confirm('{{ __('Remove this photo?') }}')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">{{ __('Remove photo') }}</button>
                            </form>
                        @endif
                    </div>
                    <dl class="p-6 text-sm divide-y divide-gray-100">
                        @php($rows = [
                            __('Cow number') => '<span class="font-mono">'.e($cow->displayNumber()).'</span>',
                            __('Breed (Jat)') => e(__($cow->breed)),
                            __('Gender') => e($cow->isFemale() ? __('Female') : __('Male')),
                            __('Birth date') => e(\App\Support\Money::digits($cow->birth_date->translatedFormat('d M Y'))).' <span class="text-gray-500">('.e($cow->ageLabel()).($cow->birth_date_estimated ? ', '.e(__('estimated from teeth')) : '').')</span>',
                            __('Current weight') => e(Money::digits($cow->current_weight + 0)).' '.e(__('kg')),
                            __('Color / markings') => e($cow->color ?: '—'),
                            __('Origin') => e($cow->source === 'born' ? __('Born on the farm') : __('Purchased')),
                            __('Status') => e(__(ucfirst($cow->status))),
                        ])
                        @foreach ($rows as $k => $v)
                            <div class="flex justify-between gap-4 py-2"><dt class="text-gray-500">{{ $k }}</dt><dd class="text-end font-medium text-gray-900">{!! $v !!}</dd></div>
                        @endforeach
                        @if ($cow->source === 'purchased')
                            <div class="flex justify-between gap-4 py-2"><dt class="text-gray-500">{{ __('Purchase') }}</dt><dd class="text-end font-medium">{{ \App\Support\Money::digits($cow->purchase_date?->translatedFormat('d M Y')) }} · {{ $cow->purchase_price !== null ? Money::format($cow->purchase_price) : '—' }}</dd></div>
                        @endif
                        <div class="flex justify-between gap-4 py-2"><dt class="text-gray-500">{{ __('Mother (dam)') }}</dt><dd class="text-end font-medium">@if ($cow->dam)<a class="text-brand-700 hover:underline" href="{{ route('cows.show', $cow->dam) }}">{{ $cow->dam->name }} - {{ $cow->dam->displayNumber() }}</a>@else — @endif <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-onboarding', {detail: {step: 2}}))" class="ms-2 text-xs text-brand-700 hover:underline">{{ __('Change') }}</button></dd></div>
                        <div class="flex justify-between gap-4 py-2"><dt class="text-gray-500">{{ __('Father (sire)') }}</dt><dd class="text-end font-medium">@if ($cow->sire)<a class="text-brand-700 hover:underline" href="{{ route('cows.show', $cow->sire) }}">{{ $cow->sire->name }} - {{ $cow->sire->displayNumber() }}</a>@else — @endif <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-onboarding', {detail: {step: 2}}))" class="ms-2 text-xs text-brand-700 hover:underline">{{ __('Change') }}</button></dd></div>
                    </dl>
                </div>

                <div class="lg:col-span-2 space-y-6">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-stat :label="__('Mother\'s average milk')" :value="$cow->dam_milk_avg !== null ? Money::digits($cow->dam_milk_avg + 0).' '.__('L/day') : '—'" tone="green" />
                        <x-stat :label="__('Father\'s side average milk')" :value="$cow->sire_milk_avg !== null ? Money::digits($cow->sire_milk_avg + 0).' '.__('L/day') : '—'" tone="green" />
                    </div>

                    @if ($dewormAdvice)
                        @include('cows._deworm-advice', ['advice' => $dewormAdvice])
                    @endif

                    @if ($vaccineAdvice)
                        @include('cows._vaccine-advice', ['advice' => $vaccineAdvice])
                    @endif

                    @php($deworm = $cow->latestRecord('deworming'))
                    @php($vacc = $cow->latestRecord('vaccination'))
                    <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                        <div class="mb-3 flex items-center justify-between gap-3">
                            <h3 class="font-semibold text-gray-800">{{ __('Reminders') }}</h3>
                            <a href="{{ route('docs.cow-deworming') }}" target="_blank" rel="noopener" class="text-sm text-gray-600 hover:text-brand-700 hover:underline">💊 {{ __('About deworming') }} ↗</a>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2 text-sm">
                            @foreach ([[__('Dewormer'), $deworm], [__('Vaccination'), $vacc]] as [$title, $rec])
                                <div class="rounded-lg border border-gray-200 p-3">
                                    <p class="text-gray-500">{{ $title }}</p>
                                    @if ($rec)
                                        <p class="mt-1">{{ __('Last') }}: <span class="font-medium">{{ \App\Support\Money::digits($rec->date?->translatedFormat('d M Y')) ?? '—' }}</span> <span class="text-gray-500">({{ $rec->title }})</span></p>
                                        @if ($rec->next_due_date)
                                            <p class="mt-1">{{ __('Next due') }}: <span class="font-medium {{ $rec->isOverdue() ? 'text-red-600' : ($rec->isDueSoon() ? 'text-amber-600' : '') }}">{{ \App\Support\Money::digits($rec->next_due_date->translatedFormat('d M Y')) }}</span>
                                                @if ($rec->isOverdue()) <span class="text-xs text-red-600">({{ __('Overdue') }})</span> @elseif ($rec->isDueSoon()) <span class="text-xs text-amber-600">({{ __('Due soon') }})</span> @endif
                                            </p>
                                        @endif
                                    @else
                                        <p class="mt-1 text-gray-400">{{ __('No record yet.') }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-white p-6 shadow-sm sm:rounded-lg"
                        x-data="{
                            open: {{ $errors->getBag('default')->hasAny(['type', 'title', 'date', 'notes']) ? 'true' : 'false' }},
                            type: @js(old('type', 'deworming')),
                            titles: @js([
                                'deworming' => __('Medicine name'),
                                'vaccination' => __('Vaccine name'),
                                'disease' => __('Disease name'),
                                'treatment' => __('Treatment / medicine'),
                                'checkup' => __('Checkup note'),
                            ]),
                        }"
                        @keydown.escape.window="open = false">
                        <div class="flex items-center justify-between gap-3 mb-4">
                            <h3 class="font-semibold text-gray-800">{{ __('Health records') }}</h3>
                            <button type="button" @click="open = true" class="px-3 py-1.5 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">+ {{ __('Add record') }}</button>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm divide-y divide-gray-100">
                                @forelse ($cow->healthRecords as $r)
                                    <tr>
                                        <td class="py-2 pe-3 whitespace-nowrap text-gray-500">{{ \App\Support\Money::digits($r->date?->translatedFormat('d M Y')) ?? '—' }}</td>
                                        <td class="py-2 pe-3"><span class="text-xs px-2 py-0.5 rounded bg-gray-100">{{ __(ucfirst($r->type)) }}</span></td>
                                        <td class="py-2 pe-3">{{ $r->title }} @if ($r->vaccine_for)<span class="ms-1 rounded bg-brand-50 px-1.5 py-0.5 text-xs text-brand-800">{{ __(config('cows.vaccine_diseases')[$r->vaccine_for] ?? 'Other') }}</span>@endif @if ($r->notes)<span class="block text-xs text-gray-500">{{ $r->notes }}</span>@endif</td>
                                        <td class="py-2 pe-3 whitespace-nowrap text-xs text-gray-500">@if ($r->next_due_date){{ __('Next due') }}: {{ \App\Support\Money::digits($r->next_due_date->translatedFormat('d M Y')) }}@endif</td>
                                        <td class="py-2 text-end">
                                            <form method="POST" action="{{ route('cows.health.destroy', [$cow, $r]) }}" onsubmit="return confirm('{{ __('Delete this record?') }}')">@csrf @method('DELETE')<button class="text-red-600 hover:underline">{{ __('Delete') }}</button></form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td class="py-6 text-center text-gray-500">{{ __('No health records yet. Press "Add record" to start.') }}</td></tr>
                                @endforelse
                            </table>
                        </div>

                        <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" @click.self="open = false">
                            <form method="POST" action="{{ route('cows.health.store', $cow) }}" class="w-full max-w-md max-h-[90vh] overflow-y-auto rounded-xl bg-white shadow-xl">
                                @csrf
                                <div class="flex items-center justify-between px-6 pt-6">
                                    <h3 class="text-lg font-semibold text-gray-900">{{ __('Add health record') }}</h3>
                                    <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600" aria-label="{{ __('Close') }}">✕</button>
                                </div>
                                <p class="px-6 text-sm text-brand-700">{{ $cow->name }} - {{ $cow->displayNumber() }}</p>

                                <div class="px-6 py-4 space-y-4">
                                    <div>
                                        <x-input-label :value="__('What is it?')" />
                                        <input type="hidden" name="type" :value="type">
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            @foreach (config('cows.health_types') as $t)
                                                <button type="button" @click="type = '{{ $t }}'"
                                                    class="rounded-full border px-3 py-1 text-sm transition"
                                                    :class="type === '{{ $t }}' ? 'border-brand-600 bg-brand-600 text-white font-semibold' : 'border-gray-300 text-gray-700 hover:bg-gray-50'">{{ __(ucfirst($t)) }}</button>
                                            @endforeach
                                        </div>
                                        <x-input-error :messages="$errors->get('type')" class="mt-1" />
                                    </div>

                                    <div>
                                        <label for="hr_title" class="block font-medium text-sm text-gray-700" x-text="titles[type]"></label>
                                        <x-text-input id="hr_title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" required />
                                        <x-input-error :messages="$errors->get('title')" class="mt-1" />
                                    </div>

                                    <div x-show="type === 'vaccination'" x-cloak>
                                        <x-input-label for="hr_vaccine_for" :value="__('Which disease is this vaccine for?')" />
                                        <select id="hr_vaccine_for" name="vaccine_for" class="mt-1 block w-full rounded-md border-gray-300" :required="type === 'vaccination'" :disabled="type !== 'vaccination'">
                                            <option value="">{{ __('Choose...') }}</option>
                                            @foreach (config('cows.vaccine_diseases') as $disease => $label)
                                                <option value="{{ $disease }}" @selected(old('vaccine_for') === $disease)>{{ __($label) }}</option>
                                            @endforeach
                                        </select>
                                        <x-input-error :messages="$errors->get('vaccine_for')" class="mt-1" />
                                    </div>

                                    <div>
                                        <x-input-label for="hr_date" :value="__('Date')" />
                                        <x-text-input id="hr_date" name="date" type="date" class="mt-1 block w-full" :value="$errors->getBag('default')->any() ? old('date', now()->toDateString()) : now()->toDateString()" max="{{ now()->toDateString() }}" required />
                                        <x-input-error :messages="$errors->get('date')" class="mt-1" />
                                    </div>
                                    <p x-show="type === 'deworming'" class="text-xs text-gray-500">{{ __('The next dewormer will be due in :months months.', ['months' => \App\Support\Money::digits(config('cows.deworming_interval_months'))]) }}</p>

                                    <div>
                                        <x-input-label for="hr_notes" :value="__('Note (optional)')" />
                                        <textarea id="hr_notes" name="notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 text-sm">{{ old('notes') }}</textarea>
                                        <x-input-error :messages="$errors->get('notes')" class="mt-1" />
                                    </div>
                                </div>

                                <div class="flex items-center justify-end gap-3 border-t bg-gray-50 px-6 py-4 rounded-b-xl">
                                    <button type="button" @click="open = false" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</button>
                                    <x-primary-button>{{ __('Save') }}</x-primary-button>
                                </div>
                            </form>
                        </div>
                    </div>

                    @php($weightErrors = $errors->getBag('weight'))
                    <div class="bg-white p-6 shadow-sm sm:rounded-lg" x-data="{ open: {{ $weightErrors->any() ? 'true' : 'false' }} }" @keydown.escape.window="open = false">
                        <div class="flex items-center justify-between gap-3 mb-4">
                            <h3 class="font-semibold text-gray-800">{{ __('Weight history') }}</h3>
                            <button type="button" @click="open = true" class="px-3 py-1.5 bg-brand-600 hover:bg-brand-700 text-white rounded-md text-sm font-semibold">+ {{ __('Add weight') }}</button>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm divide-y divide-gray-100">
                                @forelse ($cow->weightRecords as $w)
                                    @php($older = $cow->weightRecords[$loop->index + 1] ?? null)
                                    @php($diff = $older ? (float) $w->weight - (float) $older->weight : null)
                                    <tr>
                                        <td class="py-2 pe-3 text-gray-500">{{ \App\Support\Money::digits($w->date->translatedFormat('d M Y')) }}</td>
                                        <td class="py-2 pe-3 font-medium">{{ Money::digits($w->weight + 0) }} {{ __('kg') }}</td>
                                        <td class="py-2 pe-3 text-xs whitespace-nowrap {{ $diff === null ? 'text-gray-400' : ($diff >= 0 ? 'text-brand-700' : 'text-red-600') }}">
                                            @if ($diff !== null){{ $diff >= 0 ? '+' : '−' }}{{ Money::digits(rtrim(rtrim(number_format(abs($diff), 1), '0'), '.') ?: '0') }} {{ __('kg') }}@endif
                                        </td>
                                        <td class="py-2 text-end"><form method="POST" action="{{ route('cows.weights.destroy', [$cow, $w]) }}" onsubmit="return confirm('{{ __('Delete this record?') }}')">@csrf @method('DELETE')<button class="text-red-600 hover:underline">{{ __('Delete') }}</button></form></td>
                                    </tr>
                                @empty
                                    <tr><td class="py-6 text-center text-gray-500">{{ __('No weight records yet. Press "Add weight" to start.') }}</td></tr>
                                @endforelse
                            </table>
                        </div>

                        <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" @click.self="open = false">
                            <form method="POST" action="{{ route('cows.weights.store', $cow) }}" class="w-full max-w-md rounded-xl bg-white shadow-xl">
                                @csrf
                                <div class="flex items-center justify-between px-6 pt-6">
                                    <h3 class="text-lg font-semibold text-gray-900">{{ __('Add weight') }}</h3>
                                    <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600" aria-label="{{ __('Close') }}">✕</button>
                                </div>
                                <p class="px-6 text-sm text-brand-700">{{ $cow->name }} - {{ $cow->displayNumber() }}</p>

                                <div class="px-6 py-4 space-y-4">
                                    <div>
                                        <x-input-label for="wr_weight" :value="__('Weight (kg)')" />
                                        <x-text-input id="wr_weight" name="weight" type="number" step="0.1" min="0.1" class="mt-1 block w-full" :value="$weightErrors->any() ? old('weight') : null" required />
                                        <x-input-error :messages="$weightErrors->get('weight')" class="mt-1" />
                                        <a href="{{ route('docs.cow-weight') }}" target="_blank" rel="noopener" class="mt-1 inline-block text-sm text-gray-600 hover:text-brand-700 hover:underline">📏 {{ __('How to find the weight with a tape') }} ↗</a>
                                    </div>
                                    <div>
                                        <x-input-label for="wr_date" :value="__('Date')" />
                                        <x-text-input id="wr_date" name="date" type="date" class="mt-1 block w-full" :value="$weightErrors->any() ? old('date', now()->toDateString()) : now()->toDateString()" max="{{ now()->toDateString() }}" required />
                                        <x-input-error :messages="$weightErrors->get('date')" class="mt-1" />
                                    </div>
                                </div>

                                <div class="flex items-center justify-end gap-3 border-t bg-gray-50 px-6 py-4 rounded-b-xl">
                                    <button type="button" @click="open = false" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</button>
                                    <x-primary-button>{{ __('Save') }}</x-primary-button>
                                </div>
                            </form>
                        </div>
                    </div>

                    @if ($cow->notes)
                        <div class="bg-white p-6 shadow-sm sm:rounded-lg text-sm"><h3 class="font-semibold text-gray-800 mb-2">{{ __('Note') }}</h3><p class="whitespace-pre-line text-gray-700">{{ $cow->notes }}</p></div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

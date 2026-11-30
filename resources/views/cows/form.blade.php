@php($editing = $cow->exists)
@php($teethStages = collect(config('cows.teeth_stages'))->map(function ($st) {
    $fmt = fn ($n) => \App\Support\Money::digits(rtrim(rtrim(number_format($n, 1), '0'), '.'));
    $range = $st['max'] === null
        ? __(':from+ years', ['from' => $fmt($st['min'])])
        : __(':from – :to years', ['from' => $fmt($st['min']), 'to' => $fmt($st['max'])]);

    return ['permanent' => $st['permanent'], 'worn' => $st['worn'], 'months' => $st['months'], 'min' => $st['min'], 'max' => $st['max'], 'label' => __($st['label']), 'range' => $range];
})->values()->all())
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $editing ? __('Edit Cow') : __('Add Cow') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" enctype="multipart/form-data" action="{{ $editing ? route('cows.update', $cow) : route('cows.store') }}" class="bg-white p-6 shadow-sm sm:rounded-lg space-y-5" x-data="{ source: '{{ old('source', $cow->source) }}' }">
                @csrf
                @if ($editing) @method('PUT') @endif

                <div class="rounded-lg border border-gray-200 p-4"
                    x-data="{
                        preview: @js($cow->photoUrl()),
                        removed: false,
                        async pick(e) {
                            const file = e.target.files[0];
                            if (!file) return;
                            const bitmap = await createImageBitmap(file).catch(() => null);
                            if (!bitmap) { this.preview = URL.createObjectURL(file); this.removed = false; return; }
                            const scale = Math.min(1, 1600 / Math.max(bitmap.width, bitmap.height));
                            const canvas = document.createElement('canvas');
                            canvas.width = Math.round(bitmap.width * scale);
                            canvas.height = Math.round(bitmap.height * scale);
                            canvas.getContext('2d').drawImage(bitmap, 0, 0, canvas.width, canvas.height);
                            const blob = await new Promise(r => canvas.toBlob(r, 'image/jpeg', 0.85));
                            const out = new File([blob], 'cow.jpg', { type: 'image/jpeg' });
                            const dt = new DataTransfer();
                            dt.items.add(out);
                            e.target.files = dt.files;
                            this.preview = URL.createObjectURL(out);
                            this.removed = false;
                        },
                        clear() { this.$refs.file.value = ''; this.preview = null; this.removed = true; },
                    }">
                    <x-input-label :value="__('Cow photo')" />
                    <div class="mt-2 flex flex-wrap items-center gap-4">
                        <div class="h-28 w-40 shrink-0 overflow-hidden rounded-lg bg-gray-50 flex items-center justify-center text-black">
                            <img x-show="preview" x-cloak :src="preview" alt="" class="h-full w-full object-cover">
                            <x-cow-line x-show="!preview" class="h-20 text-gray-300" />
                        </div>
                        <div class="text-sm">
                            <input type="hidden" name="remove_photo" :value="removed ? 1 : 0">
                            <input x-ref="file" type="file" name="photo" accept="image/jpeg,image/png,image/webp" @change="pick($event)" class="hidden" id="photo">
                            <label for="photo" class="inline-flex cursor-pointer items-center rounded-md border border-gray-300 bg-white px-3 py-2 font-medium text-gray-700 hover:bg-gray-50">📷 <span class="ms-2" x-text="preview ? @js(__('Change photo')) : @js(__('Choose photo'))"></span></label>
                            <button type="button" x-show="preview" x-cloak @click="clear()" class="ms-3 text-red-600 hover:underline">{{ __('Remove photo') }}</button>
                            <p class="mt-2 text-xs text-gray-500">{{ __('JPG, PNG or WebP. The photo is made smaller automatically.') }}</p>
                        </div>
                    </div>
                    <x-input-error :messages="$errors->get('photo')" class="mt-2" />
                </div>

                <div class="flex items-center gap-4 rounded-lg bg-gray-50 p-4 text-black">
                    <x-cow-line class="w-28 shrink-0" />
                    <div class="min-w-0 text-sm text-gray-600">
                        <p class="font-semibold text-gray-900">{{ __('Cow number') }}: <span class="font-mono">{{ \App\Support\Money::digits($editing ? $cow->number : \App\Models\Cow::nextNumber()) }}</span></p>
                        <p>{{ __('The cow number is generated automatically.') }}</p>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <x-input-label for="name" :value="__('Cow name')" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $cow->name)" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="sm:col-span-2" x-data="{
                            date: @js(old('birth_date', $cow->birth_date?->toDateString())),
                            estimated: {{ old('birth_date_estimated', $cow->birth_date_estimated) ? 'true' : 'false' }},
                            teethOpen: {{ old('birth_date_estimated', $cow->birth_date_estimated) ? 'true' : 'false' }},
                            stage: null,
                            stages: @js($teethStages),
                            bn: {{ app()->getLocale() === 'bn' ? 'true' : 'false' }},
                            units: @js(['y' => __('Years'), 'm' => __('Months'), 'd' => __('Days'), 'newborn' => __('Born today')]),
                            num(n) { return this.bn ? String(n).replace(/\d/g, d => '০১২৩৪৫৬৭৮৯'[d]) : String(n); },
                            pick(i) {
                                this.stage = i;
                                const d = new Date();
                                d.setMonth(d.getMonth() - this.stages[i].months);
                                this.date = [d.getFullYear(), String(d.getMonth() + 1).padStart(2, '0'), String(d.getDate()).padStart(2, '0')].join('-');
                                this.estimated = true;
                            },
                            shape(w, h) {
                                const nw = w * 0.3, r = 5;
                                return `M${-nw} 0 C${-nw} ${-h * 0.3} ${-w / 2} ${-h * 0.45} ${-w / 2} ${-h * 0.78} Q${-w / 2} ${-h} ${-w / 2 + r} ${-h} H${w / 2 - r} Q${w / 2} ${-h} ${w / 2} ${-h * 0.78} C${w / 2} ${-h * 0.45} ${nw} ${-h * 0.3} ${nw} 0 Z`;
                            },
                            get suggested() {
                                if (!this.date) return null;
                                const b = new Date(this.date + 'T00:00:00');
                                const years = (Date.now() - b.getTime()) / (365.25 * 86400000);
                                if (isNaN(years) || years < 0) return null;
                                let found = 0;
                                this.stages.forEach((st, i) => { if (st.min <= years) found = i; });
                                return found;
                            },
                            get current() { return this.stage !== null ? this.stage : this.suggested; },
                            perm(i) {
                                if (this.current === null) return false;
                                const pair = i < 4 ? 3 - i : i - 4;
                                return pair < this.stages[this.current].permanent / 2;
                            },
                            get worn() { return this.current !== null && this.stages[this.current].worn; },
                            get age() {
                                if (!this.date) return '';
                                const b = new Date(this.date + 'T00:00:00'), t = new Date();
                                const today = new Date(t.getFullYear(), t.getMonth(), t.getDate());
                                if (isNaN(b) || b > today) return '';
                                let y = today.getFullYear() - b.getFullYear();
                                let m = today.getMonth() - b.getMonth();
                                let d = today.getDate() - b.getDate();
                                if (d < 0) { m--; d += new Date(today.getFullYear(), today.getMonth(), 0).getDate(); }
                                if (m < 0) { y--; m += 12; }
                                const parts = [[y, this.units.y], [m, this.units.m], [d, this.units.d]]
                                    .filter(([n]) => n > 0).map(([n, u]) => this.num(n) + ' ' + u);
                                return parts.length ? parts.join(' ') : this.units.newborn;
                            },
                        }">
                        <x-input-label for="birth_date" :value="__('Birth date')" />
                        <x-text-input id="birth_date" name="birth_date" type="date" class="mt-1 block w-full sm:w-1/2" x-model="date" @input="estimated = false; stage = null" :value="old('birth_date', $cow->birth_date?->toDateString())" max="{{ now()->toDateString() }}" required />
                        <input type="hidden" name="birth_date_estimated" :value="estimated ? 1 : 0">
                        <p x-show="age" x-cloak class="mt-1 text-sm font-medium text-brand-700">
                            {{ __('Age') }}: <span x-text="age"></span>
                            <span x-show="estimated" class="text-amber-600 font-normal">({{ __('estimated from teeth') }}<span x-text="stage !== null ? ': ' + stages[stage].range : ''"></span>)</span>
                        </p>
                        <x-input-error :messages="$errors->get('birth_date')" class="mt-2" />

                        <div x-show="current !== null" x-cloak class="mt-3 rounded-lg bg-gray-50 p-3">
                            <p class="text-sm text-gray-700">
                                🦷 <span x-text="stage === null ? @js(__('Expected teeth at this age')) : @js(__('Selected teeth'))"></span>:
                                <span class="font-bold text-gray-900" x-text="current !== null ? stages[current].label : ''"></span>
                                <span class="text-gray-500" x-text="current !== null ? '(' + stages[current].range + ')' : ''"></span>
                            </p>
                        <svg viewBox="0 0 240 104" class="mt-2 w-full max-w-sm" role="img" aria-label="{{ __('Cow teeth') }}">
                            <path d="M24 8 Q120 -6 216 8 L210 24 Q120 36 30 24 Z" fill="#f2c6c6" stroke="#c98f8f" stroke-width="1.5"/>
                            @foreach (range(0, 7) as $i)
                                @php($d = $i - 3.5)
                                <g transform="translate({{ 120 + $d * 28 }} {{ round(76 + 0.8 * $d * $d + 3, 1) }}) rotate({{ round($d * 4.5, 1) }})">
                                    <path :d="shape(perm({{ $i }}) ? 24 : 15, perm({{ $i }}) ? (worn ? 24 : 40) : 24)"
                                        :fill="perm({{ $i }}) ? (worn ? '#f3e6bd' : '#fffdf5') : '#eef2f8'"
                                        :stroke="perm({{ $i }}) ? '#111' : '#94a3b8'"
                                        :stroke-width="perm({{ $i }}) ? 2.6 : 1.2"
                                        stroke-linejoin="round"/>
                                    <ellipse x-show="perm({{ $i }}) && worn" cx="0" cy="-18" rx="6" ry="2.6" fill="#6b4e16"/>
                                </g>
                            @endforeach
                            <path d="M0 90.7 Q120 61.3 240 90.7 V104 H0 Z" fill="#f4a9a9" stroke="#d47c7c" stroke-width="1.5"/>
                        </svg>
                        </div>

                        <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm">
                            <button type="button" @click="teethOpen = !teethOpen" class="text-brand-700 hover:underline">
                                🦷 {{ __('Do not know the birth date? Find the age from the teeth') }}
                            </button>
                            <a href="{{ route('docs.cow-age') }}" target="_blank" rel="noopener" class="text-gray-600 hover:text-brand-700 hover:underline">
                                📖 {{ __('How to find the age from the teeth') }} ↗
                            </a>
                        </div>

                        <div x-show="teethOpen" x-cloak class="mt-3 rounded-lg border border-gray-200 p-4">
                            <p class="text-sm text-gray-600">{{ __('Look at the lower front teeth and choose what you see. Big dark teeth are the permanent teeth.') }}</p>


                            <ul class="mt-3 grid gap-2 sm:grid-cols-2 text-sm">
                                @foreach ($teethStages as $i => $st)
                                    <li>
                                        <button type="button" @click="pick({{ $i }})"
                                            class="w-full rounded-md border px-3 py-2 text-start transition"
                                            :class="stage === {{ $i }} ? 'border-brand-500 bg-brand-50 font-bold text-brand-900' : 'border-gray-200 text-gray-700 hover:bg-gray-50'">
                                            <span class="block">{{ $st['label'] }}</span>
                                            <span class="block text-xs" :class="stage === {{ $i }} ? 'font-bold' : 'text-gray-500'">{{ $st['range'] }}</span>
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                            <p class="mt-3 text-sm"><a href="{{ route('docs.cow-age') }}" target="_blank" rel="noopener" class="text-brand-700 hover:underline">📖 {{ __('How to find the age from the teeth') }} ↗</a></p>
                            <p class="mt-3 text-xs text-gray-500">{{ __('This is only an estimate. Deshi cattle may be a little slower than Friesian. You can still change the date above.') }}</p>
                        </div>
                    </div>

                    <div>
                        <x-input-label for="breed" :value="__('Breed (Jat)')" />
                        <select id="breed" name="breed" class="mt-1 block w-full rounded-md border-gray-300" required>
                            <option value="">—</option>
                            @foreach (config('cows.breeds') as $b)
                                <option value="{{ $b }}" @selected(old('breed', $cow->breed) === $b)>{{ __($b) }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('breed')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="current_weight" :value="__('Current weight (kg)')" />
                        <x-text-input id="current_weight" name="current_weight" type="number" step="0.1" min="0.1" class="mt-1 block w-full" :value="old('current_weight', $cow->current_weight ? $cow->current_weight + 0 : null)" required />
                        <x-input-error :messages="$errors->get('current_weight')" class="mt-2" />
                        <a href="{{ route('docs.cow-weight') }}" target="_blank" rel="noopener" class="mt-1 inline-block text-sm text-gray-600 hover:text-brand-700 hover:underline">📏 {{ __('How to find the weight with a tape') }} ↗</a>
                    </div>

                    <div>
                        <x-input-label :value="__('Gender')" />
                        <div class="mt-2 flex gap-6 text-sm">
                            @foreach (['female' => __('Female (cow / heifer)'), 'male' => __('Male (bull / calf)')] as $value => $label)
                                <label class="inline-flex items-center gap-2">
                                    <input type="radio" name="gender" value="{{ $value }}" class="text-brand-600 focus:ring-brand-500" @checked(old('gender', $cow->gender) === $value)>
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('gender')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="color" :value="__('Color / markings')" />
                        <x-text-input id="color" name="color" type="text" class="mt-1 block w-full" :value="old('color', $cow->color)" :placeholder="__('e.g. black and white, red')" />
                        <x-input-error :messages="$errors->get('color')" class="mt-2" />
                    </div>
                </div>

                @if ($editing)
                <div class="border-t pt-5">
                    <x-input-label :value="__('Origin')" />
                    <div class="mt-2 flex gap-6 text-sm">
                        <label class="inline-flex items-center gap-2"><input type="radio" name="source" value="born" x-model="source" class="text-brand-600 focus:ring-brand-500"> {{ __('Born on the farm') }}</label>
                        <label class="inline-flex items-center gap-2"><input type="radio" name="source" value="purchased" x-model="source" class="text-brand-600 focus:ring-brand-500"> {{ __('Purchased') }}</label>
                    </div>
                    <div class="mt-3 grid gap-4 sm:grid-cols-2" x-show="source === 'purchased'" x-cloak>
                        <div>
                            <x-input-label for="purchase_date" :value="__('Purchase date')" />
                            <x-text-input id="purchase_date" name="purchase_date" type="date" class="mt-1 block w-full" :value="old('purchase_date', $cow->purchase_date?->toDateString())" />
                            <x-input-error :messages="$errors->get('purchase_date')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="purchase_price" :value="__('Purchase price (৳)')" />
                            <x-text-input id="purchase_price" name="purchase_price" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('purchase_price', $cow->purchase_price)" />
                            <x-input-error :messages="$errors->get('purchase_price')" class="mt-2" />
                        </div>
                    </div>
                </div>

                <div class="border-t pt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <x-input-label for="dam_id" :value="__('Mother (dam) on this farm')" />
                        <select id="dam_id" name="dam_id" class="mt-1 block w-full rounded-md border-gray-300">
                            <option value="">{{ __('Not on farm / unknown') }}</option>
                            @foreach ($dams as $d)
                                <option value="{{ $d->id }}" @selected(old('dam_id', $cow->dam_id) == $d->id)>{{ $d->name }} - {{ $d->displayNumber() }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('dam_id')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="sire_id" :value="__('Father (sire) on this farm')" />
                        <select id="sire_id" name="sire_id" class="mt-1 block w-full rounded-md border-gray-300">
                            <option value="">{{ __('Not on farm / unknown') }}</option>
                            @foreach ($sires as $d)
                                <option value="{{ $d->id }}" @selected(old('sire_id', $cow->sire_id) == $d->id)>{{ $d->name }} - {{ $d->displayNumber() }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('sire_id')" class="mt-2" />
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <x-input-label for="dam_milk_avg" :value="__('Mother (dam) — liters per day')" />
                        <x-text-input id="dam_milk_avg" name="dam_milk_avg" type="number" step="0.1" min="0" class="mt-1 block w-full" :value="old('dam_milk_avg', $cow->dam_milk_avg ? $cow->dam_milk_avg + 0 : null)" />
                        <x-input-error :messages="$errors->get('dam_milk_avg')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="sire_milk_avg" :value="__('Father (sire) — his mother\'s liters per day')" />
                        <x-text-input id="sire_milk_avg" name="sire_milk_avg" type="number" step="0.1" min="0" class="mt-1 block w-full" :value="old('sire_milk_avg', $cow->sire_milk_avg ? $cow->sire_milk_avg + 0 : null)" />
                        <x-input-error :messages="$errors->get('sire_milk_avg')" class="mt-2" />
                    </div>
                </div>
                @endif

                @if ($editing)
                    <div>
                        <x-input-label for="status" :value="__('Status')" />
                        <select id="status" name="status" class="mt-1 block w-full sm:w-60 rounded-md border-gray-300">
                            @foreach (['active', 'sold', 'dead'] as $s)
                                <option value="{{ $s }}" @selected(old('status', $cow->status) === $s)>{{ __(ucfirst($s)) }}</option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <input type="hidden" name="status" value="active">
                @endif

                <div>
                    <x-input-label for="notes" :value="__('Note')" />
                    <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300">{{ old('notes', $cow->notes) }}</textarea>
                </div>

                @unless ($editing)
                    <p class="rounded-md bg-gray-50 px-3 py-2 text-sm text-gray-600">{{ __('After you save, a few quick steps will ask about the origin, parents, milk, dewormer and diseases.') }}</p>
                @endunless

                <div class="flex items-center gap-3">
                    <x-primary-button>{{ $editing ? __('Save') : __('Save & continue') }}</x-primary-button>
                    <a href="{{ $editing ? route('cows.show', $cow) : route('cows.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

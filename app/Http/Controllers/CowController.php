<?php

namespace App\Http\Controllers;

use App\Models\Cow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CowController extends Controller
{
    public function index(Request $request): View
    {
        $cows = Cow::query()
            ->when($request->query('q'), fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$term}%")
                ->orWhere('number', 'like', "%{$term}%")))
            ->when($request->query('breed'), fn ($q, $v) => $q->where('breed', $v))
            ->when($request->query('gender'), fn ($q, $v) => $q->where('gender', $v))
            ->when($request->query('status'), fn ($q, $v) => $q->where('status', $v))
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('cows.index', [
            'cows' => $cows,
            'stats' => [
                'total' => Cow::where('status', 'active')->count(),
                'female' => Cow::where('status', 'active')->where('gender', 'female')->count(),
                'male' => Cow::where('status', 'active')->where('gender', 'male')->count(),
                'weight' => (float) Cow::where('status', 'active')->sum('current_weight'),
            ],
        ]);
    }

    public function create(): View
    {
        return view('cows.form', ['cow' => new Cow(['gender' => 'female', 'source' => 'born', 'status' => 'active']), ...$this->parents()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['photo'] = null;

        if ($request->hasFile('photo')) {
            $data['photo'] = \App\Support\CowPhoto::store($request->file('photo'));

            if ($data['photo'] === false) {
                return $this->photoFailed();
            }
        }

        $cow = DB::transaction(function () use ($data) {
            $cow = Cow::create($data);
            $cow->weightRecords()->create(['weight' => $data['current_weight'], 'date' => now()->toDateString()]);

            return $cow;
        });

        return redirect()->route('cows.show', $cow)->with('onboarding', true);
    }

    public function show(Cow $cow): View
    {
        $cow->load(['dam', 'sire', 'healthRecords', 'weightRecords']);

        return view('cows.show', [
            'cow' => $cow,
            'dewormAdvice' => app(\App\Services\DewormingAdvisor::class)->advise($cow),
            'vaccineAdvice' => app(\App\Services\VaccinationAdvisor::class)->advise($cow),
            ...$this->parents($cow),
        ]);
    }

    public function edit(Cow $cow): View
    {
        return view('cows.form', ['cow' => $cow, ...$this->parents($cow)]);
    }

    public function update(Request $request, Cow $cow): RedirectResponse
    {
        $data = $this->validated($request, $cow);
        $oldPhoto = $cow->photo;

        if ($request->hasFile('photo')) {
            $data['photo'] = \App\Support\CowPhoto::store($request->file('photo'));

            if ($data['photo'] === false) {
                return $this->photoFailed();
            }
        } elseif ($request->boolean('remove_photo')) {
            $data['photo'] = null;
        } else {
            unset($data['photo']);
        }

        DB::transaction(function () use ($cow, $data) {
            $weightChanged = (float) $cow->current_weight !== (float) $data['current_weight'];
            $cow->update($data);

            if ($weightChanged) {
                $cow->weightRecords()->create(['weight' => $data['current_weight'], 'date' => now()->toDateString()]);
            }
        });

        if ($oldPhoto && array_key_exists('photo', $data)) {
            \App\Support\CowPhoto::delete($oldPhoto);
        }

        return redirect()->route('cows.show', $cow)->with('status', __('Cow updated.'));
    }

    public function destroy(Cow $cow): RedirectResponse
    {
        if ($cow->photo) {
            \App\Support\CowPhoto::delete($cow->photo);
        }

        $cow->delete();

        return redirect()->route('cows.index')->with('status', __('Cow deleted.'));
    }

    private function photoFailed(): RedirectResponse
    {
        return back()->withInput()->withErrors(['photo' => \App\Support\CowPhoto::failedMessage()]);
    }

    private function parents(?Cow $except = null): array
    {
        $options = fn (string $gender) => Cow::where('gender', $gender)
            ->when($except?->exists, fn ($q) => $q->whereKeyNot($except->id))
            ->orderBy('name')
            ->get();

        return ['dams' => $options('female'), 'sires' => $options('male')];
    }

    private function validated(Request $request, ?Cow $cow = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'gender' => ['required', Rule::in(['female', 'male'])],
            'breed' => ['required', Rule::in(config('cows.breeds'))],
            'color' => ['nullable', 'string', 'max:100'],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            'birth_date_estimated' => ['nullable', 'boolean'],
            'current_weight' => ['required', 'numeric', 'gt:0', 'max:3000'],
            'source' => ['nullable', Rule::in(['born', 'purchased'])],
            'purchase_date' => ['nullable', 'date', 'before_or_equal:today'],
            'purchase_price' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
            'dam_id' => ['nullable', Rule::exists('cows', 'id')->where('gender', 'female'), Rule::notIn([$cow?->id])],
            'sire_id' => ['nullable', Rule::exists('cows', 'id')->where('gender', 'male'), Rule::notIn([$cow?->id])],
            'dam_milk_avg' => ['nullable', 'numeric', 'min:0', 'max:200'],
            'sire_milk_avg' => ['nullable', 'numeric', 'min:0', 'max:200'],
            'status' => ['required', Rule::in(['active', 'sold', 'dead'])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['birth_date_estimated'] = $request->boolean('birth_date_estimated');

        $data['source'] ??= $cow?->source ?? 'born';

        if ($data['source'] === 'born') {
            $data['purchase_date'] = $data['purchase_price'] = null;
        }

        return $data;
    }
}

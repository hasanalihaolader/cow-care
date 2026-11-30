<?php

namespace App\Http\Controllers;

use App\Models\Cow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CowOnboardingController extends Controller
{
    public function __invoke(Request $request, Cow $cow): RedirectResponse
    {
        $data = $request->validate([
            'source' => ['nullable', 'in:born,purchased'],
            'purchase_date' => ['nullable', 'date', 'before_or_equal:today'],
            'purchase_price' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
            'dam_id' => ['nullable', Rule::exists('cows', 'id')->where('gender', 'female'), Rule::notIn([$cow->id])],
            'sire_id' => ['nullable', Rule::exists('cows', 'id')->where('gender', 'male'), Rule::notIn([$cow->id])],
            'dam_milk_avg' => ['nullable', 'numeric', 'min:0', 'max:200'],
            'sire_milk_avg' => ['nullable', 'numeric', 'min:0', 'max:200'],
            'dewormed' => ['required', 'in:yes,no'],
            'deworm_date' => ['nullable', 'required_if:dewormed,yes', 'date', 'before_or_equal:today'],
            'deworm_medicine' => ['nullable', 'string', 'max:255'],
            'has_disease' => ['required', 'in:yes,no'],
            'diseases' => ['exclude_if:has_disease,no', 'nullable', 'array', 'max:20'],
            'diseases.*.name' => ['exclude_if:has_disease,no', 'required', 'string', 'max:255'],
            'diseases.*.date' => ['exclude_if:has_disease,no', 'nullable', 'date', 'before_or_equal:today'],
            'diseases.*.note' => ['exclude_if:has_disease,no', 'nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($cow, $data) {
            $source = $data['source'] ?? $cow->source;
            $purchased = $source === 'purchased';

            $cow->update([
                'source' => $source,
                'purchase_date' => $purchased ? ($data['purchase_date'] ?? null) : null,
                'purchase_price' => $purchased ? ($data['purchase_price'] ?? null) : null,
                'dam_id' => $data['dam_id'] ?? null,
                'sire_id' => $data['sire_id'] ?? null,
                'dam_milk_avg' => $data['dam_milk_avg'] ?? null,
                'sire_milk_avg' => $data['sire_milk_avg'] ?? null,
            ]);

            if ($data['dewormed'] === 'yes') {
                $date = \Illuminate\Support\Carbon::parse($data['deworm_date']);

                $cow->healthRecords()->create([
                    'type' => 'deworming',
                    'title' => $data['deworm_medicine'] ?: __('Dewormer'),
                    'date' => $date,
                    'next_due_date' => $date->copy()->addMonths(config('cows.deworming_interval_months')),
                ]);
            }

            if ($data['has_disease'] === 'yes') {
                foreach ($data['diseases'] ?? [] as $disease) {
                    $cow->healthRecords()->create([
                        'type' => 'disease',
                        'title' => $disease['name'],
                        'date' => $disease['date'] ?? null,
                        'notes' => $disease['note'] ?? null,
                    ]);
                }
            }
        });

        return redirect()->route('cows.show', $cow)->with('status', __('Cow details saved.'));
    }
}

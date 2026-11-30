<?php

namespace App\Http\Controllers;

use App\Models\Cow;
use App\Models\HealthRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HealthRecordController extends Controller
{
    public function store(Request $request, Cow $cow): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(config('cows.health_types'))],
            'title' => ['required', 'string', 'max:255'],
            'vaccine_for' => [Rule::requiredIf($request->input('type') === 'vaccination'), 'nullable', Rule::in(array_keys(config('cows.vaccine_diseases')))],
            'date' => ['required', 'date', 'before_or_equal:today'],
            'next_due_date' => ['nullable', 'date', 'after_or_equal:date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($data['type'] === 'deworming' && blank($data['next_due_date'] ?? null)) {
            $data['next_due_date'] = \Illuminate\Support\Carbon::parse($data['date'])->addMonths(config('cows.deworming_interval_months'));
        }

        if ($data['type'] !== 'vaccination') {
            $data['vaccine_for'] = null;
        }

        $cow->healthRecords()->create($data);

        return back()->with('status', __('Health record added.'));
    }

    public function destroy(Cow $cow, HealthRecord $record): RedirectResponse
    {
        abort_unless($record->cow_id === $cow->id, 404);

        $record->delete();

        return back()->with('status', __('Health record deleted.'));
    }
}

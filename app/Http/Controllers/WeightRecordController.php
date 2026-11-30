<?php

namespace App\Http\Controllers;

use App\Models\Cow;
use App\Models\WeightRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WeightRecordController extends Controller
{
    public function store(Request $request, Cow $cow): RedirectResponse
    {
        $data = $request->validateWithBag('weight', [
            'weight' => ['required', 'numeric', 'gt:0', 'max:3000'],
            'date' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $cow->weightRecords()->create($data);
        $this->syncCurrentWeight($cow);

        return back()->with('status', __('Weight recorded.'));
    }

    public function destroy(Cow $cow, WeightRecord $record): RedirectResponse
    {
        abort_unless($record->cow_id === $cow->id, 404);

        $record->delete();
        $this->syncCurrentWeight($cow);

        return back()->with('status', __('Weight record deleted.'));
    }

    private function syncCurrentWeight(Cow $cow): void
    {
        $latest = $cow->weightRecords()->first();

        if ($latest) {
            $cow->update(['current_weight' => $latest->weight]);
        }
    }
}

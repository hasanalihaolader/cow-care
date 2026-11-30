<?php

namespace App\Http\Controllers;

use App\Models\Cow;
use Illuminate\View\View;

class DocsController extends Controller
{
    public function deworming(): View
    {
        $cows = Cow::where('status', 'active')
            ->orderBy('name')
            ->get()
            ->map(fn (Cow $cow) => [
                'id' => $cow->id,
                'label' => $cow->name.' - '.$cow->displayNumber(),
                'age' => $cow->ageLabel(),
                'months' => max(0, (int) $cow->birth_date->diffInMonths(now())),
                'gender' => $cow->gender,
            ])
            ->values();

        return view('docs.cow-deworming', ['cowOptions' => $cows]);
    }
}

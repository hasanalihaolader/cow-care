<?php

namespace App\Services;

use App\Models\Cow;
use App\Models\HealthRecord;
use Illuminate\Support\Carbon;

class DewormingAdvisor
{
    private const CALF_MONTHS = 4;

    private const CALF_RECORD_DAYS = 140;

    private const SOON_DAYS = 14;

    private const BANDS = [[10, 20, 0.25], [21, 40, 0.5], [41, 75, 1], [76, 150, 2], [151, 225, 3], [226, 300, 4], [301, 375, 5], [376, 450, 6]];

    private const ADULT_PATTERNS = [
        'A' => '/renadex|trilev|lt-?vet|double\s*dex/i',
        'B' => '/peraclear/i',
        'C' => '/a-?mectin|vermic\s*plus/i',
    ];

    public function advise(Cow $cow): ?array
    {
        if ($cow->status !== 'active') {
            return null;
        }

        $today = now()->startOfDay();
        $birth = $cow->birth_date->copy()->startOfDay();
        $records = $cow->healthRecords->where('type', 'deworming')->sortBy('date')->values();
        $isCalf = $birth->diffInMonths($today) <= self::CALF_MONTHS;

        $plan = $isCalf ? $this->calf($cow, $birth, $records) : $this->adult($cow, $birth, $records, $today);

        $days = (int) $today->diffInDays($plan['due'], false);

        return $plan + [
            'stage' => $isCalf ? 'calf' : 'adult',
            'anchor' => $isCalf ? 'calf-plan' : 'adult-plan',
            'last' => $records->last(),
            'days' => $days,
            'status' => match (true) {
                $days < 0 => 'overdue',
                $days <= self::SOON_DAYS => 'soon',
                default => 'upcoming',
            },
            'weight' => $cow->current_weight ? (float) $cow->current_weight : null,
        ];
    }

    private function calf(Cow $cow, Carbon $birth, $records): array
    {
        $given = $records->filter(fn (HealthRecord $r) => $birth->diffInDays($r->date) <= self::CALF_RECORD_DAYS);
        $step = min($given->count(), 4);
        $last = $given->last();
        $kg = $cow->current_weight ? (float) $cow->current_weight : null;

        $steps = [
            [$birth->copy()->addDays(7), __('First dose (within 7 days of birth)'), [['Peravet Powder', $kg ? $this->num($kg / 5).' '.__('g') : null]]],
            [$last ? $last->date->copy()->addDays(20) : $birth->copy()->addDays(27), __('Second dose (20 days after the first)'), [['Neotrax Vet '.__('syrup'), $kg ? $this->num($kg * 0.8).' '.__('ml') : null]]],
            [$birth->copy()->addMonths(2), __('Month 2: benzimidazole group'), [['Benazol Vet 600 mg '.__('bolus'), $kg ? $this->num($kg / 70).' '.__('bolus') : null]]],
            [$birth->copy()->addMonths(3), __('Month 3: ivermectin group'), [['Vermic 10 mg/ml '.__('injection'), $kg ? $this->num($kg / 50).' '.__('ml') : null]]],
            [$birth->copy()->addMonths(4), __('Month 4: levamisole group'), [['Neotrax Vet '.__('syrup'), $kg ? $this->num($kg * 0.8).' '.__('ml') : null], ['Leva Vet 600 mg '.__('bolus'), $kg ? $this->band($kg) : null]]],
        ];

        [$due, $title, $medicines] = $steps[$step];

        return ['due' => $due, 'title' => $title, 'medicines' => $medicines, 'no_record' => $records->isEmpty(), 'note' => null];
    }

    private function adult(Cow $cow, Carbon $birth, $records, Carbon $today): array
    {
        $adultRecords = $records->filter(fn (HealthRecord $r) => $birth->diffInDays($r->date) > self::CALF_RECORD_DAYS);
        $last = $records->last();
        $round = $this->nextRound($adultRecords);
        $kg = $cow->current_weight ? (float) $cow->current_weight : null;

        $due = $last ? $last->date->copy()->addMonths(config('cows.deworming_interval_months')) : $today->copy();

        $medicines = match ($round) {
            'A' => [
                ['Trilev-Vet / LT-Vet '.__('bolus'), $kg ? $this->band($kg) : null],
                ['Renadex Vet '.__('tablet'), $kg ? $this->renadex($kg) : null],
                ['Double Dex Vet', __('Read the pack')],
            ],
            'B' => [['Peraclear 250 mg '.__('bolus'), $kg ? $this->num($kg / 33).' '.__('bolus') : null]],
            default => [['A-Mectin Plus Vet / Vermic Plus '.__('injection'), $kg ? $this->num($kg / 50).' '.__('ml') : null]],
        };

        return [
            'due' => $due,
            'title' => __('Round :letter', ['letter' => $round]),
            'medicines' => $medicines,
            'no_record' => $records->isEmpty(),
            'note' => $round === 'C' ? __('Better to avoid this injection in milk-producing cows. Ask the vet.') : null,
        ];
    }

    private function nextRound($adultRecords): string
    {
        $order = array_keys(self::ADULT_PATTERNS);
        $last = $adultRecords->last();

        if (! $last) {
            return 'A';
        }

        foreach (self::ADULT_PATTERNS as $letter => $pattern) {
            if (preg_match($pattern, $last->title)) {
                return $order[(array_search($letter, $order) + 1) % 3];
            }
        }

        return $order[$adultRecords->count() % 3];
    }

    private function band(float $kg): string
    {
        $k = (int) round($kg);

        foreach (self::BANDS as [$min, $max, $dose]) {
            if ($k >= $min && $k <= $max) {
                return ($dose === 0.25 ? '¼' : ($dose === 0.5 ? '½' : $this->num($dose))).' '.__('bolus');
            }
        }

        return __('Ask the vet');
    }

    private function renadex(float $kg): string
    {
        $k = (int) round($kg);

        return match (true) {
            $k >= 41 && $k <= 75 => $this->num(1).' '.__('tablet'),
            $k >= 76 && $k <= 150 => $this->num(2).' '.__('tablet'),
            default => __('Ask the vet'),
        };
    }

    private function num(float $v): string
    {
        return \App\Support\Money::digits(rtrim(rtrim(number_format($v, 1, '.', ''), '0'), '.'));
    }
}

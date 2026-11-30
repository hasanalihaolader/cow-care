<?php

namespace App\Services;

use App\Models\Cow;
use App\Models\HealthRecord;
use Illuminate\Support\Carbon;

class VaccinationAdvisor
{
    private const GAP_DAYS = 30;

    private const SOON_DAYS = 60;

    private const PLANS = [
        'fmd' => ['pattern' => '/fmd|khura|kurarog|foot|ক্ষুরা|খুরা/iu', 'first' => 4, 'repeat' => [4, 6]],
        'lsd' => ['pattern' => '/lsd|lumpy|lampi|লাম্পি|ল্যাম্পি|লাম্পি/iu', 'first' => 3, 'repeat' => [12, 12]],
    ];

    public function advise(Cow $cow): ?array
    {
        if ($cow->status !== 'active') {
            return null;
        }

        $today = now()->startOfDay();
        $birth = $cow->birth_date->copy()->startOfDay();
        $records = $cow->healthRecords->where('type', 'vaccination');
        $lastAny = $records->sortByDesc('date')->first();
        $waitUntil = $lastAny && $lastAny->date->copy()->addDays(self::GAP_DAYS)->gt($today)
            ? $lastAny->date->copy()->addDays(self::GAP_DAYS)
            : null;

        $items = collect(self::PLANS)->map(fn (array $plan, string $key) => $this->plan($key, $plan, $records, $birth, $today))
            ->sortBy(fn (array $item) => $item['due']->timestamp)
            ->values();

        $earliest = $waitUntil ?? $today;
        $items = $items->map(function (array $item) use (&$earliest, $today) {
            $item['suggested'] = $item['due']->gt($earliest) ? $item['due']->copy() : $earliest->copy();
            $item['give_now'] = $item['status'] !== 'upcoming' && $item['suggested']->lte($today);
            $earliest = $item['suggested']->copy()->addDays(self::GAP_DAYS);

            return $item;
        });

        return [
            'items' => $items->all(),
            'actionable' => $items->filter(fn (array $item) => $item['status'] !== 'upcoming')->values()->all(),
            'wait_until' => $waitUntil,
            'last_any' => $lastAny,
            'weight' => $cow->current_weight ? (float) $cow->current_weight : null,
        ];
    }

    private function plan(string $key, array $plan, $records, Carbon $birth, Carbon $today): array
    {
        $last = $records->filter(fn (HealthRecord $r) => $r->vaccine_for ? $r->vaccine_for === $key : preg_match($plan['pattern'], $r->title))->sortByDesc('date')->first();
        $firstDate = $birth->copy()->addMonths($plan['first']);

        if (! $last) {
            $due = $firstDate->gt($today) ? $firstDate : $today->copy();

            return [
                'key' => $key,
                'last' => null,
                'due' => $due,
                'end' => null,
                'days' => (int) $today->diffInDays($due, false),
                'status' => $firstDate->gt($today) ? ($today->diffInDays($firstDate) <= self::SOON_DAYS ? 'soon' : 'upcoming') : 'soon',
                'first' => true,
                'first_months' => $plan['first'],
            ];
        }

        [$min, $max] = $plan['repeat'];
        $start = $last->date->copy()->addMonths($min);
        $end = $last->date->copy()->addMonths($max);
        $days = (int) $today->diffInDays($start, false);

        return [
            'key' => $key,
            'last' => $last,
            'due' => $start,
            'end' => $max > $min ? $end : null,
            'days' => $days,
            'status' => match (true) {
                $today->gt($end) => 'overdue',
                $days <= self::SOON_DAYS => 'soon',
                default => 'upcoming',
            },
            'first' => false,
        ];
    }
}

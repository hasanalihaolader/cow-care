<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'name', 'photo', 'gender', 'breed', 'color', 'birth_date', 'birth_date_estimated', 'current_weight', 'source', 'purchase_date',
    'purchase_price', 'dam_id', 'sire_id', 'dam_milk_avg', 'sire_milk_avg', 'status', 'notes',
])]
class Cow extends Model
{
    public const NUMBER_PREFIX = 'CC-';

    protected static function booted(): void
    {
        static::creating(function (Cow $cow) {
            $cow->number = static::nextNumber();
        });
    }

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'birth_date_estimated' => 'boolean',
            'purchase_date' => 'date',
            'current_weight' => 'decimal:1',
            'purchase_price' => 'decimal:2',
            'dam_milk_avg' => 'decimal:1',
            'sire_milk_avg' => 'decimal:1',
        ];
    }

    public static function nextNumber(): string
    {
        $last = static::query()->orderByDesc('id')->value('number');
        $next = $last ? ((int) substr($last, strlen(self::NUMBER_PREFIX))) + 1 : 1;

        return self::NUMBER_PREFIX.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function dam(): BelongsTo
    {
        return $this->belongsTo(Cow::class, 'dam_id');
    }

    public function sire(): BelongsTo
    {
        return $this->belongsTo(Cow::class, 'sire_id');
    }

    public function healthRecords(): HasMany
    {
        return $this->hasMany(HealthRecord::class)->orderByDesc('date')->orderByDesc('id');
    }

    public function weightRecords(): HasMany
    {
        return $this->hasMany(WeightRecord::class)->orderByDesc('date')->orderByDesc('id');
    }

    public function photoUrl(): ?string
    {
        if (! $this->photo) {
            return null;
        }

        $disk = config('cows.photo_disk');

        return $disk === 'public' ? asset('storage/'.$this->photo) : Storage::disk($disk)->url($this->photo);
    }

    public function displayNumber(): string
    {
        return Money::digits($this->number);
    }

    public function isFemale(): bool
    {
        return $this->gender === 'female';
    }

    public function ageLabel(): string
    {
        $months = max(0, (int) $this->birth_date->diffInMonths(now()));
        $years = intdiv($months, 12);
        $rest = $months % 12;

        $args = ['years' => Money::digits($years), 'months' => Money::digits($rest)];

        return match (true) {
            $years === 0 && $rest === 0 => __('Newborn'),
            $years === 0 => __(':months months', $args),
            $rest === 0 => __(':years years', $args),
            default => __(':years years :months months', $args),
        };
    }

    public function latestRecord(string $type): ?HealthRecord
    {
        return $this->healthRecords->firstWhere('type', $type);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['cow_id', 'type', 'title', 'vaccine_for', 'date', 'next_due_date', 'notes'])]
class HealthRecord extends Model
{
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'next_due_date' => 'date',
        ];
    }

    public function cow(): BelongsTo
    {
        return $this->belongsTo(Cow::class);
    }

    public function isOverdue(): bool
    {
        return $this->next_due_date?->isPast() && ! $this->next_due_date->isToday();
    }

    public function isDueSoon(): bool
    {
        return $this->next_due_date && ! $this->isOverdue()
            && $this->next_due_date->lte(now()->addDays(config('cows.due_soon_days')));
    }
}

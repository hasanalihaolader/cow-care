<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['cow_id', 'weight', 'date'])]
class WeightRecord extends Model
{
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'weight' => 'decimal:1',
        ];
    }

    public function cow(): BelongsTo
    {
        return $this->belongsTo(Cow::class);
    }
}

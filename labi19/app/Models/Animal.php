<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Animal extends Model
{
    use HasFactory;

    protected $fillable = ['enclosure_id', 'nickname', 'description', 'species', 'birth_year', 'daily_food_kg',
        'is_endangered'];

    protected function casts(): array
    {
        return [
            'daily_food_kg' => 'decimal:2',
            'is_endangered' => 'boolean',
        ];
    }

    public function enclosure(): BelongsTo
    {
        return $this->belongsTo(Enclosure::class);
    }
}

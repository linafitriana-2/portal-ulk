<?php

namespace App\Models;

use Database\Factories\CampusEventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'slug',
    'start_date',
    'time',
    'location',
    'organizer',
    'poster',
    'excerpt',
    'description',
    'is_active',
])]
class CampusEvent extends Model
{
    /** @use HasFactory<CampusEventFactory> */
    use HasFactory;

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrderedByStartDate(Builder $query): Builder
    {
        return $query->orderBy('start_date');
    }

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'is_active' => 'boolean',
        ];
    }
}

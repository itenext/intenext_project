<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class WorkshopPackage extends Model
{
    protected $fillable = ['name', 'slug', 'duration_label', 'starting_fee', 'description', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['starting_fee' => 'decimal:2', 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function getFeeLabelAttribute(): ?string
    {
        return Money::inr($this->starting_fee);
    }
}

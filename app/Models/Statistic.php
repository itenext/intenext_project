<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Statistic extends Model
{
    protected $fillable = ['key', 'label', 'value', 'suffix', 'icon', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['value' => 'integer', 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    /**
     * The number to display. "years" is calculated from the established year;
     * every other statistic uses the verified value entered in the admin panel.
     */
    public function getDisplayValueAttribute(): ?int
    {
        if ($this->key === 'years') {
            return max(0, (int) now()->year - (int) config('intenext.established'));
        }

        return $this->value;
    }

    /** Only statistics that are active AND have a verified value are shown publicly. */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(function (Builder $q) {
                $q->where('key', 'years')->orWhereNotNull('value');
            })
            ->orderBy('sort_order');
    }
}

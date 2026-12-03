<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrganizationUnit extends Model
{
    protected $fillable = [
        'parent_id',
        'slug',
        'name',
        'type',
        'summary',
        'responsibilities',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'responsibilities' => 'array',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    public function positions(): HasMany
    {
        return $this->hasMany(OrganizationPosition::class)->orderBy('sort_order');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrganizationPosition extends Model
{
    protected $fillable = [
        'organization_unit_id',
        'parent_id',
        'slug',
        'title',
        'name',
        'nip',
        'foto',
        'avatar_gender',
        'is_unit_head',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_unit_head' => 'boolean',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(OrganizationUnit::class, 'organization_unit_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }
}

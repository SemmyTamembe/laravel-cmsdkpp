<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Page extends Model
{
    /**
     * @var array<string, string>
     */
    protected $casts = [
        'published_at' => 'date',
    ];

    /** @return BelongsTo<PostCategory, $this> */
    public function pageCategory(): BelongsTo
    {
        return $this->belongsTo(PageCategory::class, 'page_category_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

#[Fillable(['user_id', 'ortom_id', 'title', 'category', 'file_path', 'download_count', 'is_published'])]
class Document extends Model
{
    /**
     * @param  Builder<Document>  $query
     * @return Builder<Document>
     */
    public function scopePublic(Builder $query): Builder
    {
        return $query->where('is_published', true)->whereNull('deleted_at');
    }

    /** @return BelongsTo<Ortom, $this> */
    public function ortom(): BelongsTo
    {
        return $this->belongsTo(Ortom::class);
    }

    public function incrementDownload(): void
    {
        Cache::increment("dl:doc:{$this->id}");
    }
}

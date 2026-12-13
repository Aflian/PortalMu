<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

#[Fillable(['post_id', 'user_id', 'file_path', 'mime_type', 'size_bytes', 'is_committed'])]
class MediaFile extends Model
{
    /** @return BelongsTo<Post, $this> */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function normalizePath(string $path): string
    {
        $path = str_replace('\\', '/', trim($path));

        if ($path === '' || str_starts_with($path, '/') || preg_match('/^[a-zA-Z]:/', $path) || str_contains($path, "\0") || in_array('..', explode('/', $path), true)) {
            throw new InvalidArgumentException('Media path must be a safe relative path.');
        }

        return $path;
    }

    public function deleteFile(): bool
    {
        return Storage::disk(config('filesystems.default'))->delete(self::normalizePath($this->file_path));
    }
}

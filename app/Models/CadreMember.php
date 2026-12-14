<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $ortom_id
 * @property int|null $user_id
 * @property string|null $nbm
 * @property string $full_name
 * @property string $gender
 * @property Carbon|null $birth_date
 * @property string|null $phone
 * @property string|null $address
 * @property string|null $position
 * @property int|null $join_year
 * @property bool $is_active
 * @property int $created_by
 */
#[Fillable(['ortom_id', 'user_id', 'nbm', 'full_name', 'gender', 'birth_date', 'phone', 'address', 'position', 'join_year', 'is_active', 'created_by'])]
class CadreMember extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'join_year' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<Ortom, $this> */
    public function ortom(): BelongsTo
    {
        return $this->belongsTo(Ortom::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<User, $this> */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

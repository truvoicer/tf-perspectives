<?php

// packages/truvoicer/tf-perspectives/src/Models/Reaction.php

namespace Truvoicer\TfPerspectives\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A typed reaction (empathy / insight / relate / curious) to a {@see Perspective}.
 *
 * A user is expected to have at most one reaction of a given type per
 * perspective — enforced at the database level by a unique
 * `(perspective_id, user_id, type)` constraint. A user may hold one of each
 * type on the same perspective simultaneously.
 *
 * Allowed types are listed in {@see self::TYPES}; new types should be added
 * to that constant so validation and UI enumerations stay in sync.
 *
 * @property int          $id
 * @property int          $perspective_id
 * @property int          $user_id
 * @property string       $type
 * @property Carbon|null  $created_at
 * @property Carbon|null  $updated_at
 *
 * @property-read Perspective $perspective
 * @property-read User        $user
 *
 * @method static Builder|Reaction ofType(string $type)
 * @method static Builder|Reaction query()
 */
class Reaction extends Model
{
    use HasFactory;

    /**
     * The set of valid reaction types.
     *
     * @var list<string>
     */
    public const TYPES = ['empathy', 'insight', 'relate', 'curious'];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'perspective_id',
        'user_id',
        'type',
    ];

    /**
     * The perspective that was reacted to.
     */
    public function perspective(): BelongsTo
    {
        return $this->belongsTo(Perspective::class);
    }

    /**
     * The user who reacted.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope: reactions of a specific type.
     *
     * @param  Builder<Reaction> $query
     * @param  string            $type  One of {@see self::TYPES}.
     * @return Builder<Reaction>
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }
}

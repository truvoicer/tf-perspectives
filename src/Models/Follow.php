<?php

// packages/truvoicer/tf-perspectives/src/Models/Follow.php

namespace Truvoicer\TfPerspectives\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A "follow" relationship between two users.
 *
 * Pivot-style record: {@see self::$follower} follows {@see self::$followed}.
 * A given follower is expected to follow a given user at most once — enforced
 * at the database level by a unique `(follower_id, followed_id)` constraint.
 *
 * Note: both relations point at the same {@see User} model, so the foreign
 * keys must always be passed explicitly.
 *
 * @property int          $id
 * @property int          $follower_id
 * @property int          $followed_id
 * @property Carbon|null  $created_at
 * @property Carbon|null  $updated_at
 *
 * @property-read User $follower
 * @property-read User $followed
 */
class Follow extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'follower_id',
        'followed_id',
    ];

    /**
     * The user who is doing the following.
     */
    public function follower(): BelongsTo
    {
        return $this->belongsTo(User::class, 'follower_id');
    }

    /**
     * The user being followed.
     */
    public function followed(): BelongsTo
    {
        return $this->belongsTo(User::class, 'followed_id');
    }
}

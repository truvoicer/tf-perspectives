<?php

// packages/truvoicer/tf-perspectives/src/Models/Bookmark.php

namespace Truvoicer\TfPerspectives\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A user's bookmark (save-for-later) of a perspective.
 *
 * Pivot-style record linking a {@see User} to a {@see Perspective}. A given
 * user is expected to have at most one bookmark per perspective (enforced at
 * the database level by a unique `(user_id, perspective_id)` constraint).
 *
 * @property int          $id
 * @property int          $perspective_id
 * @property int          $user_id
 * @property Carbon|null  $created_at
 * @property Carbon|null  $updated_at
 *
 * @property-read Perspective $perspective
 * @property-read User        $user
 */
class Bookmark extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'perspective_id',
        'user_id',
    ];

    /**
     * The perspective that was bookmarked.
     */
    public function perspective(): BelongsTo
    {
        return $this->belongsTo(Perspective::class);
    }

    /**
     * The user who saved the bookmark.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

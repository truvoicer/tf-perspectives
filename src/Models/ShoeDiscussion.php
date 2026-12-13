<?php

// packages/truvoicer/tf-perspectives/src/Models/ShoeDiscussion.php

namespace Truvoicer\TfPerspectives\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * A threaded discussion comment attached to a {@see PerspectiveShoe}.
 *
 * Discussions form a tree via {@see self::$parent} / {@see self::$children}.
 * Nesting depth is tracked in {@see self::$depth} and capped externally by
 * {@see PerspectiveShoe::MAX_DISCUSSION_DEPTH}; the model itself does not
 * enforce the cap — callers are expected to check before inserting.
 *
 * `discussions_count` on the parent shoe is maintained automatically:
 *  - incremented on `created`
 *  - decremented on `deleted` only when the row is genuinely removed
 *    (hard delete or force delete of a soft-deleted row)
 *
 * Soft-deleting a discussion therefore leaves the counter untouched until
 * the row is force-deleted — see the note on {@see self::booted()}.
 *
 * @property int          $id
 * @property int          $shoe_id
 * @property int          $user_id
 * @property int|null     $parent_id
 * @property string       $body
 * @property bool         $is_anonymous
 * @property int          $depth
 * @property Carbon|null  $created_at
 * @property Carbon|null  $updated_at
 * @property Carbon|null  $deleted_at
 *
 * @property-read PerspectiveShoe                  $shoe
 * @property-read User                             $author
 * @property-read ShoeDiscussion|null              $parent
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ShoeDiscussion> $children
 */
class ShoeDiscussion extends Model
{
    use HasFactory, SoftDeletes;

    public const MAX_DISCUSSION_DEPTH = 5; // Example value, adjust as needed
    /**
     * @var list<string>
     */
    protected $fillable = [
        'shoe_id',
        'user_id',
        'parent_id',
        'body',
        'is_anonymous',
        'depth',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'shoe_id'      => 'integer',
        'user_id'      => 'integer',
        'parent_id'    => 'integer',
        'is_anonymous' => 'boolean',
        'depth'        => 'integer',
    ];

    // ── Relations ────────────────────────────────────────────────────────

    /**
     * The shoe this discussion belongs to.
     */
    public function shoe(): BelongsTo
    {
        return $this->belongsTo(PerspectiveShoe::class, 'shoe_id');
    }

    /**
     * The user who wrote the discussion.
     *
     * Resolved against the configured auth user model so host apps can swap
     * the user model without forking the package.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(config('auth.providers.users.model'), 'user_id');
    }

    /**
     * The discussion being replied to, or `null` for a top-level comment.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * Direct replies to this discussion, oldest first.
     */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->oldest('id');
    }

    // ── Boot ─────────────────────────────────────────────────────────────

    /**
     * Model event wiring.
     *
     * - `creating`: derive `depth` from the parent, or `0` for top-level.
     * - `created`:  bump the parent shoe's `discussions_count`.
     * - `deleted`:  decrement the counter only when the row is gone for real.
     *
     * The `deleted` handler deliberately checks both `isForceDeleting()` and
     * `trashed()`, because soft deletes fire `deleted` while the row still
     * exists — decrementing then would drift the counter out of sync with
     * `discussions()->count()`.
     */
    protected static function booted(): void
    {
        static::creating(function (self $discussion) {
            // Derive depth from the parent so callers never have to set it.
            if ($discussion->parent_id && $discussion->depth === null) {
                $parentDepth = (int) static::query()
                    ->whereKey($discussion->parent_id)
                    ->value('depth');

                $discussion->depth = $parentDepth + 1;
            } else {
                $discussion->depth ??= 0;
            }
        });

        static::created(function (self $discussion) {
            // Keep the shoe's counter fresh.
            $discussion->shoe()->increment('discussions_count');
        });

        static::deleted(function (self $discussion) {
            // Only decrement when the row is actually gone (soft delete still
            // fires `deleted`, so check trashed state).
            if ($discussion->isForceDeleting() || $discussion->trashed()) {
                $discussion->shoe()->decrement('discussions_count');
            }
        });
    }
}

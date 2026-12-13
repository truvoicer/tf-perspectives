<?php

// packages/truvoicer/tf-perspectives/src/Models/PerspectiveShoe.php

namespace Truvoicer\TfPerspectives\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * A "step into someone else's shoes" entry attached to a {@see Perspective}.
 *
 * Where a {@see Perspective} is one person's view of a situation, a
 * PerspectiveShoe is a reader's imaginative attempt to occupy that viewpoint:
 * "if I were them, this is what I'd see." Shoes are ranked by the perspective
 * author ({@see self::$impact_rank}) and may be flagged as view-changing
 * ({@see self::$changed_my_view}).
 *
 * Shoes are soft-deletable; {@see self::discussions()} are not.
 *
 * @property int          $id
 * @property int          $perspective_id
 * @property int          $user_id
 * @property string       $voice
 * @property string       $body
 * @property string|null  $mood
 * @property bool         $is_anonymous
 * @property int|null     $impact_rank
 * @property bool         $changed_my_view
 * @property Carbon|null  $marked_by_author_at
 * @property int          $discussions_count
 * @property int          $empathies_count
 * @property Carbon|null  $created_at
 * @property Carbon|null  $updated_at
 * @property Carbon|null  $deleted_at
 *
 * @property-read Perspective $perspective
 * @property-read \App\Models\User $author
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ShoeDiscussion> $discussions
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ShoeDiscussion> $rootDiscussions
 *
 * @method static Builder|PerspectiveShoe ranked()
 * @method static Builder|PerspectiveShoe changedView()
 * @method static Builder|PerspectiveShoe query()
 */
class PerspectiveShoe extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'perspective_id',
        'user_id',
        'voice',
        'body',
        'mood',
        'is_anonymous',
        'impact_rank',
        'changed_my_view',
        'marked_by_author_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'perspective_id'      => 'integer',
        'user_id'             => 'integer',
        'is_anonymous'        => 'boolean',
        'impact_rank'         => 'integer',
        'changed_my_view'     => 'boolean',
        'marked_by_author_at' => 'datetime',
        'discussions_count'   => 'integer',
        'empathies_count'     => 'integer',
    ];

    /**
     * Maximum nesting depth for shoe discussions before replies bottom out.
     *
     * @var int
     */
    public const MAX_DISCUSSION_DEPTH = 4;

    // ── Relations ────────────────────────────────────────────────────────

    /**
     * The perspective this shoe was written against.
     */
    public function perspective(): BelongsTo
    {
        return $this->belongsTo(Perspective::class);
    }

    /**
     * The user who wrote the shoe.
     *
     * Resolved against the configured auth user model rather than a hard-coded
     * class so host apps can swap the user model without forking the package.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(config('auth.providers.users.model'), 'user_id');
    }

    /**
     * All discussions (top-level and threaded) attached to this shoe.
     */
    public function discussions(): HasMany
    {
        return $this->hasMany(ShoeDiscussion::class, 'shoe_id');
    }

    /**
     * Only the top-level discussions. Threaded replies are reachable via
     * each discussion's own `children()` relation.
     */
    public function rootDiscussions(): HasMany
    {
        return $this->discussions()->whereNull('parent_id')->oldest('id');
    }

    // ── Scopes ───────────────────────────────────────────────────────────

    /**
     * Default ordering for a perspective page: highest impact first, then
     * most-reacted, then newest.
     *
     * Shoes without an `impact_rank` are pushed below ranked ones; ties on
     * rank fall back to empathy count and then creation time.
     *
     * @param  Builder<PerspectiveShoe> $query
     * @return Builder<PerspectiveShoe>
     */
    public function scopeRanked(Builder $query): Builder
    {
        return $query
            ->orderByRaw('impact_rank IS NULL')   // ranked shoes float to top
            ->orderBy('impact_rank')
            ->orderByDesc('empathies_count')
            ->orderByDesc('created_at');
    }

    /**
     * Only shoes the perspective author has marked as view-changing.
     *
     * @param  Builder<PerspectiveShoe> $query
     * @return Builder<PerspectiveShoe>
     */
    public function scopeChangedView(Builder $query): Builder
    {
        return $query->where('changed_my_view', true);
    }
}

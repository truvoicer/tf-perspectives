<?php

// app/Models/Perspective.php

namespace Truvoicer\TfPerspectives\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * A single "perspective" node in a discussion thread.
 *
 * A perspective represents one person's view "in someone else's shoes".
 * Perspectives form a tree via {@see self::$parent} / {@see self::$children}
 * and are additionally linked into a flat thread via {@see self::$root_id}
 * so that every node in a conversation can be fetched with {@see self::scopeThread()}.
 *
 * @property int                        $id
 * @property int                        $user_id
 * @property int|null                   $parent_id
 * @property int|null                   $root_id
 * @property int|null                   $perspective_category_id
 * @property string                     $voice
 * @property string                     $body
 * @property int                        $depth
 * @property string|null                $mood
 * @property Carbon|null                $created_at
 * @property Carbon|null                $updated_at
 *
 * @property-read User|null             $author
 * @property-read Perspective|null      $parent
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Perspective> $children
 * @property-read \Illuminate\Database\Eloquent\Collection<int, PerspectiveEmpathy> $empathies
 * @property-read PerspectiveCategory|null $category
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Tag> $tags
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Reaction> $reactions
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Bookmark> $bookmarks
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Report> $reports
 * @property-read \Illuminate\Database\Eloquent\Collection<int, PerspectiveView> $views
 * @property-read \Illuminate\Database\Eloquent\Collection<int, PerspectiveShoe> $shoes
 *
 * @method static Builder|Perspective thread(int $rootId)
 * @method static Builder|Perspective query()
 */
class Perspective extends Model
{
    use HasFactory;

    /**
     * Maximum depth a chain of "shoes" may reach before it bottoms out.
     *
     * @var int
     */
    public const MAX_DEPTH = 5;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'parent_id',
        'root_id',
        'voice',
        'body',
        'depth',
        'mood',
        'perspective_category_id',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'depth'     => 'integer',
        'parent_id' => 'integer',
        'root_id'   => 'integer',
    ];

    /**
     * The user who authored this perspective.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * The perspective this one was written in reply to, if any.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * Direct replies to this perspective, oldest first.
     */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->oldest('id');
    }

    /**
     * Empathy (agreement / resonance) reactions attached to this perspective.
     */
    public function empathies(): HasMany
    {
        return $this->hasMany(PerspectiveEmpathy::class);
    }

    /**
     * Id of the top-most perspective of this thread.
     *
     * Returns this model's own id when it has no parent (i.e. it is the root).
     */
    public function rootId(): int
    {
        return (int) ($this->root_id ?? $this->id);
    }

    /**
     * Scope: every node belonging to the given thread.
     *
     * Matches the root node itself plus all descendants sharing that `root_id`.
     *
     * @param  Builder<Perspective> $query
     * @param  int                  $rootId
     * @return Builder<Perspective>
     */
    public function scopeThread(Builder $query, int $rootId): Builder
    {
        return $query->where(function (Builder $q) use ($rootId) {
            $q->where('id', $rootId)->orWhere('root_id', $rootId);
        });
    }

    /**
     * The category this perspective was filed under.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(PerspectiveCategory::class, 'perspective_category_id', 'id');
    }

    /**
     * Free-form tags attached to this perspective.
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'perspective_tag');
    }

    /**
     * Emoji / reaction records attached to this perspective.
     */
    public function reactions(): HasMany
    {
        return $this->hasMany(Reaction::class);
    }

    /**
     * Bookmark records for this perspective (one per bookmarking user).
     */
    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    /**
     * Moderation reports filed against this perspective.
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Recorded view events for this perspective.
     */
    public function views(): HasMany
    {
        return $this->hasMany(PerspectiveView::class);
    }

    /**
     * "In someone else's shoes" entries linked to this perspective.
     */
    public function shoes(): HasMany
    {
        return $this->hasMany(PerspectiveShoe::class);
    }
}

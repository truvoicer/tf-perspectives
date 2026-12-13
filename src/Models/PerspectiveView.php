<?php

// packages/truvoicer/tf-perspectives/src/Models/PerspectiveView.php

namespace Truvoicer\TfPerspectives\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A single recorded view of a {@see Perspective}.
 *
 * Views are deduplicated per viewer per perspective per calendar day:
 *  - Authenticated users are keyed by `user_id`.
 *  - Guests are keyed by a SHA-256 hash of IP + user agent in `ip_hash`
 *    (the raw IP is never persisted).
 *
 * Creation should go through {@see self::record()} rather than `create()`
 * directly, so the dedupe rule stays in one place.
 *
 * @property int          $id
 * @property int          $perspective_id
 * @property int|null     $user_id
 * @property string|null  $ip_hash
 * @property string|null  $user_agent
 * @property Carbon|null  $created_at
 * @property Carbon|null  $updated_at
 *
 * @property-read Perspective  $perspective
 * @property-read User|null    $user
 */
class PerspectiveView extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'perspective_id',
        'user_id',
        'ip_hash',
        'user_agent',
    ];

    /**
     * The perspective that was viewed.
     */
    public function perspective(): BelongsTo
    {
        return $this->belongsTo(Perspective::class);
    }

    /**
     * The authenticated viewer, or `null` for guest views.
     *
     * Resolved against the configured auth user model so host apps can swap
     * the user model without forking the package.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(config('auth.providers.users.model'));
    }

    /**
     * Record a view once per viewer per perspective per day.
     *
     * `$viewer` may be an authenticated user or null (guest).
     * Guests are de-duplicated by a hash of IP + user agent.
     *
     * The "day" window is the application timezone's start-of-day, not UTC,
     * because it's meant to feel like "once today" to the viewer.
     *
     * @param  Perspective   $perspective The perspective being viewed.
     * @param  User|null     $viewer      Authenticated viewer, or null for guests.
     * @return void
     */
    public static function record(Perspective $perspective, $viewer = null): void
    {
        $userId = $viewer?->id;

        $ipHash = $userId
            ? null
            : hash('sha256', request()->ip().'|'.(string) request()->userAgent());

        $today = now()->startOfDay();

        $already = static::query()
            ->where('perspective_id', $perspective->id)
            ->where('created_at', '>=', $today)
            ->when($userId, fn (Builder $q) => $q->where('user_id', $userId))
            ->when(! $userId, fn (Builder $q) => $q->whereNull('user_id')->where('ip_hash', $ipHash))
            ->exists();

        if ($already) {
            return;
        }

        static::create([
            'perspective_id' => $perspective->id,
            'user_id'        => $userId,
            'ip_hash'        => $ipHash,
            'user_agent'     => mb_substr((string) request()->userAgent(), 0, 255),
        ]);
    }
}

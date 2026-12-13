<?php

// app/Models/User.php

namespace Truvoicer\TfPerspectives\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Truvoicer\TruFetcherCore\Models\User as ModelsUser;

/**
 * The package-facing {@see \Truvoicer\TruFetcherCore\Models\User} subclass.
 *
 * Extends the core host-app user model and adds the tf-perspectives
 * relationships (perspectives, empathies, follows, reactions received).
 * Anything defined on the parent (auth, profile, roles) is inherited.
 *
 * @property int          $id
 * @property string       $name
 * @property string       $email
 * @property string       $password
 * @property Carbon|null  $email_verified_at
 * @property string|null  $remember_token
 * @property Carbon|null  $created_at
 * @property Carbon|null  $updated_at
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Perspective>      $perspectives
 * @property-read \Illuminate\Database\Eloquent\Collection<int, PerspectiveEmpathy> $empathies
 * @property-read \Illuminate\Database\Eloquent\Collection<int, User>             $following
 * @property-read \Illuminate\Database\Eloquent\Collection<int, User>             $followers
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Reaction>          $reactionsReceived
 */
class User extends ModelsUser
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    /**
     * Perspectives authored by this user.
     */
    public function perspectives(): HasMany
    {
        return $this->hasMany(Perspective::class);
    }

    /**
     * Empathy reactions this user has given to perspectives.
     */
    public function empathies(): HasMany
    {
        return $this->hasMany(PerspectiveEmpathy::class);
    }

    /**
     * Users this user is following.
     *
     * Self-referential many-to-many through the `follows` pivot.
     * Column order: `follower_id` is *this* user, `followed_id` is the target.
     */
    public function following(): BelongsToMany
    {
        return $this->belongsToMany(
            self::class,
            'follows',
            'follower_id',
            'followed_id',
        )->withTimestamps();
    }

    /**
     * Users following this user.
     *
     * Inverse of {@see self::following()}. Column order: `followed_id` is
     * *this* user, `follower_id` is the source — the flipped order is what
     * makes this the mirror of `following()` rather than an alias.
     */
    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(
            self::class,
            'follows',
            'followed_id',
            'follower_id',
        )->withTimestamps();
    }

    /**
     * Reactions other users have made on perspectives authored by this user.
     *
     * `hasManyThrough` lets us traverse `users → perspectives → reactions`
     * without having to `whereHas` from the reaction side:
     *
     *   $user->reactionsReceived()->where('type', 'empathy')->count()
     *
     * Local key `id` on `users`, first join key `user_id` on `perspectives`,
     * second join key `perspective_id` on `reactions`, final key `id` on
     * `perspectives`.
     */
    public function reactionsReceived(): HasManyThrough
    {
        return $this->hasManyThrough(
            Reaction::class,
            Perspective::class,
            'user_id',        // perspectives.user_id
            'perspective_id', // reactions.perspective_id
            'id',             // users.id
            'id',             // perspectives.id
        );
    }
}

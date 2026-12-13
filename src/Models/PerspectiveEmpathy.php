<?php

// app/Models/PerspectiveEmpathy.php

namespace Truvoicer\TfPerspectives\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * An "empathy" reaction — one user resonating with one perspective.
 *
 * Pivot-style record linking a {@see User} to a {@see Perspective}. A user is
 * expected to express empathy for a given perspective at most once — enforced
 * at the database level by a unique `(user_id, perspective_id)` constraint.
 *
 * Note: this model intentionally does **not** use {@see HasFactory}; there is
 * no dedicated factory for empathy rows (they're created implicitly by user
 * action). Add the trait + a `Database\Factories\...` class if you need one.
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
class PerspectiveEmpathy extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'perspective_id',
        'user_id',
    ];

    /**
     * The perspective that was empathised with.
     */
    public function perspective(): BelongsTo
    {
        return $this->belongsTo(Perspective::class);
    }

    /**
     * The user who expressed empathy.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

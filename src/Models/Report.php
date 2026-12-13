<?php

// packages/truvoicer/tf-perspectives/src/Models/Report.php

namespace Truvoicer\TfPerspectives\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A moderation report filed against a {@see Perspective}.
 *
 * Created by a user choosing one of {@see self::REASONS}; free-text context
 * is optional in `notes`. Reports move through a lifecycle tracked by
 * {@see self::$status} — the canonical values live in the host application's
 * moderation workflow (e.g. `pending` / `dismissed` / `actioned`).
 *
 * A user is expected to have at most one open report per perspective —
 * enforced by a unique `(perspective_id, user_id)` constraint scoped to
 * non-terminal statuses, or by an application-level check in the report
 * controller. See the migration before relying on either.
 *
 * @property int          $id
 * @property int          $perspective_id
 * @property int          $user_id
 * @property string       $reason
 * @property string|null  $notes
 * @property string       $status
 * @property Carbon|null  $created_at
 * @property Carbon|null  $updated_at
 *
 * @property-read Perspective $perspective
 * @property-read User        $user
 */
class Report extends Model
{
    use HasFactory;

    /**
     * The set of valid report reasons.
     *
     * @var list<string>
     */
    public const REASONS = ['spam', 'harassment', 'misinformation', 'off-topic', 'other'];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'perspective_id',
        'user_id',
        'reason',
        'notes',
        'status',
    ];

    /**
     * The perspective that was reported.
     */
    public function perspective(): BelongsTo
    {
        return $this->belongsTo(Perspective::class);
    }

    /**
     * The user who filed the report.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

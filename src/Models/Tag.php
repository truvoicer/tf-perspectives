<?php

// packages/truvoicer/tf-perspectives/src/Models/Tag.php

namespace Truvoicer\TfPerspectives\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

/**
 * A free-form tag attached to perspectives via the `perspective_tag` pivot.
 *
 * Tags are stored by their canonical `name` (lowercase, hyphenated — enforced
 * by the compose/edit form rather than by the model). Reuse of an existing
 * tag is preferred over creating a near-duplicate; the unique index on
 * `name` (if present) is the backstop.
 *
 * @property int          $id
 * @property string       $name
 * @property Carbon|null  $created_at
 * @property Carbon|null  $updated_at
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Perspective> $perspectives
 */
class Tag extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
    ];

    /**
     * Explicit table name — the package ships into host apps where the
     * conventional pluralised name might collide with an existing table.
     *
     * @var string
     */
    protected $table = 'tags';

    /**
     * Perspectives carrying this tag.
     */
    public function perspectives(): BelongsToMany
    {
        return $this->belongsToMany(Perspective::class, 'perspective_tag');
    }
}

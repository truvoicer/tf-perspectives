<?php

// packages/truvoicer/tf-perspectives/src/Models/PerspectiveCategory.php

namespace Truvoicer\TfPerspectives\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * A top-level category used to group perspectives.
 *
 * Categories are route-bound by {@see self::getRouteKeyName()} (`slug`), so
 * `Route::get('/categories/{category}')` will resolve a category by its slug
 * rather than its id. A slug is generated from the name on creation if one
 * isn't supplied explicitly.
 *
 * @property int          $id
 * @property string       $name
 * @property string       $slug
 * @property string|null  $description
 * @property string|null  $icon
 * @property string|null  $color
 * @property int          $sort_order
 * @property Carbon|null  $created_at
 * @property Carbon|null  $updated_at
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Perspective> $perspectives
 */
class PerspectiveCategory extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'color',
        'sort_order',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'sort_order' => 'integer',
    ];

    /**
     * Generate a slug from the name on creation when none is provided.
     *
     * Does not run on update — changing the name won't silently invalidate
     * existing URLs. Update the slug explicitly if that's what you want.
     */
    protected static function booted(): void
    {
        static::creating(function (PerspectiveCategory $category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    /**
     * Perspectives filed under this category.
     */
    public function perspectives(): HasMany
    {
        return $this->hasMany(Perspective::class);
    }

    /**
     * Bind the model to routes by `slug` instead of `id`.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

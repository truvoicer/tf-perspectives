<?php

namespace Truvoicer\TfPerspectives\Enums\Perspective;

use Truvoicer\TfDbReadCore\Traits\Enum\EnumUtilityTrait;
use Truvoicer\TfDbReadCore\Traits\Enum\SelectDataTrait;
use Truvoicer\TruFetcherCore\Contracts\Override;
use Truvoicer\TruFetcherCore\Http\Resources\Page\PageResource;
use Truvoicer\TruFetcherCore\Models\Page;

enum PerspectivePageTypePreset: string
{
    use SelectDataTrait, EnumUtilityTrait;

    case DEFAULT = 'default';

    public function label(): string
    {
        return match($this) {
            self::DEFAULT => 'Default',
        };
    }


    /**
     * @return array{key: string, label: string, fieldName: string}
     */
    public function config(): array
    {
        return match ($this) {
            self::DEFAULT => self::defaultConfig()
        };
    }


    /**
     * @return list<array{key: string, label: string, fieldName: string}>
     */
    public static function configs(): array
    {
        return array_map(
            static fn(self $case): array => $case->config(),
            self::cases(),
        );
    }


  /**
     * Returns all configs with a `page` key containing the matching PageResource
     * (or null if no page exists for that slug), fetched in a single query.
     *
     * @return list<array{key: string, label: string, fieldName: string, page: PageResource|null}>
     */
    public static function defaultConfig(): array
    {
        $slugToCase = PerspectivePageType::defaultSlugMap();

        // Single query fetching full Page models keyed by slug
        $pagesBySlug = Page::query()
            ->whereIn('slug', array_keys($slugToCase))
            ->get()
            ->keyBy('slug');

        // Invert mapping to look up Page model by enum case value
        $caseToPage = [];
        foreach ($slugToCase as $slug => $caseValue) {
            $caseToPage[$caseValue] = $pagesBySlug->get($slug);
        }

        $pageResourceClass = Override::resolveClass(PageResource::class);

        return array_map(
            static function ($case) use ($caseToPage, $pageResourceClass): array {
                $page = $caseToPage[$case->value] ?? null;

                return [
                    ...$case->availableConfigs(),
                    'page' => $page ? $pageResourceClass::make($page) : null,
                ];
            },
            PerspectivePageType::cases(),
        );
    }
}

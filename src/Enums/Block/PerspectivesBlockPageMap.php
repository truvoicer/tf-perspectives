<?php

namespace Truvoicer\TfPerspectives\Enums\Block;

use Truvoicer\TfDbReadCore\Traits\Enum\EnumUtilityTrait;
use Truvoicer\TfDbReadCore\Traits\Enum\SelectDataTrait;
use Truvoicer\TfPerspectives\Enums\Page\DefaultPage;
use Truvoicer\TruFetcherCore\Models\Page;

enum PerspectivesBlockPageMap: string
{
    use SelectDataTrait, EnumUtilityTrait;

    case FEED = 'feed';
    case CATEGORIES = 'categories';
    case CATEGORY_THREAD = 'category_thread';
    case THREAD = 'thread';
    case SEARCH = 'search';
    case SEARCH_RESULTS = 'search_results';
    case LOGIN = 'login';
    case REGISTER = 'register';
    case PROFILE = 'profile';
    case DASHBOARD = 'dashboard';
    case BOOKMARK_INDEX = 'bookmark_index';
    case LOGOUT = 'logout';

    /**
     * @return array{key: string, label: string, fieldName: string}
     */
    public function config(): array
    {
        return match ($this) {
            self::FEED => [
                'key' => $this->value,
                'label' => 'Feed Page',
                'fieldName' => 'feed_page',
            ],
            self::CATEGORIES => [
                'key' => $this->value,
                'label' => 'Categories Page',
                'fieldName' => 'categories_page',
            ],
            self::CATEGORY_THREAD => [
                'key' => $this->value,
                'label' => 'Category Thread Page',
                'fieldName' => 'category_thread_page',
            ],
            self::THREAD => [
                'key' => $this->value,
                'label' => 'Thread Page',
                'fieldName' => 'thread_page',
            ],
            self::SEARCH => [
                'key' => $this->value,
                'label' => 'Search Page',
                'fieldName' => 'search_page',
            ],
            self::SEARCH_RESULTS => [
                'key' => $this->value,
                'label' => 'Search Results Page',
                'fieldName' => 'search_results_page',
            ],
            self::LOGIN => [
                'key' => $this->value,
                'label' => 'Login Page',
                'fieldName' => 'login_page',
            ],
            self::REGISTER => [
                'key' => $this->value,
                'label' => 'Register Page',
                'fieldName' => 'register_page',
            ],
            self::PROFILE => [
                'key' => $this->value,
                'label' => 'Profile Page',
                'fieldName' => 'profile_page',
            ],
            self::DASHBOARD => [
                'key' => $this->value,
                'label' => 'Dashboard Page',
                'fieldName' => 'dashboard_page',
            ],
            self::BOOKMARK_INDEX => [
                'key' => $this->value,
                'label' => 'Bookmark Index Page',
                'fieldName' => 'bookmark_index_page',
            ],
            self::LOGOUT => [
                'key' => $this->value,
                'label' => 'Logout Page',
                'fieldName' => 'logout_page',
            ],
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
     * Maps page slugs (from DefaultPage) to their corresponding enum case value.
     *
     * @return array<string, string>
     */
    public static function defaultSlugMap(): array
    {
        return [
            DefaultPage::PERSPECTIVES_FEED->value => self::FEED->value,
            DefaultPage::PERSPECTIVES_CATEGORIES->value => self::CATEGORIES->value,
            DefaultPage::PERSPECTIVES_CATEGORY_THREAD->value => self::CATEGORY_THREAD->value,
            DefaultPage::PERSPECTIVES_THREAD->value => self::THREAD->value,
            DefaultPage::PERSPECTIVES_SEARCH->value => self::SEARCH->value,
            DefaultPage::PERSPECTIVES_SEARCH_RESULTS->value => self::SEARCH_RESULTS->value,
            DefaultPage::PERSPECTIVES_LOGIN->value => self::LOGIN->value,
            DefaultPage::PERSPECTIVES_REGISTER->value => self::REGISTER->value,
            DefaultPage::PERSPECTIVES_PROFILE->value => self::PROFILE->value,
            DefaultPage::PERSPECTIVES_DASHBOARD->value => self::DASHBOARD->value,
            DefaultPage::PERSPECTIVES_BOOKMARK_INDEX->value => self::BOOKMARK_INDEX->value,
            DefaultPage::PERSPECTIVES_LOGOUT->value => self::LOGOUT->value,
        ];
    }

    /**
     * Returns all configs with a `page` key containing the matching page ID
     * (or null if no page exists for that slug), fetched in a single query.
     *
     * @return list<array{key: string, label: string, fieldName: string, page: int|string|null}>
     */
    public static function defaultConfig(): array
    {
        $slugToCase = self::defaultSlugMap();

        // Single query fetching only id and slug for the mapped slugs
        $pageIdsBySlug = Page::query()
            ->whereIn('slug', array_keys($slugToCase))
            ->pluck('id', 'slug');

        // Invert mapping to look up page ID by enum case value
        $caseToPageId = [];
        foreach ($slugToCase as $slug => $caseValue) {
            $caseToPageId[$caseValue] = $pageIdsBySlug->get($slug);
        }

        return array_map(
            static fn(self $case): array => [
                ...$case->config(),
                'page' => $caseToPageId[$case->value] ?? null,
            ],
            self::cases(),
        );
    }
}

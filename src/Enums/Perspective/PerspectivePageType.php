<?php

namespace Truvoicer\TfPerspectives\Enums\Perspective;

use Truvoicer\TfDbReadCore\Traits\Enum\EnumUtilityTrait;
use Truvoicer\TfDbReadCore\Traits\Enum\SelectDataTrait;
use Truvoicer\TfPerspectives\Enums\Page\DefaultPage;
use Truvoicer\TruFetcherCore\Models\Page;

enum PerspectivePageType: string
{
    use EnumUtilityTrait, SelectDataTrait;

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
    case BOOKMARKS = 'bookmarks';
    case LOGOUT = 'logout';

    public function label(): string
    {
        return match ($this) {
            PerspectivePageType::FEED => 'Feed Page',
            PerspectivePageType::CATEGORIES => 'Categories Page',
            PerspectivePageType::CATEGORY_THREAD => 'Category Thread Page',
            PerspectivePageType::THREAD => 'Thread Page',
            PerspectivePageType::SEARCH => 'Search Page',
            PerspectivePageType::SEARCH_RESULTS => 'Search Results Page',
            PerspectivePageType::LOGIN => 'Login Page',
            PerspectivePageType::REGISTER => 'Register Page',
            PerspectivePageType::PROFILE => 'Profile Page',
            PerspectivePageType::DASHBOARD => 'Dashboard Page',
            PerspectivePageType::BOOKMARKS => 'Bookmarks Page',
            PerspectivePageType::LOGOUT => 'Logout Page',
        };
    }

    public function fieldName(): string
    {
        return match ($this) {
            PerspectivePageType::FEED => 'feed_page',
            PerspectivePageType::CATEGORIES => 'categories_page',
            PerspectivePageType::CATEGORY_THREAD => 'category_thread_page',
            PerspectivePageType::THREAD => 'thread_page',
            PerspectivePageType::SEARCH => 'search_page',
            PerspectivePageType::SEARCH_RESULTS => 'search_results_page',
            PerspectivePageType::LOGIN => 'login_page',
            PerspectivePageType::REGISTER => 'register_page',
            PerspectivePageType::PROFILE => 'profile_page',
            PerspectivePageType::DASHBOARD => 'dashboard_page',
            PerspectivePageType::BOOKMARKS => 'bookmarks_page',
            PerspectivePageType::LOGOUT => 'logout_page',
        };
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
            DefaultPage::PERSPECTIVES_BOOKMARKS->value => self::BOOKMARKS->value,
            DefaultPage::PERSPECTIVES_LOGOUT->value => self::LOGOUT->value,
        ];
    }

    public function permalinkKey(): string
    {

        return match ($this) {
            PerspectivePageType::FEED => 'feedPagePermalink',
            PerspectivePageType::CATEGORIES => 'categoriesPagePermalink',
            PerspectivePageType::CATEGORY_THREAD => 'categoryThreadPagePermalink',
            PerspectivePageType::THREAD => 'threadPagePermalink',
            PerspectivePageType::SEARCH => 'searchPagePermalink',
            PerspectivePageType::SEARCH_RESULTS => 'searchResultsPagePermalink',
            PerspectivePageType::LOGIN => 'loginPagePermalink',
            PerspectivePageType::REGISTER => 'registerPagePermalink',
            PerspectivePageType::PROFILE => 'profilePagePermalink',
            PerspectivePageType::DASHBOARD => 'dashboardPagePermalink',
            PerspectivePageType::BOOKMARKS => 'bookmarksPagePermalink',
            PerspectivePageType::LOGOUT => 'logoutPagePermalink',
        };
    }

    /**
     * @return array{key: string, label: string, fieldName: string}
     */
    public function availableConfigs(): array
    {
        return match ($this) {
            PerspectivePageType::FEED => [
                'key' => $this->value,
                'label' => 'Feed Page',
                'fieldName' => $this->fieldName(),
            ],
            PerspectivePageType::CATEGORIES => [
                'key' => $this->value,
                'label' => 'Categories Page',
                'fieldName' => $this->fieldName(),
            ],
            PerspectivePageType::CATEGORY_THREAD => [
                'key' => $this->value,
                'label' => 'Category Thread Page',
                'fieldName' => $this->fieldName(),
            ],
            PerspectivePageType::THREAD => [
                'key' => $this->value,
                'label' => 'Thread Page',
                'fieldName' => $this->fieldName(),
            ],
            PerspectivePageType::SEARCH => [
                'key' => $this->value,
                'label' => 'Search Page',
                'fieldName' => $this->fieldName(),
            ],
            PerspectivePageType::SEARCH_RESULTS => [
                'key' => $this->value,
                'label' => 'Search Results Page',
                'fieldName' => $this->fieldName(),
            ],
            PerspectivePageType::LOGIN => [
                'key' => $this->value,
                'label' => 'Login Page',
                'fieldName' => $this->fieldName(),
            ],
            PerspectivePageType::REGISTER => [
                'key' => $this->value,
                'label' => 'Register Page',
                'fieldName' => $this->fieldName(),
            ],
            PerspectivePageType::PROFILE => [
                'key' => $this->value,
                'label' => 'Profile Page',
                'fieldName' => $this->fieldName(),
            ],
            PerspectivePageType::DASHBOARD => [
                'key' => $this->value,
                'label' => 'Dashboard Page',
                'fieldName' => $this->fieldName(),
            ],
            PerspectivePageType::BOOKMARKS => [
                'key' => $this->value,
                'label' => 'Bookmark Index Page',
                'fieldName' => $this->fieldName(),
            ],
            PerspectivePageType::LOGOUT => [
                'key' => $this->value,
                'label' => 'Logout Page',
                'fieldName' => $this->fieldName(),
            ],
        };
    }

    public static function getByFieldName(string $fieldName): ?PerspectivePageType
    {
        foreach (self::cases() as $case) {
            if ($case->fieldName() === $fieldName) {
                return $case;
            }
        }

        return null;
    }

    public static function allAvailableConfigs(): array
    {
        return array_map(fn ($type) => $type->availableConfigs(), self::cases());
    }

    public static function fieldNames(): array
    {
        return array_map(fn ($type) => $type->fieldName(), self::cases());
    }
}

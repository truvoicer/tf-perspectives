<?php

namespace Truvoicer\TfPerspectives\Enums\Page;

use Truvoicer\TfPerspectives\Enums\Block\Block;
use Truvoicer\TruFetcherCore\Enums\Auth\Role\Role;
use Truvoicer\TruFetcherCore\Enums\Page\PageLayout;

enum DefaultPage: string
{
    case PERSPECTIVES_FEED = 'perspectives-feed';
    case PERSPECTIVES_CATEGORIES = 'perspectives-categories';
    case PERSPECTIVES_CATEGORY_THREAD = 'perspectives-category-thread';
    case PERSPECTIVES_THREAD = 'perspectives-thread';
    case PERSPECTIVES_SEARCH = 'perspectives-search';
    case PERSPECTIVES_SEARCH_RESULTS = 'perspectives-search-results';
    case PERSPECTIVES_LOGIN = 'perspectives-login';
    case PERSPECTIVES_REGISTER = 'perspectives-register';
    case PERSPECTIVES_PROFILE = 'perspectives-profile';
    case PERSPECTIVES_DASHBOARD = 'perspectives-dashboard';
    case PERSPECTIVES_BOOKMARKS = 'perspectives-bookmarks';
    case PERSPECTIVES_LOGOUT = 'perspectives-logout';

    public function title(): string
    {
        return match ($this) {
            self::PERSPECTIVES_FEED => 'Perspectives Feed Page',
            self::PERSPECTIVES_CATEGORIES => 'Perspectives Categories Page',
            self::PERSPECTIVES_CATEGORY_THREAD => 'Perspectives Category Thread Page',
            self::PERSPECTIVES_THREAD => 'Perspectives Thread Page',
            self::PERSPECTIVES_SEARCH => 'Perspectives Search Page',
            self::PERSPECTIVES_SEARCH_RESULTS => 'Perspectives Search Results Page',
            self::PERSPECTIVES_LOGIN => 'Perspectives Login Page',
            self::PERSPECTIVES_REGISTER => 'Perspectives Register Page',
            self::PERSPECTIVES_PROFILE => 'Perspectives Profile Page',
            self::PERSPECTIVES_DASHBOARD => 'Perspectives Dashboard Page',
            self::PERSPECTIVES_BOOKMARKS => 'Perspectives Bookmarks Page',
            self::PERSPECTIVES_LOGOUT => 'Perspectives Logout Page',
        };
    }

    public function description(): ?string
    {
        return match ($this) {
            self::PERSPECTIVES_FEED => 'The perspectives feed page.',
            self::PERSPECTIVES_CATEGORIES => 'Browse all perspective categories.',
            self::PERSPECTIVES_CATEGORY_THREAD => 'View perspective threads within a category.',
            self::PERSPECTIVES_THREAD => 'View a single perspective thread.',
            self::PERSPECTIVES_SEARCH => 'Search perspectives.',
            self::PERSPECTIVES_SEARCH_RESULTS => 'View perspective search results.',
            self::PERSPECTIVES_LOGIN => 'The perspectives login page.',
            self::PERSPECTIVES_REGISTER => 'The perspectives registration page.',
            self::PERSPECTIVES_PROFILE => 'View a user profile in perspectives.',
            self::PERSPECTIVES_DASHBOARD => 'The user perspectives dashboard.',
            self::PERSPECTIVES_BOOKMARKS => 'View bookmarked perspectives.',
            self::PERSPECTIVES_LOGOUT => 'The perspectives logout page.',
        };
    }

    public function permalink(): ?string
    {
        return match ($this) {
            self::PERSPECTIVES_FEED => '/app/perspectives',
            self::PERSPECTIVES_CATEGORIES => '/app/perspectives/categories',
            self::PERSPECTIVES_CATEGORY_THREAD => '/app/perspectives/categories/thread',
            self::PERSPECTIVES_THREAD => '/app/perspectives/thread',
            self::PERSPECTIVES_SEARCH => '/app/perspectives/search',
            self::PERSPECTIVES_SEARCH_RESULTS => '/app/perspectives/search/results',
            self::PERSPECTIVES_LOGIN => '/app/perspectives/login',
            self::PERSPECTIVES_REGISTER => '/app/perspectives/register',
            self::PERSPECTIVES_PROFILE => '/app/perspectives/profile',
            self::PERSPECTIVES_DASHBOARD => '/app/perspectives/dashboard',
            self::PERSPECTIVES_BOOKMARKS => '/app/perspectives/bookmarks',
            self::PERSPECTIVES_LOGOUT => '/app/perspectives/logout',
        };
    }

    public function roles(): array
    {
        return match ($this) {
            self::PERSPECTIVES_FEED,
            self::PERSPECTIVES_CATEGORIES,
            self::PERSPECTIVES_CATEGORY_THREAD,
            self::PERSPECTIVES_THREAD,
            self::PERSPECTIVES_SEARCH,
            self::PERSPECTIVES_SEARCH_RESULTS,
            self::PERSPECTIVES_LOGIN,
            self::PERSPECTIVES_REGISTER => [
                Role::GUEST,
                Role::USER,
                Role::ADMIN,
            ],
            self::PERSPECTIVES_PROFILE,
            self::PERSPECTIVES_DASHBOARD,
            self::PERSPECTIVES_BOOKMARKS,
            self::PERSPECTIVES_LOGOUT => [
                Role::USER,
                Role::ADMIN,
            ],
        };
    }

    public function layout(): PageLayout
    {
        return match ($this) {
            self::PERSPECTIVES_FEED,
            self::PERSPECTIVES_CATEGORIES,
            self::PERSPECTIVES_CATEGORY_THREAD,
            self::PERSPECTIVES_THREAD,
            self::PERSPECTIVES_SEARCH,
            self::PERSPECTIVES_SEARCH_RESULTS,
            self::PERSPECTIVES_LOGIN,
            self::PERSPECTIVES_REGISTER => PageLayout::DEFAULT_LAYOUT,

            self::PERSPECTIVES_PROFILE,
            self::PERSPECTIVES_DASHBOARD,
            self::PERSPECTIVES_BOOKMARKS,
            self::PERSPECTIVES_LOGOUT => PageLayout::ACCOUNT_LAYOUT,
        };
    }

    public function routeDefinition(): ?string
    {
        return match ($this) {
            self::PERSPECTIVES_CATEGORY_THREAD => '/app/perspectives/category/{perspective_categories:slug}',
            self::PERSPECTIVES_THREAD => '/app/perspective/{perspectives:id}',
            default => null
        };
    }


    public function rows(): array
    {
        return match ($this) {
            self::PERSPECTIVES_FEED => [
                [
                    'class_name' => 'row',
                    'columns' => [
                        [
                            'class_name' => 'col-12',
                            'blocks' => [
                                [
                                    'label' => Block::PERSPECTIVES_STATS->label(),
                                    'name' => Block::PERSPECTIVES_STATS->value,
                                    'value' => Block::PERSPECTIVES_STATS->value,
                                    'data' => [
                                        ...Block::PERSPECTIVES_STATS->schema(),
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                [
                    'class_name' => 'row',
                    'columns' => [
                        [
                            'class_name' => 'col-12 col-lg-9',
                            'blocks' => [
                                [
                                    'label' => Block::PERSPECTIVES_FEED->label(),
                                    'name' => Block::PERSPECTIVES_FEED->value,
                                    'value' => Block::PERSPECTIVES_FEED->value,
                                    'data' => [
                                        ...Block::PERSPECTIVES_FEED->schema(),
                                    ],
                                ],
                            ],
                        ],
                        [
                            'class_name' => 'col-12 col-lg-3',
                            'blocks' => [
                                [
                                    'label' => Block::PERSPECTIVES_FEATURED->label(),
                                    'name' => Block::PERSPECTIVES_FEATURED->value,
                                    'value' => Block::PERSPECTIVES_FEATURED->value,
                                    'data' => [
                                        ...Block::PERSPECTIVES_FEATURED->schema(),
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            self::PERSPECTIVES_CATEGORIES => [
                [
                    'class_name' => 'row',
                    'columns' => [
                        [
                            'class_name' => 'col-12',
                            'blocks' => [
                                [
                                    'label' => Block::PERSPECTIVES_CATEGORY->label(),
                                    'name' => Block::PERSPECTIVES_CATEGORY->value,
                                    'value' => Block::PERSPECTIVES_CATEGORY->value,
                                    'data' => [
                                        ...Block::PERSPECTIVES_CATEGORY->schema(),
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            self::PERSPECTIVES_CATEGORY_THREAD => [
                [
                    'class_name' => 'row',
                    'columns' => [
                        [
                            'class_name' => 'col-12',
                            'blocks' => [
                                [
                                    'label' => Block::PERSPECTIVES_CATEGORY_THREAD->label(),
                                    'name' => Block::PERSPECTIVES_CATEGORY_THREAD->value,
                                    'value' => Block::PERSPECTIVES_CATEGORY_THREAD->value,
                                    'data' => [
                                        ...Block::PERSPECTIVES_CATEGORY_THREAD->schema(),
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            self::PERSPECTIVES_THREAD => [
                [
                    'class_name' => 'row',
                    'columns' => [
                        [
                            'class_name' => 'col-12',
                            'blocks' => [
                                [
                                    'label' => Block::PERSPECTIVES_THREAD->label(),
                                    'name' => Block::PERSPECTIVES_THREAD->value,
                                    'value' => Block::PERSPECTIVES_THREAD->value,
                                    'data' => [
                                        ...Block::PERSPECTIVES_THREAD->schema(),
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            self::PERSPECTIVES_SEARCH => [
                [
                    'class_name' => 'row',
                    'columns' => [
                        [
                            'class_name' => 'col-12',
                            'blocks' => [
                                [
                                    'label' => Block::PERSPECTIVES_SEARCH->label(),
                                    'name' => Block::PERSPECTIVES_SEARCH->value,
                                    'value' => Block::PERSPECTIVES_SEARCH->value,
                                    'data' => [
                                        ...Block::PERSPECTIVES_SEARCH->schema(),
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            self::PERSPECTIVES_SEARCH_RESULTS => [
                [
                    'class_name' => 'row',
                    'columns' => [
                        [
                            'class_name' => 'col-12',
                            'blocks' => [
                                [
                                    'label' => Block::PERSPECTIVES_SEARCH_RESULTS->label(),
                                    'name' => Block::PERSPECTIVES_SEARCH_RESULTS->value,
                                    'value' => Block::PERSPECTIVES_SEARCH_RESULTS->value,
                                    'data' => [
                                        ...Block::PERSPECTIVES_SEARCH_RESULTS->schema(),
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            default => [],
        };
    }
}

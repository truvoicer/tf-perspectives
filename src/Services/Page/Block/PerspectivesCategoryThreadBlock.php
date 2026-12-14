<?php

namespace Truvoicer\TfPerspectives\Services\Page\Block;

use Inertia\Inertia;
use Truvoicer\TfPerspectives\Models\User;
use Truvoicer\TfPerspectives\Services\PerspectiveService;
use Truvoicer\TruFetcherCore\Models\Page;
use Truvoicer\TruFetcherCore\Models\PageColumnBlock;

class PerspectivesCategoryThreadBlock extends PerspectivesBlock
{
    public function __construct(
        protected PerspectiveService $perspectiveService
    ) {}

    public function inertiaDependencies(
        PageColumnBlock $block,
        Page $page,
    ): array {
        $data = $block->getData();
        $categoryRoute = $this->findRouteByParameter(
            'perspective_categories',
            $this->fillRouteParameterModels(['perspective_categories'])
        );
        $category = ! empty($categoryRoute['model']) ? $categoryRoute['model'] : null;
        /** @var User|null $user */
        $user = $this->getUser();

        return [
            'user' => Inertia::optional(
                function () use ($user) {

                    return $user ? $this->userResource::make($user) : null;
                }
            ),
            'category' => $this->perspectiveService->transformPerspectiveCategory($category),
            'perspectives' => $this->perspectiveService->categoryPerspectives($category, $user),
            ...$this->buildPermalinks($data),
        ];
    }

    public function responseData(
        PageColumnBlock $block,
        Page $page,
    ): array {
        /** @var User|null $user */
        $user = $this->getUser();
        $data = $block->getData();
        $category = $this->getPerspectiveCategory();

        return [
            'user' => $user ? $this->userResource::make($user) : null,
            'category' => $this->perspectiveService->transformPerspectiveCategory($category),
            'perspectives' => $this->perspectiveService->categoryPerspectives($category, $user),
            ...$this->buildPermalinks($data),
        ];
    }

    public function formRequestRules(
        PageColumnBlock $block,
    ): array {
        return [];
    }

    public function parseData(
        PageColumnBlock $block,
    ): array {
        $data = parent::parseData($block);
        $pageTypes = [
            'thread_page',
            'feed_page',
            'categories_page',
            'category_thread_page',
            'search_page',
            'search_results_page',
        ];

        return $this->parsePageTypes($data, $pageTypes);
    }
}

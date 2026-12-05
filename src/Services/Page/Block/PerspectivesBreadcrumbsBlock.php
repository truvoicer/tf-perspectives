<?php

namespace Truvoicer\TfPerspectives\Services\Page\Block;

use Inertia\Inertia;
use Truvoicer\TfPerspectives\Models\Perspective;
use Truvoicer\TfPerspectives\Models\PerspectiveCategory;
use Truvoicer\TfPerspectives\Services\PerspectiveService;
use Truvoicer\TruFetcherCore\Contracts\Override;
use Truvoicer\TruFetcherCore\Helpers\Model\ModelHelpers;
use Truvoicer\TruFetcherCore\Models\Page;
use Truvoicer\TruFetcherCore\Models\PageColumnBlock;

class PerspectivesBreadcrumbsBlock extends PerspectivesBlock
{
    public function __construct(
        protected PerspectiveService $perspectiveService
    ) {}



    private function replacePlaceholders(string $label, array $placeholders): ?string
    {
        if ($label === '' || empty($placeholders)) {
            return $label;
        }

        // Match {table:column} — table is snake_case, column is a normal identifier.
        // Laravel optional params like {users:email?} are also tolerated.
        return preg_replace_callback(
            '/\{([a-zA-Z0-9_]+):([a-zA-Z0-9_]+)\??\}/',
            function (array $matches) use ($placeholders) {
                [, $table, $breadcrumbParamColumn] = $matches;
                $parametersColumn = null;
                if (!isset($placeholders['column']) || $placeholders['column'] !== $breadcrumbParamColumn) {
                    $parametersColumn = $placeholders['column'];
                }

                $value = null;
                if (!empty($placeholders['value']) && $placeholders['model_name'] === $table) {
                    $value = $placeholders['value'];
                }

                // Empty value (null / '') — leave the placeholder so the caller can see it.
                if ($value === null || $value === '') {
                    return $matches[0];
                }

                if (!empty($placeholders['model']) && is_object($placeholders['model'])) {
                    $record = $placeholders['model'];
                } else {

                    // Resolve the model class for the table.
                    $modelClass = ModelHelpers::resolveModelForTable($table);

                    if ($modelClass === null) {
                        return $matches[0];
                    }

                    // Guard against invalid column names making it into the query.
                    if (!preg_match('/^[a-zA-Z0-9_]+$/', $breadcrumbParamColumn)) {
                        return $matches[0];
                    }

                    try {
                        $record = $modelClass::query()
                            ->where($parametersColumn, $value)
                            ->first();
                    } catch (\Throwable $e) {
                        report($e);
                        return $matches[0];
                    }
                }
                if ($record === null) {
                    return $matches[0];
                }

                $replacement = $record->getAttribute($breadcrumbParamColumn);

                // Preserve anything that isn't easily stringifiable.
                if ($replacement === null || is_array($replacement) || is_object($replacement)) {
                    return $matches[0];
                }

                return (string) $replacement;
            },
            $label,
        );
    }
    private function parseItems(array $data): array
    {
        if (empty($data['items']) || !is_array($data['items'])) {
            return [];
        }

        // Collect all page IDs in one pass
        $pageIds = collect($data['items'])
            ->pluck('page_id')
            ->filter()
            ->map(fn($id) => (int) $id)
            ->unique()
            ->values();

        // Fetch all pages in a single query, keyed by id
        $pages = $pageIds->isEmpty()
            ? collect()
            : Page::whereIn('id', $pageIds)->get()->keyBy('id');

        $parameters = $this->findRouteByParameter('perspective_categories');

        return array_map(
            function ($item) use ($parameters, $pages) {
                $href = !empty($item['page_id'])
                    ? $pages->get((int) $item['page_id'])?->getPermalink()
                    : $item['href'] ?? '';
                if ($item['label'] === 'Feed' || $item['label'] === 'Categories') {
                    return [
                        'label' => (!empty($item['label'])) ? $item['label'] : '',
                        'href'  => $href ? $href : null,
                        'icon'  => $item['icon'] ?? null,
                    ];
                }
                return [
                    'label' => (!empty($item['label'])) ? $this->replacePlaceholders($item['label'], $parameters) : '',
                    'href'  => $this->replacePlaceholders($href ?? '', $parameters) ?? null,
                    'icon'  => $item['icon'] ?? null,
                ];
            },
            $data['items']
        );
    }

    public function inertiaDependencies(
        PageColumnBlock $block,
        Page $page,
    ): array {
        $data = $block->getData();

        return [
            'user' => Inertia::optional(
                function () {
                    $user = $this->getUser();

                    return $user ? $this->userResource::make($user) : null;
                }
            ),
            'items' => $this->parseItems($data),

            ...$this->buildPermalinks($data),
        ];
    }

    public function responseData(
        PageColumnBlock $block,
        Page $page,
    ): array {
        $user = $this->getUser();
        $data = $block->getData();

        return [
            'user'  => $user ? $this->userResource::make($user) : null,
            'items' => $this->parseItems($data),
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

<?php

namespace Truvoicer\TfPerspectives\Services\Page\Block;

use Truvoicer\TruFetcherCore\Contracts\Override;
use Truvoicer\TruFetcherCore\Models\Page;
use Truvoicer\TruFetcherCore\Services\Page\Block\PageBlock;
use Truvoicer\TfPerspectives\Models\PerspectiveCategory;

class PerspectivesBlock extends PageBlock
{

    private function resolveModelForTable(string $table): ?string
    {
        // perspective_categories -> PerspectiveCategory -> App\Models\PerspectiveCategory
        $studly = str_replace(' ', '', ucwords(str_replace('_', ' ', \Illuminate\Support\Str::singular($table))));

        foreach (
            [
                "App\\Models\\{$studly}",
                "Truvoicer\\TfPerspectives\\Models\\{$studly}",
                "Truvoicer\\TruFetcherCore\\Models\\{$studly}",
            ] as $candidate
        ) {
            if (class_exists($candidate) && is_subclass_of($candidate, \Illuminate\Database\Eloquent\Model::class)) {
                return $candidate;
            }
        }

        return null;
    }

    protected function fillRouteParameterModels(array $routeParameters = []): array
    {
        $validRoutes = array_filter($routeParameters, function ($routeName) {
            $route = $this->findRouteByParameter($routeName);
            return $route !== null && !empty($route['value']) && isset($route['column']);
        });
        return array_map(function ($routeName) {
            // Resolve the model class for the table.
            $modelClass = $this->resolveModelForTable($routeName);
            $route = $this->findRouteByParameter($routeName);
            $column = $route['column'];
            $value = $route['value'];

            $route['model'] = $modelClass::query()
                ->where($column, $value)
                ->first();
            return $route;
        }, $validRoutes);
    }
    protected function getPerspectiveCategory(?array $routeParameters = []): ?PerspectiveCategory
    {
        $route = $this->findRouteByParameter('perspective_categories');
        if (empty($route)) {
            return null;
        }

        return Override::resolveClass(PerspectiveCategory::class)::where('slug', trim($route['value']))->first();
    }

    protected function buildPermalinks(?array $data = [], ?array $pageTypes = [
        'thread_page',
        'feed_page',
        'categories_page',
        'category_thread_page',
        'search_page',
        'search_results_page',
    ]): array
    {
        if (empty($data)) {
            return [];
        }
        $links = [];
        $parsePageTypes = $this->parsePageTypes($data, $pageTypes, 'model');
        foreach ($pageTypes as $key => $type) {
            if (!empty($parsePageTypes[$type]) && is_object($parsePageTypes[$type]) && $parsePageTypes[$type]::class === Override::resolveClass(Page::class)) {
                switch ($type) {
                    case 'thread_page':
                        $links['threadPagePermalink'] = $parsePageTypes[$type]->getPermalink();
                        break;
                    case 'feed_page':
                        $links['feedPagePermalink'] = $parsePageTypes[$type]->getPermalink();
                        break;
                    case 'categories_page':
                        $links['categoriesPagePermalink'] = $parsePageTypes[$type]->getPermalink();
                        break;
                    case 'category_thread_page':
                        $links['categoryThreadPagePermalink'] = $parsePageTypes[$type]->getPermalink();
                        break;
                    case 'search_page':
                        $links['searchPagePermalink'] = $parsePageTypes[$type]->getPermalink();
                        break;
                    case 'search_results_page':
                        $links['searchResultsPagePermalink'] = $parsePageTypes[$type]->getPermalink();
                        break;
                }
            }
        }
        return $links;
    }
}

<?php

namespace Truvoicer\TfPerspectives\Services\Page\Block;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Truvoicer\TfPerspectives\Enums\Perspective\PerspectivePageType;
use Truvoicer\TfPerspectives\Models\PerspectiveCategory;
use Truvoicer\TruFetcherCore\Contracts\Override;
use Truvoicer\TruFetcherCore\Models\Page;
use Truvoicer\TruFetcherCore\Services\Page\Block\PageBlock;

class PerspectivesBlock extends PageBlock
{
    private function resolveModelForTable(string $table): ?string
    {
        $studly = str_replace(' ', '', ucwords(str_replace('_', ' ', Str::singular($table))));

        foreach (
            [
                "App\\Models\\{$studly}",
                "Truvoicer\\TfPerspectives\\Models\\{$studly}",
                "Truvoicer\\TruFetcherCore\\Models\\{$studly}",
            ] as $candidate
        ) {
            if (class_exists($candidate) && is_subclass_of($candidate, Model::class)) {
                return $candidate;
            }
        }

        return null;
    }

    protected function fillRouteParameterModels(array $routeParameters = []): array
    {
        $validRoutes = array_filter($routeParameters, function ($routeName) {
            $route = $this->findRouteByParameter($routeName);

            return $route !== null && ! empty($route['value']) && isset($route['column']);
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

    protected function buildPermalinks(?array $data = [], ?array $pageTypes = null): array
    {
        if (empty($data)) {
            return [];
        }
        $links = [];
        if (empty($pageTypes)) {
            $pageTypes = PerspectivePageType::fieldNames();
        }
        $parsePageTypes = $this->parsePageTypes($data, $pageTypes, 'model');

        foreach ($pageTypes as $type) {
            if (! empty($parsePageTypes[$type]) && is_object($parsePageTypes[$type]) && Override::resolveClass(Page::class) === $parsePageTypes[$type]::class) {
                $permalinkKey = PerspectivePageType::getByFieldName($type);
                if ($permalinkKey) {
                    $permalinkKey = $permalinkKey->permalinkKey();
                    $links[$permalinkKey] = $parsePageTypes[$type]->getPermalink();
                }
            }
        }

        return [
            'permalinks' => $links,
        ];
    }
}

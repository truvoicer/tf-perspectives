<?php

namespace Truvoicer\TfPerspectives\Services\Page\Block;

use Inertia\Inertia;
use Truvoicer\TfPerspectives\Enums\Perspective\PerspectivePageType;
use Truvoicer\TfPerspectives\Models\Perspective;
use Truvoicer\TfPerspectives\Services\PerspectiveService;
use Truvoicer\TruFetcherCore\Contracts\Override;
use Truvoicer\TruFetcherCore\Models\Page;
use Truvoicer\TruFetcherCore\Models\PageColumnBlock;

class PerspectivesThreadBlock extends PerspectivesBlock
{
    public function __construct(
        protected PerspectiveService $perspectiveService
    ) {}

    private function getPerspective(): ?Perspective
    {
        $perspectives = $this->findRouteByParameter('perspectives');

        if ($perspectives && ! empty($perspectives['model'])) {
            return $perspectives['model'];
        } elseif (! empty($perspectives['id'])) {
            return Override::resolveClass(Perspective::class)::find((int) $perspectives['id']);
        }

        return null;
    }

    public function inertiaDependencies(
        PageColumnBlock $block,
        Page $page,
    ): array {
        $parameters = $this->getParameters();
        $perspective = $this->getPerspective();
        $data = $block->getData();

        return [
            'rootId' => $perspective?->rootId(),
            'maxDepth' => Perspective::MAX_DEPTH,
            'perspectives' => $this->perspectiveService->getPerspectiveThread($perspective, $this->getUser()),
            'user' => Inertia::optional(
                function () {
                    $user = $this->getUser();

                    return $user ? $this->userResource::make($user) : null;
                }
            ),
            'perspective' => $perspective,
            ...$this->buildPermalinks($data),
        ];
    }

    public function responseData(
        PageColumnBlock $block,
        Page $page,
    ): array {
        $user = $this->getUser();
        $data = $block->getData();
        $parameters = $this->getParameters();
        $perspective = $this->getPerspective();

        return [
            'rootId' => $perspective?->rootId(),
            'maxDepth' => Perspective::MAX_DEPTH,
            'perspectives' => $this->perspectiveService->getPerspectiveThread($perspective, $this->getUser()),
            'user' => $user ? $this->userResource::make($user) : null,
            'perspective' => $perspective,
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

        return $this->parsePageTypes($data, PerspectivePageType::fieldNames());
    }
}

<?php

// packages/truvoicer/tf-perspectives/src/Http/Controllers/Page/PageColumnBlockPageTypePresetController.php

namespace Truvoicer\TfPerspectives\Http\Controllers\Page;

use Truvoicer\TfPerspectives\Enums\Perspective\PerspectivePageTypePreset;
use Truvoicer\TfPerspectives\Http\Controllers\Controller;
use Truvoicer\TruFetcherCore\Contracts\Override;

class PageBlockPageTypePresetController extends Controller
{
    public function __invoke(string $preset)
    {
        $pageTypeEnum = Override::resolveClass(PerspectivePageTypePreset::class)::tryFrom($preset);

        if (! method_exists($pageTypeEnum, 'config')) {
            throw new \RuntimeException('The config method does not exist on the page type enum.');
        }

        return response()->json($pageTypeEnum->config());
    }
}

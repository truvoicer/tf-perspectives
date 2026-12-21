<?php

// packages/truvoicer/tf-perspectives/src/Http/Controllers/Page/PageBlockPageTypeConfigController.php

namespace Truvoicer\TfPerspectives\Http\Controllers\Page;

use Truvoicer\TfPerspectives\Enums\Perspective\PerspectivePageType;
use Truvoicer\TfPerspectives\Http\Controllers\Controller;
use Truvoicer\TruFetcherCore\Contracts\Override;

class PageBlockPageTypeConfigController extends Controller
{
    public function __invoke()
    {
        $pageTypeEnum = Override::resolveClass(PerspectivePageType::class);

        return response()->json($pageTypeEnum::allAvailableConfigs());
    }
}

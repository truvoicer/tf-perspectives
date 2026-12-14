<?php

// packages/truvoicer/tf-perspectives/src/Http/Controllers/SearchController.php

namespace Truvoicer\TfPerspectives\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Truvoicer\TfPerspectives\Http\Requests\SearchIndexRequest;
use Truvoicer\TfPerspectives\Models\User;
use Truvoicer\TfPerspectives\Services\PerspectiveService;
use Truvoicer\TruFetcherCore\Traits\Request\ValidatesFormRequests;

class SearchController extends Controller
{
    use ValidatesFormRequests;

    public function __construct(
        protected PerspectiveService $perspectiveService
    ) {}

    public function index(Request $request): Response
    {
        /** @var User|null $user */
        $user = $request->user();
        $request = $this->validateWithFormRequest($request, SearchIndexRequest::class, true);
        $q = trim((string) $request->validated('q', ''));
        $tag = trim((string) $request->validated('tag', ''));
        $mood = (string) $request->validated('mood', '');
        $category = (string) $request->validated('category', '');
        $sort = (string) $request->validated('sort', 'recent');

        return Inertia::render(config('tf-perspectives.auth_views.search'), [
            'perspectives' => $this->perspectiveService->search($user, [
                'q' => $q,
                'tag' => $tag,
                'mood' => $mood,
                'category' => $category,
                'sort' => $sort,
            ]),
            'popularTags' => $this->perspectiveService->popularTags(),
            'filters' => [
                'q' => $q,
                'tag' => $tag,
                'mood' => $mood,
                'category' => $category,
                'sort' => $sort,
            ],
        ]);
    }
}

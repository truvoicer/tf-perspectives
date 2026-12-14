<?php

// packages/truvoicer/tf-perspectives/src/Http/Controllers/PerspectiveCategoryController.php

namespace Truvoicer\TfPerspectives\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Truvoicer\TfPerspectives\Models\PerspectiveCategory;
use Truvoicer\TfPerspectives\Models\User;
use Truvoicer\TfPerspectives\Services\PerspectiveService;

class PerspectiveCategoryController extends Controller
{
    public function __construct(
        protected PerspectiveService $perspectiveService
    ) {}

    public function index(): Response
    {
        return Inertia::render(config('tf-perspectives.auth_views.categories.index'));
    }

    public function show(string $slug): Response
    {
        /** @var User|null $user */
        $user = request()->user();
        $category = PerspectiveCategory::where('slug', $slug)->firstOrFail();

        return Inertia::render(config('tf-perspectives.auth_views.categories.show'), [
            'category' => $this->perspectiveService->transformPerspectiveCategory($category),
            'perspectives' => $this->perspectiveService->categoryPerspectives($category, $user),
        ]);
    }
}

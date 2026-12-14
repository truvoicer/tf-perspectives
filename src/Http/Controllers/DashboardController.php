<?php

// packages/truvoicer/tf-perspectives/src/Http/Controllers/DashboardController.php

namespace Truvoicer\TfPerspectives\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Truvoicer\TfPerspectives\Http\Controllers\Concerns\TransformsPerspectives;
use Truvoicer\TfPerspectives\Models\Perspective;
use Truvoicer\TfPerspectives\Models\PerspectiveView;
use Truvoicer\TfPerspectives\Models\User;

class DashboardController extends Controller
{
    use TransformsPerspectives;

    public function index(Request $request): Response
    {
        /** @var User|null $me */
        $me = $request->user();

        $perspectiveIds = Perspective::where('user_id', $me->id)->pluck('id');

        $reactionsReceived = DB::table('reactions')
            ->whereIn('perspective_id', $perspectiveIds)
            ->count();

        $bookmarks = DB::table('bookmarks')
            ->where('user_id', $me->id)
            ->count();

        $viewsWeek = PerspectiveView::query()
            ->whereIn('perspective_id', $perspectiveIds)
            ->where('created_at', '>=', now()->subWeek())
            ->count();

        if (class_exists(PerspectiveView::class)) {
            $viewsWeek = PerspectiveView::query()
                ->whereIn('perspective_id', $perspectiveIds)
                ->where('created_at', '>=', now()->subWeek())
                ->count();
        }

        $topPerspective = Perspective::where('user_id', $me->id)
            ->withCount('reactions')
            ->orderByDesc('reactions_count')
            ->first();

        $topHydrated = null;
        if ($topPerspective) {
            $q = Perspective::query()->where('id', $topPerspective->id);
            $this->withCardRelations($q, $me->id);
            $top = $q->first();
            $topHydrated = $top ? $this->transform($top, $me->id) : null;
        }

        $recentActivity = $me->notifications()
            ->latest()
            ->limit(15)
            ->get()
            ->map(function ($n) {
                $createdAt = data_get($n, 'created_at');

                return [
                    'id' => data_get($n, 'id'),
                    'type' => data_get($n, 'data.kind') ?? 'notification',
                    'message' => data_get($n, 'data.message') ?? 'New activity',
                    'created_at' => $createdAt
                        ? Carbon::parse($createdAt)->toIso8601String()
                        : null,
                    'perspective_id' => data_get($n, 'data.perspective_id') ?? 0,
                ];
            })
            ->all();

        return Inertia::render(config('tf-perspectives.auth_views.dashboard'), [
            'stats' => [
                'perspectives' => Perspective::where('user_id', $me->id)->whereNull('parent_id')->count(),
                'branches' => Perspective::where('user_id', $me->id)->whereNotNull('parent_id')->count(),
                'reactions_received' => $reactionsReceived,
                'bookmarks' => $bookmarks,
                'views_week' => $viewsWeek,
                'top_perspective' => $topHydrated,
            ],
            'recent_activity' => $recentActivity,
        ]);
    }
}

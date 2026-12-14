<?php

// packages/truvoicer/tf-perspectives/src/Http/Controllers/NotificationController.php

namespace Truvoicer\TfPerspectives\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Truvoicer\TfPerspectives\Models\User;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        /** @var User|null $user */
        $user = $request->user();

        $paginator = $user->notifications()
            ->latest()
            ->paginate(20)
            ->through(function ($n) {
                $createdAt = data_get($n, 'created_at');
                $readAt = data_get($n, 'read_at');
                $data = (array) data_get($n, 'data', []);

                return [
                    'id' => data_get($n, 'id'),
                    'type' => $data['kind'] ?? 'notification',
                    'actor' => $data['actor'] ?? null,
                    'message' => $data['message'] ?? 'New activity',
                    'perspective_id' => $data['perspective_id'] ?? 0,
                    'created_at' => $createdAt ? Carbon::parse($createdAt)->toIso8601String() : null,
                    'read_at' => $readAt ? Carbon::parse($readAt)->toIso8601String() : null,
                ];
            });

        return Inertia::render(config('tf-perspectives.auth_views.notifications'), [
            'notifications' => $paginator,
        ]);
    }

    public function readAll(Request $request)
    {
        /** @var User|null $user */
        $user = $request->user();
        $user->unreadNotifications->markAsRead();

        return redirect()->back();
    }

    public function read(Request $request, string $id)
    {
        /** @var User|null $user */
        $user = $request->user();

        $user->notifications()
            ->where('id', $id)
            ->first()
            ?->markAsRead();

        return redirect()->back();
    }
}

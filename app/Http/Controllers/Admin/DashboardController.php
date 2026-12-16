<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CampusEvent;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('admin.dashboard', [
            'stats' => [
                'news' => Post::news()->count(),
                'announcements' => Post::announcements()->count(),
                'activeEvents' => CampusEvent::active()->count(),
                'users' => $user->isAdmin() ? User::count() : null,
            ],
            'recentEvents' => CampusEvent::query()
                ->active()
                ->orderedByStartDate()
                ->take(3)
                ->get(),
        ]);
    }
}

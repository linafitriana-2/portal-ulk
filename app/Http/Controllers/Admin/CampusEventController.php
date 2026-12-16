<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CampusEvent;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CampusEventController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', CampusEvent::class);

        return view('admin.campus-events.index', [
            'events' => CampusEvent::query()->orderedByStartDate()->paginate(15),
        ]);
    }
}

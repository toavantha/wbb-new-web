<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'tab' => ['sometimes', 'in:current,past'],
        ]);
        $activeTab = $validated['tab'] ?? 'current';
        $eventsQuery = Event::query();

        if ($activeTab === 'past') {
            $eventsQuery->where('event_date', '<', today()->toDateString())
                ->orderByDesc('event_date')
                ->orderByDesc('id');
        } else {
            $eventsQuery->where('event_date', '>=', today()->toDateString())
                ->orderBy('event_date')
                ->orderBy('id');
        }

        $events = $eventsQuery->paginate(9)->withQueryString();

        return view('frontend.events', compact('activeTab', 'events'));
    }
}

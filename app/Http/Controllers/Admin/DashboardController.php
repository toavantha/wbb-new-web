<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\ContactMessage;
use App\Models\NewsItem;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show administrative management dashboard.
     */
    public function index(Request $request): View
    {
        $counts = [
            'news' => NewsItem::count(),
            'publications' => Publication::whereIn('category', array_keys(Publication::CATEGORIES))->count(),
            'downloads' => Publication::whereIn('category', ['Application Form', 'Handbook', 'Guideline'])->count(),
            'careers' => Career::where('is_active', true)->count(),
        ];

        $recentNews = NewsItem::orderBy('published_date', 'desc')->take(5)->get();
        $recentPublications = Publication::query()
            ->whereIn('category', array_keys(Publication::CATEGORIES))
            ->orderBy('published_date', 'desc')
            ->take(5)
            ->get();
        $recentMessages = collect();

        if ($request->user()?->can('view-citizen-inquiries') === true) {
            $counts['messages'] = ContactMessage::where('status', 'New')->count();
            $counts['total_messages'] = ContactMessage::count();
            $recentMessages = ContactMessage::orderBy('created_at', 'desc')->take(5)->get();
        }

        return view('admin.dashboard', compact('counts', 'recentNews', 'recentPublications', 'recentMessages'));
    }
}

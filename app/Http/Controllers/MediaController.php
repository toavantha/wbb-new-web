<?php

namespace App\Http\Controllers;

use App\Models\NewsItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MediaController extends Controller
{
    /**
     * Show news, press releases, workshops and media gallery.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $status = $request->query('status') === 'archived' ? 'archived' : 'current';
        $category = $request->input('category');

        if ($category === 'Announcement') {
            $category = NewsItem::CATEGORY_LATEST_NEWS;
        }

        $validator = Validator::make($request->query(), [
            'name' => ['nullable', 'string', 'max:200'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', Rule::when($request->filled('date_from'), 'after_or_equal:date_from')],
        ], [
            'name.max' => __('site.media.name_too_long'),
            'date_from.date' => __('site.media.date_invalid'),
            'date_to.date' => __('site.media.date_invalid'),
            'date_to.after_or_equal' => __('site.media.date_range_invalid'),
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('media', array_filter([
                    'status' => $status === 'archived' ? 'archived' : null,
                    'category' => $this->selectedCategory($category),
                ]))
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();
        $name = trim((string) ($validated['name'] ?? ''));
        $dateFrom = $validated['date_from'] ?? null;
        $dateTo = $validated['date_to'] ?? null;

        $query = NewsItem::query()->where('is_published', true);

        if ($status === 'archived') {
            $query->archived();
            $category = null;
        } else {
            $query->current();

            if ($this->selectedCategory($category) !== null) {
                $query->where('category', $category);
            }
        }

        if ($name !== '') {
            $escapedName = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $name);
            $namePattern = '%'.$escapedName.'%';

            $query->where(function ($nameQuery) use ($namePattern): void {
                foreach (['title', 'title_si', 'title_ta'] as $index => $field) {
                    $condition = $nameQuery->getQuery()->getGrammar()->wrap($field)." LIKE ? ESCAPE '!'";

                    if ($index === 0) {
                        $nameQuery->whereRaw($condition, [$namePattern]);
                    } else {
                        $nameQuery->orWhereRaw($condition, [$namePattern]);
                    }
                }
            });
        }

        if (is_string($dateFrom) && $dateFrom !== '') {
            $query->whereDate('published_date', '>=', $dateFrom);
        }

        if (is_string($dateTo) && $dateTo !== '') {
            $query->whereDate('published_date', '<=', $dateTo);
        }

        $news = $query->orderByDesc('published_date')->paginate(6)->withQueryString();

        return view('frontend.media', [
            'news' => $news,
            'categories' => NewsItem::CATEGORIES,
            'category' => $category,
            'status' => $status,
            'name' => $name,
            'dateFrom' => is_string($dateFrom) ? $dateFrom : null,
            'dateTo' => is_string($dateTo) ? $dateTo : null,
        ]);
    }

    private function selectedCategory(mixed $category): ?string
    {
        if (! is_string($category) || $category === '' || $category === 'All') {
            return null;
        }

        return $category;
    }

    /**
     * Show single news article.
     */
    public function show(string $slug): View
    {
        $article = NewsItem::with('images')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $recentArticles = NewsItem::query()
            ->current()
            ->where('is_published', true)
            ->where('id', '!=', $article->id)
            ->orderByDesc('published_date')
            ->take(4)
            ->get();

        return view('frontend.media_detail', compact('article', 'recentArticles'));
    }
}

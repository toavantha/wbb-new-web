<?php

namespace App\Providers;

use App\Models\User;
use App\Models\WelfareScheme;
use App\Support\CmsUncompromisedVerifier;
use Illuminate\Contracts\Validation\UncompromisedVerifier;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewContract;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->app->loadDeferredProvider(UncompromisedVerifier::class);
        $this->app->bind(UncompromisedVerifier::class, CmsUncompromisedVerifier::class);

        Schema::defaultStringLength(191);
        URL::defaults(['language' => config('app.locale', 'en')]);

        if ($this->app->isProduction()) {
            $appUrl = config('app.url');

            if (is_string($appUrl) && filter_var($appUrl, FILTER_VALIDATE_URL)) {
                URL::forceRootUrl(rtrim($appUrl, '/'));

                if (strtolower((string) parse_url($appUrl, PHP_URL_SCHEME)) === 'https') {
                    URL::forceScheme('https');
                }
            }
        }

        Gate::define('manage-cms-users', fn (User $user): bool => $user->role === 'admin');
        Gate::define('view-citizen-inquiries', fn (User $user): bool => $user->role === 'admin');

        View::composer('layouts.frontend', function (ViewContract $view): void {
            $navigationSchemeLinks = [];

            $schemes = WelfareScheme::query()
                ->where('is_active', true)
                ->whereNull('parent_id')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            foreach ($schemes as $scheme) {
                $navigationSchemeLinks[] = [
                    'href' => $scheme->publicUrl(),
                    'active' => request()->routeIs('schemes.show') && request()->route('welfareScheme')?->is($scheme),
                    'label' => $scheme->localizedContent()['name'],
                ];
            }

            $view->with('navigationSchemeLinks', $navigationSchemeLinks);
        });
    }
}

<?php

namespace App\Providers;

use App\Support\ProfileContent;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['pages.home', 'components.contact', 'components.footer', 'components.solution-visual'], function ($view): void {
            $settings = $view->getData()['settings'] ?? [];
            $view->with('profileText', static fn (string $key): string => ProfileContent::text($settings, $key));
        });
    }
}

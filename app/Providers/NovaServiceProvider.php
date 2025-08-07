<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Laravel\Fortify\Features;
use Laravel\Nova\Nova;
use Laravel\Nova\NovaApplicationServiceProvider;
use App\Nova\Dashboards\Main;


class NovaServiceProvider extends NovaApplicationServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        parent::boot();

        Nova::resources([
            \App\Nova\Listing::class, // Dashboard - appears at top
            \App\Nova\Doctor::class,
            \App\Nova\PhoneCall::class,
            \App\Nova\Photo::class,
            \App\Nova\Client::class,
            \App\Nova\CaseModel::class,
            \App\Nova\Review::class,
            \App\Nova\LienType::class,
            \App\Nova\Language::class,
            \App\Nova\Specialty::class,
            \App\Nova\User::class,
            \App\Nova\Permission::class,
            \App\Nova\Role::class,
        ]);

        // Register custom Nova JavaScript and CSS
        Nova::serving(function ($event) {
            Nova::script('nova', asset('js/nova.js'));
            Nova::style('nova-custom', asset('css/nova-custom.css'));
        });

        // Set default redirect to Dashboard (Listings)
        Nova::initialPath('/resources/listings');
    }

    /**
     * Register the configurations for Laravel Fortify.
     */
    protected function fortify(): void
    {
        Nova::fortify()
            ->features([
                Features::updatePasswords(),
                // Features::emailVerification(),
                // Features::twoFactorAuthentication(['confirm' => true, 'confirmPassword' => true]),
            ])
            ->register();
    }

    /**
     * Register the Nova routes.
     */
    protected function routes(): void
    {
        Nova::routes()
            ->withAuthenticationRoutes(default: true)
            ->withPasswordResetRoutes()
            ->withoutEmailVerificationRoutes()
            ->register();
    }

    /**
     * Register the Nova gate.
     *
     * This gate determines who can access Nova in non-local environments.
     */
    protected function gate(): void
    {
        Gate::define('viewNova', function (User $user) {
            return true;
        });
    }

    /**
     * Get the dashboards that should be listed in the Nova sidebar.
     *
     * @return array<int, \Laravel\Nova\Dashboard>
     */
    protected function dashboards(): array
    {
        return [
            new Main,
        ];
    }

    /**
     * Get the cards that should be displayed on the default Nova dashboard.
     *
     * @return array
     */
    protected function cards()
    {
        return [];
    }

    /**
     * Get the tools that should be listed in the Nova sidebar.
     *
     * @return array<int, \Laravel\Nova\Tool>
     */
    public function tools(): array
    {
        return [
            new \App\SimpleListingSearch\SimpleListingSearch,
            new \App\Nova\Tools\SimpleTool,
            new \App\Nova\Tools\ListingSearch,
            new \App\Nova\Tools\TestTool,
        ];
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        parent::register();

        //
    }
}

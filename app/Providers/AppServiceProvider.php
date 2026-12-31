<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\Team;
use App\Policies\CategoryPolicy;
use App\Policies\ContactPolicy;
use App\Policies\GalleryPolicy;
use App\Policies\ProductPolicy;
use App\Policies\TeamPolicy;
use Illuminate\Support\Facades\Gate;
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
        Gate::policy(Category::class, CategoryPolicy::class);
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Contact::class, ContactPolicy::class);
        Gate::policy(Gallery::class, GalleryPolicy::class);
        Gate::policy(Team::class, TeamPolicy::class);
    }
}

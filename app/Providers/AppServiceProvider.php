<?php

namespace App\Providers;

use App\Models\Peticione;
use App\Policies\PeticionePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
        Peticione::class => PeticionePolicy::class,
    ];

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
        Gate::policy(Peticione::class, PeticionePolicy::class);
    }
}

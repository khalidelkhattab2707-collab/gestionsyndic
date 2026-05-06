<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Reclamation;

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
        View::composer('components.syndic-layout', function ($view) {
            $syndicId = auth()->id();

            $openReclamations = 0;

            if ($syndicId) {
                $openReclamations = Reclamation::whereHas('residence', fn($q) =>
                    $q->where('syndic_id', $syndicId)
                )->whereIn('status', ['submitted', 'in_progress'])->count();
            }

            $view->with('openReclamations', $openReclamations);
        });
    }
}




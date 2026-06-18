<?php

namespace Modules\Feedback\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class FeedbackServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     */
    public function boot()
    {
        // Şablonlar için yol tanımlama
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'feedback');
    }

    /**
     * Register services.
     */
    public function register()
    {
        //
    }
}

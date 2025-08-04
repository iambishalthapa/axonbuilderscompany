<?php

namespace App\Providers;
use App\Models\Contact;
use App\Models\SiteContent;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
    View::composer('*', function ($view) {
        $unreadCount = Contact::where('is_read', false)->count();
        $content = SiteContent::first(); // fetch site content once here

        $view->with([
            'unreadCount' => $unreadCount,
            'content' => $content,      // add content here
        ]);
    });
}
}

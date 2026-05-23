<?php

namespace App\Providers;

use App\Models\BomLineItem;
use App\Observers\BomLineItemObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        BomLineItem::observe(BomLineItemObserver::class);
    }
}

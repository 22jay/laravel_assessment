<?php

namespace UserDiscounts;

use Illuminate\Support\ServiceProvider;

class UserDiscountsServiceProvider extends ServiceProvider
{
    public function boot(){
        // migrations
        $this->loadMigrationsFrom(__DIR__.'/../migrations');
    }
    public function register(){
        $this->mergeConfigFrom(__DIR__.'/../config/user-discounts.php','user-discounts');
    }
}

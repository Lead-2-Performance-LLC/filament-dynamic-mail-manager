<?php

namespace Yebor974\FilamentDynMailManager;

use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;

class DynMailServiceProvider extends ServiceProvider implements DeferrableProvider
{
    public function register()
    {
        $this->app->singleton('mail.manager', function ($app) {
            return new DynMailManager($app);
        });

        $this->app->bind('mailer', function ($app) {
            return $app->make('mail.manager')->mailer();
        });
    }

    public function provides(): array
    {
        return ['mail.manager'];
    }

}

<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
      /*
      $this->app->bind(
        'App\Interfaces\AssessorPublicoInterface',
        'App\Repositories\AssessorPublicoRepository'
      );
      */

      $this->app->bind(
        'App\Interfaces\EloquentInterface',
        'App\Repositories\EloquentRepository'
      );

    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}

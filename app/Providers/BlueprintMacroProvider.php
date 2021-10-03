<?php

namespace App\Providers;

use App\Macros\FeatureBlueprint;
use App\Macros\RequestBlueprint;
use App\Macros\Response\ResponseBlueprint;
use App\Macros\Schema\MigrationBlueprint;
use Illuminate\Support\ServiceProvider;

class BlueprintMacroProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        MigrationBlueprint::registerMacros();
        ResponseBlueprint::registerMacros();
        // RequestBlueprint::registerMacros();
        // FeatureBlueprint::registerMacros();
    }

    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}

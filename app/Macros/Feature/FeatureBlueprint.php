<?php
/**
 * Created by PhpStorm.
 * User: Lenovo
 * Date: 25-Jul-18
 * Time: 4:58 PM
 */

namespace App\Macros;

use App\Macros\MacroContract;
use Illuminate\Support\Carbon;

class FeatureBlueprint implements MacroContract
{
    public static function registerMacros()
    {
        (new FeatureBlueprint)->createMacros();
    }

    public function createMacros()
    {
        $this->newCarbon();
    }

    private function newCarbon()
    {
        Carbon::macro('dmy_to_ymd', function ($date) {
            return Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
        });

        Carbon::macro('ymd_to_dmy', function ($date) {
            return Carbon::createFromFormat('Y-m-d', $date)->format('d-m-Y');
        });
    }
}

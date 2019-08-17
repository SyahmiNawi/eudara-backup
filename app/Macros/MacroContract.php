<?php
/**
 * Created by PhpStorm.
 * User: Lenovo
 * Date: 24-Jul-18
 * Time: 12:30 PM
 */

namespace App\Macros;

interface MacroContract
{
    public static function registerMacros();
    public function createMacros();
}

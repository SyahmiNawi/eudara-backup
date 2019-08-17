<?php
/**
 * Created by PhpStorm.
 * User: Syahmi Nawi
 * Date: 24-Jul-18
 * Time: 11:04 AM
 */

namespace App\Macros\Schema;

use App\Macros\MacroContract;
use Illuminate\Database\Schema\Blueprint;

class MigrationBlueprint implements MacroContract
{

    public static function registerMacros()
    {
        (new MigrationBlueprint)->createMacros();
    }

    public function createMacros()
    {
       Blueprint::macro('name', function (){
         return $this->string('name');
       });

        Blueprint::macro('userName', function () {
            return $this->string('username');
        });

        Blueprint::macro('firstName', function () {
            return $this->string('first_name')->nullable();
        });

        Blueprint::macro('lastName', function () {
            return $this->string('last_name')->nullable();
        });

        //$table->uniqueEmail();
        Blueprint::macro('uniqueEmail', function () {
            return $this->string('email')->unique();
        });

        Blueprint::macro('active', function () {
            return $this->boolean('active')->default(true);
        });

        Blueprint::macro('mobile_phone', function () {
            return $this->string('mobile_phone')->nullable();
        });

        Blueprint::macro('passport_ic_no', function () {
            return $this->string('passport_ic_no')->nullable();
        });

        //$table->password();
        Blueprint::macro('password', function () {
            return $this->string('password');
        });

        //$table->token();
        Blueprint::macro('token', function () {
            return $this->longText('api_token');
        });

        //$table->description();
        Blueprint::macro('description', function () {
            return $this->text('description')->nullable();
        });

        //$table->key();
        Blueprint::macro('key', function () {
            return $this->string('key')->unique();
        });

        //$table->value();
        Blueprint::macro('value', function () {
            return $this->text('value')->nullable();
        });
    }
}


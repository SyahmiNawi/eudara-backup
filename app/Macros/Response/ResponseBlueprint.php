<?php
/**
 * Created by PhpStorm.
 * User: Lenovo
 * Date: 24-Jul-18
 * Time: 4:25 PM
 */

namespace App\Macros\Response;


use App\Macros\MacroContract;
use Illuminate\Support\Facades\Response;

class ResponseBlueprint implements MacroContract
{

    public static function registerMacros()
    {
        (new ResponseBlueprint)->createMacros();
    }

    public function createMacros()
    {
        Response::macro('success', function ($msg = 'Request Success', $obj = null, $code = 200) {
           return $this->json(
               [
                   'error' => false,
                   'message' => $msg,
                   'data' => $obj
               ],
               $code
           );
        });

        Response::macro('error', function ($msg = 'Something went wrong', $reference = null, $code = 400, $should_login = false, $should_quit = false){
            if ($msg instanceof \Exception){
                $reference = $msg->getMessage();
                $msg = 'Something Went Wrong';
            }

            if(!isset($reference)){
                $reference = [];
            }

            if(!is_array($reference) && isset($reference)) {
                $data = [];
                $data[] = $reference;
                $reference = $data;
            }

            return $this->json([
                'errpr' => true,
                'message' => $msg,
                'reference' => $reference,
                'should_login' => $should_login,
                'should_quit' => $should_quit
            ], $code);
        });

        Response::macro('raw', function ($code = 200, $obj = null) {
            return $this->json([
                'error' => $code == 200 ? false : true,
                'message' => $code == 200 ? 'Request Success' : 'Something went wrong',
                'data' => $obj
            ], $code);
        });
    }
}

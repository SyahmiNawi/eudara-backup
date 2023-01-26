<?php

define('METHOD_POST', 'POST');
define('METHOD_GET', 'GET');
define('METHOD_PATCH', 'PATCH');
define('METHOD_DELETE', 'DELETE');

use App\Library\ApiRequest;
use App\Models\CmsActivity;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

if (!function_exists('push_notification')) {
    function push_notification($payload,  $channel = 'general')
    {
        dispatch(new \App\Jobs\TriggerPushJob($payload, $channel == null ? 'general' : $channel));
    }
}

if (!function_exists('firebase')) {
    function firebase()
    {
        return new \App\Firebase\FireBaseNotification();
    }
}

if (!function_exists('api_request')) {
    function api_request()
    {
        return new ApiRequest();
    }
}


if (! function_exists('store_error')) {
    function store_error(\Exception $exception)
    {
        \Log::info($exception->getMessage());

        try {
            if ($exception->getCode() > 0) {
                \App\Models\ErrorActivity::create([
                    'error_code' => $exception->getCode(),
                    'error_line' => $exception->getLine(),
                    'error_file' => $exception->getFile(),
                    'error_message' => $exception->getMessage(),
                    'error_trace' => $exception->getTraceAsString(),
                ]);
            }
        } catch (Exception $e) {
        }
    }
}

if (!function_exists('api_activity')) {
    function api_activity()
    {
        try {
            $activity = [
                'device_id' => request()->user('api')->id,
                'api_url' => request()->url(),
                'api_method' => request()->getMethod(),
                'ip_address' => request()->getClientIp(),
                'user_agent' => request()->userAgent()
            ];

            \App\Models\ApiActivity::create($activity);
        } catch (Exception $exception) {
            store_error($exception);
        }
    }
}

if (! function_exists('sortBy')) {
    function sortBy($data, $column)
    {
        usort(
            $data, function ($a, $b) use ($column) {
                $a = $a[$column];
                $b = $b[$column];

                if ($a == $b) {
                    return 0;
                }
                return ($a < $b) ? 1 : -1;
            }
        );

        return $data;
    }
}

if (! function_exists('store_file')) {

    /**
     * @param $file
     * @param string $disk
     * @param bool $add_time
     * @param bool $replace_space
     * @param null $prefix
     * @param null $fileType
     * @return bool
     */
    function store_file($file, $disk = "public", $add_time = true, $replace_space = false, $prefix = null, $fileType = null)
    {
        $filePath = rename_file($file, $add_time, $replace_space, $prefix, $fileType);
        Storage::disk($disk)->put($filePath, \File::get($file));
        return $filePath;
    }
}

if (! function_exists('get_store_file')) {

    /**
     * @param $filePath
     * @param string   $disk
     * @param null     $defaultFile
     * @param bool     $public_path
     * @return string
     */
    function get_store_file($filePath, $disk = "public", $defaultFile = null, $public_path = false)
    {
        if ($filePath) {
            if (Storage::disk($disk)->has($filePath)) {
                if ($public_path) {
                    return get_full_storage_path($filePath, $disk);
                }
                return Storage::disk($disk)->url($filePath);
            }
        }

        if ($defaultFile == -1) {
            return null;
        }

        if ($public_path) {
            return ($defaultFile) ? $defaultFile : null;
        }

        return ($defaultFile) ? $defaultFile : null;
    }
}

if (! function_exists('get_full_storage_path')) {

    /**
     * @param $filePath
     * @param string   $disk
     * @return string
     */
    function get_full_storage_path($filePath, $disk = "public")
    {
        return Storage::disk($disk)->getDriver()->getAdapter()->getPathPrefix().$filePath;
    }
}

if (! function_exists('rename_file')) {

    /**
     * @param $file
     * @param bool $add_time
     * @param bool $replace_space
     * @param null $prefix
     * @param null $fileType
     * @return string
     */
    function rename_file($file, $add_time = true, $replace_space = false, $prefix = null, $fileType = null)
    {
        return App\Library\Utils::getFile($file, $add_time, $replace_space, $prefix, $fileType);
    }
}

if (!function_exists('topic_management')) {
    function topic_management()
    {
        return new \App\Firebase\FireBaseTopicManagement();
    }
}

if (!function_exists('distinguishCMSType')) {
    function distinguishCMSType()
    {
        if (str_contains(request()->url(), 'horizon')) {
            return null;
        }

        $controller = request()->route()->getActionName();
        $names = explode("\\", $controller);
        $name = $names[count($names) - 1];
        $name = str_replace("Controller", "", $name);
        $split = explode("@", $name);

        try {
            if (strtolower($split[1]) == strtolower($split[0])) {
                return strtolower($split[0]);
            }

            $path = array_map('strtolower', splitCamelCase($split[1]));
            return implode("_", array_merge(array_map('strtolower', splitCamelCase($split[0])), $path));
        } catch (\Exception $exception) {
            return null;
        }
    }
}

if (! function_exists('splitCamelCase')) {
    function splitCamelCase($input)
    {
        return preg_split(
            '/(^[^A-Z]+|[A-Z][^A-Z]+)/',
            $input,
            -1, /* no limit for replacement count */
            PREG_SPLIT_NO_EMPTY /*don't return empty elements*/
            | PREG_SPLIT_DELIM_CAPTURE /*don't strip anything from output array*/
        );
    }
}

if (! function_exists('ConvertDMSToDD')) {
    function ConvertDMSToDD($degrees, $minutes, $seconds, $direction)
    {
        $dd = (float)$degrees + ((float)$minutes/60) + ((float)$seconds/(60*60));

        if ($direction == "S" || $direction == "W") {
            $dd = $dd * -1;
        } // Don't do anything for N or E
        return bcdiv($dd, 1, 5);
    }
}


if (!function_exists('cms_activity')) {
    function cms_activity($module = null, $action = null, $allowAjax = false): void
    {
        try {
            $request = request()->all();

            if (!$allowAjax) {
                if (preg_match("/(ajax)/i", request()->url())) {
                    return;
                }
            }

            $module = $module ?? distinguishCMSType();

            foreach ($request as $key => $value) {
                if (preg_match("/(password)/i", $key)) {
                    $request[$key] = str_repeat("*", strlen($value));
                }
            }


            if (request()->getMethod() == 'DELETE' && !$action) {
                $action = "Data Action : ".(request()->route('id'));
            }

        if (request()->getMethod() == 'PATCH' && !$action) {
                $action = "Data Action : ".(request()->route('id'));
            }


            $body = $request;
            if(str_contains(request()->url(), 'password')){
               $body = null;
            }

            if ($module) {
                $activity = [
                    'fingerprint' => Str::random(120),
                    'user_id' => auth()->user()->id ?? null,
                    'cms_url' => request()->fullUrl(),
                    'http_method' => request()->getMethod(),
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'cms_module' => $module ?? distinguishCMSType(),
                    'action' => $action,
                    'request_header' => json_encode(request()->headers->all()),
                    'request_body' => json_encode($body)
                ];

                CmsActivity::create($activity);
            }
        } catch (Exception $exception) {
            LogCentre::make()->error($exception);
        }
    }
}

<?php

use App\Support\Url;

if (! function_exists('app_path_url')) {
    /**
     * 站内路径（兼容子目录部署）。
     * app_path_url('/channel/kecheng') => /qztg/channel/kecheng
     */
    function app_path_url(?string $path = '/'): string
    {
        return Url::to($path);
    }
}

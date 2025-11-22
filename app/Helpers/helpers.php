<?php

use Illuminate\Support\Facades\DB;

if (!function_exists('getPermissionFromDatabase')) {
    function getPermissionFromDatabase($controllerName)
    {
        return DB::table('middleware_permissions')
            ->where('controller', $controllerName)
            ->value('permission') ?? 'default-permission';
    }
}

<?php

use Illuminate\Support\Facades\Auth;

function checkMenuVisibility($menu)
{
    $user = Auth::user();

    if ($menu->visibility === 'public') return true;

    if (!$user) return false;

    if ($menu->visibility === 'role') {
        return $user->hasRole($menu->role_name);
    }

    if ($menu->visibility === 'permission') {
        return $user->hasPermissionTo($menu->permission_name);
    }

    return false;
}

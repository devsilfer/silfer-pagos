<?php

namespace App\Http\Controllers\sidebar;

use App\Http\Controllers\Controller;
use App\Models\Administrator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class SidebarController extends Controller
{

    public function getModulePermissions()
    {
        $user_id = Auth::User()->id;

        $result = DB::table('users AS u')
            ->select('u.id AS user_id', 'r.id AS role_id', 'p.id AS permission_id', 'm.id AS module_id', DB::raw('IF(p.status = 1, "Enabled", "Disabled") AS module_status'))
            ->join('roles AS r', 'u.role_id', '=', 'r.id')
            ->join('permissions AS p', 'u.role_id', '=', 'p.role_id')
            ->join('modules AS m', 'p.module_id', '=', 'm.id')
            ->where('u.id', '=', $user_id)
            ->get();

        return $result;
    }
}

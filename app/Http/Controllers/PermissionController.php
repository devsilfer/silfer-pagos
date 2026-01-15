<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Providers\SidebarServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PermissionController extends Controller
{

    public function index()
    {
        return view('security.permission.index');
    }


    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('permissions as p')
                ->select('p.id as permission_id', 'p.status as status', 'r.id as role_id', 'r.name as role_name', 'm.id as module_id', 'm.name as module_name')
                ->join('modules as m', 'p.module_id', '=', 'm.id')
                ->join('roles as r', 'p.role_id', '=', 'r.id')
                ->where('r.id', '!=', 1)
                ->orderBy('r.id', 'asc')
                ->get();
                
            return \Yajra\DataTables\DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
        
        return  response()->json(["status" => false, "message" => 'Error: No se pudo cargar la tabla']);
    }


    public function update(Request $request, $id)
    {

        $validator = Validator::make($request->all(), [
            // 'dt-name' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ]);
        }

        $item = Permission::find($id);

        if ($item->role_id == '1') {
            return response()->json(["status" => false, "message" => 'No se puede actualizar un permiso del rol superadmin']);
        }

        if (!$item) {
            abort(404); // Manejo de error si no se encuentra el registro
        } else {
            if ($item->status == '1') {
                $item->status = '0';
            } else {
                $item->status = '1';
            }

            if ($item->save()) {
                return response()->json(["status" => true, "message" => 'Registro actualizado']);
            } else {
                return response()->json(["status" => false, "message" => 'Registro no actualizado']);
            }
        }
    }


    public function checkModulePermission($module_id)
    {
        $user_id = Auth::User()->id;

        $result = DB::table('users AS u')
            ->select('u.id AS user_id', 'r.id AS role_id', 'm.id AS module_id', 'p.id AS permission_id', 'p.status AS status')
            ->join('roles AS r', 'u.role_id', '=', 'r.id')
            ->join('permissions AS p', 'u.role_id', '=', 'p.role_id')
            ->join('modules AS m', 'p.module_id', '=', 'm.id')
            ->where('u.id', $user_id)
            ->where('p.module_id', $module_id)
            ->where('p.status', '1')
            ->get();

        return $result;
    }
}

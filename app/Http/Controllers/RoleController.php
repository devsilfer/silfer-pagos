<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\header\HeaderController;
use App\Http\Controllers\sidebar\SidebarController;
use App\Models\Permission;
use App\Models\Role;
use App\Providers\SidebarServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use \Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Class RoleController
 * @package App\Http\Controllers
 */
class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        return view('security.role.index');
    }


    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('roles as r')
                ->select('r.id as role_id', 'r.name as name')
                ->orderBy('r.id', 'asc')
                ->get();

            return \Yajra\DataTables\DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }

        return  response()->json(["status" => false, "message" => 'Error: No se pudo cargar la tabla']);
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dt-name' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "errors" => $validator->errors()
            ]);
        }

        $item = new Role();
        $item->name = $request->input('dt-name');

        // Guarda el nuevo registro en la base de datos
        if ($item->save()) {
            // Last inserted id
            $newRoleId = $item->id;

            // Crear registros para permisos
            // tr_roles_after_insert
            for ($moduleId = 1; $moduleId <= 6; $moduleId++) {
                Permission::create([
                    'role_id' => $newRoleId,
                    'module_id' => $moduleId,
                    'status' => 0,
                ]);
            }

            // El guardado fue exitoso
            return response()->json(["status" => true, "message" => 'Registro realizado']);
        } else {
            // El guardado falló
            return response()->json(["status" => false, "message" => 'Registro no realizado']);
        }
    }


    public function update(Request $request, $id)
    {

        $validator = Validator::make($request->all(), [
            'dt-name' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ]);
        }

        $item = Role::find($id);

        if (!$item) {
            abort(404); // Manejo de error si no se encuentra el registro
        } else {
            $item->name = $request->input('dt-name');

            if ($item->save()) {
                // El guardado fue exitoso
                return response()->json(["status" => true, "message" => 'Registro actualizado']);
            } else {
                // El guardado falló
                return response()->json(["status" => false, "message" => 'Registro no actualizado']);
            }
        }
    }


    public function destroy($id)
    {
        // Busca el registro por su ID
        $role = Role::find($id);

        // Verifica si el registro existe
        if (!$role) {
            return response()->json(["status" => false, "message" => 'El registro no existe']);
        }

        // validaciones
        if ($role->users()->exists()) {
            return response()->json(["status" => false, "message" => 'El registro no se puede eliminar porque tiene usuarios asociados']);
        }
        // if ($role->permissions()->exists()) {
        //     return response()->json(["status" => false, "message" => 'El registro no se puede eliminar porque tiene permisos asociados']);
        // }

        // Elimina el registro de la base de datos
        if ($role->delete()) {
            return response()->json(["status" => true, "message" => 'El registro fue eliminado']);
        } else {
            return response()->json(["status" => false, "message" => 'El registro no fue eliminado']);
        }
    }


    public function get_all(Request $request)
    {
        // if ($request->ajax()) {
            $data = Role::all();
            return response()->json($data);
        // }
        // return  response()->json(["status" => false, "message" => 'Error en request']);
    }
}

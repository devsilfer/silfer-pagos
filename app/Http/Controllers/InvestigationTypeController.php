<?php

namespace App\Http\Controllers;

use App\Models\InvestigationType;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

/**
 * Class InvestigationTypeController
 * @package App\Http\Controllers
 */
class InvestigationTypeController extends Controller
{
    public function index()
    {
        return view('configuration.investigation_type.index');
    }


    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('investigation_types as rt')
                ->select('rt.id as investigation_type_id', 'rt.name as name')
                ->orderBy('rt.id', 'asc')
                ->get();

            return \Yajra\DataTables\DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }

        return  response()->json([
            "status" => false,
            "message" => 'Error: no se pueden cargar los archivos'
        ]);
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

        $item = new InvestigationType();
        $item->name = $request->input('dt-name');

        // Guarda el nuevo registro en la base de datos
        if ($item->save()) {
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

        $item = InvestigationType::find($id);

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
        $item = InvestigationType::find($id);

        // Verifica si el registro existe
        if (!$item) {
            return response()->json(["status" => false, "message" => 'El registro no existe']);
        }
        
        // Elimina el registro de la base de datos
        if ($item->delete()) {
            return response()->json(["status" => true, "message" => 'El registro fue eliminado']);
        } else {
            return response()->json(["status" => false, "message" => 'El registro no fue eliminado']);
        }
    }


    public function get_all(Request $request)
    {
        $data = InvestigationType::all();
        return response()->json($data);
    }
}

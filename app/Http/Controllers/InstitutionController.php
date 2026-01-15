<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
/**
 * Class InstitutionController
 * @package App\Http\Controllers
 */
class InstitutionController extends Controller
{
    public function index()
    {
        return view('configuration.institution.index');
    }

    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('institutions as i')
                ->join('institution_types as it', 'it.id', '=', 'i.institution_type_id')
                ->select(
                        'i.id as institution_id', 
                        'i.name as name', 
                        'i.vat as vat',
                        'i.abbreviation as abbreviation',
                        'i.department as department',
                        'it.id as institution_type_id',
                        'it.name as institution_type_name'
                        )
                ->orderBy('i.id', 'asc')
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
            'dt-vat' => 'required',
            'dt-abbreviation' => 'required',
            'dt-institution_type_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "errors" => $validator->errors()
            ]);
        }

        $item = new Institution();
        $item->name = $request->input('dt-name');
        $item->vat = $request->input('dt-vat');
        $item->abbreviation = $request->input('dt-abbreviation');
        $item->department = $request->input('dt-department');
        $item->institution_type_id = $request->input('dt-institution_type_id');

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
            'dt-vat' => 'required',
            'dt-abbreviation' => 'required',
            'dt-institution_type_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ]);
        }

        $item = Institution::find($id);

        if (!$item) {
            abort(404); // Manejo de error si no se encuentra el registro
        } else {
            $item->name = $request->input('dt-name');
            $item->vat = $request->input('dt-vat');
            $item->abbreviation = $request->input('dt-abbreviation');
            $item->department = $request->input('dt-department');
            $item->institution_type_id = $request->input('dt-institution_type_id');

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
        $item = Institution::find($id);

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
        $data = Institution::orderBy('institutions.name')->get();
        return response()->json($data);
    }
}

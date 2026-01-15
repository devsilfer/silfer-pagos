<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ContactMean;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

/**
 * Class CareerController
 * @package App\Http\Controllers
 */
class ContactMeanController extends Controller
{
    public function index()
    {
        return view('configuration.contact_mean.index');
    }


    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('contact_means as c')
                ->select('c.id as contact_mean_id', 'c.name as name')
                ->orderBy('c.id', 'asc')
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

        $item = new ContactMean();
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

        $item = ContactMean::find($id);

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
        $item = ContactMean::find($id);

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
        $data = ContactMean::all();
        return response()->json($data);
    }

}

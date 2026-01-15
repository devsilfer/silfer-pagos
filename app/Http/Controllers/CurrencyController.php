<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;


class CurrencyController extends Controller
{
    public function index()
    {
        return view('configuration.currency.index');
    }


    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('currencies as c')
                ->select(
                        'c.id as currency_id', 
                        'c.name as name',
                        'c.symbol as symbol',
                        'c.country as country',
                        )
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
            'dt-symbol' => 'required',
            'dt-country' => 'required',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "errors" => $validator->errors()
            ]);
        }
        
        $item = new Currency();
        $item->name = $request->input('dt-name');
        $item->symbol = $request->input('dt-symbol');
        $item->country = $request->input('dt-country');
        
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
            'dt-symbol' => 'required',
            'dt-country' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ]);
        }

        $item = Currency::find($id);

        if (!$item) {
            abort(404); // Manejo de error si no se encuentra el registro
        } else {
            $item->name = $request->input('dt-name');
            $item->symbol = $request->input('dt-symbol');
            $item->country = $request->input('dt-country');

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
        $item = Currency::find($id);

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
        $data = Currency::all();
        return response()->json($data);
    }
}

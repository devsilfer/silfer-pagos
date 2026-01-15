<?php

namespace App\Http\Controllers;

use App\Models\PaymentType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

/**
 * Class PaymentTypeController
 * @package App\Http\Controllers
 */
class PaymentTypeController extends Controller
{
    
    public function index()
    {
        return view('configuration.payment_type.index');
    }


    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('payment_types as pty')
            ->join('payment_tags as pta', 'pta.id', '=', 'pty.payment_tag_id')
            ->select(
                'pty.id as payment_type_id', 
                'pty.name as payment_type_name', 
                'pta.id as payment_tag_id', 
                'pta.name as payment_tag_name'
                )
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
            'dt-payment_tag_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "errors" => $validator->errors()
            ]);
        }

        $item = new PaymentType();
        $item->name = $request->input('dt-name');
        $item->payment_tag_id = $request->input('dt-payment_tag_id');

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
            'dt-payment_tag_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors()
            ]);
        }

        $item = PaymentType::find($id);

        if (!$item) {
            abort(404); // Manejo de error si no se encuentra el registro
        } else {
            $item->name = $request->input('dt-name');
            $item->payment_tag_id = $request->input('dt-payment_tag_id');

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
        $item = PaymentType::find($id);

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
        $data = PaymentType::all();
        return response()->json($data);
    }
}

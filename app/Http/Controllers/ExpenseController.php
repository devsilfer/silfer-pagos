<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

class ExpenseController extends Controller
{
    public function index()
    {
        return view('expense.expense.index');
    }


    public function list(Request $request)
    {
        $start_date = $request->input('start_date');
        $due_date = $request->input('due_date');
        $area_id = $request->input('area_id');
        
        if ($request->ajax()) {
            $data = DB::table('expenses as e')
                ->join('expense_types as et', 'et.id', '=', 'e.expense_type_id')
                ->join('areas as a', 'a.id', '=', 'e.area_id')
                ->leftJoin('services as s', 's.id', '=', 'e.service_id')
                ->leftJoin('projects as p', 'p.service_id', '=', 's.id')
                ->leftJoin('investigations as i', 'i.service_id', '=', 's.id')
                ->leftJoin('investigation_types as it', 'it.id', '=', 'i.investigation_type_id')
                ->leftJoin('payment_types as pt', 'pt.id', '=', 'e.payment_type_id')
                ->leftJoin('customers as cu', 'cu.id', '=', 's.customer_id')
                ->leftJoin('contacts as co', 'co.id', '=', 'cu.contact_id')
                ->select([
                    'e.id as idexpense',
                    'e.area_id AS idarea',
                    'e.payment_type_id AS idpaymenttype',
                    'e.expense_type_id AS idexpensetype',
                    'e.service_id AS idservice',
                    'e.payment_date',
                    DB::raw("DATE_FORMAT(e.payment_date, '%d/%m/%Y') as payment_date2"),
                    'e.due_date',
                    DB::raw("DATE_FORMAT(e.due_date, '%d/%m/%Y') as due_date2"),
                    'e.amount',
                    DB::raw("CONCAT('S/ ', FORMAT(e.amount, 0)) AS amount2"),
                    'e.code as code_expense',
                    'e.name as name_expense',
                    'e.description',
                    'e.document',
                    'e.status',
                    'a.name as name_area',
                    'pt.name as name_payment_type',
                    'et.name as name_expense_type',
                    'cu.id as idcustomer',
                    DB::raw(" CASE WHEN p.id IS NOT NULL THEN p.name WHEN i.id IS NOT NULL THEN it.name ELSE '--' END AS service"),
                    DB::raw(" CASE WHEN p.id IS NOT NULL THEN 'PROJECT' WHEN i.id IS NOT NULL THEN 'INVESTIGATION' ELSE '--' END AS service_type"),
                    DB::raw("
                        CASE
                            WHEN co.is_company = 0 THEN CONCAT(co.firstname, ' ', co.lastname)
                            ELSE co.company_name
                        END AS name_customer
                    "),
                ])
                ->orderBy('e.payment_date', 'desc');
            
            if ($start_date != "all") {
                $data = $data->where('e.date', '>=', $start_date);
            }
            
            if ($due_date != "all") {
                $data = $data->where('e.date', '<=', $due_date);
            }
            
            if ($area_id != "all") {
                $data = $data->where('e.area_id', $area_id);
            }
            
            $data = $data->get();
            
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
        
        $item = new Expense();
        $item->area_id = $request->input('dt-idarea');
        if ($request->input('dt-is_service') == 1) {
            $item->service_id = $request->input('dt-service_id');
        }
        $item->payment_type_id = $request->input('dt-payment_type_id');
        $item->expense_type_id = $request->input('dt-idexpensetype');
        $item->name = $request->input('dt-name');
        $item->amount = $request->input('dt-amount');
        $item->code = $request->input('dt-code');
        $item->payment_date = $request->input('dt-payment_date');
        $item->due_date = $request->input('dt-due_date');
        $item->description = $request->input('dt-description');
        $item->status = $request->input('dt-status');
        
        $item->save();
        
        // guardar documento si existe
        if ($request->hasFile('dt-document')) {
            $folderName = 'expenses/' .  $item->id;
            Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local
            
            $file = $request->file('dt-document');   // obtenemos el archivo
            $fileExtension = $file->getClientOriginalExtension();
            
            $fileName = 'documento.' . $fileExtension;
            $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)
            
            $filePath = $folderName . '/' . $fileName;  // ruta del archivo
            $item->document = $filePath;
        }
        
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
        
        $item = Expense::find($id);
        
        if (!$item) {
            abort(404); // Manejo de error si no se encuentra el registro
        } else {
            
            $item->area_id = $request->input('dt-idarea');
            if ($request->input('dt-is_service') == 1) {
                $item->service_id = $request->input('dt-service_id');
            }
            $item->payment_type_id = $request->input('dt-payment_type_id');
            $item->expense_type_id = $request->input('dt-idexpensetype');
            $item->name = $request->input('dt-name');
            $item->amount = $request->input('dt-amount');
            $item->code = $request->input('dt-code');
            $item->payment_date = $request->input('dt-payment_date');
            $item->due_date = $request->input('dt-due_date');
            $item->description = $request->input('dt-description');
            $item->status = $request->input('dt-status');
            
            // guardar documento si existe
            if ($request->hasFile('dt-document')) {
                $folderName = 'expenses/' .  $item->id;
                Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local
                
                $file = $request->file('dt-document');   // obtenemos el archivo
                $fileExtension = $file->getClientOriginalExtension();
                
                $fileName = 'documento.' . $fileExtension;
                $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)
                
                $filePath = $folderName . '/' . $fileName;  // ruta del archivo
                $item->document = $filePath;
            }
            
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
        $item = Expense::find($id);
        
        // Verifica si el registro existe
        if (!$item) {
            return response()->json(["status" => false, "message" => 'El registro no existe']);
        }
        
        // eliminar archivo
        $ruta = $item->document;
        
        $file = storage_path('app/') . $ruta;
        if (File::exists($file)) {
            File::delete($file);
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
        $data = Expense::all();
        return response()->json($data);
    }


    public function total_expenses(Request $request, $dt_start_date, $dt_due_date, $dt_area_id)
    {
        $data = DB::table('expenses as e')
                ->join('areas as a', 'a.id', '=', 'e.area_id')
                ->selectRaw('CONCAT("S/. ", FORMAT(SUM(e.amount), 0)) AS total_gastos')
                ->where('e.status', 1);
        
        if ($dt_start_date != "all") {
            $data = $data->where('e.date', '>=', $dt_start_date);
        }
        
        if ($dt_due_date != "all") {
            $data = $data->where('e.date', '<=', $dt_due_date);
        }
        
        if ($dt_area_id != "all") {
            $data = $data->where('e.area_id', $dt_area_id);
        }
        
        $data =  $data->get();
        
        return response()->json($data);
    }


    public function viewFile($idexpense)
    {
        $item = Expense::find($idexpense);
        
        $file = storage_path('app/') . $item->document;
        if (file_exists($file)) {
            $extension = pathinfo($file, PATHINFO_EXTENSION);
            
            // Verificar la extensión y establecer el tipo de contenido correspondiente
            switch ($extension) {
                case 'pdf':
                    $contentType = 'application/pdf';
                    break;
                case 'png':
                    $contentType = 'image/png';
                    break;
                case 'jpg':
                case 'jpeg':
                    $contentType = 'image/jpeg';
                    break;
                default:
                    abort(404, 'Formato de archivo no admitido.');
            }
            
            $headers = [
                'Content-Type' => $contentType,
            ];
            
            $fileTitle = 'voucher.' . $extension;
            return response()->download($file, $fileTitle, $headers, 'inline');
        } else {
            abort(404, 'Archivo no encontrado!');
        }
    }
}

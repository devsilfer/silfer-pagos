<?php

namespace App\Http\Controllers;

use App\Models\Investigation;
use App\Models\Project;
use App\Models\Payout;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

/**
 * Class PayoutController
 * @package App\Http\Controllers
 */
class PayoutController extends Controller
{

    public function investigation_index()
    {
        return view('investigation.payout.index');
    }

    public function investigation_list(Request $request)
    {
        if ($request->ajax()) {

            $investigation_id = $request->input('dt_investigation_id');

            DB::statement("SET lc_time_names = 'es_ES'");

            $data = DB::table('payouts as pay')
                ->select(
                    'pay.id as payout_id',
                    'pay.date',
                    'pay.amount',
                    DB::raw('CONCAT(cur.symbol, " ", FORMAT(pay.amount, 0)) AS amount2'),
                    'pay.exchange_rate',
                    'pay.status',
                    'pay.voucher',
                    'pay.description',
                    'ser.id as service_id',
                    'inv.id as investigation_id',
                    'int.id as investigation_type_id',
                    'int.name as investigation_type_name',
                    'cur.id as currency_id',
                    'cur.name as currency_name',
                    'cur.symbol as currency_symbol',
                    'cur.country as currency_country',
                    'con.id as contact_id',
                    'con.email as contact_email',
                    'con.identification_type as contact_identification_type',
                    'con.identification_number as contact_identification_number',
                    'con.firstname as contact_firstname',
                    'con.lastname as contact_lastname',
                    'con.is_company as contact_is_company',
                    'con.vat as contact_vat',
                    'con.company_name as contact_company_name',
                    'con.company_abbreviation as contact_company_abbreviation'
                )
                ->join('services as ser', 'ser.id', '=', 'pay.service_id')
                ->join('investigations as inv', 'inv.service_id', '=', 'ser.id')
                ->join('investigation_types as int', 'int.id', '=', 'inv.investigation_type_id')
                ->join('currencies as cur', 'cur.id', '=', 'pay.currency_id')
                ->join('contacts as con', 'con.id', '=', 'pay.contact_id');

                if($investigation_id != "all") {
                    $data = $data->where('inv.id', $investigation_id);
                }

                $data->orderBy('pay.date','desc')->get();

            return \Yajra\DataTables\DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }

        return  response()->json(["status" => false, "message" => 'Error: No se pudo cargar la tabla']);
    }


    public function investigation_store(Request $request)
    {
        $customer_id = $request->input('dt-customer_id');
        $investigation_id = $request->input('dt-investigation_id');

        $service_id = Investigation::find($investigation_id)->service_id;

        // crear registro
        $item = new Payout();
        $item->contact_id = $request->input('dt-contact_id');
        $item->service_id = $service_id;
        $item->date = $request->input('dt-date');
        $item->amount = $request->input('dt-amount');
        $item->currency_id = $request->input('dt-currency_id');
        if ($item->currency_id != '1') {
            $item->exchange_rate = $request->input('dt-exchange_rate');
        }
        $item->status = $request->input('dt-status');
        $item->voucher = '--';
        $item->description = $request->input('dt-description');

        // Obtener la fecha y hora actual
        $actual_date = Carbon::now()->format('YmdHis');

        // guardar documento si existe
        if ($request->hasFile('dt-voucher')) {

            // validar documento
            $validator = Validator::make($request->all(), [
                'dt-voucher' => 'file|mimes:pdf,jpg,png|max:500', // Valida PDF y tamaño máximo de 2MB
            ], [
                'dt-voucher.file' => 'El archivo PDF es requerido.',
                'dt-voucher.mimes' => 'El archivo debe ser un PDF, JPG o PNG.',
                'dt-voucher.max' => 'El tamaño del archivo no debe superar los 500 KB.',
            ]);
            // documento inválido
            if ($validator->fails()) {
                return response()->json([
                    'status' => 'false', 'message' => $validator->errors(),
                ]);
            }

            $folderName = 'customers/' . $customer_id . '/' . 'services/investigations' . '/' . $investigation_id . '/' . 'payouts';
            Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local

            $file = $request->file('dt-voucher');   // obtenemos el archivo
            $fileExtension = $file->getClientOriginalExtension();

            $fileName = $actual_date . '.' . $fileExtension;
            $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)

            $filePath = $folderName . '/' . $fileName;  // ruta del archivo
            $item->voucher = $filePath;
        }

        // guardar
        if ($item->save()) {
            return response()->json(["status" => true, "message" => 'Registro realizado']);
        } else {
            return response()->json(["status" => false, "message" => 'Registro no realizado']);
        }
    }


    public function investigation_update(Request $request, $payout_id)
    {
        $item = Payout::find($payout_id);

        // validar existencia del registro
        if (!$item) {
            abort(404);
        } else {

            $customer_id = $request->input('dt-customer_id');
            $investigation_id = $request->input('dt-investigation_id');

            $service_id = Investigation::find($investigation_id)->service_id;

            $item->contact_id = $request->input('dt-contact_id');
            $item->service_id = $service_id;
            $item->date = $request->input('dt-date');
            $item->amount = $request->input('dt-amount');
            $item->currency_id = $request->input('dt-currency_id');
            if ($item->currency_id != '1') {
                $item->exchange_rate = $request->input('dt-exchange_rate');
            }
            $item->status = $request->input('dt-status');
            $item->description = $request->input('dt-description');

            // Obtener la fecha y hora actual
            $actual_date = Carbon::now()->format('YmdHis');

            // guardar documento si existe
            if ($request->hasFile('dt-voucher')) {

                // validar documento
                $validator = Validator::make($request->all(), [
                    'dt-voucher' => 'required|file|mimes:pdf,jpg,png|max:500', // Valida PDF y tamaño máximo de 2MB
                ], [
                    'dt-voucher.file' => 'El archivo PDF es requerido.',
                    'dt-voucher.mimes' => 'El archivo debe ser un PDF, JPG o PNG.',
                    'dt-voucher.max' => 'El tamaño del archivo no debe superar los 500 KB.',
                ]);
                // documento inválido
                if ($validator->fails()) {
                    return response()->json([
                        'status' => 'false', 'message' => $validator->errors(),
                    ]);
                }

                $ruta = $item->voucher;

                $file = storage_path('app/') . $ruta;
                if (File::exists($file)) {
                    File::delete($file);
                }

                $folderName = 'customers/' . $customer_id . '/' . 'services/investigations' . '/' . $investigation_id . '/' . 'payouts';
                Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local

                $file = $request->file('dt-voucher');   // obtenemos el archivo
                $fileExtension = $file->getClientOriginalExtension();

                $fileName = $actual_date . '.' . $fileExtension;
                $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)

                $filePath = $folderName . '/' . $fileName;  // ruta del archivo
                $item->voucher = $filePath;
            }

            // validar guardado
            if ($item->save()) {
                return response()->json(["status" => true, "message" => 'Registro actualizado']);
            } else {
                return response()->json(["status" => false, "message" => 'Registro no actualizado']);
            }
        }
    }

    public function investigation_destroy($payout_id)
    {
        // Busca el registro por su ID
        $item = Payout::find($payout_id);

        // Verifica si el registro existe
        if (!$item) {
            return response()->json(["status" => false, "message" => 'El registro no existe']);
        }

        // eliminar archivo
        $ruta = $item->voucher;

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


    // -------------------------------------------------------------------------------------------

    public function project_index()
    {
        return view('project.payout.index');
    }

    public function project_list(Request $request)
    {
        if ($request->ajax()) {
            
            $project_id = $request->input('dt_project_id');
            
            DB::statement("SET lc_time_names = 'es_ES'");
            
            $data = DB::table('payouts as pay')
                ->select(
                    'pay.id as payout_id',
                    'pay.date',
                    'pay.amount',
                    DB::raw('CONCAT(cur.symbol, " ",FORMAT(pay.amount, 0)) AS amount2'),
                    'pay.exchange_rate',
                    'pay.status',
                    'pay.voucher',
                    'pay.description',
                    'ser.id as service_id',
                    'pro.id as project_id',
                    'cur.id as currency_id',
                    'cur.name as currency_name',
                    'cur.symbol as currency_symbol',
                    'cur.country as currency_country',
                    'con.id as contact_id',
                    'con.email as contact_email',
                    'con.identification_type as contact_identification_type',
                    'con.identification_number as contact_identification_number',
                    'con.firstname as contact_firstname',
                    'con.lastname as contact_lastname',
                    'con.is_company as contact_is_company',
                    'con.vat as contact_vat',
                    'con.company_name as contact_company_name',
                    'con.company_abbreviation as contact_company_abbreviation'
                )
                ->join('services as ser', 'ser.id', '=', 'pay.service_id')
                ->join('projects as pro', 'pro.service_id', '=', 'ser.id')
                ->join('currencies as cur', 'cur.id', '=', 'pay.currency_id')
                ->join('contacts as con', 'con.id', '=', 'pay.contact_id')
                ->where('pro.id', $project_id)
                ->get();
                
            return \Yajra\DataTables\DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
        
        return  response()->json(["status" => false, "message" => 'Error: No se pudo cargar la tabla']);
    }


    public function project_store(Request $request)
    {
        $customer_id = $request->input('dt-customer_id');
        $project_id = $request->input('dt-project_id');

        $service_id = Project::find($project_id)->service_id;

        // crear registro
        $item = new Payout();
        $item->contact_id = $request->input('dt-contact_id');
        $item->service_id = $service_id;
        $item->date = $request->input('dt-date');
        $item->amount = $request->input('dt-amount');
        $item->currency_id = $request->input('dt-currency_id');
        if ($item->currency_id != '1') {
            $item->exchange_rate = $request->input('dt-exchange_rate');
        }
        $item->status = $request->input('dt-status');
        $item->voucher = '--';
        $item->description = $request->input('dt-description');

        // Obtener la fecha y hora actual
        $actual_date = Carbon::now()->format('YmdHis');

        // guardar documento si existe
        if ($request->hasFile('dt-voucher')) {

            // validar documento
            $validator = Validator::make($request->all(), [
                'dt-voucher' => 'file|mimes:pdf,jpg,png|max:500', // Valida PDF y tamaño máximo de 2MB
            ], [
                'dt-voucher.file' => 'El archivo PDF es requerido.',
                'dt-voucher.mimes' => 'El archivo debe ser un PDF, JPG o PNG.',
                'dt-voucher.max' => 'El tamaño del archivo no debe superar los 500 KB.',
            ]);
            // documento inválido
            if ($validator->fails()) {
                return response()->json([
                    'status' => 'false', 'message' => $validator->errors(),
                ]);
            }

            $folderName = 'customers/' . $customer_id . '/' . 'services/projects' . '/' . $project_id . '/' . 'payouts';
            Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local

            $file = $request->file('dt-voucher');   // obtenemos el archivo
            $fileExtension = $file->getClientOriginalExtension();

            $fileName = $actual_date . '.' . $fileExtension;
            $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)

            $filePath = $folderName . '/' . $fileName;  // ruta del archivo
            $item->voucher = $filePath;
        }

        // guardar
        if ($item->save()) {
            return response()->json(["status" => true, "message" => 'Registro realizado']);
        } else {
            return response()->json(["status" => false, "message" => 'Registro no realizado']);
        }
    }


    public function project_update(Request $request, $payout_id)
    {
        $item = Payout::find($payout_id);

        // validar existencia del registro
        if (!$item) {
            abort(404);
        } else {

            $customer_id = $request->input('dt-customer_id');
            $project_id = $request->input('dt-project_id');

            $service_id = Investigation::find($project_id)->service_id;

            $item->contact_id = $request->input('dt-contact_id');
            $item->service_id = $service_id;
            $item->date = $request->input('dt-date');
            $item->amount = $request->input('dt-amount');
            $item->currency_id = $request->input('dt-currency_id');
            if ($item->currency_id != '1') {
                $item->exchange_rate = $request->input('dt-exchange_rate');
            }
            $item->status = $request->input('dt-status');
            $item->description = $request->input('dt-description');

            // Obtener la fecha y hora actual
            $actual_date = Carbon::now()->format('YmdHis');

            // guardar documento si existe
            if ($request->hasFile('dt-voucher')) {

                // validar documento
                $validator = Validator::make($request->all(), [
                    'dt-voucher' => 'required|file|mimes:pdf,jpg,png|max:500', // Valida PDF y tamaño máximo de 2MB
                ], [
                    'dt-voucher.file' => 'El archivo PDF es requerido.',
                    'dt-voucher.mimes' => 'El archivo debe ser un PDF, JPG o PNG.',
                    'dt-voucher.max' => 'El tamaño del archivo no debe superar los 500 KB.',
                ]);
                // documento inválido
                if ($validator->fails()) {
                    return response()->json([
                        'status' => 'false', 'message' => $validator->errors(),
                    ]);
                }

                $ruta = $item->voucher;

                $file = storage_path('app/') . $ruta;
                if (File::exists($file)) {
                    File::delete($file);
                }

                $folderName = 'customers/' . $customer_id . '/' . 'services/projects' . '/' . $project_id . '/' . 'payouts';
                Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local

                $file = $request->file('dt-voucher');   // obtenemos el archivo
                $fileExtension = $file->getClientOriginalExtension();

                $fileName = $actual_date . '.' . $fileExtension;
                $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)

                $filePath = $folderName . '/' . $fileName;  // ruta del archivo
                $item->voucher = $filePath;
            }

            // validar guardado
            if ($item->save()) {
                return response()->json(["status" => true, "message" => 'Registro actualizado']);
            } else {
                return response()->json(["status" => false, "message" => 'Registro no actualizado']);
            }
        }
    }

    public function project_destroy($payout_id)
    {
        // Busca el registro por su ID
        $item = Payout::find($payout_id);

        // Verifica si el registro existe
        if (!$item) {
            return response()->json(["status" => false, "message" => 'El registro no existe']);
        }

        // eliminar archivo
        $ruta = $item->voucher;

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


    public function viewFile($payout_id)
    {
        $item = Payout::find($payout_id);

        $file = storage_path('app/') . $item->voucher;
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

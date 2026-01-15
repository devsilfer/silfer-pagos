<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

/**
 * Class ProjectController
 * @package App\Http\Controllers
 */
class ProjectController extends Controller
{

    public function index()
    {
        return view('project.service.index');
    }


    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('projects as pro')
                ->select(
                    'pro.id as project_id',
                    'pro.code as project_code',
                    'pro.name as project_name',
                    'pro.warranty as project_warranty',
                    'pro.sector as project_sector',
                    'pro.product as project_product',
                    DB::raw('COALESCE(pro.order, "--") as project_order'),
                    'ser.id as service_id',
                    'ser.amount as service_amount',
                    DB::raw('FORMAT(ser.amount, 0) as service_amount2'),
                    'ser.exchange_rate as service_exchange_rate',
                    'cur.id as currency_id',
                    'cur.name as currency_name',
                    'cur.symbol as currency_symbol',
                    DB::raw('DATE_FORMAT(ser.start_date, "%d/%m/%Y") AS service_start_date2'),
                    'ser.start_date as service_start_date',
                    DB::raw('DATE_FORMAT(ser.due_date, "%d/%m/%Y") AS service_due_date2'),
                    'ser.due_date as service_due_date',
                    DB::raw('COALESCE(ser.contract, "--") as contract'),
                    // PROJECT TYPES
                    'pt.id as project_type_id',
                    'pt.name as project_type_name',
                    // SERVICE STATUS
                    'ser_sta.id as service_status_id',
                    'ser_sta.name as service_status_name',
                    'ser_sta.color as service_status_color',
                    // CUSTOMER & CONTACT
                    'cus.id as customer_id',
                    'cus.registration_date as customer_registration_date',
                    'con.id as contact_id',
                    'con.email as contact_email',
                    'con.identification_type as contact_identification_type',
                    'con.identification_number as contact_identification_number',
                    'con.firstname as contact_firstname',
                    'con.lastname as contact_lastname',
                    'con.phone1 as contact_phone1',
                    'con.genre as contact_genre',
                    'con.birthday as contact_birthday',
                    'con.address as contact_address',
                    'con.is_company as contact_is_company',
                    'con.vat as contact_vat',
                    'con.company_name as contact_company_name',
                    'con.company_abbreviation as contact_company_abbreviation',
                    DB::raw('(SELECT FORMAT(COALESCE(SUM(amount), 0), 0) FROM payments WHERE service_id = ser.id AND status = 1) AS total_pagos'),
                    DB::raw('(SELECT FORMAT(COALESCE(SUM(amount), 0), 0) FROM payouts WHERE service_id = ser.id AND status = 1) AS total_comisiones'),
                    // PAYMENT STATUS
                    DB::raw('CASE
                        WHEN SUM(CASE WHEN pay.status = "1" THEN pay.amount ELSE 0 END) = ser.amount THEN "S/ 0"
                        WHEN SUM(CASE WHEN pay.status = "1" THEN pay.amount ELSE 0 END) = 0 THEN CONCAT("S/ ", FORMAT(ROUND(ser.amount), 0))
                        WHEN SUM(CASE WHEN pay.status = "1" THEN pay.amount ELSE 0 END) != (ser.amount - SUM(CASE WHEN pay.status = "1" THEN pay.amount ELSE 0 END)) THEN CONCAT("S/ ", FORMAT(ROUND(ser.amount - SUM(CASE WHEN pay.status = "1" THEN pay.amount ELSE 0 END)), 0))
                        WHEN SUM(CASE WHEN pay.status = "1" THEN pay.amount ELSE 0 END) = (ser.amount - SUM(CASE WHEN pay.status = "1" THEN pay.amount ELSE 0 END)) THEN CONCAT("S/ ", FORMAT(ROUND(ser.amount - SUM(CASE WHEN pay.status = "1" THEN pay.amount ELSE 0 END)), 0))
                        ELSE "Hay una incongruencia en los pagos"
                        END AS payment_status')
                )
                ->join('services as ser', 'pro.service_id', '=', 'ser.id')
                ->leftJoin('project_types as pt', 'pt.id', '=', 'pro.project_type_id')
                ->join('currencies as cur', 'ser.currency_id', '=', 'cur.id')
                ->join('customers as cus', 'ser.customer_id', '=', 'cus.id')
                ->join('contacts as con', 'cus.contact_id', '=', 'con.id')
                ->join('service_statuses as ser_sta','ser.service_status_id','=','ser_sta.id')
                // PAYMENT_STATUS
                ->leftJoin('payments as pay', 'ser.id', '=', 'pay.service_id')
                ->leftJoin('payouts as pou', 'ser.id', '=', 'pou.service_id')
                ->groupBy('pro.id','pro.code','pro.name','pro.warranty','pro.sector','pro.product','pro.order','ser.id','ser.amount','ser.exchange_rate',
                'cur.id','cur.name','cur.symbol','ser.start_date','ser.due_date','ser.contract','ser_sta.id','ser_sta.name','ser_sta.color',
                'pt.id','pt.name','cus.id','cus.registration_date', 'con.id', 'con.email', 'con.identification_type', 'con.identification_number', 
                'con.firstname', 'con.lastname', 'con.phone1', 'con.genre', 'con.birthday', 'con.address', 'con.is_company', 'con.vat', 'con.company_name', 'con.company_abbreviation')
                ->orderBy("service_start_date",'desc')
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
            // 'dt-name' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "errors" => $validator->errors()
            ]);
        }

        // crear item
        $item = new Service();
        $item->customer_id = $request->input('dt-customer_id');
        $item->amount = $request->input('dt-amount');
        $item->currency_id = $request->input('dt-currency_id');
        if ($item->currency_id != '1') {
            $item->exchange_rate = $request->input('dt-exchange_rate');
        }
        $item->start_date = $request->input('dt-start_date');
        $item->due_date = $request->input('dt-due_date');
        $item->service_status_id = $request->input('dt-service_status_id');

        $item->contract = '--';

        $customer_id = $request->input('dt-customer_id');

        // Guarda el nuevo registro en la base de datos
        if ($item->save()) {

            $item2 = new Project();
            $item2->service_id = $item->id;
            $item2->code = $request->input('dt-code');
            $item2->name = $request->input('dt-name');
            $item2->project_type_id = $request->input('dt-project_type_id');
            $item2->warranty = $request->input('dt-warranty');
            $item2->sector = $request->input('dt-sector');
            $item2->product = $request->input('dt-product');


            if ($item2->save()) {

                $project_id = $item2->id;

                // guardar documento si existe
                if ($request->hasFile('dt-contract')) {
                    $folderName = 'customers/' . $customer_id . '/' . 'services/projects' . '/' . $project_id;
                    Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local

                    $file = $request->file('dt-contract');   // obtenemos el archivo
                    $fileExtension = $file->getClientOriginalExtension();

                    $fileName = 'contract.' . $fileExtension;
                    $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)

                    $filePath = $folderName . '/' . $fileName;  // ruta del archivo
                    $item->contract = $filePath;

                    $item->save();
                }

                // guardar documento si existe
                if ($request->hasFile('dt-order')) {
                    $folderName = 'customers/' . $customer_id . '/' . 'services/projects' . '/' . $project_id;
                    Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local

                    $file = $request->file('dt-order');   // obtenemos el archivo
                    $fileExtension = $file->getClientOriginalExtension();

                    $fileName = 'orden.' . $fileExtension;
                    $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)

                    $filePath = $folderName . '/' . $fileName;  // ruta del archivo
                    $item2->orden = $filePath;

                    $item2->save();
                }

                return response()->json(["status" => true, "message" => 'Registro realizado']);

            } else {
                $item->delete();    // borrar el servicio por si no se guarda la investigación
                return response()->json(["status" => false, "message" => 'Registro no realizado']);
            }
        } else {
            return response()->json(["status" => false, "message" => 'Registro no realizado']);
        }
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

        $item_pro = Project::find($id);
        $item_ser = Service::find($item_pro->service_id);

        if (!$item_pro || !$item_ser) {
            abort(404); // Manejo de error si no se encuentra el registro
        } else {

            $customer_id = $request->input('dt-customer_id');
            $project_id = $request->input('dt-project_id');

            // project
            $item_pro->code = $request->input('dt-code');
            $item_pro->name = $request->input('dt-name');
            $item_pro->project_type_id = $request->input('dt-project_type_id');
            $item_pro->warranty = $request->input('dt-warranty');
            $item_pro->sector = $request->input('dt-sector');
            $item_pro->product = $request->input('dt-product');
            // service
            $item_ser->amount = $request->input('dt-amount');
            $item_ser->currency_id = $request->input('dt-currency_id');
            $item_ser->exchange_rate = $request->input('dt-exchange_rate');
            $item_ser->start_date = $request->input('dt-start_date');
            $item_ser->due_date = $request->input('dt-due_date');
            $item_ser->service_status_id = $request->input('dt-service_status_id');


            // guardar documento si existe
            if ($request->hasFile('dt-contract')) {
                
                // validar documento
                $validator = Validator::make($request->all(), [
                    'dt-contract' => 'required|file|mimes:pdf,jpg,png|max:5000', // Valida PDF y tamaño máximo de 2MB
                ], [
                    'dt-contract.file' => 'El archivo PDF es requerido.',
                    'dt-contract.mimes' => 'El archivo debe ser un PDF, JPG o PNG.',
                    'dt-contract.max' => 'El tamaño del archivo no debe superar los 5000 KB.',
                ]);
                // documento inválido
                if ($validator->fails()) {
                    return response()->json([
                        'status' => 'false', 'message' => $validator->errors(),
                    ]);
                }
                
                $ruta = $item_ser->contract;
                
                $file = storage_path('app/') . $ruta;
                if (File::exists($file)) {
                    File::delete($file);
                }
                
                $folderName = 'customers/' . $customer_id . '/' . 'services/projects' . '/' . $project_id;
                Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local
                
                $file = $request->file('dt-contract');   // obtenemos el archivo
                $fileExtension = $file->getClientOriginalExtension();
                
                $fileName = 'contract.' . $fileExtension;
                $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)
                
                $filePath = $folderName . '/' . $fileName;  // ruta del archivo
                $item_ser->contract = $filePath;
                
                $item_ser->save();
            }

            // guardar documento si existe
            if ($request->hasFile('dt-order')) {
                
                // validar documento
                $validator = Validator::make($request->all(), [
                    'dt-order' => 'required|file|mimes:pdf,jpg,png|max:5000', // Valida PDF y tamaño máximo de 2MB
                ], [
                    'dt-order.file' => 'El archivo PDF es requerido.',
                    'dt-order.mimes' => 'El archivo debe ser un PDF, JPG o PNG.',
                    'dt-order.max' => 'El tamaño del archivo no debe superar los 5000 KB.',
                ]);
                // documento inválido
                if ($validator->fails()) {
                    return response()->json([
                        'status' => 'false', 'message' => $validator->errors(),
                    ]);
                }
                
                $ruta = $item_pro->order;
                
                $file = storage_path('app/') . $ruta;
                if (File::exists($file)) {
                    File::delete($file);
                }
                
                $folderName = 'customers/' . $customer_id . '/' . 'services/projects' . '/' . $project_id;
                Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local
                
                $file = $request->file('dt-order');   // obtenemos el archivo
                $fileExtension = $file->getClientOriginalExtension();
                
                $fileName = 'orden.' . $fileExtension;
                $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)
                
                $filePath = $folderName . '/' . $fileName;  // ruta del archivo
                $item_pro->order = $filePath;
                
                $item_pro->save();
            }

            if ($item_pro->save() && $item_ser->save()) {
                return response()->json(["status" => true, "message" => 'Registro actualizado']);
            } else {
                return response()->json(["status" => false, "message" => 'Registro no actualizado']);
            }
        }
    }


    public function destroy($id)
    {
        // Busca el registro por su ID
        $item_pro = Project::find($id);
        $item_ser = Service::find($item_pro->service_id);

        // Verifica si el registro existe
        if (!$item_pro || !$item_ser) {
            return response()->json(["status" => false, "message" => 'El registro no existe']);
        }

        $ruta = $item_ser->contract;

        $file = storage_path('app/') . $ruta;
        if (File::exists($file)) {
            File::delete($file);
        }

        // Elimina el registro de la base de datos
        if ($item_pro->delete() && $item_ser->delete()) {
            return response()->json(["status" => true, "message" => 'El registro fue eliminado']);
        } else {
            return response()->json(["status" => false, "message" => 'El registro no fue eliminado']);
        }
    }

    public function viewFile($project_id)
    {
        $service_id = Project::find($project_id)->service_id;

        $item = Service::find($service_id);

        $file = storage_path('app/') . $item->contract;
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

            $fileTitle = 'contract.' . $extension;
            return response()->download($file, $fileTitle, $headers, 'inline');
        } else {
            abort(404, 'Archivo no encontrado!');
        }
    }

    public function viewFileOrder($project_id)
    {
        $item = Project::find($project_id);

        $file = storage_path('app/') . $item->order;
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

            $fileTitle = 'contract.' . $extension;
            return response()->download($file, $fileTitle, $headers, 'inline');
        } else {
            abort(404, 'Archivo no encontrado!');
        }
    }


    public function get_all_by_customer_id(Request $request, $customer_id)
    {
        DB::statement("SET lc_time_names = 'es_ES'");

        $data = DB::table('projects as p')
            ->select(
                'p.id AS project_id',
                'p.code AS project_code',
                'p.name AS project_name',
                DB::raw('CASE p.sector WHEN 1 THEN "publico" WHEN 2 THEN "privado" ELSE "otro" END AS project_sector'),
                's.id AS service_id',
                DB::raw("DATE_FORMAT(s.start_date, '%d-%M-%Y') AS service_start_date"),
                DB::raw('YEAR(s.start_date) AS service_start_date_year')
            )
            ->join('services as s', 'p.service_id', '=', 's.id')
            ->where('s.customer_id', '=', $customer_id)
            ->get();

        return response()->json($data);
    }
}

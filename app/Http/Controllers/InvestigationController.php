<?php

namespace App\Http\Controllers;

use App\Models\Investigation;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;


class InvestigationController extends Controller
{

    public function index()
    {
        return view('investigation.service.index');
    }

    // public function list(Request $request)
    // {
        
    //     $comisionista = $request->input('comisionista');
    //     $institucion = $request->input('institucion');
    //     $estado = $request->input('estado');
        
    //     if ($request->ajax()) {
    //         $data = DB::table('investigations AS inv')
    //             ->join('services AS ser', 'inv.service_id', '=', 'ser.id')
    //             ->join('currencies AS cur', 'ser.currency_id', '=', 'cur.id')
    //             ->join('customers AS cus', 'ser.customer_id', '=', 'cus.id')
    //             ->join('contacts AS con', 'cus.contact_id', '=', 'con.id')
    //             ->join('investigation_types AS inv_typ', 'inv.investigation_type_id', '=', 'inv_typ.id')
    //             ->leftJoin('institutions AS ins', 'inv.institution_id', '=', 'ins.id')
    //             ->leftJoin('careers AS cur_car', 'inv.current_career_id', '=', 'cur_car.id')
    //             ->leftJoin('careers AS des_car', 'inv.desired_career_id', '=', 'des_car.id')
    //             ->leftJoin('degrees AS cur_deg', 'inv.current_degree_id', '=', 'cur_deg.id')
    //             ->leftJoin('degrees AS des_deg', 'inv.desired_degree_id', '=', 'des_deg.id')
    //             ->join('service_statuses AS ser_sta', 'ser.service_status_id', '=', 'ser_sta.id')
    //             ->selectRaw('
    //                 inv.id AS investigation_id,
    //                 ser.id AS service_id,
    //                 ser.amount AS service_amount,
    //                 ser.exchange_rate AS service_exchange_rate,
    //                 cur.id AS currency_id,
    //                 cur.name AS currency_name,
    //                 cur.symbol AS currency_symbol,
    //                 DATE_FORMAT(ser.start_date, "%d/%m/%Y") AS service_start_date2,
    //                 ser.start_date AS service_start_date,
    //                 ser.due_date AS service_due_date,
    //                 ser.contract AS contract,
    //                 ser.comment AS comment,
    //                 ser_sta.id AS service_status_id,
    //                 ser_sta.name AS service_status_name,
    //                 ser_sta.color AS service_status_color,
    //                 cus.id AS customer_id,
    //                 cus.registration_date AS customer_registration_date,
    //                 con.id AS contact_id,
    //                 con.email AS contact_email,
    //                 con.identification_type AS contact_identification_type,
    //                 con.identification_number AS contact_identification_number,
    //                 con.firstname AS contact_firstname,
    //                 con.lastname AS contact_lastname,
    //                 con.phone1 AS contact_phone1,
    //                 con.genre AS contact_genre,
    //                 con.birthday AS contact_birthday,
    //                 con.address AS contact_address,
    //                 con.is_company AS contact_is_company,
    //                 con.vat AS contact_vat,
    //                 con.company_name AS contact_company_name,
    //                 con.company_abbreviation AS contact_company_abbreviation,
    //                 inv_typ.id AS investigation_type_id,
    //                 inv_typ.name AS investigation_type_name,
    //                 ins.id AS institution_id,
    //                 ins.name AS institution_name,
    //                 ins.vat AS institution_vat,
    //                 ins.abbreviation AS institution_abbreviation,
    //                 cur_car.id AS current_career_id,
    //                 cur_car.name AS current_career_name,
    //                 des_car.id AS desired_career_id,
    //                 des_car.name AS desired_career_name,
    //                 cur_deg.id AS current_degree_id,
    //                 cur_deg.name AS current_degree_name,
    //                 des_deg.id AS desired_degree_id,
    //                 des_deg.name AS desired_degree_name,
    //                 -- Pagos totales
    //                 (SELECT COALESCE(SUM(pay.amount), 0) 
    //                 FROM payments AS pay 
    //                 WHERE pay.service_id = ser.id AND pay.status = 1) AS total_pagos,
    //                 -- Comisiones totales
    //                 (SELECT COALESCE(SUM(pou.amount), 0) 
    //                 FROM payouts AS pou 
    //                 WHERE pou.service_id = ser.id AND pou.status = 1) AS total_comisiones,
    //                 -- Estado del pago
    //                 CASE
    //                     WHEN (
    //                         SELECT COALESCE(SUM(pay.amount), 0) 
    //                         FROM payments AS pay 
    //                         WHERE pay.service_id = ser.id AND pay.status = 1
    //                     ) = ser.amount THEN "---"
    //                     WHEN (
    //                         SELECT COALESCE(SUM(pay.amount), 0) 
    //                         FROM payments AS pay 
    //                         WHERE pay.service_id = ser.id AND pay.status = 1
    //                     ) = 0 THEN CONCAT("S/ ", ROUND(ser.amount))
    //                     WHEN (
    //                         SELECT COALESCE(SUM(pay.amount), 0) 
    //                         FROM payments AS pay 
    //                         WHERE pay.service_id = ser.id AND pay.status = 1
    //                     ) != (ser.amount - (
    //                         SELECT COALESCE(SUM(pay.amount), 0) 
    //                         FROM payments AS pay 
    //                         WHERE pay.service_id = ser.id AND pay.status = 1
    //                     )) THEN CONCAT("S/ ", ROUND(ser.amount - (
    //                         SELECT COALESCE(SUM(pay.amount), 0) 
    //                         FROM payments AS pay 
    //                         WHERE pay.service_id = ser.id AND pay.status = 1
    //                     )))
    //                     WHEN (
    //                         SELECT COALESCE(SUM(pay.amount), 0) 
    //                         FROM payments AS pay 
    //                         WHERE pay.service_id = ser.id AND pay.status = 1
    //                     ) = (ser.amount - (
    //                         SELECT COALESCE(SUM(pay.amount), 0) 
    //                         FROM payments AS pay 
    //                         WHERE pay.service_id = ser.id AND pay.status = 1
    //                     )) THEN CONCAT("S/ ", ROUND(ser.amount - (
    //                         SELECT COALESCE(SUM(pay.amount), 0) 
    //                         FROM payments AS pay 
    //                         WHERE pay.service_id = ser.id AND pay.status = 1
    //                     )))
    //                     ELSE "Hay una incongruencia en los pagos"
    //                 END AS payment_status
    //             ')
    //             ->groupBy([
    //                 'inv.id', 'ser.id', 'ser.amount', 'ser.exchange_rate', 'ser.comment',
    //                 'cur.id', 'cur.name', 'cur.symbol', 'ser.start_date', 'ser.due_date', 'ser.contract',
    //                 'ser_sta.id', 'ser_sta.name', 'ser_sta.color',
    //                 'cus.id', 'cus.registration_date', 'con.id', 'con.email', 'con.identification_type',
    //                 'con.identification_number', 'con.firstname', 'con.lastname', 'con.phone1', 'con.genre',
    //                 'con.birthday', 'con.address', 'con.is_company', 'con.vat', 'con.company_name',
    //                 'con.company_abbreviation', 'inv_typ.id', 'inv_typ.name', 'ins.id', 'ins.name', 'ins.vat',
    //                 'ins.abbreviation', 'cur_car.id', 'cur_car.name', 'des_car.id', 'des_car.name', 'cur_deg.id',
    //                 'cur_deg.name', 'des_deg.id', 'des_deg.name'
    //             ])
    //             ->orderBy('ser.start_date', 'DESC');
                
    //             $comisionista = $request->input('comisionista');
    //             $institucion = $request->input('institucion');
    //             $estado = $request->input('estado');
                
    //             if($comisionista != "all") {
    //                 $data = $data->where('pou.contact_id', $comisionista);
    //             }
                
    //             if($institucion != "all") {
    //                 $data = $data->where('ins.id', $institucion);
    //             }
                
    //             if($estado != "all") {
    //                 $data = $data->where('ser_sta.id', $estado);
    //             }
                
    //             $data = $data->get();
                
    //         return \Yajra\DataTables\DataTables::of($data)
    //             ->addIndexColumn()
    //             ->make(true);
    //     }
        
    //     return  response()->json(["status" => false, "message" => 'Error: No se pudo cargar la tabla']);
    // }


    public function list(Request $request)
    {
        $comisionista = $request->input('comisionista');
        $institucion = $request->input('institucion');
        $estado = $request->input('estado');
        $saldo = $request->input('saldo');
        
        if ($request->ajax()) {
            $data = DB::table('investigations AS inv')
                ->join('services AS ser', 'inv.service_id', '=', 'ser.id')
                ->join('currencies AS cur', 'ser.currency_id', '=', 'cur.id')
                ->join('customers AS cus', 'ser.customer_id', '=', 'cus.id')
                ->join('contacts AS con', 'cus.contact_id', '=', 'con.id')
                ->join('investigation_types AS inv_typ', 'inv.investigation_type_id', '=', 'inv_typ.id')
                ->leftJoin('institutions AS ins', 'inv.institution_id', '=', 'ins.id')
                ->leftJoin('careers AS cur_car', 'inv.current_career_id', '=', 'cur_car.id')
                ->leftJoin('careers AS des_car', 'inv.desired_career_id', '=', 'des_car.id')
                ->leftJoin('degrees AS cur_deg', 'inv.current_degree_id', '=', 'cur_deg.id')
                ->leftJoin('degrees AS des_deg', 'inv.desired_degree_id', '=', 'des_deg.id')
                ->join('service_statuses AS ser_sta', 'ser.service_status_id', '=', 'ser_sta.id')
                ->leftJoin('payouts AS pou', 'pou.service_id', '=', 'ser.id') // Se agrega la relación con payouts
                ->selectRaw('
                    inv.id AS investigation_id,
                    ser.id AS service_id,
                    ser.amount AS service_amount,
                    FORMAT(ser.amount, 0) as service_amount2,
                    ser.exchange_rate AS service_exchange_rate,
                    cur.id AS currency_id,
                    cur.name AS currency_name,
                    cur.symbol AS currency_symbol,
                    DATE_FORMAT(ser.start_date, "%d/%m/%Y") AS service_start_date2,
                    ser.start_date AS service_start_date,
                    ser.due_date AS service_due_date,
                    ser.contract AS contract,
                    ser.comment AS comment,
                    ser_sta.id AS service_status_id,
                    ser_sta.name AS service_status_name,
                    ser_sta.color AS service_status_color,
                    cus.id AS customer_id,
                    cus.registration_date AS customer_registration_date,
                    con.id AS contact_id,
                    con.email AS contact_email,
                    con.identification_type AS contact_identification_type,
                    con.identification_number AS contact_identification_number,
                    con.firstname AS contact_firstname,
                    con.lastname AS contact_lastname,
                    con.phone1 AS contact_phone1,
                    con.genre AS contact_genre,
                    con.birthday AS contact_birthday,
                    con.address AS contact_address,
                    con.is_company AS contact_is_company,
                    con.vat AS contact_vat,
                    con.company_name AS contact_company_name,
                    con.company_abbreviation AS contact_company_abbreviation,
                    inv_typ.id AS investigation_type_id,
                    inv_typ.name AS investigation_type_name,
                    ins.id AS institution_id,
                    ins.name AS institution_name,
                    ins.vat AS institution_vat,
                    ins.abbreviation AS institution_abbreviation,
                    cur_car.id AS current_career_id,
                    cur_car.name AS current_career_name,
                    des_car.id AS desired_career_id,
                    des_car.name AS desired_career_name,
                    cur_deg.id AS current_degree_id,
                    cur_deg.name AS current_degree_name,
                    des_deg.id AS desired_degree_id,
                    des_deg.name AS desired_degree_name,
                    -- Pagos totales optimizados 
                    (SELECT COALESCE(SUM(pay.amount), 0) FROM payments AS pay WHERE pay.service_id = ser.id AND pay.status = 1) AS total_pagos,
                    -- Comisiones totales optimizadas 
                    (SELECT COALESCE(SUM(pou.amount), 0) FROM payouts AS pou WHERE pou.service_id = ser.id AND pou.status = 1) AS total_comisiones,
                    -- Estado del pago optimizado 
                    CASE
                        WHEN (SELECT COALESCE(SUM(pay.amount), 0) FROM payments AS pay WHERE pay.service_id = ser.id AND pay.status = 1) = ser.amount THEN "S/ 0"
                        WHEN (SELECT COALESCE(SUM(pay.amount), 0) FROM payments AS pay WHERE pay.service_id = ser.id AND pay.status = 1) = 0 THEN CONCAT("S/ ", FORMAT(ROUND(ser.amount), 0))
                        ELSE CONCAT("S/ ", FORMAT(ROUND(ser.amount - (SELECT COALESCE(SUM(pay.amount), 0) FROM payments AS pay WHERE pay.service_id = ser.id AND pay.status = 1)), 0))
                    END AS payment_status
                ')
                ->groupBy([
                    'inv.id', 'ser.id', 'ser.amount', 'ser.exchange_rate', 'ser.comment',
                    'cur.id', 'cur.name', 'cur.symbol', 'ser.start_date', 'ser.due_date', 'ser.contract',
                    'ser_sta.id', 'ser_sta.name', 'ser_sta.color',
                    'cus.id', 'cus.registration_date', 'con.id', 'con.email', 'con.identification_type',
                    'con.identification_number', 'con.firstname', 'con.lastname', 'con.phone1', 'con.genre',
                    'con.birthday', 'con.address', 'con.is_company', 'con.vat', 'con.company_name',
                    'con.company_abbreviation', 'inv_typ.id', 'inv_typ.name', 'ins.id', 'ins.name', 'ins.vat',
                    'ins.abbreviation', 'cur_car.id', 'cur_car.name', 'des_car.id', 'des_car.name', 'cur_deg.id',
                    'cur_deg.name', 'des_deg.id', 'des_deg.name'
                ])
                ->orderBy('ser.start_date', 'DESC');
            
            // Aplicación de filtros
            if ($comisionista != "all") {
                $data = $data->where('pou.contact_id', $comisionista);
            }
            
            if ($institucion != "all") {
                $data = $data->where('ins.id', $institucion);
            }

            if ($estado != "all") {
                $data = $data->where('ser_sta.id', $estado);
            }

            if ($saldo != "all") {
                if ($saldo == 0) {
                    $data = $data->having('payment_status', '!=', 'S/ 0');
                } else if ($saldo == 1) {
                    $data = $data->having('payment_status', '=', 'S/ 0');
                }
            }

            $data = $data->get();

            return \Yajra\DataTables\DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }

        return response()->json(["status" => false, "message" => 'Error: No se pudo cargar la tabla']);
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
        $item->comment = $request->input('dt-comment');
        
        $item->contract = '--';
        
        $customer_id = $request->input('dt-customer_id');
        
        // Guarda el nuevo registro en la base de datos
        if ($item->save()) {
            
            $item2 = new Investigation();
            $item2->service_id = $item->id;
            $item2->investigation_type_id = $request->input('dt-investigation_type_id');
            $item2->institution_id = $request->input('dt-institution_id');
            $item2->current_career_id = $request->input('dt-current_career_id');
            $item2->desired_career_id = $request->input('dt-desired_career_id');
            $item2->current_degree_id = $request->input('dt-current_degree_id');
            $item2->desired_degree_id = $request->input('dt-desired_degree_id');
            
            
            if ($item2->save()) {
                
                $investigation_id = $item2->id;
                
                // guardar documento si existe
                if ($request->hasFile('dt-contract')) {
                    $folderName = 'customers/' . $customer_id . '/' . 'services/investigations' . '/' . $investigation_id;
                    Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local
                    
                    $file = $request->file('dt-contract');   // obtenemos el archivo
                    $fileExtension = $file->getClientOriginalExtension();
                    
                    $fileName = 'contract.' . $fileExtension;
                    $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)
                    
                    $filePath = $folderName . '/' . $fileName;  // ruta del archivo
                    $item->contract = $filePath;
                    
                    $item->save();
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
        
        $item_inv = Investigation::find($id);
        $item_ser = Service::find($item_inv->service_id);
        
        if (!$item_inv || !$item_ser) {
            abort(404); // Manejo de error si no se encuentra el registro
        } else {
            
            $customer_id = $request->input('dt-customer_id');
            $investigation_id = $request->input('dt-investigation_id');
            
            // investigation
            $item_inv->investigation_type_id = $request->input('dt-investigation_type_id');
            $item_inv->institution_id = $request->input('dt-institution_id');
            $item_inv->current_career_id = $request->input('dt-current_career_id');
            $item_inv->desired_career_id = $request->input('dt-desired_career_id');
            $item_inv->current_degree_id = $request->input('dt-current_degree_id');
            $item_inv->desired_degree_id = $request->input('dt-desired_degree_id');
            // service
            $item_ser->amount = $request->input('dt-amount');
            $item_ser->currency_id = $request->input('dt-currency_id');
            $item_ser->exchange_rate = $request->input('dt-exchange_rate');
            $item_ser->start_date = $request->input('dt-start_date');
            $item_ser->due_date = $request->input('dt-due_date');
            $item_ser->service_status_id = $request->input('dt-service_status_id');
            $item_ser->comment = $request->input('dt-comment');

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

                $folderName = 'customers/' . $customer_id . '/' . 'services/investigations' . '/' . $investigation_id;
                Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local

                $file = $request->file('dt-contract');   // obtenemos el archivo
                $fileExtension = $file->getClientOriginalExtension();

                $fileName = 'contract.' . $fileExtension;
                $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)

                $filePath = $folderName . '/' . $fileName;  // ruta del archivo
                $item_ser->contract = $filePath;

                $item_ser->save();
            }

            if ($item_inv->save() && $item_ser->save()) {
                return response()->json(["status" => true, "message" => 'Registro actualizado']);
            } else {
                return response()->json(["status" => false, "message" => 'Registro no actualizado']);
            }
        }
    }


    public function destroy($id)
    {
        // Busca el registro por su ID
        $item_inv = Investigation::find($id);
        $item_ser = Service::find($item_inv->service_id);

        // Verifica si el registro existe
        if (!$item_inv || !$item_ser) {
            return response()->json(["status" => false, "message" => 'El registro no existe']);
        }

        $ruta = $item_ser->contract;

        $file = storage_path('app/') . $ruta;
        if (File::exists($file)) {
            File::delete($file);
        }

        // Elimina el registro de la base de datos
        if ($item_inv->delete() && $item_ser->delete()) {
            return response()->json(["status" => true, "message" => 'El registro fue eliminado']);
        } else {
            return response()->json(["status" => false, "message" => 'El registro no fue eliminado']);
        }
    }


    public function viewFile($investigation_id)
    {
        $service_id = Investigation::find($investigation_id)->service_id;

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


    public function get_all_by_customer_id(Request $request, $customer_id)
    {
        DB::statement("SET lc_time_names = 'es_ES'");

        $data = DB::table('investigations as i')
            ->select(
                'i.id as investigation_id',
                's.id as service_id',
                'it.name as investigation_type_name',
                'ins.name AS institution_name',
                DB::raw("DATE_FORMAT(s.start_date, '%d-%M-%Y') as service_start_date"),
                DB::raw('YEAR(s.start_date) as service_start_date_year')
            )
            ->join('services as s', 'i.service_id', '=', 's.id')
            ->join('investigation_types as it', 'it.id', '=', 'i.investigation_type_id')
            ->join('institutions as ins', 'ins.id', '=', 'i.institution_id')
            ->where('s.customer_id', '=', $customer_id)
            ->get();

        return response()->json($data);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Investigation;
use App\Models\Project;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

class PaymentController extends Controller
{

    public function investigation_index()
    {
        return view('investigation.payment.index');
    }


    public function investigation_list(Request $request)
    {
        if ($request->ajax()) {
            
            $investigation_id = $request->input('dt_investigation_id');
            
            DB::statement("SET lc_time_names = 'es_ES'");
            
            $data = DB::table('payments as p')
                ->select(
                    'p.id as payment_id',
                    'p.code',
                    'p.datetime',
                    DB::raw('DATE_FORMAT(p.datetime, "%d/%m/%Y %H:%i ") AS datetime2'),
                    'p.amount',
                    DB::raw('CONCAT(c.symbol, " ", FORMAT(p.amount, 0)) AS amount2'),
                    'p.exchange_rate',
                    'p.status',
                    'p.voucher',
                    'p.refund',
                    'p.description',
                    's.id as service_id',
                    'i.id as investigation_id',
                    'c.id as currency_id',
                    'c.name as currency_name',
                    'c.symbol as currency_symbol',
                    'c.country as currency_country',
                    'pty.id as payment_type_id',
                    'pty.name as payment_type_name',
                    'pta.id as payment_tag_id',
                    'pta.name as payment_tag_name'
                )
                ->join('services as s', 's.id', '=', 'p.service_id')
                ->leftJoin('investigations as i', 'i.service_id', '=', 's.id')
                ->leftJoin('currencies as c', 'c.id', '=', 'p.currency_id')
                ->leftJoin('payment_types as pty', 'pty.id', '=', 'p.payment_type_id')
                ->leftJoin('payment_tags as pta', 'pta.id', '=', 'pty.payment_tag_id')
                ->orderBy('p.datetime', 'desc');

                if($investigation_id != "all") {
                    $data = $data->where('i.id', $investigation_id);
                }

                $data->get();
                
            return \Yajra\DataTables\DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
        
        return  response()->json(["status" => false, "message" => 'Error: No se pudo cargar la tabla']);
    }


    public function investigation_store(Request $request)
    {
        // validar documento
        $validator = Validator::make($request->all(), [
            // 'dt-voucher' => 'required|file|mimes:pdf,jpg,png|max:5000', // Valida PDF y tamaño máximo de 2MB
            'dt-voucher' => 'file|mimes:pdf,jpg,png|max:5000', // Valida PDF y tamaño máximo de 2MB
        ], [
            'dt-voucher.file' => 'El archivo PDF es requerido.',
            'dt-voucher.mimes' => 'El archivo debe ser un PDF, JPG o PNG.',
            'dt-voucher.max' => 'El tamaño del archivo no debe superar los 5000 KB.',
        ]);
        // documento inválido
        if ($validator->fails()) {
            return response()->json([
                'status' => 'false', 'message' => $validator->errors(),
            ]);
        }
        
        $customer_id = $request->input('dt-customer_id');
        $investigation_id = $request->input('dt-investigation_id');
        
        $service_id = Investigation::find($investigation_id)->service_id;
        
        // crear registro
        $item = new Payment();
        $item->payment_type_id = $request->input('dt-payment_type_id');
        $item->service_id = $service_id;
        $item->code = $request->input('dt-code');
        
        // validacion si el pago existe
        if ($item->code != null && $item->payment_type_id != 1) {
            if ($this->payment_code_exists($item->payment_type_id, $item->code)) {
                return response()->json(["status" => false, "message" => 'El código de pago ya está siendo utilizado por este medio']);
            }
        }
        
        $item->datetime = $request->input('dt-datetime');
        $item->amount = $request->input('dt-amount');
        $item->currency_id = $request->input('dt-currency_id');
        if ($item->currency_id != '1') {
            $item->exchange_rate = $request->input('dt-exchange_rate');
        }
        
        // validacion si se puede ingresar el monto o no
        $data_validation = $this->get_data_payments($service_id);
        if ($item->amount > $data_validation->amount_payable) {
            return response()->json(["status" => false, "message" => 'El monto ingresado supera el monto total']);
        }
        
        $item->status = $request->input('dt-status');
        $item->description = $request->input('dt-description');
        $item->voucher = '--';
        $item->refund = '--';
        
        // Obtener la fecha y hora actual
        $actual_date = Carbon::now()->format('YmdHis');
        
        // guardar documento si existe
        if ($request->hasFile('dt-voucher')) {
            $folderName = 'customers/' . $customer_id . '/' . 'services/investigations' . '/' . $investigation_id . '/' . 'payments';
            Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local
            
            $file = $request->file('dt-voucher');   // obtenemos el archivo
            $fileExtension = $file->getClientOriginalExtension();
            
            $fileName = $actual_date . '.' . $fileExtension;
            $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)
            
            $filePath = $folderName . '/' . $fileName;  // ruta del archivo
            $item->voucher = $filePath;
        }
        
        // guardar documento si existe
        if ($request->hasFile('dt-refund')) {
            $folderName = 'customers/' . $customer_id . '/' . 'services/investigations' . '/' . $investigation_id . '/' . 'payments';
            Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local
            
            $file = $request->file('dt-refund');   // obtenemos el archivo
            $fileExtension = $file->getClientOriginalExtension();
            
            $fileName = 'refund.' . $fileExtension;
            $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)
            
            $filePath = $folderName . '/' . $fileName;  // ruta del archivo
            $item->refund = $filePath;
        }
        
        // guardar
        if ($item->save()) {
            return response()->json(["status" => true, "message" => 'Registro realizado']);
        } else {
            return response()->json(["status" => false, "message" => 'Registro no realizado']);
        }
    }


    public function investigation_update(Request $request, $payment_id)
    {
        $item = Payment::find($payment_id);

        $firstPaymentTypeId = $item->payment_type_id;
        $firstCode = $item->code;

        $firstAmount = $item->amount;

        // validar existencia del registro
        if (!$item) {
            abort(404);
        } else {
            $customer_id = $request->input('dt-customer_id');
            $investigation_id = $request->input('dt-investigation_id');

            $service_id = Investigation::find($investigation_id)->service_id;

            // recoger datos
            $item->payment_type_id = $request->input('dt-payment_type_id');
            $item->service_id = $service_id;
            $item->code = $request->input('dt-code');
            
            // validacion si el pago existe
            if ($firstPaymentTypeId != $item->payment_type_id || $firstCode != $item->code) {
                if ($this->payment_code_exists($item->payment_type_id, $item->code)) {
                    return response()->json(["status" => false, "message" => 'El código de pago ya está siendo utilizado por este medio']);
                }
            }
            
            $item->datetime = $request->input('dt-datetime');
            $item->amount = $request->input('dt-amount');
            $item->currency_id = $request->input('dt-currency_id');
            if ($item->currency_id != '1') {
                $item->exchange_rate = $request->input('dt-exchange_rate');
            }
            
            // validacion si se puede ingresar el monto o no
            $data_validation = $this->get_data_payments($service_id);
            // si el monto total > monto que se debe pagar + monto anterior
            if ($item->amount > $data_validation->amount_payable + $firstAmount) {
                return response()->json(["status" => false, "message" => 'El monto ingresado supera el monto total']);
            }
            
            $item->status = $request->input('dt-status');
            $item->description = $request->input('dt-description');
            //$item->voucher = '';
            //$item->refund = '';
            
            // Obtener la fecha y hora actual
            $actual_date = Carbon::now()->format('YmdHis');
            
            // guardar documento si existe
            if ($request->hasFile('dt-voucher')) {
                
                // validar documento
                $validator = Validator::make($request->all(), [
                    'dt-voucher' => 'file|mimes:pdf,jpg,png|max:5000', // Valida PDF y tamaño máximo de 2MB
                ], [
                    'dt-voucher.file' => 'El archivo PDF es requerido.',
                    'dt-voucher.mimes' => 'El archivo debe ser un PDF, JPG o PNG.',
                    'dt-voucher.max' => 'El tamaño del archivo no debe superar los 5000 KB.',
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
                
                $folderName = 'customers/' . $customer_id . '/' . 'services/investigations' . '/' . $investigation_id . '/' . 'payments';
                Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local
                
                $file = $request->file('dt-voucher');   // obtenemos el archivo
                $fileExtension = $file->getClientOriginalExtension();
                
                $fileName = $actual_date . '.' . $fileExtension;
                $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)
                
                $filePath = $folderName . '/' . $fileName;  // ruta del archivo
                $item->voucher = $filePath;
            }
            
            
            // guardar documento si existe
            if ($request->hasFile('dt-refund')) {
                
                // validar documento
                $validator = Validator::make($request->all(), [
                    'dt-refund' => 'file|mimes:pdf,jpg,png|max:5000', // Valida PDF y tamaño máximo de 2MB
                ], [
                    'dt-refund.file' => 'El archivo PDF es requerido.',
                    'dt-refund.mimes' => 'El archivo debe ser un PDF, JPG o PNG.',
                    'dt-refund.max' => 'El tamaño del archivo no debe superar los 5000 KB.',
                ]);
                // documento inválido
                if ($validator->fails()) {
                    return response()->json([
                        'status' => 'false', 'message' => $validator->errors(),
                    ]);
                }
                
                $ruta = $item->refund;
                
                $file = storage_path('app/') . $ruta;
                if (File::exists($file)) {
                    File::delete($file);
                }
                
                $folderName = 'customers/' . $customer_id . '/' . 'services/investigations' . '/' . $investigation_id . '/' . 'payments';
                Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local
                
                $file = $request->file('dt-refund');   // obtenemos el archivo
                $fileExtension = $file->getClientOriginalExtension();
                
                $fileName = 'refund.' . $fileExtension;
                $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)
                
                $filePath = $folderName . '/' . $fileName;  // ruta del archivo
                $item->refund = $filePath;
            }
            
            // validar guardado
            if ($item->save()) {
                return response()->json(["status" => true, "message" => 'Registro actualizado']);
            } else {
                return response()->json(["status" => false, "message" => 'Registro no actualizado']);
            }
        }
    }


    public function investigation_destroy($payment_id)
    {
        // Busca el registro por su ID
        $item = Payment::find($payment_id);

        // Verifica si el registro existe
        if (!$item) {
            return response()->json(["status" => false, "message" => 'El registro no existe']);
        }

        // eliminar archivo voucher
        $ruta = $item->voucher;

        $file = storage_path('app/') . $ruta;
        if (File::exists($file)) {
            File::delete($file);
        }

        // eliminar archivo devolucion
        $ruta2 = $item->refund;

        $file2 = storage_path('app/') . $ruta2;
        if (File::exists($file2)) {
            File::delete($file2);
        }

        // Elimina el registro de la base de datos
        if ($item->delete()) {
            return response()->json(["status" => true, "message" => 'El registro fue eliminado']);
        } else {
            return response()->json(["status" => false, "message" => 'El registro no fue eliminado']);
        }
    }

    public function investigation_get_info(Request $request, $investigation_id)
    {
        $data = DB::table('investigations as i')
            ->select(
                'i.id as investigation_id',
                's.id as service_id',
                DB::raw('CONCAT("S/ ", s.amount) AS total_amount'),
                DB::raw('CONCAT("S/ ", SUM(CASE WHEN p.status = "1" THEN p.amount ELSE 0 END)) AS amount_paid'),
                DB::raw('CONCAT("S/ ", (s.amount - SUM(CASE WHEN p.status = "1" THEN p.amount ELSE 0 END))) AS amount_payable'),
                DB::raw('CASE
                WHEN SUM(CASE WHEN p.status = "1" THEN p.amount ELSE 0 END) = s.amount THEN "Pagado"
                WHEN SUM(CASE WHEN p.status = "1" THEN p.amount ELSE 0 END) = 0 THEN "No hay pagos registrados"
                WHEN SUM(CASE WHEN p.status = "1" THEN p.amount ELSE 0 END) != (s.amount - SUM(CASE WHEN p.status = "1" THEN p.amount ELSE 0 END)) THEN "Falta pagar"
                WHEN SUM(CASE WHEN p.status = "1" THEN p.amount ELSE 0 END) = (s.amount - SUM(CASE WHEN p.status = "1" THEN p.amount ELSE 0 END)) THEN CONCAT("S/ ", (s.amount - SUM(CASE WHEN p.status = "1" THEN p.amount ELSE 0 END)))
                ELSE "Hay una incongruencia en los pagos"
            END AS status')
            )
            ->join('services as s', 'i.service_id', '=', 's.id')
            ->leftJoin('payments as p', 's.id', '=', 'p.service_id')
            ->where('i.id', $investigation_id)
            ->groupBy('i.id', 's.id', 's.amount')
            ->first();

        return response()->json($data);
    }

    // ------------------------------------------------------------------------------------------------

    public function project_index()
    {
        return view('project.payment.index');
    }

    public function project_list(Request $request)
    {
        if ($request->ajax()) {

            $project_id = $request->input('dt_project_id');

            DB::statement("SET lc_time_names = 'es_ES'");

            $data = DB::table('payments as pa')
                ->select(
                    'pa.id as payment_id',
                    'pa.code',
                    DB::raw('COALESCE(pa.invoice_number, "--") AS invoice_number'),
                    'pa.datetime',
                    DB::raw('DATE_FORMAT(pa.datetime, "%d/%m/%Y %H:%i ") AS datetime2'),
                    DB::raw('CONCAT(cu.symbol, " ", FORMAT(pa.amount, 0)) AS amount2'),
                    'pa.amount',
                    'pa.exchange_rate',
                    'pa.status',
                    'pa.voucher',
                    'pa.refund',
                    'pa.description',
                    'se.id as service_id',
                    'pr.id as project_id',
                    'cu.id as currency_id',
                    'cu.name as currency_name',
                    'cu.symbol as currency_symbol',
                    'cu.country as currency_country',
                    'pty.id as payment_type_id',
                    'pty.name as payment_type_name',
                    'pta.id as payment_tag_id',
                    'pta.name as payment_tag_name'
                )
                ->join('services as se', 'se.id', '=', 'pa.service_id')
                ->join('projects as pr', 'pr.service_id', '=', 'se.id')
                ->join('currencies as cu', 'cu.id', '=', 'pa.currency_id')
                ->join('payment_types as pty', 'pty.id', '=', 'pa.payment_type_id')
                ->join('payment_tags as pta', 'pta.id', '=', 'pty.payment_tag_id')
                ->where('pr.id', $project_id)
                ->get();

            return \Yajra\DataTables\DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }

        return  response()->json(["status" => false, "message" => 'Error: No se pudo cargar la tabla']);
    }


    public function project_store(Request $request)
    {
        // validar documento
        $validator = Validator::make($request->all(), [
            'dt-voucher' => 'file|mimes:pdf,jpg,png|max:5000', // Valida PDF y tamaño máximo de 2MB
        ], [
            'dt-voucher.file' => 'El archivo PDF es requerido.',
            'dt-voucher.mimes' => 'El archivo debe ser un PDF, JPG o PNG.',
            'dt-voucher.max' => 'El tamaño del archivo no debe superar los 5000 KB.',
        ]);
        // documento inválido
        if ($validator->fails()) {
            return response()->json([
                'status' => 'false', 'message' => $validator->errors(),
            ]);
        }

        $customer_id = $request->input('dt-customer_id');
        $project_id = $request->input('dt-project_id');

        $service_id = Project::find($project_id)->service_id;

        // crear registro
        $item = new Payment();
        $item->payment_type_id = $request->input('dt-payment_type_id');
        $item->service_id = $service_id;
        $item->code = $request->input('dt-code');
        $item->invoice_number = $request->input('dt-invoice_number');

        // validacion si el pago existe
        if ($this->payment_code_exists($item->payment_type_id, $item->code)) {
            return response()->json(["status" => false, "message" => 'El código de pago ya está siendo utilizado por este medio']);
        }

        $item->datetime = $request->input('dt-datetime');
        $item->amount = $request->input('dt-amount');
        $item->currency_id = $request->input('dt-currency_id');
        if ($item->currency_id != '1') {
            $item->exchange_rate = $request->input('dt-exchange_rate');
        }

        // validacion si se puede ingresar el monto o no
        $data_validation = $this->get_data_payments($service_id);
        if ($item->amount > $data_validation->amount_payable) {
            return response()->json(["status" => false, "message" => 'El monto ingresado supera el monto total']);
        }

        $item->status = $request->input('dt-status');
        $item->voucher = '--';
        $item->refund = '--';

        // Obtener la fecha y hora actual
        $actual_date = Carbon::now()->format('YmdHis');

        // guardar documento si existe
        if ($request->hasFile('dt-voucher')) {
            $folderName = 'customers/' . $customer_id . '/' . 'services/projects' . '/' . $project_id . '/' . 'payments';
            Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local

            $file = $request->file('dt-voucher');   // obtenemos el archivo
            $fileExtension = $file->getClientOriginalExtension();

            $fileName = $actual_date . '.' . $fileExtension;
            $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)

            $filePath = $folderName . '/' . $fileName;  // ruta del archivo
            $item->voucher = $filePath;
        }

        // guardar documento si existe
        if ($request->hasFile('dt-refund')) {
            $folderName = 'customers/' . $customer_id . '/' . 'services/projects' . '/' . $project_id . '/' . 'payments';
            Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local

            $file = $request->file('dt-refund');   // obtenemos el archivo
            $fileExtension = $file->getClientOriginalExtension();

            $fileName = 'refund.' . $fileExtension;
            $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)

            $filePath = $folderName . '/' . $fileName;  // ruta del archivo
            $item->refund = $filePath;
        }

        // guardar
        if ($item->save()) {
            return response()->json(["status" => true, "message" => 'Registro realizado']);
        } else {
            return response()->json(["status" => false, "message" => 'Registro no realizado']);
        }
    }


    public function project_update(Request $request, $payment_id)
    {
        $item = Payment::find($payment_id);

        $firstPaymentTypeId = $item->payment_type_id;
        $firstCode = $item->code;

        $firstAmount = $item->amount;

        // validar existencia del registro
        if (!$item) {
            abort(404);
        } else {
            $customer_id = $request->input('dt-customer_id');
            $project_id = $request->input('dt-project_id');

            $service_id = Project::find($project_id)->service_id;

            // recoger datos
            $item->payment_type_id = $request->input('dt-payment_type_id');
            $item->service_id = $service_id;
            $item->code = $request->input('dt-code');
            $item->invoice_number = $request->input('dt-invoice_number');

            // validacion si el pago existe
            if ($firstPaymentTypeId != $item->payment_type_id || $firstCode != $item->code) {
                if ($this->payment_code_exists($item->payment_type_id, $item->code)) {
                    return response()->json(["status" => false, "message" => 'El código de pago ya está siendo utilizado por este medio']);
                }
            }

            $item->datetime = $request->input('dt-datetime');
            $item->amount = $request->input('dt-amount');
            $item->currency_id = $request->input('dt-currency_id');
            if ($item->currency_id != '1') {
                $item->exchange_rate = $request->input('dt-exchange_rate');
            }

            // validacion si se puede ingresar el monto o no
            $data_validation = $this->get_data_payments($service_id);
            // si el monto total > monto que se debe pagar + monto anterior
            if ($item->amount > $data_validation->amount_payable + $firstAmount) {
                return response()->json(["status" => false, "message" => 'El monto ingresado supera el monto total']);
            }

            $item->status = $request->input('dt-status');
            $item->description = $request->input('dt-description');
            //$item->voucher = '';

            // Obtener la fecha y hora actual
            $actual_date = Carbon::now()->format('YmdHis');

            // guardar documento si existe
            if ($request->hasFile('dt-voucher')) {

                // validar documento
                $validator = Validator::make($request->all(), [
                    'dt-voucher' => 'file|mimes:pdf,jpg,png|max:5000', // Valida PDF y tamaño máximo de 2MB
                ], [
                    'dt-voucher.file' => 'El archivo PDF es requerido.',
                    'dt-voucher.mimes' => 'El archivo debe ser un PDF, JPG o PNG.',
                    'dt-voucher.max' => 'El tamaño del archivo no debe superar los 5000 KB.',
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

                $folderName = 'customers/' . $customer_id . '/' . 'services/projects' . '/' . $project_id . '/' . 'payments';
                Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local

                $file = $request->file('dt-voucher');   // obtenemos el archivo
                $fileExtension = $file->getClientOriginalExtension();

                $fileName = $actual_date . '.' . $fileExtension;
                $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)

                $filePath = $folderName . '/' . $fileName;  // ruta del archivo
                $item->voucher = $filePath;
            }


            // guardar documento si existe
            if ($request->hasFile('dt-refund')) {

                // validar documento
                $validator = Validator::make($request->all(), [
                    'dt-refund' => 'file|mimes:pdf,jpg,png|max:5000', // Valida PDF y tamaño máximo de 2MB
                ], [
                    'dt-refund.file' => 'El archivo PDF es requerido.',
                    'dt-refund.mimes' => 'El archivo debe ser un PDF, JPG o PNG.',
                    'dt-refund.max' => 'El tamaño del archivo no debe superar los 5000 KB.',
                ]);
                // documento inválido
                if ($validator->fails()) {
                    return response()->json([
                        'status' => 'false', 'message' => $validator->errors(),
                    ]);
                }

                $ruta = $item->refund;

                $file = storage_path('app/') . $ruta;
                if (File::exists($file)) {
                    File::delete($file);
                }

                $folderName = 'customers/' . $customer_id . '/' . 'services/projects' . '/' . $project_id . '/' . 'payments';
                Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local

                $file = $request->file('dt-refund');   // obtenemos el archivo
                $fileExtension = $file->getClientOriginalExtension();

                $fileName = 'refund.' . $fileExtension;
                $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)

                $filePath = $folderName . '/' . $fileName;  // ruta del archivo
                $item->refund = $filePath;
            }

            // validar guardado
            if ($item->save()) {
                return response()->json(["status" => true, "message" => 'Registro actualizado']);
            } else {
                return response()->json(["status" => false, "message" => 'Registro no actualizado']);
            }
        }
    }


    public function project_destroy($payment_id)
    {
        // Busca el registro por su ID
        $item = Payment::find($payment_id);
        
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
        
        // eliminar archivo devolucion
        $ruta2 = $item->refund;
        
        $file2 = storage_path('app/') . $ruta2;
        if (File::exists($file2)) {
            File::delete($file2);
        }
        
        // Elimina el registro de la base de datos
        if ($item->delete()) {
            return response()->json(["status" => true, "message" => 'El registro fue eliminado']);
        } else {
            return response()->json(["status" => false, "message" => 'El registro no fue eliminado']);
        }
    }


    public function project_get_info(Request $request, $project_id)
    {
        $data = DB::table('projects as pr')
            ->select(
                'pr.id AS project_id',
                's.id AS service_id',
                DB::raw('CONCAT("S/ ", s.amount) AS total_amount'),
                DB::raw('CONCAT("S/ ", SUM(CASE WHEN pa.status = "1" THEN pa.amount ELSE 0 END)) AS amount_paid'),
                DB::raw('CONCAT("S/ ", (s.amount - SUM(CASE WHEN pa.status = "1" THEN pa.amount ELSE 0 END))) AS amount_payable'),
                DB::raw('CASE
                    WHEN SUM(CASE WHEN pa.status = "1" THEN pa.amount ELSE 0 END) = s.amount THEN "Pagado"
                    WHEN SUM(CASE WHEN pa.status = "1" THEN pa.amount ELSE 0 END) = 0 THEN "No hay pagos registrados"
                    WHEN SUM(CASE WHEN pa.status = "1" THEN pa.amount ELSE 0 END) != (s.amount - SUM(CASE WHEN pa.status = "1" THEN pa.amount ELSE 0 END)) THEN "Falta pagar"
                    WHEN SUM(CASE WHEN pa.status = "1" THEN pa.amount ELSE 0 END) = (s.amount - SUM(CASE WHEN pa.status = "1" THEN pa.amount ELSE 0 END)) THEN CONCAT("S/ ", (s.amount - SUM(CASE WHEN pa.status = "1" THEN pa.amount ELSE 0 END)))
                    ELSE "Hay una incongruencia en los pagos"
                END AS status')
            )
            ->join('services as s', 'pr.service_id', '=', 's.id')
            ->leftJoin('payments as pa', 's.id', '=', 'pa.service_id')
            ->where('pr.id', $project_id)
            ->groupBy('pr.id', 's.id', 's.amount')
            ->first();

        return response()->json($data);
    }

    // ------------------------------------------------------------------------------------------------

    public function viewFile($payment_id)
    {
        $item = Payment::find($payment_id);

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

    public function viewFile2($payment_id)
    {
        $item = Payment::find($payment_id);

        $file = storage_path('app/') . $item->refund;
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

    public function get_data_payments($service_id)
    {
        // logica para retornar un true or false si se acepta el pago comparando lo que se ha pagado
        $data = DB::table('services as s')
            ->select(
                's.id as service_id',
                's.amount as total_amount',
                DB::raw('SUM(CASE WHEN p.status = "1" THEN p.amount ELSE 0 END) as amount_paid'),
                DB::raw('(s.amount - SUM(CASE WHEN p.status = "1" THEN p.amount ELSE 0 END)) as amount_payable')
            )
            ->leftJoin('payments as p', 's.id', '=', 'p.service_id')
            ->where('s.id', $service_id)
            ->groupBy('s.id', 's.amount')
            ->first();
        return $data;
    }

    public function payment_code_exists($payment_type_id, $code)
    {
        $validation = Payment::where('code', '=', $code)
            ->where('payment_type_id', '=', $payment_type_id)
            ->first();
        if ($validation) {
            return true;
        } else {
            return false;
        }
    }
}

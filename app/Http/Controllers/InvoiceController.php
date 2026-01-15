<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

/**
 * Class InvoiceController
 * @package App\Http\Controllers
 */
class InvoiceController extends Controller
{

    public function list(Request $request)
    {
        if ($request->ajax()) {

            $project_id = $request->input('dt_project_id');

            DB::statement("SET lc_time_names = 'es_ES'");

            $data = DB::table('invoices as inv')
                ->select(
                    'pro.id as project_id',
                    'inv.id as invoice_id',
                    'inv.code',
                    'inv.amount',
                    'inv.exchange_rate',
                    'inv.delivery_date',
                    'inv.expiration_date',
                    'inv.amount_paid',
                    DB::raw('COALESCE(inv.deduction_amount, 0) as deduction_amount'),
                    DB::raw('COALESCE(inv.retention_amount, 0) as retention_amount'),
                    'inv.link',
                    'cur.id as currency_id',
                    'cur.name as currency_name',
                    'cur.symbol as currency_symbol'
                )
                ->join('projects as pro', 'inv.project_id', '=', 'pro.id')
                ->join('currencies as cur', 'inv.currency_id', '=', 'cur.id')
                ->where('pro.id', '=', $project_id)
                ->get();

            return \Yajra\DataTables\DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }

        return  response()->json(["status" => false, "message" => 'Error: No se pudo cargar la tabla']);
    }


    public function store(Request $request)
    {
        $project_id = $request->input('dt-project_id');
        $service_id = Project::find($project_id)->service_id;
        $customer_id = Service::find($service_id)->customer_id;

        $code = $request->input('dt-code2');

        // crear registro
        $item = new Invoice();
        $item->project_id = $request->input('dt-project_id');
        $item->code = $request->input('dt-code2');
        $item->amount = $request->input('dt-amount2');
        $item->currency_id = $request->input('dt-currency_id2');
        if ($item->currency_id != '1') {
            $item->exchange_rate = $request->input('dt-exchange_rate2');
        }
        $item->delivery_date = $request->input('dt-delivery_date');
        $item->expiration_date = $request->input('dt-expiration_date');
        $item->amount_paid = $request->input('dt-amount_paid');
        $item->deduction_amount = $request->input('dt-deduction_amount');
        $item->retention_amount = $request->input('dt-retention_amount');
        $item->link = '--';

        // guardar documento si existe
        if ($request->hasFile('dt-link')) {

            // validar documento
            $validator = Validator::make($request->all(), [
                'dt-link' => 'file|mimes:pdf,jpg,png|max:500', // Valida PDF y tamaño máximo de 2MB
            ], [
                'dt-link.file' => 'El archivo PDF es requerido.',
                'dt-link.mimes' => 'El archivo debe ser un PDF, JPG o PNG.',
                'dt-link.max' => 'El tamaño del archivo no debe superar los 500 KB.',
            ]);
            // documento inválido
            if ($validator->fails()) {
                return response()->json([
                    'status' => 'false', 'message' => $validator->errors(),
                ]);
            }

            $folderName = 'customers/' . $customer_id . '/' . 'services/projects' . '/' . $project_id . '/' . 'invoices';
            Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local

            $file = $request->file('dt-link');   // obtenemos el archivo
            $fileExtension = $file->getClientOriginalExtension();

            $fileName = $code . '.' . $fileExtension;
            $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)

            $filePath = $folderName . '/' . $fileName;  // ruta del archivo
            $item->link = $filePath;
        }


        // guardar
        if ($item->save()) {
            return response()->json(["status" => true, "message" => 'Registro realizado']);
        } else {
            return response()->json(["status" => false, "message" => 'Registro no realizado']);
        }
    }


    public function update(Request $request, $invoice_id)
    {
        $project_id = $request->input('dt-project_id');
        $service_id = Project::find($project_id)->service_id;
        $customer_id = Service::find($service_id)->customer_id;

        $code = $request->input('dt-code2');

        $item = Invoice::find($invoice_id);

        // validar existencia del registro
        if (!$item) {
            abort(404);
        } else {

            $item->project_id = $request->input('dt-project_id');
            $item->code = $request->input('dt-code2');
            $item->amount = $request->input('dt-amount2');
            $item->currency_id = $request->input('dt-currency_id2');
            if ($item->currency_id != '1') {
                $item->exchange_rate = $request->input('dt-exchange_rate2');
            }
            $item->delivery_date = $request->input('dt-delivery_date');
            $item->expiration_date = $request->input('dt-expiration_date');
            $item->amount_paid = $request->input('dt-amount_paid');
            $item->deduction_amount = $request->input('dt-deduction_amount');
            $item->retention_amount = $request->input('dt-retention_amount');

            // guardar documento si existe
            if ($request->hasFile('dt-link')) {

                // validar documento
                $validator = Validator::make($request->all(), [
                    'dt-link' => 'required|file|mimes:pdf,jpg,png|max:500', // Valida PDF y tamaño máximo de 2MB
                ], [
                    'dt-link.file' => 'El archivo PDF es requerido.',
                    'dt-link.mimes' => 'El archivo debe ser un PDF, JPG o PNG.',
                    'dt-link.max' => 'El tamaño del archivo no debe superar los 500 KB.',
                ]);
                // documento inválido
                if ($validator->fails()) {
                    return response()->json([
                        'status' => 'false', 'message' => $validator->errors(),
                    ]);
                }

                $ruta = $item->link;

                $file = storage_path('app/') . $ruta;
                if (File::exists($file)) {
                    File::delete($file);
                }

                $folderName = 'customers/' . $customer_id . '/' . 'services/projects' . '/' . $project_id . '/' . 'invoices';
                Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local

                $file = $request->file('dt-link');   // obtenemos el archivo
                $fileExtension = $file->getClientOriginalExtension();

                $fileName = $code . '.' . $fileExtension;
                $file->storeAs($folderName, $fileName);  // guardado (ruta,nombre del archivo)

                $filePath = $folderName . '/' . $fileName;  // ruta del archivo
                $item->link = $filePath;
            }

            // validar guardado
            if ($item->save()) {
                return response()->json(["status" => true, "message" => 'Registro actualizado']);
            } else {
                return response()->json(["status" => false, "message" => 'Registro no actualizado']);
            }
        }
    }

    public function destroy($invoice_id)
    {
        // Busca el registro por su ID
        $item = Invoice::find($invoice_id);

        // Verifica si el registro existe
        if (!$item) {
            return response()->json(["status" => false, "message" => 'El registro no existe']);
        }

        // eliminar archivo
        $ruta = $item->link;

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

    public function viewFileInvoice($invoice_id)
    {
        $item = Invoice::find($invoice_id);

        $file = storage_path('app/') . $item->link;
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

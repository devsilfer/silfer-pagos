<?php

namespace App\Http\Controllers;

use App\Models\Deliverable;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

/**
 * Class DeliverableController
 * @package App\Http\Controllers
 */
class DeliverableController extends Controller
{
    public function list(Request $request)
    {
        if ($request->ajax()) {

            $project_id = $request->input('dt_project_id');

            DB::statement("SET lc_time_names = 'es_ES'");

            $data = DB::table('deliverables as del')
                ->select(
                    'pro.id as project_id',
                    'del.id as deliverable_id',
                    'del.name',
                    'del.due_date',
                    'del.percentage',
                    'del.link'
                )
                ->join('projects as pro', 'del.project_id', '=', 'pro.id')
                ->where('pro.id', '=', $project_id)
                ->orderBy("del.due_date", "asc")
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

        // crear registro
        $item = new Deliverable();
        $item->project_id = $request->input('dt-project_id');
        $item->name = $request->input('dt-deliverable_name');
        $item->percentage = $request->input('dt-deliverable_percentage');
        $item->due_date = $request->input('dt-deliverable_due_date');
        $item->link = '--';

        // Obtener la fecha y hora actual
        $actual_date = Carbon::now()->format('YmdHis');

        // guardar documento si existe
        if ($request->hasFile('dt-deliverable_link')) {

            // validar documento
            $validator = Validator::make($request->all(), [
                'dt-deliverable_link' => 'file|mimes:pdf,jpg,png|max:3000', // Valida PDF y tamaño máximo de 2MB
            ], [
                'dt-deliverable_link.file' => 'El archivo PDF es requerido.',
                'dt-deliverable_link.mimes' => 'El archivo debe ser un PDF, JPG o PNG.',
                'dt-deliverable_link.max' => 'El tamaño del archivo no debe superar los 3000 KB.',
            ]);
            // documento inválido
            if ($validator->fails()) {
                return response()->json([
                    'status' => 'false', 'message' => $validator->errors(),
                ]);
            }

            $folderName = 'customers/' . $customer_id . '/' . 'services/projects' . '/' . $project_id . '/' . 'deliverables';
            Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local

            $file = $request->file('dt-deliverable_link');   // obtenemos el archivo
            $fileExtension = $file->getClientOriginalExtension();

            $fileName = $actual_date . '.' . $fileExtension;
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


    public function update(Request $request, $deliverable_id)
    {
        $project_id = $request->input('dt-project_id');
        $service_id = Project::find($project_id)->service_id;
        $customer_id = Service::find($service_id)->customer_id;

        $item = Deliverable::find($deliverable_id);

        // validar existencia del registro
        if (!$item) {
            abort(404);
        } else {

            $item->project_id = $request->input('dt-project_id');
            $item->name = $request->input('dt-deliverable_name');
            $item->percentage = $request->input('dt-deliverable_percentage');
            $item->due_date = $request->input('dt-deliverable_due_date');
            $item->link = '--';

            // Obtener la fecha y hora actual
            $actual_date = Carbon::now()->format('YmdHis');

            // guardar documento si existe
            if ($request->hasFile('dt-deliverable_link')) {

                // validar documento
                $validator = Validator::make($request->all(), [
                    'dt-deliverable_link' => 'required|file|mimes:pdf,jpg,png|max:500', // Valida PDF y tamaño máximo de 2MB
                ], [
                    'dt-deliverable_link.file' => 'El archivo PDF es requerido.',
                    'dt-deliverable_link.mimes' => 'El archivo debe ser un PDF, JPG o PNG.',
                    'dt-deliverable_link.max' => 'El tamaño del archivo no debe superar los 500 KB.',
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

                $folderName = 'customers/' . $customer_id . '/' . 'services/projects' . '/' . $project_id . '/' . 'deliverables';
                Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local

                $file = $request->file('dt-deliverable_link');   // obtenemos el archivo
                $fileExtension = $file->getClientOriginalExtension();

                $fileName = $actual_date . '.' . $fileExtension;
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

    public function destroy($deliverable_id)
    {
        // Busca el registro por su ID
        $item = Deliverable::find($deliverable_id);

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

    public function viewFileDeliverable($deliverable_id)
    {
        $item = Deliverable::find($deliverable_id);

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

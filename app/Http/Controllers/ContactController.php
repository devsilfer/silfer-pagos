<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use \Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * Class ContactController
 * @package App\Http\Controllers
 */
class ContactController extends Controller
{

    public function index()
    {
        return view('crm.contact.index');
    }


    public function list_person(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('contacts as co')
                ->leftJoin('customers as cu', 'cu.contact_id', '=', 'co.id')
                ->leftJoin('contact_means as cm', 'cm.id', '=', 'co.contact_mean_id')
                ->leftJoin('ubigeos as u', 'u.id', '=', 'co.ubigeo_id')
                ->where('co.is_company', '=', 0)
                ->where('co.id', '!=', 1)
                ->select(
                    DB::raw('COALESCE(cu.id, 0) as customer_id'),
                    'co.id as contact_id',
                    'co.email',
                    DB::raw('CONCAT(co.identification_type, " - ", COALESCE(co.identification_number, "---")) as identificacion'),
                    'co.identification_type',
                    'co.identification_number',
                    DB::raw('CONCAT(co.lastname, ", ", co.firstname) as contacto'),
                    'co.firstname',
                    'co.lastname',
                    'co.phone1',
                    'co.genre',
                    'co.birthday',
                    'cm.id as contact_mean_id',
                    'cm.name as contact_mean_name',
                    DB::raw('DATE_FORMAT(co.birthday, "%d/%m/%Y") AS birthday2'),
                    'co.address',
                    DB::raw('CONCAT(u.departamento, "-", u.provincia, "-", u.distrito) as ubigeo'),
                    DB::raw('SUBSTRING(u.id, 1, 2) AS iddepartamento'),
                    'u.departamento',
                    DB::raw('SUBSTRING(u.id, 3, 2) AS idprovincia'),
                    'u.provincia',
                    DB::raw('SUBSTRING(u.id, 5, 2) AS iddistrito'),
                    'u.distrito',
                    'co.ubigeo_id',
                    'co.is_company',
                    'co.description'
                )
                ->orderBy('co.lastname', 'ASC')
                ->get();

            return \Yajra\DataTables\DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }

        return  response()->json(["status" => false, "message" => 'Error: No se pudo cargar la tabla']);
    }


    public function list_company(Request $request)
    {
        DB::statement("SET lc_time_names = 'es_ES'");
        
        if ($request->ajax()) {
            $data = DB::table('contacts as co')
            ->leftJoin('customers as cu', 'cu.contact_id', '=', 'co.id')
            ->leftJoin('contact_means as cm', 'cm.id', '=', 'co.contact_mean_id')
            ->join('ubigeos as u', 'u.id', '=', 'co.ubigeo_id')
            ->where('co.is_company', '=', 1)
            ->where('co.id', '!=', 1)
            ->select(
                DB::raw('COALESCE(cu.id, 0) as customer_id'),
                'co.id as contact_id',
                'co.vat',
                'co.company_name',
                'co.company_abbreviation',
                DB::raw('CONCAT(co.identification_type, " - ", co.identification_number) as identificacion'),
                'co.identification_type',
                'co.identification_number',
                DB::raw('CONCAT(co.lastname, ", ", co.firstname) as contacto'),
                'co.firstname',
                'co.lastname',
                'co.email',
                'co.phone1',
                'co.address',
                'cm.id as contact_mean_id',
                'cm.name as contact_mean_name',
                DB::raw('CONCAT(u.departamento, "-", u.provincia, "-", u.distrito) as ubigeo'),
                DB::raw('SUBSTRING(u.id, 1, 2) AS iddepartamento'),
                'u.departamento',
                DB::raw('SUBSTRING(u.id, 3, 2) AS idprovincia'),
                'u.provincia',
                DB::raw('SUBSTRING(u.id, 5, 2) AS iddistrito'),
                'u.distrito',
                'co.ubigeo_id',
                'co.is_company',
                'co.description'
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
            'dt-email' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "errors" => $validator->errors()
            ]);
        }

        // crear item
        $item = new Contact();
        $item->email = $request->input('dt-email');
        $item->identification_type = $request->input('dt-identification_type');
        $item->identification_number = $request->input('dt-identification_number');
        $item->firstname = $request->input('dt-firstname');
        $item->lastname = $request->input('dt-lastname');
        $item->phone1 = $request->input('dt-phone1');
        $item->genre = $request->input('dt-genre');
        $item->birthday = $request->input('dt-birthday');
        $item->address = $request->input('dt-address');
        $item->contact_mean_id = $request->input('dt-contact_mean_id');
        $item->description = $request->input('dt-description');
        $item->is_company = $request->input('dt-is_company');
        $item->vat = $request->input('dt-vat');
        $item->company_name = $request->input('dt-company_name');
        $item->company_abbreviation = $request->input('dt-company_abbreviation');
        $item->ubigeo_id = $request->input('dt-departamento') . $request->input('dt-provincia') . $request->input('dt-distrito');


        // Guarda el nuevo registro en la base de datos
        if ($item->save()) {

            // validar si el contacto tiene usuario
            $contact_id = $item->id;

            $contact_customer = Customer::where('contact_id', '=', $contact_id)->first();
            if ($contact_customer) {
                return response()->json(["status" => false, "message" => 'El contacto ya tiene una cuenta de usuario']);
            }

            if($request->input('dt-is_customer') == 1)
            {
                $item2 = new Customer();
                $item2->contact_id = $item->id;
                $item2->registration_date = Carbon::now();

                if ($item2->save()) {
                    return response()->json(["status" => true, "message" => 'Registro realizado']);
                } else {
                    return response()->json(["status" => false, "message" => 'Registro no realizado']);
                }
            } else {
                return response()->json(["status" => true, "message" => 'Registro realizado']);
            }

        } else {
            return response()->json(["status" => false, "message" => 'Registro no realizado']);
        }
    }


    public function update(Request $request)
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

        $contact_id = $request->input('dt-contact_id');

        // validaciones
        if ($contact_id == '1') {
            return response()->json(["status" => false, "message" => 'No se puede actualizar la cuenta de administrador']);
        }

        $item = Contact::find($contact_id);

        if (!$item) {
            abort(404); // Manejo de error si no se encuentra el registro
        } else {
            $item->email = $request->input('dt-email');
            $item->identification_type = $request->input('dt-identification_type');
            $item->identification_number = $request->input('dt-identification_number');
            $item->firstname = $request->input('dt-firstname');
            $item->lastname = $request->input('dt-lastname');
            $item->phone1 = $request->input('dt-phone1');
            $item->genre = $request->input('dt-genre');
            $item->birthday = $request->input('dt-birthday');
            $item->address = $request->input('dt-address');
            $item->contact_mean_id = $request->input('dt-contact_mean_id');
            $item->description = $request->input('dt-description');
            $item->is_company = $request->input('dt-is_company');
            $item->vat = $request->input('dt-vat');
            $item->company_name = $request->input('dt-company_name');
            $item->company_abbreviation = $request->input('dt-company_abbreviation');
            $item->ubigeo_id = $request->input('dt-departamento') . $request->input('dt-provincia') . $request->input('dt-distrito');


            if ($item->save()) {

                if($request->input('dt-is_customer') == 1)
                {
                    $contact_customer = Customer::where('contact_id', '=', $contact_id)->first();
                    if ($contact_customer) {
                        return response()->json(["status" => true, "message" => 'Registro actualizado']);
                    } else {
                        $item2 = new Customer();
                        $item2->contact_id = $item->id;
                        $item2->registration_date = Carbon::now();

                        if ($item2->save()) {
                            return response()->json(["status" => true, "message" => 'Registro actualizado']);
                        } else {
                            return response()->json(["status" => false, "message" => 'Registro no actualizado']);
                        }
                    }
                } else if ($request->input('dt-is_customer') == 0)
                {
                    $contact_customer = Customer::where('contact_id', '=', $contact_id)->first();
                    if ($contact_customer) {
                        $item2 = Customer::find($request->input('dt-customer_id'));

                        if ($item2->delete()) {
                            return response()->json(["status" => true, "message" => 'Registro actualizado']);
                        } else {
                            return response()->json(["status" => false, "message" => 'Registro no actualizado']);
                        }
                    } else {
                        return response()->json(["status" => true, "message" => 'Registro actualizado']);
                    }
                }

            } else {
                return response()->json(["status" => false, "message" => 'Registro no actualizado']);
            }
        }
    }


    public function destroy($id)
    {
        // Busca el registro por su ID
        $item = Contact::find($id);

        // Verifica si el registro existe
        if (!$item) {
            return response()->json(["status" => false, "message" => 'El registro no existe']);
        }

        // validaciones
        if ($id == '1') {
            return response()->json(["status" => false, "message" => 'No se puede borrar la cuenta de administrador']);
        }
        $user = Auth::user();
        if ($user->contact_id == $id) {
            return response()->json(["status" => false, "message" => 'Estás usando el usuario']);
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
        $data = Contact::all();
        return response()->json($data);
    }

    public function get_all_no_user(Request $request)
    {
        // if ($request->ajax()) {
        $data = Contact::leftJoin('users', 'contacts.id', '=', 'users.contact_id')
            ->whereNull('users.id')
            ->select('contacts.*')
            ->get();
        return response()->json($data);
        // }
        // return  response()->json(["status" => false, "message" => 'Error en request']);
    }
}

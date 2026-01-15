<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Class CustomerController
 * @package App\Http\Controllers
 */
class CustomerController extends Controller
{

    public function get_all(Request $request)
    {
        $data = DB::table('customers as cu')
        ->select(
            'cu.id as customer_id', 
            'cu.registration_date', 
            'co.id as contact_id', 
            'co.email', 
            'co.identification_type', 
            'co.identification_number', 
            DB::raw('CONCAT(co.lastname, " ", co.firstname) as customer_name'),
            'co.firstname', 
            'co.lastname', 
            'co.phone1', 
            'co.genre', 
            'co.birthday', 
            'co.address', 
            'co.is_company', 
            'co.vat', 
            'co.company_name', 
            'co.company_abbreviation', 
            'co.ubigeo_id')
        ->join('contacts as co', 'cu.contact_id', '=', 'co.id')
        ->orderBy('co.lastname')
        ->get();
        return response()->json($data);
    }

    public function get_all_comisionistas(Request $request)
    {
        $data = DB::table('payouts as pou')
        ->join('contacts as co', 'co.id', '=', 'pou.contact_id')
        ->select(DB::raw(
            'DISTINCT co.id as contact_id, 
                    co.firstname, 
                    co.lastname, 
                    co.identification_type, 
                    co.identification_number, CONCAT(co.lastname, " ", co.firstname) as customer_name'))
        ->get();
        
        return response()->json($data);
    }

}

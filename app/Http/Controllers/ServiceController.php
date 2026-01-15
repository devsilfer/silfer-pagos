<?php

namespace App\Http\Controllers;

use App\Models\Investigation;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;


class ServiceController extends Controller
{
    public function get_all_by_customer_id(Request $request, $customer_id)
    {
        DB::statement("SET lc_time_names = 'es_ES'");
        
        $data = DB::table('services as s')
            ->select(
                's.id as service_id',
                's.customer_id',
                DB::raw("DATE_FORMAT(s.start_date, '%d-%M-%Y') as service_start_date"),
                
                // Campos para proyectos
                DB::raw("COALESCE(p.id, 0) as project_id"),
                'p.name as project_name',
                
                // Campos para investigaciones
                DB::raw("COALESCE(i.id, 0) as investigation_id"),
                'it.name as investigation_type_name'
            )
            ->leftJoin('projects as p', 'p.service_id', '=', 's.id')
            ->leftJoin('investigations as i', 'i.service_id', '=', 's.id')
            ->leftJoin('investigation_types as it', 'it.id', '=', 'i.investigation_type_id')
            ->where('s.customer_id', '=', $customer_id)
        ->get();
        
        return response()->json($data);
    }
    
}

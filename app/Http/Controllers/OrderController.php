<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Class OrderController
 * @package App\Http\Controllers
 */
class OrderController extends Controller
{

    public function list(Request $request)
    {
        if ($request->ajax()) {

            $project_id = $request->input('dt_project_id');

            DB::statement("SET lc_time_names = 'es_ES'");

            $data = DB::table('orders as o')
            ->select(
                'o.id as order_id',
                'o.code',
                'o.date',
                'o.link',
                'p.id as project_id'
            )
            ->join('projects as p', 'o.project_id', '=', 'p.id')
            ->where('p.id','=', $project_id)
            ->get();

            return \Yajra\DataTables\DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }

        return  response()->json(["status" => false, "message" => 'Error: No se pudo cargar la tabla']);
    }

}

<?php

namespace App\Http\Controllers\reportes;

use App\Http\Controllers\Controller;
use App\Models\Career;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class InvestigationRController extends Controller
{
    public function index()
    {
        return view('investigation.report.index');
    }

    public function index_details()
    {
        return view('investigation.report_detail.index');
    }

    public function total_investigations($year, $month1, $month2)
    {
        $data = DB::table('investigations')
            ->select(DB::raw('COUNT(*) AS total'))
            ->whereYear('created_at', $year)
            ->whereBetween(DB::raw('MONTH(created_at)'), [$month1, $month2])
            ->get();

        return  response()->json(["data" => $data]);
    }

    public function total_new_customers($year, $month1, $month2)
    {
        $data = DB::table('customers')
            ->select(DB::raw('COUNT(*) AS total'))
            ->whereYear('registration_date', $year)
            ->whereBetween(DB::raw('MONTH(registration_date)'), [$month1, $month2])
            ->get();

        return  response()->json(["data" => $data]);
    }

    public function total_investigation_sales($year, $month1, $month2)
    {
        $data = DB::table('investigations AS inv')
            ->select(
                DB::raw('SUM(CASE WHEN paym.status = "1" THEN paym.amount ELSE 0 END) AS total')
            )
            ->join('payments AS  paym', 'inv.service_id', '=', 'paym.service_id')
            ->whereYear('paym.datetime', $year)
            ->whereBetween(DB::raw('MONTH(paym.datetime)'), [$month1, $month2])
            ->get();

        return  response()->json(["data" => $data]);
    }

    public function total_investigation_expenses($year, $month1, $month2)
    {
        $data = DB::table('investigations AS inv')
            ->select(
                DB::raw('SUM(CASE WHEN payo.status = "1" THEN payo.amount ELSE 0 END) AS total'),
            )
            ->join('payouts AS payo', 'inv.service_id', '=', 'payo.service_id')
            ->whereYear('payo.date', $year)
            ->whereBetween(DB::raw('MONTH(payo.date)'), [$month1, $month2])
            ->get();

        return  response()->json(["data" => $data]);
    }


    public function total_payments_by_month(Request $request)
    {
        $year = $request->input('year');
        $month1 = $request->input('month1');
        $month2 = $request->input('month2');

        $data = DB::table('investigations as i')
            ->select(DB::raw('MONTH(p.datetime) as month'), DB::raw('SUM(p.amount) as total_sales'))
            ->join('payments as p', 'i.service_id', '=', 'p.service_id')
            ->whereYear('p.datetime', $year)
            ->whereBetween(DB::raw('MONTH(p.datetime)'), [$month1, $month2])
            ->groupBy(DB::raw('MONTH(p.datetime)'))
            ->get();

        return  response()->json(["data" => $data]);
    }

    public function total_payouts_by_month(Request $request)
    {
        $year = $request->input('year');
        $month1 = $request->input('month1');
        $month2 = $request->input('month2');

        $data = DB::table('investigations as i')
            ->select(DB::raw('MONTH(p.date) as month'), DB::raw('SUM(p.amount) as total_expenses'))
            ->join('payouts as p', 'i.service_id', '=', 'p.service_id')
            ->whereYear('p.date', $year)
            ->whereBetween(DB::raw('MONTH(p.date)'), [$month1, $month2])
            ->groupBy(DB::raw('MONTH(p.date)'))
            ->get();

        return  response()->json(["data" => $data]);
    }

    public function types_payments_by_month(Request $request)
    {
        $year = $request->input('year');
        $month1 = $request->input('month1');
        $month2 = $request->input('month2');

        $data = DB::table('investigation_types AS it')
            ->leftJoin('investigations AS i', 'it.id', '=', 'i.investigation_type_id')
            ->leftJoin('payments AS p', function ($join) use ($year, $month1, $month2) {
                $join->on('i.service_id', '=', 'p.service_id')
                    ->where(DB::raw('YEAR(p.datetime)'), '=', $year)
                    ->whereBetween(DB::raw('MONTH(p.datetime)'), [$month1, $month2]);
            })
            ->select(
                DB::raw('MONTH(p.datetime) AS month'),
                'it.name AS type',
                DB::raw('COALESCE(SUM(p.amount), 0) AS total')
            )
            ->groupBy('it.name', DB::raw('MONTH(p.datetime)'))
            ->get();

        return  response()->json(["data" => $data]);
    }

    public function types_payouts_by_month(Request $request)
    {
        $year = $request->input('year');
        $month1 = $request->input('month1');
        $month2 = $request->input('month2');

        $data = DB::table('investigation_types AS it')
            ->leftJoin('investigations AS i', 'it.id', '=', 'i.investigation_type_id')
            ->leftJoin('payouts AS p', function ($join) use ($year, $month1, $month2) {
                $join->on('i.service_id', '=', 'p.service_id')
                    ->where(DB::raw('YEAR(p.date)'), '=', $year)
                    ->whereBetween(DB::raw('MONTH(p.date)'), [$month1, $month2]);
            })
            ->select(
                DB::raw('MONTH(p.date) AS month'),
                'it.name AS type',
                DB::raw('COALESCE(SUM(p.amount), 0) AS total')
            )
            ->groupBy('it.name', DB::raw('MONTH(p.date)'))
            ->get();

        return  response()->json(["data" => $data]);
    }


    public function careers_payments_by_month(Request $request)
    {
        $year = $request->input('year');
        $month1 = $request->input('month1');
        $month2 = $request->input('month2');

        $data = DB::table('careers AS ca')
            ->leftJoin('investigations AS i', 'ca.id', '=', 'i.desired_career_id')
            ->leftJoin('payments AS p', function ($join) use ($year, $month1, $month2) {
                $join->on('i.service_id', '=', 'p.service_id')
                    ->where(DB::raw('YEAR(p.datetime)'), '=', $year)
                    ->whereBetween(DB::raw('MONTH(p.datetime)'), [$month1, $month2]);
            })
            ->select(
                DB::raw('MONTH(p.datetime) AS month'),
                'ca.name AS career',
                DB::raw('COALESCE(SUM(p.amount), 0) AS total')
            )
            ->groupBy('ca.name', DB::raw('MONTH(p.datetime)'))
            ->get();

        return  response()->json(["data" => $data]);
    }


    public function careers_payouts_by_month(Request $request)
    {
        $year = $request->input('year');
        $month1 = $request->input('month1');
        $month2 = $request->input('month2');

        $data = DB::table('careers AS ca')
            ->leftJoin('investigations AS i', 'ca.id', '=', 'i.desired_career_id')
            ->leftJoin('payouts AS p', function ($join) use ($year, $month1, $month2) {
                $join->on('i.service_id', '=', 'p.service_id')
                    ->where(DB::raw('YEAR(p.date)'), '=', $year)
                    ->whereBetween(DB::raw('MONTH(p.date)'), [$month1, $month2]);
            })
            ->select(
                DB::raw('MONTH(p.date) AS month'),
                'ca.name AS career',
                DB::raw('COALESCE(SUM(p.amount), 0) AS total')
            )
            ->groupBy('ca.name', DB::raw('MONTH(p.date)'))
            ->get();

        return  response()->json(["data" => $data]);
    }

    public function services_number_by_month(Request $request)
    {
        $year = $request->input('year');
        $month1 = $request->input('month1');
        $month2 = $request->input('month2');

        $data = DB::table('services as s')
            ->join('investigations as i', 's.id', '=', 'i.service_id')
            ->select(DB::raw('MONTH(s.start_date) as month'), DB::raw('COUNT(s.id) as services_number'))
            ->whereYear('s.start_date', '=', $year)
            ->whereBetween(DB::raw('MONTH(s.start_date)'), [$month1, $month2])
            ->groupBy(DB::raw('MONTH(s.start_date)'))
            ->get();

        return  response()->json(["data" => $data]);
    }


    public function customers_number_by_month(Request $request)
    {
        $year = $request->input('year');
        $month1 = $request->input('month1');
        $month2 = $request->input('month2');

        // $data = DB::table('customers as c')
        //     ->select(DB::raw('MONTH(c.registration_date) as month'), DB::raw('COUNT(c.id) as customers_number'))
        //     ->whereYear('c.registration_date', '=', $year)
        //     ->whereBetween(DB::raw('MONTH(c.registration_date)'), [$month1, $month2])
        //     ->groupBy(DB::raw('MONTH(c.registration_date)'))
        //     ->get();

        $data = DB::table('payments as pa')
            ->select(DB::raw('MONTH(first_payment_date) as month'), DB::raw('COUNT(*) as customers_number'))
            ->from(DB::raw('(SELECT cu.id AS idcustomer, MIN(pa.datetime) AS first_payment_date
                            FROM payments AS pa
                            JOIN services AS se ON se.id = pa.service_id
                            JOIN customers AS cu ON cu.id = se.customer_id
                            GROUP BY cu.id) AS first_payments'))
            ->whereYear('first_payment_date', $year) // Aquí puedes especificar el año deseado
            ->whereBetween(DB::raw('MONTH(c.registration_date)'), [$month1, $month2])
            ->groupBy('month')
            ->get();

        return  response()->json(["data" => $data]);
    }


    public function payments_per_department_by_month(Request $request)
    {
        $year = $request->input('year');
        $month1 = $request->input('month1');
        $month2 = $request->input('month2');

        $data = DB::table('investigations as inv')
            ->join('services as se', 'se.id', '=', 'inv.service_id')
            ->join('payments as p', function ($join) use ($year, $month1, $month2) {
                $join->on('inv.service_id', '=', 'p.service_id')
                    ->whereYear('p.datetime', '=', $year)
                    ->whereBetween(DB::raw('MONTH(p.datetime)'), [$month1, $month2]);
            })
            ->leftJoin('customers as cu', 'cu.id', '=', 'se.customer_id')
            ->leftJoin('contacts as co', 'co.id', '=', 'cu.contact_id')
            ->leftJoin('ubigeos as u', 'u.id', '=', 'co.ubigeo_id')
            ->select(DB::raw('COALESCE(u.departamento, null) AS department'), DB::raw('SUM(p.amount) AS total_payments'))
            ->where('p.status', '=', 1)
            ->groupBy('u.departamento')
            ->get();

        return  response()->json(["data" => $data]);
    }

    public function list_details(Request $request, $dt_start_date, $dt_due_date, $dt_investigation_type_id, $dt_customer_id)
    {
        // $dt_start_date = $request->input('dt_start_date');
        // $dt_due_date = $request->input('dt_due_date');
        // $dt_investigation_type_id = $request->input('dt_investigation_type_id');
        // $dt_customer_id = $request->input('dt_customer_id');
        if( $dt_due_date != "null") {        
            $dt_due_date = Carbon::parse($dt_due_date)->addDay(); // Sumar un día
        }

        if ($request->ajax()) {
            DB::statement("SET lc_time_names = 'es_ES'");
            
            $data = DB::table('investigations as inv')
                ->select(
                    'pay.id as payment_id',
                    DB::raw('CASE WHEN con.is_company = 0 THEN CONCAT(con.identification_type, " - ", con.identification_number) ELSE CONCAT("RUC: ", con.vat) END AS contact_identification'),
                    DB::raw('CASE WHEN con.is_company = 0 THEN CONCAT(con.firstname, " ", con.lastname) ELSE con.company_name END AS contact_name'),
                    DB::raw('DATE_FORMAT(ser.start_date, "%d-%m-%Y") AS service_start_date'),
                    DB::raw('DATE_FORMAT(pay.datetime, "%d-%m-%Y") AS payment_start_date'),
                    'inv_typ.name AS investigation_type_name',
                    DB::raw('CONCAT(cur.symbol, " ", FORMAT(COALESCE(pay.amount, 0), 2)) AS pago')
                )
                ->join('services as ser', 'inv.service_id', '=', 'ser.id')
                ->join('currencies as cur', 'ser.currency_id', '=', 'cur.id')
                ->join('customers as cus', 'ser.customer_id', '=', 'cus.id')
                ->join('contacts as con', 'cus.contact_id', '=', 'con.id')
                ->join('investigation_types as inv_typ', 'inv.investigation_type_id', '=', 'inv_typ.id')
                ->join('payments as pay', 'inv.service_id', '=', 'pay.service_id')
                ->groupBy(
                    'pay.id',
                    'con.is_company',
                    'con.identification_type',
                    'con.identification_number',
                    'con.vat',
                    'con.firstname',
                    'con.lastname',
                    'con.company_name',
                    'ser.start_date',
                    'pay.datetime',
                    'inv_typ.name',
                    'cur.symbol',
                    'pay.amount'
                )
                ->orderBy('payment_start_date', 'ASC')
                ->where('pay.status', '1')
                ->where('pay.datetime', '>=', $dt_start_date)
                ->where('pay.datetime', '<=', $dt_due_date);
                
            if ($dt_investigation_type_id != "all") {
                $data = $data->where('inv_typ.id', $dt_investigation_type_id);
            }
            
            if ($dt_customer_id != "all") {
                $data = $data->where('cus.id', $dt_customer_id);
            }
            
            $data =  $data->get();
            
            return \Yajra\DataTables\DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }

        return  response()->json(["status" => false, "message" => 'Error: No se pudo cargar la tabla']);
    }

    public function detail_total_amounts(Request $request, $dt_start_date, $dt_due_date, $dt_investigation_type_id, $dt_customer_id)
    {
            // $data = DB::table('investigations as inv')
            //     ->join('services as ser', 'inv.service_id', '=', 'ser.id')
            //     ->join('currencies as cur', 'ser.currency_id', '=', 'cur.id')
            //     ->join('customers as cus', 'ser.customer_id', '=', 'cus.id')
            //     ->join('investigation_types as inv_typ', 'inv.investigation_type_id', '=', 'inv_typ.id')
            //     ->leftJoin('payments as pay', function ($join) use ($dt_start_date, $dt_due_date) {
            //         $join->on('ser.id', '=', 'pay.service_id')
            //             ->whereBetween('pay.datetime', [$dt_start_date, $dt_due_date]);
            //     })
            //     ->leftJoin('payouts as pao', function ($join) use ($dt_start_date, $dt_due_date) {
            //         $join->on('ser.id', '=', 'pao.service_id')
            //             ->whereBetween('pao.date', [$dt_start_date, $dt_due_date]);
            //     })
            //     ->selectRaw('
            //         CONCAT(cur.symbol, " ", FORMAT(ROUND(COALESCE(SUM(CASE WHEN pay.status = "1" THEN pay.amount ELSE 0 END), 0), 2), 2)) AS total_payment,
            //         CONCAT(cur.symbol, " ", FORMAT(ROUND(COALESCE(SUM(CASE WHEN pao.status = "1" THEN pao.amount ELSE 0 END), 0), 2), 2)) AS total_payout
            //     ')
            //     ->groupBy('cur.symbol');

            $data = DB::table('services as ser')
            ->join('currencies as cur', 'ser.currency_id', '=', 'cur.id')
            ->join('customers as cus', 'ser.customer_id', '=', 'cus.id')
            ->join('investigations as inv', 'inv.service_id', '=', 'ser.id')
            ->join('investigation_types as inv_typ', 'inv.investigation_type_id', '=', 'inv_typ.id')
            ->leftJoin(DB::raw("
                (SELECT service_id, SUM(amount) AS total_payment
                FROM payments
                WHERE status = '1' 
                AND datetime BETWEEN '$dt_start_date' AND '$dt_due_date'
                GROUP BY service_id) AS payments
            "), 'payments.service_id', '=', 'ser.id')
            ->leftJoin(DB::raw("
                (SELECT service_id, SUM(amount) AS total_payout
                FROM payouts
                WHERE status = '1' 
                AND date BETWEEN '$dt_start_date' AND '$dt_due_date'
                GROUP BY service_id) AS payouts
            "), 'payouts.service_id', '=', 'ser.id')
            ->selectRaw("
                cur.symbol,
                CONCAT(cur.symbol, ' ', FORMAT(ROUND(COALESCE(SUM(payments.total_payment), 0), 2), 2)) AS total_payment,
                CONCAT(cur.symbol, ' ', FORMAT(ROUND(COALESCE(SUM(payouts.total_payout), 0), 2), 2)) AS total_payout
            ")
            ->groupBy('cur.symbol');

            if ($dt_investigation_type_id != "all") {
                $data = $data->where('inv_typ.id', $dt_investigation_type_id);
            }

            if ($dt_customer_id != "all") {
                $data = $data->where('cus.id', $dt_customer_id);
            }

            $data =  $data->get();

            return response()->json($data);
    }
}

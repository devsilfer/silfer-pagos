<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ExpenseType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;


class ExpenseTypeController extends Controller
{
    public function get_all(Request $request)
    {
        $data = ExpenseType::all();
        return response()->json($data);
    }
}

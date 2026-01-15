<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use \Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;


class LoginController extends Controller
{


    public function index()
    {
        return view('login');
    }


    public function authenticate(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'username' => 'required',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "errors" => $validator->errors(),
                "message" => "Digite bien los campos!"
            ]);
        }

        // authentication : true
        if (Auth::attempt($request->only(["username", "password"]))) {
            // check status 1 : active
            if (Auth::User()->status == 1) {
                // si el usuario esta autentificado y esta activo
                return response()->json([
                    "status" => true,
                    "message" => "Credenciales correctas",
                    "redirect" => route('home')
                ]);
            } else {
                Auth::logout(); // Cerrar sesión si el usuario no está activo
                return response()->json([
                    "status" => false,
                    "message" => "Usuario inactivo, consulte con el administrador!"
                ]);
            }
        }
        // authentication : false
        else {
            return response()->json([
                "status" => false,
                "errors" => ["Credenciales inválidas"],
                "message" => "Credenciales inválidas!"

            ]);
        }
    }

    public function logout(Request $request)
    {
        Session::flush();
        Auth::logout();
        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return response()->json([
            "status" => true,
            "message" => "Cerrando sesión",
            "redirect" => route('login')
        ]);
    }

    public function home(Request $request)
    {
        if (Auth::check()) {
            return view('home');
        } else {
            return redirect()->route('login')->withSuccess('Opps! You do not have access');
        }
    }

    public function home2(Request $request)
    {
        if (Auth::check()) {
            return view('home2');
        } else {
            return redirect()->route('login')->withSuccess('Opps! You do not have access');
        }
    }

    public function prueba(Request $request)
    {
        if (Auth::check()) {
            return view('prueba');
        } else {
            return redirect()->route('login')->withSuccess('Opps! You do not have access');
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class UserController extends Controller
{

    public function index()
    {
        return view('security.user.index');
    }

    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('users as u')
                ->select(
                    'u.id as user_id',
                    'u.username',
                    'u.password',
                    'u.status',
                    'u.nroidenti',
                    'u.nombres',
                    'u.apellidos',
                    DB::raw('CONCAT(u.nombres, " ", u.apellidos) as usuario'),
                    'u.correo',
                    'u.celular',
                    'u.foto',
                    'u.status',
                    'r.id as role_id',
                    'r.name as role_name'
                )
                ->join('roles as r', 'u.role_id', '=', 'r.id')
                ->orderBy('u.id', 'asc')
            ->get();
            
            return \Yajra\DataTables\DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
        
        return  response()->json(["status" => false, "message" => 'Error: No se pudo cargar la tabla']);
    }

    public function store(Request $request)
    {
        $usuario = User::where('username', $request->input('dt-username'))->first();
        
        if($usuario) {
            return response()->json(["status" => false, "message" => "El nombre de usuario registrado ya existe"]);
        }
        
        $validator = Validator::make($request->all(), [
            'dt-username' => 'required',
            'dt-password' => 'required',
        ]);
        
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = 'Digite bien los campos!';
            if ($errors->has('dt-username') && $errors->has('dt-password')) {
                $message = 'Los campos de usuario, contraseña.';
            } elseif ($errors->has('dt-username')) {
                $message = 'Debe ingresar el usuario.';
            } elseif ($errors->has('dt-password')) {
                $message = 'Debe ingresar la contraseña.';
            }
            return response()->json([ "status" => false, "errors" => $errors, "message" => $message]);
        }
        
        // crear item
        $item = new User();
        $item->role_id = $request->input('dt-role_id');
        $item->username = $request->input('dt-username');
        $item->password = $request->input('dt-password');
        $item->nroidenti = $request->input('dt-nroidenti');
        $item->nombres = $request->input('dt-nombres');
        $item->apellidos = $request->input('dt-apellidos');
        $item->correo = $request->input('dt-correo');
        $item->celular = $request->input('dt-celular');
        $item->status = $request->input('dt-status');
        
        $item->save();
        
        // guardar documento si existe
        if ($request->hasFile('dt-foto')) {
            $folderName = 'public/users/' . $item->id;
            Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local
            $archivo = $request->file('dt-foto');   // obtenemos el archivo
            $extension = $archivo->getClientOriginalExtension();
            $archivo->storeAs($folderName, 'foto.' . $extension);  // guardado (ruta,nombre del archivo)
            $filePath = $folderName . '/' . 'foto.' . $extension;  // ruta del archivo
            $item->foto = $filePath;
        }

        // Guarda el nuevo registro en la base de datos
        if ($item->save()) {
            return response()->json(["status" => true, "message" => 'Registro realizado']);
        } else {
            return response()->json(["status" => false, "message" => 'Registro no realizado']);
        }
    }

    public function update(Request $request, $id)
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

        $item = User::find($id);

        if (!$item) {
            abort(404); // Manejo de error si no se encuentra el registro
        } else {
            $item->role_id = $request->input('dt-role_id');
            $item->username = $request->input('dt-username');
            // $item->password = $request->input('dt-password');
            $item->nroidenti = $request->input('dt-nroidenti');
            $item->nombres = $request->input('dt-nombres');
            $item->apellidos = $request->input('dt-apellidos');
            $item->correo = $request->input('dt-correo');
            $item->celular = $request->input('dt-celular');
            $item->status = $request->input('dt-status');

            $item->save();

            // guardar documento si existe
            if ($request->hasFile('dt-foto')) {
                $ruta = $item->foto;
                $file = storage_path('app/') . $ruta;
                if (File::exists($file)) {
                    File::delete($file);
                }

                $folderName = 'public/users/' . $item->id;
                Storage::disk('local')->makeDirectory($folderName);   // creamos la carpeta en el disco local
                $archivo = $request->file('dt-foto');   // obtenemos el archivo
                $extension = $archivo->getClientOriginalExtension();
                $archivo->storeAs($folderName, 'foto.' . $extension);  // guardado (ruta,nombre del archivo)
                $filePath = $folderName . '/' . 'foto.' . $extension;  // ruta del archivo
                $item->foto = $filePath;
            }

            if ($item->save()) {
                return response()->json(["status" => true, "message" => 'Registro actualizado']);
            } else {
                return response()->json(["status" => false, "message" => 'Registro no actualizado']);
            }
        }
    }

    public function destroy($id)
    {
        // Busca el registro por su ID
        $item = User::find($id);

        // Verifica si el registro existe
        if (!$item) {
            return response()->json(["status" => false, "message" => 'El registro no existe']);
        }

        // validaciones
        if ($id == '1') {
            return response()->json(["status" => false, "message" => 'No se puede borrar la cuenta de administrador']);
        }
        $user = Auth::user();
        if ($user->id == $id) {
            return response()->json(["status" => false, "message" => 'Estás usando el usuario']);
        }


        // Elimina el registro de la base de datos
        if ($item->delete()) {
            return response()->json(["status" => true, "message" => 'El registro fue eliminado']);
        } else {
            return response()->json(["status" => false, "message" => 'El registro no fue eliminado']);
        }
    }


    public function viewLoadFile($iduser)
    {
        $item = User::find($iduser);

        if ($item->foto == "--" || $item->foto == "") {
            $file = storage_path('app/public/sinImagen.jpg');
            return $this->funcion_verImagen($item->nroidenti, $file);
        }

        $file = storage_path('app/') . $item->foto;

        if (file_exists($file)) {
            return $this->funcion_verImagen($item->nroidenti, $file);
        } else {
            $file = storage_path('app/public/sinImagen.jpg');
            return $this->funcion_verImagen($item->nroidenti, $file);
            // abort(404, 'Archivo no encontrado!');
        }
    }

    public function funcion_verImagen($nombre, $file)
    {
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

        $fileTitle = $nombre . '.' . $extension;
        return response()->download($file, $fileTitle, $headers, 'inline');
    }

}

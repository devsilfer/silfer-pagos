<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Usuarios</title>

    <!-- Template CSS -->
    @include('include.plugins-css')

    <!-- Datatable CSS -->
    @include('include.datatables-css')

    <style>
        /* Contenedor principal del cropper */
        .img-container {
            height: 70vh;
            width: 100%;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background-color: #fff; /* Agregamos fondo blanco */
        }
        
        /* Imagen dentro del contenedor */
        .img-container img {
            max-width: 100%;
            max-height: 100%;
            display: block;
            margin: 0 auto;
            background-color: #fff; /* Agregamos fondo blanco */
        }
        
        /* Modal del cropper */
        #cropperModal .modal-dialog {
            max-width: 90vw;
            margin: 1.75rem auto;
        }
        
        #cropperModal .modal-content {
            background-color: #fff;
            border-radius: 8px;
            height: 85vh;
        }
        
        #cropperModal .modal-body {
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #fff; /* Cambiamos a fondo blanco */
            height: calc(85vh - 120px);
        }
        
        /* Imagen dentro del cropper */
        #cropperImage {
            display: block;
            max-width: 100%;
            background-color: #fff; /* Agregamos fondo blanco */
        }
        
        /* Estilos para el área de recorte */
        .cropper-view-box,
        .cropper-face {
            border-radius: 50%;
        }
        
        /* Contenedor del cropper */
        .cropper-container {
            margin: 0 auto;
            width: 100% !important;
            height: 100% !important;
            background-color: #fff; /* Agregamos fondo blanco */
        }
        
        /* Estilos adicionales para el cropper */
        .cropper-bg {
            background-color: #fff !important; /* Forzamos fondo blanco */
        }
        
        .cropper-modal {
            background-color: rgba(0, 0, 0, 0.8); /* Fondo oscuro para el área fuera del recorte */
        }
        
        /* Aseguramos que el canvas tenga fondo blanco */
        .cropper-canvas {
            background-color: #fff;
        }
    </style>
</head>

<body>
    @include('sidebar')
    
    <div class="p-2" style="margin-left: 14rem">
        <br><br><br>
        <div class="row">
            <!-- Column starts -->
            <div class="col-xl-12">
                <div class="bg-white border border-gray-200 rounded-lg shadow-md">
                    <!-- Encabezado -->
                    <div class="flex items-center justify-between px-4 py-3 border-b bg-gray-50">
                        <h4 class="font-medium text-lg text-gray-800">Registro de Información sobre Usuarios</h4>
                        <button id="btnCreateModal" type="button" class="btn btn-primary btn-sm">
                            + Nuevo Usuario
                        </button>
                    </div>
                    <!-- Tabla -->
                    <div class="p-2">
                        <div class="table-responsive">
                            <table id="datatableGeneral"
                                class="table table-striped table-bordered display nowrap rounded-3 overflow-hidden"
                                style="min-width:100%">
                                <thead >
                                    <tr>
                                        <th class="text-center text-white p-2" style="background-color: #001431">#</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Foto</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Nombres y Apellidos</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Rol</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Username</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Email</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Estado</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!--  -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- /tab-content -->
                </div>
            </div>
            <!-- Column ends -->
        </div>      
    </div>
    
    <!-- Modal -->
    <form class="needs-validation" id="formModal">
        @csrf
        <div id="modalCreateUpdate" class="modal fade" tabindex="-1" aria-labelledby="modalCreateUpdateLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-center modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalCreateUpdateLabel">Registrar nuevo Usuario</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="row col-xl-12 m-0 p-0">
                                <!-- data -->
                                <input id="dt-user_id" name="dt-user_id" type="hidden">
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-username" class="form-label text-primary">Nombre de Usuario</label>
                                    {{-- <input id="dt-username" name="dt-username" type="text" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required=""> --}}
                                    <div class="flex">
                                        <span class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-200 border border-e-0 border-gray-300 rounded-s-md dark:bg-gray-600 dark:text-gray-400 dark:border-gray-600">
                                            <i class="fa-solid fa-user"></i>
                                        </span>
                                        <input type="text" id="dt-username" name="dt-username" class="rounded-none rounded-e-lg bg-gray-50 border border-gray-300 text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                    </div>
                                </div>
                                <!-- data -->
                                <div id="div-dt-password" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-password" class="form-label text-primary">Contraseña</label>
                                    <div class="flex">
                                        <span class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-200 border border-e-0 border-gray-300 rounded-s-md dark:bg-gray-600 dark:text-gray-400 dark:border-gray-600">
                                            <i class="fa-solid fa-lock"></i>
                                        </span>
                                        <input type="password" id="dt-password" name="dt-password" class="rounded-none rounded-e-lg bg-gray-50 border border-gray-300 text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                    </div>
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-role_id" class="col-sm-3 col-form-label text-primary">Rol</label>
                                    <select id="dt-role_id" name="dt-role_id"
                                        class="default-select form-control form-control-md" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-nroidenti" class="form-label text-primary">N° DNI</label>
                                    <div class="flex">
                                        <span class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-200 border border-e-0 border-gray-300 rounded-s-md dark:bg-gray-600 dark:text-gray-400 dark:border-gray-600">
                                            <i class="fa-regular fa-id-card fa-xl"></i>
                                        </span>
                                        <input type="text" id="dt-nroidenti" name="dt-nroidenti" class="rounded-none rounded-e-lg bg-gray-50 border border-gray-300 text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                    </div>
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-nombres" class="form-label text-primary">Nombres</label>
                                    <input type="text" name="dt-nombres" id="dt-nombres" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-apellidos" class="form-label text-primary">Apellidos</label>
                                    <input type="text" name="dt-apellidos" id="dt-apellidos" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-correo" class="form-label text-primary">Correo</label>
                                    <input type="email" name="dt-correo" id="dt-correo" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-celular" class="form-label text-primary">Celular</label>
                                    <input type="email" name="dt-celular" id="dt-celular" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-foto" class="form-label text-primary">Foto</label>
                                    <input id="dt-foto" name="dt-foto" type="file" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" aria-describedby="user_avatar_help">
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-status" class="col-sm-3 col-form-label text-primary">Estado</label>
                                    <select id="dt-status" name="dt-status"
                                        class="default-select form-control form-control-md" required>
                                        <option selected value="1">Activo</option>
                                        <option value="0">Inactivo</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="btnCloseModal" type="button" class="btn btn-danger  btn-sm light"
                            data-bs-dismiss="modal">Cerrar</button>
                        <button id="btnCreateUpdate" type="button" class="btn btn-primary btn-sm ">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
    
    
    <!-- Agrega este div modal para el cropper justo después de tu modal actual -->
    <div class="modal fade" id="cropperModal" tabindex="-1" aria-labelledby="cropperModalLabel" aria-hidden="true" style="background-color: rgba(50,50,50,0.5)">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cropperModalLabel">Recortar Imagen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="img-container">
                        <img id="cropperImage" src="" alt="Imagen para recortar">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="cropButton">Recortar</button>
                </div>
            </div>
        </div>
    </div>
</body>


<!--**********************************
        Scripts
    ***********************************-->

<!-- Template JS -->
@include('include.plugins-js')

<!-- Datatable JS -->
@include('include.datatables-js')

<!-- Logout JS -->
<script src="{{ asset('js/login/logout.js') }}" type="module"></script>

<script>
    // Definir la URL base en JavaScript usando Blade
    let baseUrl = "{{ url('/security/users/viewLoadPhoto') }}";
</script>

<!-- Module Scripts -->
<script src="{{ asset('js/modules/security/users.js') }}" type="module"></script>

</html>

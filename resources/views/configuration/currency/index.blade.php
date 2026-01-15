<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Page Title Here -->
    <title>Gestionar Monedas</title>
    
    <!-- Template CSS -->
    @include('include.plugins-css')
    
    <!-- Datatable CSS -->
    @include('include.datatables-css')
</head>

<body>
    @include('sidebar')
    
    <div class="p-2" style="margin-left: 14rem">
        <br><br><br>
        <div class="row">
            <!-- Columna Principal -->
            <div class="col-xl-12">
                <div class="bg-white border border-gray-200 rounded-lg shadow-md">
                    <!-- Encabezado -->
                    <div class="flex items-center justify-between p-3 border-b">
                        <div>
                            <h4 class="card-title">Registro de información sobre Monedas</h4>
                        </div>
                        <button id="btnCreateModal" type="button" class="btn btn-primary btn-sm">
                            + Nueva Moneda
                        </button>
                    </div>
                    <!-- Tabla -->
                    <div class="p-4">
                        <div class="table-responsive">
                            <table id="datatableGeneral"
                                class="table table-hover table-striped table-bordered display nowrap rounded-md overflow-hidden"
                                style="min-width: 100%;">
                                <thead class="bg-blue-100 text-blue-900">
                                    <tr>
                                        <th class="text-center text-white p-2" style="background-color: #001431">#</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Nombre</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Símbolo</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">País</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Filas dinámicas aquí -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Fin Columna -->
        </div>
    </div>

    <!-- Modal -->
    <form class="needs-validation" id="formModal">
        @csrf
        <div id="modalCreateUpdate" class="modal fade" tabindex="-1" aria-labelledby="modalCreateUpdateLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-center modal-xs">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalCreateUpdateLabel">Registrar nuevo Rol</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="row col-xl-12 m-0 p-0">
                                <!-- data -->
                                <input id="dt-currency_id" name="dt-currency_id" type="hidden">
                                <!-- data -->
                                <div class="col-xl-12 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-name" class="form-label text-primary">Nombre</label>
                                    <input id="dt-name" name="dt-name" type="text"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-12 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-symbol" class="form-label text-primary">Símbolo</label>
                                    <input id="dt-symbol" name="dt-symbol" type="text"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-12 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-country" class="form-label text-primary">País</label>
                                    <input id="dt-country" name="dt-country" type="text"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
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



<!-- Module Scripts -->
<script src="{{ asset('js/modules/configuration/currencies.js') }}" type="module"></script>

</html>

<!DOCTYPE html>
<html lang="es">

<head>

    <!-- Page Title Here -->
    <title>Gestionar Instituciones</title>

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
                            <h4 class="card-title">Registro de información sobre Instituciones</h4>
                        </div>
                        <button id="btnCreateModal" type="button" class="btn btn-primary btn-sm">
                            + Nueva Institución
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
                                        <th class="text-center text-white p-2" style="background-color: #001431">RUC</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Abreviatura</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Departamento</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Tipo de Institución</th>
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
                        <h1 class="modal-title fs-5" id="modalCreateUpdateLabel">Registrar nueva institución</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="row col-xl-12 m-0 p-0">
                                <!-- data -->
                                <input id="dt-institution_id" name="dt-institutio_id" type="hidden">
                                <!-- data -->
                                <div class="col-xl-12 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-name" class="form-label text-primary">Nombre</label>
                                    <input id="dt-name" name="dt-name" type="text"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-12 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-vat" class="form-label text-primary">RUC</label>
                                    <input id="dt-vat" name="dt-vat" type="text"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-12 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-abbreviation" class="form-label text-primary">Abreviación</label>
                                    <input id="dt-abbreviation" name="dt-abbreviation" type="text"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-12 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-department" class="form-label text-primary">Departamento</label>
                                    <select id="dt-department" name="dt-department"
                                        class="default-select form-control form-control-sm" required>
                                        <!-- combobox -->
                                        @include('include.combobox.department')
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-12 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-institution_type_id" class="form-label text-primary">Tipo de Institution</label>
                                    <select id="dt-institution_type_id" name="dt-institution_type_id"
                                        class="default-select form-control form-control-sm" required>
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
<script src="{{ asset('js/modules/configuration/institutions.js') }}" type="module"></script>

</html>

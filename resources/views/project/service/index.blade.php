<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Page Title Here -->
    <title>Gestionar Proyectos</title>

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
                            <h4 class="card-title">Registro de información sobre Proyectos</h4>
                        </div>
                        <button id="btnCreateModal" type="button" class="btn btn-primary btn-sm">
                            + Nuevo Proyecto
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
                                        {{-- <th class="text-center text-white p-2" style="background-color: #001431">#</th> --}}
                                        <th class="text-center text-white p-2" style="background-color: #001431">Cliente</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Fecha Inicio</th>
                                        {{-- <th class="text-center text-white p-2" style="background-color: #001431">Fecha Fin</th> --}}
                                        <th class="text-center text-white p-2" style="background-color: #001431">Monto</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Saldo</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Estado Servicio</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Ver Detalles</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Ver Contrato</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Ver OC/OS</th>
                                        {{-- <th class="text-center text-white p-2" style="background-color: #001431">Entregables</th> --}}
                                        <th class="text-center text-white p-2" style="background-color: #001431">Facturas</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Pagos</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Inversiones</th>
                                        {{-- <th class="text-center text-white p-2" style="background-color: #001431">Código</th> --}}
                                        {{-- <th class="text-center text-white p-2" style="background-color: #001431">Nombre</th> --}}
                                        {{-- <th class="text-center text-white p-2" style="background-color: #001431">Garantia</th> --}}
                                        {{-- <th class="text-center text-white p-2" style="background-color: #001431">Sector</th> --}}
                                        {{-- <th class="text-center text-white p-2" style="background-color: #001431">Tipo de Producto</th> --}}
                                        {{-- <th class="text-center text-white p-2" style="background-color: #001431">Tipo de Proyecto</th> --}}
                                        {{-- <th class="text-center text-white p-2" style="background-color: #001431">Depositos</th> --}}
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
            <div class="modal-dialog modal-dialog-center modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalCreateUpdateLabel"></h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="row col-xl-12 m-0 p-0">
                                <!-- data -->
                                <input id="dt-project_id" name="dt-project_id" type="hidden">
                                <!-- data -->
                                <div id="div-dt-customer_id" class="col-xl-12 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-customer_id"
                                        class="col-sm-3 col-form-label text-primary">Cliente</label>
                                    <select id="dt-customer_id" name="dt-customer_id"
                                        class="default-select form-control form-control-sm" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-start_date" class="form-label text-primary">Fecha de Inicio</label>
                                    <input id="dt-start_date" name="dt-start_date" type="date"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-due_date" class="form-label text-primary">Fecha de Fin</label>
                                    <input id="dt-due_date" name="dt-due_date" type="date"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div id="div-dt-currency_id" class="col-xl-6 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-currency_id"
                                        class="col-sm-3 col-form-label text-primary">Moneda</label>
                                    <select id="dt-currency_id" name="dt-currency_id"
                                        class="default-select form-control form-control-sm" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-amount" class="form-label text-primary">Monto</label>
                                    <input id="dt-amount" name="dt-amount" type="number"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div id="div-dt-exchange_rate" class="col-xl-12 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-exchange_rate" class="form-label text-primary">Tasa de cambio (en soles)</label>
                                    <input id="dt-exchange_rate" name="dt-exchange_rate" type="number"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div id="div-dt-contract" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-contract" class="form-label text-primary">Contrato</label>
                                    <input id="dt-contract" name="dt-contract" type="file"
                                        class="form-control form-control-sm border border-dark">
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-code" class="form-label text-primary">Nomenclatura</label>
                                    <input id="dt-code" name="dt-code" type="text"
                                        class="col-sm-12 form-control form-control-sm" required>
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-name" class="form-label text-primary">Nombre de Proyecto</label>
                                    <input id="dt-name" name="dt-name" type="text"
                                        class="col-sm-12 form-control form-control-sm" required>
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-project_type_id" class="form-label text-primary">Tipo de Proyecto</label>
                                    <select id="dt-project_type_id" name="dt-project_type_id" type="text"
                                        class="col-sm-12 form-control form-control-sm" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-sector" class="col-sm-3 col-form-label text-primary">Sector</label>
                                    <select id="dt-sector" name="dt-sector"
                                        class="default-select form-control form-control-sm" required>
                                        <option selected value="1">Público</option>
                                        <option value="2">Privado</option>
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-product"
                                        class="col-sm-3 col-form-label text-primary">Producto</label>
                                    <select id="dt-product" name="dt-product"
                                        class="default-select form-control form-control-sm" required>
                                        <option selected value="1">Servicio</option>
                                        <option value="2">Bien</option>
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-warranty" class="form-label text-primary">Garantía</label>
                                    <input id="dt-warranty" name="dt-warranty" type="date"
                                        class="col-sm-12 form-control form-control-sm" required>
                                </div>
                                <!-- data -->
                                <div id="div-dt-order" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-order" class="form-label text-primary">Archivo de OS/OC</label>
                                    <input id="dt-order" name="dt-order" type="file"
                                        class="form-control form-control-sm">
                                </div>
                                <!-- data -->
                                <div id="div-dt-service_status_id" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-service_status_id"
                                        class="col-sm-12 col-form-label text-primary">Estado de Servicio</label>
                                    <select id="dt-service_status_id" name="dt-service_status_id"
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


    <!-- Modal Para ver el detalle-->
    <div id="modalDetail" class="modal fade" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-center modal-lg">
            <div class="modal-content">
                <div class="modal-header text-light" style="background-color: #292929">
                    <h1 class="modal-title fs-5" id="modalDetailLabel">Detalle del Servicio</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="background-color: #e7e7e7">
                    <div class="row">
                        <div class="row col-xl-12 m-0 p-0">
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_1" class="form-label text-dark">Cliente</label>
                                <textarea rows="3" id="txt_1" name="txt_1" type="text" class="form-control form-control-sm" readonly></textarea>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_8" class="form-label text-dark">Nombre del Proyecto</label>
                                <textarea rows="3" id="txt_8" name="txt_8" type="text" class="form-control form-control-sm" readonly></textarea>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_7" class="form-label text-dark">Codigo del Proyecto</label>
                                <input id="txt_7" name="txt_7" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_9" class="form-label text-dark">Tipo de Proyecto</label>
                                <input id="txt_9" name="txt_9" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_13" class="form-label text-dark">Fecha de Inicio</label>
                                <input id="txt_13" name="txt_13" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_14" class="form-label text-dark">Fecha de Fin</label>
                                <input id="txt_14" name="txt_14" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_2" class="form-label text-dark">Monto Total</label>
                                <input id="txt_2" name="txt_2" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_3" class="form-label text-dark">Total Pagos</label>
                                <input id="txt_3" name="txt_3" type="text" class="form-control form-control-sm" readonly style="background-color: #cdffcc">
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_4" class="form-label text-dark">Total Inversiones</label>
                                <input id="txt_4" name="txt_4" type="text" class="form-control form-control-sm" readonly style="background-color: #faaeae">
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_10" class="form-label text-dark">Garantía</label>
                                <input id="txt_10" name="txt_10" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_11" class="form-label text-dark">Sector</label>
                                <input id="txt_11" name="txt_11" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_12" class="form-label text-dark">Tipo de Producto</label>
                                <input id="txt_12" name="txt_12" type="text" class="form-control form-control-sm" readonly>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #292929"> 
                    <button id="btnCloseModal" type="button" class="btn btn-danger  btn-sm light"
                        data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    
    @include('project.service.deliverable');
    @include('project.service.invoice');

</body>

<!--**********************************
        Scripts
    ***********************************-->

<!-- Template JS -->
@include('include.plugins-js')

<!-- Datatable JS -->
@include('include.datatables-js')

<!-- Sidebar JS -->
<script src="{{ asset('js/global_functions/sidebar.js') }}"></script>

<!-- Logout JS -->
<script src="{{ asset('js/login/logout.js') }}" type="module"></script>


<!-- Module Scripts -->
<script src="{{ asset('js/modules/project/services.js') }}" type="module"></script>
{{-- <script src="{{ asset('js/modules/project/deliverables.js') }}" type="module"></script> --}}
<script src="{{ asset('js/modules/project/invoices.js') }}" type="module"></script>

</html>

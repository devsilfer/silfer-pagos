<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Page Title Here -->
    <title>Gestionar Servicios de Investigación</title>
    
    <!-- Template CSS -->
    @include('include.plugins-css')
    
    <!-- Datatable CSS -->
    @include('include.datatables-css')
</head>

<body>
    @include('sidebar')
    
    <div class="p-2 sm:ml-64" style="margin-left: 14rem">
        <br><br><br>
        <div class="row">
            <!-- Column starts -->
            <div class="col-xl-12">
                <div class="bg-white border border-gray-200 rounded-lg shadow-md">
                    <div class="flex items-center justify-between px-4 py-3 border-b">
                        <h4 class="card-title"><b>Registro de información sobre Servicios de Investigación</b></h4>
                        <button id="btnCreateModal" type="button" class="btn btn-primary btn-sm">
                            + Nuevo Servicio
                        </button>
                    </div>
                    <div class="row col-xl-12 p-2 m-0">
                        <!-- FILTRO -->
                        <div class="col-xl-3 col-md-3 col-sm-6 col-12 p-2 pt-3">
                            <label for="txt-comisionista" class="form-label"><b><h6 class="m-0">Buscar por Comisionista</h6></b></label>
                            <select id="txt-comisionista" name="txt-comisionista" class="form-control form-control-sm border border-dark" data-live-search="true" required>
                                <!-- combobox -->
                            </select>
                        </div>
                        <!-- FILTRO -->
                        <div class="col-xl-3 col-md-3 col-sm-6 col-12 p-2 pt-3">
                            <label for="txt-institucion" class="form-label"><b><h6 class="m-0">Buscar por Institución</h6></b></label>
                            <select id="txt-institucion" name="txt-institucion" class="form-control form-control-sm border border-dark" data-live-search="true" required>
                                <!-- combobox -->
                            </select>
                        </div>
                        <!-- FILTRO -->
                        <div class="col-xl-3 col-md-3 col-sm-6 col-12 p-2 pt-3">
                            <label for="txt-estado" class="form-label"><b><h6 class="m-0">Buscar por Estado</h6></b></label>
                            <select id="txt-estado" name="txt-estado" class="form-control form-control-sm border border-dark" data-live-search="true" required>
                                <!-- combobox -->
                            </select>
                        </div>
                        <!-- FILTRO -->
                        <div class="col-xl-3 col-md-3 col-sm-6 col-12 p-2 pt-3">
                            <label for="txt-saldo" class="form-label"><b><h6 class="m-0">Buscar por Saldos</h6></b></label>
                            <select id="txt-saldo" name="txt-saldo" class="form-control form-control-sm border border-dark" required>
                                <!-- combobox -->
                                <option value="" selected disabled>Seleccione Opción</option>
                                <option value="all">Todos</option>
                                <option value="0">Pendientes</option>
                                <option value="1">Completados</option>
                            </select>
                        </div>
                    </div>
                    <!-- Tabla -->
                    <div class="p-2">
                        <div class="table-responsive">
                            <table id="datatableGeneral"
                                class="table table-striped table-bordered display nowrap rounded-3 overflow-hidden"
                                style="min-width:100%">
                                <thead >
                                    <tr>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Cliente</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Fecha</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Monto</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Saldo</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Tipo</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Estado</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Detalle</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Contrato</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Pagos</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Comisiones</th>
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
        <div id="modalCreateUpdate" class="modal fade" tabindex="-1" aria-labelledby="modalCreateUpdateLabel" aria-hidden="true">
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
                                <input id="dt-investigation_id" name="dt-investigation_id" type="hidden">
                                <!-- data -->
                                <div id="div-dt-customer_id" class="col-xl-6 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-customer_id" class="col-sm-12 col-form-label text-primary">Cliente</label>
                                    <select id="dt-customer_id" name="dt-customer_id" class="default-select form-control form-control-md border border-dark" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-amount" class="form-label text-primary">Monto</label>
                                    <input type="number" name="dt-amount" id="dt-amount" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>  
                                <!-- data -->
                                <div id="div-dt-currency_id" class="col-xl-6 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-currency_id" class="col-sm-12 col-form-label text-primary">Moneda</label>
                                    <select id="dt-currency_id" name="dt-currency_id" class="default-select form-control form-control-md border border-dark" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div id="div-dt-exchange_rate" class="col-xl-12 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-exchange_rate" class="form-label text-primary">Tasa de cambio (en soles)</label>
                                    <input id="dt-exchange_rate" name="dt-exchange_rate" type="number" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-3 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-start_date" class="form-label text-primary">Fecha de Inicio</label>
                                    <input type="date" name="dt-start_date" id="dt-start_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-3 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-due_date" class="form-label text-primary">Fecha de Fin</label>
                                    <input type="date" name="dt-due_date" id="dt-due_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div id="div-dt-contract" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-contract" class="form-label text-primary mb-2">Contrato</label>
                                    <input id="dt-contract" name="dt-contract" type="file" class="form-control form-control-sm border border-dark">
                                </div>
                                <!-- data -->
                                <div id="div-dt-investigation_type_id" class="col-xl-6 col-md-12 col-sm-12 col-12 mb-3">
                                    <label for="dt-investigation_type_id" class="col-sm-12 col-form-label text-primary">Tipo de Investigación</label>
                                    <select id="dt-investigation_type_id" name="dt-investigation_type_id" class="default-select form-control form-control-md border border-dark" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div id="div-dt-institution_id" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-institution_id" class="col-sm-12 col-form-label text-primary">Institución</label>
                                    <select id="dt-institution_id" name="dt-institution_id" class="default-select form-control form-control-md border border-dark" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div id="div-dt-current_degree_id" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-current_degree_id" class="col-sm-12 col-form-label text-primary">Grado Actual</label>
                                    <select id="dt-current_degree_id" name="dt-current_degree_id" class="default-select form-control form-control-md border border-dark" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div id="div-dt-current_career_id" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-current_career_id" class="col-sm-12 col-form-label text-primary">Carrera Actual</label>
                                    <select id="dt-current_career_id" name="dt-current_career_id" class="default-select form-control form-control-md border border-dark" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div id="div-dt-desired_degree_id" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-desired_degree_id" class="col-sm-12 col-form-label text-primary">Grado Deseado</label>
                                    <select id="dt-desired_degree_id" name="dt-desired_degree_id" class="default-select form-control form-control-md border border-dark" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div id="div-dt-desired_career_id" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-desired_career_id" class="col-sm-12 col-form-label text-primary">Carrera del Grado Deseado</label>
                                    <select id="dt-desired_career_id" name="dt-desired_career_id" class="default-select form-control form-control-md border border-dark" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div id="div-dt-service_status_id" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-service_status_id" class="col-sm-12 col-form-label text-primary">Estado de Servicio</label>
                                    <select id="dt-service_status_id" name="dt-service_status_id" class="default-select form-control form-control-md border border-dark" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div id="div-dt-comment" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-comment" class="col-sm-12 col-form-label text-primary">Comentario</label>
                                    <textarea id="dt-comment" name="dt-comment" class="default-select form-control form-control-md" rows="3" required value="">
                                    </textarea>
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
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="modalDetailLabel">Detalle del Servicio</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="row col-xl-12">
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_1" class="form-label text-dark">Cliente</label>
                                <input id="txt_1" name="txt_1" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_2" class="form-label text-dark">Monto Total</label>
                                <input id="txt_2" name="txt_2" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_3" class="form-label text-dark">Total Pagos</label>
                                <input id="txt_3" name="txt_3" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_4" class="form-label text-dark">Total Comisiones</label>
                                <input id="txt_4" name="txt_4" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_5" class="form-label text-dark">Fecha de Inicio</label>
                                <input id="txt_5" name="txt_5" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_6" class="form-label text-dark">Fecha de Fin</label>
                                <input id="txt_6" name="txt_6" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_7" class="form-label text-dark">Tipo</label>
                                <input id="txt_7" name="txt_7" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_8" class="form-label text-dark">Institución</label>
                                <input id="txt_8" name="txt_8" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_9" class="form-label text-dark">Carrera</label>
                                <input id="txt_9" name="txt_9" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_10" class="form-label text-dark">Grado del Cliente</label>
                                <input id="txt_10" name="txt_10" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_11" class="form-label text-dark">Grado Deseado</label>
                                <input id="txt_11" name="txt_11" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_12" class="form-label text-dark">Estado del Servicio</label>
                                <input id="txt_12" name="txt_12" type="text" class="form-control form-control-sm" readonly>
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                <label for="txt_13" class="form-label text-dark">Comentario</label>
                                <textarea id="txt_13" name="txt_13" type="text" class="form-control form-control-sm" readonly></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="btnCloseModal" type="button" class="btn btn-danger  btn-sm light"
                        data-bs-dismiss="modal">Cerrar</button>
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


<!-- Module Scripts -->
<script src="{{ asset('js/modules/investigation/services.js') }}" type="module"></script>

</html>

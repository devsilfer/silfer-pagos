<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gastos</title>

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
            <!-- FILTRO -->
            <div class="col-xl-3 col-md-3 col-sm-12 col-12 pb-2">
                <div class="input-group ">
                    <span class="input-group-text text-white border border-dark" style="background-color: #001431">Desde</span>
                    <input id="txt-start_date" type="date" class="form-control">
                </div>
            </div>
            <!-- FILTRO -->
            <div class="col-xl-3 col-md-3 col-sm-12 col-12 pb-2">
                <div class="input-group ">
                    <span class="input-group-text text-white border border-dark" style="background-color: #001431">Hasta</span>
                    <input id="txt-due_date" type="date" class="form-control">
                </div>
            </div>
            <!-- FILTRO -->
            <div class="col-xl-3 col-md-3 col-sm-12 col-12 pb-2">
                <div class="input-group">
                    <label class="input-group-text text-white border border-dark" style="background-color: #001431" for="txt-area">Area</label>
                    <select id="txt-area" name="txt-area" class="form-control form-control-total_gastos border border-dark" data-live-search="true" required>
                        <!-- combobox -->
                    </select>
                </div>
            </div>
            <!-- FILTRO -->
            <div class="col-xl-2 col-md-2 col-sm-9 col-12 pb-2">
                <div class="flex">
                    <span class="text-white inline-flex items-center p-1 text-sm text-gray-900 rounded-s-lg bg-gray-200 border border-dark rounded-s-md dark:bg-gray-600 dark:text-gray-400 dark:border-gray-600" style="background-color: #001431">
                        TOTAL GASTOS
                    </span>
                    <input type="text" id="txt-total_gastos" disabled value="S/ 0" name="txt-total_gastos" class="text-right rounded-none rounded-e-lg bg-gray-50 border border-dark text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-lg p-1  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                </div>
            </div>
            <!-- FILTRO -->
            <div class="col-xl-1 col-md-1 col-sm-3 col-12 pb-2">
                <a href="javascript:void(0);" id="searchBtn" class="btn btn-danger shadow btn-xs sharp me-1"
                    data-bs-placement="top"
                    title="Ver Docuemnto">
                    <i class="fa-solid fa-magnifying-glass"></i> Filtrar
                </a>
            </div>
        </div>

        <br>

        <div class="row">
            <!-- Columna Principal -->
            <div class="col-xl-12">
                <div class="bg-white border border-gray-200 rounded-lg shadow-md">
                    <div class="flex items-center justify-between px-4 py-3 border-b">
                        <h4 class="card-title"><b>Registro de información sobre gastos</b></h4>
                        <button id="btnCreateModal" type="button" class="btn btn-primary btn-sm">
                            + Nuevo Gasto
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
                                        <th class="text-center text-white p-2" style="background-color: #001431">Fecha de Pago</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Area</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Tipo</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Nombre</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Monto</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Vencimiento</th>
                                        {{-- <th class="text-center text-white p-2" style="background-color: #001431">Servicio</th> --}}
                                        <th class="text-center text-white p-2" style="background-color: #001431">Voucher</th>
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

    <!--**********************************
        Main wrapper end
    ***********************************-->

    <!-- Modal -->
    <form class="needs-validation" id="formModal">
        @csrf
        <div id="modalCreateUpdate" class="modal fade" tabindex="-1" aria-labelledby="modalCreateUpdateLabel">
            <div class="modal-dialog modal-dialog-center modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalCreateUpdateLabel">Registrar nuevo gasto</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="row col-xl-12 m-0 p-0">
                                <!-- data -->
                                <input id="dt-idexpense" name="dt-idexpense" type="hidden">
                                <!-- data -->
                                <div id="div-dt-idarea" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-idarea" class="col-sm-12 col-form-label text-primary">Área</label>
                                    <select id="dt-idarea" name="dt-idarea"  data-live-search="true"
                                        class="default-select form-control form-control-md border border-dark" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div id="div-dt-is_service" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-is_service"
                                        class="col-sm-12 col-form-label text-primary">Pertenece a un servicio? (Opcional)</label>
                                    <select id="dt-is_service" name="dt-is_service"  data-live-search="true"
                                        class="default-select form-control form-control-md border border-dark" required>
                                        <option value="" selected disabled>Seleccione una opción</option>
                                        <option value="0">No</option>
                                        <option value="1">Si</option>
                                    </select>
                                </div>
                                <!-- data -->
                                <div id="div-dt-customer_id" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3" style="display: none;">
                                    <label for="dt-customer_id"
                                        class="col-sm-12 col-form-label text-primary">Cliente</label>
                                    <select id="dt-customer_id" name="dt-customer_id"  data-live-search="true"
                                        class="default-select form-control form-control-md border border-dark" required>
                                        <option value="" selected disabled>Seleccione una opción</option>
                                    </select>
                                </div>
                                <!-- data -->
                                <div id="div-dt-service_id" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3" style="display: none;">
                                    <label for="dt-service_id"
                                        class="col-sm-12 col-form-label text-primary">Servicio</label>
                                    <select id="dt-service_id" name="dt-service_id"  data-live-search="true"
                                        class="default-select form-control form-control-md border border-dark" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div id="div-dt-idexpensetype" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-idexpensetype" class="col-sm-12 col-form-label text-primary">Tipo de Gasto</label>
                                    <select id="dt-idexpensetype" name="dt-idexpensetype"  data-live-search="true"
                                        class="default-select form-control form-control-md border border-dark" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-name" class="form-label text-primary">Nombre</label>
                                    <input id="dt-name" name="dt-name" type="text"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-amount" class="form-label text-primary">Monto</label>
                                    <input id="dt-amount" name="dt-amount" type="number"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-payment_date" class="form-label text-primary">Fecha de Pago</label>
                                    <input id="dt-payment_date" name="dt-payment_date" type="date"  data-live-search="true"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-due_date" class="form-label text-primary">Fecha de Vencimiento</label>
                                    <input id="dt-due_date" name="dt-due_date" type="date"  data-live-search="true"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-payment_type_id"
                                        class="col-sm-12 col-form-label text-primary">Medio de Pago</label>
                                    <select id="dt-payment_type_id" name="dt-payment_type_id"  data-live-search="true"
                                        class="default-select form-control form-control-md border border-dark" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-code" class="form-label text-primary">Nro. Operacion</label>
                                    <input id="dt-code" name="dt-code" type="text"
                                        class="form-control form-control-sm border border-dark">
                                </div>
                                <!-- data -->
                                <div id="div-dt-document" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-document" class="form-label text-primary">Voucher</label>
                                    <input id="dt-document" name="dt-document" type="file"
                                        class="form-control form-control-sm border border-dark">
                                </div>
                                <!-- data -->
                                <div id="div-dt-status" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-status" 
                                        class="col-sm-12 col-form-label text-primary">Estado</label>
                                    <select id="dt-status" name="dt-status"
                                        class="default-select form-control form-control-md border border-dark" required>
                                        <option value="" selected disabled>Seleccione una opción</option>
                                        <option value="0">Pendiente</option>
                                        <option value="1">Pagado</option>
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-description" class="form-label text-primary">Descripción (Opcional)</label>
                                    <textarea id="dt-description" name="dt-description" type="text" rows="3"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"></textarea>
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
<script src="{{ asset('js/modules/expense/expenses.js') }}" type="module"></script>

</html>

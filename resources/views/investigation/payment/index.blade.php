<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Page Title Here -->
    <title>Gestionar Pagos de Investigación</title>
    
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
            <!-- Column starts -->
            <div class="col-xl-12">
                <div class="bg-white border border-gray-200 rounded-lg shadow-md">
                    <!-- Encabezado -->
                    <div class="flex items-center justify-between px-4 py-3 border-b bg-primary-50">
                        <div><h4 class="card-title"><b>Registro de información sobre Pagos de Investigación</b></h4></div>
                        <button id="btnCreateModal" type="button" class="btn btn-primary btn-sm">+ Nuevo Pago</button>
                    </div>
                    <div class="row m-0">
                        <!-- data -->
                        <div id="div-dt-customer_id" class="col-xl-6 col-md-6 col-sm-12 col-12 p-3 m-0">
                            <label for="dt-customer_id" class="col-sm-12 col-form-label"><b>Cliente</b></label>
                            <select id="dt-customer_id" name="dt-customer_id"
                                class="default-select form-control form-control-sm border border-dark" required>
                                <option selected disabled value="">Seleccione opción</option>
                            </select>
                        </div>
                        <!-- data -->
                        <div id="div-dt-investigation_id" class="col-xl-6 col-md-6 col-sm-12 col-12 p-3 m-0">
                            <label for="dt-investigation_id" class="col-sm-12 col-form-label"><b>Servicios de Investigación</b></label>
                            <select id="dt-investigation_id" name="dt-investigation_id"
                                class="default-select form-control form-control-sm border border-dark" required>
                                <option selected disabled value="">Seleccione opción</option>
                            </select>
                        </div>
                    </div>
                    <center class="p-3 m-0">
                        <table id="datatableService" class="table table-striped table-bordered display nowrap rounded-3 overflow-hidden" style="width:100%">
                            <thead >
                                <tr>
                                    <th class="text-center text-white p-2" style="background-color: #001431">Monto total del servicio</th>
                                    <th class="text-center text-white p-2" style="background-color: #001431">Monto Pagado</th>
                                    <th class="text-center text-white p-2" style="background-color: #001431">Monto Por Pagar</th>
                                    <th class="text-center text-white p-2" style="background-color: #001431">Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td id="info-total_amount" class="text-center">--</td>
                                    <td id="info-amount_paid" class="text-center">--</td>
                                    <td id="info-amount_payable" class="text-center">--</td>
                                    <td id="info-status" class="text-center">--</td>
                                </tr>
                            </tbody>
                        </table>
                    </center>
                    <!-- Tabla -->
                    <div class="p-2">
                        <div class="table-responsive">
                            <table id="datatableGeneral"
                                class="table table-striped table-bordered display nowrap rounded-3 overflow-hidden"
                                style="min-width:100%">
                                <thead >
                                    <tr>
                                        <th class="text-center text-white p-2" style="background-color: #001431">#</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Fecha de pago</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Medio de Pago</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Nro. Operación</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Monto</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Voucher</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Devolucion</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Estado</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Descripcion</th>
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
                        <h1 class="modal-title fs-5" id="modalCreateUpdateLabel"></h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="row col-xl-12 m-0 p-0">
                                <!-- data -->
                                <input id="dt-payment_id" name="dt-payment_id" type="hidden">
                                <!-- data -->
                                <div id="div-dt-payment_type_id" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-payment_type_id" class="form-label text-primary">Medio de Pago</label>
                                    <select id="dt-payment_type_id" name="dt-payment_type_id" class="default-select form-control form-control-md border border-dark" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-code" class="form-label text-primary">Nro. de Operación</label>
                                    <input type="text" name="dt-code" id="dt-code" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-datetime" class="form-label text-primary">Fecha y Hora</label>
                                    <input type="datetime-local" name="dt-datetime" id="dt-datetime" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-amount" class="form-label text-primary">Monto</label>
                                    <input type="text" name="dt-amount" id="dt-amount" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div id="div-dt-currency_id" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-currency_id"
                                        class="form-label text-primary">Moneda</label>
                                    <select id="dt-currency_id" name="dt-currency_id" class="default-select form-control form-control-sm border border-dark" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div id="div-dt-exchange_rate" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-exchange_rate" class="form-label text-primary">Tasa de cambio (en soles)</label>
                                    <input type="text" name="dt-exchange_rate" id="dt-exchange_rate" class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-status" class="form-label text-primary">Estado de Pago</label>
                                    <select id="dt-status" name="dt-status" class="default-select form-control form-control-sm border border-dark" required>
                                        <option selected value="1">Pagado</option>
                                        <option value="2">Pendiente</option>
                                        <option value="0">Anulado</option>
                                    </select>
                                </div>
                                <!-- data -->
                                <div id="div-dt-voucher" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-voucher" class="form-label text-primary">Voucher de Pago (No obligatorio)</label>
                                    <input id="dt-voucher" name="dt-voucher" type="file" class="form-control form-control-sm border border-dark">    
                                </div>
                                <!-- data -->
                                <div id="div-dt-refund" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-refund" class="form-label text-primary">Voucher de Devolucion (No obligatorio)</label>
                                    <input id="dt-refund" name="dt-refund" type="file" class="form-control form-control-sm border border-dark"> 
                                </div>
                                <!-- data -->
                                <div id="div-dt-description" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-description" class="form-label text-primary">Descripción (No obligatorio)</label>
                                    <textarea id="dt-description" name="dt-description" rows="5" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="btnCloseModal" type="button" class="btn btn-danger btn-sm light" data-bs-dismiss="modal">Cerrar</button>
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
<script src="{{ asset('js/modules/investigation/payments.js') }}" type="module"></script>

</html>

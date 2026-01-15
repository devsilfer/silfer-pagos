<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Page Title Here -->
    <title>Gestionar Comisiones</title>
    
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
                    <div class="flex items-center justify-between px-4 py-3 border-b bg-gray-50">
                        <div>
                            <h4 class="card-title">Registro de información sobre Comisiones
                            </h4>
                        </div>
                        <button id="btnCreateModal" type="button" class="btn btn-primary btn-sm">
                            + Nueva Comisión
                        </button>
                    </div>
                    <!-- data -->
                    <div id="div-dt-customer_id" class="col-xl-12 col-md-12 col-sm-12 col-12 p-3">
                        <label for="dt-customer_id"
                            class="col-sm-3 col-form-label text-primary">Cliente</label>
                        <select id="dt-customer_id" name="dt-customer_id"
                            class="default-select form-control form-control-sm" required>
                            <option selected disabled value="">Seleccione opción</option>
                        </select>
                    </div>
                    <!-- data -->
                    <div id="div-dt-investigation_id" class="col-xl-12 col-md-12 col-sm-12 col-12 p-3">
                        <label for="dt-investigation_id"
                            class="col-sm-3 col-form-label text-primary">Servicios de Investigación</label>
                        <select id="dt-investigation_id" name="dt-investigation_id"
                            class="default-select form-control form-control-sm" required>
                            <option selected disabled value="">Seleccione opción</option>
                        </select>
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
                                        <th class="text-center text-white p-2" style="background-color: #001431">Fecha de pago</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Servicio</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Contacto</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Monto</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Voucher</th>
                                        <th class="text-center text-white p-2" style="background-color: #001431">Estado</th>
                                        {{-- <th class="text-center text-white p-2" style="background-color: #001431">Descripción</th> --}}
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
                                <input id="dt-payout_id" name="dt-payout_id" type="hidden">
                                <!-- data -->
                                <div id="div-dt-contact_id" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-contact_id" class="col-sm-12 col-form-label text-primary">Comisionista</label>
                                    <select id="dt-contact_id" name="dt-contact_id"
                                        class="default-select form-control form-control-sm" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-date" class="form-label text-primary">Fecha</label>
                                    <input id="dt-date" name="dt-date" type="date"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-amount" class="form-label text-primary">Monto</label>
                                    <input id="dt-amount" name="dt-amount" type="number"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div id="div-dt-currency_id" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-currency_id"
                                        class="col-sm-12 col-form-label text-primary">Moneda</label>
                                    <select id="dt-currency_id" name="dt-currency_id"
                                        class="default-select form-control form-control-sm" required>
                                    </select>
                                </div>
                                <!-- data -->
                                <div id="div-dt-exchange_rate" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-exchange_rate" class="form-label text-primary">Tasa de cambio (en
                                        soles)</label>
                                    <input id="dt-exchange_rate" name="dt-exchange_rate" type="number"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-status"
                                        class="col-sm-12 col-form-label text-primary">Estado de Pago</label>
                                    <select id="dt-status" name="dt-status"
                                        class="default-select form-control form-control-sm" required>
                                        <option selected value="1">Pagado</option>
                                        <option value="2">Pendiente</option>
                                        <option value="0">Cancelado</option>
                                    </select>
                                </div>
                                <!-- data -->
                                <div id="div-dt-voucher" class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-voucher" class="form-label text-primary">Voucher</label>
                                    <input id="dt-voucher" name="dt-voucher" type="file"
                                        class="form-control form-control-sm">
                                </div>
                                <!-- data -->
                                <div class="col-xl-6 col-md-6 col-sm-12 col-12 mb-3">
                                    <label for="dt-description" class="form-label text-primary">Descripción</label>
                                    <textarea id="dt-description" name="dt-description" type="text"
                                        class="form-control form-control-sm" rows="5"></textarea>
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
<script src="{{ asset('js/modules/investigation/payouts.js') }}" type="module"></script>

</html>

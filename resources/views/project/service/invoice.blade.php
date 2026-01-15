<div id="modal_invoice" class="modal fade" tabindex="-1" aria-labelledby="modalCreateUpdateLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-center modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="modalCreateUpdateLabel"></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">

                    <!-- Column starts -->
                    <div class="col-xl-12">
                        <div class="card" id="accordion-three">
                            <div class="card-header flex-wrap px-3">
                                <div>
                                    <h4 class="card-title">Facturas</h4>
                                </div>
                                <button id="btnCreateModal_invoice" type="button" class="btn btn-primary btn-sm">
                                    + Nueva Factura
                                </button>
                            </div>
                            <!-- /tab-content -->
                            <div class="tab-content" id="myTabContent-2">
                                <div class="tab-pane fade show active" id="withoutSpace" role="tabpanel"
                                    aria-labelledby="home-tab-2">
                                    <div class="table-responsive">
                                        <table id="datatableGeneral_invoice"
                                            class="table table-striped table-bordered display nowrap rounded-3 overflow-hidden"
                                            style="min-width:100%">
                                            <thead >
                                                <tr>
                                                    <th class="text-center text-white p-2" style="background-color: #001431">Número</th>
                                                    <th class="text-center text-white p-2" style="background-color: #001431">Fecha de Emisión</th>
                                                    <th class="text-center text-white p-2" style="background-color: #001431">Fecha de Expiración</th>
                                                    <th class="text-center text-white p-2" style="background-color: #001431">Monto Total</th>
                                                    <th class="text-center text-white p-2" style="background-color: #001431">Abonado</th>
                                                    <th class="text-center text-white p-2" style="background-color: #001431">Detracción</th>
                                                    <th class="text-center text-white p-2" style="background-color: #001431">Retención</th>
                                                    <th class="text-center text-white p-2" style="background-color: #001431">Ver Factura</th>
                                                    <th class="text-center text-white p-2" style="background-color: #001431">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!--  -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- /tab-content -->
                        </div>
                    </div>
                    <!-- Column ends -->

                </div>
                <div class="modal-footer">
                    <button id="btnCloseModal" type="button" class="btn btn-danger  btn-sm light"
                        data-bs-dismiss="modal">Cerrar</button>
                    {{-- <button id="btnCreateUpdate_invoice" type="button" class="btn btn-primary btn-sm ">Guardar</button> --}}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<form class="needs-validation" id="formModal2">
    @csrf
    <div id="modalCreateUpdate_invoice" class="modal fade" tabindex="-1" aria-labelledby="modalCreateUpdateLabel_invoice"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-center modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #79c1fc">
                    <h1 class="modal-title fs-5" id="modalCreateUpdateLabel_invoice"></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="background-color: #e7e7e7">
                    <div class="row">
                        <div class="row col-xl-12 m-0 p-0">
                            <!-- data -->
                            <input id="dt-invoice_id" name="dt-invoice_id" type="hidden">   
                            <!-- data -->
                            <div class="col-xl-6 col-md-12 col-sm-12 col-12 mb-3">
                                <label for="dt-code2" class="form-label text-primary">Código</label>
                                <input id="dt-code2" name="dt-code2" type="text"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-12 col-sm-12 col-12 mb-3">
                                <label for="dt-amount2" class="form-label text-primary">Monto Total</label>
                                <input id="dt-amount2" name="dt-amount2" type="number"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                            </div>
                            <!-- data -->
                            <div id="div-dt-currency_id2" class="col-xl-6 col-md-12 col-sm-12 col-12 mb-3">
                                <label for="dt-currency_id2" class="col-sm-3 col-form-label text-primary">Moneda</label>
                                <select id="dt-currency_id2" name="dt-currency_id2"
                                    class="default-select form-control form-control-sm" required>
                                </select>
                            </div>
                            <!-- data -->
                            <div id="div-dt-exchange_rate2" class="col-xl-6 col-md-12 col-sm-12 col-12 mb-3">
                                <label for="dt-exchange_rate2" class="form-label text-primary">Tasa de Cambio (en soles)</label>
                                <input id="dt-exchange_rate2" name="dt-exchange_rate2" type="number"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-12 col-sm-12 col-12 mb-3">
                                <label for="dt-delivery_date" class="form-label text-primary">Fecha de Emisión</label>
                                <input id="dt-delivery_date" name="dt-delivery_date" type="date"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-12 col-sm-12 col-12 mb-3">
                                <label for="dt-expiration_date" class="form-label text-primary">Fecha de Expiración</label>
                                <input id="dt-expiration_date" name="dt-expiration_date" type="date"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-12 col-sm-12 col-12 mb-3">
                                <label for="dt-amount_paid" class="form-label text-primary">Monto Abonado</label>
                                <input id="dt-amount_paid" name="dt-amount_paid" type="number"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-12 col-sm-12 col-12 mb-3">
                                <label for="dt-deduction_amount" class="form-label text-primary">Detraccion</label>
                                <input id="dt-deduction_amount" name="dt-deduction_amount" type="number"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-12 col-sm-12 col-12 mb-3">
                                <label for="dt-retention_amount" class="form-label text-primary">Retención</label>
                                <input id="dt-retention_amount" name="dt-retention_amount" type="number"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                            </div>
                            <!-- data -->
                            <div class="col-xl-6 col-md-12 col-sm-12 col-12 mb-3">
                                <label for="dt-link" class="form-label text-primary">Archivo de la Factura</label>
                                <input id="dt-link" name="dt-link" type="file"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #79c1fc">
                    <button id="btnCloseModal" type="button" class="btn btn-danger  btn-sm light"
                        data-bs-dismiss="modal">Cerrar</button>
                    <button id="btnCreateUpdate_invoice" type="button" class="btn btn-primary btn-sm ">Guardar</button>
                </div>
            </div>
        </div>
    </div>
</form>

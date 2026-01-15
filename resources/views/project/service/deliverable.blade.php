<div id="modal_deliverable" class="modal fade" tabindex="-1" aria-labelledby="modalCreateUpdateLabel" aria-hidden="true">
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
                                    <h4 class="card-title">Entregables</h4>
                                </div>
                                <button id="btnCreateModal_deliverable" type="button" class="btn btn-primary btn-sm">
                                    + Nueva Entregable
                                </button>
                            </div>
                            <!-- /tab-content -->
                            <div class="tab-content" id="myTabContent-2">
                                <div class="tab-pane fade show active" id="withoutSpace" role="tabpanel"
                                    aria-labelledby="home-tab-2">
                                    <div class="table-responsive">
                                        <table id="datatableGeneral_deliverable"
                                            class="table table-striped table-bordered display nowrap rounded-3 overflow-hidden"
                                            style="min-width:100%">
                                            <thead >
                                                <tr>
                                                    <th class="text-center text-white p-2" style="background-color: #001431">#</th>
                                                    <th class="text-center text-white p-2" style="background-color: #001431">Nombre</th>
                                                    <th class="text-center text-white p-2" style="background-color: #001431">Porcentaje</th>
                                                    <th class="text-center text-white p-2" style="background-color: #001431">Fecha Límite</th>
                                                    <th class="text-center text-white p-2" style="background-color: #001431">Link</th>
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
                    {{-- <button id="btnCreateUpdate_deliverable" type="button" class="btn btn-primary btn-sm ">Guardar</button> --}}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<form class="needs-validation" id="formModal3">
    @csrf
    <div id="modalCreateUpdate_deliverable" class="modal fade" tabindex="-1" aria-labelledby="modalCreateUpdateLabel_deliverable"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-center modal-ls">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #79c1fc">
                    <h1 class="modal-title fs-5" id="modalCreateUpdateLabel_deliverable"></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="background-color: #e7e7e7">
                    <div class="row">
                        <div class="row col-xl-12 m-0 p-0">
                            <!-- data -->
                            <input id="dt-deliverable_id" name="dt-deliverable_id" type="hidden">   
                            <!-- data -->
                            <div class="col-xl-12 col-md-12 col-sm-12 col-12 mb-3">
                                <label for="dt-deliverable_name" class="form-label text-primary">Nombre</label>
                                <input id="dt-deliverable_name" name="dt-deliverable_name" type="text"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                            </div>
                            <!-- data -->
                            <div id="div-dt-deliverable_percentage" class="col-xl-12 col-md-12 col-sm-12 col-12 mb-3">
                                <label for="dt-deliverable_percentage" class="col-sm-3 col-form-label text-primary">Porcentaje (%)</label>
                                <input id="dt-deliverable_percentage" name="dt-deliverable_percentage" type="number"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                            </div>
                            <!-- data -->
                            <div class="col-xl-12 col-md-12 col-sm-12 col-12 mb-3">
                                <label for="dt-deliverable_due_date" class="form-label text-primary">Fecha Límite</label>
                                <input id="dt-deliverable_due_date" name="dt-deliverable_due_date" type="date"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                            </div>
                            <!-- data -->
                            <div class="col-xl-12 col-md-12 col-sm-12 col-12 mb-3">
                                <label for="dt-deliverable_link" class="form-label text-primary">Link del Entregable</label>
                                <input id="dt-deliverable_link" name="dt-deliverable_link" type="file"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #79c1fc">
                    <button id="btnCloseModal" type="button" class="btn btn-danger  btn-sm light"
                        data-bs-dismiss="modal">Cerrar</button>
                    <button id="btnCreateUpdate_deliverable" type="button" class="btn btn-primary btn-sm ">Guardar</button>
                </div>
            </div>
        </div>
    </div>
</form>
